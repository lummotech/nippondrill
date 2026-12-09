<?php

namespace App\Http\Controllers;

use App\Models\Kanji;
use App\Services\KanjiStrokeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KanjiController extends Controller
{
    public function index(Request $request): View
    {
        $requestedLevel = strtoupper((string) $request->query('level', 'N5'));
        $activeLevel = in_array($requestedLevel, Kanji::LEVELS, true) ? $requestedLevel : 'N5';
        $hasExplicitLevel = $request->has('level') && in_array($requestedLevel, Kanji::LEVELS, true) && $requestedLevel !== 'N5';

        $initialPayload = Kanji::getLevelPayload($activeLevel);

        $allActive = Kanji::getActiveKanjis();
        $levelCounts = [];
        foreach (Kanji::LEVELS as $lvl) {
            $levelCounts[$lvl] = $allActive->where('level', $lvl)->count();
        }
        $totalKanjiCount = $allActive->count();

        return view('kanji.index', compact('activeLevel', 'hasExplicitLevel', 'initialPayload', 'levelCounts', 'totalKanjiCount'));
    }

    public function list(Request $request): JsonResponse
    {
        $requestedLevel = strtoupper((string) $request->query('level', 'N5'));
        $level = in_array($requestedLevel, Kanji::LEVELS, true) ? $requestedLevel : 'N5';
        $search = trim((string) $request->query('q', ''));

        return response()->json(Kanji::getLevelPayload($level, $search));
    }

    public function stroke(Request $request, KanjiStrokeService $strokeService): JsonResponse
    {
        $char = trim((string) $request->query('char', ''));
        $data = $strokeService->getStrokeData($char);

        if ($data === null) {
            return response()->json([
                'error' => 'Data goresan untuk kanji ini belum tersedia.',
            ], 404);
        }

        return response()
            ->json($data)
            ->header('Cache-Control', 'public, max-age=86400');
    }

    public function hafalan(Request $request): View
    {
        $rawLevel = (string) $request->query('level', 'N5');
        $level = $rawLevel === 'all' ? 'all' : strtoupper($rawLevel);
        if ($level !== 'all' && ! in_array($level, Kanji::LEVELS, true)) {
            $level = 'N5';
        }

        $difficulty = strtolower((string) $request->query('difficulty', 'all'));
        if (! in_array($difficulty, ['all', 'easy', 'medium', 'hard'], true)) {
            $difficulty = 'all';
        }

        $mode = strtolower((string) $request->query('mode', 'reading'));
        if (! in_array($mode, ['reading', 'meaning', 'kanji'], true)) {
            $mode = 'reading';
        }

        $initialBatch = Kanji::getDrillBatch($level, $difficulty, $mode, 30);

        $allActive = Kanji::getActiveKanjis();
        $levelCounts = ['all' => $allActive->count()];
        foreach (Kanji::LEVELS as $lvl) {
            $levelCounts[$lvl] = $allActive->where('level', $lvl)->count();
        }

        // Curated SSR sample Kanji for Google crawlability inside collapsible guide
        $sampleKanjis = $allActive
            ->where('level', $level === 'all' ? 'N5' : $level)
            ->take(8)
            ->map(fn (object $k): array => [
                'k' => $k->character,
                'level' => $k->level,
                'meaning' => $k->meaning,
                'romaji' => \App\Support\KanaRomaji::toRomaji($k->onyomi ?: $k->kunyomi),
                'strokes' => $k->stroke_count,
            ])
            ->values()
            ->all();

        return view('kanji.hafalan', compact('level', 'difficulty', 'mode', 'initialBatch', 'levelCounts', 'sampleKanjis'));
    }

    public function hafalanBatch(Request $request): JsonResponse
    {
        $rawLevel = (string) $request->query('level', 'N5');
        $level = $rawLevel === 'all' ? 'all' : strtoupper($rawLevel);
        if ($level !== 'all' && ! in_array($level, Kanji::LEVELS, true)) {
            $level = 'N5';
        }

        $difficulty = strtolower((string) $request->query('difficulty', 'all'));
        if (! in_array($difficulty, ['all', 'easy', 'medium', 'hard'], true)) {
            $difficulty = 'all';
        }

        $mode = strtolower((string) $request->query('mode', 'reading'));
        if (! in_array($mode, ['reading', 'meaning', 'kanji'], true)) {
            $mode = 'reading';
        }

        $limit = (int) $request->query('limit', 30);

        return response()->json(Kanji::getDrillBatch($level, $difficulty, $mode, $limit));
    }

    public function menulis(Request $request): View
    {
        $rawLevel = (string) $request->query('level', 'N5');
        $level = $rawLevel === 'all' ? 'all' : strtoupper($rawLevel);
        if ($level !== 'all' && ! in_array($level, Kanji::LEVELS, true)) {
            $level = 'N5';
        }

        $difficulty = strtolower((string) $request->query('difficulty', 'all'));
        if (! in_array($difficulty, ['all', 'easy', 'medium', 'hard'], true)) {
            $difficulty = 'all';
        }

        $guideMode = strtolower((string) $request->query('guide', 'trace'));
        if (! in_array($guideMode, ['trace', 'memory', 'free'], true)) {
            $guideMode = 'trace';
        }

        $initialBatch = Kanji::getWritingBatch($level, $difficulty, 15);

        $allActive = Kanji::getActiveKanjis();
        $sampleKanjis = $allActive
            ->where('level', $level === 'all' ? 'N5' : $level)
            ->take(8)
            ->map(fn (object $k): array => [
                'k' => $k->character,
                'level' => $k->level,
                'meaning' => $k->meaning,
                'romaji' => \App\Support\KanaRomaji::toRomaji($k->onyomi ?: $k->kunyomi),
                'strokes' => $k->stroke_count,
            ])
            ->values()
            ->all();

        return view('kanji.menulis', compact('level', 'difficulty', 'guideMode', 'initialBatch', 'sampleKanjis'));
    }

    public function menulisBatch(Request $request): JsonResponse
    {
        $rawLevel = (string) $request->query('level', 'N5');
        $level = $rawLevel === 'all' ? 'all' : strtoupper($rawLevel);
        if ($level !== 'all' && ! in_array($level, Kanji::LEVELS, true)) {
            $level = 'N5';
        }

        $difficulty = strtolower((string) $request->query('difficulty', 'all'));
        if (! in_array($difficulty, ['all', 'easy', 'medium', 'hard'], true)) {
            $difficulty = 'all';
        }

        $limit = (int) $request->query('limit', 15);

        return response()->json(Kanji::getWritingBatch($level, $difficulty, $limit));
    }
}
