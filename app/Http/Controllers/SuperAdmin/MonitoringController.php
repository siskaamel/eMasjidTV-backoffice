<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Device;

class MonitoringController extends Controller
{
    /**
     * Halaman monitoring seluruh perangkat.
     */
    public function index()
    {
        $onlineDevices = Device::where('is_active', true)
            ->whereNotNull('last_seen_at')
            ->where('last_seen_at', '>=', now()->subMinutes(5))
            ->count();

        $offlineDevices = Device::where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('last_seen_at')
                    ->orWhere('last_seen_at', '<', now()->subMinutes(5));
            })
            ->count();

        $inactiveDevices = Device::where('is_active', false)
            ->count();

        $totalDevices = Device::count();

        $devices = Device::with('masjid')
            ->latest('updated_at')
            ->paginate(15);

        return view(
            'superadmin.monitoring.index',
            compact(
                'devices',
                'onlineDevices',
                'offlineDevices',
                'inactiveDevices',
                'totalDevices'
            )
        );
    }
}