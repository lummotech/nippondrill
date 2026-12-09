<?php

namespace App\Services;

use App\Models\BasicWord;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use RuntimeException;

class BasicWordExcelService
{
    /**
     * Generate a genuine, styled .xlsx Excel template binary (no ext-zip required).
     */
    public function generateTemplateXlsx(): string
    {
        $templateRows = [
            ['word', 'romaji', 'meaning', 'script', 'length_category', 'length_label', 'is_active'],
            ['ねこ', 'neko', 'kucing', 'hiragana', 'short', '2 Suku Kata', '1'],
            ['さくら', 'sakura', 'bunga sakura', 'hiragana', 'medium', '3 Suku Kata', '1'],
            ['パン', 'pan', 'roti', 'katakana', 'short', '2 Suku Kata', '1'],
            ['コーヒー', 'koohii', 'kopi', 'katakana', 'medium', 'Kata Panjang', '1'],
        ];

        $guideRows = [
            ['Kolom', 'Wajib?', 'Nilai Valid / Contoh', 'Keterangan'],
            ['word', 'Wajib', 'ねこ / パン / コーヒー', 'Kata dalam huruf Hiragana atau Katakana (maks. 100 karakter).'],
            ['romaji', 'Wajib', 'neko / pan / koohii', 'Cara baca huruf latin (romaji) yang menjadi kunci jawaban.'],
            ['meaning', 'Wajib', 'kucing / roti / kopi', 'Arti kata dalam bahasa Indonesia (muncul setelah user menjawab benar).'],
            ['script', 'Wajib', 'hiragana atau katakana', 'Harus tepat "hiragana" atau "katakana" (huruf kecil).'],
            ['length_category', 'Wajib', 'short atau medium', '"short" untuk 2 suku kata, "medium" untuk 3+ suku kata / kata panjang.'],
            ['length_label', 'Opsional', '2 Suku Kata / 3 Suku Kata / 4 Suku Kata / Kata Panjang', 'Jika dikosongkan, otomatis diisi sesuai length_category.'],
            ['is_active', 'Opsional', '1 (aktif) atau 0 (nonaktif)', 'Jika dikosongkan, otomatis bernilai 1 (aktif).'],
            ['Catatan Duplikat', '-', 'Kombinasi word + script unik', 'Jika kata & script yang sama sudah ada di database, datanya otomatis diperbarui (upsert).'],
        ];

        $files = [
            '[Content_Types].xml' => $this->contentTypesXml(),
            '_rels/.rels' => $this->rootRelsXml(),
            'xl/workbook.xml' => $this->workbookXml(),
            'xl/_rels/workbook.xml.rels' => $this->workbookRelsXml(),
            'xl/styles.xml' => $this->stylesXml(),
            'xl/worksheets/sheet1.xml' => $this->worksheetXml($templateRows, [20, 22, 28, 14, 18, 18, 12]),
            'xl/worksheets/sheet2.xml' => $this->worksheetXml($guideRows, [20, 12, 36, 62]),
        ];

        return $this->buildZip($files);
    }

