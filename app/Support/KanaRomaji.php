<?php

declare(strict_types=1);

namespace App\Support;

class KanaRomaji
{
    /** @var array<string, string> */
    private const DIGRAPHS = [
        'きゃ' => 'kya', 'きゅ' => 'kyu', 'きょ' => 'kyo',
        'しゃ' => 'sha', 'しゅ' => 'shu', 'しょ' => 'sho',
        'ちゃ' => 'cha', 'ちゅ' => 'chu', 'ちょ' => 'cho',
        'にゃ' => 'nya', 'にゅ' => 'nyu', 'にょ' => 'nyo',
        'ひゃ' => 'hya', 'ひゅ' => 'hyu', 'ひょ' => 'hyo',
        'みゃ' => 'mya', 'みゅ' => 'myu', 'みょ' => 'myo',
        'りゃ' => 'rya', 'りゅ' => 'ryu', 'りょ' => 'ryo',
        'ぎゃ' => 'gya', 'ぎゅ' => 'gyu', 'ぎょ' => 'gyo',
        'じゃ' => 'ja',  'じゅ' => 'ju',  'じょ' => 'jo',
        'ぢゃ' => 'ja',  'ぢゅ' => 'ju',  'ぢょ' => 'jo',
        'びゃ' => 'bya', 'びゅ' => 'byu', 'びょ' => 'byo',
        'ぴゃ' => 'pya', 'ぴゅ' => 'pyu', 'ぴょ' => 'pyo',
        'ふぁ' => 'fa',  'ふぃ' => 'fi',  'ふぇ' => 'fe',  'ふぉ' => 'fo',
        'てぃ' => 'ti',  'でぃ' => 'di',  'とぅ' => 'tu',  'どぅ' => 'du',
        'うぃ' => 'wi',  'うぇ' => 'we',  'うぉ' => 'wo',
        'ヴぁ' => 'va',  'ヴぃ' => 'vi',  'ヴぇ' => 've',  'ヴぉ' => 'vo',
    ];

    /** @var array<string, string> */
    private const MONOGRAPHS = [
        'あ' => 'a',   'い' => 'i',   'う' => 'u',   'え' => 'e',   'お' => 'o',
        'か' => 'ka',  'き' => 'ki',  'く' => 'ku',  'け' => 'ke',  'こ' => 'ko',
        'さ' => 'sa',  'し' => 'shi', 'す' => 'su',  'せ' => 'se',  'そ' => 'so',
        'た' => 'ta',  'ち' => 'chi', 'つ' => 'tsu', 'て' => 'te',  'と' => 'to',
        'な' => 'na',  'に' => 'ni',  'ぬ' => 'nu',  'ね' => 'ne',  'の' => 'no',
        'は' => 'ha',  'ひ' => 'hi',  'ふ' => 'fu',  'へ' => 'he',  'ほ' => 'ho',
        'ま' => 'ma',  'み' => 'mi',  'む' => 'mu',  'め' => 'me',  'も' => 'mo',
        'や' => 'ya',                 'ゆ' => 'yu',                 'よ' => 'yo',
        'ら' => 'ra',  'り' => 'ri',  'る' => 'ru',  'れ' => 're',  'ろ' => 'ro',
        'わ' => 'wa',  'ゐ' => 'wi',                 'ゑ' => 'we',  'を' => 'wo',
        'ん' => 'n',
        'が' => 'ga',  'ぎ' => 'gi',  'ぐ' => 'gu',  'げ' => 'ge',  'ご' => 'go',
        'ざ' => 'za',  'じ' => 'ji',  'ず' => 'zu',  'ぜ' => 'ze',  'ぞ' => 'zo',
        'だ' => 'da',  'ぢ' => 'ji',  'づ' => 'zu',  'で' => 'de',  'ど' => 'do',
        'ば' => 'ba',  'び' => 'bi',  'ぶ' => 'bu',  'べ' => 'be',  'ぼ' => 'bo',
        'ぱ' => 'pa',  'ぴ' => 'pi',  'ぷ' => 'pu',  'ぺ' => 'pe',  'ぽ' => 'po',
        'ヴ' => 'vu',
        'ぁ' => 'a',   'ぃ' => 'i',   'ぅ' => 'u',   'ぇ' => 'e',   'ぉ' => 'o',
        'ゃ' => 'ya',  'ゅ' => 'yu',  'ょ' => 'yo',  'ゎ' => 'wa',
    ];

    /**
     * Convert Hiragana/Katakana reading string (e.g. "ニチ・ジツ", "ひ・-び・-か", "うっ.する")
     * into clean Hepburn Romaji ("nichi · jitsu", "hi · -bi · -ka", "us.suru").
     */
    public static function toRomaji(?string $kana): string
    {
        if ($kana === null) {
            return '';
        }

        $trimmed = trim($kana);
        if ($trimmed === '' || $trimmed === '—' || $trimmed === '-') {
            return '';
        }

        // Convert Katakana -> Hiragana (preserves ヴ, ー, punctuation, ASCII)
        $hira = mb_convert_kana($trimmed, 'c', 'UTF-8');
        $chars = preg_split('//u', $hira, -1, PREG_SPLIT_NO_EMPTY);
        if (! is_array($chars)) {
            return '';
        }

        $len = count($chars);
        $out = '';

        for ($i = 0; $i < $len; $i++) {
            $ch = $chars[$i];

            // Reading list separator ・ -> " · "
            if ($ch === '・' || $ch === '、') {
                $out .= ' · ';
                continue;
            }

            // Long vowel mark ー -> repeat previous vowel if present
            if ($ch === 'ー') {
                if ($out !== '' && preg_match('/([aeiou])$/', $out, $vm)) {
                    $out .= $vm[1];
                }
                continue;
            }

            // Small tsu (sokuon っ): peek ahead (skipping okurigana dot '.') to double next consonant
            if ($ch === 'っ') {
                $peekIdx = $i + 1;
                if ($peekIdx < $len && $chars[$peekIdx] === '.') {
                    $peekIdx++;
                }
                $nextRomaji = self::lookupRomajiAt($chars, $peekIdx);
                if ($nextRomaji !== '') {
                    $first = $nextRomaji[0];
                    if (str_starts_with($nextRomaji, 'ch')) {
                        $out .= 't';
                    } elseif (ctype_alpha($first) && ! in_array($first, ['a', 'i', 'u', 'e', 'o'], true)) {
                        $out .= $first;
                    }
                }
                continue;
            }

            // Digraph check (2 chars)
            if ($i + 1 < $len) {
                $pair = $ch . $chars[$i + 1];
                if (isset(self::DIGRAPHS[$pair])) {
                    $out .= self::DIGRAPHS[$pair];
                    $i++;
                    continue;
                }
            }

            // Monograph check (1 char)
            if (isset(self::MONOGRAPHS[$ch])) {
                $out .= self::MONOGRAPHS[$ch];
                continue;
            }

            // Keep dots (.), hyphens (-), slashes, parentheses, spaces, etc.
            $out .= $ch;
        }

        return trim((string) preg_replace('/\s{2,}/', ' ', $out));
    }

    /**
     * @param array<int, string> $chars
     */
    private static function lookupRomajiAt(array $chars, int $index): string
    {
        $len = count($chars);
        if ($index >= $len) {
            return '';
        }

        if ($index + 1 < $len) {
            $pair = $chars[$index] . $chars[$index + 1];
            if (isset(self::DIGRAPHS[$pair])) {
                return self::DIGRAPHS[$pair];
            }
        }

        return self::MONOGRAPHS[$chars[$index]] ?? '';
    }
}
