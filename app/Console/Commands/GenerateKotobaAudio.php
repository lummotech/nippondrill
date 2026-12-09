<?php

namespace App\Console\Commands;

use App\Models\Kotoba;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;

class GenerateKotobaAudio extends Command
{
    protected $signature = 'kotoba:generate-audio
                            {--force : Regenerate semua file MP3 walau sudah ada}
                            {--voice=ja-JP-NanamiNeural : Nama voice Microsoft Neural Jepang}
                            {--words-only : Hanya generate kata (tanpa contoh kalimat)}
                            {--per-category=0 : Batasi jumlah kata teratas per kategori (0 = semua)}';

    protected $description = 'Generate file audio MP3 Neural Jepang (ja-JP-NanamiNeural) ke public/audio/kotoba/ untuk seluruh kosakata SSW';

    public function handle(): int
    {
        $perCat = max(0, (int) $this->option('per-category'));

        if ($perCat > 0) {
            $kotobas = collect();
            foreach (Kotoba::CATEGORIES as $cat) {
                $chunk = Kotoba::query()
                    ->where('is_active', true)
                    ->where('category', $cat)
                    ->orderBy('id')
                    ->limit($perCat)
                    ->get(['word', 'reading', 'example_jp']);
                $kotobas = $kotobas->merge($chunk);
            }
        } else {
            $kotobas = Kotoba::query()->orderBy('id')->get(['word', 'reading', 'example_jp']);
        }

        if ($kotobas->isEmpty()) {
            $this->warn('Belum ada data kotoba di database.');
            return self::SUCCESS;
        }

        $unique = [];
        foreach ($kotobas as $k) {
            $wordText = trim((string) $k->word);
            if ($wordText !== '') {
                $hash = Kotoba::audioHash($wordText);
                $unique[$hash] = ['hash' => $hash, 'text' => $wordText];
            }

            if (! $this->option('words-only')) {
                $exText = trim((string) ($k->example_jp ?? ''));
                if ($exText !== '') {
                    $exHash = Kotoba::audioHash($exText);
                    $unique[$exHash] = ['hash' => $exHash, 'text' => $exText];
                }
            }
        }

        $manifestPath = storage_path('app/kotoba-audio-manifest.json');
        file_put_contents(
            $manifestPath,
            json_encode(array_values($unique), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
        );

        $outDir = public_path('audio/kotoba');
        $script = base_path('scripts/generate-kotoba-audio.mjs');
        $cmd = ['node', $script, $manifestPath, $outDir];
        if ($this->option('force')) {
            $cmd[] = '--force';
        }

        $this->info('Menjalankan generator Neural TTS (' . count($unique) . ' audio unik)...');

        $result = Process::timeout(600)
            ->env([
                'JP_TTS_VOICE' => (string) $this->option('voice'),
            ])
            ->run($cmd, function (string $type, string $output): void {
                $this->output->write($output);
            });

        @unlink($manifestPath);

        if ($result->failed()) {
            $this->error('Sebagian atau seluruh audio gagal di-generate.');
            return self::FAILURE;
        }

        $this->info('Selesai! Semua audio Neural MP3 siap digunakan di public/audio/kotoba/.');
        return self::SUCCESS;
    }
}
