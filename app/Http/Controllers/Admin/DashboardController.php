<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Content;
use App\Models\Device;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | MASJID USER
        |--------------------------------------------------------------------------
        */

        $masjid = $user->masjid;

        if (!$masjid) {
            abort(404, 'Masjid untuk user ini tidak ditemukan.');
        }

        $masjidId = $masjid->id;


        /*
        |--------------------------------------------------------------------------
        | TOTAL KONTEN
        |--------------------------------------------------------------------------
        */

        $totalKonten = Content::where('masjid_id', $masjidId)
            ->count();


        /*
        |--------------------------------------------------------------------------
        | KONTEN AKTIF
        |--------------------------------------------------------------------------
        */

        $kontenAktif = Content::where('masjid_id', $masjidId)
            ->where('is_active', true)
            ->count();


        /*
        |--------------------------------------------------------------------------
        | PENGUMUMAN TERBARU
        |--------------------------------------------------------------------------
        */

        $pengumumanTerbaru = Content::where('masjid_id', $masjidId)
            ->where('type', 'text')
            ->orderByDesc('created_at')
            ->limit(3)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | DEVICE / TV UTAMA
        |--------------------------------------------------------------------------
        */

        $device = Device::where('masjid_id', $masjidId)
            ->where('is_active', true)
            ->orderBy('id')
            ->first();


        /*
        |--------------------------------------------------------------------------
        | STATUS ONLINE DEVICE
        |--------------------------------------------------------------------------
        */

        $deviceOnline = $device?->isOnline() ?? false;


        /*
        |--------------------------------------------------------------------------
        | DASHBOARD
        |--------------------------------------------------------------------------
        */

        return view('admin.dashboard', compact(
            'user',
            'masjid',
            'totalKonten',
            'kontenAktif',
            'pengumumanTerbaru',
            'device',
            'deviceOnline'
        ));
    }
}