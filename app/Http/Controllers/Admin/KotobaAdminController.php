<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kotoba;
use App\Services\KotobaExcelService;
use App\Support\KanaRomaji;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class KotobaAdminController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = strtolower((string) $request->query('category', 'all'));
        $status = (string) $request->query('status', 'all');

        $query = Kotoba::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('word', 'like', "%{$search}%")
                    ->orWhere('reading', 'like', "%{$search}%")
                    ->orWhere('romaji', 'like', "%{$search}%")
                    ->orWhere('meaning', 'like', "%{$search}%");
            });
        }

        if (in_array($category, Kotoba::CATEGORIES, true)) {
            $query->where('category', $category);
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $kotobas = $query->orderByDesc('id')->paginate(25)->withQueryString();

        $stats = [
            'total' => Kotoba::count(),
            'active' => Kotoba::where('is_active', true)->count(),
            'categories' => Kotoba::distinct('category')->count('category'),
        ];

        return view('admin.kotoba.index', compact(
            'kotobas',
            'stats',
            'search',
            'category',
            'status'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateKotoba($request);
        $data['is_active'] = $request->boolean('is_active', true);

        Kotoba::create($data);

        return redirect()
            ->route('admin.kotoba.index')
            ->with('status', "Kotoba \"{$data['word']}\" ({$data['meaning']}) berhasil ditambahkan.");
    }

    public function update(Request $request, Kotoba $kotoba): RedirectResponse
    {
        $data = $this->validateKotoba($request, $kotoba->id);
        $data['is_active'] = $request->boolean('is_active');

        $kotoba->update($data);

        $queryParams = array_filter(
            [
                'q' => $request->query('q'),
                'category' => $request->query('category'),
                'status' => $request->query('status'),
                'page' => $request->query('page'),
            ],
            fn ($v) => $v !== null && $v !== ''
        );

        return redirect()
            ->route('admin.kotoba.index', $queryParams)
            ->with('status', "Kotoba \"{$kotoba->word}\" berhasil diperbarui.");
    }

    public function toggleActive(Request $request, Kotoba $kotoba): RedirectResponse
    {
        $kotoba->update(['is_active' => ! $kotoba->is_active]);
        $label = $kotoba->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.kotoba.index', $request->only(['q', 'category', 'status', 'page']))
            ->with('status', "Kotoba \"{$kotoba->word}\" berhasil {$label}.");
    }

    public function destroy(Request $request, Kotoba $kotoba): RedirectResponse
    {
        $word = $kotoba->word;
        $kotoba->delete();

        return redirect()
            ->route('admin.kotoba.index', $request->only(['q', 'category', 'status', 'page']))
            ->with('status', "Kotoba \"{$word}\" berhasil dihapus.");
    }

    public function downloadTemplate(KotobaExcelService $excelService): Response
    {
        $binary = $excelService->generateTemplateXlsx();

        return response($binary, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="template-kotoba.xlsx"',
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }

    public function import(Request $request, KotobaExcelService $excelService): RedirectResponse
    {
        $request->validate([
            'excel_file' => ['required', 'file', 'mimes:xlsx,csv,txt', 'max:10240'],
        ], [
            'excel_file.required' => 'Pilih file Excel (.xlsx) atau CSV terlebih dahulu.',
            'excel_file.mimes' => 'Format file harus .xlsx (Excel) atau .csv.',
            'excel_file.max' => 'Ukuran file maksimal 10 MB.',
        ]);

        try {
            $result = $excelService->importFile($request->file('excel_file'));
        } catch (Throwable $e) {
            return redirect()
                ->route('admin.kotoba.index')
                ->withErrors(['excel_file' => $e->getMessage()]);
        }

        $message = "Bulk import selesai: {$result['imported']} Kotoba berhasil disimpan/diperbarui";
        if ($result['skipped'] > 0) {
            $message .= ", {$result['skipped']} baris dilewati karena tidak valid.";
        } else {
            $message .= '.';
        }

        return redirect()
            ->route('admin.kotoba.index')
            ->with('status', $message)
            ->with('import_errors', $result['errors']);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateKotoba(Request $request, ?int $ignoreId = null): array
    {
        $category = strtolower((string) $request->input('category'));

        $validated = $request->validate([
            'word' => [
                'required',
                'string',
                'max:60',
                Rule::unique('kotobas', 'word')
                    ->where(fn ($q) => $q->where('category', $category))
                    ->ignore($ignoreId),
            ],
            'reading' => ['required', 'string', 'max:120'],
            'romaji' => ['nullable', 'string', 'max:140'],
            'meaning' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(Kotoba::CATEGORIES)],
            'example_jp' => ['nullable', 'string', 'max:300'],
            'example_id' => ['nullable', 'string', 'max:300'],
        ], [
            'word.required' => 'Kata bahasa Jepang wajib diisi.',
            'word.unique' => 'Kata pada kategori SSW tersebut sudah ada di database.',
            'reading.required' => 'Bacaan Hiragana/Katakana wajib diisi.',
            'meaning.required' => 'Arti bahasa Indonesia wajib diisi.',
            'category.in' => 'Pilih kategori SSW yang valid.',
        ]);

        if (trim((string) ($validated['romaji'] ?? '')) === '') {
            $validated['romaji'] = KanaRomaji::toRomaji($validated['reading']);
        }

        foreach (['example_jp', 'example_id'] as $opt) {
            if (isset($validated[$opt]) && trim((string) $validated[$opt]) === '') {
                $validated[$opt] = null;
            }
        }

        return $validated;
    }
}
