@extends('superadmin.layouts.app')

@section('title', 'Detail Masjid')

@section('content')

<div class="max-w-6xl mx-auto space-y-6">

    {{-- HEADER --}}
    <div class="flex items-start justify-between gap-4 flex-wrap">

        <div>

            <a
                href="{{ route('superadmin.masjids.index') }}"
                class="inline-flex items-center gap-2
                       text-sm font-medium text-gray-400
                       hover:text-emerald-400 transition mb-3"
            >
                <i class="fa-solid fa-arrow-left"></i>
                Kembali
            </a>

            <h1 class="text-2xl font-bold text-white">
                {{ $masjid->nama }}
            </h1>

            <p class="text-sm text-gray-400 mt-1">
                Detail informasi masjid dan layanan eMasjid TV.
            </p>

        </div>


        <div class="flex items-center gap-2">

            <a
                href="{{ route('superadmin.masjids.edit', $masjid) }}"
                class="inline-flex items-center gap-2
                       px-4 py-2.5 rounded-lg
                       bg-emerald-700 text-white
                       text-sm font-semibold
                       hover:bg-emerald-600
                       transition shadow-sm"
            >
                <i class="fa-solid fa-pen"></i>
                Edit Masjid
            </a>

        </div>

    </div>


    {{-- IDENTITAS MASJID --}}
    <div class="bg-gray-900 rounded-xl
                border border-gray-800
                shadow-sm overflow-hidden">

        <div class="px-5 py-4
                    border-b border-gray-800
                    bg-gray-800">

            <h2 class="text-sm font-semibold text-white">
                Identitas Masjid
            </h2>

            <p class="text-xs text-gray-400 mt-1">
                Informasi dasar masjid yang terdaftar pada sistem.
            </p>

        </div>


        <div class="p-5">

            <div class="flex items-start gap-5">

                {{-- LOGO --}}
                <div
                    class="w-24 h-24 rounded-xl
                           bg-gray-800
                           border border-gray-700
                           overflow-hidden
                           flex items-center justify-center
                           shrink-0"
                >

                    @if($masjid->logo)

                        <img
                            src="{{ asset('storage/' . $masjid->logo) }}"
                            alt="{{ $masjid->nama }}"
                            class="w-full h-full object-cover"
                        >

                    @else

                        <i class="fa-solid fa-mosque
                                  text-gray-500 text-3xl">
                        </i>

                    @endif

                </div>


                {{-- INFORMASI --}}
                <div class="flex-1 min-w-0">

                    <h3 class="text-lg font-semibold text-white">
                        {{ $masjid->nama }}
                    </h3>

                    <p class="text-sm text-gray-400 mt-1">
                        {{ $masjid->alamat }}
                    </p>


                    <div class="flex flex-wrap gap-2 mt-4">

                        {{-- STATUS --}}
                        @if($masjid->is_active)

                            <span
                                class="inline-flex items-center gap-1.5
                                       px-2.5 py-1 rounded-full
                                       bg-emerald-900/40
                                       border border-emerald-800
                                       text-emerald-400
                                       text-xs font-semibold"
                            >

                                <span
                                    class="w-1.5 h-1.5 rounded-full
                                           bg-emerald-500">
                                </span>

                                Aktif

                            </span>

                        @else

                            <span
                                class="inline-flex items-center gap-1.5
                                       px-2.5 py-1 rounded-full
                                       bg-gray-800
                                       border border-gray-700
                                       text-gray-400
                                       text-xs font-semibold"
                            >

                                <span
                                    class="w-1.5 h-1.5 rounded-full
                                           bg-gray-500">
                                </span>

                                Nonaktif

                            </span>

                        @endif


                        {{-- TIMEZONE --}}
                        <span
                            class="inline-flex items-center gap-1.5
                                   px-2.5 py-1 rounded-full
                                   bg-gray-800
                                   border border-gray-700
                                   text-gray-300
                                   text-xs font-medium"
                        >

                            <i class="fa-solid fa-clock text-gray-500"></i>

                            {{ $masjid->timezone }}

                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- INFORMASI LOKASI & INTEGRASI --}}
<div
    class="bg-gray-900 rounded-xl
           border border-gray-800
           shadow-sm overflow-hidden"
