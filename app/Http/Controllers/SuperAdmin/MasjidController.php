<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Masjid;
use App\Models\User;
use App\Models\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MasjidController extends Controller
{
    /**
     * Daftar semua masjid.
     */
    public function index()
    {
        $totalMasjid = Masjid::count();

        $totalAktif = Masjid::where(
            'is_active',
            true
        )->count();

        $totalNonaktif = Masjid::where(
            'is_active',
            false
        )->count();

        $masjids = Masjid::withCount([
            'users',
            'devices',
        ])
            ->latest()
            ->paginate(10);

        return view(
            'superadmin.masjids.index',
            compact(
                'masjids',
                'totalMasjid',
                'totalAktif',
                'totalNonaktif'
            )
        );
    }


    /**
     * Form tambah masjid.
     */
    public function create()
    {
        $provinsi = Wilayah::whereRaw(
            'CHAR_LENGTH(kode) = 2'
        )
            ->orderBy('nama')
            ->get();

        return view(
            'superadmin.masjids.create',
            compact('provinsi')
        );
    }


    /**
     * Simpan masjid baru.
     */
    public function store(
        Request $request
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

            'emasjid_domain' => [
                'required',
                'string',
                'max:255',
                'regex:/^(?!https?:\/\/)(?!www\.)([a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?\.)+[a-zA-Z]{2,}$/',
                'unique:masjids,emasjid_domain',
            ],

            'kecamatan_id' => [
                'required',
                'string',
                'regex:/^\d{2}\.\d{2}\.\d{2}$/',
                'exists:wilayah,kode',
            ],

            'type_jadwal_sholat' => [
                'required',
                'in:nasional,muhammadiyah',
            ],

            'logo' => [
                'nullable',
                'file',
                'image',
                'max:2048',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],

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

            'device_name' => [
                'required',
                'string',
                'max:255',
            ],
        ]);


        $boundary = DB::table('wilayah_boundaries')
            ->where(
                'kode',
                $validated['kecamatan_id']
            )
            ->first();


        if (!$boundary) {

            return back()
                ->withErrors([
                    'kecamatan_id' =>
                        'Data koordinat untuk kecamatan yang dipilih belum tersedia.',
                ])
                ->withInput();
        }


        $timezone = $this->getTimezoneByProvince(
            substr(
                $validated['kecamatan_id'],
                0,
                2
            )
        );


        DB::transaction(function () use (
            $request,
            $validated,
            $boundary,
            $timezone
        ) {

            $logo = null;


            if ($request->hasFile('logo')) {
    $logo = $this->saveLogo($request->file('logo'));
}


            $masjid = Masjid::create([
                'nama' => $validated['nama'],

                'alamat' => $validated['alamat'],

                'kecamatan_id' =>
                    $validated['kecamatan_id'],

                'latitude' =>
                    $boundary->lat,

                'longitude' =>
                    $boundary->lng,

                'timezone' =>
                    $timezone,

                'type_jadwal_sholat' =>
                    $validated['type_jadwal_sholat'],

                'emasjid_domain' =>
                    $validated['emasjid_domain'],

                'logo' =>
                    $logo,

                'is_active' =>
                    $request->boolean(
                        'is_active'
                    ),
            ]);


            User::create([
                'masjid_id' =>
                    $masjid->id,

                'role' =>
                    'admin_masjid',

                'name' =>
                    $validated['admin_name'],

                'email' =>
                    $validated['admin_email'],

                'password' =>
                    Hash::make(
                        $validated['admin_password']
                    ),
            ]);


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


            Device::create([
                'masjid_id' =>
                    $masjid->id,

                'nama' =>
                    $validated['device_name'],

                'device_code' =>
                    $deviceCode,

                'is_active' =>
                    true,
            ]);
        });


        return redirect()
            ->route(
                'superadmin.masjids.index'
            )
            ->with(
                'success',
                'Masjid, akun admin, dan perangkat TV berhasil didaftarkan.'
            );
    }


    /**
     * Detail masjid.
     */
    public function show(
        Masjid $masjid
    ) {
        $masjid->load([
            'users',
            'devices',
            'kecamatan',
        ]);

        return view(
            'superadmin.masjids.show',
            compact('masjid')
        );
    }


    /**
     * Form edit masjid.
     */
    public function edit(
        Masjid $masjid
    ) {
        $masjid->load([
            'users',
            'devices',
            'kecamatan',
        ]);

        $provinsi = Wilayah::whereRaw(
            'CHAR_LENGTH(kode) = 2'
        )
            ->orderBy('nama')
            ->get();

        return view(
            'superadmin.masjids.edit',
            compact(
                'masjid',
                'provinsi'
            )
        );
    }


    /**
     * Update data masjid.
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

            'emasjid_domain' => [
                'required',
                'string',
                'max:255',
                'regex:/^(?!https?:\/\/)(?!www\.)([a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?\.)+[a-zA-Z]{2,}$/',
                'unique:masjids,emasjid_domain,' . $masjid->id,
            ],

            'kecamatan_id' => [
                'required',
                'string',
                'regex:/^\d{2}\.\d{2}\.\d{2}$/',
                'exists:wilayah,kode',
            ],

            'type_jadwal_sholat' => [
                'required',
                'in:nasional,muhammadiyah',
            ],

            'logo' => [
                'nullable',
                'file',
                'image',
                'max:2048',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | Ambil koordinat berdasarkan kecamatan
        |--------------------------------------------------------------------------
        */

        $boundary = DB::table('wilayah_boundaries')
            ->where(
                'kode',
                $validated['kecamatan_id']
            )
            ->first();


        if (!$boundary) {

            return back()
                ->withErrors([
                    'kecamatan_id' =>
                        'Data koordinat untuk kecamatan yang dipilih belum tersedia.',
                ])
                ->withInput();
        }


        /*
        |--------------------------------------------------------------------------
        | Tentukan timezone berdasarkan provinsi
        |--------------------------------------------------------------------------
        */

        $timezone = $this->getTimezoneByProvince(
            substr(
                $validated['kecamatan_id'],
                0,
                2
            )
        );


        /*
        |--------------------------------------------------------------------------
        | Siapkan data yang akan diperbarui
        |--------------------------------------------------------------------------
        */

        $data = [
            'nama' =>
                $validated['nama'],

            'alamat' =>
                $validated['alamat'],

            'emasjid_domain' =>
                $validated['emasjid_domain'],

            'kecamatan_id' =>
                $validated['kecamatan_id'],

            'latitude' =>
                $boundary->lat,

            'longitude' =>
                $boundary->lng,

            'timezone' =>
                $timezone,

            'type_jadwal_sholat' =>
                $validated['type_jadwal_sholat'],

            'is_active' =>
                $request->boolean(
                    'is_active'
                ),
        ];

        $oldLogo = $masjid->logo;


        /*
        |--------------------------------------------------------------------------
        | Upload logo baru jika ada
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('logo')) {
    $data['logo'] = $this->saveLogo($request->file('logo'));
}


        /*
        |--------------------------------------------------------------------------
        | Update data masjid
        |--------------------------------------------------------------------------
        */

        $masjid->update($data);

