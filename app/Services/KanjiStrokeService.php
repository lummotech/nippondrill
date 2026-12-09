<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Http;

class KanjiStrokeService
{
    /**
     * Fetch KanjiVG stroke order paths & stroke number coordinates for a single character.
     * Checks local cache (`storage/app/kanjivg/{prefix}/{hex5}.json`) first, then falls back
     * to fetching the official KanjiVG SVG once and persisting it locally.
     *
     * @return array{char: string, codepoint: string, stroke_count: int, strokes: array<int, array<string, mixed>>}|null
     */
    public function getStrokeData(string $input): ?array
    {
        $trimmed = trim($input);
        if ($trimmed === '') {
            return null;
        }

        $char = mb_substr($trimmed, 0, 1, 'UTF-8');
        $cp = mb_ord($char, 'UTF-8');
        if ($cp === false || $cp < 0x3000) {
            return null;
        }

        $hex = str_pad(dechex($cp), 5, '0', STR_PAD_LEFT);
        $prefix = substr($hex, 0, 2);
        $cacheDir = storage_path('app/kanjivg/' . $prefix);
        $cachePath = $cacheDir . '/' . $hex . '.json';

        if (is_file($cachePath)) {
            $decoded = json_decode((string) file_get_contents($cachePath), true);
            if (is_array($decoded) && ! empty($decoded['strokes'])) {
                return $decoded;
            }
        }

        // On-demand fallback for newly added / non-Joyo Kanji
        $svg = $this->fetchKanjiVgSvg($hex);
        if ($svg === null) {
            return null;
        }

        $parsed = $this->parseKanjiVgSvg($svg, $char, $hex);
        if ($parsed === null) {
            return null;
        }

        if (! is_dir($cacheDir)) {
            @mkdir($cacheDir, 0775, true);
        }
        @file_put_contents($cachePath, json_encode($parsed, JSON_UNESCAPED_UNICODE));

        return $parsed;
    }

    private function fetchKanjiVgSvg(string $hex): ?string
    {
        $urls = [
            "https://raw.githubusercontent.com/KanjiVG/kanjivg/master/kanji/{$hex}.svg",
            "https://cdn.jsdelivr.net/gh/KanjiVG/kanjivg@master/kanji/{$hex}.svg",
        ];

        foreach ($urls as $url) {
            try {
                $response = Http::timeout(6)
                    ->withHeaders(['User-Agent' => 'NihongoDrill/1.0'])
                    ->get($url);

                if ($response->successful() && str_contains($response->body(), '<path')) {
                    return $response->body();
                }
            } catch (\Throwable) {
                // Try next mirror
            }
        }

        return null;
    }

    /**
     * @return array{char: string, codepoint: string, stroke_count: int, strokes: array<int, array<string, mixed>>}|null
     */
    private function parseKanjiVgSvg(string $svg, string $char, string $hex): ?array
    {
        $paths = [];
        if (preg_match_all('/<path\b[^>]*>/i', $svg, $pathMatches)) {
            foreach ($pathMatches[0] as $tag) {
                if (preg_match('/\bd="([^"]+)"/', $tag, $dm)) {
                    if (preg_match('/id="kvg:[^"]*-s(\d+)"/', $tag, $sm)) {
                        $paths[(int) $sm[1]] = $dm[1];
                    } else {
                        $paths[] = $dm[1];
                    }
                }
            }
        }

        if (empty($paths)) {
            return null;
        }
        ksort($paths);

        $numbers = [];
        if (preg_match_all('/<text\b[^>]*transform="matrix\([^)]*\s+([\d.]+)\s+([\d.]+)\)"[^>]*>\s*(\d+)\s*<\/text>/i', $svg, $numMatches, PREG_SET_ORDER)) {
            foreach ($numMatches as $nm) {
                $idx = (int) $nm[3];
                $numbers[$idx] = [round((float) $nm[1], 1), round((float) $nm[2], 1)];
            }
        }

        $strokes = [];
        $seq = 1;
        foreach ($paths as $strokeNum => $d) {
            $coord = $numbers[$strokeNum] ?? $numbers[$seq] ?? null;
            $item = ['d' => $d];
            if ($coord !== null) {
                $item['n'] = $coord;
            }
            $strokes[] = $item;
            $seq++;
        }

        return [
            'char' => $char,
            'codepoint' => $hex,
            'stroke_count' => count($strokes),
            'strokes' => $strokes,
        ];
    }
}
