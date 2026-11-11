<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Masjid;
use App\Models\PrayerSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DisplayController extends Controller
{
    /**
     * Ambil data masjid berdasarkan ID.
     */
    public function masjid(int $id): JsonResponse
    {
        $masjid = Masjid::find($id);

        if (!$masjid) {
            return response()->json([
                'success' => false,
                'message' => 'Data masjid tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,

            // Waktu resmi dari server Laravel dalam UTC.
            'server_time' => now()
                ->utc()
                ->toIso8601String(),

            'data' => [
                'id' => $masjid->id,
                'nama' => $masjid->nama,
                'alamat' => $masjid->alamat,
                'timezone' => $masjid->timezone,
                'prayer_mode_text' => $masjid->prayer_mode_text,

                'logo' => $masjid->logo
                    ? asset('storage/' . $masjid->logo)
                    : null,
            ],
        ]);
    }

    /**
     * Ambil data device + masjid untuk TV.
     */
    public function device(string $deviceCode): JsonResponse
    {
        $device = Device::with('masjid')
            ->where('device_code', $deviceCode)
            ->where('is_active', true)
            ->first();

        if (!$device) {
            return response()->json([
                'success' => false,
                'message' => 'Device tidak ditemukan atau tidak aktif',
            ], 404);
        }

        // Catat waktu terakhir TV terhubung.
        $device->update([
            'last_seen_at' => now(),
        ]);

        $masjid = $device->masjid;

        if (!$masjid || !$masjid->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Masjid tidak ditemukan atau tidak aktif',
            ], 404);
        }

        /*
         * Ambil pengaturan waktu sholat berdasarkan masjid.
         *
         * Setiap sholat memiliki pengaturan masing-masing:
         * - adzan_duration
         * - iqomah_duration
         * - prayer_mode_duration
         */
        $prayerSettings = PrayerSetting::where('masjid_id', $masjid->id)
            ->get()
            ->keyBy('prayer_name')
            ->map(function ($setting) {
                return [
                    'adzan_duration' => (int) $setting->adzan_duration,
                    'iqomah_duration' => (int) $setting->iqomah_duration,
                    'prayer_mode_duration' => (int) $setting->prayer_mode_duration,
                ];
            });

        return response()->json([
            'success' => true,

            /*
             * Waktu resmi dari server.
             *
             * SELALU UTC.
             *
             * Flutter akan mengubahnya ke timezone masjid.
             */
            'server_time' => now()
                ->utc()
                ->toIso8601String(),

            'device' => [
                'id' => $device->id,
                'masjid_id' => $device->masjid_id,
                'nama' => $device->nama,
                'device_code' => $device->device_code,
                'is_active' => $device->is_active,
                'last_seen_at' => $device->last_seen_at,
                'theme_color' => $device->theme_color,
                'theme_layout' => $device->theme_layout,
                'modules' => $device->modules ?? [],
            ],

            'masjid' => [
                'id' => $masjid->id,
                'nama' => $masjid->nama,
                'alamat' => $masjid->alamat,

                /*
                 * Contoh:
                 * Asia/Jakarta
                 * Asia/Makassar
                 * Asia/Jayapura
                 */
                'timezone' => $masjid->timezone,
                'prayer_mode_text' => $masjid->prayer_mode_text,

                'logo' => $masjid->logo
                    ? asset('storage/' . $masjid->logo)
                    : null,

                /*
                 * Jenis jadwal sholat:
                 * nasional / muhammadiyah
                 */
                'type_jadwal_sholat' => $masjid->type_jadwal_sholat,

                /*
                 * Pengaturan durasi masing-masing sholat.
                 */
                'prayer_settings' => $prayerSettings,
            ],
        ]);
    }

    /**
     * Pairing perangkat TV.
     */
    public function pair(Request $request): JsonResponse
    {
        $request->validate([
            'device_code' => ['required', 'string'],
        ]);

        // =========================================================
        // CARI DEVICE
        // =========================================================

        $device = Device::with('masjid')
            ->where('device_code', $request->device_code)
            ->where('is_active', true)
            ->first();

        if (!$device) {
            return response()->json([
                'success' => false,
                'message' => 'Kode perangkat tidak ditemukan atau tidak aktif.',
            ], 404);
        }

        // =========================================================
        // CEK MASJID
        // =========================================================

        if (!$device->masjid || !$device->masjid->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Masjid untuk perangkat ini tidak aktif.',
            ], 403);
        }

        // =========================================================
        // GENERATE TOKEN REALTIME
        // =========================================================
        //
        // Token asli hanya dikirim sekali ke Flutter.
        // Yang disimpan di database hanyalah hash-nya.
        //
        // =========================================================

        $realtimeToken = Str::random(64);

        // =========================================================
        // UPDATE DEVICE
        // =========================================================

        $device->update([
            'last_seen_at' => now(),

            'realtime_token_hash' => hash(
                'sha256',
                $realtimeToken
            ),
        ]);

        // =========================================================
        // AMBIL PENGATURAN WAKTU SHOLAT
        // =========================================================

        $prayerSettings = PrayerSetting::where(
                'masjid_id',
                $device->masjid->id
            )
            ->get()
            ->keyBy('prayer_name')
            ->map(function ($setting) {
                return [
                    'adzan_duration' => (int) $setting->adzan_duration,
                    'iqomah_duration' => (int) $setting->iqomah_duration,
                    'prayer_mode_duration' => (int) $setting->prayer_mode_duration,
                ];
            });

        // =========================================================
        // RESPONSE
        // =========================================================

        return response()->json([
            'success' => true,

            'message' => 'Perangkat berhasil dipasangkan.',

            /*
             * Waktu resmi server.
             *
             * SELALU UTC.
             */
            'server_time' => now()
                ->utc()
                ->toIso8601String(),

            'data' => [
                'device' => [
                    'id' => $device->id,
                    'masjid_id' => $device->masjid_id,
                    'nama' => $device->nama,
                    'device_code' => $device->device_code,
                    'is_active' => $device->is_active,
                    'last_seen_at' => $device->last_seen_at,
                    'theme_color' => $device->theme_color,
                    'theme_layout' => $device->theme_layout,
                    'modules' => $device->modules ?? [],
                ],

                'masjid' => [
                    'id' => $device->masjid->id,
                    'nama' => $device->masjid->nama,
                    'alamat' => $device->masjid->alamat,
                    'timezone' => $device->masjid->timezone,
                    'prayer_mode_text' => $device->masjid->prayer_mode_text,

                    'logo' => $device->masjid->logo
                        ? asset(
                            'storage/' .
                            $device->masjid->logo
                        )
                        : null,

                    // PENGATURAN JADWAL SHOLAT
                    'type_jadwal_sholat' =>
                        $device->masjid->type_jadwal_sholat,

                    /*
                     * Pengaturan waktu sholat per sholat.
                     *
                     * Contoh:
                     *
                     * subuh:
                     *   adzan_duration: 3
                     *   iqomah_duration: 10
                     *   prayer_mode_duration: 30
                     */
                    'prayer_settings' => $prayerSettings,
                ],

                /*
                 * Token realtime untuk Flutter.
                 *
                 * JANGAN simpan token asli di database.
                 */
                'realtime_token' => $realtimeToken,
            ],
        ]);
    }
}