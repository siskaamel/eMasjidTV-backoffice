@extends('superadmin.layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')

<div class="max-w-3xl mx-auto space-y-6">

    {{-- =========================================================
         HEADER
    ========================================================== --}}
    <div>

        <div class="flex items-center gap-2 text-sm text-slate-500 mb-2">

            <a href="{{ route('superadmin.users.index') }}"
               class="hover:text-emerald-400 transition">

                Pengguna

            </a>

            <i class="fa-solid fa-chevron-right text-xs"></i>

            <span class="text-slate-400">
                Tambah Pengguna
            </span>

        </div>


        <h1 class="text-2xl font-bold text-white">
            Tambah Pengguna
        </h1>


        <p class="mt-1 text-sm text-slate-400">
            Tambahkan akun baru untuk mengakses sistem eMasjid TV.
        </p>

    </div>


    {{-- =========================================================
         VALIDATION ERROR
    ========================================================== --}}
    @if ($errors->any())

        <div class="p-4
                    rounded-xl
                    bg-red-950/40
                    border border-red-900/60
                    text-red-400">

            <div class="flex items-start gap-3">

                <div class="w-8 h-8
                            rounded-lg
                            bg-red-900/50
                            flex items-center
                            justify-center
                            shrink-0">

                    <i class="fa-solid fa-circle-exclamation"></i>

                </div>


                <div>

                    <p class="text-sm font-semibold text-red-300">
                        Terdapat kesalahan:
                    </p>


                    <ul class="mt-2
                               text-sm
                               text-red-400/80
                               list-disc
                               list-inside
                               space-y-1">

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


    {{-- =========================================================
         FORM
    ========================================================== --}}
    <form method="POST"
          action="{{ route('superadmin.users.store') }}"
          class="bg-slate-900
                 rounded-xl
                 border border-slate-800
                 shadow-xl
                 overflow-hidden">

        @csrf


        {{-- =====================================================
             FORM HEADER
        ====================================================== --}}
        <div class="px-6 py-5
                    border-b border-slate-800">

            <div class="flex items-center gap-3">

                <div class="w-9 h-9
                            rounded-lg
                            bg-emerald-900/30
                            border border-emerald-900/50
                            flex items-center
                            justify-center">

                    <i class="fa-solid fa-user-plus
                              text-emerald-400
                              text-sm">
                    </i>

                </div>


                <div>

                    <h2 class="text-sm
                               font-semibold
                               text-white">

                        Informasi Pengguna

                    </h2>


                    <p class="text-xs
                              text-slate-500
                              mt-0.5">

                        Masukkan informasi dasar akun pengguna.

                    </p>

                </div>

            </div>

        </div>


        {{-- =====================================================
             FORM BODY
        ====================================================== --}}
        <div class="px-6 py-6 space-y-5">


            {{-- =================================================
                 NAMA
            ================================================== --}}
            <div>

                <label for="name"
                       class="block
                              text-sm
                              font-medium
                              text-slate-300
                              mb-1.5">

                    Nama Lengkap

                    <span class="text-red-400">*</span>

                </label>


                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       required
                       placeholder="Contoh: Ahmad Fauzan"
                       class="w-full
                              px-3.5 py-2.5
                              rounded-lg
                              border border-slate-700
                              bg-slate-950/50
                              text-sm
                              text-slate-200
                              placeholder-slate-600
                              focus:outline-none
                              focus:ring-2
                              focus:ring-emerald-500/30
                              focus:border-emerald-500
                              transition">


                @error('name')

                    <p class="mt-1.5
                              text-xs
                              text-red-400">

                        {{ $message }}

                    </p>

                @enderror

            </div>


            {{-- =================================================
                 EMAIL
            ================================================== --}}
            <div>

                <label for="email"
                       class="block
                              text-sm
                              font-medium
                              text-slate-300
                              mb-1.5">

                    Email

                    <span class="text-red-400">*</span>

                </label>


                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       placeholder="contoh@email.com"
                       class="w-full
                              px-3.5 py-2.5
                              rounded-lg
                              border border-slate-700
                              bg-slate-950/50
                              text-sm
                              text-slate-200
                              placeholder-slate-600
                              focus:outline-none
                              focus:ring-2
                              focus:ring-emerald-500/30
                              focus:border-emerald-500
                              transition">


                @error('email')

                    <p class="mt-1.5
                              text-xs
                              text-red-400">

                        {{ $message }}

                    </p>

                @enderror

            </div>


            {{-- =================================================
                 ROLE
            ================================================== --}}
            <div>

                <label for="role"
                       class="block
                              text-sm
                              font-medium
                              text-slate-300
                              mb-1.5">

                    Role

                    <span class="text-red-400">*</span>

                </label>


                <select id="role"
                        name="role"
                        required
                        class="w-full
                               px-3.5 py-2.5
                               rounded-lg
                               border border-slate-700
                               bg-slate-950
                               text-sm
                               text-slate-200
                               focus:outline-none
                               focus:ring-2
                               focus:ring-emerald-500/30
                               focus:border-emerald-500
                               transition">

                    <option value=""
                            class="bg-slate-900 text-slate-500">

                        Pilih Role

                    </option>


                    <option value="super_admin"
                            class="bg-slate-900 text-slate-200"
                            {{ old('role') === 'super_admin' ? 'selected' : '' }}>

                        Super Admin

                    </option>


                    <option value="admin_masjid"
                            class="bg-slate-900 text-slate-200"
                            {{ old('role') === 'admin_masjid' ? 'selected' : '' }}>

                        Admin Masjid

                    </option>

                </select>


                @error('role')

                    <p class="mt-1.5
                              text-xs
                              text-red-400">

                        {{ $message }}

                    </p>

                @enderror

            </div>


            {{-- =================================================
                 MASJID
            ================================================== --}}
            <div id="masjid-wrapper">

                <label for="masjid_id"
                       class="block
                              text-sm
                              font-medium
                              text-slate-300
                              mb-1.5">

                    Masjid

                    <span id="masjid-required"
                          class="text-red-400">

                        *

                    </span>

                </label>


                <select id="masjid_id"
                        name="masjid_id"
                        class="w-full
                               px-3.5 py-2.5
                               rounded-lg
                               border border-slate-700
                               bg-slate-950
                               text-sm
                               text-slate-200
                               focus:outline-none
                               focus:ring-2
                               focus:ring-emerald-500/30
                               focus:border-emerald-500
                               transition">

                    <option value=""
                            class="bg-slate-900 text-slate-500">

                        Pilih Masjid

                    </option>


                    @foreach ($masjids as $masjid)

                        <option value="{{ $masjid->id }}"
                                class="bg-slate-900 text-slate-200"
                                {{ old('masjid_id') == $masjid->id ? 'selected' : '' }}>

                            {{ $masjid->nama }}

                        </option>

                    @endforeach

                </select>


                <p class="mt-1.5
                          text-xs
                          text-slate-500">

                    Wajib dipilih untuk pengguna dengan role
                    Admin Masjid.

                </p>


                @error('masjid_id')

                    <p class="mt-1.5
                              text-xs
                              text-red-400">

                        {{ $message }}

                    </p>

                @enderror

            </div>


            {{-- =================================================
                 PASSWORD
            ================================================== --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">


                {{-- PASSWORD --}}
                <div>

                    <label for="password"
                           class="block
                                  text-sm
                                  font-medium
                                  text-slate-300
                                  mb-1.5">

                        Password

                        <span class="text-red-400">*</span>

                    </label>


                    <input type="password"
                           id="password"
                           name="password"
                           required
                           placeholder="Minimal 8 karakter"
                           class="w-full
                                  px-3.5 py-2.5
                                  rounded-lg
                                  border border-slate-700
                                  bg-slate-950/50
                                  text-sm
                                  text-slate-200
                                  placeholder-slate-600
                                  focus:outline-none
                                  focus:ring-2
                                  focus:ring-emerald-500/30
                                  focus:border-emerald-500
                                  transition">


                    @error('password')

                        <p class="mt-1.5
                                  text-xs
                                  text-red-400">

                            {{ $message }}

                        </p>

                    @enderror

                </div>


                {{-- KONFIRMASI PASSWORD --}}
                <div>

                    <label for="password_confirmation"
                           class="block
                                  text-sm
                                  font-medium
                                  text-slate-300
                                  mb-1.5">

                        Konfirmasi Password

                        <span class="text-red-400">*</span>

                    </label>


                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           required
                           placeholder="Ulangi password"
                           class="w-full
                                  px-3.5 py-2.5
                                  rounded-lg
                                  border border-slate-700
                                  bg-slate-950/50
                                  text-sm
                                  text-slate-200
                                  placeholder-slate-600
                                  focus:outline-none
                                  focus:ring-2
                                  focus:ring-emerald-500/30
                                  focus:border-emerald-500
                                  transition">

                </div>

            </div>

        </div>


        {{-- =====================================================
             FOOTER
        ====================================================== --}}
        <div class="px-6 py-4
                    bg-slate-950/40
                    border-t border-slate-800
                    flex items-center
                    justify-end
                    gap-3">


            {{-- BATAL --}}
            <a href="{{ route('superadmin.users.index') }}"
               class="px-4 py-2.5
                      rounded-lg
                      border border-slate-700
                      bg-slate-900
                      text-slate-400
                      text-sm
                      font-medium
                      hover:bg-slate-800
                      hover:text-slate-200
                      transition">

                Batal

            </a>


            {{-- SIMPAN --}}
            <button type="submit"
                    class="inline-flex
                           items-center
                           gap-2
                           px-4 py-2.5
                           rounded-lg
                           bg-emerald-600
                           text-white
                           text-sm
                           font-medium
                           hover:bg-emerald-500
                           transition
                           shadow-lg
                           shadow-emerald-900/20">

                <i class="fa-solid fa-floppy-disk"></i>

                Simpan Pengguna

            </button>

        </div>

    </form>

</div>


{{-- =============================================================
     ROLE → MASJID LOGIC
================================================================ --}}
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


    role.addEventListener(
        'change',
        updateMasjidField
    );


    updateMasjidField();

});

</script>

@endsection