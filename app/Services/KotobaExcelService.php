<?php

namespace App\Services;

use App\Models\Kotoba;
use App\Support\KanaRomaji;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use RuntimeException;

class KotobaExcelService
{
    public function generateTemplateXlsx(): string
    {
        $templateRows = [
            ['word', 'reading', 'romaji', 'meaning', 'category', 'example_jp', 'example_id', 'is_active'],
            ['挨拶', 'あいさつ', 'aisatsu', 'Salam / Sapaan', 'harian', '毎朝、元気よく挨拶します。', 'Setiap pagi menyapa dengan bersemangat.', '1'],
            ['血圧', 'けつあつ', 'ketsuatsu', 'Tekanan Darah', 'kaigo', '毎朝、利用者さんの血圧を測ります。', 'Setiap pagi mengukur tekanan darah lansia.', '1'],
            ['衛生', 'えいせい', 'eisei', 'Kebersihan / Higienis', 'restoran', '食品の衛生管理はとても大切です。', 'Manajemen kebersihan makanan sangat penting.', '1'],
            ['安全帯', 'あんぜんたい', 'anzentai', 'Sabuk Pengaman', 'konstruksi', '高い場所では安全帯をつけます。', 'Di tempat tinggi wajib memakai sabuk pengaman.', '1'],
            ['検品', 'けんぴん', 'kenpin', 'Inspeksi Barang', 'pabrik', '完成した製品の検品をします。', 'Melakukan inspeksi pada produk jadi.', '1'],
        ];

        $guideRows = [
            ['Kolom', 'Wajib?', 'Nilai Valid / Contoh', 'Keterangan'],
            ['word', 'Wajib', '挨拶 / 血圧 / ヘルメット', 'Kosakata bahasa Jepang (Kanji/Hiragana/Katakana, maks. 60 karakter).'],
            ['reading', 'Wajib', 'あいさつ / けつあつ', 'Cara baca dalam Hiragana/Katakana (maks. 120 karakter).'],
            ['romaji', 'Opsional', 'aisatsu / ketsuatsu', 'Jika dikosongkan otomatis dikonversi dari kolom reading.'],
            ['meaning', 'Wajib', 'Salam / Sapaan', 'Arti bahasa Indonesia (maks. 255 karakter).'],
            ['category', 'Wajib', implode(', ', Kotoba::CATEGORIES), 'Pilih salah satu kategori bidang SSW (huruf kecil).'],
            ['example_jp', 'Opsional', '毎朝、元気よく挨拶します。', 'Contoh kalimat bahasa Jepang.'],
            ['example_id', 'Opsional', 'Setiap pagi menyapa dengan bersemangat.', 'Terjemahan contoh kalimat dalam bahasa Indonesia.'],
            ['is_active', 'Opsional', '1 (aktif) atau 0 (nonaktif)', 'Jika dikosongkan otomatis 1 (aktif).'],
            ['Catatan Duplikat', '-', 'Kombinasi word + category unik', 'Jika kata & kategori yang sama sudah ada, data otomatis diperbarui (upsert).'],
        ];

        $files = [
            '[Content_Types].xml' => $this->contentTypesXml(),
            '_rels/.rels' => $this->rootRelsXml(),
            'xl/workbook.xml' => $this->workbookXml(),
            'xl/_rels/workbook.xml.rels' => $this->workbookRelsXml(),
            'xl/styles.xml' => $this->stylesXml(),
            'xl/worksheets/sheet1.xml' => $this->worksheetXml($templateRows, [18, 22, 20, 26, 15, 36, 38, 12]),
            'xl/worksheets/sheet2.xml' => $this->worksheetXml($guideRows, [18, 12, 42, 58]),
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
            throw new RuntimeException('File unggahan tidak dapat dibaca.');
        }

        $rows = match ($ext) {
            'xlsx' => $this->parseXlsxRows($path),
            'csv', 'txt' => $this->parseCsvRows($path),
            default => throw new RuntimeException('Format file harus .xlsx (Excel) atau .csv.'),
        };

        if (count($rows) < 2) {
            throw new RuntimeException('File kosong atau hanya berisi baris header.');
        }

        $headerRow = array_map(
            fn ($v) => strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $v) ?? '')),
            $rows[0]
        );
        $colMap = $this->resolveHeaderColumns($headerRow);

        foreach (['word', 'reading', 'meaning', 'category'] as $required) {
            if (! isset($colMap[$required])) {
                throw new RuntimeException("Kolom wajib \"{$required}\" tidak ditemukan di baris header. Gunakan template resmi.");
            }
        }

        $validByKey = [];
        $skipped = 0;
        $errors = [];
        $now = now();

        for ($i = 1; $i < count($rows); $i++) {
            $row = $rows[$i];
            $excelRowNum = $i + 1;

            $joined = trim(implode('', array_map(fn ($v) => trim((string) $v), $row)));
            if ($joined === '') {
                continue;
            }

            $word = trim((string) ($row[$colMap['word']] ?? ''));
            $reading = trim((string) ($row[$colMap['reading']] ?? ''));
            $romaji = isset($colMap['romaji']) ? trim((string) ($row[$colMap['romaji']] ?? '')) : '';
            $meaning = trim((string) ($row[$colMap['meaning']] ?? ''));
            $category = strtolower(trim((string) ($row[$colMap['category']] ?? '')));
            $exampleJp = isset($colMap['example_jp']) ? trim((string) ($row[$colMap['example_jp']] ?? '')) : '';
            $exampleId = isset($colMap['example_id']) ? trim((string) ($row[$colMap['example_id']] ?? '')) : '';
            $rawActive = isset($colMap['is_active']) ? strtolower(trim((string) ($row[$colMap['is_active']] ?? ''))) : '';

            if ($romaji === '' && $reading !== '') {
                $romaji = KanaRomaji::toRomaji($reading);
            }

            $rowErrors = [];
            if ($word === '' || mb_strlen($word) > 60) {
                $rowErrors[] = 'word kosong atau melebihi 60 karakter';
            }
            if ($reading === '' || mb_strlen($reading) > 120) {
                $rowErrors[] = 'reading kosong atau melebihi 120 karakter';
            }
            if ($meaning === '' || mb_strlen($meaning) > 255) {
                $rowErrors[] = 'meaning kosong atau melebihi 255 karakter';
            }
            if (! in_array($category, Kotoba::CATEGORIES, true)) {
                $rowErrors[] = 'category tidak valid (gunakan: ' . implode(', ', Kotoba::CATEGORIES) . ')';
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

            $uniqueKey = $word . "\0" . $category;
            $validByKey[$uniqueKey] = [
                'word' => $word,
                'reading' => $reading,
                'mora_count' => min(255, count(Kotoba::tokenizeKanaMora($reading))),
                'romaji' => mb_substr($romaji !== '' ? $romaji : $reading, 0, 140),
                'meaning' => $meaning,
                'category' => $category,
                'example_jp' => $exampleJp !== '' ? mb_substr($exampleJp, 0, 300) : null,
                'example_len' => Kotoba::computeExampleLength($exampleJp, $exampleId),
                'example_id' => $exampleId !== '' ? mb_substr($exampleId, 0, 300) : null,
                'is_active' => $isActive,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        $records = array_values($validByKey);
        foreach (array_chunk($records, 500) as $chunk) {
            Kotoba::upsert(
                $chunk,
                ['word', 'category'],
                ['reading', 'mora_count', 'romaji', 'meaning', 'example_jp', 'example_len', 'example_id', 'is_active', 'updated_at']
            );
        }

        Kotoba::bustCaches();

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
    private function resolveHeaderColumns(array $headerRow): array
    {
        $aliases = [
            'word' => ['word', 'kotoba', 'kata', 'kosakata'],
            'reading' => ['reading', 'bacaan', 'kana', 'furigana', 'hiragana'],
            'romaji' => ['romaji', 'romanji'],
            'meaning' => ['meaning', 'arti', 'indonesia', 'terjemahan'],
            'category' => ['category', 'kategori', 'bidang', 'ssw', 'cat'],
            'example_jp' => ['example_jp', 'example', 'contoh', 'contoh_jp', 'kalimat'],
            'example_id' => ['example_id', 'arti_contoh', 'terjemahan_contoh'],
            'is_active' => ['is_active', 'active', 'aktif', 'status'],
        ];

        $map = [];
        foreach ($headerRow as $idx => $name) {
            $normalized = str_replace([' ', '-'], '_', $name);
            foreach ($aliases as $canonical => $variants) {
                if (! isset($map[$canonical]) && in_array($normalized, $variants, true)) {
                    $map[$canonical] = $idx;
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

        $firstLine = strtok($content, "\r\n") ?: '';
        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';

        $rows = [];
        $handle = fopen($path, 'rb');
        if ($handle === false) {
            throw new RuntimeException('Gagal membuka file CSV.');
        }

        while (($line = fgetcsv($handle, 0, $delimiter)) !== false) {
            $rows[] = array_map(fn ($v) => (string) ($v ?? ''), $line);
        }
        fclose($handle);

        return $rows;
    }

    /**
     * @return array<int, array<int, string>>
     */
    private function parseXlsxRows(string $path): array
    {
        $entries = $this->extractZipEntries($path);

        $sheetPath = 'xl/worksheets/sheet1.xml';
        if (! isset($entries[$sheetPath])) {
            foreach (array_keys($entries) as $name) {
                if (preg_match('#^xl/worksheets/sheet\d+\.xml$#i', $name)) {
                    $sheetPath = $name;
                    break;
                }
            }
        }

        if (! isset($entries[$sheetPath])) {
            throw new RuntimeException('Worksheet tidak ditemukan di dalam file .xlsx.');
        }

        $sharedStrings = [];
        if (isset($entries['xl/sharedStrings.xml'])) {
            $sst = @simplexml_load_string($entries['xl/sharedStrings.xml']);
            if ($sst !== false) {
                foreach ($sst->xpath('//*[local-name()="si"]') ?: [] as $si) {
                    $textParts = [];
                    foreach ($si->xpath('.//*[local-name()="t"]') ?: [] as $t) {
                        $textParts[] = (string) $t;
                    }
                    $sharedStrings[] = implode('', $textParts);
                }
            }
        }

        $sheetXml = @simplexml_load_string($entries[$sheetPath]);
        if ($sheetXml === false) {
            throw new RuntimeException('Format XML worksheet .xlsx tidak valid.');
        }

        $rows = [];

        foreach ($sheetXml->xpath('//*[local-name()="sheetData"]/*[local-name()="row"]') ?: [] as $rowNode) {
            $rowValues = [];
            $maxCol = -1;

            foreach ($rowNode->xpath('./*[local-name()="c"]') ?: [] as $cell) {
                $ref = (string) ($cell['r'] ?? '');
                $colIdx = $ref !== '' ? $this->columnRefToIndex($ref) : ($maxCol + 1);
                $maxCol = max($maxCol, $colIdx);

                $type = (string) ($cell['t'] ?? '');
                $value = '';

                if ($type === 's') {
                    $vNodes = $cell->xpath('./*[local-name()="v"]') ?: [];
                    $sIdx = isset($vNodes[0]) ? (int) ((string) $vNodes[0]) : -1;
                    $value = $sharedStrings[$sIdx] ?? '';
                } elseif ($type === 'inlineStr') {
                    $parts = [];
                    foreach ($cell->xpath('.//*[local-name()="t"]') ?: [] as $t) {
                        $parts[] = (string) $t;
                    }
                    $value = implode('', $parts);
                } else {
                    $vNodes = $cell->xpath('./*[local-name()="v"]') ?: [];
                    $value = isset($vNodes[0]) ? (string) $vNodes[0] : '';
                }

                $rowValues[$colIdx] = $value;
            }

            if ($maxCol >= 0) {
                $dense = [];
                for ($c = 0; $c <= $maxCol; $c++) {
                    $dense[] = $rowValues[$c] ?? '';
                }
                $rows[] = $dense;
            }
        }

        return $rows;
    }

    private function columnRefToIndex(string $cellRef): int
    {
        if (! preg_match('/^([A-Z]+)/i', $cellRef, $m)) {
            return 0;
        }
        $letters = strtoupper($m[1]);
        $index = 0;
        for ($i = 0; $i < strlen($letters); $i++) {
            $index = $index * 26 + (ord($letters[$i]) - 64);
        }

        return $index - 1;
    }

    /**
     * @return array<string, string>
     */
    private function extractZipEntries(string $path): array
    {
        $bin = file_get_contents($path);
        if ($bin === false || strlen($bin) < 22) {
            throw new RuntimeException('File .xlsx rusak atau tidak valid.');
        }

        $eocdPos = strrpos($bin, "\x50\x4b\x05\x06");
        if ($eocdPos === false) {
            throw new RuntimeException('File bukan arsip Excel (.xlsx) yang valid.');
        }

        $eocd = unpack('vdisk/vcdDisk/vdiskEntries/vtotalEntries/VcdSize/VcdOffset/vcommentLen', substr($bin, $eocdPos + 4, 18));
        $cdOffset = (int) $eocd['cdOffset'];
        $cdSize = (int) $eocd['cdSize'];

        $entries = [];
        $pos = $cdOffset;
        $end = $cdOffset + $cdSize;

        while ($pos < $end && substr($bin, $pos, 4) === "\x50\x4b\x01\x02") {
            $hdr = unpack(
                'vverMade/vverNeed/vflag/vmethod/vmodTime/vmodDate/Vcrc/VcompSize/VuncompSize/vnameLen/vextraLen/vcommentLen/vdiskStart/vintAttr/VextAttr/VlocalOffset',
                substr($bin, $pos + 4, 42)
            );
            $name = substr($bin, $pos + 46, (int) $hdr['nameLen']);
            $pos += 46 + (int) $hdr['nameLen'] + (int) $hdr['extraLen'] + (int) $hdr['commentLen'];

            $lhPos = (int) $hdr['localOffset'];
            if (substr($bin, $lhPos, 4) !== "\x50\x4b\x03\x04") {
                continue;
            }
            $lh = unpack('vnameLen/vextraLen', substr($bin, $lhPos + 26, 4));
            $dataOffset = $lhPos + 30 + (int) $lh['nameLen'] + (int) $lh['extraLen'];
            $rawData = substr($bin, $dataOffset, (int) $hdr['compSize']);

            $method = (int) $hdr['method'];
            if ($method === 0) {
                $entries[$name] = $rawData;
            } elseif ($method === 8) {
                $inflated = @gzinflate($rawData);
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
        $localParts = '';
        $centralParts = '';
        $offset = 0;
        $count = 0;

        foreach ($files as $name => $content) {
            $crc = crc32($content);
            $uncompSize = strlen($content);
            $compressed = gzdeflate($content, 6);
            if ($compressed === false) {
                throw new RuntimeException('Gagal mengompresi file Excel.');
            }
            $compSize = strlen($compressed);
            $nameLen = strlen($name);

            $localHeader = "\x50\x4b\x03\x04"
                . pack('vvvvvVVVvv', 20, 0, 8, 0, 0, $crc, $compSize, $uncompSize, $nameLen, 0)
                . $name
                . $compressed;

            $centralHeader = "\x50\x4b\x01\x02"
                . pack('vvvvvvVVVvvvvvVV', 20, 20, 0, 8, 0, 0, $crc, $compSize, $uncompSize, $nameLen, 0, 0, 0, 0, 0, $offset)
                . $name;

            $localParts .= $localHeader;
            $centralParts .= $centralHeader;
            $offset += strlen($localHeader);
            $count++;
        }

        $eocd = "\x50\x4b\x05\x06"
            . pack('vvvvVVv', 0, 0, $count, $count, strlen($centralParts), $offset, 0);

        return $localParts . $centralParts . $eocd;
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

        $rowsXml = '';
        foreach ($rows as $rIdx => $row) {
            $rowNum = $rIdx + 1;
            $style = $rIdx === 0 ? ' s="1"' : ' s="2"';
            $rowsXml .= "<row r=\"{$rowNum}\">";
            foreach ($row as $cIdx => $val) {
                $ref = $this->indexToColumnRef($cIdx) . $rowNum;
                $escaped = htmlspecialchars((string) $val, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $rowsXml .= "<c r=\"{$ref}\" t=\"inlineStr\"{$style}><is><t>{$escaped}</t></is></c>";
            }
            $rowsXml .= '</row>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . $colsXml
            . '<sheetData>' . $rowsXml . '</sheetData>'
            . '</worksheet>';
    }

    private function indexToColumnRef(int $index): string
    {
        $ref = '';
        $n = $index + 1;
        while ($n > 0) {
            $rem = ($n - 1) % 26;
            $ref = chr(65 + $rem) . $ref;
            $n = intdiv($n - 1, 26);
        }

        return $ref;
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
            . '<sheet name="Template_Kotoba" sheetId="1" r:id="rId1"/>'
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
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"/>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1"/>'
            . '</cellXfs>'
            . '</styleSheet>';
    }
}
