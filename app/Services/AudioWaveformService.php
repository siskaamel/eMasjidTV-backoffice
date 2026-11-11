<?php

namespace App\Services;

use RuntimeException;

class AudioWaveformService
{
    /**
     * Generate waveform dari audio.
     *
     * @param string $audioPath Absolute path ke file audio
     * @param int $bars Jumlah batang waveform
     * @return array
     */
    public function generate(string $audioPath, int $bars = 80): array
    {
        if (!file_exists($audioPath)) {
            throw new RuntimeException(
                "File audio tidak ditemukan: {$audioPath}"
            );
        }

        if ($bars < 1) {
            throw new RuntimeException(
                'Jumlah waveform bars harus lebih dari 0.'
            );
        }

        $ffmpeg = $this->findFfmpeg();

        /*
         * File PCM sementara.
         */
        $tempFile = tempnam(
            sys_get_temp_dir(),
            'waveform_'
        );

        if ($tempFile === false) {
            throw new RuntimeException(
                'Gagal membuat file temporary.'
            );
        }

        /*
         * FFmpeg:
         *
         * -vn      = jangan proses video / album cover
         * -ac 1    = mono
         * -ar 2000 = 2000 sample/detik
         * -f s16le = PCM signed 16-bit
         */
        $command = sprintf(
            '%s -y -hide_banner -loglevel error -i %s -vn -ac 1 -ar 2000 -f s16le %s',
            escapeshellarg($ffmpeg),
            escapeshellarg($audioPath),
            escapeshellarg($tempFile)
        );

        exec($command, $output, $exitCode);

        if ($exitCode !== 0) {
            @unlink($tempFile);

            throw new RuntimeException(
                'FFmpeg gagal memproses audio.'
            );
        }

        if (!file_exists($tempFile)) {
            throw new RuntimeException(
                'File PCM hasil FFmpeg tidak ditemukan.'
            );
        }

        $fileSize = filesize($tempFile);

        if ($fileSize === false || $fileSize < 2) {
            @unlink($tempFile);

            throw new RuntimeException(
                'File PCM kosong atau tidak valid.'
            );
        }

        /*
         * Karena setiap sample = 2 byte:
         */
        $sampleCount = intdiv($fileSize, 2);

        /*
         * Berapa sample untuk setiap bar waveform.
         */
        $samplesPerBar = $sampleCount / $bars;

        $waveform = [];

        /*
         * Buka file PCM.
         */
        $handle = fopen($tempFile, 'rb');

        if ($handle === false) {
            @unlink($tempFile);

            throw new RuntimeException(
                'Gagal membuka file PCM.'
            );
        }

        try {
            for ($bar = 0; $bar < $bars; $bar++) {
                $startSample = (int) floor(
                    $bar * $samplesPerBar
                );

                $endSample = (int) floor(
                    ($bar + 1) * $samplesPerBar
                );

                $sampleCountForBar =
                    $endSample - $startSample;

                if ($sampleCountForBar < 1) {
                    $sampleCountForBar = 1;
                }

                /*
                 * Pindah ke posisi awal bar.
                 *
                 * Setiap sample = 2 byte.
                 */
                fseek(
                    $handle,
                    $startSample * 2
                );

                $peak = 0;

                /*
                 * Kita baca dalam chunk agar tidak
                 * membebani memory.
                 */
                $remaining = $sampleCountForBar;

                while ($remaining > 0) {
                    /*
                     * Maksimal 4096 sample sekali baca.
                     */
                    $chunkSamples = min(
                        $remaining,
                        4096
                    );

                    $chunk = fread(
                        $handle,
                        $chunkSamples * 2
                    );

                    if ($chunk === false || $chunk === '') {
                        break;
                    }

                    $chunkLength = strlen($chunk);

                    /*
                     * Pastikan jumlah byte genap.
                     */
                    $usableLength =
                        $chunkLength - ($chunkLength % 2);

                    for (
                        $offset = 0;
                        $offset < $usableLength;
                        $offset += 2
                    ) {
                        /*
                         * PCM s16le.
                         */
                        $sample = unpack(
                            'v',
                            substr($chunk, $offset, 2)
                        )[1];

                        /*
                         * unsigned → signed
                         */
                        if ($sample >= 32768) {
                            $sample -= 65536;
                        }

                        $amplitude = abs($sample);

                        if ($amplitude > $peak) {
                            $peak = $amplitude;
                        }
                    }

                    $readSamples =
                        intdiv($usableLength, 2);

                    $remaining -= $readSamples;

                    /*
                     * Mencegah infinite loop jika
                     * fread menghasilkan data tidak lengkap.
                     */
                    if ($readSamples <= 0) {
                        break;
                    }
                }

                /*
                 * Normalisasi:
                 *
                 * 0.0 = silence
                 * 1.0 = maksimum
                 */
                $normalized = $peak / 32768;

                $waveform[] = round(
                    min(1, max(0, $normalized)),
                    4
                );
            }
        } finally {
            fclose($handle);

            /*
             * Hapus file temporary.
             */
            @unlink($tempFile);
        }

        return $waveform;
    }

    /**
     * Cari FFmpeg.
     */
    private function findFfmpeg(): string
    {
        if (PHP_OS_FAMILY === 'Windows') {
            return 'ffmpeg.exe';
        }

        return 'ffmpeg';
    }
}