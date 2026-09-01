<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KelolaTvController extends Controller
{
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
        |
        | Jika URL memiliki ?device=DEVICE_CODE,
        | gunakan device tersebut.
        |
        | Jika tidak, otomatis gunakan device aktif pertama.
        |
        */

        $selectedDevice = null;

        if ($request->filled('device')) {
            $selectedDevice = $devices
                ->firstWhere('device_code', $request->device);
        }

        if (!$selectedDevice) {
            $selectedDevice = $devices
                ->firstWhere('is_active', true);
        }

        if (!$selectedDevice) {
            $selectedDevice = $devices->first();
        }

        return view('admin.kelolatv.index', [
            'user' => $user,
            'masjid' => $masjid,
            'devices' => $devices,
            'selectedDevice' => $selectedDevice,
        ]);
    }
}