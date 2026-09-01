@extends('superadmin.layouts.app')

@section('title', 'Detail Masjid')

@section('content')

<div class="max-w-5xl mx-auto">

    {{-- Header --}}
    <div class="mb-6">

        <a href="{{ route('superadmin.masjids.index') }}"
           class="inline-flex items-center gap-2 text-sm text-gray-500
                  hover:text-emerald-600 mb-4">

            <i class="fa-solid fa-arrow-left"></i>

            Kembali ke Daftar Masjid

        </a>

        <div class="flex flex-col sm:flex-row sm:items-center
                    sm:justify-between gap-4">

            <div>

                <h1 class="text-2xl font-bold text-gray-800">
                    {{ $masjid->nama }}
                </h1>

                <p class="text-sm text-gray-500 mt-1">
                    Detail informasi masjid
                </p>

            </div>


            <div class="flex items-center gap-2">

                <a href="{{ route('superadmin.masjids.edit', $masjid) }}"
                   class="inline-flex items-center gap-2
                          px-4 py-2.5 rounded-xl
                          bg-emerald-600 text-white
                          text-sm font-semibold
                          hover:bg-emerald-700">

                    <i class="fa-solid fa-pen"></i>

                    Edit

                </a>

            </div>

        </div>

    </div>


    {{-- Success Message --}}
    @if (session('success'))

        <div class="mb-6 flex items-center gap-3
                    rounded-xl border border-emerald-200
                    bg-emerald-50 px-5 py-4">

            <i class="fa-solid fa-circle-check text-emerald-600"></i>

            <p class="text-sm text-emerald-700 font-medium">
                {{ session('success') }}
            </p>

        </div>

    @endif


    {{-- Informasi Utama --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">


        {{-- Foto --}}
        <div class="lg:col-span-1">

            <div class="bg-white rounded-2xl border border-gray-200
                        shadow-sm overflow-hidden">

                @if (!empty($masjid->foto))

                    <img
                        src="{{ asset('storage/' . $masjid->foto) }}"
                        alt="{{ $masjid->nama }}"
                        class="w-full h-64 object-cover">

                @else

                    <div class="w-full h-64 bg-gray-100
                                flex flex-col items-center
                                justify-center">

                        <i class="fa-solid fa-mosque
                                  text-5xl text-gray-300 mb-3"></i>

                        <span class="text-sm text-gray-400">
                            Belum ada foto
                        </span>

                    </div>

                @endif


                <div class="p-5">

                    <div class="flex items-center justify-between">

                        <span class="text-sm font-medium text-gray-600">
                            Status
                        </span>


                        @if ($masjid->is_active)

                            <span class="inline-flex items-center gap-1.5
                                         px-2.5 py-1 rounded-full
                                         bg-emerald-50 text-emerald-700
                                         text-xs font-semibold">

                                <span class="w-1.5 h-1.5 rounded-full
                                             bg-emerald-500"></span>

                                Aktif

                            </span>

                        @else

                            <span class="inline-flex items-center gap-1.5
                                         px-2.5 py-1 rounded-full
                                         bg-gray-100 text-gray-600
                                         text-xs font-semibold">

                                <span class="w-1.5 h-1.5 rounded-full
                                             bg-gray-400"></span>

                                Tidak Aktif

                            </span>

                        @endif

                    </div>

                </div>

            </div>

        </div>


        {{-- Informasi --}}
        <div class="lg:col-span-2">

            <div class="bg-white rounded-2xl border border-gray-200
                        shadow-sm">

                <div class="px-6 py-5 border-b border-gray-100">

                    <h2 class="text-base font-semibold text-gray-800">
                        Informasi Masjid
                    </h2>

                </div>


                <div class="p-6 space-y-5">


                    {{-- Nama --}}
                    <div>

                        <p class="text-xs text-gray-400 mb-1">
                            Nama Masjid
                        </p>

                        <p class="text-sm font-semibold text-gray-800">
                            {{ $masjid->nama }}
                        </p>

                    </div>


                    {{-- Alamat --}}
                    <div>

                        <p class="text-xs text-gray-400 mb-1">
                            Alamat
                        </p>

                        <p class="text-sm text-gray-700 leading-relaxed">
                            {{ $masjid->alamat ?: '-' }}
                        </p>

                    </div>


                    {{-- ID --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        <div>

                            <p class="text-xs text-gray-400 mb-1">
                                ID Masjid
                            </p>

                            <code class="inline-block
                                         px-2.5 py-1 rounded-lg
                                         bg-gray-100 text-gray-600
                                         text-xs">

                                #{{ $masjid->id }}

                            </code>

                        </div>


                        <div>

                            <p class="text-xs text-gray-400 mb-1">
                                Terdaftar Sejak
                            </p>

                            <p class="text-sm text-gray-700">

                                {{ $masjid->created_at
                                    ? $masjid->created_at->format('d M Y')
                                    : '-' }}

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mt-6">


        {{-- Admin --}}
        <div class="bg-white rounded-2xl border border-gray-200
                    shadow-sm p-6">

            <div class="flex items-center gap-4">

                <div class="w-11 h-11 rounded-xl
                            bg-blue-50 text-blue-600
                            flex items-center justify-center">

                    <i class="fa-solid fa-users"></i>

                </div>

                <div>

                    <p class="text-xs text-gray-400">
                        Admin Masjid
                    </p>

                    <p class="text-2xl font-bold text-gray-800">

                        {{ $masjid->users->count() }}

                    </p>

                </div>

            </div>

        </div>


        {{-- Device --}}
        <div class="bg-white rounded-2xl border border-gray-200
                    shadow-sm p-6">

            <div class="flex items-center gap-4">

                <div class="w-11 h-11 rounded-xl
                            bg-emerald-50 text-emerald-600
                            flex items-center justify-center">

                    <i class="fa-solid fa-tv"></i>

                </div>

                <div>

                    <p class="text-xs text-gray-400">
                        Perangkat TV
                    </p>

                    <p class="text-2xl font-bold text-gray-800">

                        {{ $masjid->devices->count() }}

                    </p>

                </div>

            </div>

        </div>

    </div>


    {{-- Admin Masjid --}}
    <div class="bg-white rounded-2xl border border-gray-200
                shadow-sm mt-6">

        <div class="px-6 py-5 border-b border-gray-100">

            <h2 class="text-base font-semibold text-gray-800">
                Admin Masjid
            </h2>

            <p class="text-xs text-gray-400 mt-1">
                Daftar admin yang terhubung dengan masjid ini.
            </p>

        </div>


        <div class="overflow-x-auto">

            @if ($masjid->users->count())

                <table class="w-full text-sm">

                    <thead class="bg-gray-50">

                        <tr>

                            <th class="px-6 py-3 text-left
                                       text-xs font-semibold
                                       text-gray-500">
                                Nama
                            </th>

                            <th class="px-6 py-3 text-left
                                       text-xs font-semibold
                                       text-gray-500">
                                Email
                            </th>

                            <th class="px-6 py-3 text-left
                                       text-xs font-semibold
                                       text-gray-500">
                                Status
                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @foreach ($masjid->users as $user)

                            <tr class="hover:bg-gray-50">

                                <td class="px-6 py-4 font-medium
                                           text-gray-800">

                                    {{ $user->name }}

                                </td>

                                <td class="px-6 py-4 text-gray-500">

                                    {{ $user->email }}

                                </td>

                                <td class="px-6 py-4">

                                    @if ($user->is_active ?? true)

                                        <span class="text-xs font-medium
                                                     text-emerald-700">

                                            Aktif

                                        </span>

                                    @else

                                        <span class="text-xs font-medium
                                                     text-gray-500">

                                            Tidak Aktif

                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            @else

                <div class="px-6 py-10 text-center">

                    <i class="fa-solid fa-users
                              text-3xl text-gray-300 mb-3"></i>

                    <p class="text-sm text-gray-500">
                        Belum ada admin untuk masjid ini.
                    </p>

                </div>

            @endif

        </div>

    </div>


    {{-- Device --}}
    <div class="bg-white rounded-2xl border border-gray-200
                shadow-sm mt-6">

        <div class="px-6 py-5 border-b border-gray-100">

            <h2 class="text-base font-semibold text-gray-800">
                Perangkat TV
            </h2>

            <p class="text-xs text-gray-400 mt-1">
                Perangkat yang terdaftar pada masjid ini.
            </p>

        </div>


        <div class="overflow-x-auto">

            @if ($masjid->devices->count())

                <table class="w-full text-sm">

                    <thead class="bg-gray-50">

                        <tr>

                            <th class="px-6 py-3 text-left
                                       text-xs font-semibold
                                       text-gray-500">
                                Nama Device
                            </th>

                            <th class="px-6 py-3 text-left
                                       text-xs font-semibold
                                       text-gray-500">
                                Device Code
                            </th>

                            <th class="px-6 py-3 text-left
                                       text-xs font-semibold
                                       text-gray-500">
                                Status
                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @foreach ($masjid->devices as $device)

                            <tr class="hover:bg-gray-50">

                                <td class="px-6 py-4 font-medium
                                           text-gray-800">

                                    {{ $device->nama }}

                                </td>

                                <td class="px-6 py-4">

                                    <code class="px-2 py-1 rounded-lg
                                                 bg-gray-100
                                                 text-gray-600 text-xs">

                                        {{ $device->device_code }}

                                    </code>

                                </td>

                                <td class="px-6 py-4">

                                    @if ($device->is_active)

                                        <span class="inline-flex items-center gap-1.5
                                                     text-xs font-medium
                                                     text-emerald-700">

                                            <span class="w-1.5 h-1.5
                                                         rounded-full
                                                         bg-emerald-500"></span>

                                            Aktif

                                        </span>

                                    @else

                                        <span class="inline-flex items-center gap-1.5
                                                     text-xs font-medium
                                                     text-gray-500">

                                            <span class="w-1.5 h-1.5
                                                         rounded-full
                                                         bg-gray-400"></span>

                                            Tidak Aktif

                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            @else

                <div class="px-6 py-10 text-center">

                    <i class="fa-solid fa-tv
                              text-3xl text-gray-300 mb-3"></i>

                    <p class="text-sm text-gray-500">
                        Belum ada perangkat TV.
                    </p>

                </div>

            @endif

        </div>

    </div>

</div>

@endsection