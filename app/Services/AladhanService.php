<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class AladhanService
{
    /**
     * Ambil jadwal sholat dari AlAdhan API.
     *
     * Method 20:
     * Kementerian Agama Republik Indonesia
     */
    public function getPrayerSchedule(
        float $latitude,
        float $longitude,
        string $date,
        int $method = 20
    ): array {
        // ============================================================
        // FORMAT TANGGAL
        //
        // Input dari aplikasi:
        // 2026-08-12
        //
        // Format yang dikirim ke AlAdhan:
        // 12-08-2026
        // ============================================================

        $formattedDate = Carbon::parse($date)->format('d-m-Y');

        // ============================================================
        // REQUEST KE ALADHAN
        // ============================================================

        $response = Http::timeout(10)
            ->get(
                'https://api.aladhan.com/v1/timings/' . $formattedDate,
                [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'method' => $method,
                ]
            );

        // ============================================================
        // CEK HTTP ERROR
        // ============================================================

        if ($response->failed()) {
            throw new \RuntimeException(
                'Gagal mengambil jadwal sholat dari AlAdhan. '
                . 'HTTP status: ' . $response->status()
            );
        }

        // ============================================================
        // AMBIL JSON
        // ============================================================

        $json = $response->json();

        // ============================================================
        // VALIDASI RESPONSE
        // ============================================================

        if (
            !isset($json['code']) ||
            $json['code'] !== 200 ||
            !isset($json['data']['timings'])
        ) {
            throw new \RuntimeException(
                'Format response AlAdhan tidak valid.'
            );
        }

        // ============================================================
        // RETURN DATA
        // ============================================================

        return $json['data'];
    }
}