<?php

namespace App\Models;

use App\Support\KanaRomaji;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class Kanji extends Model
{
    public const CACHE_KEY = 'kanjis.active.v2';
    public const LEVELS = ['N5', 'N4', 'N3', 'N2', 'N1'];

    public const LEVEL_DESCRIPTIONS = [
        'N5' => 'Kanji N5 — 115 kanji dasar standar ujian JLPT N5 (kehidupan sehari-hari, angka, waktu, alam, & aktivitas dasar).',
        'N4' => 'Kanji N4 — 195 kanji percakapan harian & sekolah/kerja (kumulatif 310 kanji bersama N5).',
        'N3' => 'Kanji N3 — 372 kanji jembatan menengah untuk artikel & berita ringan (kumulatif 682 kanji).',
        'N2' => 'Kanji N2 — 398 kanji berita, bisnis, sosial, dan bacaan tingkat lanjut (kumulatif 1.080 kanji).',
        'N1' => 'Kanji N1 — 1.307 kanji mahir, Jōyō & non-Jōyō standar ujian JLPT N1 (kumulatif 2.387 kanji).',
    ];

    protected $table = 'kanjis';

    protected $fillable = [
        'character',
        'level',
        'meaning',
        'onyomi',
        'kunyomi',
        'stroke_count',
        'example_word',
        'is_active',
    ];

    protected $casts = [
        'stroke_count' => 'integer',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $kanji): void {
            if (($kanji->stroke_count === null || $kanji->isDirty('character')) && is_string($kanji->character) && trim($kanji->character) !== '') {
                $first = mb_substr(trim($kanji->character), 0, 1, 'UTF-8');
                $cp = mb_ord($first, 'UTF-8');
                if ($cp !== false && $cp >= 0x3000) {
                    $hex = str_pad(dechex($cp), 5, '0', STR_PAD_LEFT);
                    $cachePath = storage_path('app/kanjivg/' . substr($hex, 0, 2) . '/' . $hex . '.json');
                    if (is_file($cachePath)) {
                        $decoded = json_decode((string) file_get_contents($cachePath), true);
                        if (! empty($decoded['stroke_count'])) {
                            $kanji->stroke_count = (int) $decoded['stroke_count'];
                        }
                    }
                }
            }
        });

        static::saved(fn () => self::clearCaches());
        static::deleted(fn () => self::clearCaches());
    }

    public static function clearCaches(): void
    {
        Cache::forget(self::CACHE_KEY);
        foreach (self::LEVELS as $lvl) {
            Cache::forget(self::CACHE_KEY . '.payload.' . $lvl);
        }
    }

    public static function getActiveKanjis(): Collection
    {
        $query = fn (): Collection => self::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->toBase()
            ->get(['id', 'character', 'level', 'meaning', 'onyomi', 'kunyomi', 'stroke_count', 'example_word']);

        return Cache::remember(self::CACHE_KEY, now()->addMinutes(10), $query);
    }

    /**
     * @return array{level: string, desc: string, total: int, items: array<int, array<string, mixed>>}
     */
    public static function getLevelPayload(string $level, string $search = ''): array
    {
        $normalizedLevel = in_array($level, self::LEVELS, true) ? $level : 'N5';

        if ($search === '') {
            return Cache::remember(
                self::CACHE_KEY . '.payload.' . $normalizedLevel,
                now()->addMinutes(10),
                fn (): array => self::buildLevelPayload($normalizedLevel, '')
            );
        }

        return self::buildLevelPayload($normalizedLevel, $search);
    }

    /**
     * @return array{level: string, desc: string, total: int, items: array<int, array<string, mixed>>}
     */
    private static function buildLevelPayload(string $normalizedLevel, string $search): array
    {
        $all = self::getActiveKanjis()->where('level', $normalizedLevel);

        if ($search !== '') {
            $needle = mb_strtolower(trim($search));
            $all = $all->filter(function (object $k) use ($needle): bool {
                $onRomaji = mb_strtolower(KanaRomaji::toRomaji($k->onyomi));
                $kunRomaji = mb_strtolower(KanaRomaji::toRomaji($k->kunyomi));

                return str_contains(mb_strtolower($k->character), $needle)
                    || str_contains(mb_strtolower($k->meaning), $needle)
                    || str_contains(mb_strtolower((string) $k->onyomi), $needle)
                    || str_contains(mb_strtolower((string) $k->kunyomi), $needle)
                    || str_contains($onRomaji, $needle)
                    || str_contains($kunRomaji, $needle);
            });
        }

        $items = $all->values()->map(function (object $k): array {
            $on = ($k->onyomi !== null && trim($k->onyomi) !== '') ? $k->onyomi : '—';
            $kun = ($k->kunyomi !== null && trim($k->kunyomi) !== '') ? $k->kunyomi : '—';

            return [
                'id' => $k->id,
                'k' => $k->character,
                'level' => $k->level,
                'meaning' => $k->meaning,
                'on' => $on,
                'on_romaji' => $on !== '—' ? KanaRomaji::toRomaji($on) : '',
                'kun' => $kun,
                'kun_romaji' => $kun !== '—' ? KanaRomaji::toRomaji($kun) : '',
                'strokes' => $k->stroke_count,
                'example' => $k->example_word,
            ];
        })->all();

        return [
            'level' => $normalizedLevel,
            'desc' => self::LEVEL_DESCRIPTIONS[$normalizedLevel] ?? '',
            'total' => count($items),
            'items' => $items,
        ];
    }

    /**
     * Build a randomized drill batch for Modul Hafalan Kanji with 3 distinct distractors per question.
     *
     * @return array{total: int, level: string, difficulty: string, mode: string, items: array<int, array<string, mixed>>}
     */
    public static function getDrillBatch(
        string $level = 'N5',
        string $difficulty = 'all',
        string $mode = 'reading',
        int $limit = 30
    ): array {
        $normalizedLevel = ($level === 'all' || in_array($level, self::LEVELS, true)) ? $level : 'N5';
        $normalizedDiff = in_array($difficulty, ['all', 'easy', 'medium', 'hard'], true) ? $difficulty : 'all';
        $normalizedMode = in_array($mode, ['reading', 'meaning', 'kanji'], true) ? $mode : 'reading';
        $safeLimit = max(5, min(50, $limit));

        $allActive = self::getActiveKanjis();

        // Filter by JLPT level
        $levelPool = $normalizedLevel === 'all'
            ? $allActive
            : $allActive->where('level', $normalizedLevel);

        // Filter by stroke difficulty
        $filtered = $levelPool->filter(function (object $k) use ($normalizedDiff): bool {
            if ($normalizedDiff === 'all') {
                return true;
            }
            $sc = (int) ($k->stroke_count ?? 0);
            if ($sc <= 0) {
                return false;
            }

            return match ($normalizedDiff) {
                'easy' => $sc <= 6,
                'medium' => $sc >= 7 && $sc <= 12,
                'hard' => $sc >= 13,
                default => true,
            };
        });

        // For reading mode, ensure the kanji has at least one reading
        if ($normalizedMode === 'reading') {
            $filtered = $filtered->filter(fn (object $k): bool => trim((string) $k->onyomi) !== '' || trim((string) $k->kunyomi) !== '');
        }

        $filtered = $filtered->values();
        $total = $filtered->count();

        if ($total === 0) {
            return [
                'total' => 0,
                'level' => $normalizedLevel,
                'difficulty' => $normalizedDiff,
                'mode' => $normalizedMode,
                'items' => [],
            ];
        }

        // Distractor pool prioritizes the filtered slice, then level pool, then full active pool
        $distractorSource = $total >= 8
            ? $filtered
            : ($levelPool->count() >= 8 ? $levelPool->values() : $allActive->values());

        $distractorArr = $distractorSource->all();
        $distractorLen = count($distractorArr);
        $picked = $filtered->shuffle()->take($safeLimit);
        $items = [];

        foreach ($picked as $k) {
            $on = ($k->onyomi !== null && trim($k->onyomi) !== '') ? trim($k->onyomi) : '—';
            $kun = ($k->kunyomi !== null && trim($k->kunyomi) !== '') ? trim($k->kunyomi) : '—';
            $onRomaji = $on !== '—' ? KanaRomaji::toRomaji($on) : '';
            $kunRomaji = $kun !== '—' ? KanaRomaji::toRomaji($kun) : '';

            $correctOption = self::formatDrillOption($k, $normalizedMode, $on, $onRomaji, $kun, $kunRomaji);
            $usedValues = [$correctOption['value'] => true];
            $usedLabels = [mb_strtolower($correctOption['label']) => true];

            $distractors = [];
            $attempts = 0;
            $maxAttempts = min(60, $distractorLen * 2);
            while (count($distractors) < 3 && $attempts < $maxAttempts && $distractorLen > 0) {
                $attempts++;
                $cand = $distractorArr[mt_rand(0, $distractorLen - 1)];
                if ($cand->id === $k->id || $cand->character === $k->character) {
                    continue;
                }
                $cOn = ($cand->onyomi !== null && trim($cand->onyomi) !== '') ? trim($cand->onyomi) : '—';
                $cKun = ($cand->kunyomi !== null && trim($cand->kunyomi) !== '') ? trim($cand->kunyomi) : '—';
                if ($normalizedMode === 'reading' && $cOn === '—' && $cKun === '—') {
                    continue;
                }
                $cOnR = $cOn !== '—' ? KanaRomaji::toRomaji($cOn) : '';
                $cKunR = $cKun !== '—' ? KanaRomaji::toRomaji($cKun) : '';
                $opt = self::formatDrillOption($cand, $normalizedMode, $cOn, $cOnR, $cKun, $cKunR);

                $labelKey = mb_strtolower($opt['label']);
                if (isset($usedValues[$opt['value']]) || isset($usedLabels[$labelKey])) {
                    continue;
                }
                $usedValues[$opt['value']] = true;
                $usedLabels[$labelKey] = true;
                $distractors[] = $opt;
            }

            $options = array_merge([$correctOption], $distractors);
            shuffle($options);

            $items[] = [
                'id' => $k->id,
                'k' => $k->character,
                'level' => $k->level,
                'strokes' => $k->stroke_count,
                'meaning' => $k->meaning,
                'on' => $on,
                'on_romaji' => $onRomaji,
                'kun' => $kun,
                'kun_romaji' => $kunRomaji,
                'answer' => $correctOption['value'],
                'options' => $options,
            ];
        }

        return [
            'total' => $total,
            'level' => $normalizedLevel,
            'difficulty' => $normalizedDiff,
            'mode' => $normalizedMode,
            'items' => $items,
        ];
    }

    /**
     * @return array{value: string, label: string, sub: string}
     */
    private static function formatDrillOption(
        object $k,
        string $mode,
        string $on,
        string $onRomaji,
        string $kun,
        string $kunRomaji
    ): array {
        if ($mode === 'kanji') {
            return [
                'value' => $k->character,
                'label' => $k->character,
                'sub' => '',
            ];
        }

        if ($mode === 'reading') {
            // Primary Romaji answer (prefer Onyomi, fallback to Kunyomi), clean of okurigana dots/hyphens
            $primaryKana = $on !== '—' ? $on : $kun;
            $primaryRomaji = $on !== '—' ? $onRomaji : $kunRomaji;
            $shortKana = implode('・', array_slice(explode('・', $primaryKana), 0, 2));

            $romajiParts = array_values(array_unique(array_filter(array_map(
                fn (string $part): string => trim(str_replace(['.', '-'], '', $part)),
                array_slice(explode(' · ', $primaryRomaji), 0, 2)
            ))));
            $cleanRomaji = implode(' · ', $romajiParts);

            return [
                'value' => $cleanRomaji !== '' ? $cleanRomaji : $shortKana,
                'label' => $cleanRomaji !== '' ? $cleanRomaji : $shortKana,
                'sub' => $shortKana,
            ];
        }

        // Default: meaning
        return [
            'value' => $k->meaning,
            'label' => $k->meaning,
            'sub' => '',
        ];
    }

    /**
     * Build a randomized batch for Modul Latihan Menulis Kanji, embedding authentic KanjiVG strokes
     * directly from local storage so every Kanji loads instantaneously without extra per-Kanji fetches.
     *
     * @return array{total: int, level: string, difficulty: string, items: array<int, array<string, mixed>>}
     */
    public static function getWritingBatch(
        string $level = 'N5',
        string $difficulty = 'all',
        int $limit = 20
    ): array {
        $normalizedLevel = ($level === 'all' || in_array($level, self::LEVELS, true)) ? $level : 'N5';
        $normalizedDiff = in_array($difficulty, ['all', 'easy', 'medium', 'hard'], true) ? $difficulty : 'all';
        $safeLimit = max(5, min(30, $limit));

        $allActive = self::getActiveKanjis();
        $levelPool = $normalizedLevel === 'all'
            ? $allActive
            : $allActive->where('level', $normalizedLevel);

        $filtered = $levelPool->filter(function (object $k) use ($normalizedDiff): bool {
            if ($normalizedDiff === 'all') {
                return true;
            }
            $sc = (int) ($k->stroke_count ?? 0);
            if ($sc <= 0) {
                return false;
            }

            return match ($normalizedDiff) {
                'easy' => $sc <= 6,
                'medium' => $sc >= 7 && $sc <= 12,
                'hard' => $sc >= 13,
                default => true,
            };
        })->values();

        $total = $filtered->count();
        if ($total === 0) {
            return [
                'total' => 0,
                'level' => $normalizedLevel,
                'difficulty' => $normalizedDiff,
                'items' => [],
            ];
        }

        $items = [];
        foreach ($filtered->shuffle() as $k) {
            if (count($items) >= $safeLimit) {
                break;
            }

            $first = mb_substr(trim($k->character), 0, 1, 'UTF-8');
            $cp = mb_ord($first, 'UTF-8');
            if ($cp === false || $cp < 0x3000) {
                continue;
            }
            $hex = str_pad(dechex($cp), 5, '0', STR_PAD_LEFT);
            $cachePath = storage_path('app/kanjivg/' . substr($hex, 0, 2) . '/' . $hex . '.json');
            if (! is_file($cachePath)) {
                continue;
            }

            $vg = json_decode((string) file_get_contents($cachePath), true);
            if (! is_array($vg) || empty($vg['strokes'])) {
                continue;
            }

            $on = ($k->onyomi !== null && trim($k->onyomi) !== '') ? trim($k->onyomi) : '—';
            $kun = ($k->kunyomi !== null && trim($k->kunyomi) !== '') ? trim($k->kunyomi) : '—';

            $items[] = [
                'id' => $k->id,
                'k' => $k->character,
                'level' => $k->level,
                'meaning' => $k->meaning,
                'on' => $on,
                'on_romaji' => $on !== '—' ? KanaRomaji::toRomaji($on) : '',
                'kun' => $kun,
                'kun_romaji' => $kun !== '—' ? KanaRomaji::toRomaji($kun) : '',
                'stroke_count' => count($vg['strokes']),
                'strokes' => $vg['strokes'],
            ];
        }

        return [
            'total' => $total,
            'level' => $normalizedLevel,
            'difficulty' => $normalizedDiff,
            'items' => $items,
        ];
    }
}
