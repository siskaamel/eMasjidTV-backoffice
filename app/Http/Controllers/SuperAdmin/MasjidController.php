<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Masjid;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MasjidController extends Controller
{
    /**
     * Daftar masjid
     */
    public function index()
    {
        $masjids = Masjid::withCount([
            'users',
            'devices',
        ])
            ->latest()
            ->paginate(10);

        return view(
            'superadmin.masjids.index',
            compact('masjids')
        );
    }


    /**
     * Form tambah masjid
     */
    public function create()
    {
        return view('superadmin.masjids.create');
    }


    /**
     * Simpan masjid + admin + device
     */
    public function store(Request $request)
{
    $validated = $request->validate([
        'nama' => [
            'required',
            'string',
            'max:255',
        ],

        'alamat' => [
            'required',
            'string',
        ],

        'latitude' => [
            'required',
            'numeric',
            'between:-90,90',
        ],

        'longitude' => [
            'required',
            'numeric',
            'between:-180,180',
        ],

        'timezone' => [
            'required',
            'in:Asia/Jakarta,Asia/Makassar,Asia/Jayapura',
        ],

        'logo' => [
            'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:2048',
        ],

        'is_active' => [
            'nullable',
            'boolean',
        ],

        // ADMIN
        'admin_name' => [
            'required',
            'string',
            'max:255',
        ],

        'admin_email' => [
            'required',
            'email',
            'max:255',
            'unique:users,email',
        ],

        'admin_password' => [
            'required',
            'string',
            'min:8',
            'confirmed',
        ],

        // DEVICE
        'device_name' => [
            'required',
            'string',
            'max:255',
        ],
    ]);

    DB::transaction(function () use ($request, $validated) {

        /*
        |--------------------------------------------------------------------------
        | 1. Upload Logo
        |--------------------------------------------------------------------------
        */

        $logo = null;

        if ($request->hasFile('logo')) {
            $logo = $request
                ->file('logo')
                ->store('logo-masjid', 'public');
        }


        /*
        |--------------------------------------------------------------------------
        | 2. Buat Masjid
        |--------------------------------------------------------------------------
        */

        $masjid = Masjid::create([
            'nama' => $validated['nama'],
            'alamat' => $validated['alamat'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'timezone' => $validated['timezone'],
            'logo' => $logo,
            'is_active' => $request->boolean('is_active'),
        ]);


        /*
        |--------------------------------------------------------------------------
        | 3. Buat Admin Masjid
        |--------------------------------------------------------------------------
        */

        User::create([
            'masjid_id' => $masjid->id,
            'role' => 'admin_masjid',
            'name' => $validated['admin_name'],
            'email' => $validated['admin_email'],
            'password' => Hash::make(
                $validated['admin_password']
            ),
        ]);


        /*
        |--------------------------------------------------------------------------
        | 4. Generate Device Code
        |--------------------------------------------------------------------------
        */

        do {

            $deviceCode = 'EMTV-' . strtoupper(
                Str::random(8)
            );

        } while (
            Device::where(
                'device_code',
                $deviceCode
            )->exists()
        );


        /*
        |--------------------------------------------------------------------------
        | 5. Buat Device
        |--------------------------------------------------------------------------
        */

        Device::create([
            'masjid_id' => $masjid->id,
            'nama' => $validated['device_name'],
            'device_code' => $deviceCode,
            'is_active' => true,
        ]);
    });


    /*
    |--------------------------------------------------------------------------
    | 6. Kembali ke daftar masjid
    |--------------------------------------------------------------------------
    */

    return redirect()
        ->route('superadmin.masjids.index')
        ->with(
            'success',
            'Masjid, akun admin, dan perangkat TV berhasil didaftarkan.'
        );
}


    /**
     * Detail masjid
     */
    public function show(Masjid $masjid)
    {
        $masjid->load([
            'users',
            'devices',
        ]);

        return view(
            'superadmin.masjids.show',
            compact('masjid')
        );
    }


    /**
     * Form edit
     */
    public function edit(Masjid $masjid)
    {
        $masjid->load([
            'users',
            'devices',
        ]);

        return view(
            'superadmin.masjids.edit',
            compact('masjid')
        );
    }


    /**
     * Update masjid
     */
    public function update(
        Request $request,
        Masjid $masjid
    ) {
        $validated = $request->validate([

            'nama' => [
                'required',
                'string',
                'max:255',
            ],

            'alamat' => [
                'required',
                'string',
            ],

            'latitude' => [
                'required',
                'numeric',
                'between:-90,90',
            ],

            'longitude' => [
                'required',
                'numeric',
                'between:-180,180',
            ],

            'timezone' => [
                'required',
                'in:Asia/Jakarta,Asia/Makassar,Asia/Jayapura',
            ],

            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | LOGO
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('logo')) {

            if ($masjid->logo) {

                Storage::disk('public')
                    ->delete($masjid->logo);
            }

            $validated['logo'] = $request
                ->file('logo')
                ->store('logo-masjid', 'public');
        }


        $validated['is_active'] =
            $request->boolean('is_active');


        $masjid->update($validated);


        return redirect()
            ->route('superadmin.masjids.index')
            ->with(
                'success',
                'Data masjid berhasil diperbarui.'
            );
    }


    /**
     * Nonaktifkan masjid
     */
    public function destroy(Masjid $masjid)
    {
        $masjid->update([
            'is_active' => false,
        ]);

        return redirect()
            ->route('superadmin.masjids.index')
            ->with(
                'success',
                'Masjid berhasil dinonaktifkan.'
            );
    }
}