<?php

namespace Database\Seeders;

use App\Models\BasicWord;
use Illuminate\Database\Seeder;

class BasicWordSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $words = [
            // Hiragana - short (2 suku kata)
            ['word' => 'ねこ', 'romaji' => 'neko', 'meaning' => 'kucing', 'script' => 'hiragana', 'length_category' => 'short', 'length_label' => '2 Suku Kata'],
            ['word' => 'いぬ', 'romaji' => 'inu', 'meaning' => 'anjing', 'script' => 'hiragana', 'length_category' => 'short', 'length_label' => '2 Suku Kata'],
            ['word' => 'みず', 'romaji' => 'mizu', 'meaning' => 'air', 'script' => 'hiragana', 'length_category' => 'short', 'length_label' => '2 Suku Kata'],
            ['word' => 'やま', 'romaji' => 'yama', 'meaning' => 'gunung', 'script' => 'hiragana', 'length_category' => 'short', 'length_label' => '2 Suku Kata'],
            ['word' => 'うみ', 'romaji' => 'umi', 'meaning' => 'laut', 'script' => 'hiragana', 'length_category' => 'short', 'length_label' => '2 Suku Kata'],
            ['word' => 'そら', 'romaji' => 'sora', 'meaning' => 'langit', 'script' => 'hiragana', 'length_category' => 'short', 'length_label' => '2 Suku Kata'],
            // Hiragana - medium (3+ suku kata)
            ['word' => 'さかな', 'romaji' => 'sakana', 'meaning' => 'ikan', 'script' => 'hiragana', 'length_category' => 'medium', 'length_label' => '3 Suku Kata'],
            ['word' => 'さくら', 'romaji' => 'sakura', 'meaning' => 'bunga sakura', 'script' => 'hiragana', 'length_category' => 'medium', 'length_label' => '3 Suku Kata'],
            ['word' => 'くるま', 'romaji' => 'kuruma', 'meaning' => 'mobil', 'script' => 'hiragana', 'length_category' => 'medium', 'length_label' => '3 Suku Kata'],
            ['word' => 'あした', 'romaji' => 'ashita', 'meaning' => 'besok', 'script' => 'hiragana', 'length_category' => 'medium', 'length_label' => '3 Suku Kata'],
            ['word' => 'たべる', 'romaji' => 'taberu', 'meaning' => 'makan', 'script' => 'hiragana', 'length_category' => 'medium', 'length_label' => '3 Suku Kata'],
            ['word' => 'ともだち', 'romaji' => 'tomodachi', 'meaning' => 'teman', 'script' => 'hiragana', 'length_category' => 'medium', 'length_label' => '4 Suku Kata'],
            // Katakana - short (2 suku kata)
            ['word' => 'パン', 'romaji' => 'pan', 'meaning' => 'roti', 'script' => 'katakana', 'length_category' => 'short', 'length_label' => '2 Suku Kata'],
            ['word' => 'ペン', 'romaji' => 'pen', 'meaning' => 'pulpen', 'script' => 'katakana', 'length_category' => 'short', 'length_label' => '2 Suku Kata'],
            ['word' => 'バス', 'romaji' => 'basu', 'meaning' => 'bus', 'script' => 'katakana', 'length_category' => 'short', 'length_label' => '2 Suku Kata'],
            ['word' => 'ドア', 'romaji' => 'doa', 'meaning' => 'pintu', 'script' => 'katakana', 'length_category' => 'short', 'length_label' => '2 Suku Kata'],
            ['word' => 'メモ', 'romaji' => 'memo', 'meaning' => 'catatan', 'script' => 'katakana', 'length_category' => 'short', 'length_label' => '2 Suku Kata'],
            // Katakana - medium (3+ suku kata)
            ['word' => 'カメラ', 'romaji' => 'kamera', 'meaning' => 'kamera', 'script' => 'katakana', 'length_category' => 'medium', 'length_label' => '3 Suku Kata'],
            ['word' => 'バナナ', 'romaji' => 'banana', 'meaning' => 'pisang', 'script' => 'katakana', 'length_category' => 'medium', 'length_label' => '3 Suku Kata'],
            ['word' => 'ホテル', 'romaji' => 'hoteru', 'meaning' => 'hotel', 'script' => 'katakana', 'length_category' => 'medium', 'length_label' => '3 Suku Kata'],
            ['word' => 'トマト', 'romaji' => 'tomato', 'meaning' => 'tomat', 'script' => 'katakana', 'length_category' => 'medium', 'length_label' => '3 Suku Kata'],
            ['word' => 'コーヒー', 'romaji' => 'koohii', 'meaning' => 'kopi', 'script' => 'katakana', 'length_category' => 'medium', 'length_label' => 'Kata Panjang'],
            ['word' => 'テレビ', 'romaji' => 'terebi', 'meaning' => 'televisi', 'script' => 'katakana', 'length_category' => 'medium', 'length_label' => '3 Suku Kata'],
        ];

        $rows = array_map(fn (array $item): array => array_merge($item, [
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]), $words);

        BasicWord::upsert(
            $rows,
            ['word', 'script'],
            ['romaji', 'meaning', 'length_category', 'length_label', 'is_active', 'updated_at']
        );
    }
}
