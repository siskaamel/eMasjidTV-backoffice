@extends('superadmin.layouts.app')

@section('title', 'Detail Perangkat')

@section('content')

<div class="max-w-5xl mx-auto space-y-6">

    {{-- HEADER --}}
    <div class="flex items-start justify-between gap-4 flex-wrap">

        <div>

            <a
                href="{{ route('superadmin.devices.index') }}"
                class="inline-flex items-center gap-2
                       text-sm text-gray-400
                       hover:text-emerald-400 mb-3 transition"
            >

                <i class="fa-solid fa-arrow-left"></i>

                Kembali ke Perangkat

            </a>

            <h1 class="text-2xl font-bold text-white">

                {{ $device->nama }}

            </h1>

            <p class="text-sm text-gray-400 mt-1">

                Detail perangkat TV eMasjid.

            </p>

        </div>


        <div class="flex items-center gap-2">

            <a
                href="{{ route('superadmin.devices.edit', $device) }}"
                class="inline-flex items-center gap-2
                       px-4 py-2.5 rounded-lg
                       bg-emerald-600 text-white
                       text-sm font-medium
                       hover:bg-emerald-500 transition"
            >

                <i class="fa-solid fa-pen"></i>

                Edit Perangkat

            </a>

        </div>

    </div>


    {{-- STATUS UTAMA --}}
    <div class="bg-gray-900 rounded-xl
                border border-gray-800
                shadow-sm">

        <div class="p-6">

            <div class="flex items-center
                        justify-between gap-5
                        flex-wrap">

                <div class="flex items-center gap-4">

                    <div class="w-14 h-14 rounded-xl
                                bg-purple-500/10
                                flex items-center
                                justify-center">

                        <i class="fa-solid fa-tv
                                  text-purple-400 text-xl">
                        </i>

                    </div>


                    <div>

                        <h2 class="text-lg font-semibold text-white">

                            {{ $device->nama }}

                        </h2>

                        <p class="text-xs text-gray-500 mt-1">

                            Device Code:

                            <code class="px-1.5 py-0.5
                                         rounded bg-gray-800
                                         text-gray-300">

                                {{ $device->device_code }}

                            </code>

                        </p>

                    </div>

                </div>


                {{-- ONLINE STATUS --}}
                <div>

                    @if($device->isOnline())

                        <span class="inline-flex items-center gap-2
                                     px-3 py-1.5 rounded-full
                                     bg-emerald-500/10
                                     text-emerald-400
                                     text-xs font-medium">

                            <span class="relative flex h-2.5 w-2.5">

                                <span
                                    class="animate-ping absolute
                                           inline-flex h-full w-full
                                           rounded-full bg-emerald-400
                                           opacity-75">
                                </span>

                                <span
                                    class="relative inline-flex
                                           rounded-full h-2.5 w-2.5
                                           bg-emerald-500">
                                </span>

                            </span>

                            Online

                        </span>

                    @else

                        <span class="inline-flex items-center gap-2
                                     px-3 py-1.5 rounded-full
                                     bg-gray-800
                                     text-gray-400
                                     text-xs font-medium">

                            <span class="w-2.5 h-2.5 rounded-full
                                         bg-gray-600">
                            </span>

                            Offline

                        </span>

                    @endif

                </div>

            </div>

        </div>

    </div>


    {{-- INFORMASI --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">


        {{-- INFORMASI PERANGKAT --}}
        <div class="bg-gray-900 rounded-xl
                    border border-gray-800
                    shadow-sm">

            <div class="px-5 py-4
                        border-b border-gray-800">

                <h2 class="text-sm font-semibold text-white">

                    Informasi Perangkat

                </h2>

            </div>


            <div class="p-5 space-y-4">


                {{-- NAMA --}}
                <div>

                    <p class="text-xs text-gray-500">
                        Nama Perangkat
                    </p>

                    <p class="text-sm font-medium text-gray-200 mt-1">

                        {{ $device->nama }}

                    </p>

                </div>


                {{-- DEVICE CODE --}}
                <div>

                    <p class="text-xs text-gray-500">
                        Device Code
                    </p>

                    <code
                        class="inline-block mt-1
                               px-2 py-1 rounded
                               bg-gray-800
                               text-xs text-gray-300"
                    >

                        {{ $device->device_code }}

                    </code>

                </div>


                {{-- STATUS SISTEM --}}
                <div>

                    <p class="text-xs text-gray-500">
                        Status Sistem
                    </p>

                    <div class="mt-1">

                        @if($device->is_active)

                            <span class="text-xs font-medium
                                         text-emerald-400">

                                Aktif

                            </span>

                        @else

                            <span class="text-xs font-medium
                                         text-gray-500">

                                Nonaktif

                            </span>

                        @endif

                    </div>

                </div>


                {{-- TERDAFTAR --}}
                <div>

                    <p class="text-xs text-gray-500">
                        Terdaftar
                    </p>

                    <p class="text-sm text-gray-300 mt-1">

                        {{ $device->created_at
                            ? $device->created_at->format('d M Y H:i')
                            : '-' }}

                    </p>

                </div>

            </div>

        </div>


        {{-- MASJID --}}
        <div class="bg-gray-900 rounded-xl
                    border border-gray-800
                    shadow-sm">

            <div class="px-5 py-4
                        border-b border-gray-800">

                <h2 class="text-sm font-semibold text-white">

                    Masjid

                </h2>

            </div>


            <div class="p-5">


                @if($device->masjid)

                    <div class="flex items-center gap-3">

                        <div class="w-11 h-11 rounded-lg
                                    bg-gray-800
                                    overflow-hidden
                                    flex items-center
                                    justify-center">

                            @if($device->masjid->logo)

                                <img
                                    src="{{ asset(
                                        'storage/' .
                                        $device->masjid->logo
                                    ) }}"
                                    alt="{{ $device->masjid->nama }}"
                                    class="w-full h-full
                                           object-cover"
                                >

                            @else

                                <i class="fa-solid fa-mosque
                                          text-gray-500">
                                </i>

                            @endif

                        </div>


                        <div>

                            <p class="text-sm font-medium text-gray-200">

                                {{ $device->masjid->nama }}

                            </p>

                            <p class="text-xs text-gray-500 mt-0.5">

                                {{ $device->masjid->alamat }}

                            </p>

                        </div>

                    </div>


                    <a
                        href="{{ route(
                            'superadmin.masjids.show',
                            $device->masjid
                        ) }}"
                        class="inline-flex items-center gap-1.5
                               mt-4 text-xs font-medium
                               text-emerald-400
                               hover:text-emerald-300
                               hover:underline"
                    >

                        Lihat Detail Masjid

                        <i class="fa-solid fa-arrow-right"></i>

                    </a>

                @else

                    <div class="py-5 text-center">

                        <i class="fa-solid fa-mosque
                                  text-gray-700 text-2xl">
                        </i>

                        <p class="text-xs text-gray-500 mt-2">

                            Perangkat belum terhubung
                            dengan masjid.

                        </p>

                    </div>

                @endif

            </div>

        </div>

    </div>


    {{-- KONEKSI --}}
    <div class="bg-gray-900 rounded-xl
                border border-gray-800
                shadow-sm">

        <div class="px-5 py-4
                    border-b border-gray-800">

            <h2 class="text-sm font-semibold text-white">

                Status Koneksi

            </h2>

            <p class="text-xs text-gray-500 mt-1">

                Informasi heartbeat perangkat.

            </p>

        </div>


        <div class="p-5 grid grid-cols-1
                    md:grid-cols-3 gap-5">


            {{-- STATUS --}}
            <div>

                <p class="text-xs text-gray-500">
                    Status
                </p>

                @if($device->isOnline())

                    <p class="text-sm font-medium
                              text-emerald-400 mt-1">

                        <span class="mr-1">●</span>

                        Online

                    </p>

                @else

                    <p class="text-sm font-medium
                              text-gray-500 mt-1">

                        <span class="mr-1">●</span>

                        Offline

                    </p>

                @endif

            </div>


            {{-- TERAKHIR TERHUBUNG --}}
            <div>

                <p class="text-xs text-gray-500">
                    Terakhir Terhubung
                </p>

                <p class="text-sm text-gray-300 mt-1">

                    {{ $device->last_seen_at
                        ? $device->last_seen_at->format('d M Y H:i:s')
                        : 'Belum pernah terhubung' }}

                </p>

            </div>


            {{-- TERAKHIR DIPERBARUI --}}
            <div>

                <p class="text-xs text-gray-500">
                    Terakhir Diperbarui
                </p>

                <p class="text-sm text-gray-300 mt-1">

                    {{ $device->updated_at
                        ? $device->updated_at->diffForHumans()
                        : '-' }}

                </p>

            </div>

        </div>

    </div>


    {{-- DANGER ZONE --}}
    <div class="bg-gray-900 rounded-xl
                border border-red-900/50
                shadow-sm">

        <div class="px-5 py-4
                    border-b border-red-900/50">

            <h2 class="text-sm font-semibold text-red-400">

                Zona Berbahaya

            </h2>

            <p class="text-xs text-gray-500 mt-1">

                Menonaktifkan perangkat akan membuatnya
                tidak aktif di sistem.

            </p>

        </div>


        <div class="p-5 flex items-center
                    justify-between gap-4 flex-wrap">

            <div>

                <p class="text-sm font-medium text-gray-300">

                    Nonaktifkan perangkat

                </p>

                <p class="text-xs text-gray-500 mt-1">

                    Gunakan hanya jika perangkat sudah tidak digunakan.

                </p>

            </div>


            @if($device->is_active)

                <form
                    action="{{ route(
                        'superadmin.devices.destroy',
                        $device
                    ) }}"
                    method="POST"
                    onsubmit="return confirm(
                        'Nonaktifkan perangkat ini?'
                    )"
                >

                    @csrf

                    @method('DELETE')

                    <button
                        type="submit"
                        class="inline-flex items-center gap-2
                               px-4 py-2.5 rounded-lg
                               border border-red-800
                               text-red-400
                               text-sm font-medium
                               hover:bg-red-500/10
                               hover:border-red-700
                               transition"
                    >

                        <i class="fa-solid fa-power-off"></i>

                        Nonaktifkan

                    </button>

                </form>

            @else

                <span class="text-xs font-medium text-gray-500">

                    Perangkat sudah nonaktif

                </span>

            @endif

        </div>

    </div>

</div>

@endsection