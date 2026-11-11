@extends('admin.layouts.app')

@section('title', 'Kelola TV')

@section('content')

@php

    /*
    |--------------------------------------------------------------------------
    | PENGATURAN TEMA
    |--------------------------------------------------------------------------
    | 1 tema = layout + warna + font. Daftar tema ada di config/tv_themes.php
    */

    $tvThemes = config('tv_themes.themes');

    $themeKey = old(
        'theme',
        $selectedDevice?->theme_color ?? config('tv_themes.default')
    );

    if (!array_key_exists($themeKey, $tvThemes)) {
        $themeKey = config('tv_themes.default');
    }

    /*
    |--------------------------------------------------------------------------
    | DEFAULT MODULES
    |--------------------------------------------------------------------------
    */

    $defaultModules = [
        'jadwal_sholat',
        'poster',
        'running_text',
    ];

    $selectedModules = old(
        'modules',
        $selectedDevice?->modules ?? $defaultModules
    );

    if (!is_array($selectedModules)) {
        $selectedModules = $defaultModules;
    }

@endphp


{{-- =============================================================
     ROOT PAGE
============================================================== --}}

<div
    id="kelolaTvPage"
    class="w-full pb-12"
>

    <form
        id="kelolaTvForm"
        action="{{ route('admin.kelola-tv.update-theme') }}"
        method="POST"
        class="space-y-6"
    >

        @csrf
        @method('PUT')


        @if($selectedDevice)

            <input
                type="hidden"
                id="deviceCodeInput"
                name="device_code"
                value="{{ $selectedDevice->device_code }}"
            >

        @endif


        {{-- =====================================================
             HEADER & TOMBOL AKSI UTAMA
        ====================================================== --}}

        <div class="flex items-center justify-between gap-4 flex-wrap">

            <div>

                <div class="flex items-center gap-3">

                    <div
                        class="w-11 h-11 rounded-2xl
                               bg-emerald-50
                               text-emerald-700
                               flex items-center justify-center"
                    >

                        <i class="fa-solid fa-tv"></i>

                    </div>


                    <div>

                        <h1 class="text-2xl font-bold text-gray-900">
                            Ganti Tema
                        </h1>

                        <p class="text-sm text-gray-500 mt-0.5">
                            Pengaturan tampilan layar TV masjid
                        </p>

                    </div>

                </div>

            </div>


            <div class="flex items-center gap-3">

                <button
                    type="button"
                    id="refreshPage"
                    class="inline-flex items-center gap-2
                           px-4 py-2.5
                           rounded-xl
                           border border-gray-200
                           bg-white
                           text-gray-700
                           text-sm
                           font-semibold
                           hover:bg-gray-50
                           transition
                           shadow-sm"
                >

                    <i class="fa-solid fa-rotate"></i>

                    Segarkan

                </button>


                @if(!$devices->isEmpty())

                    <button
                        type="submit"
                        id="saveThemeButton"
                        class="inline-flex items-center gap-2
                               px-4 py-2.5
                               rounded-xl
                               bg-emerald-800
                               text-white
                               text-sm
                               font-semibold
                               hover:bg-emerald-950
                               transition
                               shadow-sm"
                    >

                        <i class="fa-solid fa-floppy-disk"></i>

                        Simpan Perubahan

                    </button>

                @endif

            </div>

        </div>


        {{-- =====================================================
             SUCCESS MESSAGE
        ====================================================== --}}

        @if(session('success'))

            <div
                class="rounded-2xl
                       border border-emerald-100
                       bg-emerald-50
                       px-5 py-4
                       flex items-center gap-3
                       text-sm
                       text-emerald-800"
            >

                <i class="fa-solid fa-circle-check"></i>

                <span>
                    {{ session('success') }}
                </span>

            </div>

        @endif


        {{-- =====================================================
             ERROR MESSAGE
        ====================================================== --}}

        @if($errors->any())

            <div
                class="rounded-2xl
                       border border-red-100
                       bg-red-50
                       px-5 py-4"
            >

                <div
                    class="flex items-center gap-2
                           text-red-700
                           font-semibold
                           text-sm
                           mb-2"
                >

                    <i class="fa-solid fa-circle-exclamation"></i>

                    Terjadi kesalahan

                </div>


                <ul
                    class="list-disc
                           pl-5
                           text-sm
                           text-red-600
                           space-y-1"
                >

                    @foreach($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif


        {{-- =====================================================
             DEVICE KOSONG
        ====================================================== --}}

        @if($devices->isEmpty())

            <div
                class="bg-white
                       rounded-3xl
                       border border-gray-100
                       shadow-sm
                       p-12
                       text-center"
            >

                <div
                    class="mx-auto
                           w-16 h-16
                           rounded-2xl
                           bg-gray-50
                           flex items-center justify-center"
                >

                    <i
                        class="fa-solid fa-tv
                               text-gray-300
                               text-2xl"
                    ></i>

                </div>


                <h2
                    class="mt-5
                           text-lg
                           font-bold
                           text-gray-800"
                >

                    Belum ada perangkat TV

                </h2>


                <p
                    class="mt-2
                           text-sm
                           text-gray-500
                           max-w-md
                           mx-auto"
                >

                    Belum ada perangkat TV yang terdaftar
                    untuk masjid ini.

                </p>

            </div>

        @else


            {{-- =================================================
                 DEVICE SELECTOR BAR
            ================================================== --}}

            <div
                class="bg-white
                       rounded-3xl
                       border border-gray-100
                       shadow-sm
                       p-5"
            >

                <div
                    class="flex items-center
                           justify-between
                           gap-4
                           flex-wrap"
                >

                    <div>

                        <p
                            class="text-xs
                                   font-semibold
                                   text-gray-400
                                   uppercase
                                   tracking-wider"
                        >
                            Perangkat Aktif
                        </p>


                        <h2
                            id="activeDeviceName"
                            class="text-lg
                                   font-bold
                                   text-gray-900
                                   mt-1"
                        >

                            {{ $selectedDevice?->nama ?? 'Tidak ada perangkat' }}


                            @if($selectedDevice?->isOnline())

                                <span
                                    id="deviceOnlineBadge"
                                    class="inline-flex
                                           items-center
                                           gap-1
                                           px-2.5
                                           py-0.5
                                           rounded-full
                                           bg-emerald-50
                                           text-emerald-700
                                           text-xs
                                           font-semibold
                                           ml-2"
                                >

                                    <span
                                        class="w-1.5
                                               h-1.5
                                               rounded-full
                                               bg-emerald-500"
                                    ></span>

                                    Online

                                </span>

                            @endif

                        </h2>

                    </div>


                    @if($devices->count() > 1)

                        <div>

                            <select
                                id="deviceSelector"
                                class="min-w-[220px]
                                       rounded-xl
                                       border-gray-200
                                       text-sm
                                       font-medium
                                       text-gray-700
                                       focus:border-emerald-500
                                       focus:ring-emerald-500"
                            >

                                @foreach($devices as $device)

                                    <option
                                        value="{{ $device->device_code }}"
                                        data-name="{{ $device->nama }}"
                                        {{ $selectedDevice?->id === $device->id ? 'selected' : '' }}
                                    >

                                        {{ $device->nama }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                    @endif

                </div>

            </div>


            {{-- =================================================
                 MAIN GRID
            ================================================== --}}

            <div
                class="grid
                       grid-cols-1
                       xl:grid-cols-[minmax(0,1fr)_380px]
                       gap-6
                       items-start"
            >


                {{-- =================================================
                     KOLOM KIRI
                ================================================== --}}

                <div class="space-y-6 min-w-0">


                    {{-- =================================================
                         PILIH TEMA (LAYOUT + WARNA + FONT)
                    ================================================== --}}

                    <div
                        class="bg-white
                               rounded-3xl
                               border border-gray-100
                               shadow-sm
                               p-6"
                    >

                        <div class="mb-4">

                            <h3 class="font-bold text-gray-900">
                                Pilih Tema Tampilan
                            </h3>

                            <p class="text-xs text-gray-500 mt-1">
                                Cukup pilih satu tema. Layout, warna, dan font
                                akan berubah sekaligus.
                            </p>

                        </div>


                        <div
                            id="themeOptions"
                            class="grid grid-cols-1 md:grid-cols-2 gap-4"
                        >

                            @foreach ($tvThemes as $key => $theme)

                                @php
                                    $p = $theme['preview'];
                                    $isSidebar = $theme['layout'] === 'sidebar_left';
                                @endphp

                                <label class="cursor-pointer block relative">

                                    <input
                                        type="radio"
                                        name="theme"
                                        value="{{ $key }}"
                                        class="peer sr-only"
                                        {{ $themeKey === $key ? 'checked' : '' }}
                                    >

                                    <div
                                        class="theme-card
                                               rounded-2xl
                                               border-2 border-gray-100
                                               bg-gray-50
                                               p-3
                                               transition
                                               peer-checked:border-emerald-600
                                               peer-checked:bg-emerald-50
                                               peer-checked:shadow-md"
                                    >

                                        {{-- PRATINJAU MINI TV (16:9) --}}

                                        <div
                                            class="rounded-xl overflow-hidden mb-3 flex flex-col"
                                            style="aspect-ratio:16/9; background: {{ $p['background'] }};"
                                        >

                                            {{-- header --}}
                                            <div
                                                style="height:18%; background: {{ $p['header'] }};"
                                                class="flex items-center gap-1 px-2"
                                            >
                                                <div style="width:16%; height:60%; background: {{ $p['accent'] }}; border-radius:3px;"></div>
                                                <div style="width:28%; height:30%; background: {{ $p['card'] }}; opacity:.85; border-radius:3px;"></div>
                                            </div>

                                            @if ($isSidebar)

                                                <div class="flex flex-1 min-h-0">

                                                    <div
                                                        style="width:24%; background: {{ $p['panel'] }};"
                                                        class="p-1 flex flex-col gap-1"
                                                    >
                                                        @for ($i = 0; $i < 5; $i++)
                                                            <div
                                                                style="flex:1; border-radius:3px; background: {{ $i === 1 ? $p['accent'] : $p['card'] }};"
                                                            ></div>
                                                        @endfor
                                                    </div>

                                                    <div class="flex-1 p-2">
                                                        <div style="width:100%; height:100%; border-radius:4px; background: rgba(255,255,255,.12);"></div>
                                                    </div>

                                                </div>

                                                <div style="height:12%; background: {{ $p['header'] }};"></div>

                                            @else

                                                <div class="flex-1 p-2 min-h-0">
                                                    <div style="width:100%; height:100%; border-radius:4px; background: rgba(255,255,255,.12);"></div>
                                                </div>

                                                <div
                                                    style="height:24%; background: {{ $p['panel'] }};"
                                                    class="flex gap-1 p-1"
                                                >
                                                    @for ($i = 0; $i < 7; $i++)
                                                        <div
                                                            style="flex:1; border-radius:3px; background: {{ $i === 3 ? $p['accent'] : $p['card'] }};"
                                                        ></div>
                                                    @endfor
                                                </div>

                                                <div style="height:12%; background: {{ $p['header'] }};"></div>

                                            @endif

                                        </div>


                                        <span class="text-sm font-bold text-gray-900 block">
                                            {{ $theme['name'] }}
                                        </span>

                                        <span class="text-xs text-gray-500 block mt-0.5">
                                            {{ $theme['description'] }}
                                        </span>

                                        <div class="flex flex-wrap gap-1.5 mt-2">

                                            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-white border border-gray-200 text-gray-600">
                                                {{ $isSidebar ? 'Sidebar Kiri' : 'Bottom Bar' }}
                                            </span>

                                            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-white border border-gray-200 text-gray-600">
                                                {{ $theme['font'] }}
                                            </span>

                                        </div>

                                    </div>

                                    {{-- centang saat dipilih --}}
                                    <span
                                        class="hidden peer-checked:flex
                                               absolute top-5 right-5
                                               w-6 h-6 rounded-full
                                               bg-emerald-600 text-white
                                               items-center justify-center
                                               text-xs shadow"
                                    >
                                        <i class="fa-solid fa-check"></i>
                                    </span>

                                </label>

                            @endforeach

                        </div>

                    </div>


                </div>


                {{-- =================================================
                     KOLOM KANAN
                ================================================== --}}

                <div class="space-y-6 min-w-0">


                    {{-- =================================================
                         KONTEN YANG DITAMPILKAN
                    ================================================== --}}

                    <div
                        class="bg-white
                               rounded-3xl
                               border border-gray-100
                               shadow-sm
                               p-6"
                    >

                        <h3 class="font-bold text-gray-900">
                            Konten yang Ditampilkan
                        </h3>

                        <p class="text-xs text-gray-500 mt-1 mb-4">
                            Pilih modul mana yang akan ditampilkan di TV.
                        </p>


                        <div class="space-y-3">


                            {{-- JAM DIGITAL & TANGGAL --}}

                            <label
                                class="flex
                                       items-center
                                       justify-between
                                       p-3
                                       rounded-2xl
                                       border border-gray-100
                                       bg-gray-50/50
                                       cursor-pointer"
                            >

                                <div class="flex items-center gap-3">

                                    <div
                                        class="w-8 h-8
                                               rounded-xl
                                               bg-emerald-50
                                               text-emerald-700
                                               flex
                                               items-center
                                               justify-center
                                               text-xs"
                                    >

                                        <i class="fa-solid fa-clock"></i>

                                    </div>


                                    <div>

                                        <p
                                            class="text-xs
                                                   font-bold
                                                   text-gray-900"
                                        >

                                            Jam Digital & Tanggal

                                        </p>

                                        <p class="text-[10px] text-gray-400">

                                            Selalu terlihat

                                        </p>

                                    </div>

                                </div>


                                <input
                                    type="checkbox"
                                    checked
                                    disabled
                                    class="rounded
                                           border-gray-300
                                           text-emerald-600
                                           focus:ring-emerald-500
                                           w-4
                                           h-4"
                                >

                            </label>


                            {{-- JADWAL SHOLAT --}}

                            <label
                                class="flex
                                       items-center
                                       justify-between
                                       p-3
                                       rounded-2xl
                                       border border-gray-100
                                       hover:bg-gray-50
                                       cursor-pointer
                                       transition"
                            >

                                <div class="flex items-center gap-3">

                                    <div
                                        class="w-8 h-8
                                               rounded-xl
                                               bg-emerald-50
                                               text-emerald-700
                                               flex
                                               items-center
                                               justify-center
                                               text-xs"
                                    >

                                        <i class="fa-solid fa-calendar-days"></i>

                                    </div>


                                    <div>

                                        <p
                                            class="text-xs
                                                   font-bold
                                                   text-gray-900"
                                        >

                                            Jadwal Sholat

                                        </p>

                                        <p class="text-[10px] text-gray-400">

                                            5 waktu sholat + syuruq

                                        </p>

                                    </div>

                                </div>


                                <input
                                    type="checkbox"
                                    name="modules[]"
                                    value="jadwal_sholat"
                                    {{ in_array('jadwal_sholat', $selectedModules) ? 'checked' : '' }}
                                    class="rounded
                                           border-gray-300
                                           text-emerald-600
                                           focus:ring-emerald-500
                                           w-4
                                           h-4"
                                >

                            </label>


                            {{-- POSTER --}}

                            <label
                                class="flex
                                       items-center
                                       justify-between
                                       p-3
                                       rounded-2xl
                                       border border-gray-100
                                       hover:bg-gray-50
                                       cursor-pointer
                                       transition"
                            >

                                <div class="flex items-center gap-3">

                                    <div
                                        class="w-8 h-8
                                               rounded-xl
                                               bg-emerald-50
                                               text-emerald-700
                                               flex
                                               items-center
                                               justify-center
                                               text-xs"
                                    >

                                        <i class="fa-solid fa-images"></i>

                                    </div>


                                    <div>

                                        <p
                                            class="text-xs
                                                   font-bold
                                                   text-gray-900"
                                        >

                                            Poster / Tampilan Slide

                                        </p>

                                        <p class="text-[10px] text-gray-400">

                                            Tampilkan gambar unggahan

                                        </p>

                                    </div>

                                </div>


                                <input
                                    type="checkbox"
                                    name="modules[]"
                                    value="poster"
                                    {{ in_array('poster', $selectedModules) ? 'checked' : '' }}
                                    class="rounded
                                           border-gray-300
                                           text-emerald-600
                                           focus:ring-emerald-500
                                           w-4
                                           h-4"
                                >

                            </label>


                            {{-- TEKS BERJALAN --}}

                            <label
                                class="flex
                                       items-center
                                       justify-between
                                       p-3
                                       rounded-2xl
                                       border border-gray-100
                                       hover:bg-gray-50
                                       cursor-pointer
                                       transition"
                            >

                                <div class="flex items-center gap-3">

                                    <div
                                        class="w-8 h-8
                                               rounded-xl
                                               bg-emerald-50
                                               text-emerald-700
                                               flex
                                               items-center
                                               justify-center
                                               text-xs"
                                    >

                                        <i class="fa-solid fa-text-width"></i>

                                    </div>


                                    <div>

                                        <p
                                            class="text-xs
                                                   font-bold
                                                   text-gray-900"
                                        >

                                            Teks Berjalan

                                        </p>

                                        <p class="text-[10px] text-gray-400">

                                            Pita teks di bagian bawah

                                        </p>

                                    </div>

                                </div>


                                <input
                                    type="checkbox"
                                    name="modules[]"
                                    value="running_text"
                                    {{ in_array('running_text', $selectedModules) ? 'checked' : '' }}
                                    class="rounded
                                           border-gray-300
                                           text-emerald-600
                                           focus:ring-emerald-500
                                           w-4
                                           h-4"
                                >

                            </label>


                        </div>

                    </div>

                </div>

            </div>

        @endif

    </form>

</div>


{{-- =============================================================
     PAGE-SCOPED STYLE
============================================================== --}}

<style>

    /*
    |--------------------------------------------------------------------------
    | ROOT
    |--------------------------------------------------------------------------
    |
    | Jangan memberikan height tetap kepada halaman Kelola TV.
    | Biarkan tinggi mengikuti seluruh isi halaman.
    |
    */

    #kelolaTvPage {
        width: 100%;
        min-height: 0 !important;
        height: auto !important;
        max-height: none !important;
        overflow: visible !important;
        position: relative;
    }


    #kelolaTvPage,
    #kelolaTvPage *,
    #kelolaTvPage form {
        box-sizing: border-box;
    }


    #kelolaTvPage form {
        width: 100%;
        height: auto !important;
        min-height: 0 !important;
        max-height: none !important;
        overflow: visible !important;
    }


    /*
    |--------------------------------------------------------------------------
    | MAIN GRID
    |--------------------------------------------------------------------------
    */

    #kelolaTvPage .grid {
        min-height: 0;
    }


    #kelolaTvPage .space-y-6 {
        min-height: 0;
    }


    /*
    |--------------------------------------------------------------------------
    | KARTU TEMA
    |--------------------------------------------------------------------------
    */

    .theme-card {
        user-select: none;
        position: relative;
    }


    .theme-card:hover {
        transform: translateY(-1px);
    }


    /*
    |--------------------------------------------------------------------------
    | PASTIKAN LABEL TIDAK MEMOTONG ISI
    |--------------------------------------------------------------------------
    */

    #themeOptions label {
        display: block;
        min-width: 0;
        height: auto;
    }


    /*
    |--------------------------------------------------------------------------
    | SCROLLBAR
    |--------------------------------------------------------------------------
    |
    | Tidak membuat Kelola TV sendiri menjadi scroll container.
    |
    */

    #kelolaTvPage::-webkit-scrollbar {
        width: 8px;
    }


    #kelolaTvPage::-webkit-scrollbar-thumb {
        border-radius: 999px;
        background: rgba(107, 114, 128, 0.35);
    }


    #kelolaTvPage::-webkit-scrollbar-track {
        background: transparent;
    }

