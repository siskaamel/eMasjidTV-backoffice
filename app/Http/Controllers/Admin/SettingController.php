<?php

namespace App\Http\Controllers\Admin;

use App\Events\MasjidIdentityUpdated;
use App\Http\Controllers\Controller;
use App\Models\Masjid;
use App\Models\PrayerSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Menampilkan halaman pengaturan.
     */
    public function index()
    {
        $masjid = Auth::user()->masjid;

        $masjid->load('devices');

        $provinsi = DB::table('wilayah')
            ->whereRaw(
                'CHAR_LENGTH(kode) = 2'
            )
            ->orderBy('nama')
            ->get([
                'kode',
                'nama',
            ]);

        return view(
            'admin.settings.index',
            compact(
                'masjid',
                'provinsi'
            )
        );
    }


    /**
     * ================================================================
     * WAKTU SHOLAT
     * ================================================================
     */

    /**
     * Menampilkan halaman Waktu Sholat.
     *
     * Pengaturan disimpan berdasarkan masing-masing waktu sholat:
     * - Subuh
     * - Dzuhur
     * - Ashar
     * - Maghrib
     * - Isya
     */
    public function waktuSholat()
    {
        $masjid = Auth::user()->masjid;

        if (!$masjid) {
            abort(
                404,
                'Data masjid tidak ditemukan.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Daftar waktu sholat
        |--------------------------------------------------------------------------
        */

        $prayers = [
            'subuh' => 'Subuh',
            'dzuhur' => 'Dzuhur',
            'ashar' => 'Ashar',
            'maghrib' => 'Maghrib',
            'isya' => 'Isya',
        ];

        /*
        |--------------------------------------------------------------------------
        | Pastikan setiap waktu sholat memiliki pengaturan
        |--------------------------------------------------------------------------
        |
        | Ini juga berguna untuk masjid baru.
        | Jika pengaturan belum ada, otomatis dibuat dengan nilai default.
        |
        */

        foreach ($prayers as $prayer => $label) {

            PrayerSetting::firstOrCreate(
                [
                    'masjid_id' => $masjid->id,
                    'prayer_name' => $prayer,
                ],
                [
                    'adzan_duration' => 3,
                    'iqomah_duration' => 10,
                    'prayer_mode_duration' => 30,
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Ambil pengaturan waktu sholat
        |--------------------------------------------------------------------------
        |
        | Diurutkan:
        | Subuh → Dzuhur → Ashar → Maghrib → Isya
        |
        */

        $settings = PrayerSetting::where(
            'masjid_id',
            $masjid->id
        )
            ->orderByRaw("
                CASE prayer_name
                    WHEN 'subuh' THEN 1
                    WHEN 'dzuhur' THEN 2
                    WHEN 'ashar' THEN 3
                    WHEN 'maghrib' THEN 4
                    WHEN 'isya' THEN 5
                    ELSE 99
                END
            ")
            ->get()
            ->keyBy('prayer_name');


        return view(
            'admin.settings.waktu-sholat',
            compact(
                'masjid',
                'prayers',
                'settings'
            )
        );
    }


   /**
 * Menyimpan pengaturan Waktu Sholat.
 *
 * Setiap waktu sholat memiliki durasi:
 * - Adzan
 * - Iqomah
 * - Mode Sholat
 *
 * Semua satuannya adalah menit.
 *
 * Jenis jadwal sholat:
 * - Nasional
 * - Muhammadiyah
 */
public function updateWaktuSholat(
    Request $request
) {
    $masjid = Auth::user()->masjid;

    if (!$masjid) {
        abort(
            404,
            'Data masjid tidak ditemukan.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Daftar waktu sholat
    |--------------------------------------------------------------------------
    */

    $prayers = [
        'subuh',
        'dzuhur',
        'ashar',
        'maghrib',
        'isya',
    ];

    /*
    |--------------------------------------------------------------------------
    | NORMALISASI KEY SETTINGS
    |--------------------------------------------------------------------------
    |
    | Form seharusnya mengirim:
    |
    | settings[subuh]
    | settings[dzuhur]
    | settings[ashar]
    | settings[maghrib]
    | settings[isya]
    |
    | Tetapi jika browser/form mengirim:
    |
    | settings[Subuh]
    | settings[Dzuhur]
    | settings[Ashar]
    | settings[Maghrib]
    | settings[Isya]
    |
    | maka key tersebut dinormalisasi menjadi lowercase
    | sebelum masuk ke proses validasi.
    |
    */

    $settingsInput = $request->input(
        'settings',
        []
    );

    $normalizedSettings = [];

    foreach ($settingsInput as $prayer => $values) {

        $normalizedPrayer = strtolower(
            trim($prayer)
        );

        $normalizedSettings[$normalizedPrayer] =
            $values;
    }

    $request->merge([
        'settings' => $normalizedSettings,
    ]);

    /*
    |--------------------------------------------------------------------------
    | Rules validasi
    |--------------------------------------------------------------------------
    */

    $rules = [
        'type_jadwal_sholat' => [
            'required',
            'in:nasional,muhammadiyah',
        ],
    ];

    $messages = [
        'type_jadwal_sholat.required' =>
            'Jenis jadwal sholat wajib dipilih.',

        'type_jadwal_sholat.in' =>
            'Jenis jadwal sholat tidak valid.',
    ];

    foreach ($prayers as $prayer) {

        /*
        |--------------------------------------------------------------------------
        | Durasi Adzan
        |--------------------------------------------------------------------------
        */

        $rules[
            "settings.$prayer.adzan_duration"
        ] = [
            'required',
            'integer',
            'min:1',
            'max:60',
        ];

        /*
        |--------------------------------------------------------------------------
        | Durasi Iqomah
        |--------------------------------------------------------------------------
        */

        $rules[
            "settings.$prayer.iqomah_duration"
        ] = [
            'required',
            'integer',
            'min:1',
            'max:60',
        ];

        /*
        |--------------------------------------------------------------------------
        | Durasi Mode Sholat
        |--------------------------------------------------------------------------
        */

        $rules[
            "settings.$prayer.prayer_mode_duration"
        ] = [
            'required',
            'integer',
            'min:1',
            'max:180',
        ];

        /*
        |--------------------------------------------------------------------------
        | Pesan validasi Adzan
        |--------------------------------------------------------------------------
        */

        $messages[
            "settings.$prayer.adzan_duration.required"
        ] = 'Durasi Adzan wajib diisi.';

        $messages[
            "settings.$prayer.adzan_duration.integer"
        ] = 'Durasi Adzan harus berupa angka.';

        $messages[
            "settings.$prayer.adzan_duration.min"
        ] = 'Durasi Adzan minimal 1 menit.';

        $messages[
            "settings.$prayer.adzan_duration.max"
        ] = 'Durasi Adzan maksimal 60 menit.';

        /*
        |--------------------------------------------------------------------------
        | Pesan validasi Iqomah
        |--------------------------------------------------------------------------
        */

        $messages[
            "settings.$prayer.iqomah_duration.required"
        ] = 'Durasi Iqomah wajib diisi.';

        $messages[
            "settings.$prayer.iqomah_duration.integer"
        ] = 'Durasi Iqomah harus berupa angka.';

        $messages[
            "settings.$prayer.iqomah_duration.min"
        ] = 'Durasi Iqomah minimal 1 menit.';

        $messages[
            "settings.$prayer.iqomah_duration.max"
        ] = 'Durasi Iqomah maksimal 60 menit.';

        /*
        |--------------------------------------------------------------------------
        | Pesan validasi Mode Sholat
        |--------------------------------------------------------------------------
        */

        $messages[
            "settings.$prayer.prayer_mode_duration.required"
        ] = 'Durasi Mode Sholat wajib diisi.';

        $messages[
            "settings.$prayer.prayer_mode_duration.integer"
        ] = 'Durasi Mode Sholat harus berupa angka.';

        $messages[
            "settings.$prayer.prayer_mode_duration.min"
        ] = 'Durasi Mode Sholat minimal 1 menit.';

        $messages[
            "settings.$prayer.prayer_mode_duration.max"
        ] = 'Durasi Mode Sholat maksimal 180 menit.';
    }

    /*
    |--------------------------------------------------------------------------
    | Validasi request
    |--------------------------------------------------------------------------
    */

    $validated = $request->validate(
        $rules,
        $messages
    );

    /*
    |--------------------------------------------------------------------------
    | Simpan semua pengaturan
    |--------------------------------------------------------------------------
    */

    DB::transaction(
        function () use (
            $masjid,
            $prayers,
            $validated
        ) {

            /*
            |--------------------------------------------------------------------------
            | Simpan jenis jadwal sholat
            |--------------------------------------------------------------------------
            */

            $masjid->type_jadwal_sholat =
                $validated['type_jadwal_sholat'];

            $masjid->save();

            /*
            |--------------------------------------------------------------------------
            | Simpan durasi setiap waktu sholat
            |--------------------------------------------------------------------------
            */

            foreach ($prayers as $prayer) {

                PrayerSetting::updateOrCreate(
                    [
                        'masjid_id' => $masjid->id,
                        'prayer_name' => $prayer,
                    ],
                    [
                        'adzan_duration' =>
                            $validated[
                                'settings'
                            ][$prayer][
                                'adzan_duration'
                            ],

                        'iqomah_duration' =>
                            $validated[
                                'settings'
                            ][$prayer][
                                'iqomah_duration'
                            ],

                        'prayer_mode_duration' =>
                            $validated[
                                'settings'
                            ][$prayer][
                                'prayer_mode_duration'
                            ],
                    ]
                );
            }
        }
    );

    /*
    |--------------------------------------------------------------------------
    | Kembali ke halaman Waktu Sholat
    |--------------------------------------------------------------------------
    */

    return redirect()
        ->route(
            'admin.settings.waktu-sholat'
        )
        ->with(
            'success',
            'Pengaturan waktu sholat berhasil diperbarui.'
        );
}


    /**
     * ================================================================
     * IDENTITAS MASJID
     * ================================================================
     */

    /**
     * Menampilkan halaman Identitas Masjid.
     *
     * Halaman ini sekarang berisi:
     * - Nama masjid
     * - Logo masjid
     * - Alamat
     * - Provinsi
     * - Kabupaten/Kota
     * - Kecamatan
     */
    public function identitas()
    {
        $masjid = Auth::user()->masjid;

        if (!$masjid) {
            abort(
                404,
                'Data masjid tidak ditemukan.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Daftar provinsi
        |--------------------------------------------------------------------------
        */

        $provinsi = DB::table('wilayah')
            ->whereRaw(
                'CHAR_LENGTH(kode) = 2'
            )
            ->orderBy('nama')
            ->get([
                'kode',
                'nama',
            ]);

        /*
        |--------------------------------------------------------------------------
        | Tentukan wilayah yang sedang tersimpan
        |--------------------------------------------------------------------------
        */

        $selectedKecamatan =
            $masjid->kecamatan_id ?? '';

        $selectedKabupaten =
            $selectedKecamatan
                ? substr(
                    $selectedKecamatan,
                    0,
                    5
                )
                : '';

        $selectedProvinsi =
            $selectedKecamatan
                ? substr(
                    $selectedKecamatan,
                    0,
                    2
                )
                : '';

        return view(
            'admin.settings.identitas',
            compact(
                'masjid',
                'provinsi',
                'selectedProvinsi',
                'selectedKabupaten',
                'selectedKecamatan'
            )
        );
    }


    /**
     * Menyimpan perubahan Identitas Masjid.
     *
     * Data yang disimpan:
     * - Nama
     * - Logo
     * - Alamat
     * - Provinsi
     * - Kabupaten/Kota
     * - Kecamatan
     * - Latitude
     * - Longitude
     * - Timezone
     */
    public function updateIdentitas(
        Request $request
    ) {
        $masjid = Auth::user()->masjid;

        if (!$masjid) {
            abort(
                404,
                'Data masjid tidak ditemukan.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Validasi
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:255',
            ],

            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],

            'alamat' => [
                'nullable',
                'string',
            ],

            'provinsi' => [
                'required',
                'string',
                'regex:/^\d{2}$/',
                'exists:wilayah,kode',
            ],

            'kabupaten' => [
                'required',
                'string',
                'regex:/^\d{2}\.\d{2}$/',
                'exists:wilayah,kode',
            ],

            'kecamatan_id' => [
                'required',
                'string',
                'regex:/^\d{2}\.\d{2}\.\d{2}$/',
                'exists:wilayah,kode',
            ],
        ], [
            'nama.required' =>
                'Nama masjid wajib diisi.',

            'nama.string' =>
                'Nama masjid harus berupa teks.',

            'nama.max' =>
                'Nama masjid maksimal 255 karakter.',

            'logo.image' =>
                'File logo harus berupa gambar.',

            'logo.mimes' =>
                'Logo harus berformat JPG, JPEG, atau PNG.',

            'logo.max' =>
                'Ukuran logo maksimal 2MB.',

            'alamat.string' =>
                'Alamat harus berupa teks.',

            'provinsi.required' =>
                'Provinsi wajib dipilih.',

            'provinsi.regex' =>
                'Format kode provinsi tidak valid.',

            'provinsi.exists' =>
                'Provinsi yang dipilih tidak ditemukan.',

            'kabupaten.required' =>
                'Kabupaten/Kota wajib dipilih.',

            'kabupaten.regex' =>
                'Format kode kabupaten/kota tidak valid.',

            'kabupaten.exists' =>
                'Kabupaten/Kota yang dipilih tidak ditemukan.',

            'kecamatan_id.required' =>
                'Kecamatan wajib dipilih.',

            'kecamatan_id.regex' =>
                'Format kode kecamatan tidak valid.',

            'kecamatan_id.exists' =>
                'Kecamatan yang dipilih tidak ditemukan.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Pastikan kecamatan sesuai dengan kabupaten
        |--------------------------------------------------------------------------
        */

        $expectedKabupaten = substr(
            $validated['kecamatan_id'],
            0,
            5
        );

        if (
            $validated['kabupaten'] !==
            $expectedKabupaten
        ) {
            return back()
                ->withErrors([
                    'kecamatan_id' =>
                        'Kecamatan yang dipilih tidak sesuai dengan kabupaten/kota.',
                ])
                ->withInput();
        }

        /*
        |--------------------------------------------------------------------------
        | Pastikan kecamatan sesuai dengan provinsi
        |--------------------------------------------------------------------------
        */

        $expectedProvinsi = substr(
            $validated['kecamatan_id'],
            0,
            2
        );

        if (
            $validated['provinsi'] !==
            $expectedProvinsi
        ) {
            return back()
                ->withErrors([
                    'kecamatan_id' =>
                        'Kecamatan yang dipilih tidak sesuai dengan provinsi.',
                ])
                ->withInput();
        }

        /*
        |--------------------------------------------------------------------------
        | Ambil koordinat kecamatan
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
        | Tentukan timezone
        |--------------------------------------------------------------------------
        */

        $timezone = $this->getTimezoneByProvince(
            $validated['provinsi']
        );

        /*
        |--------------------------------------------------------------------------
        | Update data masjid
        |--------------------------------------------------------------------------
        */

        $masjid->nama =
            $validated['nama'];

        $masjid->alamat =
            $validated['alamat'] ?? null;

        $masjid->kecamatan_id =
            $validated['kecamatan_id'];

        $masjid->latitude =
            $boundary->lat;

        $masjid->longitude =
            $boundary->lng;

        $masjid->timezone =
            $timezone;

        /*
        |--------------------------------------------------------------------------
        | Upload Logo
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('logo')) {

            if (
                $masjid->logo &&
                Storage::disk('public')->exists(
                    $masjid->logo
                )
            ) {
                Storage::disk('public')->delete(
                    $masjid->logo
                );
            }

            $path = $request
                ->file('logo')
                ->store(
                    'logo-masjid',
                    'public'
                );

            $masjid->logo =
                $path;
        }

        /*
        |--------------------------------------------------------------------------
        | Simpan
        |--------------------------------------------------------------------------
        */

        $masjid->save();

        /*
        |--------------------------------------------------------------------------
        | Broadcast perubahan ke TV
        |--------------------------------------------------------------------------
        */

        \Log::info(
            '🔥 AKAN BROADCAST IDENTITAS MASJID',
            [
                'masjid_id' => $masjid->id,
                'nama' => $masjid->nama,
                'alamat' => $masjid->alamat,
                'kecamatan_id' => $masjid->kecamatan_id,
                'latitude' => $masjid->latitude,
                'longitude' => $masjid->longitude,
                'timezone' => $masjid->timezone,
            ]
        );

        broadcast(
            new MasjidIdentityUpdated(
                $masjid
            )
        );

        \Log::info(
            '🔥 BROADCAST IDENTITAS MASJID SELESAI'
        );

        return redirect()
            ->route(
                'admin.settings.identitas'
            )
            ->with(
                'success',
                'Identitas masjid berhasil diperbarui.'
            );
    }


    /**
     * ================================================================
     * TAMPILAN MODE SHOLAT
     * ================================================================
     */

    /**
     * Halaman Tampilan Mode Sholat
     */
    public function tampilanModeSholat()
    {
        $masjid = Auth::user()->masjid;

        return view(
            'admin.settings.tampilan-mode-sholat',
            compact('masjid')
        );
    }


    /**
     * Simpan Tampilan Mode Sholat
     */
    public function updateTampilanModeSholat(
        Request $request
    ) {
        $masjid = Auth::user()->masjid;

        $validated = $request->validate([
            'prayer_mode_text' => [
                'required',
                'string',
                'max:1000',
            ],
        ], [
            'prayer_mode_text.required' =>
                'Tulisan saat sholat wajib diisi.',

            'prayer_mode_text.string' =>
                'Tulisan saat sholat harus berupa teks.',

            'prayer_mode_text.max' =>
                'Tulisan saat sholat maksimal 1000 karakter.',
        ]);

        $masjid->update([
            'prayer_mode_text' =>
                $validated['prayer_mode_text'],
        ]);

        return redirect()
            ->route(
                'admin.settings.tampilan-mode-sholat'
            )
            ->with(
                'success',
                'Tulisan saat sholat berhasil disimpan.'
            );
    }


    /**
     * ================================================================
     * UPDATE PENGATURAN LAMA
     * ================================================================
     */

    /**
     * Menyimpan perubahan data masjid.
     *
     * Method ini masih dipertahankan karena route
     * settings.update masih digunakan oleh sistem lama.
     */
    public function update(
        Request $request
    ) {
        $masjid = Auth::user()->masjid;

        if (!$masjid) {
            abort(
                404,
                'Data masjid tidak ditemukan.'
            );
        }

        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:255',
            ],

            'alamat' => [
                'nullable',
                'string',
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
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ], [
            'nama.required' =>
                'Nama masjid wajib diisi.',

            'kecamatan_id.required' =>
                'Kecamatan wajib dipilih.',

            'kecamatan_id.regex' =>
                'Format kecamatan tidak valid.',

            'kecamatan_id.exists' =>
                'Kecamatan yang dipilih tidak ditemukan.',

            'type_jadwal_sholat.required' =>
                'Jenis jadwal sholat wajib dipilih.',

            'type_jadwal_sholat.in' =>
                'Jenis jadwal sholat tidak valid.',

            'logo.image' =>
                'File logo harus berupa gambar.',

            'logo.mimes' =>
                'Logo harus berformat JPG, JPEG, atau PNG.',

            'logo.max' =>
                'Ukuran logo maksimal 2MB.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Ambil data koordinat kecamatan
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
        | Tentukan timezone berdasarkan kode provinsi
        |--------------------------------------------------------------------------
        */

        $kodeProvinsi = substr(
            $validated['kecamatan_id'],
            0,
            2
        );

        $timezone = $this->getTimezoneByProvince(
            $kodeProvinsi
        );

        /*
        |--------------------------------------------------------------------------
        | Update data masjid
        |--------------------------------------------------------------------------
        */

        $masjid->nama =
            $validated['nama'];

        $masjid->alamat =
            $validated['alamat'] ?? null;

        $masjid->kecamatan_id =
            $validated['kecamatan_id'];

        $masjid->latitude =
            $boundary->lat;

        $masjid->longitude =
            $boundary->lng;

        $masjid->timezone =
            $timezone;

        $masjid->type_jadwal_sholat =
            $validated['type_jadwal_sholat'];

        /*
        |--------------------------------------------------------------------------
        | Upload logo
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('logo')) {

            if (
                $masjid->logo &&
                Storage::disk('public')->exists(
                    $masjid->logo
                )
            ) {
                Storage::disk('public')->delete(
                    $masjid->logo
                );
            }

            $path = $request
                ->file('logo')
                ->store(
                    'logo-masjid',
                    'public'
                );

            $masjid->logo =
                $path;
        }

        /*
        |--------------------------------------------------------------------------
        | Simpan
        |--------------------------------------------------------------------------
        */

        $masjid->save();

        /*
        |--------------------------------------------------------------------------
        | Broadcast
        |--------------------------------------------------------------------------
        */

        \Log::info(
            '🔥 AKAN BROADCAST MASJID',
            [
                'masjid_id' => $masjid->id,
                'nama' => $masjid->nama,
            ]
        );

        broadcast(
            new MasjidIdentityUpdated(
                $masjid
            )
        );

        \Log::info(
            '🔥 BROADCAST SELESAI'
        );

        return redirect()
            ->route(
                'admin.settings.index'
            )
            ->with(
                'success',
                'Pengaturan masjid berhasil diperbarui.'
            );
    }


    /**
     * ================================================================
     * WILAYAH
     * ================================================================
     */

    /**
     * Mengambil daftar kabupaten/kota berdasarkan provinsi.
     */
    public function kabupaten(
        string $kodeProvinsi
    ) {
        $kabupaten = DB::table('wilayah')
            ->whereRaw(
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
     * Mengambil daftar kecamatan berdasarkan kabupaten/kota.
     */
    public function kecamatan(
        string $kodeKabupaten
    ) {
        $kecamatan = DB::table('wilayah')
            ->whereRaw(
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


    /**
     * ================================================================
     * TIMEZONE
     * ================================================================
     */

    /**
     * Menentukan timezone berdasarkan kode provinsi.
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