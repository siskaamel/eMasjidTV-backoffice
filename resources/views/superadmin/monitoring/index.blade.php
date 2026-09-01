@extends('superadmin.layouts.app')

@section('title', 'Monitoring Perangkat')

@section('content')

<div class="space-y-6">

    {{-- =========================================================
         HEADER
    ========================================================== --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>

            <div class="flex items-center gap-3">

                <div class="w-10 h-10 rounded-xl
                            bg-emerald-500/10
                            border border-emerald-500/20
                            flex items-center justify-center">

                    <i class="fa-solid fa-signal text-emerald-400"></i>

                </div>

                <div>

                    <h1 class="text-2xl font-bold text-white">
                        Monitoring Perangkat
                    </h1>

                    <p class="mt-1 text-sm text-slate-500">
                        Pantau status koneksi seluruh perangkat TV masjid.
                    </p>

                </div>

            </div>

        </div>


        {{-- Refresh --}}

        <button
            onclick="window.location.reload()"
            class="inline-flex items-center justify-center gap-2
                   px-4 py-2.5
                   rounded-lg
                   bg-slate-800
                   border border-slate-700
                   text-slate-300
                   text-sm font-medium
                   hover:bg-slate-700
                   hover:text-white
                   transition">

            <i class="fa-solid fa-rotate-right"></i>

            Refresh

        </button>

    </div>


    {{-- =========================================================
         STATISTIK
    ========================================================== --}}

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">


        {{-- TOTAL --}}

        <div class="bg-slate-900
                    rounded-xl
                    border border-slate-800
                    shadow-xl
                    p-5
                    hover:border-slate-700
                    transition">

            <div class="flex items-start justify-between">

                <div>

                    <p class="text-xs font-medium text-slate-500">
                        Total Perangkat
                    </p>

                    <p class="mt-2 text-2xl font-bold text-white">
                        {{ $totalDevices }}
                    </p>

                    <p class="mt-1 text-xs text-slate-600">
                        Perangkat terdaftar
                    </p>

                </div>


                <div class="w-10 h-10 rounded-lg
                            bg-slate-800
                            border border-slate-700
                            flex items-center justify-center">

                    <i class="fa-solid fa-tv text-slate-400"></i>

                </div>

            </div>

        </div>


        {{-- ONLINE --}}

        <div class="bg-slate-900
                    rounded-xl
                    border border-slate-800
                    shadow-xl
                    p-5
                    hover:border-emerald-800/60
                    transition">

            <div class="flex items-start justify-between">

                <div>

                    <p class="text-xs font-medium text-slate-500">
                        Online
                    </p>

                    <p class="mt-2 text-2xl font-bold text-emerald-400">
                        {{ $onlineDevices }}
                    </p>

                    <p class="mt-1 text-xs text-slate-600">
                        Sedang terhubung
                    </p>

                </div>


                <div class="w-10 h-10 rounded-lg
                            bg-emerald-500/10
                            border border-emerald-500/20
                            flex items-center justify-center">

                    <span class="relative flex h-3 w-3">

                        <span class="animate-ping
                                     absolute inline-flex
                                     h-full w-full
                                     rounded-full
                                     bg-emerald-400
                                     opacity-50">
                        </span>

                        <span class="relative inline-flex
                                     rounded-full
                                     h-3 w-3
                                     bg-emerald-500">
                        </span>

                    </span>

                </div>

            </div>

        </div>


        {{-- OFFLINE --}}

        <div class="bg-slate-900
                    rounded-xl
                    border border-slate-800
                    shadow-xl
                    p-5
                    hover:border-red-900/60
                    transition">

            <div class="flex items-start justify-between">

                <div>

                    <p class="text-xs font-medium text-slate-500">
                        Offline
                    </p>

                    <p class="mt-2 text-2xl font-bold text-red-400">
                        {{ $offlineDevices }}
                    </p>

                    <p class="mt-1 text-xs text-slate-600">
                        Tidak terhubung
                    </p>

                </div>


                <div class="w-10 h-10 rounded-lg
                            bg-red-500/10
                            border border-red-500/20
                            flex items-center justify-center">

                    <i class="fa-solid fa-signal-slash text-red-400"></i>

                </div>

            </div>

        </div>


        {{-- NONAKTIF --}}

        <div class="bg-slate-900
                    rounded-xl
                    border border-slate-800
                    shadow-xl
                    p-5
                    hover:border-slate-700
                    transition">

            <div class="flex items-start justify-between">

                <div>

                    <p class="text-xs font-medium text-slate-500">
                        Nonaktif
                    </p>

                    <p class="mt-2 text-2xl font-bold text-slate-400">
                        {{ $inactiveDevices }}
                    </p>

                    <p class="mt-1 text-xs text-slate-600">
                        Perangkat dinonaktifkan
                    </p>

                </div>


                <div class="w-10 h-10 rounded-lg
                            bg-slate-800
                            border border-slate-700
                            flex items-center justify-center">

                    <i class="fa-solid fa-ban text-slate-500"></i>

                </div>

            </div>

        </div>

    </div>


    {{-- =========================================================
         INFO STATUS
    ========================================================== --}}

    <div class="bg-slate-900
                border border-slate-800
                rounded-xl
                px-5 py-4">

        <div class="flex items-start gap-3">

            <div class="w-8 h-8 rounded-lg
                        bg-blue-500/10
                        border border-blue-500/20
                        flex items-center justify-center
                        shrink-0">

                <i class="fa-solid fa-circle-info
                          text-blue-400 text-sm">
                </i>

            </div>

            <div>

                <p class="text-sm font-medium text-slate-300">
                    Informasi Monitoring
                </p>

                <p class="text-xs text-slate-500 mt-1">
                    Perangkat dianggap
                    <span class="text-emerald-400 font-medium">
                        Online
                    </span>
                    jika mengirim heartbeat dalam 5 menit terakhir.
                </p>

            </div>

        </div>

    </div>


    {{-- =========================================================
         TABEL PERANGKAT
    ========================================================== --}}

    <div class="bg-slate-900
                rounded-xl
                border border-slate-800
                shadow-xl
                overflow-hidden">


        {{-- HEADER TABLE --}}

        <div class="px-5 py-4
                    border-b border-slate-800
                    flex flex-col sm:flex-row
                    sm:items-center
                    sm:justify-between
                    gap-3">

            <div>

                <h2 class="text-sm font-semibold text-white">
                    Status Perangkat
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Status koneksi perangkat TV secara realtime berdasarkan heartbeat.
                </p>

            </div>


            {{-- Legend --}}

            <div class="flex items-center gap-4">

                <div class="flex items-center gap-2">

                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>

                    <span class="text-[11px] text-slate-500">
                        Online
                    </span>

                </div>


                <div class="flex items-center gap-2">

                    <span class="w-2 h-2 rounded-full bg-red-500"></span>

                    <span class="text-[11px] text-slate-500">
                        Offline
                    </span>

                </div>


                <div class="flex items-center gap-2">

                    <span class="w-2 h-2 rounded-full bg-slate-600"></span>

                    <span class="text-[11px] text-slate-500">
                        Nonaktif
                    </span>

                </div>

            </div>

        </div>


        {{-- TABLE --}}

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

                            Perangkat

                        </th>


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

                            Device Code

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
                                   text-slate-600">

                            Terakhir Terhubung

                        </th>

                    </tr>

                </thead>


                {{-- TBODY --}}

                <tbody class="divide-y divide-slate-800">


                    @forelse ($devices as $device)


                        @php

                            $isOnline =
                                $device->is_active &&
                                $device->last_seen_at &&
                                $device->last_seen_at->gte(
                                    now()->subMinutes(5)
                                );

                        @endphp


                        <tr class="hover:bg-slate-800/40
                                   transition">


                            {{-- DEVICE --}}

                            <td class="px-5 py-4">

                                <div class="flex items-center gap-3">


                                    <div class="w-10 h-10
                                                rounded-lg
                                                bg-slate-800
                                                border border-slate-700
                                                flex items-center
                                                justify-center">

                                        <i class="fa-solid fa-tv
                                                  text-slate-500">
                                        </i>

                                    </div>


                                    <div class="min-w-0">

                                        <p class="font-medium
                                                  text-slate-200
                                                  truncate">

                                            {{ $device->nama }}

                                        </p>


                                        <p class="text-[11px]
                                                  text-slate-600
                                                  mt-0.5">

                                            ID #{{ $device->id }}

                                        </p>

                                    </div>

                                </div>

                            </td>


                            {{-- MASJID --}}

                            <td class="px-5 py-4">

                                <div class="flex items-center gap-2">

                                    <div class="w-7 h-7
                                                rounded-md
                                                bg-emerald-500/10
                                                flex items-center
                                                justify-center">

                                        <i class="fa-solid fa-mosque
                                                  text-emerald-500
                                                  text-xs">
                                        </i>

                                    </div>


                                    <p class="text-slate-300">

                                        {{ $device->masjid?->nama ?? '-' }}

                                    </p>

                                </div>

                            </td>


                            {{-- DEVICE CODE --}}

                            <td class="px-5 py-4">

                                <code class="inline-flex
                                             px-2.5 py-1
                                             rounded-md
                                             bg-slate-950
                                             border border-slate-700
                                             text-[11px]
                                             text-slate-400">

                                    {{ $device->device_code }}

                                </code>

                            </td>


                            {{-- STATUS --}}

                            <td class="px-5 py-4">


                                @if (!$device->is_active)


                                    {{-- NONAKTIF --}}

                                    <span class="inline-flex
                                                 items-center
                                                 gap-2
                                                 px-2.5 py-1
                                                 rounded-full
                                                 bg-slate-800
                                                 border border-slate-700
                                                 text-xs
                                                 font-medium
                                                 text-slate-500">

                                        <span class="w-1.5 h-1.5
                                                     rounded-full
                                                     bg-slate-600">
                                        </span>

                                        Nonaktif

                                    </span>


                                @elseif ($isOnline)


                                    {{-- ONLINE --}}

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


                                        <span class="relative flex
                                                     w-2 h-2">

                                            <span class="absolute
                                                         inline-flex
                                                         w-full h-full
                                                         rounded-full
                                                         bg-emerald-400
                                                         opacity-60
                                                         animate-ping">
                                            </span>

                                            <span class="relative
                                                         inline-flex
                                                         w-2 h-2
                                                         rounded-full
                                                         bg-emerald-500">
                                            </span>

                                        </span>


                                        Online

                                    </span>


                                @else


                                    {{-- OFFLINE --}}

                                    <span class="inline-flex
                                                 items-center
                                                 gap-2
                                                 px-2.5 py-1
                                                 rounded-full
                                                 bg-red-500/10
                                                 border
                                                 border-red-500/20
                                                 text-xs
                                                 font-medium
                                                 text-red-400">

                                        <span class="w-1.5 h-1.5
                                                     rounded-full
                                                     bg-red-500">
                                        </span>

                                        Offline

                                    </span>


                                @endif

                            </td>


                            {{-- LAST SEEN --}}

                            <td class="px-5 py-4">

                                @if ($device->last_seen_at)


                                    <div>

                                        <p class="text-sm
                                                  text-slate-300">

                                            {{ $device->last_seen_at->diffForHumans() }}

                                        </p>


                                        <p class="text-[11px]
                                                  text-slate-600
                                                  mt-0.5">

                                            {{ $device->last_seen_at->format('d M Y, H:i:s') }}

                                        </p>

                                    </div>


                                @else


                                    <div class="flex items-center gap-2">

                                        <span class="w-1.5 h-1.5
                                                     rounded-full
                                                     bg-slate-700">
                                        </span>

                                        <span class="text-xs
                                                     text-slate-600">

                                            Belum pernah terhubung

                                        </span>

                                    </div>


                                @endif

                            </td>


                        </tr>


                    @empty


                        {{-- EMPTY STATE --}}

                        <tr>

                            <td colspan="5"
                                class="px-5 py-16 text-center">


                                <div class="flex flex-col
                                            items-center">


                                    <div class="w-14 h-14
                                                rounded-xl
                                                bg-slate-800
                                                border border-slate-700
                                                flex items-center
                                                justify-center">

                                        <i class="fa-solid fa-tv
                                                  text-slate-600
                                                  text-xl">
                                        </i>

                                    </div>


                                    <p class="mt-4
                                              text-sm
                                              font-medium
                                              text-slate-400">

                                        Belum ada perangkat

                                    </p>


                                    <p class="mt-1
                                              text-xs
                                              text-slate-600">

                                        Perangkat yang terdaftar
                                        akan muncul di sini.

                                    </p>


                                    <a href="{{ route('superadmin.devices.create') }}"
                                       class="mt-4
                                              inline-flex
                                              items-center
                                              gap-2
                                              px-3.5 py-2
                                              rounded-lg
                                              bg-emerald-600
                                              hover:bg-emerald-500
                                              text-white
                                              text-xs
                                              font-medium
                                              transition">

                                        <i class="fa-solid fa-plus"></i>

                                        Tambah Perangkat

                                    </a>


                                </div>

                            </td>

                        </tr>


                    @endforelse


                </tbody>

            </table>

        </div>


        {{-- =====================================================
             PAGINATION
        ====================================================== --}}

        @if ($devices->hasPages())

            <div class="px-5 py-4
                        border-t border-slate-800">

                {{ $devices->links() }}

            </div>

        @endif


    </div>


    {{-- =========================================================
         FOOTER INFO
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
            Monitoring perangkat TV masjid
        </p>

    </div>

</div>

@endsection