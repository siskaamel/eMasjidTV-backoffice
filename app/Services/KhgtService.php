<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class KhgtService
{
    /**
     * Base URL API KHGT Muhammadiyah.
     */
    private const BASE_URL =
        'https://api-khgt.muhammadiyah.or.id';

    /**
     * Mengambil jadwal sholat Muhammadiyah dari API KHGT.
     *
     * @param float $latitude
     * @param float $longitude
     * @param string $date Format Y-m-d
     * @return array
     *
     * @throws RuntimeException
     */
    public function getPrayerSchedule(
        float $latitude,
        float $longitude,
        string $date
    ): array {
        $response = Http::timeout(20)
            ->retry(2, 1000)
            ->post(
                self::BASE_URL . '/api/sholat/schedule',
                [
                    'lat' => $latitude,
                    'lng' => $longitude,
                    'date' => $date,
                    'mode' => 'daily',
                ]
            );

        if (!$response->successful()) {
            throw new RuntimeException(
                'API KHGT gagal diakses. HTTP status: '
                . $response->status()
            );
        }

        $data = $response->json();

        if (!is_array($data)) {
            throw new RuntimeException(
                'Response API KHGT tidak valid.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Pastikan API menyatakan request berhasil
        |--------------------------------------------------------------------------
        */

        if (($data['success'] ?? false) !== true) {
            throw new RuntimeException(
                'API KHGT mengembalikan status gagal.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Ambil daftar schedule
        |--------------------------------------------------------------------------
        */

        $schedules =
            $data['data']['schedules'] ?? null;

        if (
            !is_array($schedules) ||
            empty($schedules)
        ) {
            throw new RuntimeException(
                'Jadwal sholat tidak ditemukan pada response API KHGT.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Karena mode=daily, seharusnya hanya ada satu jadwal.
        | Cari jadwal yang tanggalnya sesuai request.
        |--------------------------------------------------------------------------
        */

        $schedule = null;

        foreach ($schedules as $item) {
            if (
                is_array($item) &&
                ($item['date'] ?? null) === $date
            ) {
                $schedule = $item;
                break;
            }
        }

        if (!$schedule) {
            throw new RuntimeException(
                'API KHGT tidak mengembalikan jadwal untuk tanggal '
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
                !array_key_exists($field, $schedule) ||
                $schedule[$field] === null ||
                $schedule[$field] === ''
            ) {
                throw new RuntimeException(
                    'Field '
                    . $field
                    . ' tidak tersedia pada response API KHGT.'
                );
            }
        }

        return $schedule;
    }
}
