<?php

namespace Database\Seeders;

use App\Models\Kanji;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class KanjiSeeder extends Seeder
{
    public function run(): void
    {
        $jsonPath = database_path('seeders/data/kanji_jlpt_id.json');
        if (! is_file($jsonPath)) {
            throw new \RuntimeException("Dataset file not found: {$jsonPath}");
        }

        $items = json_decode((string) file_get_contents($jsonPath), true);
        if (! is_array($items) || empty($items)) {
            throw new \RuntimeException('Invalid Kanji dataset JSON.');
        }

        $now = now();
        $rows = [];
        foreach ($items as $item) {
            $rows[] = [
                'character' => $item['character'],
                'level' => $item['level'],
                'meaning' => $item['meaning'],
                'onyomi' => $item['onyomi'] ?? null,
                'kunyomi' => $item['kunyomi'] ?? null,
                'stroke_count' => isset($item['stroke_count']) ? (int) $item['stroke_count'] : null,
                'example_word' => $item['example_word'] ?? null,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // Remove any legacy mismatched (character, level) duplicates from old 60-item seed if a kanji moved level
        $validPairs = [];
        foreach ($rows as $r) {
            $validPairs[$r['character'] . '|' . $r['level']] = true;
        }
        $existing = DB::table('kanjis')->get(['id', 'character', 'level']);
        $deleteIds = [];
        foreach ($existing as $row) {
            $key = $row->character . '|' . $row->level;
            // Only remove duplicates of the same character that were assigned a different level in the small 60-item prototype
            if (! isset($validPairs[$key])) {
                foreach ($rows as $r) {
                    if ($r['character'] === $row->character) {
                        $deleteIds[] = $row->id;
                        break;
                    }
                }
            }
        }
        if (! empty($deleteIds)) {
            DB::table('kanjis')->whereIn('id', $deleteIds)->delete();
        }

        foreach (array_chunk($rows, 500) as $chunk) {
            DB::table('kanjis')->upsert(
                $chunk,
                ['character', 'level'],
                ['meaning', 'onyomi', 'kunyomi', 'stroke_count', 'is_active', 'updated_at']
            );
        }

        Kanji::clearCaches();
    }
}
