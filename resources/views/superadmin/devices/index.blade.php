@extends('superadmin.layouts.app')

@section('title', 'Kelola Perangkat')

@section('content')

<div class="space-y-6">

    {{-- =========================================================
         HEADER
    ========================================================== --}}
    <div class="flex items-start justify-between gap-4 flex-wrap">

        <div>

            <h1 class="text-2xl font-bold text-white">
                Kelola Perangkat
            </h1>

            <p class="text-sm text-slate-400 mt-1">
                Kelola seluruh perangkat TV eMasjid TV.
            </p>

        </div>


        {{-- TAMBAH PERANGKAT --}}
        <a
            href="{{ route('superadmin.devices.create') }}"
            class="inline-flex items-center gap-2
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

            Tambah Perangkat

        </a>

    </div>


    {{-- =========================================================
         SUCCESS MESSAGE
    ========================================================== --}}
    @if(session('success'))

        <div class="flex items-start gap-3
                    p-4
                    rounded-xl
                    bg-emerald-950/40
                    border border-emerald-900/60">

            <div class="w-8 h-8
                        rounded-lg
                        bg-emerald-900/50
                        flex items-center
                        justify-center
                        shrink-0">

                <i class="fa-solid fa-circle-check
                          text-emerald-400">
                </i>

            </div>

            <div>

                <p class="text-sm font-medium text-emerald-300">
                    Berhasil
                </p>

                <p class="text-sm text-emerald-400/80 mt-0.5">
                    {{ session('success') }}
                </p>

            </div>

        </div>

    @endif


    {{-- =========================================================
         ERROR MESSAGE
    ========================================================== --}}
    @if(session('error'))

        <div class="flex items-start gap-3
                    p-4
                    rounded-xl
                    bg-red-950/40
                    border border-red-900/60">

            <div class="w-8 h-8
                        rounded-lg
                        bg-red-900/50
                        flex items-center
                        justify-center
                        shrink-0">

                <i class="fa-solid fa-circle-exclamation
                          text-red-400">
                </i>

            </div>

            <div>

                <p class="text-sm font-medium text-red-300">
                    Terjadi Kesalahan
                </p>

                <p class="text-sm text-red-400/80 mt-0.5">
                    {{ session('error') }}
                </p>

            </div>

        </div>

    @endif


    {{-- =========================================================
         TABLE CARD
    ========================================================== --}}
    <div class="bg-slate-900
                rounded-xl
                border border-slate-800
                shadow-xl
                overflow-hidden">


        {{-- =====================================================
             TABLE HEADER
        ====================================================== --}}
        <div class="px-5 py-4
                    border-b border-slate-800">

            <div class="flex items-center justify-between">

                <div class="flex items-center gap-3">

                    <div class="w-9 h-9
                                rounded-lg
                                bg-purple-900/30
                                border border-purple-900/50
                                flex items-center
                                justify-center">

                        <i class="fa-solid fa-tv
                                  text-purple-400
                                  text-sm">
                        </i>

                    </div>


                    <div>

                        <h2 class="text-sm
                                   font-semibold
                                   text-white">

                            Daftar Perangkat

                        </h2>

                        <p class="text-xs
                                  text-slate-500
                                  mt-0.5">

                            Seluruh perangkat TV yang terdaftar

                        </p>

                    </div>

                </div>

            </div>

        </div>


        {{-- =====================================================
             TABLE
        ====================================================== --}}
        <div class="overflow-x-auto">

            <table class="w-full text-sm">


                {{-- TABLE HEAD --}}
                <thead class="bg-slate-950/50
                              border-b border-slate-800">

                    <tr>

                        <th class="px-5 py-3
                                   text-left
                                   text-[11px]
                                   font-semibold
                                   text-slate-500
                                   uppercase
                                   tracking-wider">

                            Perangkat

                        </th>


                        <th class="px-5 py-3
                                   text-left
                                   text-[11px]
                                   font-semibold
                                   text-slate-500
                                   uppercase
                                   tracking-wider">

                            Masjid

                        </th>


                        <th class="px-5 py-3
                                   text-left
                                   text-[11px]
                                   font-semibold
                                   text-slate-500
                                   uppercase
                                   tracking-wider">

                            Device Code

                        </th>


                        <th class="px-5 py-3
                                   text-left
                                   text-[11px]
                                   font-semibold
                                   text-slate-500
                                   uppercase
                                   tracking-wider">

                            Status

                        </th>


                        <th class="px-5 py-3
                                   text-left
                                   text-[11px]
                                   font-semibold
                                   text-slate-500
                                   uppercase
                                   tracking-wider">

                            Terakhir Terhubung

                        </th>


                        <th class="px-5 py-3
                                   text-right
                                   text-[11px]
                                   font-semibold
                                   text-slate-500
                                   uppercase
                                   tracking-wider">

                            Aksi

                        </th>

                    </tr>

                </thead>


                {{-- =================================================
                     TABLE BODY
                ================================================== --}}
                <tbody class="divide-y divide-slate-800">

                    @forelse($devices as $device)

                        <tr class="hover:bg-slate-800/50
                                   transition">


                            {{-- =====================================
                                 NAMA PERANGKAT
                            ====================================== --}}
                            <td class="px-5 py-4">

                                <div class="flex items-center gap-3">


                                    {{-- ICON --}}
                                    <div class="w-10 h-10
                                                rounded-lg
                                                bg-purple-900/30
                                                border border-purple-900/50
                                                flex items-center
                                                justify-center
                                                shrink-0">

                                        <i class="fa-solid fa-tv
                                                  text-purple-400">
                                        </i>

                                    </div>


                                    {{-- INFO --}}
                                    <div class="min-w-0">

                                        <p class="font-medium
                                                  text-slate-200
                                                  truncate">

                                            {{ $device->nama }}

                                        </p>

                                        <p class="text-xs
                                                  text-slate-600
                                                  mt-0.5">

                                            ID #{{ $device->id }}

                                        </p>

                                    </div>

                                </div>

                            </td>


                            {{-- =====================================
                                 MASJID
                            ====================================== --}}
                            <td class="px-5 py-4">

                                @if($device->masjid)

                                    <div class="flex items-start gap-2">

                                        <div class="w-7 h-7
                                                    rounded-md
                                                    bg-slate-800
                                                    flex items-center
                                                    justify-center
                                                    shrink-0">

                                            <i class="fa-solid fa-mosque
                                                      text-slate-500
                                                      text-xs">
                                            </i>

                                        </div>

                                        <div class="min-w-0">

                                            <p class="font-medium
                                                      text-slate-300
                                                      truncate">

                                                {{ $device->masjid->nama }}

                                            </p>

                                            <p class="text-xs
                                                      text-slate-600
                                                      mt-1
                                                      max-w-xs
                                                      truncate">

                                                {{ $device->masjid->alamat ?? '-' }}

                                            </p>

                                        </div>

                                    </div>

                                @else

                                    <span class="text-slate-600">
                                        -
                                    </span>

                                @endif

                            </td>


                            {{-- =====================================
                                 DEVICE CODE
                            ====================================== --}}
                            <td class="px-5 py-4">

                                <code class="inline-flex
                                             items-center
                                             px-2.5 py-1
                                             rounded-md
                                             bg-slate-800
                                             border border-slate-700
                                             text-slate-400
                                             text-xs
                                             font-mono">

                                    {{ $device->device_code }}

                                </code>

                            </td>


                            {{-- =====================================
                                 STATUS
                            ====================================== --}}
                            <td class="px-5 py-4">

                                @if($device->is_active)

                                    <span class="inline-flex
                                                 items-center
                                                 gap-2
                                                 px-2.5 py-1
                                                 rounded-full
                                                 bg-emerald-900/30
                                                 border border-emerald-800/50
                                                 text-emerald-400
                                                 text-xs
                                                 font-medium">

                                        <span class="relative
                                                     flex h-1.5 w-1.5">

                                            <span class="absolute
                                                         inline-flex
                                                         h-full w-full
                                                         rounded-full
                                                         bg-emerald-400
                                                         opacity-60
                                                         animate-ping">
                                            </span>

                                            <span class="relative
                                                         inline-flex
                                                         h-1.5 w-1.5
                                                         rounded-full
                                                         bg-emerald-400">
                                            </span>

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
                                                 border border-slate-700
                                                 text-slate-500
                                                 text-xs
                                                 font-medium">

                                        <span class="w-1.5 h-1.5
                                                     rounded-full
                                                     bg-slate-600">
                                        </span>

                                        Nonaktif

                                    </span>

                                @endif

                            </td>


                            {{-- =====================================
                                 LAST SEEN
                            ====================================== --}}
                            <td class="px-5 py-4">

                                @if($device->last_seen_at)

                                    <div class="flex items-center gap-2">

                                        <i class="fa-regular fa-clock
                                                  text-slate-600
                                                  text-xs">
                                        </i>

                                        <div>

                                            <p class="text-xs
                                                      text-slate-400">

                                                {{ $device->last_seen_at->diffForHumans() }}

                                            </p>

                                            <p class="text-[10px]
                                                      text-slate-600
                                                      mt-0.5">

                                                {{ $device->last_seen_at->format('d M Y, H:i:s') }}

                                            </p>

                                        </div>

                                    </div>

                                @else

                                    <span class="text-xs text-slate-600">

                                        Belum terhubung

                                    </span>

                                @endif

                            </td>


                            {{-- =====================================
                                 AKSI
                            ====================================== --}}
                            <td class="px-5 py-4">

                                <div class="flex justify-end
                                            items-center
                                            gap-1.5">


                                    {{-- DETAIL --}}
                                    <a
                                        href="{{ route(
                                            'superadmin.devices.show',
                                            $device
                                        ) }}"
                                        title="Detail"
                                        class="w-9 h-9
                                               rounded-lg
                                               flex items-center
                                               justify-center
                                               text-slate-500
                                               hover:text-emerald-400
                                               hover:bg-emerald-900/20
                                               transition"
                                    >

                                        <i class="fa-solid fa-eye"></i>

                                    </a>


                                    {{-- EDIT --}}
                                    <a
                                        href="{{ route(
                                            'superadmin.devices.edit',
                                            $device
                                        ) }}"
                                        title="Edit"
                                        class="w-9 h-9
                                               rounded-lg
                                               flex items-center
                                               justify-center
                                               text-slate-500
                                               hover:text-blue-400
                                               hover:bg-blue-900/20
                                               transition"
                                    >

                                        <i class="fa-solid fa-pen"></i>

                                    </a>


                                    {{-- NONAKTIFKAN --}}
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
                                                title="Nonaktifkan"
                                                class="w-9 h-9
                                                       rounded-lg
                                                       flex items-center
                                                       justify-center
                                                       text-slate-500
                                                       hover:text-red-400
                                                       hover:bg-red-900/20
                                                       transition"
                                            >

                                                <i class="fa-solid fa-ban"></i>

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

                            <td colspan="6"
                                class="px-5 py-14 text-center">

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


                                    <p class="text-sm
                                              font-medium
                                              text-slate-400
                                              mt-4">

                                        Belum ada perangkat

                                    </p>


                                    <p class="text-xs
                                              text-slate-600
                                              mt-1">

                                        Tambahkan perangkat TV pertama
                                        untuk mulai menggunakan sistem.

                                    </p>


                                    <a
                                        href="{{ route(
                                            'superadmin.devices.create'
                                        ) }}"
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

                                        Tambah Perangkat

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
        @if($devices->hasPages())

            <div class="px-5 py-4
                        border-t border-slate-800">

                {{ $devices->links() }}

            </div>

        @endif

    </div>


    {{-- =========================================================
         FOOTER INFO
    ========================================================== --}}
    <div class="flex items-center
                justify-between
                text-[11px]
                text-slate-600
                px-1">

        <p>
            eMasjid TV Super Admin
        </p>

        <p>
            Manajemen Perangkat TV
        </p>

    </div>

</div>

@endsection