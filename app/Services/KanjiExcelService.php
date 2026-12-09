<?php

namespace App\Services;

use App\Models\Kanji;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use RuntimeException;

class KanjiExcelService
{
    public function generateTemplateXlsx(): string
    {
        $templateRows = [
            ['character', 'level', 'meaning', 'onyomi', 'kunyomi', 'example_word', 'is_active'],
            ['日', 'N5', 'Matahari / Hari', 'ニチ', 'ひ', '日本 (にほん)', '1'],
            ['会', 'N4', 'Bertemu', 'カイ', 'あ.う', '会社 (かいしゃ)', '1'],
            ['感', 'N3', 'Perasaan', 'カン', '', '感謝 (かんしゃ)', '1'],
            ['構', 'N2', 'Struktur', 'コウ', 'かま.う', '構造 (こうぞう)', '1'],
            ['曖', 'N1', 'Samar', 'アイ', '', '曖昧 (あいまい)', '1'],
        ];

        $guideRows = [
            ['Kolom', 'Wajib?', 'Nilai Valid / Contoh', 'Keterangan'],
            ['character', 'Wajib', '日 / 会 / 曖', 'Satu huruf Kanji (maks. 10 karakter).'],
            ['level', 'Wajib', 'N5, N4, N3, N2, atau N1', 'Level kategori JLPT Kanji.'],
            ['meaning', 'Wajib', 'Matahari / Hari', 'Arti bahasa Indonesia.'],
            ['onyomi', 'Opsional', 'ニチ / カイ', 'Bacaan onyomi (boleh kosong atau "-").'],
            ['kunyomi', 'Opsional', 'ひ / あ.う', 'Bacaan kunyomi (boleh kosong atau "-").'],
            ['example_word', 'Opsional', '日本 (にほん)', 'Contoh kata/jukugo (opsional untuk latihan lanjutan).'],
            ['is_active', 'Opsional', '1 (aktif) atau 0 (nonaktif)', 'Jika dikosongkan otomatis 1 (aktif).'],
            ['Catatan Duplikat', '-', 'Kombinasi character + level unik', 'Jika Kanji & level yang sama sudah ada, data otomatis diperbarui (upsert).'],
        ];

        $files = [
            '[Content_Types].xml' => $this->contentTypesXml(),
            '_rels/.rels' => $this->rootRelsXml(),
            'xl/workbook.xml' => $this->workbookXml(),
            'xl/_rels/workbook.xml.rels' => $this->workbookRelsXml(),
            'xl/styles.xml' => $this->stylesXml(),
            'xl/worksheets/sheet1.xml' => $this->worksheetXml($templateRows, [14, 10, 26, 18, 18, 24, 12]),
            'xl/worksheets/sheet2.xml' => $this->worksheetXml($guideRows, [18, 12, 32, 60]),
        ];

        return $this->buildZip($files);
    }

