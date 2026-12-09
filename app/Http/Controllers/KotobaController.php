<?php

namespace App\Http\Controllers;

use App\Models\Kotoba;
use App\Services\JapaneseNeuralTtsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class KotobaController extends Controller
{
    public function index(Request $request): View
    {
        $requestedCat = strtolower(trim((string) $request->query('cat', 'semua')));
        $activeCat = ($requestedCat === 'semua' || in_array($requestedCat, Kotoba::CATEGORIES, true))
            ? $requestedCat
            : 'semua';
        $hasExplicitCat = $request->has('cat') && in_array($requestedCat, Kotoba::CATEGORIES, true);

        $initialPayload = Kotoba::getCategoryPayload($activeCat, '', 1, 24);
        $catCounts = Kotoba::getCategoryCounts();
        $totalKotobaCount = $catCounts['semua'] ?? 0;

        return view('kotoba.index', compact(
            'activeCat',
            'hasExplicitCat',
            'initialPayload',
            'catCounts',
            'totalKotobaCount'
        ));
    }

    public function list(Request $request): JsonResponse
    {
        $requestedCat = strtolower(trim((string) $request->query('cat', 'semua')));
        $cat = ($requestedCat === 'semua' || in_array($requestedCat, Kotoba::CATEGORIES, true))
            ? $requestedCat
            : 'semua';
        $search = trim((string) $request->query('q', ''));
        $page = max(1, (int) $request->query('page', 1));
        $perPage = max(12, min(120, (int) $request->query('per_page', 24)));

        return response()->json(Kotoba::getCategoryPayload($cat, $search, $page, $perPage));
    }

    public function latihan(Request $request): View
    {
        $requestedCat = strtolower(trim((string) $request->query('cat', 'semua')));
        $category = ($requestedCat === 'semua' || in_array($requestedCat, Kotoba::CATEGORIES, true))
            ? $requestedCat
            : 'semua';

        $mode = strtolower(trim((string) $request->query('mode', 'romaji')));
        if (! in_array($mode, ['romaji', 'meaning', 'word'], true)) {
            $mode = 'romaji';
        }

        $initialBatch = Kotoba::getDrillBatch($category, $mode, 30);
        $catCounts = Kotoba::getCategoryCounts();

        $sampleQuery = Kotoba::query()->where('is_active', true)->orderBy('id');
        if ($category !== 'semua') {
            $sampleQuery->where('category', $category);
        }
        $sampleKotobas = $sampleQuery
            ->limit(8)
            ->get(['word', 'reading', 'romaji', 'meaning', 'category'])
            ->map(fn (Kotoba $k): array => [
                'word' => $k->word,
                'reading' => $k->reading,
                'romaji' => $k->romaji,
                'meaning' => $k->meaning,
                'catLabel' => Kotoba::CATEGORY_LABELS[$k->category] ?? ucfirst($k->category),
            ])
            ->values()
            ->all();

        return view('kotoba.latihan', compact('category', 'mode', 'initialBatch', 'sampleKotobas', 'catCounts'));
    }

    public function latihanBatch(Request $request): JsonResponse
    {
        $requestedCat = strtolower(trim((string) $request->query('cat', 'semua')));
        $category = ($requestedCat === 'semua' || in_array($requestedCat, Kotoba::CATEGORIES, true))
            ? $requestedCat
            : 'semua';

        $mode = strtolower(trim((string) $request->query('mode', 'romaji')));
        if (! in_array($mode, ['romaji', 'meaning', 'word'], true)) {
            $mode = 'romaji';
        }

        $limit = (int) $request->query('limit', 30);

        return response()->json(Kotoba::getDrillBatch($category, $mode, $limit));
    }

    public function susunKata(Request $request): View
    {
        $requestedCat = strtolower(trim((string) $request->query('cat', 'semua')));
        $category = ($requestedCat === 'semua' || in_array($requestedCat, Kotoba::CATEGORIES, true))
            ? $requestedCat
            : 'semua';

        $mode = strtolower(trim((string) $request->query('mode', 'kana')));
        if (! in_array($mode, ['kana', 'kalimat'], true)) {
            $mode = 'kana';
        }

        $difficulty = strtolower(trim((string) $request->query('difficulty', 'medium')));
        if (! in_array($difficulty, ['easy', 'medium', 'hard'], true)) {
            $difficulty = 'medium';
        }

        $initialBatch = Kotoba::getSusunKataBatch($category, $mode, $difficulty, 30);
        $catCounts = Kotoba::getCategoryCounts();

        $sampleQuery = Kotoba::query()->where('is_active', true)->orderBy('id');
        if ($category !== 'semua') {
            $sampleQuery->where('category', $category);
        }
        $sampleKotobas = $sampleQuery
            ->limit(8)
            ->get(['word', 'reading', 'romaji', 'meaning', 'category'])
            ->map(fn (Kotoba $k): array => [
                'word' => $k->word,
                'reading' => $k->reading,
                'romaji' => $k->romaji,
                'meaning' => $k->meaning,
                'catLabel' => Kotoba::CATEGORY_LABELS[$k->category] ?? ucfirst($k->category),
            ])
            ->values()
            ->all();

        return view('kotoba.susun-kata', compact(
            'category',
            'mode',
            'difficulty',
            'initialBatch',
            'sampleKotobas',
            'catCounts'
        ));
    }

    public function susunKataBatch(Request $request): JsonResponse
    {
        $requestedCat = strtolower(trim((string) $request->query('cat', 'semua')));
        $category = ($requestedCat === 'semua' || in_array($requestedCat, Kotoba::CATEGORIES, true))
            ? $requestedCat
            : 'semua';

        $mode = strtolower(trim((string) $request->query('mode', 'kana')));
        if (! in_array($mode, ['kana', 'kalimat'], true)) {
            $mode = 'kana';
        }

        $difficulty = strtolower(trim((string) $request->query('difficulty', 'medium')));
        if (! in_array($difficulty, ['easy', 'medium', 'hard'], true)) {
            $difficulty = 'medium';
        }

        $limit = (int) $request->query('limit', 30);

        return response()->json(Kotoba::getSusunKataBatch($category, $mode, $difficulty, $limit));
    }

    /**
     * On-demand cached Neural Japanese MP3 endpoint.
     * Serves instantly from public/audio/kotoba/{hash}.mp3 if cached, otherwise synthesizes
     * via ja-JP-NanamiNeural, saves permanently to disk, and streams back.
     */
    public function audio(Request $request, Kotoba $kotoba): Response
    {
        if (! $kotoba->is_active) {
            return response()->noContent(204);
        }

        $type = strtolower(trim((string) $request->query('type', 'word')));
        $text = $type === 'example'
            ? trim((string) ($kotoba->example_jp ?? ''))
            : trim((string) $kotoba->word);

        if ($text === '') {
            return response()->noContent(204);
        }

        $hash = Kotoba::audioHash($text);
        $filePath = public_path("audio/kotoba/{$hash}.mp3");

        if (! is_file($filePath) || filesize($filePath) < 400) {
            try {
                app(JapaneseNeuralTtsService::class)->synthesizeToFile($text, $filePath);
                Kotoba::clearAudioFileSetCache();
            } catch (\Throwable) {
                // Fall through to 204 so browser falls back cleanly to Smart Browser Voice
            }
        }

        if (is_file($filePath) && filesize($filePath) >= 400) {
            return response()->file($filePath, [
                'Content-Type' => 'audio/mpeg',
                'Cache-Control' => 'public, max-age=31536000, immutable',
            ]);
        }

        return response()->noContent(204);
    }
}
