<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Masjid;
use App\Models\PrayerSchedule;
use App\Services\AladhanService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class PrayerScheduleController extends Controller
{
    protected AladhanService $aladhanService;

    public function __construct(AladhanService $aladhanService)
    {
        $this->aladhanService = $aladhanService;
    }

    public function sync(
        Request $request,
        int $masjidId,
    ): JsonResponse{
        $request->validate([
            'date' => [
                'nullable',
                'date_format:Y-m-d',
            ],
        ]);

        $masjid = Masjid::find($masjidId);
        if(!$masjid){
            return response()->json([
                'success' => false,
                'message' => 'Masjid tidak ditemukan.',

            ], 404);
        }

        if(!$masjid->is_active){
            return response()->json([
                'success' => false,
                'message' => 'Masjid tidak aktif.',
            ], 403);
        }
        if (
            $masjid->latitude === null ||
            $masjid->longitude === null 
        ){
            return response()->json([
                'success' => false,
                'message' => 'Masjid tidak memiliki koordinat (latitude/longitude).',
            ], 422);
        }

        $date = $request->input(
            'date',
            Carbon::now($masjid->timezone)->format('Y-m-d')
        );

        try{
            $aladhanDate = Carbon::createFromFormat(
                'Y-m-d',
                $date
            )->format('Y-m-d');

            $data = $this->aladhanService->getPrayerSchedule(
                (float) $masjid->latitude,
                (float) $masjid->longitude,
                $aladhanDate,
            );

            $timings = $data['timings'] ?? null;

            if (!$timings){
                return response()->json([
                    'success' => false,
                    'message' => 'Jadwal sholat tidak ditemukan di response Aladhan.',
                ], 502);
            }

            $prayerSchedule = PrayerSchedule::updateOrCreate(
                [
                    'masjid_id' => $masjid->id,
                    'date' => $date,
                ],
                [
                    'imsak' => $this->cleanTime(
                        $timings['Imsak'] ?? null
                    ),

                    'subuh' => $this->cleanTime(
                        $timings['Fajr'] ?? null
                    ),

                    'syuruq' => $this->cleanTime(
                        $timings['Sunrise'] ?? null
                    ),

                    'dhuhur' => $this->cleanTime(
                        $timings['Dhuhr'] ?? null
                    ),

                    'ashar' => $this->cleanTime(
                        $timings['Asr'] ?? null
                    ),

                    'maghrib' => $this->cleanTime(
                        $timings['Maghrib'] ?? null
                    ),

                    'isya' => $this->cleanTime(
                        $timings['Isha'] ?? null
                    ),

                    'source' => 'aladhan',
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Jadwal sholat berhasil disinkronkan.',
                'data' => [
                    'id' => $prayerSchedule->id,
                    'masjid_id' => $prayerSchedule->masjid_id,
                    'date' => $prayerSchedule->date
                        ->format('Y-m-d'),

                    'imsak' => $prayerSchedule->imsak,
                    'subuh' => $prayerSchedule->subuh,
                    'syuruq' => $prayerSchedule->syuruq,
                    'dhuhur' => $prayerSchedule->dhuhur,
                    'ashar' => $prayerSchedule->ashar,
                    'maghrib' => $prayerSchedule->maghrib,
                    'isya' => $prayerSchedule->isya,

                    'source' => $prayerSchedule->source,
                ],
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal melakukan sinkronisasi jadwal sholat.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    private function cleanTime(?string $time): ?string
    {
        if (!$time) {
            return null;
        }

        return substr(trim($time), 0, 5);
    }

    /**
 * Ambil jadwal sholat hari ini.
 */
public function today(int $masjidId): JsonResponse
{
    // ============================================================
    // 1. AMBIL MASJID
    // ============================================================

    $masjid = Masjid::find($masjidId);

    if (!$masjid) {
        return response()->json([
            'success' => false,
            'message' => 'Masjid tidak ditemukan.',
        ], 404);
    }

    // ============================================================
    // 2. CEK STATUS MASJID
    // ============================================================

    if (!$masjid->is_active) {
        return response()->json([
            'success' => false,
            'message' => 'Masjid tidak aktif.',
        ], 403);
    }

    // ============================================================
    // 3. TANGGAL HARI INI SESUAI TIMEZONE MASJID
    // ============================================================

    $today = Carbon::now($masjid->timezone)->format('Y-m-d');

    // ============================================================
    // 4. CEK JADWAL DI DATABASE
    // ============================================================

    $schedule = PrayerSchedule::where('masjid_id', $masjid->id)
        ->where('date', $today)
        ->first();

    // ============================================================
    // 5. JIKA BELUM ADA, AMBIL OTOMATIS DARI ALADHAN
    // ============================================================

    if (!$schedule) {

        if (
            $masjid->latitude === null ||
            $masjid->longitude === null
        ) {
            return response()->json([
                'success' => false,
                'message' =>
                    'Masjid tidak memiliki koordinat latitude/longitude.',
            ], 422);
        }

        try {

            // ----------------------------------------------------
            // REQUEST KE ALADHAN
            // ----------------------------------------------------

            $data = $this->aladhanService->getPrayerSchedule(
                (float) $masjid->latitude,
                (float) $masjid->longitude,
                $today
            );

            $timings = $data['timings'] ?? null;

            if (!$timings) {
                return response()->json([
                    'success' => false,
                    'message' =>
                        'Jadwal sholat tidak ditemukan dari AlAdhan.',
                ], 502);
            }

            // ----------------------------------------------------
            // SIMPAN KE DATABASE
            // ----------------------------------------------------

            $schedule = PrayerSchedule::updateOrCreate(
                [
                    'masjid_id' => $masjid->id,
                    'date' => $today,
                ],
                [
                    'imsak' => $this->cleanTime(
                        $timings['Imsak'] ?? null
                    ),

                    'subuh' => $this->cleanTime(
                        $timings['Fajr'] ?? null
                    ),

                    'syuruq' => $this->cleanTime(
                        $timings['Sunrise'] ?? null
                    ),

                    'dhuhur' => $this->cleanTime(
                        $timings['Dhuhr'] ?? null
                    ),

                    'ashar' => $this->cleanTime(
                        $timings['Asr'] ?? null
                    ),

                    'maghrib' => $this->cleanTime(
                        $timings['Maghrib'] ?? null
                    ),

                    'isya' => $this->cleanTime(
                        $timings['Isha'] ?? null
                    ),

                    'source' => 'aladhan',
                ]
            );

        } catch (Throwable $e) {

            return response()->json([
                'success' => false,
                'message' =>
                    'Gagal mengambil jadwal sholat dari AlAdhan.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // ============================================================
    // 6. KIRIM JADWAL KE TV
    // ============================================================

    return response()->json([
        'success' => true,

        'data' => [
            'id' => $schedule->id,
            'masjid_id' => $schedule->masjid_id,
            'date' => $schedule->date->format('Y-m-d'),

            'imsak' => $schedule->imsak,
            'subuh' => $schedule->subuh,
            'syuruq' => $schedule->syuruq,
            'dhuhur' => $schedule->dhuhur,
            'ashar' => $schedule->ashar,
            'maghrib' => $schedule->maghrib,
            'isya' => $schedule->isya,

            'source' => $schedule->source,
        ],
    ]);
}
}