@extends('superadmin.layouts.app')

@section('title', 'Tambah Masjid')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}

    <div>

        <a
            href="{{ route('superadmin.masjids.index') }}"
            class="inline-flex items-center gap-2
                   text-sm text-slate-500
                   hover:text-emerald-400
                   mb-3 transition"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Kembali

        </a>


        <div class="flex items-center gap-3">

            <div
                class="w-10 h-10 rounded-xl
                       bg-emerald-500/10
                       border border-emerald-500/20
                       flex items-center justify-center"
            >

                <i
                    class="fa-solid fa-mosque
                           text-emerald-400"
                >
                </i>

            </div>


            <div>

                <h1 class="text-2xl font-bold text-white">
                    Tambah Masjid
                </h1>

                <p class="text-sm text-slate-500 mt-1">
                    Daftarkan masjid baru beserta admin dan perangkat TV.
                </p>

            </div>

        </div>

    </div>


    {{-- ERROR --}}

    @if ($errors->any())

        <div
            class="flex items-start gap-3
                   px-4 py-3
                   rounded-xl
                   bg-red-500/10
                   border border-red-500/20
                   text-red-400
                   text-sm"
        >

            <div
                class="w-7 h-7 rounded-lg
                       bg-red-500/10
                       flex items-center justify-center
                       shrink-0"
            >

                <i class="fa-solid fa-circle-exclamation text-xs"></i>

            </div>


            <div class="pt-1">

                <p class="font-medium">
                    Terdapat kesalahan
                </p>

                <ul
                    class="mt-1
                           text-xs
                           text-red-400/70
                           list-disc
                           list-inside"
                >

                    @foreach ($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        </div>

    @endif


    <form
        action="{{ route('superadmin.masjids.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-6"
    >

        @csrf


        {{-- =========================================================
             IDENTITAS MASJID
        ========================================================== --}}

        <div
            class="bg-slate-900
                   rounded-xl
                   border border-slate-800
                   shadow-xl
                   overflow-hidden"
        >

            <div
                class="px-5 py-4
                       border-b border-slate-800"
            >

                <h2 class="text-sm font-semibold text-white">
                    Identitas Masjid
                </h2>

                <p class="text-xs text-slate-500 mt-1">
                    Informasi yang akan digunakan pada tampilan TV.
                </p>

            </div>


            <div
                class="p-5
                       grid grid-cols-1
                       md:grid-cols-2
                       gap-5"
            >

                {{-- NAMA MASJID --}}

                <div class="md:col-span-2">

                    <label
                        for="nama"
                        class="block text-sm font-medium
                               text-slate-300
                               mb-1.5"
                    >
                        Nama Masjid
                    </label>


                    <input
                        type="text"
                        name="nama"
                        id="nama"
                        value="{{ old('nama') }}"
                        required
                        placeholder="Contoh: Masjid Al-Hikmah"
                        class="w-full rounded-lg
                               border border-slate-700
                               bg-slate-950
                               px-3 py-2.5
                               text-sm text-slate-200
                               placeholder:text-slate-600
                               outline-none
                               focus:border-emerald-500
                               focus:ring-2
                               focus:ring-emerald-500/10
                               transition"
                    >

                </div>


                {{-- ALAMAT --}}

                <div class="md:col-span-2">

                    <label
                        for="alamat"
                        class="block text-sm font-medium
                               text-slate-300
                               mb-1.5"
                    >
                        Alamat
                    </label>


                    <textarea
                        name="alamat"
                        id="alamat"
                        rows="3"
                        required
                        placeholder="Alamat lengkap masjid"
                        class="w-full rounded-lg
                               border border-slate-700
                               bg-slate-950
                               px-3 py-2.5
                               text-sm text-slate-200
                               placeholder:text-slate-600
                               outline-none
                               resize-none
                               focus:border-emerald-500
                               focus:ring-2
                               focus:ring-emerald-500/10
                               transition"
                    >{{ old('alamat') }}</textarea>

                </div>


                {{-- DOMAIN EMASJID --}}

                <div class="md:col-span-2">

                    <label
                        for="emasjid_domain"
                        class="block text-sm font-medium
                               text-slate-300
                               mb-1.5"
                    >
                        Domain eMasjid
                    </label>


                    <div class="relative">

                        <div
                            class="absolute
                                   inset-y-0 left-0
                                   flex items-center
                                   pl-3
                                   pointer-events-none"
                        >

                            <i
                                class="fa-solid fa-globe
                                       text-slate-600
                                       text-sm"
                            >
                            </i>

                        </div>


                        <input
                            type="text"
                            name="emasjid_domain"
                            id="emasjid_domain"
                            value="{{ old('emasjid_domain') }}"
                            required
                            placeholder="contoh: masjid-alhuda.emasjid.id"
                            autocomplete="off"
                            class="w-full rounded-lg
                                   border border-slate-700
                                   bg-slate-950
                                   pl-9 pr-3
                                   py-2.5
                                   text-sm text-slate-200
                                   placeholder:text-slate-600
                                   outline-none
                                   focus:border-emerald-500
                                   focus:ring-2
                                   focus:ring-emerald-500/10
                                   transition"
                        >

                    </div>


                    <div
                        class="flex items-start gap-2
                               mt-2"
                    >

                        <i
                            class="fa-solid fa-circle-info
                                   text-emerald-400
                                   text-[11px]
                                   mt-0.5"
                        >
                        </i>


                        <p class="text-xs text-slate-600">
                            Masukkan domain atau subdomain eMasjid tanpa
                            <span class="text-slate-500">
                                https://
                            </span>
                            dan tanpa
                            <span class="text-slate-500">
                                www.
                            </span>
                            Contoh:
                            <span class="text-slate-500">
                                masjid-alhuda.emasjid.id
                            </span>
                        </p>

                    </div>


                    @error('emasjid_domain')

                        <p class="text-xs text-red-400 mt-1.5">
                            {{ $message }}
                        </p>

                    @enderror

                </div>

                {{-- TYPE JADWAL SHOLAT --}}

                <div class="md:col-span-2">

                    <label
                        for="type_jadwal_sholat"
                        class="block text-sm font-medium
                            text-slate-300
                            mb-1.5"
                    >
                        Jadwal Sholat
                    </label>

                    <select
                        name="type_jadwal_sholat"
                        id="type_jadwal_sholat"
                        required
                        class="w-full rounded-lg
                            border border-slate-700
                            bg-slate-950
                            px-3 py-2.5
                            text-sm text-slate-200
                            outline-none
                            focus:border-emerald-500
                            focus:ring-2
                            focus:ring-emerald-500/10
                            transition"
                    >

                        <option
                            value="nasional"
                            class="bg-slate-900"
                            {{ old(
                                'type_jadwal_sholat',
                                'nasional'
                            ) === 'nasional'
                                ? 'selected'
                                : '' }}
                        >
                            Nasional
                        </option>

                        <option
                            value="muhammadiyah"
                            class="bg-slate-900"
                            {{ old(
                                'type_jadwal_sholat'
                            ) === 'muhammadiyah'
                                ? 'selected'
                                : '' }}
                        >
                            Muhammadiyah
                        </option>

                    </select>

                    @error('type_jadwal_sholat')

                        <p class="text-xs text-red-400 mt-1.5">
                            {{ $message }}
                        </p>

                    @enderror

                    <p class="text-xs text-slate-600 mt-1.5">
                        Pilih metode perhitungan jadwal sholat yang digunakan
                        oleh masjid.
                    </p>

                </div>


                {{-- PROVINSI --}}

                <div>

                    <label
                        for="provinsi"
                        class="block text-sm font-medium
                               text-slate-300
                               mb-1.5"
                    >
                        Provinsi
                    </label>


                    <select
                        name="provinsi"
                        id="provinsi"
                        required
                        class="w-full rounded-lg
                               border border-slate-700
                               bg-slate-950
                               px-3 py-2.5
                               text-sm text-slate-200
                               outline-none
                               focus:border-emerald-500
                               focus:ring-2
                               focus:ring-emerald-500/10
                               transition"
                    >

                        <option
                            value=""
                            class="bg-slate-900"
                        >
                            Pilih Provinsi
                        </option>


                        @foreach ($provinsi as $item)

                            <option
                                value="{{ $item->kode }}"
                                class="bg-slate-900"
                                {{ old('provinsi') == $item->kode ? 'selected' : '' }}
                            >
                                {{ $item->nama }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- KABUPATEN / KOTA --}}

                <div>

                    <label
                        for="kabupaten"
                        class="block text-sm font-medium
                               text-slate-300
                               mb-1.5"
                    >
                        Kabupaten/Kota
                    </label>


                    <select
                        name="kabupaten"
                        id="kabupaten"
                        required
                        disabled
                        class="w-full rounded-lg
                               border border-slate-700
                               bg-slate-950
                               px-3 py-2.5
                               text-sm text-slate-200
                               outline-none
                               focus:border-emerald-500
                               focus:ring-2
                               focus:ring-emerald-500/10
                               transition
                               disabled:cursor-not-allowed
                               disabled:text-slate-600"
                    >

                        <option
                            value=""
                            class="bg-slate-900"
                        >
                            Pilih Kabupaten/Kota
                        </option>

                    </select>

                </div>


                {{-- KECAMATAN --}}

                <div>

                    <label
                        for="kecamatan_id"
                        class="block text-sm font-medium
                               text-slate-300
                               mb-1.5"
                    >
                        Kecamatan
                    </label>


                    <select
                        name="kecamatan_id"
                        id="kecamatan_id"
                        required
                        disabled
                        class="w-full rounded-lg
                               border border-slate-700
                               bg-slate-950
                               px-3 py-2.5
                               text-sm text-slate-200
                               outline-none
                               focus:border-emerald-500
                               focus:ring-2
                               focus:ring-emerald-500/10
                               transition
                               disabled:cursor-not-allowed
                               disabled:text-slate-600"
                    >

                        <option
                            value=""
                            class="bg-slate-900"
                        >
                            Pilih Kecamatan
                        </option>

                    </select>


                    @error('kecamatan_id')

                        <p class="text-xs text-red-400 mt-1.5">
                            {{ $message }}
                        </p>

                    @enderror

                </div>


                {{-- INFORMASI OTOMATIS --}}

                <div>

                    <div
                        class="h-full rounded-lg
                               bg-emerald-500/10
                               border border-emerald-500/20
                               px-4 py-3"
                    >

                        <div class="flex items-start gap-3">

                            <i
                                class="fa-solid fa-circle-info
                                       text-emerald-400
                                       mt-0.5"
                            >
                            </i>


                            <div>

                                <p
                                    class="text-xs
                                           font-medium
                                           text-emerald-400"
                                >
                                    Data lokasi otomatis
                                </p>


                                <p
                                    class="text-xs
                                           text-emerald-400/70
                                           mt-1
                                           leading-relaxed"
                                >
                                    Latitude, longitude, dan zona waktu
                                    akan ditentukan otomatis berdasarkan
                                    kecamatan yang dipilih.
                                </p>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- LOGO --}}

                <div>

                    <label
                        for="logo"
                        class="block text-sm font-medium
                               text-slate-300
                               mb-1.5"
                    >
                        Logo Masjid
                    </label>


                    <input
                        type="file"
                        name="logo"
                        id="logo"
                        accept="image/*"
                        class="w-full
                               rounded-lg
                               border border-slate-700
                               bg-slate-950
                               text-sm text-slate-300
                               file:mr-3
                               file:py-2
                               file:px-3
                               file:rounded-lg
                               file:border-0
                               file:text-xs
                               file:font-medium
                               file:bg-emerald-500/10
                               file:text-emerald-400
                               hover:file:bg-emerald-500/20
                               transition"
                    >


                    <p class="text-xs text-slate-600 mt-1.5">
                        Maksimal 2 MB.
                    </p>


                    @error('logo')

                        <p class="text-xs text-red-400 mt-1.5">
                            {{ $message }}
                        </p>

                    @enderror

                </div>

            </div>

        </div>


        {{-- =========================================================
             ADMIN MASJID
        ========================================================== --}}

        <div
            class="bg-slate-900
                   rounded-xl
                   border border-slate-800
                   shadow-xl
                   overflow-hidden"
        >

            <div
                class="px-5 py-4
                       border-b border-slate-800"
            >

                <h2 class="text-sm font-semibold text-white">
                    Admin Masjid
                </h2>

                <p class="text-xs text-slate-500 mt-1">
                    Akun yang digunakan pengurus masjid untuk mengelola TV.
                </p>

            </div>


            <div
                class="p-5
                       grid grid-cols-1
                       md:grid-cols-2
                       gap-5"
            >

                {{-- NAMA ADMIN --}}

                <div>

                    <label
                        for="admin_name"
                        class="block text-sm font-medium
                               text-slate-300
                               mb-1.5"
                    >
                        Nama Admin
                    </label>


                    <input
                        type="text"
                        name="admin_name"
                        id="admin_name"
                        value="{{ old('admin_name') }}"
                        required
                        placeholder="Nama pengurus"
                        class="w-full rounded-lg
                               border border-slate-700
                               bg-slate-950
                               px-3 py-2.5
                               text-sm text-slate-200
                               placeholder:text-slate-600
                               outline-none
                               focus:border-emerald-500
                               focus:ring-2
                               focus:ring-emerald-500/10
                               transition"
                    >

                </div>


                {{-- EMAIL --}}

                <div>

                    <label
                        for="admin_email"
                        class="block text-sm font-medium
                               text-slate-300
                               mb-1.5"
                    >
                        Email
                    </label>


                    <input
                        type="email"
                        name="admin_email"
                        id="admin_email"
                        value="{{ old('admin_email') }}"
                        required
                        placeholder="admin@masjid.id"
                        class="w-full rounded-lg
                               border border-slate-700
                               bg-slate-950
                               px-3 py-2.5
                               text-sm text-slate-200
                               placeholder:text-slate-600
                               outline-none
                               focus:border-emerald-500
                               focus:ring-2
                               focus:ring-emerald-500/10
                               transition"
                    >

                </div>


                {{-- PASSWORD --}}

                <div>

                    <label
                        for="admin_password"
                        class="block text-sm font-medium
                               text-slate-300
                               mb-1.5"
                    >
                        Password
                    </label>


                    <input
                        type="password"
                        name="admin_password"
                        id="admin_password"
                        required
                        minlength="8"
                        class="w-full rounded-lg
                               border border-slate-700
                               bg-slate-950
                               text-sm text-slate-200
                               px-3 py-2.5
                               outline-none
                               focus:border-emerald-500
                               focus:ring-2
                               focus:ring-emerald-500/10
                               transition"
                    >


                    <p class="text-xs text-slate-600 mt-1.5">
                        Minimal 8 karakter.
                    </p>

                </div>


                {{-- KONFIRMASI PASSWORD --}}

                <div>

                    <label
                        for="admin_password_confirmation"
                        class="block text-sm font-medium
                               text-slate-300
                               mb-1.5"
                    >
                        Konfirmasi Password
                    </label>


                    <input
                        type="password"
                        name="admin_password_confirmation"
                        id="admin_password_confirmation"
                        required
                        class="w-full rounded-lg
                               border border-slate-700
                               bg-slate-950
                               text-sm text-slate-200
                               px-3 py-2.5
                               outline-none
                               focus:border-emerald-500
                               focus:ring-2
                               focus:ring-emerald-500/10
                               transition"
                    >

                </div>

            </div>

        </div>


        {{-- =========================================================
             PERANGKAT TV
        ========================================================== --}}

        <div
            class="bg-slate-900
                   rounded-xl
                   border border-slate-800
                   shadow-xl
                   overflow-hidden"
        >

            <div
                class="px-5 py-4
                       border-b border-slate-800"
            >

                <h2 class="text-sm font-semibold text-white">
                    Perangkat TV
                </h2>

                <p class="text-xs text-slate-500 mt-1">
                    Daftarkan perangkat Android TV / Android Set Top Box.
                </p>

            </div>


            <div class="p-5">

                <label
                    for="device_name"
                    class="block text-sm font-medium
                           text-slate-300
                           mb-1.5"
                >
                    Nama Perangkat
                </label>


                <input
                    type="text"
                    name="device_name"
                    id="device_name"
                    value="{{ old('device_name', 'TV Utama') }}"
                    required
                    placeholder="Contoh: TV Utama"
                    class="w-full rounded-lg
                           border border-slate-700
                           bg-slate-950
                           px-3 py-2.5
                           text-sm text-slate-200
                           placeholder:text-slate-600
                           outline-none
                           focus:border-emerald-500
                           focus:ring-2
                           focus:ring-emerald-500/10
                           transition"
                >


                <div
                    class="mt-3
                           flex items-start gap-2
                           text-xs text-slate-500"
                >

                    <i
                        class="fa-solid fa-circle-info
                               text-emerald-400
                               mt-0.5"
                    >
                    </i>


                    <p>
                        Device Code akan dibuat otomatis oleh sistem
                        setelah perangkat berhasil didaftarkan.
                    </p>

                </div>

            </div>

        </div>


        {{-- =========================================================
             ACTION
        ========================================================== --}}

        <div
            class="flex items-center
                   justify-end
                   gap-3"
        >

            <a
                href="{{ route('superadmin.masjids.index') }}"
                class="px-4 py-2.5
                       rounded-lg
                       border border-slate-700
                       bg-slate-900
                       text-sm font-medium
                       text-slate-400
                       hover:bg-slate-800
                       hover:text-white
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
                       bg-emerald-600
                       text-white
                       text-sm font-medium
                       hover:bg-emerald-500
                       focus:outline-none
                       focus:ring-2
                       focus:ring-emerald-500/20
                       transition
                       shadow-lg
                       shadow-emerald-900/20"
            >

                <i class="fa-solid fa-plus"></i>

                Tambahkan Masjid

            </button>

        </div>

    </form>

