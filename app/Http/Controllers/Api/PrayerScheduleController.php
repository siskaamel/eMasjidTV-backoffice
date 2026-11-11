<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Masjid;
use App\Models\PrayerSchedule;
use App\Services\KhgtService;
use App\Services\SimasService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class PrayerScheduleController extends Controller
{
    protected SimasService $simasService;
    protected KhgtService $khgtService;

    public function __construct(
        SimasService $simasService,
        KhgtService $khgtService
    ) {
        $this->simasService = $simasService;
        $this->khgtService = $khgtService;
    }

    /**
     * Sinkronisasi jadwal sholat 30 hari ke depan.
     *
     * Tanggal yang sudah tersedia di database
     * tidak akan diminta ulang ke provider.
     */
    public function sync(
        Request $request,
        int $masjidId,
    ): JsonResponse {
        $request->validate([
            'date' => [
                'nullable',
                'date_format:Y-m-d',
            ],
        ]);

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
        // 3. CEK JENIS JADWAL
        // ============================================================

        if (!in_array(
            $masjid->type_jadwal_sholat,
            ['nasional', 'muhammadiyah'],
            true
        )) {
            return response()->json([
                'success' => false,
                'message' => 'Jenis jadwal sholat belum dipilih.',
            ], 422);
        }

        // ============================================================
        // 4. CEK KOORDINAT
        // ============================================================

        if (
            $masjid->latitude === null ||
            $masjid->longitude === null
        ) {
            return response()->json([
                'success' => false,
                'message' =>
                    'Masjid tidak memiliki koordinat (latitude/longitude).',
            ], 422);
        }

        // ============================================================
        // 5. TANGGAL AWAL
        // ============================================================

        $timezone = $masjid->timezone ?: 'Asia/Jakarta';

        $startDate = $request->filled('date')
            ? Carbon::createFromFormat(
                'Y-m-d',
                $request->input('date'),
                $timezone
            )->startOfDay()
            : Carbon::now($timezone)->startOfDay();

        // ============================================================
        // 6. TARGET 30 HARI
        // ============================================================

        $endDate = $startDate->copy()->addDays(29);

        // ============================================================
        // 7. BUAT DAFTAR TANGGAL
        // ============================================================

        $dates = [];

        for (
            $date = $startDate->copy();
            $date->lte($endDate);
            $date->addDay()
        ) {
            $dates[] = $date->format('Y-m-d');
        }

        // ============================================================
        // 8. CEK TANGGAL YANG SUDAH ADA
        // ============================================================

        $existingDates = PrayerSchedule::where(
            'masjid_id',
            $masjid->id
        )
            ->whereBetween('date', [
                $startDate->format('Y-m-d'),
                $endDate->format('Y-m-d'),
            ])
            ->pluck('date')
            ->map(function ($date) {
                return Carbon::parse($date)->format('Y-m-d');
            })
            ->toArray();

        $missingDates = array_values(
            array_diff($dates, $existingDates)
        );

        // ============================================================
        // 9. JIKA SUDAH LENGKAP 30 HARI
        // ============================================================

        if (empty($missingDates)) {
            return response()->json([
                'success' => true,
                'message' =>
                    'Jadwal sholat 30 hari sudah tersedia.',
                'data' => [
                    'masjid_id' => $masjid->id,
                    'type_jadwal_sholat' =>
                        $masjid->type_jadwal_sholat,
                    'start_date' =>
                        $startDate->format('Y-m-d'),
                    'end_date' =>
                        $endDate->format('Y-m-d'),
                    'total_days' => count($dates),
                    'existing_days' => count($existingDates),
                    'requested_days' => 0,
                    'saved_days' => 0,
                    'failed_days' => 0,
                    'failures' => [],
                ],
            ]);
        }

        // ============================================================
        // 10. SIAPKAN MAPPING SIMAS
        // ============================================================

        $simasRegion = null;

        if ($masjid->type_jadwal_sholat === 'nasional') {
            $simasRegion = $this->getSimasRegion($masjid);

            if (!$simasRegion) {
                return response()->json([
                    'success' => false,
                    'message' =>
                        'Provinsi atau kabupaten/kota tidak ditemukan berdasarkan kode Kemendagri kecamatan masjid.',
                ], 422);
            }
        }

        // ============================================================
        // 11. PROSES TANGGAL YANG BELUM ADA
        // ============================================================

        $savedDays = 0;
        $failedDays = 0;
        $failures = [];

        foreach ($missingDates as $date) {
            try {

                // ====================================================
                // NASIONAL → SIMAS
                // ====================================================

                if ($masjid->type_jadwal_sholat === 'nasional') {

                    $data = $this->simasService->getPrayerSchedule(
                        $simasRegion['provinsi'],
                        $simasRegion['kabupaten'],
                        $date
                    );

                    $source = 'simas_kemenag';
                }

                // ====================================================
                // MUHAMMADIYAH → KHGT
                // ====================================================

                else {

                    $data = $this->khgtService->getPrayerSchedule(
                        (float) $masjid->latitude,
                        (float) $masjid->longitude,
                        $date
                    );

                    $source = 'khgt_muhammadiyah';
                }

                // ====================================================
                // SIMPAN
                // ====================================================

                PrayerSchedule::updateOrCreate(
                    [
                        'masjid_id' => $masjid->id,
                        'date' => $date,
                    ],
                    [
                        'imsak' => $this->cleanTime(
                            $data['imsak'] ?? null
                        ),

                        'subuh' => $this->cleanTime(
                            $data['subuh'] ?? null
                        ),

                        'syuruq' => $this->cleanTime(
                            $data['terbit'] ?? null
                        ),

                        'dhuhur' => $this->cleanTime(
                            $data['dzuhur'] ?? null
                        ),

                        'ashar' => $this->cleanTime(
                            $data['ashar'] ?? null
                        ),

                        'maghrib' => $this->cleanTime(
                            $data['maghrib'] ?? null
                        ),

                        'isya' => $this->cleanTime(
                            $data['isya'] ?? null
                        ),

                        'source' => $source,
                    ]
                );

                $savedDays++;

            } catch (Throwable $e) {

                $failedDays++;

                $failures[] = [
                    'date' => $date,
                    'message' => $e->getMessage(),
                ];
            }
        }

        // ============================================================
        // 12. RESPONSE SYNC
        // ============================================================

        return response()->json([
            'success' => true,
            'message' =>
                $failedDays > 0
                    ? 'Sinkronisasi selesai, tetapi ada tanggal yang gagal.'
                    : 'Jadwal sholat 30 hari berhasil disinkronkan.',
            'data' => [
                'masjid_id' => $masjid->id,
                'type_jadwal_sholat' =>
                    $masjid->type_jadwal_sholat,

                'start_date' =>
                    $startDate->format('Y-m-d'),

                'end_date' =>
                    $endDate->format('Y-m-d'),

                'total_days' => count($dates),

                'existing_days' =>
                    count($existingDates),

                'requested_days' =>
                    count($missingDates),

                'saved_days' =>
                    $savedDays,

                'failed_days' =>
                    $failedDays,

                'failures' =>
                    $failures,
            ],
        ]);
    }

    /**
     * Ambil jadwal sholat hari ini.
     *
     * Jika jadwal hari ini sudah ada di database,
     * langsung dikirim ke Flutter.
     *
     * Jika belum ada, sinkronisasi 30 hari dilakukan terlebih dahulu.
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
        // 3. TANGGAL HARI INI
        // ============================================================

        $timezone = $masjid->timezone ?: 'Asia/Jakarta';

        $today = Carbon::now($timezone)->format('Y-m-d');

        // ============================================================
        // 4. CEK DATABASE
        // ============================================================

        $schedule = PrayerSchedule::where(
            'masjid_id',
            $masjid->id
        )
            ->where('date', $today)
            ->first();

        // ============================================================
        // 5. JIKA BELUM ADA → SYNC 30 HARI
        // ============================================================

        if (!$schedule) {

            $syncRequest = Request::create(
                '/api/prayer-schedule/sync',
                'POST',
                [
                    'date' => $today,
                ]
            );

            $syncResponse = $this->sync(
                $syncRequest,
                $masjidId
            );

            // Ambil kembali dari database
            $schedule = PrayerSchedule::where(
                'masjid_id',
                $masjid->id
            )
                ->where('date', $today)
                ->first();

            if (!$schedule) {
                return response()->json([
                    'success' => false,
                    'message' =>
                        'Jadwal sholat hari ini belum tersedia.',
                    'sync' =>
                        $syncResponse->getData(true),
                ], 503);
            }
        }

        // ============================================================
        // 6. KIRIM KE FLUTTER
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

        /**
     * Ambil jadwal sholat hari ini sampai 30 hari ke depan.
     *
     * Endpoint ini hanya membaca database.
     * Tidak melakukan request ke SIMAS maupun KHGT.
     */
    public function range(int $masjidId): JsonResponse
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
        // 3. TENTUKAN TANGGAL SESUAI TIMEZONE MASJID
        // ============================================================

        $timezone = $masjid->timezone ?: 'Asia/Jakarta';

        $startDate = Carbon::now($timezone)->startOfDay();

        $endDate = $startDate->copy()->addDays(29);

        // ============================================================
        // 4. AMBIL JADWAL DARI DATABASE
        // ============================================================

        $schedules = PrayerSchedule::where(
            'masjid_id',
            $masjid->id
        )
            ->whereBetween('date', [
                $startDate->format('Y-m-d'),
                $endDate->format('Y-m-d'),
            ])
            ->orderBy('date')
            ->get();

        // ============================================================
        // 5. FORMAT DATA
        // ============================================================

        $data = $schedules->map(function ($schedule) {
            return [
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
            ];
        })->values();

        // ============================================================
        // 6. RESPONSE
        // ============================================================

        return response()->json([
            'success' => true,

            'data' => [
                'masjid_id' => $masjid->id,

                'start_date' =>
                    $startDate->format('Y-m-d'),

                'end_date' =>
                    $endDate->format('Y-m-d'),

                'total_days' =>
                    $data->count(),

                'schedules' =>
                    $data,
            ],
        ]);
    }

    /**
     * Mendapatkan nama provinsi dan kabupaten/kota
     * berdasarkan kode Kemendagri dari kecamatan_id.
     *
     * Contoh:
     *
     * kecamatan_id = 33.28.01
     *
     * kode provinsi   = 33
     * kode kabupaten  = 33.28
     */
    private function getSimasRegion(
        Masjid $masjid
    ): ?array {
        $kecamatanId = $masjid->kecamatan_id;

        if (!$kecamatanId) {
            return null;
        }

        $kodeProvinsi = substr(
            $kecamatanId,
            0,
            2
        );

        $kodeKabupaten = substr(
            $kecamatanId,
            0,
            5
        );

        $provinsi = DB::table('wilayah')
            ->where('kode', $kodeProvinsi)
            ->value('nama');

        $kabupaten = DB::table('wilayah')
            ->where('kode', $kodeKabupaten)
            ->value('nama');

        if (!$provinsi || !$kabupaten) {
            return null;
        }

        return [
            'kode_provinsi' => $kodeProvinsi,
            'kode_kabupaten' => $kodeKabupaten,
            'provinsi' => $provinsi,
            'kabupaten' => $kabupaten,
        ];
    }

    /**
     * Membersihkan format waktu menjadi HH:mm.
     */
    private function cleanTime(
        ?string $time
    ): ?string {
        if (!$time) {
            return null;
        }

        return substr(
            trim($time),
            0,
            5
        );
    }
}