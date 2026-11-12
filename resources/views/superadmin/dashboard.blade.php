@extends('superadmin.layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="space-y-6">

    {{-- =========================================================
         HEADER
    ========================================================== --}}
    <div class="flex items-start justify-between gap-4 flex-wrap">

        <div>
            <h1 class="text-2xl font-bold text-white">
                Dashboard
            </h1>

            <p class="text-sm text-gray-400 mt-1">
                Pantau dan kelola seluruh layanan eMasjid TV.
            </p>
        </div>

        <div class="flex items-center gap-2">

            <a href="{{ route('superadmin.masjids.create') }}"
               class="inline-flex items-center gap-2
                      px-4 py-2.5 rounded-lg
                      bg-emerald-600 text-white
                      text-sm font-medium
                      hover:bg-emerald-500
                      transition shadow-lg shadow-emerald-900/20">

                <i class="fa-solid fa-plus"></i>

                Tambah Masjid

            </a>

        </div>

    </div>


    {{-- =========================================================
         STATISTIK
    ========================================================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

        {{-- TOTAL MASJID --}}
        <div class="bg-gray-900
                    rounded-xl
                    border border-gray-800
                    shadow-xl
                    p-5
                    hover:border-emerald-800
                    transition">

            <div class="flex items-start justify-between">

                <div>

                    <p class="text-xs font-medium text-gray-400">
                        Total Masjid
                    </p>

                    <p class="text-2xl font-bold text-white mt-2">
                        {{ $totalMasjids }}
                    </p>

                    <p class="text-xs text-gray-500 mt-1">
                        Terdaftar di eMasjid TV
                    </p>

                </div>

                <div class="w-10 h-10 rounded-lg
                            bg-emerald-900/40
                            flex items-center
                            justify-center">

                    <i class="fa-solid fa-mosque
                              text-emerald-400">
                    </i>

                </div>

            </div>

        </div>


        {{-- TOTAL ADMIN --}}
        <div class="bg-gray-900
                    rounded-xl
                    border border-gray-800
                    shadow-xl
                    p-5
                    hover:border-blue-800
                    transition">

            <div class="flex items-start justify-between">

                <div>

                    <p class="text-xs font-medium text-gray-400">
                        Admin Masjid
                    </p>

                    <p class="text-2xl font-bold text-white mt-2">
                        {{ $totalAdmins }}
                    </p>

                    <p class="text-xs text-gray-500 mt-1">
                        Pengguna pengelola masjid
                    </p>

                </div>

                <div class="w-10 h-10 rounded-lg
                            bg-blue-900/40
                            flex items-center
                            justify-center">

                    <i class="fa-solid fa-users
                              text-blue-400">
                    </i>

                </div>

            </div>

        </div>


        {{-- TOTAL DEVICE --}}
        <div class="bg-gray-900
                    rounded-xl
                    border border-gray-800
                    shadow-xl
                    p-5
                    hover:border-purple-800
                    transition">

            <div class="flex items-start justify-between">

                <div>

                    <p class="text-xs font-medium text-gray-400">
                        Perangkat TV
                    </p>

                    <p class="text-2xl font-bold text-white mt-2">
                        {{ $totalDevices }}
                    </p>

                    <p class="text-xs text-gray-500 mt-1">
                        Perangkat terdaftar
                    </p>

                </div>

                <div class="w-10 h-10 rounded-lg
                            bg-purple-900/40
                            flex items-center
                            justify-center">

                    <i class="fa-solid fa-tv
                              text-purple-400">
                    </i>

                </div>

            </div>

        </div>


        {{-- DEVICE ONLINE --}}
        <div class="bg-gray-900
                    rounded-xl
                    border border-gray-800
                    shadow-xl
                    p-5
                    hover:border-green-800
                    transition">

            <div class="flex items-start justify-between">

                <div>

                    <p class="text-xs font-medium text-gray-400">
                        Perangkat Online
                    </p>

                    <p class="text-2xl font-bold text-white mt-2">
                        {{ $onlineDevices }}
                    </p>

                    <p class="text-xs text-gray-500 mt-1">
                        Sedang terhubung
                    </p>

                </div>

                <div class="w-10 h-10 rounded-lg
                            bg-green-900/40
                            flex items-center
                            justify-center">

                    <span class="relative flex h-3 w-3">

                        <span class="animate-ping
                                     absolute inline-flex
                                     h-full w-full
                                     rounded-full
                                     bg-emerald-400
                                     opacity-50">
                        </span>

                        <span class="relative
                                     inline-flex
                                     rounded-full
                                     h-3 w-3
                                     bg-emerald-500">
                        </span>

                    </span>

                </div>

            </div>

        </div>

    </div>


    {{-- =========================================================
         GRID UTAMA
    ========================================================== --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">


        {{-- =====================================================
             STATUS PERANGKAT
        ====================================================== --}}
        <div class="xl:col-span-2
                    bg-gray-900
                    rounded-xl
                    border border-gray-800
                    shadow-xl
                    overflow-hidden">

            {{-- HEADER --}}
            <div class="px-5 py-4
                        border-b border-gray-800
                        flex items-center
                        justify-between">

                <div>

                    <h2 class="text-sm font-semibold text-white">
                        Status Perangkat
                    </h2>

                    <p class="text-xs text-gray-500 mt-1">
                        Kondisi perangkat TV terbaru
                    </p>

                </div>

                <a href="{{ route('superadmin.devices.index') }}"
                   class="text-xs font-medium
                          text-emerald-400
                          hover:text-emerald-300
                          transition">

                    Lihat Semua
                    <i class="fa-solid fa-arrow-right ml-1"></i>

                </a>

            </div>


            {{-- TABLE --}}
            <div class="overflow-x-auto">

                <table class="w-full text-sm">

                    <thead>

                        <tr class="text-left
                                   text-xs text-gray-500
                                   border-b border-gray-800">

                            <th class="px-5 py-3 font-medium">
                                Masjid
                            </th>

                            <th class="px-5 py-3 font-medium">
                                Perangkat
                            </th>

                            <th class="px-5 py-3 font-medium">
                                Device Code
                            </th>

                            <th class="px-5 py-3 font-medium">
                                Status
                            </th>

                            <th class="px-5 py-3 font-medium">
                                Terakhir Terhubung
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-gray-800">

                        @forelse ($recentDevices as $device)

                            <tr class="hover:bg-gray-800/50
                                       transition">

                                {{-- MASJID --}}
                                <td class="px-5 py-4">

                                    <p class="font-medium text-gray-200">

                                        {{ $device->masjid->nama ?? '-' }}

                                    </p>

                                    <p class="text-xs text-gray-500 mt-0.5">

                                        {{ $device->masjid->alamat ?? '-' }}

                                    </p>

                                </td>


                                {{-- DEVICE --}}
                                <td class="px-5 py-4 text-gray-400">

                                    <div class="flex items-center gap-2">

                                        <div class="w-7 h-7 rounded-md
                                                    bg-gray-800
                                                    flex items-center
                                                    justify-center">

                                            <i class="fa-solid fa-tv
                                                      text-gray-500
                                                      text-xs">
                                            </i>

                                        </div>

                                        {{ $device->nama }}

                                    </div>

                                </td>


                                {{-- CODE --}}
                                <td class="px-5 py-4">

                                    <code class="text-xs px-2 py-1
                                                 rounded-md
                                                 bg-gray-800
                                                 border border-gray-700
                                                 text-gray-400">

                                        {{ $device->device_code }}

                                    </code>

                                </td>


                                {{-- STATUS --}}
                                <td class="px-5 py-4">

                                    @if ($device->isOnline())

                                        <span class="inline-flex
                                                     items-center
                                                     gap-2
                                                     px-2.5 py-1
                                                     rounded-full
                                                     bg-emerald-900/30
                                                     border
                                                     border-emerald-800
                                                     text-xs
                                                     font-medium
                                                     text-emerald-400">

                                            <span class="w-1.5 h-1.5
                                                         rounded-full
                                                         bg-emerald-400">
                                            </span>

                                            Online

                                        </span>

                                    @else

                                        <span class="inline-flex
                                                     items-center
                                                     gap-2
                                                     px-2.5 py-1
                                                     rounded-full
                                                     bg-gray-800
                                                     border
                                                     border-gray-700
                                                     text-xs
                                                     font-medium
                                                     text-gray-500">

                                            <span class="w-1.5 h-1.5
                                                         rounded-full
                                                         bg-gray-600">
                                            </span>

                                            Offline

                                        </span>

                                    @endif

                                </td>


                                {{-- LAST SEEN --}}
                                <td class="px-5 py-4
                                           text-xs
                                           text-gray-500">

                                    {{ $device->last_seen_at
                                        ? $device->last_seen_at->diffForHumans()
                                        : 'Belum terhubung' }}

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5"
                                    class="px-5 py-12
                                           text-center">

                                    <div class="flex flex-col
                                                items-center">

                                        <div class="w-14 h-14
                                                    rounded-xl
                                                    bg-gray-800
                                                    border
                                                    border-gray-700
                                                    flex items-center
                                                    justify-center">

                                            <i class="fa-solid fa-tv
                                                      text-gray-600
                                                      text-xl">
                                            </i>

                                        </div>

                                        <p class="text-sm
                                                  font-medium
                                                  text-gray-400
                                                  mt-4">

                                            Belum ada perangkat

                                        </p>

                                        <p class="text-xs
                                                  text-gray-600
                                                  mt-1">

                                            Perangkat TV akan muncul
                                            setelah didaftarkan.

                                        </p>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- =====================================================
             AKTIVITAS
        ====================================================== --}}
        <div class="bg-gray-900
                    rounded-xl
                    border border-gray-800
                    shadow-xl
                    overflow-hidden">

            {{-- HEADER --}}
            <div class="px-5 py-4
                        border-b border-gray-800">

                <h2 class="text-sm font-semibold text-white">
                    Aktivitas Terbaru
                </h2>

                <p class="text-xs text-gray-500 mt-1">
                    Aktivitas sistem terbaru
                </p>

            </div>


            {{-- CONTENT --}}
            <div class="p-5">

                @forelse ($activities as $activity)

                    <div class="flex gap-3 pb-5
                                last:pb-0">

                        <div class="w-9 h-9
                                    rounded-lg
                                    bg-emerald-900/30
                                    border border-emerald-900
                                    flex items-center
                                    justify-center
                                    shrink-0">

                            <i class="fa-solid
                                      {{ $activity['icon'] }}
                                      text-xs
                                      text-emerald-400">
                            </i>

                        </div>


                        <div class="min-w-0">

                            <p class="text-xs
                                      text-gray-300">

                                {{ $activity['message'] }}

                            </p>

                            <p class="text-[11px]
                                      text-gray-600
                                      mt-1">

                                <i class="fa-regular fa-clock mr-1"></i>

                                {{ $activity['created_at'] }}

                            </p>

                        </div>

                    </div>

                @empty

                    <div class="py-10 text-center">

                        <div class="w-12 h-12
                                    rounded-full
                                    bg-gray-800
                                    mx-auto
                                    flex items-center
                                    justify-center">

                            <i class="fa-solid fa-clock-rotate-left
                                      text-gray-600">
                            </i>

                        </div>

                        <p class="text-xs
                                  text-gray-500
                                  mt-3">

                            Belum ada aktivitas.

                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </div>


    {{-- =========================================================
         MASJID TERBARU
    ========================================================== --}}
    <div class="bg-gray-900
                rounded-xl
                border border-gray-800
                shadow-xl
                overflow-hidden">

        {{-- HEADER --}}
        <div class="px-5 py-4
                    border-b border-gray-800
                    flex items-center
                    justify-between">

            <div>

                <h2 class="text-sm font-semibold text-white">
                    Masjid Terbaru
                </h2>

                <p class="text-xs text-gray-500 mt-1">
                    Masjid yang baru terdaftar
                </p>

            </div>

            <a href="{{ route('superadmin.masjids.index') }}"
               class="text-xs font-medium
                      text-emerald-400
                      hover:text-emerald-300
                      transition">

                Kelola Masjid

                <i class="fa-solid fa-arrow-right ml-1"></i>

            </a>

        </div>


        {{-- TABLE --}}
        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead>

                    <tr class="text-left
                               text-xs text-gray-500
                               border-b border-gray-800">

                        <th class="px-5 py-3 font-medium">
                            Masjid
                        </th>

                        <th class="px-5 py-3 font-medium">
                            Admin
                        </th>

                        <th class="px-5 py-3 font-medium">
                            Device
                        </th>

                        <th class="px-5 py-3 font-medium">
                            Status
                        </th>

                        <th class="px-5 py-3 font-medium">
                            Terdaftar
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-800">

                    @forelse ($recentMasjids as $masjid)

                        <tr class="hover:bg-gray-800/50
                                   transition">

                            {{-- MASJID --}}
                            <td class="px-5 py-4">

                                <div class="flex items-center gap-3">

                                    <div class="w-10 h-10
                                                rounded-lg
                                                bg-gray-800
                                                border border-gray-700
                                                overflow-hidden
                                                flex items-center
                                                justify-center">

                                        @if ($masjid->logo)

                                            <img
                                                src="{{ asset('storage/' . $masjid->logo) }}"
                                                class="w-full h-full
                                                       object-cover"
                                                alt="Logo">

                                        @else

                                            <i class="fa-solid fa-mosque
                                                      text-gray-600">
                                            </i>

                                        @endif

                                    </div>


                                    <div>

                                        <p class="font-medium
                                                  text-gray-200">

                                            {{ $masjid->nama }}

                                        </p>

                                        <p class="text-xs
                                                  text-gray-600">

                                            {{ $masjid->alamat }}

                                        </p>

                                    </div>

                                </div>

                            </td>


                            {{-- ADMIN --}}
                            <td class="px-5 py-4
                                       text-gray-400">

                                {{ $masjid->users
                                    ->where('role', 'admin_masjid')
                                    ->first()
                                    ?->name ?? '-' }}

                            </td>


                            {{-- DEVICE --}}
                            <td class="px-5 py-4
                                       text-gray-400">

                                <span class="inline-flex
                                             items-center
                                             gap-2">

                                    <i class="fa-solid fa-tv
                                              text-gray-600">
                                    </i>

                                    {{ $masjid->devices->count() }}

                                </span>

                            </td>


                            {{-- STATUS --}}
                            <td class="px-5 py-4">

                                @if ($masjid->is_active)

                                    <span class="inline-flex
                                                 items-center
                                                 gap-2
                                                 px-2.5 py-1
                                                 rounded-full
                                                 bg-emerald-900/30
                                                 border
                                                 border-emerald-800
                                                 text-xs
                                                 font-medium
                                                 text-emerald-400">

                                        <span class="w-1.5 h-1.5
                                                     rounded-full
                                                     bg-emerald-400">
                                        </span>

                                        Aktif

                                    </span>

                                @else

                                    <span class="inline-flex
                                                 items-center
                                                 gap-2
                                                 px-2.5 py-1
                                                 rounded-full
                                                 bg-gray-800
                                                 border
                                                 border-gray-700
                                                 text-xs
                                                 font-medium
                                                 text-gray-500">

                                        <span class="w-1.5 h-1.5
                                                     rounded-full
                                                     bg-gray-600">
                                        </span>

                                        Tidak Aktif

                                    </span>

                                @endif

                            </td>


                            {{-- CREATED --}}
                            <td class="px-5 py-4
                                       text-xs
                                       text-gray-500">

                                {{ $masjid->created_at->format('d M Y') }}

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5"
                                class="px-5 py-10
                                       text-center">

                                <div class="flex flex-col
                                            items-center">

                                    <i class="fa-solid fa-mosque
                                              text-gray-700
                                              text-2xl">
                                    </i>

                                    <p class="text-xs
                                              text-gray-600
                                              mt-3">

                                        Belum ada masjid terdaftar.

                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- =========================================================
         FOOTER INFO
    ========================================================== --}}
    <div class="flex items-center
                justify-between
                text-[11px]
                text-gray-600
                px-1">

        <p>
            eMasjid TV Super Admin
        </p>

        <p>
            Sistem Manajemen Masjid Digital
        </p>

    </div>

</div>

@endsection