// Hapus logo lama setelah logo baru berhasil disimpan
if (
    $request->hasFile('logo') &&
    $oldLogo &&
    str_starts_with($oldLogo, 'logo-masjid/') &&
    basename($oldLogo) === substr($oldLogo, strlen('logo-masjid/'))
) {
    $oldLogoPath = storage_path('app/public/' . $oldLogo);

    if (is_file($oldLogoPath)) {
        unlink($oldLogoPath);
    }
}


        return redirect()
            ->route(
                'superadmin.masjids.show',
                $masjid
            )
            ->with(
                'success',
                'Data masjid berhasil diperbarui.'
            );
    }


    /**
     * Nonaktifkan masjid.
     */
    public function destroy(
        Masjid $masjid
    ) {
        $masjid->update([
            'is_active' => false,
        ]);

        return redirect()
            ->route(
                'superadmin.masjids.index'
            )
            ->with(
                'success',
                'Masjid berhasil dinonaktifkan.'
            );
    }


    /**
     * Ambil daftar kabupaten/kota berdasarkan provinsi.
     */
    public function kabupaten(
        string $kodeProvinsi
    ) {
        $kabupaten = Wilayah::whereRaw(
            'CHAR_LENGTH(kode) = 5'
        )
            ->where(
                'kode',
                'like',
                $kodeProvinsi . '.%'
            )
            ->orderBy('nama')
            ->get([
                'kode',
                'nama',
            ]);

        return response()->json(
            $kabupaten
        );
    }


    /**
     * Ambil daftar kecamatan berdasarkan kabupaten/kota.
     */
    public function kecamatan(
        string $kodeKabupaten
    ) {
        $kecamatan = Wilayah::whereRaw(
            'CHAR_LENGTH(kode) = 8'
        )
            ->where(
                'kode',
                'like',
                $kodeKabupaten . '.%'
            )
            ->orderBy('nama')
            ->get([
                'kode',
                'nama',
            ]);

        return response()->json(
            $kecamatan
        );
    }

    private function saveLogo($file): string
{
    $imageInfo = getimagesize($file->getPathname());

    if (!$imageInfo) {
        throw new \RuntimeException('File bukan gambar yang valid.');
    }

    $allowedMime = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    $mime = $imageInfo['mime'] ?? '';

    if (!isset($allowedMime[$mime])) {
        throw new \RuntimeException('Format logo tidak didukung.');
    }

    $directory = storage_path('app/public/logo-masjid');

    if (!is_dir($directory)) {
        mkdir($directory, 0755, true);
    }

    $filename = Str::uuid() . '.' . $allowedMime[$mime];

    $file->move($directory, $filename);

    return 'logo-masjid/' . $filename;
}


    /**
     * Tentukan timezone berdasarkan kode provinsi.
     */
    private function getTimezoneByProvince(
        string $kodeProvinsi
    ): string {
        $wita = [
            '52',
            '53',
            '61',
            '62',
            '63',
            '64',
            '65',
            '71',
            '72',
            '73',
            '74',
            '75',
            '76',
        ];


        $wit = [
            '81',
            '82',
            '91',
            '92',
            '93',
            '94',
            '95',
            '96',
        ];


        if (
            in_array(
                $kodeProvinsi,
                $wit,
                true
            )
        ) {
            return 'Asia/Jayapura';
        }


        if (
            in_array(
                $kodeProvinsi,
                $wita,
                true
            )
        ) {
            return 'Asia/Makassar';
        }


        return 'Asia/Jakarta';
    }
}