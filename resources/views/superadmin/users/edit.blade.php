@extends('superadmin.layouts.app')

@section('title', 'Edit Pengguna')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div>

        <a href="{{ route('superadmin.users.index') }}"
           class="inline-flex items-center gap-2 text-sm
                  text-slate-400 hover:text-emerald-400
                  transition mb-3">

            <i class="fa-solid fa-arrow-left"></i>

            Kembali

        </a>

        <h1 class="text-2xl font-bold text-white">
            Edit Pengguna
        </h1>

        <p class="text-sm text-slate-400 mt-1">
            Perbarui informasi akun {{ $user->name }}.
        </p>

    </div>


    {{-- ERROR --}}
    @if ($errors->any())

        <div class="bg-red-500/10 border border-red-500/20
                    rounded-xl p-4">

            <div class="flex items-start gap-3">

                <i class="fa-solid fa-circle-exclamation
                          text-red-400 mt-0.5"></i>

                <div>

                    <p class="text-sm font-semibold text-red-400">
                        Terdapat kesalahan
                    </p>

                    <ul class="mt-1 text-xs text-red-300
                               list-disc list-inside space-y-1">

                        @foreach ($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            </div>

        </div>

    @endif


    {{-- FORM --}}
    <form action="{{ route('superadmin.users.update', $user) }}"
          method="POST"
          class="space-y-6">

        @csrf

        @method('PUT')


        {{-- INFORMASI PENGGUNA --}}
        <div class="bg-slate-900 rounded-xl
                    border border-slate-800
                    shadow-sm overflow-hidden">

            {{-- HEADER CARD --}}
            <div class="px-5 py-4
                        border-b border-slate-800">

                <h2 class="text-sm font-semibold text-white">
                    Informasi Pengguna
                </h2>

                <p class="text-xs text-slate-500 mt-1">
                    Perbarui informasi dasar akun pengguna.
                </p>

            </div>


            {{-- FORM --}}
            <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- NAMA --}}
                <div class="md:col-span-2">

                    <label
                        for="name"
                        class="block text-xs font-medium
                               text-slate-300 mb-1.5"
                    >
                        Nama Pengguna
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        required
                        class="w-full rounded-lg
                               bg-slate-800
                               border border-slate-700
                               text-slate-100 text-sm
                               placeholder-slate-500
                               focus:border-emerald-500
                               focus:ring-emerald-500"
                        placeholder="Nama pengguna"
                    >

                </div>


                {{-- EMAIL --}}
                <div>

                    <label
                        for="email"
                        class="block text-xs font-medium
                               text-slate-300 mb-1.5"
                    >
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        required
                        class="w-full rounded-lg
                               bg-slate-800
                               border border-slate-700
                               text-slate-100 text-sm
                               placeholder-slate-500
                               focus:border-emerald-500
                               focus:ring-emerald-500"
                        placeholder="contoh@email.com"
                    >

                </div>


                {{-- ROLE --}}
                <div>

                    <label
                        for="role"
                        class="block text-xs font-medium
                               text-slate-300 mb-1.5"
                    >
                        Role
                    </label>

                    <select
                        id="role"
                        name="role"
                        required
                        class="w-full rounded-lg
                               bg-slate-800
                               border border-slate-700
                               text-slate-100 text-sm
                               focus:border-emerald-500
                               focus:ring-emerald-500"
                    >

                        <option
                            value="super_admin"
                            class="bg-slate-800 text-white"
                            @selected(
                                old('role', $user->role)
                                === 'super_admin'
                            )
                        >
                            Super Admin
                        </option>

                        <option
                            value="admin_masjid"
                            class="bg-slate-800 text-white"
                            @selected(
                                old('role', $user->role)
                                === 'admin_masjid'
                            )
                        >
                            Admin Masjid
                        </option>

                    </select>

                </div>


                {{-- MASJID --}}
                <div class="md:col-span-2">

                    <label
                        for="masjid_id"
                        class="block text-xs font-medium
                               text-slate-300 mb-1.5"
                    >
                        Masjid
                    </label>

                    <select
                        id="masjid_id"
                        name="masjid_id"
                        class="w-full rounded-lg
                               bg-slate-800
                               border border-slate-700
                               text-slate-100 text-sm
                               focus:border-emerald-500
                               focus:ring-emerald-500"
                    >

                        <option
                            value=""
                            class="bg-slate-800 text-slate-400"
                        >
                            — Tidak terkait masjid —
                        </option>

                        @foreach ($masjids as $masjid)

                            <option
                                value="{{ $masjid->id }}"
                                class="bg-slate-800 text-white"
                                @selected(
                                    old(
                                        'masjid_id',
                                        $user->masjid_id
                                    ) == $masjid->id
                                )
                            >
                                {{ $masjid->nama }}
                            </option>

                        @endforeach

                    </select>

                    <p class="text-[11px] text-slate-500 mt-1">

                        Pilih masjid jika pengguna merupakan
                        Admin Masjid.

                    </p>

                </div>

            </div>

        </div>


        {{-- PASSWORD --}}
        <div class="bg-slate-900 rounded-xl
                    border border-slate-800
                    shadow-sm overflow-hidden">

            {{-- HEADER CARD --}}
            <div class="px-5 py-4
                        border-b border-slate-800">

                <h2 class="text-sm font-semibold text-white">
                    Password
                </h2>

                <p class="text-xs text-slate-500 mt-1">
                    Kosongkan jika password tidak ingin diubah.
                </p>

            </div>


            {{-- FORM PASSWORD --}}
            <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- PASSWORD BARU --}}
                <div>

                    <label
                        for="password"
                        class="block text-xs font-medium
                               text-slate-300 mb-1.5"
                    >
                        Password Baru
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        minlength="8"
                        class="w-full rounded-lg
                               bg-slate-800
                               border border-slate-700
                               text-slate-100 text-sm
                               placeholder-slate-500
                               focus:border-emerald-500
                               focus:ring-emerald-500"
                        placeholder="Masukkan password baru"
                    >

                    <p class="text-[11px] text-slate-500 mt-1">
                        Minimal 8 karakter.
                    </p>

                </div>


                {{-- KONFIRMASI PASSWORD --}}
                <div>

                    <label
                        for="password_confirmation"
                        class="block text-xs font-medium
                               text-slate-300 mb-1.5"
                    >
                        Konfirmasi Password
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        minlength="8"
                        class="w-full rounded-lg
                               bg-slate-800
                               border border-slate-700
                               text-slate-100 text-sm
                               placeholder-slate-500
                               focus:border-emerald-500
                               focus:ring-emerald-500"
                        placeholder="Ulangi password baru"
                    >

                </div>

            </div>

        </div>


        {{-- ACTION --}}
        <div class="flex items-center justify-end gap-3">

            {{-- BATAL --}}
            <a
                href="{{ route('superadmin.users.index') }}"
                class="px-4 py-2.5 rounded-lg
                       border border-slate-700
                       bg-slate-900
                       text-sm font-medium
                       text-slate-300
                       hover:bg-slate-800
                       hover:text-white
                       transition"
            >

                Batal

            </a>


            {{-- SIMPAN --}}
            <button
                type="submit"
                class="inline-flex items-center gap-2
                       px-5 py-2.5 rounded-lg
                       bg-emerald-600
                       text-white
                       text-sm font-medium
                       hover:bg-emerald-500
                       transition"
            >

                <i class="fa-solid fa-save"></i>

                Simpan Perubahan

            </button>

        </div>

    </form>

</div>

@endsection