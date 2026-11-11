@extends('admin.layouts.app')

@section('title', 'Informasi Masjid')

@section('content')

<div class="space-y-6 pb-8">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Informasi Masjid
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Atur alamat dan wilayah masjid serta jenis jadwal sholat yang digunakan.
        </p>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Message --}}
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

    {{-- Form --}}
    <form
        action="{{ route('admin.settings.informasi.update') }}"
        method="POST"
        class="space-y-6"
    >
        @csrf
        @method('PUT')

        {{-- Informasi Alamat --}}
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-100 px-6 py-5">
                <div class="flex items-center gap-3">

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
                                d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"
                            />
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                            />
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-base font-semibold text-gray-800">
                            Alamat Masjid
                        </h2>

                        <p class="text-sm text-gray-500">
                            Masukkan alamat lengkap dan wilayah masjid.
                        </p>
                    </div>

                </div>
            </div>

            <div class="space-y-5 px-6 py-6">

                {{-- Alamat --}}
                <div>
                    <label
                        for="alamat"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Alamat Lengkap
                    </label>

                    <textarea
                        id="alamat"
                        name="alamat"
                        rows="4"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm text-gray-700 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                        placeholder="Contoh: Jl. Raya Tegal No. 10, RT 01/RW 02"
                    >{{ old('alamat', $masjid->alamat) }}</textarea>
                </div>

                {{-- Provinsi --}}
                <div>
                    <label
                        for="provinsi"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Provinsi
                    </label>

                    <select
                        id="provinsi"
                        name="provinsi"
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-700 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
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
                </div>

                {{-- Kabupaten/Kota --}}
                <div>
                    <label
                        for="kabupaten"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Kabupaten / Kota
                    </label>

                    <select
                        id="kabupaten"
                        name="kabupaten"
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-700 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                        disabled
                    >
                        <option value="">
                            Pilih Kabupaten / Kota
                        </option>
                    </select>
                </div>

                {{-- Kecamatan --}}
                <div>
                    <label
                        for="kecamatan_id"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Kecamatan
                    </label>

                    <select
                        id="kecamatan_id"
                        name="kecamatan_id"
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-700 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                        disabled
                    >
                        <option value="">
                            Pilih Kecamatan
                        </option>
                    </select>
                </div>

            </div>
        </div>

        {{-- Jenis Jadwal Sholat --}}
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-100 px-6 py-5">
                <div class="flex items-center gap-3">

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

                    {{-- Nasional --}}
                    <label class="cursor-pointer">
                        <input
                            type="radio"
                            name="type_jadwal_sholat"
                            value="nasional"
                            class="peer sr-only"
                            {{ old('type_jadwal_sholat', $masjid->type_jadwal_sholat ?? 'nasional') === 'nasional' ? 'checked' : '' }}
                        >

                        <div class="rounded-2xl border-2 border-gray-200 p-5 transition peer-checked:border-emerald-500 peer-checked:bg-emerald-50 hover:border-emerald-300">

                            <div class="flex items-start gap-4">

                                <div class="mt-1 flex h-5 w-5 shrink-0 items-center justify-center rounded-full border-2 border-gray-300 peer-checked:border-emerald-500">
                                    <div class="h-2.5 w-2.5 rounded-full bg-emerald-500 opacity-0 peer-checked:opacity-100"></div>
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

                    {{-- Muhammadiyah --}}
                    <label class="cursor-pointer">
                        <input
                            type="radio"
                            name="type_jadwal_sholat"
                            value="muhammadiyah"
                            class="peer sr-only"
                            {{ old('type_jadwal_sholat', $masjid->type_jadwal_sholat ?? 'nasional') === 'muhammadiyah' ? 'checked' : '' }}
                        >

                        <div class="rounded-2xl border-2 border-gray-200 p-5 transition peer-checked:border-emerald-500 peer-checked:bg-emerald-50 hover:border-emerald-300">

                            <div class="flex items-start gap-4">

                                <div class="mt-1 flex h-5 w-5 shrink-0 items-center justify-center rounded-full border-2 border-gray-300">
                                    <div class="h-2.5 w-2.5 rounded-full bg-emerald-500 opacity-0"></div>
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

            </div>
        </div>

        {{-- Tombol Simpan --}}
        <div class="flex justify-end">

            <button
                type="submit"
                class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
            >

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
                        d="M5 13l4 4L19 7"
                    />
                </svg>

                Simpan Perubahan

            </button>

        </div>

    </form>

