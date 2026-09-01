<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Events\MasjidIdentityUpdated;

class SettingController extends Controller
{
    /**
     * Menampilkan halaman pengaturan.
     */
    public function index()
    {
        $masjid = Auth::user()->masjid;

        return view('admin.settings.index', compact('masjid'));
    }


    /**
     * Menyimpan perubahan data masjid.
     */
    public function update(Request $request)
    {
        $masjid = Auth::user()->masjid;

        if (!$masjid) {
            abort(404, 'Data masjid tidak ditemukan.');
        }

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'alamat' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'nama.required' => 'Nama masjid wajib diisi.',
            'logo.image' => 'File logo harus berupa gambar.',
            'logo.mimes' => 'Logo harus berformat JPG, JPEG, atau PNG.',
            'logo.max' => 'Ukuran logo maksimal 2MB.',
        ]);


        /*
        |--------------------------------------------------------------------------
        | Update nama dan alamat
        |--------------------------------------------------------------------------
        */

        $masjid->nama = $validated['nama'];
        $masjid->alamat = $validated['alamat'] ?? null;


        /*
        |--------------------------------------------------------------------------
        | Upload logo
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('logo')) {

            // Hapus logo lama jika ada
            if ($masjid->logo && Storage::disk('public')->exists($masjid->logo)) {
                Storage::disk('public')->delete($masjid->logo);
            }

            // Simpan logo baru
            $path = $request->file('logo')->store(
                'logo-masjid',
                'public'
            );

            // Simpan path logo ke database
            $masjid->logo = $path;
        }


        /*
        |--------------------------------------------------------------------------
        | Simpan perubahan
        |--------------------------------------------------------------------------
        */

        // Simpan perubahan ke database
        $masjid->save();

        \Log::info('🔥 AKAN BROADCAST MASJID', [
            'masjid_id' => $masjid->id,
            'nama' => $masjid->nama,
        ]);

        // Cukup kirim model $masjid secara langsung seperti semula
        broadcast(new MasjidIdentityUpdated($masjid));

        \Log::info('🔥 BROADCAST SELESAI');


        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Pengaturan masjid berhasil diperbarui.');
    }
}