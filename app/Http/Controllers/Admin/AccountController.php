<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\PasswordChangeVerificationMail;
use App\Models\PasswordChangeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AccountController extends Controller
{
    /**
     * ================================================================
     * HALAMAN PROFIL ADMIN
     * ================================================================
     */
    public function profile()
    {
        $user = Auth::user();

        // Ambil data masjid yang terhubung dengan akun admin
        $masjid = $user->masjid;

        return view(
            'Admin.settings.profile',
            compact('user', 'masjid')
        );
    }


    /**
     * ================================================================
     * HALAMAN FORM GANTI PASSWORD
     * ================================================================
     */
    public function passwordForm()
    {
        $user = Auth::user();

        // Ambil data masjid yang terhubung dengan akun admin
        $masjid = $user->masjid;

        return view(
            'Admin.settings.password',
            compact('user', 'masjid')
        );
    }


    /**
     * ================================================================
     * LANGKAH 1: PERMINTAAN GANTI PASSWORD
     * ================================================================
     *
     * Password baru TIDAK langsung disimpan ke user.
     * Password baru disimpan sementara di tabel
     * password_change_requests, lalu link verifikasi
     * dikirim ke email.
     */
    public function requestPasswordChange(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([

            'current_password' => [
                'required',
                'current_password',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

        ], [

            'current_password.required' =>
                'Password saat ini wajib diisi.',

            'current_password.current_password' =>
                'Password saat ini yang Anda masukkan salah.',

            'password.required' =>
                'Password baru wajib diisi.',

            'password.min' =>
                'Password baru minimal 8 karakter.',

            'password.confirmed' =>
                'Konfirmasi password baru tidak cocok.',

        ]);


        /*
        |--------------------------------------------------------------------------
        | Hapus permintaan lama milik user ini
        |--------------------------------------------------------------------------
        |
        | Supaya hanya ada satu permintaan ganti password
        | yang aktif untuk user tersebut.
        |
        */

        PasswordChangeRequest::where(
            'user_id',
            $user->id
        )->delete();


        /*
        |--------------------------------------------------------------------------
        | Buat token verifikasi
        |--------------------------------------------------------------------------
        |
        | Token asli dikirim melalui email.
        | Database hanya menyimpan hash token.
        |
        */

        $token = Str::random(64);

        PasswordChangeRequest::create([
            'user_id' => $user->id,

            'new_password' =>
                Hash::make($validated['password']),

            'token' =>
                hash('sha256', $token),

            'expires_at' =>
                now()->addMinutes(15),
        ]);


        /*
        |--------------------------------------------------------------------------
        | Kirim email verifikasi
        |--------------------------------------------------------------------------
        */

        Mail::to($user->email)->send(
            new PasswordChangeVerificationMail(
                $user,
                $token
            )
        );


        /*
        |--------------------------------------------------------------------------
        | Kembali ke halaman sebelumnya
        |--------------------------------------------------------------------------
        */

        return back()->with(
            'success_password',
            'Link verifikasi sudah dikirim ke ' .
            $user->email .
            '. Silakan cek email untuk menyelesaikan penggantian password.'
        );
    }


    /**
     * ================================================================
     * LANGKAH 2: VERIFIKASI GANTI PASSWORD
     * ================================================================
     *
     * Dipanggil ketika user mengklik link dari email.
     *
     * Route ini tidak menggunakan middleware auth,
     * karena link verifikasi dapat dibuka tanpa login.
     */
    public function verifyPasswordChange(string $token)
    {
        /*
        |--------------------------------------------------------------------------
        | Cari permintaan berdasarkan hash token
        |--------------------------------------------------------------------------
        */

        $changeRequest = PasswordChangeRequest::where(
            'token',
            hash('sha256', $token)
        )
        ->where(
            'expires_at',
            '>',
            now()
        )
        ->first();


        /*
        |--------------------------------------------------------------------------
        | Token tidak valid / sudah kedaluwarsa
        |--------------------------------------------------------------------------
        */

        if (!$changeRequest) {

            return redirect()
                ->route('login')
                ->withErrors([
                    'token' =>
                        'Link verifikasi tidak valid atau sudah kedaluwarsa.',
                ]);
        }


        /*
        |--------------------------------------------------------------------------
        | Ambil user
        |--------------------------------------------------------------------------
        */

        $user = $changeRequest->user;


        /*
        |--------------------------------------------------------------------------
        | Simpan password baru
        |--------------------------------------------------------------------------
        |
        | Password sudah di-hash ketika request dibuat,
        | jadi tidak perlu Hash::make() lagi di sini.
        |
        */

        $user->password = $changeRequest->new_password;
        $user->save();


        /*
        |--------------------------------------------------------------------------
        | Hapus request setelah berhasil digunakan
        |--------------------------------------------------------------------------
        */

        $changeRequest->delete();


        /*
        |--------------------------------------------------------------------------
        | Kembali ke halaman login
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('login')
            ->with(
                'status',
                'Password berhasil diperbarui. Silakan login dengan password baru Anda.'
            );
    }
}