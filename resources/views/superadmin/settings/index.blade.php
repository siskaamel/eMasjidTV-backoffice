@extends('superadmin.layouts.app')

@section('title', 'Pengaturan')

@section('content')

<div class="space-y-6">

    {{-- =========================================================
         HEADER
    ========================================================== --}}
    <div>

        <h1 class="text-2xl font-bold text-white">
            Pengaturan
        </h1>

        <p class="mt-1 text-sm text-gray-400">
            Kelola pengaturan sistem eMasjid TV.
        </p>

    </div>


    {{-- =========================================================
         GRID PENGATURAN
    ========================================================== --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">


        {{-- =====================================================
             PENGATURAN SISTEM
        ====================================================== --}}
        <div class="bg-gray-900
                    rounded-xl
                    border border-gray-800
                    shadow-xl
                    overflow-hidden">

            {{-- HEADER CARD --}}
            <div class="px-6 py-5
                        border-b border-gray-800">

                <div class="flex items-center gap-3">

                    <div class="w-10 h-10
                                rounded-lg
                                bg-emerald-900/30
                                border border-emerald-800/50
                                flex items-center
                                justify-center">

                        <i class="fa-solid fa-sliders
                                  text-emerald-400">
                        </i>

                    </div>

                    <div>

                        <h2 class="font-semibold text-white">
                            Pengaturan Sistem
                        </h2>

                        <p class="text-xs text-gray-500 mt-0.5">
                            Pengaturan umum aplikasi
                        </p>

                    </div>

                </div>

            </div>


            {{-- FORM --}}
            <div class="p-6">

                <div class="space-y-5">


                    {{-- NAMA APLIKASI --}}
                    <div>

                        <label class="block
                                      text-sm
                                      font-medium
                                      text-gray-300
                                      mb-2">

                            Nama Aplikasi

                        </label>


                        <div class="relative">

                            <div class="absolute
                                        inset-y-0
                                        left-0
                                        flex items-center
                                        pl-3
                                        pointer-events-none">

                                <i class="fa-solid fa-mobile-screen-button
                                          text-gray-600
                                          text-sm">
                                </i>

                            </div>


                            <input
                                type="text"
                                value="eMasjid TV"
                                class="w-full
                                       rounded-lg
                                       border border-gray-700
                                       bg-gray-950
                                       text-white
                                       placeholder-gray-600
                                       pl-10 pr-3 py-2.5
                                       text-sm
                                       outline-none
                                       transition
                                       focus:border-emerald-500
                                       focus:ring-2
                                       focus:ring-emerald-500/20"
                            >

                        </div>

                    </div>


                    {{-- ZONA WAKTU --}}
                    <div>

                        <label class="block
                                      text-sm
                                      font-medium
                                      text-gray-300
                                      mb-2">

                            Zona Waktu

                        </label>


                        <div class="relative">

                            <div class="absolute
                                        inset-y-0
                                        left-0
                                        flex items-center
                                        pl-3
                                        pointer-events-none">

                                <i class="fa-solid fa-clock
                                          text-gray-600
                                          text-sm">
                                </i>

                            </div>


                            <select
                                class="w-full
                                       rounded-lg
                                       border border-gray-700
                                       bg-gray-950
                                       text-white
                                       pl-10 pr-10 py-2.5
                                       text-sm
                                       outline-none
                                       appearance-none
                                       transition
                                       focus:border-emerald-500
                                       focus:ring-2
                                       focus:ring-emerald-500/20">

                                <option class="bg-gray-950 text-white">
                                    Asia/Jakarta (WIB)
                                </option>

                                <option class="bg-gray-950 text-white">
                                    Asia/Makassar (WITA)
                                </option>

                                <option class="bg-gray-950 text-white">
                                    Asia/Jayapura (WIT)
                                </option>

                            </select>


                            <div class="absolute
                                        inset-y-0
                                        right-0
                                        flex items-center
                                        pr-3
                                        pointer-events-none">

                                <i class="fa-solid fa-chevron-down
                                          text-gray-600
                                          text-xs">
                                </i>

                            </div>

                        </div>

                    </div>


                    {{-- TOMBOL SIMPAN --}}
                    <div class="pt-2">

                        <button
                            type="button"
                            class="inline-flex
                                   items-center
                                   gap-2
                                   px-4 py-2.5
                                   rounded-lg
                                   bg-emerald-600
                                   hover:bg-emerald-500
                                   text-white
                                   text-sm
                                   font-medium
                                   transition
                                   shadow-lg
                                   shadow-emerald-900/20">

                            <i class="fa-solid fa-floppy-disk"></i>

                            Simpan Pengaturan

                        </button>

                    </div>

                </div>

            </div>

        </div>


        {{-- =====================================================
             AKUN SAYA
        ====================================================== --}}
        <div class="bg-gray-900
                    rounded-xl
                    border border-gray-800
                    shadow-xl
                    overflow-hidden">

            {{-- HEADER CARD --}}
            <div class="px-6 py-5
                        border-b border-gray-800">

                <div class="flex items-center gap-3">

                    <div class="w-10 h-10
                                rounded-lg
                                bg-blue-900/30
                                border border-blue-800/50
                                flex items-center
                                justify-center">

                        <i class="fa-solid fa-user-gear
                                  text-blue-400">
                        </i>

                    </div>

                    <div>

                        <h2 class="font-semibold text-white">
                            Akun Saya
                        </h2>

                        <p class="text-xs text-gray-500 mt-0.5">
                            Informasi akun Super Admin
                        </p>

                    </div>

                </div>

            </div>


            {{-- ACCOUNT CONTENT --}}
            <div class="p-6">

                <div class="space-y-5">


                    {{-- PROFILE HEADER --}}
                    <div class="flex items-center
                                gap-4
                                pb-5
                                border-b border-gray-800">

                        <div class="w-12 h-12
                                    rounded-full
                                    bg-emerald-900/40
                                    border border-emerald-800
                                    flex items-center
                                    justify-center">

                            <i class="fa-solid fa-user-shield
                                      text-emerald-400
                                      text-lg">
                            </i>

                        </div>


                        <div>

                            <p class="text-sm
                                      font-semibold
                                      text-white">

                                {{ auth()->user()->name }}

                            </p>

                            <p class="text-xs
                                      text-gray-500
                                      mt-0.5">

                                Super Admin

                            </p>

                        </div>

                    </div>


                    {{-- NAMA --}}
                    <div>

                        <label class="block
                                      text-sm
                                      font-medium
                                      text-gray-300
                                      mb-2">

                            Nama

                        </label>


                        <div class="relative">

                            <div class="absolute
                                        inset-y-0
                                        left-0
                                        flex items-center
                                        pl-3
                                        pointer-events-none">

                                <i class="fa-solid fa-user
                                          text-gray-600
                                          text-sm">
                                </i>

                            </div>


                            <input
                                type="text"
                                value="{{ auth()->user()->name }}"
                                readonly
                                class="w-full
                                       rounded-lg
                                       border border-gray-800
                                       bg-gray-950
                                       text-gray-300
                                       pl-10 pr-3 py-2.5
                                       text-sm
                                       cursor-not-allowed"
                            >

                        </div>

                    </div>


                    {{-- EMAIL --}}
                    <div>

                        <label class="block
                                      text-sm
                                      font-medium
                                      text-gray-300
                                      mb-2">

                            Email

                        </label>


                        <div class="relative">

                            <div class="absolute
                                        inset-y-0
                                        left-0
                                        flex items-center
                                        pl-3
                                        pointer-events-none">

                                <i class="fa-solid fa-envelope
                                          text-gray-600
                                          text-sm">
                                </i>

                            </div>


                            <input
                                type="email"
                                value="{{ auth()->user()->email }}"
                                readonly
                                class="w-full
                                       rounded-lg
                                       border border-gray-800
                                       bg-gray-950
                                       text-gray-300
                                       pl-10 pr-3 py-2.5
                                       text-sm
                                       cursor-not-allowed"
                            >

                        </div>

                    </div>


                    {{-- STATUS AKUN --}}
                    <div class="pt-2">

                        <div class="flex items-center
                                    justify-between
                                    px-4 py-3
                                    rounded-lg
                                    bg-emerald-900/20
                                    border border-emerald-900/50">

                            <div class="flex items-center gap-3">

                                <div class="w-8 h-8
                                            rounded-full
                                            bg-emerald-900/40
                                            flex items-center
                                            justify-center">

                                    <i class="fa-solid fa-shield-halved
                                              text-emerald-400
                                              text-xs">
                                    </i>

                                </div>

                                <div>

                                    <p class="text-xs
                                              font-medium
                                              text-gray-300">

                                        Status Akun

                                    </p>

                                    <p class="text-[11px]
                                              text-gray-500
                                              mt-0.5">

                                        Akun memiliki akses Super Admin

                                    </p>

                                </div>

                            </div>


                            <span class="inline-flex
                                         items-center
                                         gap-1.5
                                         px-2.5 py-1
                                         rounded-full
                                         bg-emerald-900/40
                                         border border-emerald-800
                                         text-[11px]
                                         font-medium
                                         text-emerald-400">

                                <span class="w-1.5 h-1.5
                                             rounded-full
                                             bg-emerald-400">
                                </span>

                                Aktif

                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- =========================================================
         INFO
    ========================================================== --}}
    <div class="bg-gray-900
                rounded-xl
                border border-gray-800
                shadow-xl
                p-5">

        <div class="flex items-start gap-3">

            <div class="w-9 h-9
                        rounded-lg
                        bg-blue-900/30
                        border border-blue-800/50
                        flex items-center
                        justify-center
                        shrink-0">

                <i class="fa-solid fa-circle-info
                          text-blue-400
                          text-sm">
                </i>

            </div>


            <div>

                <p class="text-sm
                          font-medium
                          text-gray-300">

                    Informasi Pengaturan

                </p>

                <p class="text-xs
                          text-gray-500
                          mt-1
                          leading-relaxed">

                    Pengaturan sistem akan digunakan sebagai konfigurasi
                    utama untuk seluruh layanan eMasjid TV.

                </p>

            </div>

        </div>

    </div>


    {{-- =========================================================
         FOOTER
    ========================================================== --}}
    <div class="flex items-center
                justify-between
                px-1
                text-[11px]
                text-gray-600">

        <p>
            eMasjid TV Super Admin
        </p>

        <p>
            Sistem Manajemen Masjid Digital
        </p>

    </div>

</div>

@endsection