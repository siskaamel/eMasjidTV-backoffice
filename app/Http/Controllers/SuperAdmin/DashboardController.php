<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Masjid;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | STATISTIK
        |--------------------------------------------------------------------------
        */

        $totalMasjids = Masjid::count();

        $totalAdmins = User::where('role', 'admin_masjid')
            ->count();

        $totalDevices = Device::count();

        /*
        |--------------------------------------------------------------------------
        | DEVICE ONLINE
        |--------------------------------------------------------------------------
        |
        | Device dianggap online apabila heartbeat terakhir
        | masih dalam 5 menit terakhir.
        |
        */

        $onlineDevices = Device::where('is_active', true)
            ->whereNotNull('last_seen_at')
            ->where(
                'last_seen_at',
                '>=',
                now()->subMinutes(5)
            )
            ->count();

        /*
        |--------------------------------------------------------------------------
        | DEVICE TERBARU
        |--------------------------------------------------------------------------
        */

        $recentDevices = Device::with('masjid')
            ->latest('updated_at')
            ->take(8)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | MASJID TERBARU
        |--------------------------------------------------------------------------
        */

        $recentMasjids = Masjid::with([
            'users' => function ($query) {
                $query->where('role', 'admin_masjid');
            },
            'devices',
        ])
            ->latest()
            ->take(8)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | AKTIVITAS
        |--------------------------------------------------------------------------
        |
        | Untuk tahap awal kita buat dari aktivitas data yang memang
        | tersedia. Nanti bisa diganti Activity Log.
        |
        */

        $activities = [];

        foreach (
            Masjid::latest('created_at')->take(5)->get()
            as $masjid
        ) {
            $activities[] = [
                'icon' => 'fa-mosque',
                'message' => 'Masjid "' . $masjid->nama . '" terdaftar.',
                'created_at' => $masjid->created_at->diffForHumans(),
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | VIEW
        |--------------------------------------------------------------------------
        */

        return view('superadmin.dashboard', compact(
            'totalMasjids',
            'totalAdmins',
            'totalDevices',
            'onlineDevices',
            'recentDevices',
            'recentMasjids',
            'activities',
        ));
    }
}