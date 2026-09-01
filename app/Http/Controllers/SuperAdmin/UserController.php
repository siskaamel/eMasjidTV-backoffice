<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Masjid;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Daftar seluruh pengguna.
     */
    public function index()
    {
        $users = User::with('masjid')
            ->latest()
            ->paginate(15);

        return view(
            'superadmin.users.index',
            compact('users')
        );
    }

    /**
     * Form tambah pengguna.
     */
    public function create()
    {
        $masjids = Masjid::where('is_active', true)
            ->orderBy('nama')
            ->get();

        return view(
            'superadmin.users.create',
            compact('masjids')
        );
    }

    /**
     * Simpan pengguna baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'role' => [
                'required',
                Rule::in([
                    'super_admin',
                    'admin_masjid',
                ]),
            ],

            'masjid_id' => [
                'nullable',
                'exists:masjids,id',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Validasi hubungan role dan masjid
        |--------------------------------------------------------------------------
        */

        if (
            $validated['role'] === 'admin_masjid'
            && empty($validated['masjid_id'])
        ) {
            return back()
                ->withErrors([
                    'masjid_id' =>
                        'Admin Masjid harus memiliki masjid.',
                ])
                ->withInput();
        }

        /*
        |--------------------------------------------------------------------------
        | Super Admin tidak terikat masjid
        |--------------------------------------------------------------------------
        */

        if ($validated['role'] === 'super_admin') {
            $validated['masjid_id'] = null;
        }

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'masjid_id' => $validated['masjid_id'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('superadmin.users.index')
            ->with(
                'success',
                'Pengguna berhasil ditambahkan.'
            );
    }

    /**
     * Detail pengguna.
     */
    public function show(User $user)
    {
        $user->load('masjid');

        return view(
            'superadmin.users.show',
            compact('user')
        );
    }

    /**
     * Form edit pengguna.
     */
    public function edit(User $user)
    {
        $masjids = Masjid::where('is_active', true)
            ->orderBy('nama')
            ->get();

        return view(
            'superadmin.users.edit',
            compact('user', 'masjids')
        );
    }

    /**
     * Update pengguna.
     */
    public function update(
        Request $request,
        User $user
    ) {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($user->id),
            ],

            'role' => [
                'required',
                Rule::in([
                    'super_admin',
                    'admin_masjid',
                ]),
            ],

            'masjid_id' => [
                'nullable',
                'exists:masjids,id',
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Admin Masjid wajib memiliki masjid
        |--------------------------------------------------------------------------
        */

        if (
            $validated['role'] === 'admin_masjid'
            && empty($validated['masjid_id'])
        ) {
            return back()
                ->withErrors([
                    'masjid_id' =>
                        'Admin Masjid harus memiliki masjid.',
                ])
                ->withInput();
        }

        /*
        |--------------------------------------------------------------------------
        | Super Admin tidak terikat masjid
        |--------------------------------------------------------------------------
        */

        if ($validated['role'] === 'super_admin') {
            $validated['masjid_id'] = null;
        }

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'masjid_id' => $validated['masjid_id'],
        ];

        /*
        |--------------------------------------------------------------------------
        | Password hanya diubah jika diisi
        |--------------------------------------------------------------------------
        */

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make(
                $validated['password']
            );
        }

        $user->update($data);

        return redirect()
            ->route('superadmin.users.show', $user)
            ->with(
                'success',
                'Data pengguna berhasil diperbarui.'
            );
    }

    /**
     * Hapus pengguna.
     */
    public function destroy(User $user)
    {
        /*
        |--------------------------------------------------------------------------
        | Jangan izinkan Super Admin menghapus dirinya sendiri
        |--------------------------------------------------------------------------
        */

        if ($user->id === auth()->id()) {
            return redirect()
                ->route('superadmin.users.index')
                ->with(
                    'error',
                    'Anda tidak dapat menghapus akun yang sedang digunakan.'
                );
        }

        $user->delete();

        return redirect()
            ->route('superadmin.users.index')
            ->with(
                'success',
                'Pengguna berhasil dihapus.'
            );
    }
}