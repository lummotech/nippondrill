<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BasicWord;
use App\Services\BasicWordExcelService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class BasicWordAdminController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $script = (string) $request->query('script', 'all');
        $length = (string) $request->query('len', 'all');
        $status = (string) $request->query('status', 'all');

        $query = BasicWord::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('word', 'like', "%{$search}%")
                    ->orWhere('romaji', 'like', "%{$search}%")
                    ->orWhere('meaning', 'like', "%{$search}%");
            });
        }

        if (in_array($script, ['hiragana', 'katakana'], true)) {
            $query->where('script', $script);
        }

        if (in_array($length, ['short', 'medium'], true)) {
            $query->where('length_category', $length);
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $words = $query->orderByDesc('id')->paginate(25)->withQueryString();

        $stats = [
            'total' => BasicWord::count(),
            'hiragana' => BasicWord::where('script', 'hiragana')->count(),
            'katakana' => BasicWord::where('script', 'katakana')->count(),
            'active' => BasicWord::where('is_active', true)->count(),
        ];

        return view('admin.basic-words.index', compact(
            'words',
            'stats',
            'search',
            'script',
            'length',
            'status'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateWord($request);
        $data['is_active'] = $request->boolean('is_active', true);

        if (empty($data['length_label'])) {
            $data['length_label'] = $data['length_category'] === 'short' ? '2 Suku Kata' : '3+ Suku Kata';
        }

        BasicWord::create($data);

        return redirect()
            ->route('admin.basic-words.index')
            ->with('status', "Kata \"{$data['word']}\" ({$data['romaji']}) berhasil ditambahkan.");
    }

    public function update(Request $request, BasicWord $basicWord): RedirectResponse
    {
        $data = $this->validateWord($request, $basicWord->id);
        $data['is_active'] = $request->boolean('is_active');

        if (empty($data['length_label'])) {
            $data['length_label'] = $data['length_category'] === 'short' ? '2 Suku Kata' : '3+ Suku Kata';
        }

        $basicWord->update($data);

        $queryParams = array_filter(
            [
                'q' => $request->query('q'),
                'script' => $request->query('script'),
                'len' => $request->query('len'),
                'status' => $request->query('status'),
                'page' => $request->query('page'),
            ],
            fn ($v) => $v !== null && $v !== ''
        );

        return redirect()
            ->route('admin.basic-words.index', $queryParams)
            ->with('status', "Kata \"{$basicWord->word}\" berhasil diperbarui.");
    }

    public function toggleActive(Request $request, BasicWord $basicWord): RedirectResponse
    {
        $basicWord->update(['is_active' => ! $basicWord->is_active]);

        $label = $basicWord->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.basic-words.index', $request->only(['q', 'script', 'len', 'status', 'page']))
            ->with('status', "Kata \"{$basicWord->word}\" berhasil {$label}.");
    }

    public function destroy(Request $request, BasicWord $basicWord): RedirectResponse
    {
        $wordText = $basicWord->word;
        $basicWord->delete();

        return redirect()
            ->route('admin.basic-words.index', $request->only(['q', 'script', 'len', 'status', 'page']))
            ->with('status', "Kata \"{$wordText}\" berhasil dihapus.");
    }

    public function downloadTemplate(BasicWordExcelService $excelService): Response
    {
        $binary = $excelService->generateTemplateXlsx();

        return response($binary, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="template-baca-kata-dasar.xlsx"',
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }

    public function import(Request $request, BasicWordExcelService $excelService): RedirectResponse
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
                ->route('admin.basic-words.index')
                ->withErrors(['excel_file' => $e->getMessage()]);
        }

        $message = "Bulk import selesai: {$result['imported']} kata berhasil disimpan/diperbarui";
        if ($result['skipped'] > 0) {
            $message .= ", {$result['skipped']} baris dilewati karena tidak valid.";
        } else {
            $message .= '.';
        }

        return redirect()
            ->route('admin.basic-words.index')
            ->with('status', $message)
            ->with('import_errors', $result['errors']);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateWord(Request $request, ?int $ignoreId = null): array
    {
        $script = (string) $request->input('script');

        return $request->validate([
            'word' => [
                'required',
                'string',
                'max:100',
                Rule::unique('basic_words', 'word')
                    ->where(fn ($q) => $q->where('script', $script))
                    ->ignore($ignoreId),
            ],
            'romaji' => ['required', 'string', 'max:120'],
            'meaning' => ['required', 'string', 'max:255'],
            'script' => ['required', Rule::in(['hiragana', 'katakana'])],
            'length_category' => ['required', Rule::in(['short', 'medium'])],
            'length_label' => ['nullable', 'string', 'max:40'],
        ], [
            'word.required' => 'Kata Jepang wajib diisi.',
            'word.unique' => 'Kata dengan aksara tersebut sudah ada di database.',
            'romaji.required' => 'Bacaan romaji wajib diisi.',
            'meaning.required' => 'Arti bahasa Indonesia wajib diisi.',
            'script.in' => 'Pilih aksara Hiragana atau Katakana.',
            'length_category.in' => 'Pilih kategori panjang kata yang valid.',
        ]);
    }
}
