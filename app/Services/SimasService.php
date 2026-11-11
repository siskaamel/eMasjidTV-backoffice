<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class SimasService
{
    /**
     * Base URL endpoint SIMAS/Kemenag.
     */
    private const BASE_URL =
        'https://simas.kemenag.go.id/api';

    /**
     * Mengambil jadwal sholat dari endpoint SIMAS/Kemenag.
     *
     * @param string $provinsi
     * @param string $kabupaten
     * @param string $date Format Y-m-d
     * @return array
     *
     * @throws RuntimeException
     */
    public function getPrayerSchedule(
        string $provinsi,
        string $kabupaten,
        string $date
    ): array {
        $response = Http::timeout(20)
            ->retry(2, 1000)
            ->get(
                self::BASE_URL . '/jadwal-sholat',
                [
                    'prov' => $provinsi,
                    'kab' => $kabupaten,
                    'tgl' => $date,
                ]
            );

        if (!$response->successful()) {
            throw new RuntimeException(
                'SIMAS gagal diakses. HTTP status: '
                . $response->status()
            );
        }

        $data = $response->json();

        if (!is_array($data)) {
            throw new RuntimeException(
                'Response SIMAS tidak valid.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | SIMAS dapat mengembalikan response kosong / tidak lengkap
        |--------------------------------------------------------------------------
        */

        if (
            empty($data['tanggal']) ||
            empty($data['msg']) ||
            $data['msg'] !== 'sukses'
        ) {
            throw new RuntimeException(
                'Jadwal sholat SIMAS tidak ditemukan untuk '
                . $provinsi
                . ' - '
                . $kabupaten
                . ' pada tanggal '
                . $date
                . '.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Pastikan tanggal yang dikembalikan sesuai request
        |--------------------------------------------------------------------------
        */

        if ($data['tanggal'] !== $date) {
            throw new RuntimeException(
                'SIMAS mengembalikan tanggal '
                . ($data['tanggal'] ?? 'tidak diketahui')
                . ', sedangkan yang diminta '
                . $date
                . '.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Pastikan field jadwal utama tersedia
        |--------------------------------------------------------------------------
        */

        $requiredFields = [
            'imsak',
            'subuh',
            'terbit',
            'dzuhur',
            'ashar',
            'maghrib',
            'isya',
        ];

        foreach ($requiredFields as $field) {
            if (
                !array_key_exists($field, $data) ||
                $data[$field] === null ||
                $data[$field] === ''
            ) {
                throw new RuntimeException(
                    'Field '
                    . $field
                    . ' tidak tersedia pada response SIMAS.'
                );
            }
        }

        return $data;
    }
}