    /**
     * Parse and bulk-import uploaded .xlsx or .csv file into basic_words.
     *
     * @return array{imported: int, skipped: int, errors: array<int, string>}
     */
    public function importFile(UploadedFile $file): array
    {
        $ext = strtolower($file->getClientOriginalExtension());
        $path = $file->getRealPath();

        if (! $path || ! is_file($path)) {
            throw new RuntimeException('File upload tidak dapat dibaca.');
        }

        $rawRows = match ($ext) {
            'xlsx' => $this->parseXlsxRows($path),
            'csv', 'txt' => $this->parseCsvRows($path),
            default => throw new RuntimeException('Format file harus .xlsx (Excel) atau .csv.'),
        };

        if (count($rawRows) < 2) {
            throw new RuntimeException('File kosong atau hanya berisi baris header tanpa data soal.');
        }

        $headerRow = array_map(
            fn ($v): string => strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $v))),
            $rawRows[0]
        );

        $colMap = $this->resolveHeaderMap($headerRow);

        foreach (['word', 'romaji', 'meaning', 'script', 'length_category'] as $required) {
            if (! array_key_exists($required, $colMap)) {
                throw new RuntimeException("Kolom wajib \"{$required}\" tidak ditemukan pada baris header (baris 1). Gunakan template Excel resmi.");
            }
        }

        $now = now();
        $validByKey = [];
        $errors = [];
        $skipped = 0;

        for ($i = 1, $len = count($rawRows); $i < $len; $i++) {
            $row = $rawRows[$i];
            $excelRowNum = $i + 1;

            $joined = trim(implode('', array_map(fn ($v) => trim((string) $v), $row)));
            if ($joined === '') {
                continue;
            }

            $word = trim((string) ($row[$colMap['word']] ?? ''));
            $romaji = trim((string) ($row[$colMap['romaji']] ?? ''));
            $meaning = trim((string) ($row[$colMap['meaning']] ?? ''));
            $script = strtolower(trim((string) ($row[$colMap['script']] ?? '')));
            $lengthCategory = strtolower(trim((string) ($row[$colMap['length_category']] ?? '')));
            $lengthLabel = isset($colMap['length_label']) ? trim((string) ($row[$colMap['length_label']] ?? '')) : '';
            $rawActive = isset($colMap['is_active']) ? strtolower(trim((string) ($row[$colMap['is_active']] ?? ''))) : '';

            // Normalize common Indonesian aliases for length_category
            if (in_array($lengthCategory, ['2', '2 suku kata', 'pendek'], true)) {
                $lengthCategory = 'short';
            } elseif (in_array($lengthCategory, ['3', '3+', '3+ suku kata', '3 suku kata', '4 suku kata', 'sedang', 'panjang'], true)) {
                $lengthCategory = 'medium';
            }

            $rowErrors = [];
            if ($word === '' || mb_strlen($word) > 100) {
                $rowErrors[] = 'word kosong atau melebihi 100 karakter';
            }
            if ($romaji === '' || mb_strlen($romaji) > 120) {
                $rowErrors[] = 'romaji kosong atau melebihi 120 karakter';
            }
            if ($meaning === '' || mb_strlen($meaning) > 255) {
                $rowErrors[] = 'meaning kosong atau melebihi 255 karakter';
            }
            if (! in_array($script, ['hiragana', 'katakana'], true)) {
                $rowErrors[] = 'script harus "hiragana" atau "katakana"';
            }
            if (! in_array($lengthCategory, ['short', 'medium'], true)) {
                $rowErrors[] = 'length_category harus "short" atau "medium"';
            }

            if ($rowErrors !== []) {
                $skipped++;
                if (count($errors) < 25) {
                    $errors[] = "Baris {$excelRowNum}: " . implode('; ', $rowErrors) . '.';
                }
                continue;
            }

            if ($lengthLabel === '') {
                $lengthLabel = $lengthCategory === 'short' ? '2 Suku Kata' : '3+ Suku Kata';
            } elseif (mb_strlen($lengthLabel) > 40) {
                $lengthLabel = mb_substr($lengthLabel, 0, 40);
            }

            $isActive = true;
            if ($rawActive !== '' && in_array($rawActive, ['0', 'false', 'tidak', 'no', 'nonaktif', 'off'], true)) {
                $isActive = false;
            }

            $uniqueKey = $word . "\0" . $script;
            $validByKey[$uniqueKey] = [
                'word' => $word,
                'romaji' => $romaji,
                'meaning' => $meaning,
                'script' => $script,
                'length_category' => $lengthCategory,
                'length_label' => $lengthLabel,
                'is_active' => $isActive,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        $records = array_values($validByKey);
        foreach (array_chunk($records, 500) as $chunk) {
            BasicWord::upsert(
                $chunk,
                ['word', 'script'],
                ['romaji', 'meaning', 'length_category', 'length_label', 'is_active', 'updated_at']
            );
        }

        Cache::forget(BasicWord::CACHE_KEY);

        return [
            'imported' => count($records),
            'skipped' => $skipped,
            'errors' => $errors,
        ];
    }

    /**
     * @param  array<int, string>  $headerRow
     * @return array<string, int>
     */
    private function resolveHeaderMap(array $headerRow): array
    {
        $aliases = [
            'word' => ['word', 'kata', 'soal', 'kana'],
            'romaji' => ['romaji', 'bacaan', 'jawaban'],
            'meaning' => ['meaning', 'arti', 'makna'],
            'script' => ['script', 'aksara', 'jenis'],
            'length_category' => ['length_category', 'length', 'kategori_panjang', 'kategori'],
            'length_label' => ['length_label', 'label_panjang', 'suku_kata'],
            'is_active' => ['is_active', 'aktif', 'status'],
        ];

        $map = [];
        foreach ($headerRow as $index => $colName) {
            foreach ($aliases as $canonical => $names) {
                if (! isset($map[$canonical]) && in_array($colName, $names, true)) {
                    $map[$canonical] = $index;
                }
            }
        }

        return $map;
    }

    /**
     * @return array<int, array<int, string>>
     */
    private function parseCsvRows(string $path): array
    {
        $content = file_get_contents($path);
        if ($content === false) {
            throw new RuntimeException('Gagal membaca file CSV.');
        }

        $content = preg_replace('/^\xEF\xBB\xBF/', '', $content) ?? $content;
        $firstLine = strtok($content, "\r\n") ?: '';
        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';

        $rows = [];
        $handle = fopen('php://temp', 'r+b');
        if ($handle === false) {
            throw new RuntimeException('Gagal membuka stream CSV.');
        }

        fwrite($handle, $content);
        rewind($handle);

        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            $rows[] = array_map(fn ($cell): string => (string) $cell, $row);
        }

        fclose($handle);

        return $rows;
    }

    /**
     * Parse the first worksheet of an .xlsx file using pure PHP ZIP + SimpleXML.
     *
     * @return array<int, array<int, string>>
     */
    private function parseXlsxRows(string $path): array
    {
        $binary = file_get_contents($path);
        if ($binary === false || strlen($binary) < 22) {
            throw new RuntimeException('File Excel (.xlsx) tidak valid atau rusak.');
        }

        $entries = $this->extractZipEntries($binary);

        // Parse sharedStrings.xml if present
        $sharedStrings = [];
        if (isset($entries['xl/sharedStrings.xml'])) {
            $ssXml = @simplexml_load_string($entries['xl/sharedStrings.xml']);
            if ($ssXml !== false) {
                $ssXml->registerXPathNamespace('a', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
                foreach ($ssXml->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string) $si->t;
                    } elseif (isset($si->r)) {
                        $text = '';
                        foreach ($si->r as $run) {
                            $text .= (string) $run->t;
                        }
                        $sharedStrings[] = $text;
                    } else {
                        $sharedStrings[] = '';
                    }
                }
            }
        }

        // Resolve first worksheet target path
        $sheetPath = $this->resolveFirstSheetPath($entries);
        if (! isset($entries[$sheetPath])) {
            throw new RuntimeException('Worksheet utama tidak ditemukan di dalam file Excel.');
        }

        $sheetXml = @simplexml_load_string($entries[$sheetPath]);
        if ($sheetXml === false || ! isset($sheetXml->sheetData)) {
            throw new RuntimeException('Isi worksheet Excel tidak dapat diparse.');
        }

        $rows = [];
        foreach ($sheetXml->sheetData->row as $rowNode) {
            $rowValues = [];
            $maxCol = -1;
            $fallbackIndex = 0;

            foreach ($rowNode->c as $cell) {
                $ref = (string) ($cell['r'] ?? '');
                $colIndex = $ref !== '' ? $this->columnRefToIndex($ref) : $fallbackIndex;
                $fallbackIndex = $colIndex + 1;

                $type = (string) ($cell['t'] ?? '');
                $value = '';

                if ($type === 's') {
                    $idx = (int) ($cell->v ?? -1);
                    $value = $sharedStrings[$idx] ?? '';
                } elseif ($type === 'inlineStr') {
                    if (isset($cell->is->t)) {
                        $value = (string) $cell->is->t;
                    } elseif (isset($cell->is->r)) {
                        foreach ($cell->is->r as $run) {
                            $value .= (string) $run->t;
                        }
                    }
                } elseif ($type === 'b') {
                    $value = ((string) ($cell->v ?? '0')) === '1' ? '1' : '0';
                } else {
                    $value = (string) ($cell->v ?? '');
                }

                $rowValues[$colIndex] = $value;
                if ($colIndex > $maxCol) {
                    $maxCol = $colIndex;
                }
            }

            if ($maxCol >= 0) {
                $normalized = [];
                for ($c = 0; $c <= $maxCol; $c++) {
                    $normalized[] = $rowValues[$c] ?? '';
                }
                $rows[] = $normalized;
            }
        }

        return $rows;
    }

    /**
     * @param  array<string, string>  $entries
     */
    private function resolveFirstSheetPath(array $entries): string
    {
        if (isset($entries['xl/workbook.xml'], $entries['xl/_rels/workbook.xml.rels'])) {
            $wbXml = @simplexml_load_string($entries['xl/workbook.xml']);
            $relsXml = @simplexml_load_string($entries['xl/_rels/workbook.xml.rels']);

            if ($wbXml !== false && $relsXml !== false && isset($wbXml->sheets->sheet[0])) {
                $rAttrs = $wbXml->sheets->sheet[0]->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships');
                $firstRelId = (string) ($rAttrs['id'] ?? '');

                foreach ($relsXml->Relationship as $rel) {
                    if ((string) $rel['Id'] === $firstRelId) {
                        $target = ltrim((string) $rel['Target'], '/');
                        return str_starts_with($target, 'xl/') ? $target : 'xl/' . $target;
                    }
                }
            }
        }

        return 'xl/worksheets/sheet1.xml';
    }

    private function columnRefToIndex(string $cellRef): int
    {
        $letters = preg_replace('/[^A-Za-z]/', '', $cellRef) ?? '';
        $letters = strtoupper($letters);
        $index = 0;
        for ($i = 0, $len = strlen($letters); $i < $len; $i++) {
            $index = ($index * 26) + (ord($letters[$i]) - 64);
        }

        return max(0, $index - 1);
    }

    private function indexToColumnLetters(int $index): string
    {
        $letters = '';
        $num = $index + 1;
        while ($num > 0) {
            $rem = ($num - 1) % 26;
            $letters = chr(65 + $rem) . $letters;
            $num = intdiv($num - 1, 26);
        }

        return $letters;
    }

    /**
     * Extract all files from a standard ZIP archive using PHP's built-in zlib.
     *
     * @return array<string, string>
     */
    private function extractZipEntries(string $binary): array
    {
        $eocdPos = strrpos($binary, "\x50\x4b\x05\x06");
        if ($eocdPos === false) {
            throw new RuntimeException('Struktur ZIP pada file .xlsx tidak valid.');
        }

        $eocd = unpack('ventries/VcdSize/VcdOffset', substr($binary, $eocdPos + 10, 10));
        if ($eocd === false) {
            throw new RuntimeException('Header EOCD pada file .xlsx tidak dapat dibaca.');
        }

        $offset = $eocd['cdOffset'];
        $cdEnd = $offset + $eocd['cdSize'];
        $entries = [];

        while ($offset < $cdEnd && substr($binary, $offset, 4) === "\x50\x4b\x01\x02") {
            $cd = unpack(
                'vmethod/vmodTime/vmodDate/Vcrc/VcompSize/VuncompSize/vnameLen/vextraLen/vcommentLen/vdisk/vintAttr/VextAttr/VlocalOffset',
                substr($binary, $offset + 10, 36)
            );
            if ($cd === false) {
                break;
            }

            $name = substr($binary, $offset + 46, $cd['nameLen']);
            $offset += 46 + $cd['nameLen'] + $cd['extraLen'] + $cd['commentLen'];

            if (str_ends_with($name, '/')) {
                continue;
            }

            $localOffset = $cd['localOffset'];
            if (substr($binary, $localOffset, 4) !== "\x50\x4b\x03\x04") {
                continue;
            }

            $lh = unpack('vnameLen/vextraLen', substr($binary, $localOffset + 26, 4));
            if ($lh === false) {
                continue;
            }

            $dataStart = $localOffset + 30 + $lh['nameLen'] + $lh['extraLen'];
            $compressed = substr($binary, $dataStart, $cd['compSize']);

            if ($cd['method'] === 0) {
                $entries[$name] = $compressed;
            } elseif ($cd['method'] === 8) {
                $inflated = @gzinflate($compressed);
                if ($inflated !== false) {
                    $entries[$name] = $inflated;
                }
            }
        }

        return $entries;
    }

    /**
     * Build a spec-compliant ZIP binary using PHP's built-in zlib.
     *
     * @param  array<string, string>  $files
     */
    private function buildZip(array $files): string
    {
        $localData = '';
        $centralDir = '';
        $entryCount = 0;

        foreach ($files as $name => $content) {
            $compressed = gzdeflate($content, 6);
            if ($compressed === false) {
                throw new RuntimeException("Gagal mengompresi entri {$name}.");
            }

            $crc = crc32($content);
            $compSize = strlen($compressed);
            $uncompSize = strlen($content);
            $nameLen = strlen($name);
            $localOffset = strlen($localData);

            // Local file header (flag 0x0800 = UTF-8 filename)
            $localData .= "\x50\x4b\x03\x04"
                . pack('vvvvvVVVvv', 20, 0x0800, 8, 0, 0, $crc, $compSize, $uncompSize, $nameLen, 0)
                . $name
                . $compressed;

            // Central directory file header
            $centralDir .= "\x50\x4b\x01\x02"
                . pack('vvvvvvVVVvvvvvVV', 20, 20, 0x0800, 8, 0, 0, $crc, $compSize, $uncompSize, $nameLen, 0, 0, 0, 0, 0, $localOffset)
                . $name;

            $entryCount++;
        }

        $cdOffset = strlen($localData);
        $cdSize = strlen($centralDir);

        // End of central directory record
        $eocd = "\x50\x4b\x05\x06"
            . pack('vvvvVVv', 0, 0, $entryCount, $entryCount, $cdSize, $cdOffset, 0);

        return $localData . $centralDir . $eocd;
    }

    private function contentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet2.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '</Types>';
    }

    private function rootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';
    }

    private function workbookXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>'
            . '<sheet name="Template_Kata" sheetId="1" r:id="rId1"/>'
            . '<sheet name="Panduan" sheetId="2" r:id="rId2"/>'
            . '</sheets>'
            . '</workbook>';
    }

    private function workbookRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet2.xml"/>'
            . '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';
    }

    private function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="3">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFC81E2B"/><bgColor indexed="64"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border>'
            . '<left style="thin"><color rgb="FFE4BDBB"/></left>'
            . '<right style="thin"><color rgb="FFE4BDBB"/></right>'
            . '<top style="thin"><color rgb="FFE4BDBB"/></top>'
            . '<bottom style="thin"><color rgb="FFE4BDBB"/></bottom>'
            . '<diagonal/>'
            . '</border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="3">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"><alignment vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1"><alignment vertical="center"/></xf>'
            . '</cellXfs>'
            . '</styleSheet>';
    }

    /**
     * @param  array<int, array<int, string>>  $rows
     * @param  array<int, int>  $colWidths
     */
    private function worksheetXml(array $rows, array $colWidths): string
    {
        $colsXml = '<cols>';
        foreach ($colWidths as $idx => $width) {
            $colNum = $idx + 1;
            $colsXml .= "<col min=\"{$colNum}\" max=\"{$colNum}\" width=\"{$width}\" customWidth=\"1\"/>";
        }
        $colsXml .= '</cols>';

        $sheetDataXml = '<sheetData>';
        foreach ($rows as $rowIdx => $row) {
            $rowNum = $rowIdx + 1;
            $styleId = $rowIdx === 0 ? 1 : 2;
            $rowAttr = $rowIdx === 0 ? ' ht="24" customHeight="1"' : ' ht="20" customHeight="1"';
            $sheetDataXml .= "<row r=\"{$rowNum}\"{$rowAttr}>";

            foreach ($row as $colIdx => $value) {
                $cellRef = $this->indexToColumnLetters($colIdx) . $rowNum;
                $escaped = htmlspecialchars((string) $value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $sheetDataXml .= "<c r=\"{$cellRef}\" t=\"inlineStr\" s=\"{$styleId}\"><is><t xml:space=\"preserve\">{$escaped}</t></is></c>";
            }

            $sheetDataXml .= '</row>';
        }
        $sheetDataXml .= '</sheetData>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . $colsXml
            . $sheetDataXml
            . '</worksheet>';
    }
}
