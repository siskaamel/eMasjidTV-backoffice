@extends('superadmin.layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')

<div class="max-w-3xl mx-auto space-y-6">

    {{-- Header --}}
    <div>
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">

            <a href="{{ route('superadmin.users.index') }}"
               class="hover:text-emerald-600">
                Pengguna
            </a>

            <i class="fa-solid fa-chevron-right text-xs"></i>

            <span>Tambah Pengguna</span>

        </div>

        <h1 class="text-2xl font-bold text-gray-800">
            Tambah Pengguna
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Tambahkan akun baru untuk mengakses sistem eMasjid TV.
        </p>
    </div>


    {{-- Validation Error --}}
    @if ($errors->any())

        <div class="p-4 rounded-lg
                    bg-red-50 border border-red-200
                    text-red-700">

            <div class="flex items-start gap-3">

                <i class="fa-solid fa-circle-exclamation mt-0.5"></i>

                <div>

                    <p class="text-sm font-semibold">
                        Terdapat kesalahan:
                    </p>

                    <ul class="mt-1 text-sm list-disc list-inside">

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            </div>

        </div>

    @endif


    {{-- Form --}}
    <form method="POST"
          action="{{ route('superadmin.users.store') }}"
          class="bg-white rounded-xl border border-gray-200
                 shadow-sm overflow-hidden">

        @csrf


        {{-- Informasi Pengguna --}}
        <div class="px-6 py-5 border-b border-gray-100">

            <h2 class="text-base font-semibold text-gray-800">
                Informasi Pengguna
            </h2>

            <p class="mt-1 text-xs text-gray-400">
                Masukkan informasi dasar akun pengguna.
            </p>

        </div>


        <div class="px-6 py-6 space-y-5">

            {{-- Nama --}}
            <div>

                <label for="name"
                       class="block text-sm font-medium
                              text-gray-700 mb-1.5">

                    Nama Lengkap

                    <span class="text-red-500">*</span>

                </label>

                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       required
                       placeholder="Contoh: Ahmad Fauzan"
                       class="w-full px-3.5 py-2.5 rounded-lg
                              border border-gray-300
                              text-sm text-gray-800
                              placeholder-gray-400
                              focus:outline-none
                              focus:ring-2
                              focus:ring-emerald-500
                              focus:border-emerald-500">

                @error('name')

                    <p class="mt-1.5 text-xs text-red-600">
                        {{ $message }}
                    </p>

                @enderror

            </div>


            {{-- Email --}}
            <div>

                <label for="email"
                       class="block text-sm font-medium
                              text-gray-700 mb-1.5">

                    Email

                    <span class="text-red-500">*</span>

                </label>

                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       placeholder="contoh@email.com"
                       class="w-full px-3.5 py-2.5 rounded-lg
                              border border-gray-300
                              text-sm text-gray-800
                              placeholder-gray-400
                              focus:outline-none
                              focus:ring-2
                              focus:ring-emerald-500
                              focus:border-emerald-500">

                @error('email')

                    <p class="mt-1.5 text-xs text-red-600">
                        {{ $message }}
                    </p>

                @enderror

            </div>


            {{-- Role --}}
            <div>

                <label for="role"
                       class="block text-sm font-medium
                              text-gray-700 mb-1.5">

                    Role

                    <span class="text-red-500">*</span>

                </label>

                <select id="role"
                        name="role"
                        required
                        class="w-full px-3.5 py-2.5 rounded-lg
                               border border-gray-300
                               bg-white text-sm text-gray-800
                               focus:outline-none
                               focus:ring-2
                               focus:ring-emerald-500
                               focus:border-emerald-500">

                    <option value="">
                        Pilih Role
                    </option>

                    <option value="super_admin"
                        {{ old('role') === 'super_admin'
                            ? 'selected'
                            : '' }}>

                        Super Admin

                    </option>

                    <option value="admin_masjid"
                        {{ old('role') === 'admin_masjid'
                            ? 'selected'
                            : '' }}>

                        Admin Masjid

                    </option>

                </select>

                @error('role')

                    <p class="mt-1.5 text-xs text-red-600">
                        {{ $message }}
                    </p>

                @enderror

            </div>


            {{-- Masjid --}}
            <div id="masjid-wrapper">

                <label for="masjid_id"
                       class="block text-sm font-medium
                              text-gray-700 mb-1.5">

                    Masjid

                    <span id="masjid-required"
                          class="text-red-500">*</span>

                </label>

                <select id="masjid_id"
                        name="masjid_id"
                        class="w-full px-3.5 py-2.5 rounded-lg
                               border border-gray-300
                               bg-white text-sm text-gray-800
                               focus:outline-none
                               focus:ring-2
                               focus:ring-emerald-500
                               focus:border-emerald-500">

                    <option value="">
                        Pilih Masjid
                    </option>

                    @foreach ($masjids as $masjid)

                        <option value="{{ $masjid->id }}"
                            {{ old('masjid_id') == $masjid->id
                                ? 'selected'
                                : '' }}>

                            {{ $masjid->nama }}

                        </option>

                    @endforeach

                </select>

                <p class="mt-1.5 text-xs text-gray-400">
                    Wajib dipilih untuk pengguna dengan role
                    Admin Masjid.
                </p>

                @error('masjid_id')

                    <p class="mt-1.5 text-xs text-red-600">
                        {{ $message }}
                    </p>

                @enderror

            </div>


            {{-- Password --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- Password --}}
                <div>

                    <label for="password"
                           class="block text-sm font-medium
                                  text-gray-700 mb-1.5">

                        Password

                        <span class="text-red-500">*</span>

                    </label>

                    <input type="password"
                           id="password"
                           name="password"
                           required
                           placeholder="Minimal 8 karakter"
                           class="w-full px-3.5 py-2.5 rounded-lg
                                  border border-gray-300
                                  text-sm text-gray-800
                                  placeholder-gray-400
                                  focus:outline-none
                                  focus:ring-2
                                  focus:ring-emerald-500
                                  focus:border-emerald-500">

                    @error('password')

                        <p class="mt-1.5 text-xs text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>


                {{-- Konfirmasi Password --}}
                <div>

                    <label for="password_confirmation"
                           class="block text-sm font-medium
                                  text-gray-700 mb-1.5">

                        Konfirmasi Password

                        <span class="text-red-500">*</span>

                    </label>

                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           required
                           placeholder="Ulangi password"
                           class="w-full px-3.5 py-2.5 rounded-lg
                                  border border-gray-300
                                  text-sm text-gray-800
                                  placeholder-gray-400
                                  focus:outline-none
                                  focus:ring-2
                                  focus:ring-emerald-500
                                  focus:border-emerald-500">

                </div>

            </div>

        </div>


        {{-- Footer --}}
        <div class="px-6 py-4 bg-gray-50
                    border-t border-gray-100
                    flex items-center justify-end gap-3">

            <a href="{{ route('superadmin.users.index') }}"
               class="px-4 py-2.5 rounded-lg
                      border border-gray-300
                      bg-white text-gray-700
                      text-sm font-medium
                      hover:bg-gray-50 transition">

                Batal

            </a>

            <button type="submit"
                    class="inline-flex items-center gap-2
                           px-4 py-2.5 rounded-lg
                           bg-emerald-600 text-white
                           text-sm font-medium
                           hover:bg-emerald-700 transition">

                <i class="fa-solid fa-floppy-disk"></i>

                Simpan Pengguna

            </button>

        </div>

    </form>

</div>


{{-- Role → Masjid Logic --}}
<script>

    document.addEventListener('DOMContentLoaded', function () {

        const role = document.getElementById('role');
        const wrapper = document.getElementById('masjid-wrapper');
        const masjid = document.getElementById('masjid_id');
        const requiredLabel =
            document.getElementById('masjid-required');

        function updateMasjidField() {

            if (role.value === 'super_admin') {

                wrapper.classList.add('hidden');

                masjid.value = '';
                masjid.removeAttribute('required');

            } else {

                wrapper.classList.remove('hidden');

                if (role.value === 'admin_masjid') {

                    masjid.setAttribute('required', 'required');

                } else {

                    masjid.removeAttribute('required');

                }

            }

        }

        role.addEventListener('change', updateMasjidField);

        updateMasjidField();

    });

</script>

@endsection