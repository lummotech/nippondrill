<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class BasicWord extends Model
{
    public const CACHE_KEY = 'basic_words.active.v2';

    protected $table = 'basic_words';

    protected $fillable = [
        'word',
        'romaji',
        'meaning',
        'script',
        'length_category',
        'length_label',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /**
     * Fetch active basic words.
     * Cached in production to keep MySQL load near-zero even with 1,000+ rows;
     * live in local environment so direct phpMyAdmin edits appear immediately.
     */
    public static function getActiveWords(): Collection
    {
        $query = fn (): Collection => self::query()
            ->where('is_active', true)
            ->toBase()
            ->get(['id', 'word', 'romaji', 'meaning', 'script', 'length_category', 'length_label']);

        return Cache::remember(self::CACHE_KEY, now()->addMinutes(10), $query);
    }

    /**
     * Build a lightweight randomized batch of questions with pre-picked distractors.
     *
     * @return array{total: int, words: array<int, array<string, mixed>>}
     */
    public static function buildBatch(string $script = 'hiragana', string $length = 'all', int $limit = 30): array
    {
        $allActive = self::getActiveWords();

        $filtered = $allActive->filter(function (object $item) use ($script, $length): bool {
            $matchScript = $script === 'both' || $item->script === $script;
            $matchLen = $length === 'all' || $item->length_category === $length;

            return $matchScript && $matchLen;
        })->values();

        $total = $filtered->count();
        if ($total === 0) {
            return ['total' => 0, 'words' => []];
        }

        $romajiByScript = [
            'hiragana' => $allActive->where('script', 'hiragana')->pluck('romaji')->unique()->values()->all(),
            'katakana' => $allActive->where('script', 'katakana')->pluck('romaji')->unique()->values()->all(),
        ];
        $allRomaji = $allActive->pluck('romaji')->unique()->values()->all();

        $picked = $filtered->shuffle()->take(max(1, min($limit, 60)));

        $words = $picked->map(function (object $item) use ($romajiByScript, $allRomaji): array {
            $pool = $romajiByScript[$item->script] ?? [];
            if (count($pool) < 4) {
                $pool = $allRomaji;
            }
            $poolLen = count($pool);
            $distractors = [];
            $seen = [$item->romaji => true];
            $attempts = 0;
            while (count($distractors) < 3 && $attempts < 24 && $poolLen > 0) {
                $attempts++;
                $cand = $pool[mt_rand(0, $poolLen - 1)];
                if (! isset($seen[$cand])) {
                    $seen[$cand] = true;
                    $distractors[] = $cand;
                }
            }

            return [
                'id' => $item->id,
                'word' => $item->word,
                'romaji' => $item->romaji,
                'meaning' => $item->meaning,
                'script' => $item->script,
                'len' => $item->length_category,
                'lenLabel' => $item->length_label,
                'distractors' => $distractors,
            ];
        })->values()->all();

        return [
            'total' => $total,
            'words' => $words,
        ];
    }
}
