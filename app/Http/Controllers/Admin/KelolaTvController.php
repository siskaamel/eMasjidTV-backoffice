<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Events\DeviceThemeUpdated;
use Illuminate\Validation\Rule;

class KelolaTvController extends Controller
{
    /**
     * ============================================================
     * HALAMAN KELOLA TV
     * ============================================================
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $masjid = $user->masjid;

        if (!$masjid) {
            abort(404, 'Masjid tidak ditemukan.');
        }

        /*
        |--------------------------------------------------------------------------
        | Ambil perangkat TV milik masjid yang sedang login
        |--------------------------------------------------------------------------
        */

        $devices = $masjid->devices()
            ->orderBy('nama')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Pilih device
        |--------------------------------------------------------------------------
        */

        $selectedDevice = null;

        if ($request->filled('device')) {
            $selectedDevice = $devices
                ->firstWhere(
                    'device_code',
                    $request->input('device')
                );
        }

        if (!$selectedDevice) {
            $selectedDevice = $devices
                ->firstWhere('is_active', true);
        }

        if (!$selectedDevice) {
            $selectedDevice = $devices->first();
        }

        /*
        |--------------------------------------------------------------------------
        | Statistik & Data Konten Berdasarkan Model Content
        |--------------------------------------------------------------------------
        */

        // Total keseluruhan konten milik masjid
        $totalKonten = $masjid->contents()->count();

        // Konten yang sedang aktif berdasarkan kolom 'is_active'
        $kontenAktif = $masjid->contents()
            ->where('is_active', true)
            ->count();

        // Mengambil daftar konten terbaru
        $pengumumanTerbaru = $masjid->contents()
            ->latest()
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Tampilkan Halaman
        |--------------------------------------------------------------------------
        */

        return view('admin.kelolatv.index', [
            'user' => $user,
            'masjid' => $masjid,
            'devices' => $devices,
            'selectedDevice' => $selectedDevice,

            // Tetap dipertahankan dari controller kamu
            'totalKonten' => $totalKonten,
            'kontenAktif' => $kontenAktif,
            'pengumumanTerbaru' => $pengumumanTerbaru,
        ]);
    }


    /**
     * ============================================================
     * UPDATE PENGATURAN TAMPILAN TV
     * ============================================================
     */
    public function updateTheme(Request $request)
    {
        $user = $request->user();

        $masjid = $user->masjid;

        if (!$masjid) {
            abort(404, 'Masjid tidak ditemukan.');
        }

        /*
        |--------------------------------------------------------------------------
        | Validasi Input
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'device_code' => [
                'required',
                'string',
            ],

           'theme' => [
            'required',
            'string',
            Rule::in(array_keys(config('tv_themes.themes'))),
        ],

            'modules' => [
                'nullable',
                'array',
            ],

            'modules.*' => [
                'string',
                'in:jadwal_sholat,poster,pengumuman,running_text',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Cari Device
        |--------------------------------------------------------------------------
        |
        | Pastikan perangkat tersebut benar-benar milik masjid
        | yang sedang login.
        |
        */

        $device = $masjid->devices()
            ->where(
                'device_code',
                $validated['device_code']
            )
            ->firstOrFail();

        /*
        |--------------------------------------------------------------------------
        | Simpan Pengaturan Perangkat TV
        |--------------------------------------------------------------------------
        */

        $preset = config('tv_themes.themes.' . $validated['theme']);

        $device->update([
            'theme_color' => $validated['theme'],

            'theme_layout' => $preset['layout'],

            'modules' => $validated['modules'] ?? [],
        ]);

        event(new DeviceThemeUpdated($device));

        /*
        |--------------------------------------------------------------------------
        | Kembali ke Device yang Baru Disimpan
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('admin.kelola-tv.index', [
                'device' => $device->device_code,
            ])
            ->with(
                'success',
                'Pengaturan tampilan TV berhasil disimpan.'
            );
    }
}