</div>


<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const provinsiSelect =
            document.getElementById('provinsi');

        const kabupatenSelect =
            document.getElementById('kabupaten');

        const kecamatanSelect =
            document.getElementById('kecamatan_id');


        const oldProvinsi =
            @json(old('provinsi'));

        const oldKabupaten =
            @json(old('kabupaten'));

        const oldKecamatan =
            @json(old('kecamatan_id'));


        function resetKabupaten()
        {
            kabupatenSelect.innerHTML = `
                <option value="">
                    Pilih Kabupaten/Kota
                </option>
            `;

            kabupatenSelect.disabled = true;


            kabupatenSelect.classList.add(
                'bg-slate-950'
            );

            kabupatenSelect.classList.remove(
                'bg-white',
                'bg-gray-100'
            );
        }


        function resetKecamatan()
        {
            kecamatanSelect.innerHTML = `
                <option value="">
                    Pilih Kecamatan
                </option>
            `;

            kecamatanSelect.disabled = true;


            kecamatanSelect.classList.add(
                'bg-slate-950'
            );

            kecamatanSelect.classList.remove(
                'bg-white',
                'bg-gray-100'
            );
        }


        function enableSelect(select)
        {
            select.disabled = false;


            select.classList.remove(
                'bg-white',
                'bg-gray-100'
            );

            select.classList.add(
                'bg-slate-950'
            );
        }


        async function loadKabupaten(
            kodeProvinsi,
            selectedKode = null
        )
        {
            resetKabupaten();

            resetKecamatan();


            if (!kodeProvinsi) {
                return;
            }


            try {

                const response = await fetch(
                    `/api/wilayah/kabupaten/${kodeProvinsi}`
                );


                if (!response.ok) {

                    throw new Error(
                        'Gagal mengambil data kabupaten/kota.'
                    );

                }


                const data =
                    await response.json();


                data.forEach(
                    function (item) {

                        const option =
                            document.createElement(
                                'option'
                            );


                        option.value =
                            item.kode;

                        option.textContent =
                            item.nama;

                        option.className =
                            'bg-slate-900';


                        if (
                            selectedKode &&
                            selectedKode === item.kode
                        ) {

                            option.selected =
                                true;

                        }


                        kabupatenSelect.appendChild(
                            option
                        );

                    }
                );


                enableSelect(
                    kabupatenSelect
                );


                if (selectedKode) {

                    await loadKecamatan(
                        selectedKode,
                        oldKecamatan
                    );

                }

            }
            catch (error) {

                console.error(
                    error
                );


                resetKabupaten();

                resetKecamatan();

            }

        }


        async function loadKecamatan(
            kodeKabupaten,
            selectedKode = null
        )
        {
            resetKecamatan();


            if (!kodeKabupaten) {
                return;
            }


            try {

                const response = await fetch(
                    `/api/wilayah/kecamatan/${kodeKabupaten}`
                );


                if (!response.ok) {

                    throw new Error(
                        'Gagal mengambil data kecamatan.'
                    );

                }


                const data =
                    await response.json();


                data.forEach(
                    function (item) {

                        const option =
                            document.createElement(
                                'option'
                            );


                        option.value =
                            item.kode;

                        option.textContent =
                            item.nama;

                        option.className =
                            'bg-slate-900';


                        if (
                            selectedKode &&
                            selectedKode === item.kode
                        ) {

                            option.selected =
                                true;

                        }


                        kecamatanSelect.appendChild(
                            option
                        );

                    }
                );


                enableSelect(
                    kecamatanSelect
                );

            }
            catch (error) {

                console.error(
                    error
                );


                resetKecamatan();

            }

        }


        provinsiSelect.addEventListener(
            'change',
            function () {

                loadKabupaten(
                    this.value
                );

            }
        );


        kabupatenSelect.addEventListener(
            'change',
            function () {

                loadKecamatan(
                    this.value
                );

            }
        );


        if (oldProvinsi) {

            provinsiSelect.value =
                oldProvinsi;


            loadKabupaten(
                oldProvinsi,
                oldKabupaten
            );

        }

    }
);

</script>

@endsection