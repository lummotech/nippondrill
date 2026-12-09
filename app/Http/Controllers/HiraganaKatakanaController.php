<?php

namespace App\Http\Controllers;

use App\Models\BasicWord;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HiraganaKatakanaController extends Controller
{
    public function index(): View
    {
        $kanaRows = $this->kanaRows();
        $dakutenRows = $this->dakutenRows();
        $yoonRows = $this->yoonRows();

        return view('hiragana-katakana.index', compact('kanaRows', 'dakutenRows', 'yoonRows'));
    }

    public function mengingat(): View
    {
        $kanaRows = $this->kanaRows();
        $dakutenRows = $this->dakutenRows();
        $yoonRows = $this->yoonRows();

        return view('hiragana-katakana.mengingat', compact('kanaRows', 'dakutenRows', 'yoonRows'));
    }

    public function bacaKata(): View
    {
        $initialBatch = BasicWord::buildBatch('hiragana', 'all', 25);
        $sampleWords = BasicWord::getActiveWords()->take(12)->values();

        return view('hiragana-katakana.baca-kata', compact('initialBatch', 'sampleWords'));
    }

    public function bacaKataBatch(Request $request): JsonResponse
    {
        $script = in_array($request->query('script'), ['hiragana', 'katakana', 'both'], true)
            ? (string) $request->query('script')
            : 'hiragana';

        $length = in_array($request->query('len'), ['all', 'short', 'medium'], true)
            ? (string) $request->query('len')
            : 'all';

        $limit = max(1, min((int) $request->query('limit', 30), 60));

        return response()->json(BasicWord::buildBatch($script, $length, $limit));
    }

    private function kanaRows(): array
    {
        return [
            [
                'id' => 'a',
                'label' => 'a',
                'items' => [
                    ['h' => 'あ', 'k' => 'ア', 'r' => 'a'],
                    ['h' => 'い', 'k' => 'イ', 'r' => 'i'],
                    ['h' => 'う', 'k' => 'ウ', 'r' => 'u'],
                    ['h' => 'え', 'k' => 'エ', 'r' => 'e'],
                    ['h' => 'お', 'k' => 'オ', 'r' => 'o'],
                ],
            ],
            [
                'id' => 'ka',
                'label' => 'Ka',
                'items' => [
                    ['h' => 'か', 'k' => 'カ', 'r' => 'ka'],
                    ['h' => 'き', 'k' => 'キ', 'r' => 'ki'],
                    ['h' => 'く', 'k' => 'ク', 'r' => 'ku'],
                    ['h' => 'け', 'k' => 'ケ', 'r' => 'ke'],
                    ['h' => 'こ', 'k' => 'コ', 'r' => 'ko'],
                ],
            ],
            [
                'id' => 'sa',
                'label' => 'Sa',
                'items' => [
                    ['h' => 'さ', 'k' => 'サ', 'r' => 'sa'],
                    ['h' => 'し', 'k' => 'シ', 'r' => 'shi'],
                    ['h' => 'す', 'k' => 'ス', 'r' => 'su'],
                    ['h' => 'せ', 'k' => 'セ', 'r' => 'se'],
                    ['h' => 'そ', 'k' => 'ソ', 'r' => 'so'],
                ],
            ],
            [
                'id' => 'ta',
                'label' => 'Ta',
                'items' => [
                    ['h' => 'た', 'k' => 'タ', 'r' => 'ta'],
                    ['h' => 'ち', 'k' => 'チ', 'r' => 'chi'],
                    ['h' => 'つ', 'k' => 'ツ', 'r' => 'tsu'],
                    ['h' => 'て', 'k' => 'テ', 'r' => 'te'],
                    ['h' => 'と', 'k' => 'ト', 'r' => 'to'],
                ],
            ],
            [
                'id' => 'na',
                'label' => 'Na',
                'items' => [
                    ['h' => 'な', 'k' => 'ナ', 'r' => 'na'],
                    ['h' => 'に', 'k' => 'ニ', 'r' => 'ni'],
                    ['h' => 'ぬ', 'k' => 'ヌ', 'r' => 'nu'],
                    ['h' => 'ね', 'k' => 'ネ', 'r' => 'ne'],
                    ['h' => 'の', 'k' => 'ノ', 'r' => 'no'],
                ],
            ],
            [
                'id' => 'ha',
                'label' => 'Ha',
                'items' => [
                    ['h' => 'は', 'k' => 'ハ', 'r' => 'ha'],
                    ['h' => 'ひ', 'k' => 'ヒ', 'r' => 'hi'],
                    ['h' => 'ふ', 'k' => 'フ', 'r' => 'fu'],
                    ['h' => 'へ', 'k' => 'ヘ', 'r' => 'he'],
                    ['h' => 'ほ', 'k' => 'ホ', 'r' => 'ho'],
                ],
            ],
            [
                'id' => 'ma',
                'label' => 'Ma',
                'items' => [
                    ['h' => 'ま', 'k' => 'マ', 'r' => 'ma'],
                    ['h' => 'み', 'k' => 'ミ', 'r' => 'mi'],
                    ['h' => 'む', 'k' => 'ム', 'r' => 'mu'],
                    ['h' => 'め', 'k' => 'メ', 'r' => 'me'],
                    ['h' => 'も', 'k' => 'モ', 'r' => 'mo'],
                ],
            ],
            [
                'id' => 'ya',
                'label' => 'Ya',
                'items' => [
                    ['h' => 'や', 'k' => 'ヤ', 'r' => 'ya'],
                    ['h' => 'ゆ', 'k' => 'ユ', 'r' => 'yu'],
                    ['h' => 'よ', 'k' => 'ヨ', 'r' => 'yo'],
                ],
            ],
            [
                'id' => 'ra',
                'label' => 'Ra',
                'items' => [
                    ['h' => 'ら', 'k' => 'ラ', 'r' => 'ra'],
                    ['h' => 'り', 'k' => 'リ', 'r' => 'ri'],
                    ['h' => 'る', 'k' => 'ル', 'r' => 'ru'],
                    ['h' => 'れ', 'k' => 'レ', 'r' => 're'],
                    ['h' => 'ろ', 'k' => 'ロ', 'r' => 'ro'],
                ],
            ],
            [
                'id' => 'wa',
                'label' => 'Wa / N',
                'items' => [
                    ['h' => 'わ', 'k' => 'ワ', 'r' => 'wa'],
                    ['h' => 'を', 'k' => 'ヲ', 'r' => 'wo'],
                    ['h' => 'ん', 'k' => 'ン', 'r' => 'n'],
                ],
            ],
        ];
    }

    private function dakutenRows(): array
    {
        return [
            [
                'id' => 'ga',
                'label' => 'Ga',
                'items' => [
                    ['h' => 'が', 'k' => 'ガ', 'r' => 'ga'],
                    ['h' => 'ぎ', 'k' => 'ギ', 'r' => 'gi'],
                    ['h' => 'ぐ', 'k' => 'グ', 'r' => 'gu'],
                    ['h' => 'げ', 'k' => 'ゲ', 'r' => 'ge'],
                    ['h' => 'ご', 'k' => 'ゴ', 'r' => 'go'],
                ],
            ],
            [
                'id' => 'za',
                'label' => 'Za',
                'items' => [
                    ['h' => 'ざ', 'k' => 'ザ', 'r' => 'za'],
                    ['h' => 'じ', 'k' => 'ジ', 'r' => 'ji'],
                    ['h' => 'ず', 'k' => 'ズ', 'r' => 'zu'],
                    ['h' => 'ぜ', 'k' => 'ゼ', 'r' => 'ze'],
                    ['h' => 'ぞ', 'k' => 'ゾ', 'r' => 'zo'],
                ],
            ],
            [
                'id' => 'da',
                'label' => 'Da',
                'items' => [
                    ['h' => 'だ', 'k' => 'ダ', 'r' => 'da'],
                    ['h' => 'ぢ', 'k' => 'ヂ', 'r' => 'ji'],
                    ['h' => 'づ', 'k' => 'ヅ', 'r' => 'zu'],
                    ['h' => 'で', 'k' => 'デ', 'r' => 'de'],
                    ['h' => 'ど', 'k' => 'ド', 'r' => 'do'],
                ],
            ],
            [
                'id' => 'ba',
                'label' => 'Ba',
                'items' => [
                    ['h' => 'ば', 'k' => 'バ', 'r' => 'ba'],
                    ['h' => 'び', 'k' => 'ビ', 'r' => 'bi'],
                    ['h' => 'ぶ', 'k' => 'ブ', 'r' => 'bu'],
                    ['h' => 'べ', 'k' => 'ベ', 'r' => 'be'],
                    ['h' => 'ぼ', 'k' => 'ボ', 'r' => 'bo'],
                ],
            ],
            [
                'id' => 'pa',
                'label' => 'Pa',
                'items' => [
                    ['h' => 'ぱ', 'k' => 'パ', 'r' => 'pa'],
                    ['h' => 'ぴ', 'k' => 'ピ', 'r' => 'pi'],
                    ['h' => 'ぷ', 'k' => 'プ', 'r' => 'pu'],
                    ['h' => 'ぺ', 'k' => 'ペ', 'r' => 'pe'],
                    ['h' => 'ぽ', 'k' => 'ポ', 'r' => 'po'],
                ],
            ],
        ];
    }

    private function yoonRows(): array
    {
        return [
            [
                'id' => 'kya',
                'label' => 'Kya',
                'items' => [
                    ['h' => 'きゃ', 'k' => 'キャ', 'r' => 'kya'],
                    ['h' => 'きゅ', 'k' => 'キュ', 'r' => 'kyu'],
                    ['h' => 'きょ', 'k' => 'キョ', 'r' => 'kyo'],
                ],
            ],
            [
                'id' => 'sha',
                'label' => 'Sha',
                'items' => [
                    ['h' => 'しゃ', 'k' => 'シャ', 'r' => 'sha'],
                    ['h' => 'しゅ', 'k' => 'シュ', 'r' => 'shu'],
                    ['h' => 'しょ', 'k' => 'ショ', 'r' => 'sho'],
                ],
            ],
            [
                'id' => 'cha',
                'label' => 'Cha',
                'items' => [
                    ['h' => 'ちゃ', 'k' => 'チャ', 'r' => 'cha'],
                    ['h' => 'ちゅ', 'k' => 'チュ', 'r' => 'chu'],
                    ['h' => 'ちょ', 'k' => 'チョ', 'r' => 'cho'],
                ],
            ],
            [
                'id' => 'nya',
                'label' => 'Nya',
                'items' => [
                    ['h' => 'にゃ', 'k' => 'ニャ', 'r' => 'nya'],
                    ['h' => 'にゅ', 'k' => 'ニュ', 'r' => 'nyu'],
                    ['h' => 'にょ', 'k' => 'ニョ', 'r' => 'nyo'],
                ],
            ],
            [
                'id' => 'hya',
                'label' => 'Hya',
                'items' => [
                    ['h' => 'ひゃ', 'k' => 'ヒャ', 'r' => 'hya'],
                    ['h' => 'ひゅ', 'k' => 'ヒュ', 'r' => 'hyu'],
                    ['h' => 'ひょ', 'k' => 'ヒョ', 'r' => 'hyo'],
                ],
            ],
            [
                'id' => 'mya',
                'label' => 'Mya',
                'items' => [
                    ['h' => 'みゃ', 'k' => 'ミャ', 'r' => 'mya'],
                    ['h' => 'みゅ', 'k' => 'ミュ', 'r' => 'myu'],
                    ['h' => 'みょ', 'k' => 'ミョ', 'r' => 'myo'],
                ],
            ],
            [
                'id' => 'rya',
                'label' => 'Rya',
                'items' => [
                    ['h' => 'りゃ', 'k' => 'リャ', 'r' => 'rya'],
                    ['h' => 'りゅ', 'k' => 'リュ', 'r' => 'ryu'],
                    ['h' => 'りょ', 'k' => 'リョ', 'r' => 'ryo'],
                ],
            ],
            [
                'id' => 'gya',
                'label' => 'Gya',
                'items' => [
                    ['h' => 'ぎゃ', 'k' => 'ギャ', 'r' => 'gya'],
                    ['h' => 'ぎゅ', 'k' => 'ギュ', 'r' => 'gyu'],
                    ['h' => 'ぎょ', 'k' => 'ギョ', 'r' => 'gyo'],
                ],
            ],
            [
                'id' => 'ja',
                'label' => 'Ja',
                'items' => [
                    ['h' => 'じゃ', 'k' => 'ジャ', 'r' => 'ja'],
                    ['h' => 'じゅ', 'k' => 'ジュ', 'r' => 'ju'],
                    ['h' => 'じょ', 'k' => 'ジョ', 'r' => 'jo'],
                ],
            ],
            [
                'id' => 'bya',
                'label' => 'Bya',
                'items' => [
                    ['h' => 'びゃ', 'k' => 'ビャ', 'r' => 'bya'],
                    ['h' => 'びゅ', 'k' => 'ビュ', 'r' => 'byu'],
                    ['h' => 'びょ', 'k' => 'ビョ', 'r' => 'byo'],
                ],
            ],
            [
                'id' => 'pya',
                'label' => 'Pya',
                'items' => [
                    ['h' => 'ぴゃ', 'k' => 'ピャ', 'r' => 'pya'],
                    ['h' => 'ぴゅ', 'k' => 'ピュ', 'r' => 'pyu'],
                    ['h' => 'ぴょ', 'k' => 'ピョ', 'r' => 'pyo'],
                ],
            ],
        ];
    }
}
