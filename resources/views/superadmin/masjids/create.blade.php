@extends('superadmin.layouts.app')

@section('title', 'Tambah Masjid')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div>
        <a href="{{ route('superadmin.masjids.index') }}"
           class="inline-flex items-center gap-2
                  text-sm text-gray-600
                  hover:text-emerald-700
                  mb-3 transition">

            <i class="fa-solid fa-arrow-left"></i>
            Kembali

        </a>

        <h1 class="text-2xl font-bold text-gray-800">
            Tambah Masjid
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Daftarkan masjid baru beserta admin dan perangkat TV.
        </p>
    </div>


    {{-- ERROR --}}
    @if ($errors->any())

        <div class="bg-red-50 border border-red-200
                    rounded-xl p-4">

            <div class="flex gap-3">

                <i class="fa-solid fa-circle-exclamation
                          text-red-500 mt-0.5">
                </i>

                <div>

                    <p class="text-sm font-semibold text-red-700">
                        Terdapat kesalahan
                    </p>

                    <ul class="mt-1 text-xs text-red-600
                               list-disc list-inside">

                        @foreach ($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            </div>

        </div>

    @endif


    <form action="{{ route('superadmin.masjids.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6">

        @csrf


        {{-- ========================================================= --}}
        {{-- IDENTITAS MASJID --}}
        {{-- ========================================================= --}}

        <div class="bg-white rounded-xl
                    border border-gray-200
                    shadow-sm overflow-hidden">

            <div class="px-5 py-4
                        border-b border-gray-100">

                <h2 class="text-sm font-semibold text-gray-800">
                    Identitas Masjid
                </h2>

                <p class="text-xs text-gray-500 mt-1">
                    Informasi yang akan digunakan pada tampilan TV.
                </p>

            </div>


            <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- Nama --}}
                <div class="md:col-span-2">

                    <label
                        class="block text-sm font-medium
                               text-gray-700 mb-1.5"
                    >
                        Nama Masjid
                    </label>

                    <input
                        type="text"
                        name="nama"
                        value="{{ old('nama') }}"
                        required
                        placeholder="Contoh: Masjid Al-Hikmah"
                        class="w-full rounded-lg
                               border border-gray-300
                               bg-white
                               px-3 py-2.5
                               text-sm text-gray-800
                               placeholder:text-gray-400
                               outline-none
                               focus:border-emerald-500
                               focus:ring-2
                               focus:ring-emerald-100
                               transition"
                    >

                </div>


                {{-- Alamat --}}
                <div class="md:col-span-2">

                    <label
                        class="block text-sm font-medium
                               text-gray-700 mb-1.5"
                    >
                        Alamat
                    </label>

                    <textarea
                        name="alamat"
                        rows="3"
                        required
                        placeholder="Alamat lengkap masjid"
                        class="w-full rounded-lg
                               border border-gray-300
                               bg-white
                               px-3 py-2.5
                               text-sm text-gray-800
                               placeholder:text-gray-400
                               outline-none
                               resize-none
                               focus:border-emerald-500
                               focus:ring-2
                               focus:ring-emerald-100
                               transition"
                    >{{ old('alamat') }}</textarea>

                </div>


                {{-- Latitude --}}
                <div>

                    <label
                        class="block text-sm font-medium
                               text-gray-700 mb-1.5"
                    >
                        Latitude
                    </label>

                    <input
                        type="number"
                        name="latitude"
                        value="{{ old('latitude') }}"
                        step="any"
                        required
                        placeholder="-7.123456"
                        class="w-full rounded-lg
                               border border-gray-300
                               bg-white
                               px-3 py-2.5
                               text-sm text-gray-800
                               placeholder:text-gray-400
                               outline-none
                               focus:border-emerald-500
                               focus:ring-2
                               focus:ring-emerald-100
                               transition"
                    >

                </div>


                {{-- Longitude --}}
                <div>

                    <label
                        class="block text-sm font-medium
                               text-gray-700 mb-1.5"
                    >
                        Longitude
                    </label>

                    <input
                        type="number"
                        name="longitude"
                        value="{{ old('longitude') }}"
                        step="any"
                        required
                        placeholder="110.123456"
                        class="w-full rounded-lg
                               border border-gray-300
                               bg-white
                               px-3 py-2.5
                               text-sm text-gray-800
                               placeholder:text-gray-400
                               outline-none
                               focus:border-emerald-500
                               focus:ring-2
                               focus:ring-emerald-100
                               transition"
                    >

                </div>


                {{-- Timezone --}}
                <div>

                    <label
                        class="block text-sm font-medium
                               text-gray-700 mb-1.5"
                    >
                        Zona Waktu
                    </label>

                    <select
                        name="timezone"
                        required
                        class="w-full rounded-lg
                               border border-gray-300
                               bg-white
                               px-3 py-2.5
                               text-sm text-gray-800
                               outline-none
                               focus:border-emerald-500
                               focus:ring-2
                               focus:ring-emerald-100
                               transition"
                    >

                        <option
                            value="Asia/Jakarta"
                            {{ old('timezone', 'Asia/Jakarta') === 'Asia/Jakarta' ? 'selected' : '' }}
                        >
                            WIB — Asia/Jakarta
                        </option>

                        <option
                            value="Asia/Makassar"
                            {{ old('timezone') === 'Asia/Makassar' ? 'selected' : '' }}
                        >
                            WITA — Asia/Makassar
                        </option>

                        <option
                            value="Asia/Jayapura"
                            {{ old('timezone') === 'Asia/Jayapura' ? 'selected' : '' }}
                        >
                            WIT — Asia/Jayapura
                        </option>

                    </select>

                </div>


                {{-- Logo --}}
                <div>

                    <label
                        class="block text-sm font-medium
                               text-gray-700 mb-1.5"
                    >
                        Logo Masjid
                    </label>

                    <input
                        type="file"
                        name="logo"
                        accept="image/*"
                        class="w-full
                               rounded-lg
                               border border-gray-300
                               bg-white
                               text-sm text-gray-700
                               file:mr-3
                               file:py-2
                               file:px-3
                               file:rounded-lg
                               file:border-0
                               file:text-xs
                               file:font-medium
                               file:bg-emerald-50
                               file:text-emerald-700
                               hover:file:bg-emerald-100
                               transition"
                    >

                    <p class="text-xs text-gray-400 mt-1.5">
                        Maksimal 2 MB.
                    </p>

                </div>

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- ADMIN MASJID --}}
        {{-- ========================================================= --}}

        <div class="bg-white rounded-xl
                    border border-gray-200
                    shadow-sm overflow-hidden">

            <div class="px-5 py-4
                        border-b border-gray-100">

                <h2 class="text-sm font-semibold text-gray-800">
                    Admin Masjid
                </h2>

                <p class="text-xs text-gray-500 mt-1">
                    Akun yang digunakan pengurus masjid untuk mengelola TV.
                </p>

            </div>


            <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- Nama Admin --}}
                <div>

                    <label
                        class="block text-sm font-medium
                               text-gray-700 mb-1.5"
                    >
                        Nama Admin
                    </label>

                    <input
                        type="text"
                        name="admin_name"
                        value="{{ old('admin_name') }}"
                        required
                        placeholder="Nama pengurus"
                        class="w-full rounded-lg
                               border border-gray-300
                               bg-white
                               px-3 py-2.5
                               text-sm text-gray-800
                               placeholder:text-gray-400
                               outline-none
                               focus:border-emerald-500
                               focus:ring-2
                               focus:ring-emerald-100
                               transition"
                    >

                </div>


                {{-- Email --}}
                <div>

                    <label
                        class="block text-sm font-medium
                               text-gray-700 mb-1.5"
                    >
                        Email
                    </label>

                    <input
                        type="email"
                        name="admin_email"
                        value="{{ old('admin_email') }}"
                        required
                        placeholder="admin@masjid.id"
                        class="w-full rounded-lg
                               border border-gray-300
                               bg-white
                               px-3 py-2.5
                               text-sm text-gray-800
                               placeholder:text-gray-400
                               outline-none
                               focus:border-emerald-500
                               focus:ring-2
                               focus:ring-emerald-100
                               transition"
                    >

                </div>


                {{-- Password --}}
                <div>

                    <label
                        class="block text-sm font-medium
                               text-gray-700 mb-1.5"
                    >
                        Password
                    </label>

                    <input
                        type="password"
                        name="admin_password"
                        required
                        minlength="8"
                        class="w-full rounded-lg
                               border border-gray-300
                               bg-white
                               px-3 py-2.5
                               text-sm text-gray-800
                               outline-none
                               focus:border-emerald-500
                               focus:ring-2
                               focus:ring-emerald-100
                               transition"
                    >

                    <p class="text-xs text-gray-400 mt-1.5">
                        Minimal 8 karakter.
                    </p>

                </div>


                {{-- Konfirmasi Password --}}
                <div>

                    <label
                        class="block text-sm font-medium
                               text-gray-700 mb-1.5"
                    >
                        Konfirmasi Password
                    </label>

                    <input
                        type="password"
                        name="admin_password_confirmation"
                        required
                        class="w-full rounded-lg
                               border border-gray-300
                               bg-white
                               px-3 py-2.5
                               text-sm text-gray-800
                               outline-none
                               focus:border-emerald-500
                               focus:ring-2
                               focus:ring-emerald-100
                               transition"
                    >

                </div>

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- PERANGKAT TV --}}
        {{-- ========================================================= --}}

        <div class="bg-white rounded-xl
                    border border-gray-200
                    shadow-sm overflow-hidden">

            <div class="px-5 py-4
                        border-b border-gray-100">

                <h2 class="text-sm font-semibold text-gray-800">
                    Perangkat TV
                </h2>

                <p class="text-xs text-gray-500 mt-1">
                    Daftarkan perangkat Android TV / Android Set Top Box.
                </p>

            </div>


            <div class="p-5">

                <label
                    class="block text-sm font-medium
                           text-gray-700 mb-1.5"
                >
                    Nama Perangkat
                </label>

                <input
                    type="text"
                    name="device_name"
                    value="{{ old('device_name', 'TV Utama') }}"
                    required
                    placeholder="Contoh: TV Utama"
                    class="w-full rounded-lg
                           border border-gray-300
                           bg-white
                           px-3 py-2.5
                           text-sm text-gray-800
                           placeholder:text-gray-400
                           outline-none
                           focus:border-emerald-500
                           focus:ring-2
                           focus:ring-emerald-100
                           transition"
                >

                <div class="mt-3
                            flex items-start gap-2
                            text-xs text-gray-500">

                    <i class="fa-solid fa-circle-info
                              text-emerald-600 mt-0.5">
                    </i>

                    <p>
                        Device Code akan dibuat otomatis oleh sistem
                        setelah perangkat berhasil didaftarkan.
                    </p>

                </div>

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- ACTION --}}
        {{-- ========================================================= --}}

        <div class="flex items-center
                    justify-end gap-3">

            <a
                href="{{ route('superadmin.masjids.index') }}"
                class="px-4 py-2.5
                       rounded-lg
                       border border-gray-300
                       bg-white
                       text-sm font-medium
                       text-gray-700
                       hover:bg-gray-50
                       transition"
            >
                Batal
            </a>

            <button
                type="submit"
                class="inline-flex items-center
                       gap-2
                       px-5 py-2.5
                       rounded-lg
                       bg-emerald-700
                       text-white
                       text-sm font-medium
                       hover:bg-emerald-800
                       focus:outline-none
                       focus:ring-2
                       focus:ring-emerald-200
                       transition"
            >

                <i class="fa-solid fa-plus"></i>

                Tambahkan Masjid

            </button>

        </div>

    </form>

</div>

@endsection