>

    <div
        class="px-5 py-4
               border-b border-gray-800
               bg-gray-800"
    >

        <h2 class="text-sm font-semibold text-white">
            Lokasi & Integrasi
        </h2>

        <p class="text-xs text-gray-400 mt-1">
            Informasi lokasi otomatis dan koneksi layanan eMasjid.
        </p>

    </div>


    <div class="p-5">

        <div
            class="grid grid-cols-1
                   sm:grid-cols-2
                   lg:grid-cols-3
                   gap-5"
        >

            {{-- DOMAIN EMASJID --}}
            <div>

                <p
                    class="text-xs
                           font-medium
                           text-gray-500
                           uppercase
                           tracking-wide"
                >
                    Domain eMasjid
                </p>

                @if($masjid->emasjid_domain)

                    <p
                        class="text-sm
                               font-medium
                               text-emerald-400
                               mt-1
                               break-all"
                    >
                        {{ $masjid->emasjid_domain }}
                    </p>

                @else

                    <p
                        class="text-sm
                               text-gray-500
                               mt-1"
                    >
                        Belum terhubung
                    </p>

                @endif

            </div>

            {{-- TYPE JADWAL SHOLAT --}}
                <div>

                    <p
                        class="text-xs
                            font-medium
                            text-gray-500
                            uppercase
                            tracking-wide"
                    >
                        Jadwal Sholat
                    </p>

                    <p
                        class="text-sm
                            font-medium
                            text-white
                            mt-1"
                    >
                        {{ $masjid->type_jadwal_sholat === 'muhammadiyah'
                            ? 'Muhammadiyah'
                            : 'Nasional' }}
                    </p>

                </div>


            {{-- KECAMATAN --}}
            <div>

                <p
                    class="text-xs
                           font-medium
                           text-gray-500
                           uppercase
                           tracking-wide"
                >
                    Kecamatan
                </p>

                <p
                    class="text-sm
                           font-medium
                           text-white
                           mt-1"
                >
                    {{ $masjid->kecamatan?->nama ?? '-' }}
                </p>

            </div>


            {{-- TIMEZONE --}}
            <div>

                <p
                    class="text-xs
                           font-medium
                           text-gray-500
                           uppercase
                           tracking-wide"
                >
                    Timezone
                </p>

                <p
                    class="text-sm
                           font-medium
                           text-white
                           mt-1"
                >
                    {{ $masjid->timezone ?? '-' }}
                </p>

            </div>


            {{-- LATITUDE --}}
            <div>

                <p
                    class="text-xs
                           font-medium
                           text-gray-500
                           uppercase
                           tracking-wide"
                >
                    Latitude
                </p>

                <p
                    class="text-sm
                           font-mono
                           text-gray-300
                           mt-1"
                >
                    {{ $masjid->latitude ?? '-' }}
                </p>

            </div>


            {{-- LONGITUDE --}}
            <div>

                <p
                    class="text-xs
                           font-medium
                           text-gray-500
                           uppercase
                           tracking-wide"
                >
                    Longitude
                </p>

                <p
                    class="text-sm
                           font-mono
                           text-gray-300
                           mt-1"
                >
                    {{ $masjid->longitude ?? '-' }}
                </p>

            </div>


            {{-- KODE KECAMATAN --}}
            <div>

                <p
                    class="text-xs
                           font-medium
                           text-gray-500
                           uppercase
                           tracking-wide"
                >
                    Kode Kecamatan
                </p>

                <p
                    class="text-sm
                           font-mono
                           text-gray-300
                           mt-1"
                >
                    {{ $masjid->kecamatan_id ?? '-' }}
                </p>

            </div>

        </div>

    </div>

