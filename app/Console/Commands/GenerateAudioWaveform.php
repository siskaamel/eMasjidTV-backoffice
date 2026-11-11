<?php

namespace App\Console\Commands;

use App\Services\AudioWaveformService;
use Illuminate\Console\Command;

class GenerateAudioWaveform extends Command
{
    protected $signature = 'audio:waveform
                            {path : Path file audio}
                            {--bars=80 : Jumlah waveform}';

    protected $description = 'Generate waveform dari file audio';

    public function handle(AudioWaveformService $waveformService): int
    {
        $path = $this->argument('path');
        $bars = (int) $this->option('bars');

        $this->info('Memproses audio...');
        $this->line("File : {$path}");
        $this->line("Bars : {$bars}");

        try {
            $waveform = $waveformService->generate(
                $path,
                $bars
            );

            $this->newLine();

            $this->info('Waveform berhasil dibuat!');

            $this->newLine();

            $this->line(
                json_encode(
                    $waveform,
                    JSON_PRETTY_PRINT
                )
            );

            $this->newLine();

            $this->info(
                'Jumlah nilai: ' . count($waveform)
            );

            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->newLine();

            $this->error('Gagal membuat waveform:');
            $this->error($e->getMessage());

            return self::FAILURE;
        }
    }
}