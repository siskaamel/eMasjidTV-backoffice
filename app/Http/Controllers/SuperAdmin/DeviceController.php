<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Masjid;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DeviceController extends Controller
{
    /**
     * Daftar seluruh device.
     */
    public function index()
    {
        $devices = Device::with('masjid')
            ->latest()
            ->paginate(15);

        return view(
            'superadmin.devices.index',
            compact('devices')
        );
    }

    /**
     * Form tambah device.
     */
    public function create()
    {
        $masjids = Masjid::where('is_active', true)
            ->orderBy('nama')
            ->get();

        return view(
            'superadmin.devices.create',
            compact('masjids')
        );
    }

    /**
     * Simpan device baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'masjid_id' => [
                'required',
                'exists:masjids,id',
            ],

            'nama' => [
                'required',
                'string',
                'max:255',
            ],
        ]);

        /*
        |----------------------------------------------------------------------
        | Pastikan masjid masih aktif
        |----------------------------------------------------------------------
        */

        $masjid = Masjid::where('id', $validated['masjid_id'])
            ->where('is_active', true)
            ->firstOrFail();

        /*
        |----------------------------------------------------------------------
        | Generate Device Code
        |----------------------------------------------------------------------
        |
        | Contoh:
        | EMSTV-8F4A2C91
        |
        | Device code menjadi identitas perangkat ketika aplikasi TV
        | melakukan registrasi / koneksi ke backend.
        |
        */

        do {
            $deviceCode = 'EMSTV-' . strtoupper(
                Str::random(8)
            );
        } while (
            Device::where('device_code', $deviceCode)->exists()
        );

        $device = Device::create([
            'masjid_id' => $masjid->id,
            'nama' => $validated['nama'],
            'device_code' => $deviceCode,
            'is_active' => true,
        ]);

        return redirect()
            ->route('superadmin.devices.show', $device)
            ->with(
                'success',
                'Perangkat berhasil didaftarkan.'
            );
    }

    /**
     * Detail device.
     */
    public function show(Device $device)
    {
        $device->load('masjid');

        return view(
            'superadmin.devices.show',
            compact('device')
        );
    }

    /**
     * Form edit device.
     */
    public function edit(Device $device)
    {
        $masjids = Masjid::where('is_active', true)
            ->orderBy('nama')
            ->get();

        return view(
            'superadmin.devices.edit',
            compact('device', 'masjids')
        );
    }

    /**
     * Update device.
     */
    public function update(
        Request $request,
        Device $device
    ) {
        $validated = $request->validate([
            'masjid_id' => [
                'required',
                'exists:masjids,id',
            ],

            'nama' => [
                'required',
                'string',
                'max:255',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],
        ]);

        $masjid = Masjid::where('id', $validated['masjid_id'])
            ->where('is_active', true)
            ->firstOrFail();

        $device->update([
            'masjid_id' => $masjid->id,
            'nama' => $validated['nama'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('superadmin.devices.show', $device)
            ->with(
                'success',
                'Data perangkat berhasil diperbarui.'
            );
    }

    /**
     * Nonaktifkan device.
     *
     * Tidak menghapus data device karena production.
     */
    public function destroy(Device $device)
    {
        $device->update([
            'is_active' => false,
        ]);

        return redirect()
            ->route('superadmin.devices.index')
            ->with(
                'success',
                'Perangkat berhasil dinonaktifkan.'
            );
    }
}