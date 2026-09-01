@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')

@php
    $device = $selectedDevice ?? null;
    $deviceOnline = $device ? true : false;
@endphp

<div class="space-y-8">

    {{-- =========================================================
        HEADER
    ========================================================== --}}

    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

        <div>

            <p class="text-sm font-medium text-emerald-600 mb-1">
                Dashboard Admin
            </p>

            <h1 class="text-3xl font-bold tracking-tight text-gray-900">
                Assalamualaikum, {{ $user->name }}
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                Kelola tampilan TV dan informasi
                {{ $user->masjid->nama ?? 'masjid Anda' }}
                dari satu tempat.
            </p>

        </div>

        <div class="flex items-center gap-3">

            @if($device)

                <div class="flex items-center gap-3
                            bg-white
                            border border-gray-200
                            rounded-2xl
                            px-4 py-3
                            shadow-sm">

                    <div class="relative">

                        <div class="w-10 h-10 rounded-xl
                                    bg-emerald-50
                                    flex items-center justify-center">

                            <i class="fa-solid fa-tv text-emerald-600"></i>

                        </div>

                        <span
                            class="absolute -right-1 -top-1
                                   w-3 h-3
                                   rounded-full
                                   border-2 border-white
                                   {{ $deviceOnline
                                        ? 'bg-emerald-500'
                                        : 'bg-gray-400' }}">
                        </span>

                    </div>

                    <div>

                        <p class="text-xs text-gray-400">
                            TV Utama
                        </p>

                        <p class="text-sm font-semibold text-gray-800">
                            {{ $device->nama }}
                        </p>

                    </div>

                </div>

            @endif

        </div>

    </div>


    {{-- =========================================================
        STATISTICS
    ========================================================== --}}

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

        {{-- Total Konten --}}
        <div class="bg-white
                    border border-gray-100
                    rounded-2xl
                    p-5
                    shadow-sm">

            <div class="flex items-start justify-between">

                <div>

                    <p class="text-sm text-gray-500">
                        Total Konten
                    </p>

                    <p class="text-3xl font-bold text-gray-900 mt-2">
                        {{ $totalKonten }}
                    </p>

                    <p class="text-xs text-gray-400 mt-1">
                        Seluruh konten masjid
                    </p>

                </div>

                <div class="w-11 h-11
                            rounded-xl
                            bg-blue-50
                            flex items-center justify-center">

                    <i class="fa-solid fa-layer-group text-blue-600"></i>

                </div>

            </div>

        </div>


        {{-- Konten Aktif --}}
        <div class="bg-white
                    border border-gray-100
                    rounded-2xl
                    p-5
                    shadow-sm">

            <div class="flex items-start justify-between">

                <div>

                    <p class="text-sm text-gray-500">
                        Konten Aktif
                    </p>

                    <p class="text-3xl font-bold text-gray-900 mt-2">
                        {{ $kontenAktif }}
                    </p>

                    <p class="text-xs text-emerald-600 mt-1">
                        Sedang tersedia untuk TV
                    </p>

                </div>

                <div class="w-11 h-11
                            rounded-xl
                            bg-emerald-50
                            flex items-center justify-center">

                    <i class="fa-solid fa-circle-check text-emerald-600"></i>

                </div>

            </div>

        </div>


        {{-- Status TV --}}
        <div class="bg-white
                    border border-gray-100
                    rounded-2xl
                    p-5
                    shadow-sm">

            <div class="flex items-start justify-between">

                <div>

                    <p class="text-sm text-gray-500">
                        Status TV
                    </p>

                    @if($deviceOnline)

                        <p class="text-2xl font-bold text-emerald-600 mt-2">
                            Online
                        </p>

                        <p class="text-xs text-gray-400 mt-1">
                            Perangkat terhubung
                        </p>

                    @else

                        <p class="text-2xl font-bold text-gray-500 mt-2">
                            Offline
                        </p>

                        <p class="text-xs text-gray-400 mt-1">
                            Perangkat tidak terhubung
                        </p>

                    @endif

                </div>

                <div class="w-11 h-11
                            rounded-xl
                            {{ $deviceOnline
                                ? 'bg-emerald-50'
                                : 'bg-gray-100' }}
                            flex items-center justify-center">

                    <i class="fa-solid fa-wifi
                            {{ $deviceOnline
                                ? 'text-emerald-600'
                                : 'text-gray-400' }}">
                    </i>

                </div>

            </div>

        </div>


        {{-- Pengumuman --}}
        <div class="bg-white
                    border border-gray-100
                    rounded-2xl
                    p-5
                    shadow-sm">

            <div class="flex items-start justify-between">

                <div>

                    <p class="text-sm text-gray-500">
                        Pengumuman
                    </p>

                    <p class="text-3xl font-bold text-gray-900 mt-2">
                        {{ $pengumumanTerbaru->count() }}
                    </p>

                    <p class="text-xs text-gray-400 mt-1">
                        Pengumuman terbaru
                    </p>

                </div>

                <div class="w-11 h-11
                            rounded-xl
                            bg-amber-50
                            flex items-center justify-center">

                    <i class="fa-solid fa-bullhorn text-amber-600"></i>

                </div>

            </div>

        </div>

    </div>


    {{-- =========================================================
        TV PREVIEW + SIDEBAR
    ========================================================== --}}

    <div class="grid grid-cols-1 xl:grid-cols-[minmax(0,1fr)_340px] gap-6">


        {{-- =====================================================
            LIVE TV PREVIEW
        ====================================================== --}}

        <div class="bg-white
                    border border-gray-100
                    rounded-3xl
                    shadow-sm
                    overflow-hidden">

            <div class="px-6 py-5
                        border-b border-gray-100
                        flex items-center justify-between">

                <div>

                    <div class="flex items-center gap-3">

                        <h2 class="text-lg font-bold text-gray-900">
                            Live Preview TV
                        </h2>

                        @if($deviceOnline)

                            <span class="inline-flex items-center gap-1.5
                                         px-2.5 py-1
                                         rounded-full
                                         bg-emerald-50
                                         text-emerald-700
                                         text-xs font-semibold">

                                <span class="w-1.5 h-1.5
                                             rounded-full
                                             bg-emerald-500">
                                </span>

                                Live

                            </span>

                        @else

                            <span class="inline-flex items-center gap-1.5
                                         px-2.5 py-1
                                         rounded-full
                                         bg-gray-100
                                         text-gray-500
                                         text-xs font-semibold">

                                Offline

                            </span>

                        @endif

                    </div>

                    <p class="text-xs text-gray-400 mt-1">
                        Tampilan yang sama dengan layar TV masjid.
                    </p>

                </div>


                @if($device)

                    <a
                        href="{{ route('display.tv', $device->device_code) }}"
                        target="_blank"
                        class="inline-flex items-center gap-2
                               px-3 py-2
                               rounded-xl
                               border border-gray-200
                               text-gray-600
                               text-xs font-medium
                               hover:bg-gray-50
                               transition">

                        <i class="fa-solid fa-arrow-up-right-from-square"></i>

                        Buka TV

                    </a>

                @endif

            </div>


            {{-- TV FRAME --}}

            <div class="p-5 lg:p-6">

                @if($device)

                    <div class="relative
                                w-full
                                aspect-video
                                rounded-2xl
                                overflow-hidden
                                bg-gray-950
                                ring-1 ring-gray-200">

                        <!-- Wrapper scaling presisi 1920x1080 -->
                        <div style="width: 1920px; height: 1080px; transform: scale(0.308); transform-origin: top left; position: absolute; top: 0; left: 0;">
                            <iframe
                                id="tv-preview"
                                src="{{ asset('tv_preview/index.html') }}?device_code={{ $device->device_code }}&preview=true"
                                class="w-full h-full border-0"
                                allow="autoplay; fullscreen"
                                loading="eager">
                            </iframe>
                        </div>

                    </div>

                @else

                    <div class="aspect-video
                                rounded-2xl
                                bg-gray-50
                                border border-dashed border-gray-300
                                flex items-center justify-center">

                        <div class="text-center">

                            <div class="w-16 h-16
                                        mx-auto
                                        rounded-2xl
                                        bg-gray-100
                                        flex items-center justify-center">

                                <i class="fa-solid fa-tv
                                          text-2xl
                                          text-gray-400">
                                </i>

                            </div>

                            <h3 class="mt-4
                                       text-sm
                                       font-semibold
                                       text-gray-700">

                                Belum ada perangkat TV

                            </h3>

                            <p class="text-xs
                                      text-gray-400
                                      mt-1">

                                Hubungkan perangkat TV terlebih dahulu.

                            </p>

                        </div>

                    </div>

                @endif

            </div>

        </div>


        {{-- =====================================================
            SIDEBAR DASHBOARD
        ====================================================== --}}

        <div class="space-y-6">


            {{-- DEVICE STATUS --}}

            <div class="bg-white
                        border border-gray-100
                        rounded-3xl
                        shadow-sm
                        p-6">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-xs text-gray-400">
                            Perangkat
                        </p>

                        <h3 class="text-base
                                   font-bold
                                   text-gray-900
                                   mt-1">

                            {{ $device?->nama ?? 'Belum tersedia' }}

                        </h3>

                    </div>

                    @if($deviceOnline)

                        <div class="w-10 h-10
                                    rounded-xl
                                    bg-emerald-50
                                    flex items-center justify-center">

                            <i class="fa-solid fa-wifi
                                    text-emerald-600">
                            </i>

                        </div>

                    @else

                        <div class="w-10 h-10
                                    rounded-xl
                                    bg-gray-100
                                    flex items-center justify-center">

                            <i class="fa-solid fa-wifi
                                    text-gray-400">
                            </i>

                        </div>

                    @endif

                </div>


                <div class="mt-6 space-y-4">


                    <div class="flex items-center justify-between">

                        <span class="text-sm text-gray-500">
                            Status
                        </span>

                        @if($deviceOnline)

                            <span class="text-sm
                                         font-semibold
                                         text-emerald-600">

                                Online

                            </span>

                        @else

                            <span class="text-sm
                                         font-semibold
                                         text-gray-400">

                                Offline

                            </span>

                        @endif

                    </div>


                    <div class="flex items-center justify-between">

                        <span class="text-sm text-gray-500">
                            Kode perangkat
                        </span>

                        <span class="text-xs
                                     font-mono
                                     text-gray-700">

                            {{ $device?->device_code ?? '-' }}

                        </span>

                    </div>


                    <div class="flex items-center justify-between">

                        <span class="text-sm text-gray-500">
                            Heartbeat
                        </span>

                        <span class="text-xs text-gray-500">

                            @if($device?->last_seen_at)

                                {{ $device->last_seen_at->diffForHumans() }}

                            @else

                                Belum pernah

                            @endif

                        </span>

                    </div>

                </div>

            </div>


            {{-- PENGUMUMAN TERBARU --}}

            <div class="bg-white
                        border border-gray-100
                        rounded-3xl
                        shadow-sm
                        p-6">

                <div class="flex items-center justify-between mb-5">

                    <div>

                        <h3 class="text-base
                                   font-bold
                                   text-gray-900">

                            Pengumuman Terbaru

                        </h3>

                        <p class="text-xs text-gray-400 mt-1">
                            Konten informasi masjid
                        </p>

                    </div>

                    <a
                        href="{{ route('admin.pengumuman.index') }}"
                        class="text-xs
                               font-semibold
                               text-emerald-600
                               hover:text-emerald-700">

                        Lihat semua

                    </a>

                </div>


                @if($pengumumanTerbaru->isEmpty())

                    <div class="py-8 text-center">

                        <i class="fa-solid fa-bullhorn
                                text-2xl
                                text-gray-300">
                        </i>

                        <p class="text-xs
                                text-gray-400
                                mt-3">

                            Belum ada pengumuman.

                        </p>

                    </div>

                @else

                    <div class="space-y-3">

                        @foreach($pengumumanTerbaru as $item)

                            <div class="p-3
                                        rounded-xl
                                        bg-gray-50
                                        border border-gray-100">

                                <p class="text-sm
                                        font-semibold
                                        text-gray-800
                                        line-clamp-1">

                                    {{ $item->title }}

                                </p>

                                <p class="text-xs
                                        text-gray-500
                                        mt-1
                                        line-clamp-2">

                                    {{ $item->content_text }}

                                </p>

                            </div>

                        @endforeach

                    </div>

                @endif

            </div>


        </div>

    </div>


