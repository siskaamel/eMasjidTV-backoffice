<?php

namespace App\Console\Commands;

use App\Models\Masjid;
use App\Services\KhgtService;
use App\Services\SimasService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

class SyncPrayerSchedules extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'prayer-schedules:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description =
        'Sinkronisasi jadwal sholat berdasarkan stok jadwal ke depan';

    public function __construct(
        private SimasService $simasService,
        private KhgtService $khgtService,
    ) {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('=== Sinkronisasi Jadwal Sholat ===');

        $masjids = Masjid::query()
            ->where('is_active', true)
            ->get();

        if ($masjids->isEmpty()) {
            $this->warn('Tidak ada masjid aktif.');

            return self::SUCCESS;
        }

        foreach ($masjids as $masjid) {
            $this->syncMasjid($masjid);
        }

        $this->newLine();
        $this->info('=== Sinkronisasi selesai ===');

        return self::SUCCESS;
    }

    private function syncMasjid(Masjid $masjid): void
    {
        $this->newLine();

        $this->line(
            "Masjid #{$masjid->id}: {$masjid->nama}"
        );

        if (
            !in_array(
                $masjid->type_jadwal_sholat,
                ['nasional', 'muhammadiyah'],
                true
            )
        ) {
            $this->error(
                '  Gagal: type_jadwal_sholat tidak valid.'
            );

            return;
        }

        if (
            $masjid->latitude === null ||
            $masjid->longitude === null
        ) {
            $this->error(
                '  Gagal: latitude/longitude belum tersedia.'
            );

            return;
        }

        $timezone = $masjid->timezone ?: 'Asia/Jakarta';

        $startDate = Carbon::now($timezone)->startOfDay();

        /*
         * Kita selalu menjaga stok sampai 30 hari
         * ke depan.
         */
        $endDate = $startDate->copy()->addDays(29);

        /*
         * Ambil semua tanggal yang sudah tersedia
         * dalam periode 30 hari.
         */
        $existingDates = DB::table('prayer_schedules')
            ->where('masjid_id', $masjid->id)
            ->whereBetween('date', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ])
            ->pluck('date')
            ->map(fn ($date) => (string) $date)
            ->flip();

        /*
         * Hitung stok jadwal berurutan mulai hari ini.
         *
         * Contoh:
         * 14 Sep ada
         * 15 Sep ada
         * 16 Sep tidak ada
         *
         * Maka stok = 2 hari.
         */
        $availableDays = 0;

        for (
            $date = $startDate->copy();
            $date->lte($endDate);
            $date->addDay()
        ) {
            $dateString = $date->toDateString();

            if (!isset($existingDates[$dateString])) {
                break;
            }

            $availableDays++;
        }

        $this->line(
            "  Periode target: {$startDate->toDateString()} s/d {$endDate->toDateString()}"
        );

        $this->line(
            "  Stok jadwal berurutan: {$availableDays} hari"
        );

        /*
         * Kalau stok masih lebih dari 7 hari,
         * tidak perlu request API.
         */
        if ($availableDays > 7) {
            $this->info(
                '  ✓ Stok masih aman (> 7 hari). Tidak perlu sinkronisasi.'
            );

            return;
        }

        /*
         * Kalau stok <= 7 hari, kita isi semua
         * tanggal yang belum tersedia sampai 30 hari.
         */
        $missingDates = [];

        for (
            $date = $startDate->copy();
            $date->lte($endDate);
            $date->addDay()
        ) {
            $dateString = $date->toDateString();

            if (!isset($existingDates[$dateString])) {
                $missingDates[] = $dateString;
            }
        }

        $this->line(
            '  Jadwal perlu diambil: '
            . count($missingDates)
            . ' hari'
        );

        if (empty($missingDates)) {
            $this->info(
                '  ✓ Jadwal sudah lengkap sampai 30 hari.'
            );

            return;
        }

        $region = null;

        if ($masjid->type_jadwal_sholat === 'nasional') {
            try {
                $region = $this->getSimasRegion($masjid);
            } catch (Throwable $e) {
                $this->error(
                    '  Gagal menentukan wilayah SIMAS: '
                    . $e->getMessage()
                );

                return;
            }

            $this->line(
                '  Provider: SIMAS Kemenag'
            );

            $this->line(
                "  Wilayah: {$region['provinsi']} / {$region['kabupaten']}"
            );
        } else {
            $this->line(
                '  Provider: API KHGT Muhammadiyah'
            );

            $this->line(
                "  Koordinat: {$masjid->latitude}, {$masjid->longitude}"
            );
        }

        $saved = 0;
        $failed = 0;

        foreach ($missingDates as $date) {
            try {
                if ($masjid->type_jadwal_sholat === 'nasional') {
                    $schedule = $this->simasService->getPrayerSchedule(
                        $region['provinsi'],
                        $region['kabupaten'],
                        $date
                    );

                    $source = 'simas_kemenag';
                } else {
                    $schedule = $this->khgtService->getPrayerSchedule(
                        (float) $masjid->latitude,
                        (float) $masjid->longitude,
                        $date
                    );

                    $source = 'khgt_muhammadiyah';
                }

                DB::table('prayer_schedules')->updateOrInsert(
                    [
                        'masjid_id' => $masjid->id,
                        'date' => $date,
                    ],
                    [
                        'imsak' => $schedule['imsak'],
                        'subuh' => $schedule['subuh'],
                        'syuruq' => $schedule['terbit'],
                        'dhuhur' => $schedule['dzuhur'],
                        'ashar' => $schedule['ashar'],
                        'maghrib' => $schedule['maghrib'],
                        'isya' => $schedule['isya'],
                        'source' => $source,
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );

                $saved++;

                $this->info(
                    "  ✓ {$date} berhasil disimpan."
                );
            } catch (Throwable $e) {
                $failed++;

                $this->error(
                    "  ✗ {$date} gagal: {$e->getMessage()}"
                );
            }
        }

        $this->newLine();

        $this->line(
            "  Hasil: {$saved} berhasil, {$failed} gagal."
        );
    }

    private function getSimasRegion(Masjid $masjid): array
    {
        $kecamatanId = $masjid->kecamatan_id;

        if (!$kecamatanId) {
            throw new \RuntimeException(
                'kecamatan_id belum tersedia.'
            );
        }

        $kodeProvinsi = substr($kecamatanId, 0, 2);
        $kodeKabupaten = substr($kecamatanId, 0, 5);

        $provinsi = DB::table('wilayah')
            ->where('kode', $kodeProvinsi)
            ->value('nama');

        $kabupaten = DB::table('wilayah')
            ->where('kode', $kodeKabupaten)
            ->value('nama');

        if (!$provinsi) {
            throw new \RuntimeException(
                "Provinsi dengan kode {$kodeProvinsi} tidak ditemukan."
            );
        }

        if (!$kabupaten) {
            throw new \RuntimeException(
                "Kabupaten/kota dengan kode {$kodeKabupaten} tidak ditemukan."
            );
        }

        return [
            'kode_provinsi' => $kodeProvinsi,
            'kode_kabupaten' => $kodeKabupaten,
            'provinsi' => $provinsi,
            'kabupaten' => $kabupaten,
        ];
    }
}