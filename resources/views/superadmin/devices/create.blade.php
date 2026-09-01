@extends('superadmin.layouts.app')

@section('title', 'Tambah Perangkat')

@section('content')

<div class="max-w-4xl mx-auto space-y-6">

```
{{-- HEADER --}}
<div>
    <a href="{{ route('superadmin.devices.index') }}"
       class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-emerald-700 mb-3">

        <i class="fa-solid fa-arrow-left"></i>
        Kembali

    </a>

    <h1 class="text-2xl font-bold text-gray-800">
        Tambah Perangkat TV
    </h1>

    <p class="text-sm text-gray-500 mt-1">
        Daftarkan perangkat TV yang akan digunakan untuk menampilkan eMasjid TV.
    </p>
</div>


{{-- ERROR VALIDASI --}}
@if ($errors->any())

    <div class="bg-red-50 border border-red-200 rounded-lg p-4">

        <div class="flex gap-3">

            <i class="fa-solid fa-circle-exclamation text-red-500 mt-0.5"></i>

            <div>

                <p class="text-sm font-semibold text-red-700">
                    Terdapat kesalahan
                </p>

                <ul class="mt-1 text-xs text-red-600 list-disc list-inside">

                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>

        </div>

    </div>

@endif


{{-- FORM --}}
<form
    action="{{ route('superadmin.devices.store') }}"
    method="POST"
    class="space-y-6"
>

    @csrf


    {{-- INFORMASI PERANGKAT --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm">

        <div class="px-5 py-4 border-b border-gray-100">

            <h2 class="text-sm font-semibold text-gray-800">
                Informasi Perangkat
            </h2>

            <p class="text-xs text-gray-400 mt-1">
                Informasi dasar perangkat TV yang akan didaftarkan.
            </p>

        </div>


        <div class="p-5 space-y-5">

            {{-- MASJID --}}
            <div>

                <label
                    for="masjid_id"
                    class="block text-xs font-medium text-gray-700 mb-1.5"
                >
                    Masjid
                </label>

                <select
                    id="masjid_id"
                    name="masjid_id"
                    required
                    class="w-full rounded-lg border-gray-300 text-sm
                           focus:border-emerald-500
                           focus:ring-emerald-500"
                >

                    <option value="">
                        -- Pilih Masjid --
                    </option>

                    @foreach ($masjids as $masjid)

                        <option
                            value="{{ $masjid->id }}"
                            {{ old('masjid_id') == $masjid->id ? 'selected' : '' }}
                        >
                            {{ $masjid->nama }}
                        </option>

                    @endforeach

                </select>

                <p class="text-[11px] text-gray-400 mt-1">
                    Perangkat akan terhubung dengan masjid yang dipilih.
                </p>

            </div>


            {{-- NAMA PERANGKAT --}}
            <div>

                <label
                    for="nama"
                    class="block text-xs font-medium text-gray-700 mb-1.5"
                >
                    Nama Perangkat
                </label>

                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="{{ old('nama') }}"
                    required
                    maxlength="255"
                    class="w-full rounded-lg border-gray-300 text-sm
                           focus:border-emerald-500
                           focus:ring-emerald-500"
                    placeholder="Contoh: TV Utama"
                >

                <p class="text-[11px] text-gray-400 mt-1">
                    Gunakan nama yang mudah dikenali, misalnya TV Utama atau TV Aula.
                </p>

            </div>


            {{-- DEVICE CODE --}}
<div class="rounded-lg bg-gray-50 border border-gray-100 p-4">

    <div class="flex gap-3">

        <div class="w-9 h-9 rounded-lg bg-emerald-50
                    flex items-center justify-center shrink-0">

            <i class="fa-solid fa-key text-emerald-600"></i>

        </div>

        <div>

            <p class="text-sm font-medium text-gray-700">
                Device Code
            </p>

            <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                Device Code akan dibuat otomatis oleh sistem
                setelah perangkat berhasil didaftarkan.
            </p>

            <p class="text-[11px] text-gray-400 mt-1">
                Contoh format:
                <code class="px-1.5 py-0.5 rounded bg-gray-200 text-gray-600">
                    EMSTV-8F4A2C91
                </code>
            </p>

        </div>

    </div>

</div>


            {{-- STATUS --}}
            <div>

                <label class="block text-xs font-medium text-gray-700 mb-2">
                    Status Perangkat
                </label>

                <label class="inline-flex items-center gap-3 cursor-pointer">

                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        {{ old('is_active', true) ? 'checked' : '' }}
                        class="rounded border-gray-300
                               text-emerald-600
                               focus:ring-emerald-500"
                    >

                    <span>

                        <span class="block text-sm font-medium text-gray-700">
                            Aktifkan perangkat
                        </span>

                        <span class="block text-xs text-gray-400">
                            Perangkat aktif dapat digunakan oleh sistem eMasjid TV.
                        </span>

                    </span>

                </label>

            </div>

        </div>

    </div>


    {{-- INFORMASI --}}
    <div class="bg-emerald-50 border border-emerald-100 rounded-xl p-4">

        <div class="flex gap-3">

            <div class="w-8 h-8 rounded-lg bg-white
                        flex items-center justify-center shrink-0">

                <i class="fa-solid fa-circle-info text-emerald-600"></i>

            </div>

            <div>

                <p class="text-sm font-semibold text-emerald-800">
                    Informasi perangkat
                </p>

                <p class="text-xs text-emerald-700 mt-1 leading-relaxed">
                    Setelah perangkat didaftarkan, perangkat Android TV
                    atau Android Set Top Box dapat menggunakan Device Code
                    tersebut untuk terhubung ke sistem eMasjid TV.
                </p>

            </div>

        </div>

    </div>


    {{-- ACTION --}}
    <div class="flex items-center justify-end gap-3">

        <a
            href="{{ route('superadmin.devices.index') }}"
            class="px-4 py-2.5 rounded-lg border border-gray-300
                   text-sm font-medium text-gray-700
                   hover:bg-gray-50"
        >
            Batal
        </a>


        <button
            type="submit"
            class="inline-flex items-center gap-2
                   px-5 py-2.5 rounded-lg
                   bg-emerald-700 text-white
                   text-sm font-medium
                   hover:bg-emerald-800 transition"
        >

            <i class="fa-solid fa-plus"></i>

            Tambahkan Perangkat

        </button>

    </div>

</form>

</div>

@endsection
