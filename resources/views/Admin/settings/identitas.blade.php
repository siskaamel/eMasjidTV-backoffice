@extends('admin.layouts.app')

@section('title', 'Identitas Masjid')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Identitas Masjid
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Kelola identitas dan alamat lengkap masjid.
        </p>
    </div>


    {{-- Pesan sukses --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif


    {{-- Error validasi --}}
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


    <form
        action="{{ route('admin.settings.identitas.update') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')


        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- =========================================================
                KOLOM KIRI
            ========================================================== --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- =====================================================
                    INFORMASI IDENTITAS
                ====================================================== --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100">

                    <div class="px-6 py-5 border-b border-gray-100">
                        <h2 class="text-lg font-semibold text-gray-800">
                            Informasi Identitas
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            Masukkan nama dan logo masjid.
                        </p>
                    </div>


                    <div class="p-6 space-y-6">

                        {{-- Nama Masjid --}}
                        <div>
                            <label
                                for="nama"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Nama Masjid
                            </label>

                            <input
                                type="text"
                                id="nama"
                                name="nama"
                                value="{{ old('nama', $masjid->nama) }}"
                                maxlength="255"
                                required
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm
                                       focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100
                                       outline-none transition"
                                placeholder="Masukkan nama masjid"
                            >

                            @error('nama')
                                <p class="mt-1 text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>


                        {{-- Logo Masjid --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Logo Masjid
                            </label>

                            <div class="flex flex-col sm:flex-row gap-5 items-start">

                                {{-- Preview Logo --}}
                                <div
                                    class="w-28 h-28 rounded-2xl border border-gray-200
                                           bg-gray-50 flex items-center justify-center
                                           overflow-hidden shrink-0"
                                >
                                    @if($masjid->logo)
                                        <img
                                            id="logoPreview"
                                            src="{{ asset('storage/' . $masjid->logo) }}"
                                            alt="Logo Masjid"
                                            class="w-full h-full object-contain"
                                        >
                                    @else
                                        <div
                                            id="logoPlaceholder"
                                            class="text-center text-gray-400"
                                        >
                                            <svg
                                                class="w-10 h-10 mx-auto mb-1"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="1.5"
                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M14 8h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                                                />
                                            </svg>

                                            <span class="text-xs">
                                                Belum ada logo
                                            </span>
                                        </div>

                                        <img
                                            id="logoPreview"
                                            src=""
                                            alt="Preview Logo"
                                            class="hidden w-full h-full object-contain"
                                        >
                                    @endif
                                </div>


                                {{-- Input Logo --}}
                                <div class="flex-1">

                                    <input
                                        type="file"
                                        id="logo"
                                        name="logo"
                                        accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                                        class="block w-full text-sm text-gray-600
                                               file:mr-4 file:py-2.5 file:px-4
                                               file:rounded-lg file:border-0
                                               file:text-sm file:font-medium
                                               file:bg-emerald-50 file:text-emerald-700
                                               hover:file:bg-emerald-100
                                               cursor-pointer"
                                    >

                                    <p class="mt-2 text-xs text-gray-500">
                                        Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                                    </p>

                                    @error('logo')
                                        <p class="mt-1 text-xs text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                            </div>
                        </div>

                    </div>
                </div>



                {{-- =====================================================
                    ALAMAT & WILAYAH
                ====================================================== --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100">

                    <div class="px-6 py-5 border-b border-gray-100">
                        <h2 class="text-lg font-semibold text-gray-800">
                            Alamat & Wilayah
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            Lengkapi alamat dan wilayah masjid.
                        </p>
                    </div>


                    <div class="p-6 space-y-6">

                        {{-- Alamat Lengkap --}}
                        <div>
                            <label
                                for="alamat"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Alamat Lengkap
                            </label>

                            <textarea
                                id="alamat"
                                name="alamat"
                                rows="4"
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm
                                       focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100
                                       outline-none transition resize-none"
                                placeholder="Masukkan alamat lengkap masjid"
                            >{{ old('alamat', $masjid->alamat) }}</textarea>

                            @error('alamat')
                                <p class="mt-1 text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>


                        {{-- Provinsi --}}
                        <div>
                            <label
                                for="provinsi"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Provinsi
                            </label>

                            <select
                                id="provinsi"
                                name="provinsi"
                                required
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm
                                       bg-white focus:border-emerald-500
                                       focus:ring-2 focus:ring-emerald-100
                                       outline-none transition"
                            >
                                <option value="">
                                    Pilih Provinsi
                                </option>

                                @foreach($provinsi as $item)
                                    <option
                                        value="{{ $item->kode }}"
                                        {{ old('provinsi', $selectedProvinsi ?? '') == $item->kode ? 'selected' : '' }}
                                    >
                                        {{ $item->nama }}
                                    </option>
                                @endforeach
                            </select>

                            @error('provinsi')
                                <p class="mt-1 text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>


                        {{-- Kabupaten / Kota --}}
                        <div>
                            <label
                                for="kabupaten"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Kabupaten/Kota
                            </label>

                            <select
                                id="kabupaten"
                                name="kabupaten"
                                required
                                disabled
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm
                                       bg-gray-100 focus:border-emerald-500
                                       focus:ring-2 focus:ring-emerald-100
                                       outline-none transition disabled:cursor-not-allowed"
                            >
                                <option value="">
                                    Pilih Kabupaten/Kota
                                </option>
                            </select>

                            @error('kabupaten')
                                <p class="mt-1 text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>


                        {{-- Kecamatan --}}
                        <div>
                            <label
                                for="kecamatan_id"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Kecamatan
                            </label>

                            <select
                                id="kecamatan_id"
                                name="kecamatan_id"
                                required
                                disabled
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm
                                       bg-gray-100 focus:border-emerald-500
                                       focus:ring-2 focus:ring-emerald-100
                                       outline-none transition disabled:cursor-not-allowed"
                            >
                                <option value="">
                                    Pilih Kecamatan
                                </option>
                            </select>

                            @error('kecamatan_id')
                                <p class="mt-1 text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                    </div>
                </div>



                {{-- Tombol Simpan --}}
                <div class="flex justify-end">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center
                               px-6 py-3 rounded-xl
                               bg-emerald-600 text-white text-sm font-semibold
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

            </div>



            {{-- =========================================================
                KOLOM KANAN - PREVIEW
            ========================================================== --}}
            <div class="lg:col-span-1">

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 sticky top-6">

                    <div class="px-6 py-5 border-b border-gray-100">
                        <h2 class="text-lg font-semibold text-gray-800">
                            Preview
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            Tampilan identitas masjid.
                        </p>
                    </div>


                    <div class="p-6">

                        <div
                            class="rounded-2xl border border-gray-200
                                   bg-gray-50 p-6 text-center"
                        >

                            <div
                                class="mx-auto w-24 h-24 rounded-full
                                       bg-white border border-gray-200
                                       flex items-center justify-center
                                       overflow-hidden shadow-sm"
                            >

                                @if($masjid->logo)
                                    <img
                                        id="previewLogo"
                                        src="{{ asset('storage/' . $masjid->logo) }}"
                                        alt="Logo"
                                        class="w-full h-full object-contain"
                                    >
                                @else
                                    <div
                                        id="previewLogoPlaceholder"
                                        class="text-gray-400"
                                    >
                                        <svg
                                            class="w-10 h-10"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="1.5"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M14 8h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6z"
                                            />
                                        </svg>
                                    </div>

                                    <img
                                        id="previewLogo"
                                        src=""
                                        alt="Preview Logo"
                                        class="hidden w-full h-full object-contain"
                                    >
                                @endif

                            </div>


                            <h3
                                id="previewNama"
                                class="mt-4 text-lg font-bold text-gray-800"
                            >
                                {{ $masjid->nama }}
                            </h3>


                            <p
                                id="previewAlamat"
                                class="mt-2 text-sm text-gray-500 leading-relaxed"
                            >
                                {{ $masjid->alamat ?: 'Alamat masjid belum diatur.' }}
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </form>

</div>


{{-- =============================================================
    JAVASCRIPT
============================================================= --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const provinsiSelect = document.getElementById('provinsi');
    const kabupatenSelect = document.getElementById('kabupaten');
    const kecamatanSelect = document.getElementById('kecamatan_id');

    const namaInput = document.getElementById('nama');
    const alamatInput = document.getElementById('alamat');
    const logoInput = document.getElementById('logo');

    const previewNama = document.getElementById('previewNama');
    const previewAlamat = document.getElementById('previewAlamat');

    const selectedKabupaten = @json(
        old('kabupaten', $selectedKabupaten ?? '')
    );

    const selectedKecamatan = @json(
        old('kecamatan_id', $selectedKecamatan ?? '')
    );


    /* =========================================================
       LOAD KABUPATEN
    ========================================================== */
    async function loadKabupaten(kodeProvinsi, selected = '') {

        kabupatenSelect.innerHTML = `
            <option value="">Memuat Kabupaten/Kota...</option>
        `;

        kabupatenSelect.disabled = true;

        kecamatanSelect.innerHTML = `
            <option value="">Pilih Kecamatan</option>
        `;

        kecamatanSelect.disabled = true;


        if (!kodeProvinsi) {

            kabupatenSelect.innerHTML = `
                <option value="">Pilih Kabupaten/Kota</option>
            `;

            return;
        }


        try {

            const response = await fetch(
                `/api/wilayah/kabupaten/${kodeProvinsi}`
            );

            if (!response.ok) {
                throw new Error('Gagal mengambil data kabupaten.');
            }

            const data = await response.json();


            kabupatenSelect.innerHTML = `
                <option value="">Pilih Kabupaten/Kota</option>
            `;


            data.forEach(function (item) {

                const option = document.createElement('option');

                option.value = item.kode;
                option.textContent = item.nama;

                if (selected && selected === item.kode) {
                    option.selected = true;
                }

                kabupatenSelect.appendChild(option);

            });


            kabupatenSelect.disabled = false;


            /*
             * Setelah kabupaten berhasil dimuat,
             * langsung muat kecamatan jika ada pilihan tersimpan.
             */
            if (selected) {
                await loadKecamatan(selected, selectedKecamatan);
            }

        } catch (error) {

            console.error(error);

            kabupatenSelect.innerHTML = `
                <option value="">Gagal memuat Kabupaten/Kota</option>
            `;

            kecamatanSelect.innerHTML = `
                <option value="">Pilih Kecamatan</option>
            `;

        }

    }


    /* =========================================================
       LOAD KECAMATAN
    ========================================================== */
    async function loadKecamatan(kodeKabupaten, selected = '') {

        kecamatanSelect.innerHTML = `
            <option value="">Memuat Kecamatan...</option>
        `;

        kecamatanSelect.disabled = true;


        if (!kodeKabupaten) {

            kecamatanSelect.innerHTML = `
                <option value="">Pilih Kecamatan</option>
            `;

            return;
        }


        try {

            const response = await fetch(
                `/api/wilayah/kecamatan/${kodeKabupaten}`
            );

            if (!response.ok) {
                throw new Error('Gagal mengambil data kecamatan.');
            }

            const data = await response.json();


            kecamatanSelect.innerHTML = `
                <option value="">Pilih Kecamatan</option>
            `;


            data.forEach(function (item) {

                const option = document.createElement('option');

                option.value = item.kode;
                option.textContent = item.nama;

                if (selected && selected === item.kode) {
                    option.selected = true;
                }

                kecamatanSelect.appendChild(option);

            });


            kecamatanSelect.disabled = false;

        } catch (error) {

            console.error(error);

            kecamatanSelect.innerHTML = `
                <option value="">Gagal memuat Kecamatan</option>
            `;

        }

    }


    /* =========================================================
       EVENT PROVINSI
    ========================================================== */
    provinsiSelect.addEventListener('change', function () {

        const kodeProvinsi = this.value;

        loadKabupaten(kodeProvinsi);

    });


    /* =========================================================
       EVENT KABUPATEN
    ========================================================== */
    kabupatenSelect.addEventListener('change', function () {

        const kodeKabupaten = this.value;

        loadKecamatan(kodeKabupaten);

    });


    /* =========================================================
       PREVIEW NAMA
    ========================================================== */
    namaInput.addEventListener('input', function () {

        previewNama.textContent =
            this.value.trim() || 'Nama Masjid';

    });


    /* =========================================================
       PREVIEW ALAMAT
    ========================================================== */
    alamatInput.addEventListener('input', function () {

        previewAlamat.textContent =
            this.value.trim() || 'Alamat masjid belum diatur.';

    });


    /* =========================================================
       PREVIEW LOGO
    ========================================================== */
    logoInput.addEventListener('change', function (event) {

        const file = event.target.files[0];

        if (!file) {
            return;
        }


        const reader = new FileReader();


        reader.onload = function (e) {

            /*
             * Preview pada bagian form.
             */
            const logoPreview =
                document.getElementById('logoPreview');

            const logoPlaceholder =
                document.getElementById('logoPlaceholder');


            if (logoPreview) {

                logoPreview.src = e.target.result;
                logoPreview.classList.remove('hidden');

            }


            if (logoPlaceholder) {

                logoPlaceholder.classList.add('hidden');

            }


            /*
             * Preview kanan.
             */
            const previewLogo =
                document.getElementById('previewLogo');

            const previewLogoPlaceholder =
                document.getElementById('previewLogoPlaceholder');


            if (previewLogo) {

                previewLogo.src = e.target.result;
                previewLogo.classList.remove('hidden');

            }


            if (previewLogoPlaceholder) {

                previewLogoPlaceholder.classList.add('hidden');

            }

        };


        reader.readAsDataURL(file);

    });


    /* =========================================================
       INITIAL LOAD
    ========================================================== */
    const initialProvinsi = provinsiSelect.value;

    if (initialProvinsi) {

        loadKabupaten(
            initialProvinsi,
            selectedKabupaten
        );

    }

});
</script>

@endsection