    /**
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
            throw new RuntimeException('File kosong atau hanya berisi baris header tanpa data Kanji.');
        }

        $headerRow = array_map(
            fn ($v): string => strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $v))),
            $rawRows[0]
        );

        $colMap = $this->resolveHeaderMap($headerRow);

        foreach (['character', 'level', 'meaning'] as $required) {
            if (! array_key_exists($required, $colMap)) {
                throw new RuntimeException("Kolom wajib \"{$required}\" tidak ditemukan pada baris header (baris 1). Gunakan template Excel Kanji resmi.");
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

            $character = trim((string) ($row[$colMap['character']] ?? ''));
            $level = strtoupper(trim((string) ($row[$colMap['level']] ?? '')));
            $meaning = trim((string) ($row[$colMap['meaning']] ?? ''));
            $onyomi = isset($colMap['onyomi']) ? trim((string) ($row[$colMap['onyomi']] ?? '')) : '';
            $kunyomi = isset($colMap['kunyomi']) ? trim((string) ($row[$colMap['kunyomi']] ?? '')) : '';
            $example = isset($colMap['example_word']) ? trim((string) ($row[$colMap['example_word']] ?? '')) : '';
            $rawActive = isset($colMap['is_active']) ? strtolower(trim((string) ($row[$colMap['is_active']] ?? ''))) : '';

            if (in_array($onyomi, ['-', '—'], true)) {
                $onyomi = '';
            }
            if (in_array($kunyomi, ['-', '—'], true)) {
                $kunyomi = '';
            }

            $rowErrors = [];
            if ($character === '' || mb_strlen($character) > 10) {
                $rowErrors[] = 'character kosong atau melebihi 10 karakter';
            }
            if (! in_array($level, Kanji::LEVELS, true)) {
                $rowErrors[] = 'level harus N5, N4, N3, N2, atau N1';
            }
            if ($meaning === '' || mb_strlen($meaning) > 255) {
                $rowErrors[] = 'meaning kosong atau melebihi 255 karakter';
            }

            if ($rowErrors !== []) {
                $skipped++;
                if (count($errors) < 25) {
                    $errors[] = "Baris {$excelRowNum}: " . implode('; ', $rowErrors) . '.';
                }
                continue;
            }

            $isActive = true;
            if ($rawActive !== '' && in_array($rawActive, ['0', 'false', 'tidak', 'no', 'nonaktif', 'off'], true)) {
                $isActive = false;
            }

            $strokeCount = null;
            $firstChar = mb_substr($character, 0, 1, 'UTF-8');
            $cp = mb_ord($firstChar, 'UTF-8');
            if ($cp !== false && $cp >= 0x3000) {
                $hex = str_pad(dechex($cp), 5, '0', STR_PAD_LEFT);
                $vgPath = storage_path('app/kanjivg/' . substr($hex, 0, 2) . '/' . $hex . '.json');
                if (is_file($vgPath)) {
                    $vg = json_decode((string) file_get_contents($vgPath), true);
                    if (! empty($vg['stroke_count'])) {
                        $strokeCount = (int) $vg['stroke_count'];
                    }
                }
            }

            $uniqueKey = $character . "\0" . $level;
            $validByKey[$uniqueKey] = [
                'character' => $character,
                'level' => $level,
                'meaning' => $meaning,
                'onyomi' => $onyomi !== '' ? mb_substr($onyomi, 0, 120) : null,
                'kunyomi' => $kunyomi !== '' ? mb_substr($kunyomi, 0, 120) : null,
                'stroke_count' => $strokeCount,
                'example_word' => $example !== '' ? mb_substr($example, 0, 255) : null,
                'is_active' => $isActive,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        $records = array_values($validByKey);
        foreach (array_chunk($records, 500) as $chunk) {
            Kanji::upsert(
                $chunk,
                ['character', 'level'],
                ['meaning', 'onyomi', 'kunyomi', 'stroke_count', 'example_word', 'is_active', 'updated_at']
            );
        }

        Kanji::clearCaches();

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
            'character' => ['character', 'kanji', 'huruf', 'k'],
            'level' => ['level', 'jlpt', 'kategori'],
            'meaning' => ['meaning', 'arti', 'makna'],
            'onyomi' => ['onyomi', 'on', 'bacaan_on'],
            'kunyomi' => ['kunyomi', 'kun', 'bacaan_kun'],
            'example_word' => ['example_word', 'example', 'contoh', 'contoh_kata'],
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
     * @return array<int, array<int, string>>
     */
    private function parseXlsxRows(string $path): array
    {
        $binary = file_get_contents($path);
        if ($binary === false || strlen($binary) < 22) {
            throw new RuntimeException('File Excel (.xlsx) tidak valid atau rusak.');
        }

        $entries = $this->extractZipEntries($binary);

        $sharedStrings = [];
        if (isset($entries['xl/sharedStrings.xml'])) {
            $ssXml = @simplexml_load_string($entries['xl/sharedStrings.xml']);
            if ($ssXml !== false) {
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
        $letters = strtoupper(preg_replace('/[^A-Za-z]/', '', $cellRef) ?? '');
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

            $localData .= "\x50\x4b\x03\x04"
                . pack('vvvvvVVVvv', 20, 0x0800, 8, 0, 0, $crc, $compSize, $uncompSize, $nameLen, 0)
                . $name
                . $compressed;

            $centralDir .= "\x50\x4b\x01\x02"
                . pack('vvvvvvVVVvvvvvVV', 20, 20, 0x0800, 8, 0, 0, $crc, $compSize, $uncompSize, $nameLen, 0, 0, 0, 0, 0, $localOffset)
                . $name;

            $entryCount++;
        }

        $cdOffset = strlen($localData);
        $cdSize = strlen($centralDir);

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
            . '<sheet name="Template_Kanji" sheetId="1" r:id="rId1"/>'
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
