<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kanji;
use App\Services\KanjiExcelService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class KanjiAdminController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $level = (string) $request->query('level', 'all');
        $status = (string) $request->query('status', 'all');

        $query = Kanji::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('character', 'like', "%{$search}%")
                    ->orWhere('meaning', 'like', "%{$search}%")
                    ->orWhere('onyomi', 'like', "%{$search}%")
                    ->orWhere('kunyomi', 'like', "%{$search}%");
            });
        }

        if (in_array($level, Kanji::LEVELS, true)) {
            $query->where('level', $level);
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $kanjis = $query->orderByDesc('id')->paginate(25)->withQueryString();

        $stats = [
            'total' => Kanji::count(),
            'N5' => Kanji::where('level', 'N5')->count(),
            'N4' => Kanji::where('level', 'N4')->count(),
            'N3' => Kanji::where('level', 'N3')->count(),
            'N2' => Kanji::where('level', 'N2')->count(),
            'N1' => Kanji::where('level', 'N1')->count(),
        ];

        return view('admin.kanji.index', compact(
            'kanjis',
            'stats',
            'search',
            'level',
            'status'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateKanji($request);
        $data['is_active'] = $request->boolean('is_active', true);

        Kanji::create($data);

        return redirect()
            ->route('admin.kanji.index')
            ->with('status', "Kanji \"{$data['character']}\" ({$data['level']} — {$data['meaning']}) berhasil ditambahkan.");
    }

    public function update(Request $request, Kanji $kanji): RedirectResponse
    {
        $data = $this->validateKanji($request, $kanji->id);
        $data['is_active'] = $request->boolean('is_active');

        $kanji->update($data);

        $queryParams = array_filter(
            [
                'q' => $request->query('q'),
                'level' => $request->query('level'),
                'status' => $request->query('status'),
                'page' => $request->query('page'),
            ],
            fn ($v) => $v !== null && $v !== ''
        );

        return redirect()
            ->route('admin.kanji.index', $queryParams)
            ->with('status', "Kanji \"{$kanji->character}\" berhasil diperbarui.");
    }

    public function toggleActive(Request $request, Kanji $kanji): RedirectResponse
    {
        $kanji->update(['is_active' => ! $kanji->is_active]);
        $label = $kanji->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.kanji.index', $request->only(['q', 'level', 'status', 'page']))
            ->with('status', "Kanji \"{$kanji->character}\" berhasil {$label}.");
    }

    public function destroy(Request $request, Kanji $kanji): RedirectResponse
    {
        $char = $kanji->character;
        $kanji->delete();

        return redirect()
            ->route('admin.kanji.index', $request->only(['q', 'level', 'status', 'page']))
            ->with('status', "Kanji \"{$char}\" berhasil dihapus.");
    }

    public function downloadTemplate(KanjiExcelService $excelService): Response
    {
        $binary = $excelService->generateTemplateXlsx();

        return response($binary, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="template-kanji.xlsx"',
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }

    public function import(Request $request, KanjiExcelService $excelService): RedirectResponse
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
                ->route('admin.kanji.index')
                ->withErrors(['excel_file' => $e->getMessage()]);
        }

        $message = "Bulk import selesai: {$result['imported']} Kanji berhasil disimpan/diperbarui";
        if ($result['skipped'] > 0) {
            $message .= ", {$result['skipped']} baris dilewati karena tidak valid.";
        } else {
            $message .= '.';
        }

        return redirect()
            ->route('admin.kanji.index')
            ->with('status', $message)
            ->with('import_errors', $result['errors']);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateKanji(Request $request, ?int $ignoreId = null): array
    {
        $level = (string) $request->input('level');

        $validated = $request->validate([
            'character' => [
                'required',
                'string',
                'max:10',
                Rule::unique('kanjis', 'character')
                    ->where(fn ($q) => $q->where('level', $level))
                    ->ignore($ignoreId),
            ],
            'level' => ['required', Rule::in(Kanji::LEVELS)],
            'meaning' => ['required', 'string', 'max:255'],
            'onyomi' => ['nullable', 'string', 'max:120'],
            'kunyomi' => ['nullable', 'string', 'max:120'],
            'example_word' => ['nullable', 'string', 'max:255'],
        ], [
            'character.required' => 'Karakter Kanji wajib diisi.',
            'character.unique' => 'Kanji pada level tersebut sudah ada di database.',
            'level.in' => 'Pilih level N5, N4, N3, N2, atau N1.',
            'meaning.required' => 'Arti bahasa Indonesia wajib diisi.',
        ]);

        foreach (['onyomi', 'kunyomi', 'example_word'] as $opt) {
            if (isset($validated[$opt]) && in_array(trim((string) $validated[$opt]), ['', '-', '—'], true)) {
                $validated[$opt] = null;
            }
        }

        return $validated;
    }
}