</div>


    {{-- INFORMASI STATISTIK --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">

        {{-- ADMIN --}}
        <div
            class="bg-gray-900 rounded-xl
                   border border-gray-800
                   shadow-sm p-5"
        >

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm font-medium text-gray-400">
                        Admin Masjid
                    </p>

                    <p class="text-2xl font-bold text-white mt-2">
                        {{ $masjid->users->where('role', 'admin_masjid')->count() }}
                    </p>

                    <p class="text-xs text-gray-500 mt-1">
                        Admin yang terhubung dengan masjid
                    </p>

                </div>

                <div
                    class="w-11 h-11 rounded-lg
                           bg-blue-900/40
                           flex items-center justify-center"
                >
                    <i class="fa-solid fa-user-tie
                              text-blue-400">
                    </i>
                </div>

            </div>

        </div>


        {{-- DEVICE --}}
        <div
            class="bg-gray-900 rounded-xl
                   border border-gray-800
                   shadow-sm p-5"
        >

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm font-medium text-gray-400">
                        Perangkat TV
                    </p>

                    <p class="text-2xl font-bold text-white mt-2">
                        {{ $masjid->devices->count() }}
                    </p>

                    <p class="text-xs text-gray-500 mt-1">
                        Perangkat TV terdaftar
                    </p>

                </div>

                <div
                    class="w-11 h-11 rounded-lg
                           bg-purple-900/40
                           flex items-center justify-center"
                >
                    <i class="fa-solid fa-tv
                              text-purple-400">
                    </i>
                </div>

            </div>

        </div>


        {{-- TERDAFTAR --}}
        <div
            class="bg-gray-900 rounded-xl
                   border border-gray-800
                   shadow-sm p-5"
        >

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm font-medium text-gray-400">
                        Terdaftar
                    </p>

                    <p class="text-lg font-bold text-white mt-2">
                        {{ $masjid->created_at->format('d M Y') }}
                    </p>

                    <p class="text-xs text-gray-500 mt-1">
                        Tanggal masjid ditambahkan
                    </p>

                </div>

                <div
                    class="w-11 h-11 rounded-lg
                           bg-emerald-900/40
                           flex items-center justify-center"
                >
                    <i class="fa-solid fa-calendar-days
                              text-emerald-400">
                    </i>
                </div>

            </div>

        </div>

    </div>


    {{-- ADMIN MASJID --}}
    <div
        class="bg-gray-900 rounded-xl
               border border-gray-800
               shadow-sm overflow-hidden"
    >

        <div
            class="px-5 py-4
                   border-b border-gray-800
                   bg-gray-800"
        >

            <h2 class="text-sm font-semibold text-white">
                Admin Masjid
            </h2>

            <p class="text-xs text-gray-400 mt-1">
                Daftar akun admin yang mengelola masjid ini.
            </p>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead>

                    <tr
                        class="text-left
                               text-xs
                               font-semibold
                               text-gray-400
                               bg-gray-900
                               border-b border-gray-800"
                    >

                        <th class="px-5 py-3">
                            Nama
                        </th>

                        <th class="px-5 py-3">
                            Email
                        </th>

                        <th class="px-5 py-3">
                            Status
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-800">

                    @forelse($masjid->users->where('role', 'admin_masjid') as $user)

                        <tr class="hover:bg-gray-800 transition">

                            <td class="px-5 py-4">

                                <div class="flex items-center gap-3">

                                    <div
                                        class="w-9 h-9 rounded-full
                                               bg-blue-900/40
                                               text-blue-400
                                               flex items-center
                                               justify-center
                                               font-semibold"
                                    >
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>

                                    <span
                                        class="font-medium text-white"
                                    >
                                        {{ $user->name }}
                                    </span>

                                </div>

                            </td>


                            <td class="px-5 py-4">

                                <span class="text-gray-400">
                                    {{ $user->email }}
                                </span>

                            </td>


                            <td class="px-5 py-4">

                                <span
                                    class="inline-flex items-center gap-1.5
                                           px-2.5 py-1 rounded-full
                                           bg-emerald-900/40
                                           border border-emerald-800
                                           text-emerald-400
                                           text-xs font-semibold"
                                >

                                    <span
                                        class="w-1.5 h-1.5 rounded-full
                                               bg-emerald-500">
                                    </span>

                                    Aktif

                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="3"
                                class="px-5 py-10 text-center"
                            >

                                <div
                                    class="flex flex-col
                                           items-center"
                                >

                                    <div
                                        class="w-12 h-12 rounded-full
                                               bg-gray-800
                                               flex items-center
                                               justify-center"
                                    >

                                        <i
                                            class="fa-solid fa-user-tie
                                                   text-gray-500"
                                        ></i>

                                    </div>

                                    <p
                                        class="mt-3
                                               text-sm
                                               font-medium
                                               text-gray-300"
                                    >
                                        Belum ada admin masjid
                                    </p>

                                    <p
                                        class="mt-1
                                               text-xs
                                               text-gray-500"
                                    >
                                        Belum ada akun admin yang terhubung
                                        dengan masjid ini.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- PERANGKAT TV --}}
    <div
        class="bg-gray-900 rounded-xl
               border border-gray-800
               shadow-sm overflow-hidden"
    >

        <div
            class="px-5 py-4
                   border-b border-gray-800
                   bg-gray-800"
        >

            <h2 class="text-sm font-semibold text-white">
                Perangkat TV
            </h2>

            <p class="text-xs text-gray-400 mt-1">
                Daftar perangkat TV yang terdaftar pada masjid ini.
            </p>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead>

                    <tr
                        class="text-left
                               text-xs
                               font-semibold
                               text-gray-400
                               bg-gray-900
                               border-b border-gray-800"
                    >

                        <th class="px-5 py-3">
                            Perangkat
                        </th>

                        <th class="px-5 py-3">
                            Device Code
                        </th>

                        <th class="px-5 py-3">
                            Status
                        </th>

                        <th class="px-5 py-3">
                            Terakhir Terhubung
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-800">

                    @forelse($masjid->devices as $device)

                        <tr class="hover:bg-gray-800 transition">

                            {{-- PERANGKAT --}}
                            <td class="px-5 py-4">

                                <div class="flex items-center gap-3">

                                    <div
                                        class="w-9 h-9 rounded-lg
                                               bg-purple-900/40
                                               flex items-center
                                               justify-center"
                                    >

                                        <i
                                            class="fa-solid fa-tv
                                                   text-purple-400"
                                        ></i>

                                    </div>

                                    <div>

                                        <p
                                            class="font-medium
                                                   text-white"
                                        >
                                            {{ $device->nama }}
                                        </p>

                                        <p
                                            class="text-xs
                                                   text-gray-500
                                                   mt-0.5"
                                        >
                                            ID #{{ $device->id }}
                                        </p>

                                    </div>

                                </div>

                            </td>


                            {{-- DEVICE CODE --}}
                            <td class="px-5 py-4">

                                <code
                                    class="inline-flex
                                           px-2.5 py-1
                                           rounded-md
                                           bg-gray-800
                                           border border-gray-700
                                           text-gray-300
                                           text-xs
                                           font-mono"
                                >
                                    {{ $device->device_code }}
                                </code>

                            </td>


                            {{-- STATUS --}}
                            <td class="px-5 py-4">

                                @if($device->isOnline())

                                    <span
                                        class="inline-flex items-center gap-1.5
                                               px-2.5 py-1
                                               rounded-full
                                               bg-emerald-900/40
                                               border border-emerald-800
                                               text-emerald-400
                                               text-xs font-semibold"
                                    >

                                        <span
                                            class="w-1.5 h-1.5 rounded-full
                                                   bg-emerald-500"
                                        ></span>

                                        Online

                                    </span>

                                @else

                                    <span
                                        class="inline-flex items-center gap-1.5
                                               px-2.5 py-1
                                               rounded-full
                                               bg-red-900/40
                                               border border-red-800
                                               text-red-400
                                               text-xs font-semibold"
                                    >

                                        <span
                                            class="w-1.5 h-1.5 rounded-full
                                                   bg-red-500"
                                        ></span>

                                        Offline

                                    </span>

                                @endif

                            </td>


                            {{-- LAST SEEN --}}
                            <td class="px-5 py-4">

                                @if($device->last_seen_at)

                                    <div>

                                        <p class="text-sm text-gray-300">
                                            {{ $device->last_seen_at->diffForHumans() }}
                                        </p>

                                        <p
                                            class="text-xs
                                                   text-gray-500
                                                   mt-0.5"
                                        >
                                            {{ $device->last_seen_at->format('d M Y, H:i:s') }}
                                        </p>

                                    </div>

                                @else

                                    <span class="text-sm text-gray-500">
                                        Belum terhubung
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="4"
                                class="px-5 py-10 text-center"
                            >

                                <div
                                    class="flex flex-col
                                           items-center"
                                >

                                    <div
                                        class="w-12 h-12 rounded-full
                                               bg-gray-800
                                               flex items-center
                                               justify-center"
                                    >

                                        <i
                                            class="fa-solid fa-tv
                                                   text-gray-500"
                                        ></i>

                                    </div>

                                    <p
                                        class="mt-3
                                               text-sm
                                               font-medium
                                               text-gray-300"
                                    >
                                        Belum ada perangkat TV
                                    </p>

                                    <p
                                        class="mt-1
                                               text-xs
                                               text-gray-500"
                                    >
                                        Belum ada perangkat yang terdaftar
                                        pada masjid ini.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection