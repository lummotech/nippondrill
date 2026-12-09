<?php

namespace App\Models;

use App\Support\KanaRomaji;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class Kotoba extends Model
{
    public const CACHE_KEY = 'kotobas.active.v1';
    public const COUNTS_CACHE_KEY = 'kotobas.counts.v1';

    public const PRIMARY_CATEGORIES = ['harian', 'kaigo', 'restoran', 'konstruksi', 'pabrik'];
    public const EXTRA_CATEGORIES = ['pertanian', 'perhotelan', 'kebersihan', 'perikanan'];
    public const CATEGORIES = [
        'harian',
        'kaigo',
        'restoran',
        'konstruksi',
        'pabrik',
        'pertanian',
        'perhotelan',
        'kebersihan',
        'perikanan',
    ];

    public const CATEGORY_LABELS = [
        'semua' => 'Semua SSW',
        'harian' => 'Harian',
        'kaigo' => 'Kaigo',
        'restoran' => 'Restoran',
        'konstruksi' => 'Konstruksi',
        'pabrik' => 'Pabrik',
        'pertanian' => 'Pertanian',
        'perhotelan' => 'Perhotelan',
        'kebersihan' => 'Kebersihan',
        'perikanan' => 'Perikanan',
    ];

    public const CATEGORY_ICONS = [
        'semua' => 'apps',
        'harian' => 'forum',
        'kaigo' => 'elderly',
        'restoran' => 'restaurant',
        'konstruksi' => 'construction',
        'pabrik' => 'precision_manufacturing',
        'pertanian' => 'agriculture',
        'perhotelan' => 'hotel',
        'kebersihan' => 'cleaning_services',
        'perikanan' => 'set_meal',
    ];

    public const CATEGORY_JP = [
        'semua' => '全分野',
        'harian' => '日常',
        'kaigo' => '介護',
        'restoran' => '飲食',
        'konstruksi' => '建設',
        'pabrik' => '工場',
        'pertanian' => '農業',
        'perhotelan' => '宿泊',
        'kebersihan' => '清掃',
        'perikanan' => '漁業',
    ];

    public const CATEGORY_DESCRIPTIONS = [
        'semua' => 'Menampilkan kosakata gabungan dari seluruh bidang SSW (Tokutei Ginou) & percakapan kerja harian.',
        'harian' => 'Kosakata dasar yang paling sering dipakai di tempat kerja Jepang dan kehidupan sehari-hari.',
        'kaigo' => 'Kosakata khusus bidang perawatan lansia & keperawatan (Kaigo / 介護 SSW).',
        'restoran' => 'Kosakata khusus bidang pengolahan makanan, dapur, dan layanan restoran (Inshoku / 飲食 SSW).',
        'konstruksi' => 'Kosakata khusus keselamatan kerja, peralatan, dan lapangan konstruksi (Kensetsu / 建設 SSW).',
        'pabrik' => 'Kosakata khusus manufaktur, inspeksi kualitas, mesin, dan lini pabrik (Koujou / 工場 SSW).',
        'pertanian' => 'Kosakata khusus bidang pertanian, perkebunan, dan peternakan (Nougyou / 農業 SSW).',
        'perhotelan' => 'Kosakata khusus bidang akomodasi, resepsionis, dan layanan perhotelan (Shukuhaku / 宿泊 SSW).',
        'kebersihan' => 'Kosakata khusus bidang pembersihan gedung dan sanitasi (Building Cleaning / ビルクリーニング SSW).',
        'perikanan' => 'Kosakata khusus bidang perikanan, pelabuhan, dan budidaya laut (Gyogyou / 漁業 SSW).',
    ];

    protected $table = 'kotobas';

    protected $fillable = [
        'word',
        'reading',
        'mora_count',
        'romaji',
        'meaning',
        'category',
        'example_jp',
        'example_len',
        'example_id',
        'is_active',
    ];

    protected $casts = [
        'mora_count' => 'integer',
        'example_len' => 'integer',
        'is_active' => 'boolean',
    ];

    private static function stripJapaneseQuotes(string $text): string
    {
        $noSpace = preg_replace('/\s+/u', '', trim($text)) ?? '';

        return preg_replace('/^[「」『』"\']+|[「」『』"\']+$/u', '', $noSpace) ?? $noSpace;
    }

    public static function computeExampleLength(?string $exampleJp, ?string $exampleId): int
    {
        $jp = trim((string) $exampleJp);
        $id = trim((string) $exampleId);
        if ($jp === '' || $id === '') {
            return 0;
        }
        $clean = self::stripJapaneseQuotes($jp);

        return min(65535, mb_strlen($clean));
    }

    public static function bustCaches(): void
    {
        Cache::forget(self::CACHE_KEY);
        Cache::forget(self::COUNTS_CACHE_KEY);
        Cache::forever('kotobas.version', (int) Cache::get('kotobas.version', 1) + 1);
    }

    private static function cacheVersion(): int
    {
        return (int) Cache::get('kotobas.version', 1);
    }

    protected static function booted(): void
    {
        static::saving(function (self $kotoba): void {
            if (trim((string) $kotoba->romaji) === '' && trim((string) $kotoba->reading) !== '') {
                $kotoba->romaji = KanaRomaji::toRomaji($kotoba->reading);
            }
            $kotoba->mora_count = min(255, count(self::tokenizeKanaMora((string) $kotoba->reading)));
            $kotoba->example_len = self::computeExampleLength($kotoba->example_jp, $kotoba->example_id);
        });

        static::saved(fn () => self::bustCaches());
        static::deleted(fn () => self::bustCaches());
    }

    /** @var array<string, true>|null */
    private static ?array $audioFileSet = null;

    public static function audioHash(string $text): string
    {
        return substr(sha1(trim($text)), 0, 16);
    }

    public static function audioUrlFor(?string $text, ?int $kotobaId = null, string $type = 'word'): ?string
    {
        $clean = trim((string) $text);
        if ($clean === '') {
            return null;
        }

        if (self::$audioFileSet === null) {
            self::$audioFileSet = Cache::remember('kotobas.audio_files.v1', now()->addSeconds(90), function (): array {
                $set = [];
                $dir = public_path('audio/kotoba');
                if (is_dir($dir)) {
                    foreach (scandir($dir) ?: [] as $file) {
                        if (str_ends_with($file, '.mp3')) {
                            $set[$file] = true;
                        }
                    }
                }

                return $set;
            });
        }

        $filename = self::audioHash($clean) . '.mp3';
        if (isset(self::$audioFileSet[$filename])) {
            return asset('audio/kotoba/' . $filename);
        }

        if ($kotobaId !== null) {
            return route('kotoba.audio', ['kotoba' => $kotobaId, 'type' => $type]);
        }

        return null;
    }

    public static function clearAudioFileSetCache(): void
    {
        self::$audioFileSet = null;
        Cache::forget('kotobas.audio_files.v1');
    }

    /**
     * Fast SQL-grouped counts per SSW category (cached across environments, auto-busted on write).
     *
     * @return array<string, int>
     */
    public static function getCategoryCounts(): array
    {
        return Cache::remember(self::COUNTS_CACHE_KEY, now()->addMinutes(10), function (): array {
            $grouped = self::query()
                ->where('is_active', true)
                ->selectRaw('category, COUNT(*) as cnt')
                ->groupBy('category')
                ->pluck('cnt', 'category')
                ->all();

            $counts = ['semua' => 0];
            foreach (self::CATEGORIES as $cat) {
                $c = (int) ($grouped[$cat] ?? 0);
                $counts[$cat] = $c;
                $counts['semua'] += $c;
            }

            return $counts;
        });
    }

    /**
     * Format a Kotoba Eloquent row for public JSON & Blade views.
     *
     * @return array<string, mixed>
     */
    public static function formatPublicItem(self $k): array
    {
        $exJp = (string) ($k->example_jp ?? '');

        return [
            'id' => $k->id,
            'word' => $k->word,
            'reading' => $k->reading,
            'romaji' => $k->romaji,
            'meaning' => $k->meaning,
            'cat' => $k->category,
            'catLabel' => self::CATEGORY_LABELS[$k->category] ?? ucfirst($k->category),
            'example' => $exJp,
            'exampleId' => (string) ($k->example_id ?? ''),
            'audioUrl' => self::audioUrlFor($k->word, $k->id, 'word') ?? '',
            'exampleAudioUrl' => $exJp !== '' ? (self::audioUrlFor($exJp, $k->id, 'example') ?? '') : '',
        ];
    }

    public static function getActiveKotobas(): Collection
    {
        $query = fn (): Collection => self::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get(['id', 'word', 'reading', 'romaji', 'meaning', 'category', 'example_jp', 'example_id']);

        if (app()->isProduction()) {
            return Cache::remember(self::CACHE_KEY, now()->addMinutes(15), $query);
        }

        return $query();
    }

    /**
     * Server-side paginated & searchable category payload (scales cleanly to 30,000+ rows).
     *
     * @return array{category: string, label: string, desc: string, total: int, page: int, perPage: int, hasMore: bool, items: array<int, array<string, mixed>>}
     */
    public static function getCategoryPayload(
        string $category = 'semua',
        string $search = '',
        int $page = 1,
        int $perPage = 60
    ): array {
        $normalizedCat = ($category === 'semua' || in_array($category, self::CATEGORIES, true)) ? $category : 'semua';
        $safePage = max(1, $page);
        $safePerPage = max(12, min(120, $perPage));
        $needle = trim($search);

        $query = self::query()->where('is_active', true);

        if ($normalizedCat !== 'semua') {
            $query->where('category', $normalizedCat);
        }

        if ($needle !== '') {
            $like = '%' . addcslashes($needle, '%_\\') . '%';
            $query->where(function ($sub) use ($like): void {
                $sub->where('word', 'like', $like)
                    ->orWhere('reading', 'like', $like)
                    ->orWhere('romaji', 'like', $like)
                    ->orWhere('meaning', 'like', $like);
            });
        }

        $total = $needle === ''
            ? (self::getCategoryCounts()[$normalizedCat] ?? 0)
            : (clone $query)->count();
        $offset = ($safePage - 1) * $safePerPage;

        $rows = $query
            ->orderBy('id')
            ->offset($offset)
            ->limit($safePerPage)
            ->get(['id', 'word', 'reading', 'romaji', 'meaning', 'category', 'example_jp', 'example_id']);

        $items = $rows->map(fn (self $k): array => self::formatPublicItem($k))->all();

        return [
            'category' => $normalizedCat,
            'label' => self::CATEGORY_LABELS[$normalizedCat] ?? 'Semua SSW',
            'desc' => self::CATEGORY_DESCRIPTIONS[$normalizedCat] ?? '',
            'total' => $total,
            'page' => $safePage,
            'perPage' => $safePerPage,
            'hasMore' => ($offset + count($items)) < $total,
            'items' => $items,
        ];
    }

    /**
     * Ultra-fast randomized drill batch using indexed random-ID seeks (never plucks 30,000 IDs
     * and never shuffles Eloquent models inside loops — runs in ~5-15ms!).
     *
     * @return array{total: int, category: string, mode: string, items: array<int, array<string, mixed>>}
     */
    public static function getDrillBatch(
        string $category = 'semua',
        string $mode = 'romaji',
        int $limit = 30
    ): array {
        $normalizedCat = ($category === 'semua' || in_array($category, self::CATEGORIES, true)) ? $category : 'semua';
        $normalizedMode = in_array($mode, ['romaji', 'meaning', 'word'], true) ? $mode : 'romaji';
        $safeLimit = max(5, min(50, $limit));

        $baseFilter = function () use ($normalizedCat) {
            $q = self::query()->where('is_active', true);
            if ($normalizedCat !== 'semua') {
                $q->where('category', $normalizedCat);
            }

            return $q;
        };

        $stats = self::getCachedRangeStats("drill.{$normalizedCat}", $baseFilter);
        $total = $stats['total'];

        if ($total === 0) {
            return [
                'total' => 0,
                'category' => $normalizedCat,
                'mode' => $normalizedMode,
                'items' => [],
            ];
        }

        $sampleCount = min($total, max(96, $safeLimit * 3));
        $sampledRows = self::sampleRowsFast($baseFilter, $stats, $sampleCount);

        $distractorRows = $sampledRows;
        if ($distractorRows->count() < 8) {
            $allStats = self::getCachedRangeStats('drill.semua', fn () => self::query()->where('is_active', true));
            $distractorRows = self::sampleRowsFast(fn () => self::query()->where('is_active', true), $allStats, 40);
        }

        // Pre-format distractor pool ONCE into plain arrays for O(1) mt_rand lookup (0 nested shuffles!)
        $poolFormatted = [];
        foreach ($distractorRows as $cand) {
            $opt = self::formatOption($cand, $normalizedMode);
            $poolFormatted[] = [
                'id' => $cand->id,
                'word' => $cand->word,
                'opt' => $opt,
                'labelKey' => mb_strtolower($opt['label']),
            ];
        }
        $poolLen = count($poolFormatted);

        $picked = $sampledRows->take($safeLimit);
        $items = [];

        foreach ($picked as $k) {
            $correctOpt = self::formatOption($k, $normalizedMode);
            $usedValues = [$correctOpt['value'] => true];
            $usedLabels = [mb_strtolower($correctOpt['label']) => true];

            $distractors = [];
            $attempts = 0;
            $maxAttempts = min(60, $poolLen * 2);
            while (count($distractors) < 3 && $attempts < $maxAttempts && $poolLen > 0) {
                $attempts++;
                $cand = $poolFormatted[mt_rand(0, $poolLen - 1)];
                if ($cand['id'] === $k->id || $cand['word'] === $k->word) {
                    continue;
                }
                if (isset($usedValues[$cand['opt']['value']]) || isset($usedLabels[$cand['labelKey']])) {
                    continue;
                }
                $usedValues[$cand['opt']['value']] = true;
                $usedLabels[$cand['labelKey']] = true;
                $distractors[] = $cand['opt'];
            }

            $options = array_merge([$correctOpt], $distractors);
            shuffle($options);

            $base = self::formatPublicItem($k);
            $base['answer'] = $correctOpt['value'];
            $base['options'] = $options;
            $items[] = $base;
        }

        return [
            'total' => $total,
            'category' => $normalizedCat,
            'mode' => $normalizedMode,
            'items' => $items,
        ];
    }

    /**
     * Cache {total, minId, maxId} for any filtered query using version-keyed cache.
     *
     * @return array{total: int, minId: int, maxId: int}
     */
    private static function getCachedRangeStats(string $bucketKey, callable $queryFactory): array
    {
        $cacheKey = 'kotobas.range.v' . self::cacheVersion() . '.' . $bucketKey;

        return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($queryFactory): array {
            $row = $queryFactory()->selectRaw('COUNT(*) as cnt, MIN(id) as min_id, MAX(id) as max_id')->first();

            return [
                'total' => (int) ($row->cnt ?? 0),
                'minId' => (int) ($row->min_id ?? 0),
                'maxId' => (int) ($row->max_id ?? 0),
            ];
        });
    }

    /**
     * Sample N randomized rows in O(1) SQL time using indexed ID range seeks for large pools (> 1200)
     * and tiny ID pluck for compact pools (<= 1200).
     *
     * @param  array{total: int, minId: int, maxId: int}  $stats
     */
    private static function sampleRowsFast(callable $queryFactory, array $stats, int $sampleCount): Collection
    {
        $cols = ['id', 'word', 'reading', 'romaji', 'meaning', 'category', 'example_jp', 'example_id'];
        $total = $stats['total'];
        if ($total <= 0) {
            return collect();
        }

        // Small/medium pool (<= 1200): plucking <= 1200 ints via covering index takes < 1ms
        if ($total <= 1200) {
            $allIds = $queryFactory()->pluck('id')->all();
            $pickedIds = self::pickRandomIds($allIds, min($total, $sampleCount));

            return self::query()
                ->whereIn('id', $pickedIds)
                ->get($cols)
                ->shuffle()
                ->values();
        }

        // Large pool (> 1200): 4 fast indexed random-ID range seeks (~2ms total instead of 30k full pluck!)
        $minId = $stats['minId'];
        $maxId = max($minId, $stats['maxId']);
        $slices = 4;
        $perSlice = (int) ceil(($sampleCount * 1.25) / $slices);
        $collected = [];

        for ($s = 0; $s < $slices; $s++) {
            $pivot = mt_rand($minId, $maxId);
            $rows = $queryFactory()
                ->where('id', '>=', $pivot)
                ->orderBy('id')
                ->limit($perSlice)
                ->get($cols);

            foreach ($rows as $r) {
                $collected[$r->id] = $r;
            }
        }

        if (count($collected) < $sampleCount) {
            $extra = $queryFactory()
                ->where('id', '>=', $minId)
                ->orderBy('id')
                ->limit($sampleCount)
                ->get($cols);
            foreach ($extra as $r) {
                $collected[$r->id] = $r;
            }
        }

        return collect(array_values($collected))->shuffle()->values();
    }

    /**
     * @param  array<int, int>  $ids
     * @return array<int, int>
     */
    private static function pickRandomIds(array $ids, int $count): array
    {
        $n = count($ids);
        if ($n === 0) {
            return [];
        }
        if ($count >= $n) {
            shuffle($ids);
            return $ids;
        }

        $keys = (array) array_rand($ids, $count);
        $picked = [];
        foreach ($keys as $key) {
            $picked[] = $ids[$key];
        }

        return $picked;
    }

    /**
     * Build a randomized word/sentence arranging batch for Latihan Menyusun Kata
     * with STRICT, NON-OVERLAPPING difficulty tiers so easy items never leak into hard
     * and hard items never leak into easy.
     *
     * Kana mode:
     *   - easy   : strictly 2–3 morae, 0 distractors
     *   - medium : strictly 4–5 morae, +2 distractors
     *   - hard   : strictly 6–9 morae, +3 phonetically confusable distractors
     *
     * Kalimat mode:
     *   - easy   : strictly 6–16 chars, 3–4 chunks
     *   - medium : strictly 17–26 chars, 4–6 chunks
     *   - hard   : strictly 27–65 chars, 5–8 chunks
     *
     * @return array{total: int, category: string, mode: string, difficulty: string, items: array<int, array<string, mixed>>}
     */
    public static function getSusunKataBatch(
        string $category = 'semua',
        string $mode = 'kana',
        string $difficulty = 'medium',
        int $limit = 30
    ): array {
        $normalizedCat = ($category === 'semua' || in_array($category, self::CATEGORIES, true)) ? $category : 'semua';
        $normalizedMode = in_array($mode, ['kana', 'kalimat'], true) ? $mode : 'kana';
        $normalizedDiff = in_array($difficulty, ['easy', 'medium', 'hard'], true) ? $difficulty : 'medium';
        $safeLimit = max(5, min(50, $limit));

        $baseFilter = function () use ($normalizedCat, $normalizedMode, $normalizedDiff) {
            $q = self::query()->where('is_active', true);
            if ($normalizedCat !== 'semua') {
                $q->where('category', $normalizedCat);
            }

            if ($normalizedMode === 'kalimat') {
                // Uses covering index (is_active, [category], example_len, id) — zero CHAR_LENGTH full scan!
                match ($normalizedDiff) {
                    'easy' => $q->whereBetween('example_len', [6, 16]),
                    'medium' => $q->whereBetween('example_len', [17, 26]),
                    default => $q->whereBetween('example_len', [27, 65]),
                };
            } else {
                // Uses covering index (is_active, [category], mora_count, id) — zero CHAR_LENGTH full scan!
                match ($normalizedDiff) {
                    'easy' => $q->whereBetween('mora_count', [2, 3]),
                    'medium' => $q->whereBetween('mora_count', [4, 5]),
                    default => $q->whereBetween('mora_count', [6, 9]),
                };
            }

            return $q;
        };

        $stats = self::getCachedRangeStats("susun.{$normalizedCat}.{$normalizedMode}.{$normalizedDiff}", $baseFilter);
        $total = $stats['total'];

        if ($total === 0) {
            return [
                'total' => 0,
                'category' => $normalizedCat,
                'mode' => $normalizedMode,
                'difficulty' => $normalizedDiff,
                'items' => [],
            ];
        }

        $sampleCount = min($total, $normalizedMode === 'kalimat' ? max(120, $safeLimit * 4) : max(64, $safeLimit * 2));
        $rows = self::sampleRowsFast($baseFilter, $stats, $sampleCount);

        $hiraganaDistractors = [
            'あ', 'い', 'う', 'え', 'お', 'か', 'き', 'く', 'け', 'こ',
            'さ', 'し', 'す', 'せ', 'そ', 'た', 'ち', 'つ', 'て', 'と',
            'な', 'に', 'ぬ', 'ね', 'の', 'は', 'ひ', 'ふ', 'へ', 'ほ',
            'ま', 'み', 'む', 'め', 'も', 'や', 'ゆ', 'よ', 'ら', 'り',
            'る', 'れ', 'ろ', 'わ', 'ん', 'が', 'ぎ', 'ぐ', 'じ', 'ず',
            'だ', 'で', 'ど', 'ば', 'び', 'ぶ', 'ぱ', 'っ', 'きょ', 'しょ', 'ちゅ', 'りょ',
        ];
        $katakanaDistractors = [
            'ア', 'イ', 'ウ', 'エ', 'オ', 'カ', 'キ', 'ク', 'ケ', 'コ',
            'サ', 'シ', 'ス', 'セ', 'ソ', 'タ', 'チ', 'ツ', 'テ', 'ト',
            'ナ', 'ニ', 'ネ', 'ノ', 'ハ', 'ヒ', 'フ', 'ヘ', 'ホ', 'マ',
            'ミ', 'ム', 'メ', 'モ', 'ラ', 'リ', 'ル', 'レ', 'ロ', 'ン',
            'ガ', 'ギ', 'ジ', 'ズ', 'ダ', 'デ', 'ド', 'バ', 'パ', 'プ', 'ペ', 'ポ', 'ッ', 'ー',
        ];

        $items = [];

        foreach ($rows as $k) {
            if (count($items) >= $safeLimit) {
                break;
            }

            if ($normalizedMode === 'kalimat') {
                $sentence = trim((string) ($k->example_jp ?? ''));
                $sentenceId = trim((string) ($k->example_id ?? ''));
                if ($sentence === '' || $sentenceId === '') {
                    continue;
                }

                $cleanLen = mb_strlen(self::stripJapaneseQuotes($sentence));
                $lenOk = match ($normalizedDiff) {
                    'easy' => $cleanLen >= 6 && $cleanLen <= 16,
                    'medium' => $cleanLen >= 17 && $cleanLen <= 26,
                    default => $cleanLen >= 27 && $cleanLen <= 65,
                };
                if (! $lenOk) {
                    continue;
                }

                [$minChunks, $maxChunks] = match ($normalizedDiff) {
                    'easy' => [3, 4],
                    'medium' => [4, 6],
                    default => [5, 8],
                };

                $chunks = self::splitJapaneseSentenceChunks($sentence, $minChunks, $maxChunks);
                $chunkCount = count($chunks);
                if ($chunkCount < $minChunks || $chunkCount > $maxChunks) {
                    continue;
                }

                $tiles = self::shuffleEnsuringDifferentOrder($chunks);

                $entry = self::formatPublicItem($k);
                $entry['puzzleMode'] = 'kalimat';
                $entry['difficulty'] = $normalizedDiff;
                $entry['answerTokens'] = $chunks;
                $entry['answerText'] = implode('', $chunks);
                $entry['tiles'] = $tiles;
                $entry['distractorCount'] = 0;

                $items[] = $entry;
            } else {
                $tokens = self::tokenizeKanaMora((string) $k->reading);
                $tokCount = count($tokens);

                // Strict mutually exclusive mora bounds: Easy 2-3, Medium 4-5, Hard 6-9
                $moraOk = match ($normalizedDiff) {
                    'easy' => $tokCount >= 2 && $tokCount <= 3,
                    'medium' => $tokCount >= 4 && $tokCount <= 5,
                    default => $tokCount >= 6 && $tokCount <= 9,
                };
                if (! $moraOk) {
                    continue;
                }

                $distractorCount = match ($normalizedDiff) {
                    'easy' => 0,
                    'medium' => 2,
                    default => 3,
                };

                $isKatakana = (bool) preg_match('/[\x{30A0}-\x{30FF}]/u', $tokens[0]);
                $pool = $isKatakana ? $katakanaDistractors : $hiraganaDistractors;
                $extras = self::pickSusunDistractors($tokens, $pool, $distractorCount, $normalizedDiff === 'hard');

                $tiles = self::shuffleEnsuringDifferentOrder(array_merge($tokens, $extras));

                $entry = self::formatPublicItem($k);
                $entry['puzzleMode'] = 'kana';
                $entry['difficulty'] = $normalizedDiff;
                $entry['answerTokens'] = $tokens;
                $entry['answerText'] = implode('', $tokens);
                $entry['tiles'] = $tiles;
                $entry['distractorCount'] = count($extras);

                $items[] = $entry;
            }
        }

        return [
            'total' => $total,
            'category' => $normalizedCat,
            'mode' => $normalizedMode,
            'difficulty' => $normalizedDiff,
            'items' => $items,
        ];
    }

    /**
     * Pick distractor kana tiles. On hard difficulty, prioritize phonetically confusable
     * pairs (dakuten/handakuten/sokuon/yoon) so hard mode genuinely challenges spelling precision.
     *
     * @param  array<int, string>  $answerTokens
     * @param  array<int, string>  $pool
     * @return array<int, string>
     */
    private static function pickSusunDistractors(array $answerTokens, array $pool, int $count, bool $preferConfusables): array
    {
        if ($count <= 0) {
            return [];
        }

        $usedSet = array_flip($answerTokens);
        $extras = [];

        if ($preferConfusables) {
            $confusableMap = [
                'か' => 'が', 'が' => 'か', 'き' => 'ぎ', 'ぎ' => 'き', 'く' => 'ぐ', 'ぐ' => 'く',
                'け' => 'げ', 'げ' => 'け', 'こ' => 'ご', 'ご' => 'こ', 'さ' => 'ざ', 'ざ' => 'さ',
                'し' => 'じ', 'じ' => 'し', 'す' => 'ず', 'ず' => 'す', 'せ' => 'ぜ', 'ぜ' => 'せ',
                'そ' => 'ぞ', 'ぞ' => 'そ', 'た' => 'だ', 'だ' => 'た', 'て' => 'で', 'で' => 'て',
                'と' => 'ど', 'ど' => 'と', 'つ' => 'っ', 'っ' => 'つ', 'は' => 'ば', 'ば' => 'ぱ',
                'ぱ' => 'ば', 'ひ' => 'び', 'び' => 'ぴ', 'ふ' => 'ぶ', 'ぶ' => 'ぷ', 'ほ' => 'ぼ',
                'う' => 'お', 'お' => 'う', 'しゅ' => 'しょ', 'しょ' => 'しゅ', 'きゅ' => 'きょ', 'きょ' => 'きゅ',
                'ちゅ' => 'ちょ', 'ちょ' => 'ちゅ', 'りゅ' => 'りょ', 'りょ' => 'りゅ',
                'カ' => 'ガ', 'ガ' => 'カ', 'キ' => 'ギ', 'ク' => 'グ', 'シ' => 'ジ', 'ジ' => 'シ',
                'タ' => 'ダ', 'テ' => 'デ', 'ト' => 'ド', 'ツ' => 'ッ', 'ッ' => 'ツ', 'ハ' => 'バ',
                'バ' => 'パ', 'パ' => 'バ', 'フ' => 'ブ', 'ブ' => 'プ', 'ー' => 'ン', 'ン' => 'ー',
            ];
            $tokensCopy = $answerTokens;
            shuffle($tokensCopy);
            foreach ($tokensCopy as $tok) {
                $conf = $confusableMap[$tok] ?? null;
                if ($conf !== null && ! isset($usedSet[$conf])) {
                    $extras[] = $conf;
                    $usedSet[$conf] = true;
                    if (count($extras) >= $count) {
                        return $extras;
                    }
                }
            }
        }

        $poolCopy = $pool;
        shuffle($poolCopy);
        foreach ($poolCopy as $cand) {
            if (! isset($usedSet[$cand])) {
                $extras[] = $cand;
                $usedSet[$cand] = true;
                if (count($extras) >= $count) {
                    break;
                }
            }
        }

        return $extras;
    }

    /**
     * Split Hiragana/Katakana reading into authentic Japanese mora tokens
     * (keeping small yoon/vowel glides like ゃゅょぁぃぅぇぉ attached to their base kana).
     *
     * @return array<int, string>
     */
    public static function tokenizeKanaMora(string $reading): array
    {
        $clean = preg_replace('/[^\x{3041}-\x{3096}\x{30A1}-\x{30FC}]/u', '', trim($reading)) ?? '';
        if ($clean === '') {
            return [];
        }

        $chars = preg_split('//u', $clean, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $smallGlides = [
            'ゃ', 'ゅ', 'ょ', 'ぁ', 'ぃ', 'ぅ', 'ぇ', 'ぉ', 'ゎ',
            'ャ', 'ュ', 'ョ', 'ァ', 'ィ', 'ゥ', 'ェ', 'ォ', 'ヮ',
        ];
        $glideSet = array_flip($smallGlides);

        $tokens = [];
        foreach ($chars as $ch) {
            if (isset($glideSet[$ch]) && $tokens !== []) {
                $tokens[count($tokens) - 1] .= $ch;
            } else {
                $tokens[] = $ch;
            }
        }

        return $tokens;
    }

    /**
     * Split a Japanese example sentence into natural phrase chunks (bunsetsu-like)
     * tailored to the target chunk range for easy (3-4), medium (4-6), or hard (5-8).
     *
     * @return array<int, string>
     */
    public static function splitJapaneseSentenceChunks(string $sentence, int $minChunks = 3, int $maxChunks = 8): array
    {
        $clean = self::stripJapaneseQuotes($sentence);
        if ($clean === '' || mb_strlen($clean) < 6 || mb_strlen($clean) > 65) {
            return [];
        }

        // Primary split: after commas and Japanese phrase-ending particles (keeping compound particles like ことが / ことは intact)
        $marked = preg_replace(
            '/([一-龯々ぁ-んァ-ヶー0-9０-９]{1,10}?(?:から|まで|より|ので|には|では|とは|への|にも|でも|ながら|けど|けれど|のに|ため|ことが|ことは|ことを|ことに|ことで|[はがをにでへとものや、]))(?![はがをにでへとも])(?=[一-龯々ぁ-んァ-ヶ0-9０-９])/u',
            "$1\0",
            $clean
        ) ?? $clean;

        $rawParts = array_values(array_filter(explode("\0", $marked), static fn (string $p): bool => $p !== ''));

        // Merge tiny 1-char fragments into a neighbor
        $merged = [];
        foreach ($rawParts as $part) {
            if ($merged !== [] && (mb_strlen($part) <= 1 || mb_strlen($merged[count($merged) - 1]) <= 1)) {
                $merged[count($merged) - 1] .= $part;
            } else {
                $merged[] = $part;
            }
        }

        // Secondary split if sentence still has too few chunks (splits longest chunk cleanly at Kanji/Kana or predicate boundaries)
        $safety = 0;
        while (count($merged) < $minChunks && $safety < 6) {
            $safety++;
            $longestIdx = -1;
            $longestLen = 0;
            foreach ($merged as $i => $part) {
                $l = mb_strlen($part);
                if ($l > $longestLen) {
                    $longestLen = $l;
                    $longestIdx = $i;
                }
            }
            if ($longestIdx < 0 || $longestLen < 5) {
                break;
            }

            $piece = $merged[$longestIdx];
            $splitPos = null;

            // Try splitting right before common Japanese verb/polite endings or after て/で
            if (preg_match('/^(.{2,}?(?:て|で))(.{2,})$/u', $piece, $m)) {
                $splitPos = mb_strlen($m[1]);
            } elseif (preg_match('/^(.{2,}?[一-龯々ァ-ヶー])([ぁ-ん]{2,}[。？！]?)$/u', $piece, $m)) {
                $splitPos = mb_strlen($m[1]);
            } elseif (preg_match('/^(.{2,}?[ぁ-ん])([一-龯々ァ-ヶー].{1,})$/u', $piece, $m)) {
                $splitPos = mb_strlen($m[1]);
            }

            if ($splitPos === null || $splitPos < 2 || ($longestLen - $splitPos) < 2) {
                break;
            }

            $left = mb_substr($piece, 0, $splitPos);
            $right = mb_substr($piece, $splitPos);
            array_splice($merged, $longestIdx, 1, [$left, $right]);
        }

        // If sentence has too many pieces (> $maxChunks), pair the shortest adjacent chunks
        while (count($merged) > $maxChunks) {
            $bestIdx = 0;
            $bestLen = PHP_INT_MAX;
            for ($i = 0; $i < count($merged) - 1; $i++) {
                $combinedLen = mb_strlen($merged[$i]) + mb_strlen($merged[$i + 1]);
                if ($combinedLen < $bestLen) {
                    $bestLen = $combinedLen;
                    $bestIdx = $i;
                }
            }
            $merged[$bestIdx] .= $merged[$bestIdx + 1];
            array_splice($merged, $bestIdx + 1, 1);
        }

        return $merged;
    }

    /**
     * @param  array<int, string>  $tokens
     * @return array<int, string>
     */
    private static function shuffleEnsuringDifferentOrder(array $tokens): array
    {
        $shuffled = $tokens;
        if (count($shuffled) <= 1 || count(array_unique($shuffled)) <= 1) {
            return $shuffled;
        }

        for ($try = 0; $try < 8; $try++) {
            shuffle($shuffled);
            if ($shuffled !== $tokens) {
                return $shuffled;
            }
        }

        // Guaranteed swap fallback
        $first = array_shift($shuffled);
        if ($first !== null) {
            $shuffled[] = $first;
        }

        return $shuffled;
    }

    /**
     * @return array{value: string, label: string, sub: string}
     */
    private static function formatOption(self $k, string $mode): array
    {
        if ($mode === 'word') {
            return [
                'value' => $k->word,
                'label' => $k->word,
                'sub' => $k->reading,
            ];
        }

        if ($mode === 'meaning') {
            return [
                'value' => $k->meaning,
                'label' => $k->meaning,
                'sub' => '',
            ];
        }

        // Default: romaji
        return [
            'value' => $k->romaji,
            'label' => $k->romaji,
            'sub' => $k->reading,
        ];
    }
}
