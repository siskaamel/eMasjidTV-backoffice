@extends('Admin.layouts.app')

@section('title', 'Waktu Sholat')

@section('content')

<div class="space-y-6">

    {{-- =========================================================
        HEADER
    ========================================================== --}}

    <div>

        <h1 class="text-2xl font-bold text-gray-800">
            Waktu Sholat
        </h1>



        <p class="mt-1 text-sm text-gray-500">
            Atur sumber jadwal sholat serta durasi Adzan, Iqomah,
            dan Mode Sholat untuk setiap waktu sholat.
        </p>

    </div>


    {{-- =========================================================
        SUCCESS
    ========================================================== --}}

    @if(session('success'))

        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">

            {{ session('success') }}

        </div>

    @endif


    {{-- =========================================================
        ERROR
    ========================================================== --}}

    @if($errors->any())

        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">

            <div class="font-semibold mb-1">
                Terdapat kesalahan:
            </div>

            <ul class="list-disc list-inside space-y-1">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- =========================================================
        FORM
    ========================================================== --}}

    <form
        action="{{ route('admin.settings.waktu-sholat.update') }}"
        method="POST"
        class="space-y-6"
    >

        @csrf
        @method('PUT')


        {{-- =========================================================
            1. JENIS JADWAL SHOLAT
        ========================================================== --}}

        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">

            <style>

                label:has(input[name="type_jadwal_sholat"]:checked) > div {
                    border-color: rgb(16 185 129);
                    background-color: rgb(236 253 245);
                }

                label:has(input[name="type_jadwal_sholat"]:checked) .radio-indicator {
                    border-color: rgb(16 185 129);
                }

                label:has(input[name="type_jadwal_sholat"]:checked) .radio-dot {
                    opacity: 1;
                }

            </style>


            <div class="border-b border-gray-100 px-6 py-5">

                <div class="flex items-center gap-3">

                    {{-- Ikon --}}

                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.8"
                        >

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 3v18M3 12h18"
                            />

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M5.64 5.64l12.72 12.72M18.36 5.64L5.64 18.36"
                            />

                        </svg>

                    </div>


                    {{-- Judul --}}

                    <div>

                        <h2 class="text-base font-semibold text-gray-800">
                            Jenis Jadwal Sholat
                        </h2>

                        <p class="text-sm text-gray-500">
                            Pilih sumber perhitungan jadwal sholat yang digunakan oleh masjid.
                        </p>

                    </div>

                </div>

            </div>


            <div class="px-6 py-6">

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                    {{-- =================================================
                        NASIONAL
                    ================================================== --}}

                    <label class="cursor-pointer">

                        <input
                            type="radio"
                            name="type_jadwal_sholat"
                            value="nasional"
                            class="peer sr-only"
                            {{ old('type_jadwal_sholat', $masjid->type_jadwal_sholat ?? 'nasional') === 'nasional' ? 'checked' : '' }}
                        >

                        <div
                            class="rounded-2xl border-2 border-gray-200 p-5 transition
                                   hover:border-emerald-300"
                        >

                            <div class="flex items-start gap-4">

                                <div
                                    class="radio-indicator mt-1 flex h-5 w-5 shrink-0 items-center justify-center
                                           rounded-full border-2 border-gray-300"
                                >

                                    <div
                                        class="radio-dot h-2.5 w-2.5 rounded-full
                                               bg-emerald-500 opacity-0 transition-opacity"
                                    ></div>

                                </div>


                                <div>

                                    <h3 class="font-semibold text-gray-800">
                                        Nasional
                                    </h3>

                                    <p class="mt-1 text-sm leading-relaxed text-gray-500">
                                        Menggunakan jadwal sholat nasional dari Kementerian Agama.
                                    </p>

                                </div>

                            </div>

                        </div>

                    </label>


                    {{-- =================================================
                        MUHAMMADIYAH
                    ================================================== --}}

                    <label class="cursor-pointer">

                        <input
                            type="radio"
                            name="type_jadwal_sholat"
                            value="muhammadiyah"
                            class="peer sr-only"
                            {{ old('type_jadwal_sholat', $masjid->type_jadwal_sholat ?? 'nasional') === 'muhammadiyah' ? 'checked' : '' }}
                        >

                        <div
                            class="rounded-2xl border-2 border-gray-200 p-5 transition
                                   hover:border-emerald-300"
                        >

                            <div class="flex items-start gap-4">

                                <div
                                    class="radio-indicator mt-1 flex h-5 w-5 shrink-0 items-center justify-center
                                           rounded-full border-2 border-gray-300"
                                >

                                    <div
                                        class="radio-dot h-2.5 w-2.5 rounded-full
                                               bg-emerald-500 opacity-0 transition-opacity"
                                    ></div>

                                </div>


                                <div>

                                    <h3 class="font-semibold text-gray-800">
                                        Muhammadiyah
                                    </h3>

                                    <p class="mt-1 text-sm leading-relaxed text-gray-500">
                                        Menggunakan jadwal sholat berdasarkan perhitungan Muhammadiyah.
                                    </p>

                                </div>

                            </div>

                        </div>

                    </label>

                </div>


                @error('type_jadwal_sholat')

                    <p class="mt-3 text-xs text-red-600">
                        {{ $message }}
                    </p>

                @enderror

            </div>

        </div>


        {{-- =========================================================
            2. ALUR WAKTU SHOLAT
        ========================================================== --}}

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100">

            <div class="px-6 py-5 border-b border-gray-100">

                <h2 class="text-lg font-semibold text-gray-800">
                    Alur Waktu Sholat
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Urutan proses yang digunakan ketika memasuki waktu sholat.
                </p>

            </div>


            <div class="p-6">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                    {{-- =================================================
                        ADZAN
                    ================================================== --}}

                    <div
                        class="rounded-xl border border-gray-200
                               bg-gray-50 p-5"
                    >

                        <div
                            class="w-10 h-10 rounded-xl
                                   bg-emerald-100 text-emerald-600
                                   flex items-center justify-center
                                   mb-3"
                        >

                            <svg
                                class="w-5 h-5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 6v6l4 2"
                                />

                                <circle
                                    cx="12"
                                    cy="12"
                                    r="9"
                                    stroke-width="2"
                                />

                            </svg>

                        </div>


                        <h3 class="font-semibold text-gray-800">
                            Adzan
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Tampilan Adzan setelah masuk waktu sholat.
                        </p>

                    </div>


                    {{-- =================================================
                        IQOMAH
                    ================================================== --}}

                    <div
                        class="rounded-xl border border-gray-200
                               bg-gray-50 p-5"
                    >

                        <div
                            class="w-10 h-10 rounded-xl
                                   bg-emerald-100 text-emerald-600
                                   flex items-center justify-center
                                   mb-3"
                        >

                            <svg
                                class="w-5 h-5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 8v4l3 2"
                                />

                                <circle
                                    cx="12"
                                    cy="12"
                                    r="9"
                                    stroke-width="2"
                                />

                            </svg>

                        </div>


                        <h3 class="font-semibold text-gray-800">
                            Iqomah
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Countdown sebelum memasuki mode sholat.
                        </p>

                    </div>


                    {{-- =================================================
                        MODE SHOLAT
                    ================================================== --}}

                    <div
                        class="rounded-xl border border-gray-200
                               bg-gray-50 p-5"
                    >

                        <div
                            class="w-10 h-10 rounded-xl
                                   bg-emerald-100 text-emerald-600
                                   flex items-center justify-center
                                   mb-3"
                        >

                            <svg
                                class="w-5 h-5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 6v6l4 2"
                                />

                                <circle
                                    cx="12"
                                    cy="12"
                                    r="9"
                                    stroke-width="2"
                                />

                            </svg>

                        </div>


                        <h3 class="font-semibold text-gray-800">
                            Mode Sholat
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Tampilan khusus ketika sedang berlangsung sholat.
                        </p>

                    </div>

                </div>

            </div>

        </div>


        {{-- =========================================================
            3. DURASI SETIAP WAKTU SHOLAT
        ========================================================== --}}

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100">

            <div class="px-6 py-5 border-b border-gray-100">

                <h2 class="text-lg font-semibold text-gray-800">
                    Durasi Setiap Waktu Sholat
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Atur durasi Adzan, Iqomah, dan Mode Sholat.
                    Durasi menggunakan satuan menit.
                </p>

            </div>


            <div class="p-6">

                {{-- =================================================
                    DESKTOP TABLE
                ================================================== --}}

                <div id="desktop-prayer-settings" class="hidden md:block overflow-x-auto">

                    <table class="w-full">

                        <thead>

                            <tr class="border-b border-gray-200">

                                <th
                                    class="text-left py-4 px-4
                                           text-xs font-semibold
                                           text-gray-500 uppercase"
                                >
                                    Waktu Sholat
                                </th>

                                <th
                                    class="text-left py-4 px-4
                                           text-xs font-semibold
                                           text-gray-500 uppercase"
                                >
                                    Durasi Adzan
                                </th>

                                <th
                                    class="text-left py-4 px-4
                                           text-xs font-semibold
                                           text-gray-500 uppercase"
                                >
                                    Durasi Iqomah
                                </th>

                                <th
                                    class="text-left py-4 px-4
                                           text-xs font-semibold
                                           text-gray-500 uppercase"
                                >
                                    Durasi Mode Sholat
                                </th>

                            </tr>

                        </thead>


                        <tbody class="divide-y divide-gray-100">

                            @foreach($prayers as $prayer => $label)

                                @php
                                    $setting = $settings[$prayer] ?? null;
                                @endphp

                                <tr>

                                    {{-- Nama sholat --}}

                                    <td class="py-4 px-4">

                                        <div class="font-semibold text-gray-800">
                                            {{ $label }}
                                        </div>

                                        <div class="text-xs text-gray-500 mt-1">
                                            Pengaturan waktu {{ $label }}
                                        </div>

                                    </td>


                                    {{-- Adzan --}}

                                    <td class="py-4 px-4">

                                        <div class="flex items-center gap-2">

                                            <input
                                                type="number"
                                                name="settings[{{ $prayer }}][adzan_duration]"
                                                value="{{ old(
                                                    "settings.$prayer.adzan_duration",
                                                    $setting->adzan_duration ?? 3
                                                ) }}"
                                                min="1"
                                                max="60"
                                                required
                                                class="w-28 rounded-xl border border-gray-300
                                                       px-3 py-2.5 text-sm
                                                       focus:border-emerald-500
                                                       focus:ring-2 focus:ring-emerald-100
                                                       outline-none"
                                            >

                                            <span class="text-sm text-gray-500">
                                                menit
                                            </span>

                                        </div>

                                    </td>


                                    {{-- Iqomah --}}

                                    <td class="py-4 px-4">

                                        <div class="flex items-center gap-2">

                                            <input
                                                type="number"
                                                name="settings[{{ $prayer }}][iqomah_duration]"
                                                value="{{ old(
                                                    "settings.$prayer.iqomah_duration",
                                                    $setting->iqomah_duration ?? 10
                                                ) }}"
                                                min="1"
                                                max="60"
                                                required
                                                class="w-28 rounded-xl border border-gray-300
                                                       px-3 py-2.5 text-sm
                                                       focus:border-emerald-500
                                                       focus:ring-2 focus:ring-emerald-100
                                                       outline-none"
                                            >

                                            <span class="text-sm text-gray-500">
                                                menit
                                            </span>

                                        </div>

                                    </td>


                                    {{-- Mode Sholat --}}

                                    <td class="py-4 px-4">

                                        <div class="flex items-center gap-2">

                                            <input
                                                type="number"
                                                name="settings[{{ $prayer }}][prayer_mode_duration]"
                                                value="{{ old(
                                                    "settings.$prayer.prayer_mode_duration",
                                                    $setting->prayer_mode_duration ?? 30
                                                ) }}"
                                                min="1"
                                                max="180"
                                                required
                                                class="w-28 rounded-xl border border-gray-300
                                                       px-3 py-2.5 text-sm
                                                       focus:border-emerald-500
                                                       focus:ring-2 focus:ring-emerald-100
                                                       outline-none"
                                            >

                                            <span class="text-sm text-gray-500">
                                                menit
                                            </span>

                                        </div>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>


                {{-- =================================================
                    MOBILE CARDS
                ================================================== --}}

                <div id="mobile-prayer-settings" class="md:hidden space-y-5">

                    @foreach($prayers as $prayer => $label)

                        @php
                            $setting = $settings[$prayer] ?? null;
                        @endphp

                        <div
                            class="rounded-xl border border-gray-200
                                   p-5"
                        >

                            <h3 class="font-semibold text-gray-800 mb-5">
                                {{ $label }}
                            </h3>


                            <div class="space-y-4">

                                {{-- Adzan --}}

                                <div>

                                    <label
                                        class="block text-sm font-medium
                                               text-gray-700 mb-2"
                                    >
                                        Durasi Adzan
                                    </label>

                                    <div class="flex items-center gap-2">

                                        <input
                                            type="number"
                                            name="settings[{{ $prayer }}][adzan_duration]"
                                            value="{{ old(
                                                "settings.$prayer.adzan_duration",
                                                $setting->adzan_duration ?? 3
                                            ) }}"
                                            min="1"
                                            max="60"
                                            required
                                            class="flex-1 rounded-xl border border-gray-300
                                                   px-3 py-2.5 text-sm
                                                   focus:border-emerald-500
                                                   focus:ring-2 focus:ring-emerald-100
                                                   outline-none"
                                        >

                                        <span class="text-sm text-gray-500">
                                            menit
                                        </span>

                                    </div>

                                </div>


                                {{-- Iqomah --}}

                                <div>

                                    <label
                                        class="block text-sm font-medium
                                               text-gray-700 mb-2"
                                    >
                                        Durasi Iqomah
                                    </label>

                                    <div class="flex items-center gap-2">

                                        <input
                                            type="number"
                                            name="settings[{{ $prayer }}][iqomah_duration]"
                                            value="{{ old(
                                                "settings.$prayer.iqomah_duration",
                                                $setting->iqomah_duration ?? 10
                                            ) }}"
                                            min="1"
                                            max="60"
                                            required
                                            class="flex-1 rounded-xl border border-gray-300
                                                   px-3 py-2.5 text-sm
                                                   focus:border-emerald-500
                                                   focus:ring-2 focus:ring-emerald-100
                                                   outline-none"
                                        >

                                        <span class="text-sm text-gray-500">
                                            menit
                                        </span>

                                    </div>

                                </div>


                                {{-- Mode Sholat --}}

                                <div>

                                    <label
                                        class="block text-sm font-medium
                                               text-gray-700 mb-2"
                                    >
                                        Durasi Mode Sholat
                                    </label>

                                    <div class="flex items-center gap-2">

                                        <input
                                            type="number"
                                            name="settings[{{ $prayer }}][prayer_mode_duration]"
                                            value="{{ old(
                                                "settings.$prayer.prayer_mode_duration",
                                                $setting->prayer_mode_duration ?? 30
                                            ) }}"
                                            min="1"
                                            max="180"
                                            required
                                            class="flex-1 rounded-xl border border-gray-300
                                                   px-3 py-2.5 text-sm
                                                   focus:border-emerald-500
                                                   focus:ring-2 focus:ring-emerald-100
                                                   outline-none"
                                        >

                                        <span class="text-sm text-gray-500">
                                            menit
                                        </span>

                                    </div>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>


        {{-- =========================================================
            BUTTON SIMPAN
        ========================================================== --}}

        <div class="flex justify-end">

            <button
                type="submit"
                class="inline-flex items-center justify-center
                       px-6 py-3 rounded-xl
                       bg-emerald-600 text-white
                       text-sm font-semibold
                       hover:bg-emerald-700
                       focus:outline-none focus:ring-2
                       focus:ring-emerald-300
                       transition shadow-sm"
            >

                <svg
                    class="w-4 h-4 mr-2"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M5 13l4 4L19 7"
                    />

                </svg>

                Simpan Perubahan

            </button>

        </div>

        </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const desktop = document.getElementById('desktop-prayer-settings');
    const mobile = document.getElementById('mobile-prayer-settings');

    const mediaQuery = window.matchMedia('(min-width: 768px)');

    function updatePrayerInputs() {

        const isDesktop = mediaQuery.matches;

        desktop.querySelectorAll('input').forEach(function (input) {
            input.disabled = !isDesktop;
        });

        mobile.querySelectorAll('input').forEach(function (input) {
            input.disabled = isDesktop;
        });

    }

    updatePrayerInputs();

    mediaQuery.addEventListener('change', updatePrayerInputs);

});
</script>

@endsection