</div>

@if($masjid && $device)

<script>

document.addEventListener('DOMContentLoaded', function () {

    // ============================================================
    // KONFIGURASI
    // ============================================================

    const masjidId = @json($masjid->id);
    const deviceCode = @json($device->device_code);

    const iframe = document.getElementById('tv-preview');


    console.log('==========================================');
    console.log('ADMIN DASHBOARD REALTIME');
    console.log('Masjid ID:', masjidId);
    console.log('Device:', deviceCode);
    console.log('==========================================');


    // ============================================================
    // VALIDASI ECHO
    // ============================================================

    if (!window.Echo) {

        console.error(
            'ADMIN REALTIME: Laravel Echo tidak tersedia.'
        );

        return;
    }


    // ============================================================
    // VALIDASI IFRAME
    // ============================================================

    if (!iframe) {

        console.warn(
            'ADMIN REALTIME: iframe TV tidak ditemukan.'
        );

        return;
    }


    // ============================================================
    // KIRIM EVENT KE IFRAME
    // ============================================================

    function sendToTvPreview(type, data) {

        if (!iframe.contentWindow) {

            console.warn(
                'ADMIN REALTIME: iframe belum siap.'
            );

            return;
        }


        iframe.contentWindow.postMessage(
            {
                source: 'emasjid-admin',
                type: type,
                data: data,
            },
            window.location.origin
        );


        console.log(
            'ADMIN REALTIME: event dikirim ke preview',
            type,
            data
        );
    }


    // ============================================================
    // IFRAME READY
    // ============================================================

    iframe.addEventListener('load', function () {

        console.log(
            'ADMIN REALTIME: iframe TV siap.'
        );

        sendToTvPreview(
            'preview-ready',
            {
                masjid_id: masjidId,
                device_code: deviceCode,
            }
        );

    });


    // ============================================================
    // SUBSCRIBE CHANNEL MASJID
    // ============================================================

    const channelName = `masjid.${masjidId}`;

    console.log(
        'ADMIN REALTIME: subscribe →',
        channelName
    );


    window.Echo
        .private(channelName)
        .listen('.MasjidIdentityUpdated', function (event) {

            console.log(
                'ADMIN REALTIME: MasjidIdentityUpdated diterima',
                event
            );


            // ====================================================
            // UPDATE ELEMEN DASHBOARD
            // ====================================================

            updateDashboardMasjid(event);


            // ====================================================
            // KIRIM UPDATE KE PREVIEW TV
            // ====================================================

            sendToTvPreview(
                'masjid-identity-updated',
                event
            );

        });


    console.log(
        'ADMIN REALTIME: channel listener aktif.'
    );

});


// ================================================================
// UPDATE IDENTITAS DI DASHBOARD
// ================================================================

function updateDashboardMasjid(data)
{

    console.log(
        'ADMIN REALTIME: update dashboard',
        data
    );


    // ============================================================
    // NAMA MASJID
    // ============================================================

    document
        .querySelectorAll('[data-masjid-name]')
        .forEach(function (element) {

            element.textContent =
                data.nama ?? '';

        });


    // ============================================================
    // ALAMAT
    // ============================================================

    document
        .querySelectorAll('[data-masjid-address]')
        .forEach(function (element) {

            element.textContent =
                data.alamat ?? '';

        });


    // ============================================================
    // LOGO
    // ============================================================

    document
        .querySelectorAll('[data-masjid-logo]')
        .forEach(function (element) {

            if (data.logo) {

                element.src =
                    '/storage/' + data.logo;

            }

        });

}

</script>

@endif

@endsection