</style>


<script>

document.addEventListener('DOMContentLoaded', function () {


    /*
    |--------------------------------------------------------------------------
    | REFRESH PAGE
    |--------------------------------------------------------------------------
    */

    const refreshButton =
        document.getElementById('refreshPage');


    if (refreshButton) {

        refreshButton.addEventListener(
            'click',
            function () {

                window.location.reload();

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | DEVICE SELECTOR
    |--------------------------------------------------------------------------
    */

    const deviceSelector =
        document.getElementById('deviceSelector');


    const deviceCodeInput =
        document.getElementById('deviceCodeInput');


    if (deviceSelector) {

        deviceSelector.addEventListener(
            'change',
            function () {

                const deviceCode =
                    this.value;


                if (deviceCodeInput) {

                    deviceCodeInput.value =
                        deviceCode;

                }


                const currentUrl =
                    new URL(
                        window.location.href
                    );


                currentUrl.searchParams.set(
                    'device',
                    deviceCode
                );


                window.location.href =
                    currentUrl.toString();

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | FORM SUBMIT PROTECTION
    |--------------------------------------------------------------------------
    */

    const kelolaTvForm =
        document.getElementById(
            'kelolaTvForm'
        );


    if (kelolaTvForm) {

        kelolaTvForm.addEventListener(
            'submit',
            function () {

                const submitButton =
                    document.getElementById(
                        'saveThemeButton'
                    );


                if (!submitButton) {
                    return;
                }


                submitButton.disabled =
                    true;


                submitButton.classList.add(
                    'opacity-70',
                    'cursor-not-allowed'
                );


                const originalText =
                    submitButton.innerHTML;


                submitButton.innerHTML = `
                    <i class="fa-solid fa-spinner fa-spin"></i>
                    Menyimpan...
                `;


                setTimeout(
                    function () {

                        if (
                            document.body.contains(
                                submitButton
                            )
                        ) {

                            submitButton.disabled =
                                false;


                            submitButton.classList.remove(
                                'opacity-70',
                                'cursor-not-allowed'
                            );


                            submitButton.innerHTML =
                                originalText;

                        }

                    },
                    10000
                );

            }
        );

    }

});

</script>

@endsection