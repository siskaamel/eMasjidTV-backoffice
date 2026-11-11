@extends('superadmin.layouts.app')

@section('title', 'Kelola Masjid')

@section('content')

<div class="space-y-6">

    {{-- =========================================================
         HEADER
    ========================================================== --}}

    <div class="flex flex-col sm:flex-row
                sm:items-center
                sm:justify-between
                gap-4">

        <div>

            <div class="flex items-center gap-3">

                <div class="w-10 h-10 rounded-xl
                            bg-emerald-500/10
                            border border-emerald-500/20
                            flex items-center justify-center">

                    <i class="fa-solid fa-mosque
                              text-emerald-400">
                    </i>

                </div>

                <div>

                    <h1 class="text-2xl font-bold text-white">
                        Kelola Masjid
                    </h1>

                    <p class="text-sm text-slate-500 mt-1">
                        Kelola seluruh masjid yang menggunakan eMasjid TV.
                    </p>

                </div>

            </div>

        </div>


        {{-- TAMBAH MASJID --}}

        <a
            href="{{ route('superadmin.masjids.create') }}"
            class="inline-flex items-center
                   justify-center gap-2
                   px-4 py-2.5
                   rounded-lg
                   bg-emerald-600
                   text-white
                   text-sm font-medium
                   hover:bg-emerald-500
                   transition
                   shadow-lg
                   shadow-emerald-900/20"
        >

            <i class="fa-solid fa-plus"></i>

            Tambah Masjid

        </a>

    </div>


    {{-- =========================================================
         FLASH MESSAGE
    ========================================================== --}}

    @if(session('success'))

        <div class="flex items-start gap-3
                    px-4 py-3
                    rounded-xl
                    bg-emerald-500/10
                    border border-emerald-500/20
                    text-emerald-400
                    text-sm">

            <div class="w-7 h-7 rounded-lg
                        bg-emerald-500/10
                        flex items-center
                        justify-center
                        shrink-0">

                <i class="fa-solid fa-circle-check text-xs"></i>

            </div>

            <div class="pt-1">

                <p class="font-medium">
                    Berhasil
                </p>

                <p class="text-xs text-emerald-400/70 mt-0.5">
                    {{ session('success') }}
                </p>

            </div>

        </div>

    @endif


    {{-- =========================================================
         SUMMARY
    ========================================================== --}}

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">


        {{-- TOTAL MASJID --}}

        <div class="bg-slate-900
                    rounded-xl
                    border border-slate-800
                    shadow-xl
                    p-5">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-xs font-medium text-slate-500">
                        Total Masjid
                    </p>

                    <p class="text-2xl font-bold text-white mt-2">

                        {{ $totalMasjid }}

                    </p>

                    <p class="text-xs text-slate-600 mt-1">
                        Masjid terdaftar
                    </p>

                </div>

                <div class="w-10 h-10 rounded-lg
                            bg-emerald-500/10
                            border border-emerald-500/20
                            flex items-center
                            justify-center">

                    <i class="fa-solid fa-mosque
                              text-emerald-400">
                    </i>

                </div>

            </div>

        </div>


        {{-- AKTIF --}}

        <div class="bg-slate-900
                    rounded-xl
                    border border-slate-800
                    shadow-xl
                    p-5">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-xs font-medium text-slate-500">
                        Masjid Aktif
                    </p>

                    <p class="text-2xl font-bold text-emerald-400 mt-2">

                        {{ $totalAktif }}

                    </p>

                    <p class="text-xs text-slate-600 mt-1">
                        Status aktif
                    </p>

                </div>

                <div class="w-10 h-10 rounded-lg
                            bg-emerald-500/10
                            border border-emerald-500/20
                            flex items-center
                            justify-center">

                    <span class="relative flex h-3 w-3">

                        <span class="absolute
                                     inline-flex
                                     h-full w-full
                                     rounded-full
                                     bg-emerald-400
                                     opacity-50
                                     animate-ping">
                        </span>

                        <span class="relative
                                     inline-flex
                                     h-3 w-3
                                     rounded-full
                                     bg-emerald-500">
                        </span>

                    </span>

                </div>

            </div>

        </div>


        {{-- NONAKTIF --}}

        <div class="bg-slate-900
                    rounded-xl
                    border border-slate-800
                    shadow-xl
                    p-5">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-xs font-medium text-slate-500">
                        Masjid Nonaktif
                    </p>

                    <p class="text-2xl font-bold text-slate-400 mt-2">

                        {{ $totalNonaktif }}

                    </p>

                    <p class="text-xs text-slate-600 mt-1">
                        Status nonaktif
                    </p>

                </div>

                <div class="w-10 h-10 rounded-lg
                            bg-slate-800
                            border border-slate-700
                            flex items-center
                            justify-center">

                    <i class="fa-solid fa-ban
                              text-slate-500">
                    </i>

                </div>

            </div>

        </div>

    </div>


    {{-- =========================================================
         TABLE
    ========================================================== --}}

    <div class="bg-slate-900
                rounded-xl
                border border-slate-800
                shadow-xl
                overflow-hidden">


        {{-- TABLE HEADER --}}

        <div class="px-5 py-4
                    border-b border-slate-800
                    flex flex-col sm:flex-row
                    sm:items-center
                    sm:justify-between
                    gap-3">

            <div>

                <h2 class="text-sm font-semibold text-white">
                    Daftar Masjid
                </h2>

                <p class="text-xs text-slate-500 mt-1">
                    Seluruh masjid yang terdaftar pada sistem.
                </p>

            </div>


            <div class="flex items-center gap-2">

                <span class="w-2 h-2 rounded-full
                             bg-emerald-500">
                </span>

                <span class="text-xs text-slate-500">
                    Sistem Aktif
                </span>

            </div>

        </div>


        {{-- =====================================================
             TABLE
        ====================================================== --}}

        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                {{-- THEAD --}}

                <thead>

                    <tr class="bg-slate-950/50
                               border-b border-slate-800
                               text-left">

                        <th class="px-5 py-3
                                   text-[11px]
                                   font-semibold
                                   uppercase
                                   tracking-wider
                                   text-slate-600">

                            Masjid

                        </th>


                        <th class="px-5 py-3
                                   text-[11px]
                                   font-semibold
                                   uppercase
                                   tracking-wider
                                   text-slate-600">

                            Alamat

                        </th>


                        <th class="px-5 py-3
                                   text-[11px]
                                   font-semibold
                                   uppercase
                                   tracking-wider
                                   text-slate-600">

                            Admin

                        </th>


                        <th class="px-5 py-3
                                   text-[11px]
                                   font-semibold
                                   uppercase
                                   tracking-wider
                                   text-slate-600">

                            Device

                        </th>


                        <th class="px-5 py-3
                                   text-[11px]
                                   font-semibold
                                   uppercase
                                   tracking-wider
                                   text-slate-600">

                            Status

                        </th>


                        <th class="px-5 py-3
                                   text-[11px]
                                   font-semibold
                                   uppercase
                                   tracking-wider
                                   text-slate-600
                                   text-right">

                            Aksi

                        </th>

                    </tr>

                </thead>


                {{-- TBODY --}}

                <tbody class="divide-y divide-slate-800">


                    @forelse($masjids as $masjid)


                        {{-- ROW --}}

                        <tr class="hover:bg-slate-800/40
                                   transition">


                            {{-- =================================================
                                 MASJID
                            ================================================== --}}

                            <td class="px-5 py-4">

                                <div class="flex items-center gap-3">


                                    {{-- LOGO --}}

                                    <div class="w-10 h-10
                                                rounded-lg
                                                bg-slate-800
                                                border border-slate-700
                                                overflow-hidden
                                                flex items-center
                                                justify-center
                                                shrink-0">

                                        @if($masjid->logo)

                                            <img
                                                src="{{ asset('storage/' . $masjid->logo) }}"
                                                class="w-full h-full object-cover"
                                                alt="{{ $masjid->nama }}"
                                            >

                                        @else

                                            <i class="fa-solid fa-mosque
                                                      text-slate-600">
                                            </i>

                                        @endif

                                    </div>


                                    {{-- NAMA --}}

                                    <div class="min-w-0">

                                        <p class="font-medium
                                                  text-slate-200
                                                  truncate">

                                            {{ $masjid->nama }}

                                        </p>

                                        <p class="text-[11px]
                                                  text-slate-600
                                                  mt-0.5">

                                            ID #{{ $masjid->id }}

                                        </p>

                                    </div>

                                </div>

                            </td>


                            {{-- =================================================
                                 ALAMAT
                            ================================================== --}}

                            <td class="px-5 py-4">

                                <div class="max-w-xs">

                                    <p class="text-sm
                                              text-slate-300
                                              truncate">

                                        {{ $masjid->alamat }}

                                    </p>


                                    <div class="flex items-center
                                                gap-1.5
                                                mt-1">

                                        <i class="fa-solid fa-location-dot
                                                  text-slate-700
                                                  text-[10px]">
                                        </i>

                                        <p class="text-[11px]
                                                  text-slate-600">

                                            {{ $masjid->timezone }}

                                        </p>

                                    </div>

                                </div>

                            </td>


                            {{-- =================================================
                                 ADMIN
                            ================================================== --}}

                            <td class="px-5 py-4">

                                <div class="flex items-center gap-2">


                                    <div class="w-7 h-7
                                                rounded-md
                                                bg-blue-500/10
                                                border border-blue-500/10
                                                flex items-center
                                                justify-center">

                                        <i class="fa-solid fa-users
                                                  text-blue-400
                                                  text-[10px]">
                                        </i>

                                    </div>


                                    <span class="text-slate-300">

                                        {{ $masjid->users_count }}

                                    </span>

                                </div>

                            </td>


                            {{-- =================================================
                                 DEVICE
                            ================================================== --}}

                            <td class="px-5 py-4">

                                <div class="flex items-center gap-2">


                                    <div class="w-7 h-7
                                                rounded-md
                                                bg-purple-500/10
                                                border border-purple-500/10
                                                flex items-center
                                                justify-center">

                                        <i class="fa-solid fa-tv
                                                  text-purple-400
                                                  text-[10px]">
                                        </i>

                                    </div>


                                    <span class="text-slate-300">

                                        {{ $masjid->devices_count }}

                                    </span>

                                </div>

                            </td>


                            {{-- =================================================
                                 STATUS
                            ================================================== --}}

                            <td class="px-5 py-4">


                                @if($masjid->is_active)


                                    <span class="inline-flex
                                                 items-center
                                                 gap-2
                                                 px-2.5 py-1
                                                 rounded-full
                                                 bg-emerald-500/10
                                                 border
                                                 border-emerald-500/20
                                                 text-xs
                                                 font-medium
                                                 text-emerald-400">

                                        <span class="w-1.5 h-1.5
                                                     rounded-full
                                                     bg-emerald-500">
                                        </span>

                                        Aktif

                                    </span>


                                @else


                                    <span class="inline-flex
                                                 items-center
                                                 gap-2
                                                 px-2.5 py-1
                                                 rounded-full
                                                 bg-slate-800
                                                 border
                                                 border-slate-700
                                                 text-xs
                                                 font-medium
                                                 text-slate-500">

                                        <span class="w-1.5 h-1.5
                                                     rounded-full
                                                     bg-slate-600">
                                        </span>

                                        Nonaktif

                                    </span>


                                @endif

                            </td>


                            {{-- =================================================
                                 AKSI
                            ================================================== --}}

                            <td class="px-5 py-4">

                                <div class="flex justify-end
                                            items-center
                                            gap-2">


                                    {{-- DETAIL --}}

                                    <a
                                        href="{{ route('superadmin.masjids.show', $masjid) }}"
                                        class="inline-flex
                                               items-center
                                               gap-1.5
                                               px-3 py-1.5
                                               rounded-lg
                                               bg-slate-800
                                               border border-slate-700
                                               text-xs
                                               font-medium
                                               text-slate-400
                                               hover:bg-slate-700
                                               hover:text-white
                                               transition"
                                    >

                                        <i class="fa-solid fa-eye
                                                  text-[10px]">
                                        </i>

                                        Detail

                                    </a>


                                    {{-- EDIT --}}

                                    <a
                                        href="{{ route('superadmin.masjids.edit', $masjid) }}"
                                        class="inline-flex
                                               items-center
                                               gap-1.5
                                               px-3 py-1.5
                                               rounded-lg
                                               bg-emerald-600
                                               text-white
                                               text-xs
                                               font-medium
                                               hover:bg-emerald-500
                                               transition"
                                    >

                                        <i class="fa-solid fa-pen
                                                  text-[10px]">
                                        </i>

                                        Edit

                                    </a>


                                    {{-- NONAKTIFKAN --}}

                                    @if($masjid->is_active)

                                        <form
                                            action="{{ route('superadmin.masjids.destroy', $masjid) }}"
                                            method="POST"
                                            onsubmit="return confirm('Nonaktifkan masjid ini?')"
                                        >

                                            @csrf

                                            @method('DELETE')


                                            <button
                                                type="submit"
                                                class="inline-flex
                                                       items-center
                                                       gap-1.5
                                                       px-3 py-1.5
                                                       rounded-lg
                                                       bg-red-500/10
                                                       border
                                                       border-red-500/20
                                                       text-red-400
                                                       text-xs
                                                       font-medium
                                                       hover:bg-red-500/20
                                                       hover:border-red-500/30
                                                       transition"
                                            >

                                                <i class="fa-solid fa-ban
                                                          text-[10px]">
                                                </i>

                                                Nonaktifkan

                                            </button>

                                        </form>

                                    @endif


                                </div>

                            </td>


                        </tr>


                    @empty


                        {{-- =================================================
                             EMPTY STATE
                        ================================================== --}}

                        <tr>

                            <td
                                colspan="6"
                                class="px-5 py-16 text-center"
                            >

                                <div class="flex flex-col
                                            items-center">


                                    <div class="w-14 h-14
                                                rounded-xl
                                                bg-slate-800
                                                border border-slate-700
                                                flex items-center
                                                justify-center">

                                        <i class="fa-solid fa-mosque
                                                  text-slate-600
                                                  text-xl">
                                        </i>

                                    </div>


                                    <p class="text-sm
                                              font-medium
                                              text-slate-400
                                              mt-4">

                                        Belum ada masjid

                                    </p>


                                    <p class="text-xs
                                              text-slate-600
                                              mt-1">

                                        Tambahkan masjid pertama untuk
                                        mulai menggunakan eMasjid TV.

                                    </p>


                                    <a
                                        href="{{ route('superadmin.masjids.create') }}"
                                        class="mt-4
                                               inline-flex
                                               items-center
                                               gap-2
                                               px-3.5 py-2
                                               rounded-lg
                                               bg-emerald-600
                                               text-white
                                               text-xs
                                               font-medium
                                               hover:bg-emerald-500
                                               transition"
                                    >

                                        <i class="fa-solid fa-plus"></i>

                                        Tambah Masjid

                                    </a>


                                </div>

                            </td>

                        </tr>


                    @endforelse


                </tbody>

            </table>

        </div>


        {{-- =========================================================
             PAGINATION
        ========================================================== --}}

        @if($masjids->hasPages())

            <div class="px-5 py-4
                        border-t border-slate-800">

                {{ $masjids->links() }}

            </div>

        @endif


    </div>


    {{-- =========================================================
         FOOTER
    ========================================================== --}}

    <div class="flex flex-col sm:flex-row
                items-center
                justify-between
                gap-2
                px-1
                text-[11px]
                text-slate-600">

        <p>
            eMasjid TV Super Admin
        </p>

        <p>
            Manajemen masjid dan perangkat TV
        </p>

    </div>

</div>

@endsection