</div>

@endsection


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const provinsiSelect = document.getElementById('provinsi');
    const kabupatenSelect = document.getElementById('kabupaten');
    const kecamatanSelect = document.getElementById('kecamatan_id');

    const selectedKabupaten = @json(old('kabupaten', $selectedKabupaten ?? ''));
    const selectedKecamatan = @json(old('kecamatan_id', $selectedKecamatan ?? ''));

    function resetKabupaten() {
        kabupatenSelect.innerHTML = `
            <option value="">
                Pilih Kabupaten / Kota
            </option>
        `;

        kabupatenSelect.disabled = true;
    }

    function resetKecamatan() {
        kecamatanSelect.innerHTML = `
            <option value="">
                Pilih Kecamatan
            </option>
        `;

        kecamatanSelect.disabled = true;
    }

    async function loadKabupaten(kodeProvinsi, selected = '') {

        resetKabupaten();
        resetKecamatan();

        if (!kodeProvinsi) {
            return;
        }

        try {

            kabupatenSelect.innerHTML = `
                <option value="">
                    Memuat Kabupaten / Kota...
                </option>
            `;

            const response = await fetch(
                `/api/wilayah/kabupaten/${encodeURIComponent(kodeProvinsi)}`
            );

            if (!response.ok) {
                throw new Error('Gagal mengambil data kabupaten.');
            }

            const data = await response.json();

            kabupatenSelect.innerHTML = `
                <option value="">
                    Pilih Kabupaten / Kota
                </option>
            `;

            data.forEach(function (item) {

                const option = document.createElement('option');

                option.value = item.kode;
                option.textContent = item.nama;

                if (item.kode === selected) {
                    option.selected = true;
                }

                kabupatenSelect.appendChild(option);

            });

            kabupatenSelect.disabled = false;

            if (selected) {
                await loadKecamatan(selectedKabupaten, selectedKecamatan);
            }

        } catch (error) {

            console.error(error);

            kabupatenSelect.innerHTML = `
                <option value="">
                    Gagal memuat data
                </option>
            `;

            kabupatenSelect.disabled = true;
        }
    }

    async function loadKecamatan(kodeKabupaten, selected = '') {

        resetKecamatan();

        if (!kodeKabupaten) {
            return;
        }

        try {

            kecamatanSelect.innerHTML = `
                <option value="">
                    Memuat Kecamatan...
                </option>
            `;

            const response = await fetch(
                `/api/wilayah/kecamatan/${encodeURIComponent(kodeKabupaten)}`
            );

            if (!response.ok) {
                throw new Error('Gagal mengambil data kecamatan.');
            }

            const data = await response.json();

            kecamatanSelect.innerHTML = `
                <option value="">
                    Pilih Kecamatan
                </option>
            `;

            data.forEach(function (item) {

                const option = document.createElement('option');

                option.value = item.kode;
                option.textContent = item.nama;

                if (item.kode === selected) {
                    option.selected = true;
                }

                kecamatanSelect.appendChild(option);

            });

            kecamatanSelect.disabled = false;

        } catch (error) {

            console.error(error);

            kecamatanSelect.innerHTML = `
                <option value="">
                    Gagal memuat data
                </option>
            `;

            kecamatanSelect.disabled = true;
        }
    }

    provinsiSelect.addEventListener('change', function () {

        const kodeProvinsi = this.value;

        loadKabupaten(kodeProvinsi);

    });

    kabupatenSelect.addEventListener('change', function () {

        const kodeKabupaten = this.value;

        loadKecamatan(kodeKabupaten);

    });

    // Load data wilayah ketika halaman pertama kali dibuka
    const initialProvinsi = provinsiSelect.value;

    if (initialProvinsi) {
        loadKabupaten(
            initialProvinsi,
            selectedKabupaten
        );
    }

});
</script>
@endpush
