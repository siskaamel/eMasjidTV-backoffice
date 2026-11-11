@extends('superadmin.layouts.app')

@section('title', 'Edit Masjid')

@section('content')

@php
    $selectedProvinsi = old(
        'provinsi',
        substr(
            $masjid->kecamatan_id,
            0,
            2
        )
    );

    $selectedKabupaten = old(
        'kabupaten',
        substr(
            $masjid->kecamatan_id,
            0,
            5
        )
    );

    $selectedKecamatan = old(
        'kecamatan_id',
        $masjid->kecamatan_id
    );
@endphp

<div class="max-w-5xl mx-auto space-y-6">

{{-- HEADER --}}

<div>

    <a
        href="{{ route('superadmin.masjids.show', $masjid) }}"
        class="inline-flex items-center gap-2
               text-sm text-slate-500
               hover:text-emerald-400
               mb-3 transition"
    >
        <i class="fa-solid fa-arrow-left"></i>
        Kembali
    </a>


    <h1 class="text-2xl font-bold text-white">

        Edit Masjid

    </h1>


    <p class="text-sm text-slate-400 mt-1">

        Perbarui informasi {{ $masjid->nama }}.

    </p>

</div>



{{-- VALIDATION ERROR --}}

@if($errors->any())

    <div
        class="bg-red-950/40
               border border-red-900/60
               rounded-xl
               p-4"
    >

        <div class="flex items-start gap-3">

            <div
                class="w-8 h-8
                       rounded-lg
                       bg-red-900/40
                       flex items-center
                       justify-center
                       shrink-0"
            >

                <i class="fa-solid fa-circle-exclamation text-red-400"></i>

            </div>


            <div>

                <p class="text-sm font-semibold text-red-300">

                    Terdapat kesalahan

                </p>


                <ul
                    class="mt-1
                           text-xs
                           text-red-400
                           list-disc
                           list-inside"
                >

                    @foreach($errors->all() as $error)

                        <li>

                            {{ $error }}

                        </li>

                    @endforeach

                </ul>

            </div>

        </div>

    </div>

@endif



{{-- FORM --}}

<form
    action="{{ route('superadmin.masjids.update', $masjid) }}"
    method="POST"
    enctype="multipart/form-data"
    class="space-y-6"
>

    @csrf

    @method('PUT')



    {{-- INFORMASI MASJID --}}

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

                Informasi Masjid

            </h2>


            <p class="text-xs text-slate-500 mt-1">

                Perbarui informasi dasar masjid.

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
                    class="block
                           text-xs
                           font-medium
                           text-slate-300
                           mb-1.5"
                >

                    Nama Masjid

                </label>


                <input
                    type="text"
                    name="nama"
                    value="{{ old('nama', $masjid->nama) }}"
                    required
                    class="w-full
                           rounded-lg
                           border border-slate-700
                           bg-slate-800
                           text-slate-100
                           placeholder-slate-500
                           px-3 py-2.5
                           text-sm
                           outline-none
                           transition
                           focus:border-emerald-500
                           focus:ring-2
                           focus:ring-emerald-500/20"
                >

            </div>



            {{-- ALAMAT --}}

            <div class="md:col-span-2">

                <label
                    class="block
                           text-xs
                           font-medium
                           text-slate-300
                           mb-1.5"
                >

                    Alamat

                </label>


                <textarea
                    name="alamat"
                    rows="3"
                    required
                    class="w-full
                           rounded-lg
                           border border-slate-700
                           bg-slate-800
                           text-slate-100
                           placeholder-slate-500
                           px-3 py-2.5
                           text-sm
                           outline-none
                           transition
                           resize-none
                           focus:border-emerald-500
                           focus:ring-2
                           focus:ring-emerald-500/20"
                >{{ old('alamat', $masjid->alamat) }}</textarea>

            </div>



            {{-- DOMAIN EMASJID --}}

            <div class="md:col-span-2">

                <label
                    class="block
                           text-xs
                           font-medium
                           text-slate-300
                           mb-1.5"
                >

                    Domain eMasjid

                </label>


                <div class="relative">

                    <div
                        class="absolute
                               inset-y-0
                               left-0
                               flex items-center
                               pl-3
                               pointer-events-none"
                    >

                        <i class="fa-solid fa-globe text-slate-500"></i>

                    </div>


                    <input
                        type="text"
                        name="emasjid_domain"
                        value="{{ old('emasjid_domain', $masjid->emasjid_domain) }}"
                        placeholder="contoh: masjid-alhuda.emasjid.id"
                        required
                        class="w-full
                               rounded-lg
                               border border-slate-700
                               bg-slate-800
                               text-slate-100
                               placeholder-slate-500
                               pl-10
                               pr-3
                               py-2.5
                               text-sm
                               outline-none
                               transition
                               focus:border-emerald-500
                               focus:ring-2
                               focus:ring-emerald-500/20"
                    >

                </div>


                <p class="text-[11px] text-slate-600 mt-1.5">

                    Masukkan domain tanpa
                    <span class="text-slate-500">https://</span>
                    dan tanpa
                    <span class="text-slate-500">www.</span>

                </p>

            </div>

            {{-- TYPE JADWAL SHOLAT --}}

            <div class="md:col-span-2">

                <label
                    for="type_jadwal_sholat"
                    class="block text-xs
                        font-medium
                        text-slate-300
                        mb-1.5"
                >
                    Jadwal Sholat
                </label>

                <select
                    name="type_jadwal_sholat"
                    id="type_jadwal_sholat"
                    required
                    class="w-full
                        rounded-lg
                        border border-slate-700
                        bg-slate-800
                        text-slate-100
                        px-3 py-2.5
                        text-sm
                        outline-none
                        transition
                        focus:border-emerald-500
                        focus:ring-2
                        focus:ring-emerald-500/20"
                >

                    <option
                        value="nasional"
                        @selected(
                            old(
                                'type_jadwal_sholat',
                                $masjid->type_jadwal_sholat ?? 'nasional'
                            ) === 'nasional'
                        )
                    >
                        Nasional
                    </option>

                    <option
                        value="muhammadiyah"
                        @selected(
                            old(
                                'type_jadwal_sholat',
                                $masjid->type_jadwal_sholat ?? 'nasional'
                            ) === 'muhammadiyah'
                        )
                    >
                        Muhammadiyah
                    </option>

                </select>

                @error('type_jadwal_sholat')

                    <p class="text-xs text-red-400 mt-1.5">
                        {{ $message }}
                    </p>

                @enderror

                <p class="text-[11px] text-slate-600 mt-1.5">
                    Pilih metode perhitungan jadwal sholat yang digunakan
                    oleh masjid.
                </p>

            </div>



            {{-- PROVINSI --}}

            <div>

                <label
                    class="block
                           text-xs
                           font-medium
                           text-slate-300
                           mb-1.5"
                >

                    Provinsi

                </label>


                <select
                    id="provinsi"
                    name="provinsi"
                    required
                    class="w-full
                           rounded-lg
                           border border-slate-700
                           bg-slate-800
                           text-slate-100
                           px-3 py-2.5
                           text-sm
                           outline-none
                           transition
                           focus:border-emerald-500
                           focus:ring-2
                           focus:ring-emerald-500/20"
                >

                    <option value="">

                        Pilih Provinsi

                    </option>


                    @foreach($provinsi as $province)

                        <option
                            value="{{ $province->kode }}"
                            @selected(
                                old(
                                    'provinsi',
                                    substr(
                                        $masjid->kecamatan_id,
                                        0,
                                        2
                                    )
                                ) === $province->kode
                            )
                        >

                            {{ $province->nama }}

                        </option>

                    @endforeach

                </select>

            </div>



            {{-- KABUPATEN / KOTA --}}

            <div>

                <label
                    class="block
                           text-xs
                           font-medium
                           text-slate-300
                           mb-1.5"
                >

                    Kabupaten / Kota

                </label>


                <select
                    id="kabupaten"
                    name="kabupaten"
                    required
                    disabled
                    class="w-full
                           rounded-lg
                           border border-slate-700
                           bg-slate-800
                           text-slate-100
                           px-3 py-2.5
                           text-sm
                           outline-none
                           transition
                           disabled:opacity-50
                           focus:border-emerald-500
                           focus:ring-2
                           focus:ring-emerald-500/20"
                >

                    <option value="">

                        Pilih Kabupaten / Kota

                    </option>

                </select>

            </div>



            {{-- KECAMATAN --}}

            <div>

                <label
                    class="block
                           text-xs
                           font-medium
                           text-slate-300
                           mb-1.5"
                >

                    Kecamatan

                </label>


                <select
                    id="kecamatan"
                    name="kecamatan_id"
                    required
                    disabled
                    class="w-full
                           rounded-lg
                           border border-slate-700
                           bg-slate-800
                           text-slate-100
                           px-3 py-2.5
                           text-sm
                           outline-none
                           transition
                           disabled:opacity-50
                           focus:border-emerald-500
                           focus:ring-2
                           focus:ring-emerald-500/20"
                >

                    <option value="">

                        Pilih Kecamatan

                    </option>

                </select>

            </div>



            {{-- INFORMASI OTOMATIS --}}

            <div
                class="md:col-span-2
                       rounded-lg
                       border border-emerald-900/50
                       bg-emerald-950/20
                       p-4"
            >

                <div class="flex items-start gap-3">

                    <div
                        class="w-8 h-8
                               rounded-lg
                               bg-emerald-900/40
                               flex items-center
                               justify-center
                               shrink-0"
                    >

                        <i class="fa-solid fa-location-dot text-emerald-400"></i>

                    </div>


                    <div>

                        <p class="text-sm font-medium text-emerald-300">

                            Lokasi ditentukan otomatis

                        </p>


                        <p class="text-xs text-slate-500 mt-1">

                            Latitude, longitude, dan zona waktu akan
                            diperbarui otomatis berdasarkan kecamatan
                            yang dipilih.

                        </p>

                    </div>

                </div>

            </div>



            {{-- LOGO --}}

            <div class="md:col-span-2">

                <label
                    class="block
                           text-xs
                           font-medium
                           text-slate-300
                           mb-1.5"
                >

                    Logo

                </label>


                <input
                    type="file"
                    name="logo"
                    accept="image/*"
                    class="w-full
                           text-sm
                           text-slate-400
                           file:mr-3
                           file:rounded-lg
                           file:border-0
                           file:bg-emerald-600
                           file:px-3
                           file:py-2
                           file:text-xs
                           file:font-medium
                           file:text-white
                           hover:file:bg-emerald-500
                           cursor-pointer"
                >


                @if($masjid->logo)

                    <div class="mt-3 flex items-center gap-3">

                        <img
                            src="{{ asset('storage/' . $masjid->logo) }}"
                            class="w-16 h-16
                                   rounded-lg
                                   object-cover
                                   border border-slate-700"
                            alt="Logo {{ $masjid->nama }}"
                        >


                        <div>

                            <p class="text-xs text-slate-400">

                                Logo saat ini

                            </p>


                            <p class="text-[11px] text-slate-600 mt-0.5">

                                Upload logo baru untuk menggantinya.

                            </p>

                        </div>

                    </div>

                @endif

            </div>



            {{-- STATUS --}}

            <div class="md:col-span-2">

                <label
                    class="flex items-center gap-3
                           cursor-pointer
                           group"
                >

                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        @checked(
                            old(
                                'is_active',
                                $masjid->is_active
                            )
                        )
                        class="w-4 h-4
                               rounded
                               border-slate-600
                               bg-slate-800
                               text-emerald-600
                               focus:ring-emerald-500
                               focus:ring-offset-slate-900"
                    >


                    <div>

                        <span
                            class="text-sm
                                   font-medium
                                   text-slate-300
                                   group-hover:text-white"
                        >

                            Masjid aktif

                        </span>


                        <p class="text-xs text-slate-600 mt-0.5">

                            Masjid yang aktif dapat menggunakan
                            layanan eMasjid TV.

                        </p>

                    </div>

                </label>

            </div>

        </div>

    </div>



    {{-- ACTION BUTTON --}}

    <div class="flex justify-end gap-3">

        <a
            href="{{ route('superadmin.masjids.show', $masjid) }}"
            class="inline-flex
                   items-center
                   gap-2
                   px-4 py-2.5
                   rounded-lg
                   border border-slate-700
                   bg-slate-900
                   text-sm
                   font-medium
                   text-slate-400
                   hover:bg-slate-800
                   hover:text-white
                   transition"
        >

            <i class="fa-solid fa-xmark"></i>

            Batal

        </a>


        <button
            type="submit"
            class="inline-flex
                   items-center
                   gap-2
                   px-5 py-2.5
                   rounded-lg
                   bg-emerald-600
                   text-white
                   text-sm
                   font-medium
                   hover:bg-emerald-500
                   transition
                   shadow-lg
                   shadow-emerald-900/20"
        >

            <i class="fa-solid fa-floppy-disk"></i>

            Simpan Perubahan

        </button>

    </div>

</form>



{{-- FOOTER INFO --}}

<div
    class="flex items-center
           justify-between
           text-[11px]
           text-slate-600
           px-1"
>

    <p>

        eMasjid TV Super Admin

    </p>


    <p>

        Pengaturan Informasi Masjid

    </p>

</div>

</div>

<script>

    const provinsiSelect =
        document.getElementById('provinsi');

    const kabupatenSelect =
        document.getElementById('kabupaten');

    const kecamatanSelect =
        document.getElementById('kecamatan');



    const oldProvinsi =
    @json($selectedProvinsi);


const oldKabupaten =
    @json($selectedKabupaten);


const oldKecamatan =
    @json($selectedKecamatan);



    function resetSelect(
        select,
        placeholder
    )
    {

        select.innerHTML = `

            <option value="">

                ${placeholder}

            </option>

        `;


        select.disabled = true;

    }



    async function loadKabupaten(
        kodeProvinsi,
        selectedKode = null
    )
    {

        resetSelect(
            kabupatenSelect,
            'Memuat Kabupaten / Kota...'
        );


        if (!kodeProvinsi)
        {

            resetSelect(
                kabupatenSelect,
                'Pilih Kabupaten / Kota'
            );


            resetSelect(
                kecamatanSelect,
                'Pilih Kecamatan'
            );


            return;

        }



        try
        {

            const response = await fetch(
                `/api/wilayah/kabupaten/${kodeProvinsi}`
            );


            if (!response.ok)
            {

                throw new Error(
                    'Gagal mengambil data kabupaten.'
                );

            }


            const data =
                await response.json();


            kabupatenSelect.innerHTML = `

                <option value="">

                    Pilih Kabupaten / Kota

                </option>

            `;


            data.forEach(
                item =>
                {

                    const option =
                        document.createElement('option');


                    option.value =
                        item.kode;


                    option.textContent =
                        item.nama;


                    if (
                        selectedKode === item.kode
                    )
                    {

                        option.selected = true;

                    }


                    kabupatenSelect.appendChild(
                        option
                    );

                }
            );


            kabupatenSelect.disabled = false;

        }
        catch (error)
        {

            console.error(error);


            resetSelect(
                kabupatenSelect,
                'Gagal memuat data'
            );

        }

    }



    async function loadKecamatan(
        kodeKabupaten,
        selectedKode = null
    )
    {

        resetSelect(
            kecamatanSelect,
            'Memuat Kecamatan...'
        );


        if (!kodeKabupaten)
        {

            resetSelect(
                kecamatanSelect,
                'Pilih Kecamatan'
            );


            return;

        }



        try
        {

            const response = await fetch(
                `/api/wilayah/kecamatan/${kodeKabupaten}`
            );


            if (!response.ok)
            {

                throw new Error(
                    'Gagal mengambil data kecamatan.'
                );

            }


            const data =
                await response.json();


            kecamatanSelect.innerHTML = `

                <option value="">

                    Pilih Kecamatan

                </option>

            `;


            data.forEach(
                item =>
                {

                    const option =
                        document.createElement('option');


                    option.value =
                        item.kode;


                    option.textContent =
                        item.nama;


                    if (
                        selectedKode === item.kode
                    )
                    {

                        option.selected = true;

                    }


                    kecamatanSelect.appendChild(
                        option
                    );

                }
            );


            kecamatanSelect.disabled = false;

        }
        catch (error)
        {

            console.error(error);


            resetSelect(
                kecamatanSelect,
                'Gagal memuat data'
            );

        }

    }



    provinsiSelect.addEventListener(
        'change',
        async function ()
        {

            await loadKabupaten(
                this.value
            );


            resetSelect(
                kecamatanSelect,
                'Pilih Kecamatan'
            );

        }
    );



    kabupatenSelect.addEventListener(
        'change',
        function ()
        {

            loadKecamatan(
                this.value
            );

        }
    );



    async function initializeWilayah()
    {

        if (!oldProvinsi)
        {

            return;

        }


        await loadKabupaten(
            oldProvinsi,
            oldKabupaten
        );


        await loadKecamatan(
            oldKabupaten,
            oldKecamatan
        );

    }



    initializeWilayah();

</script>

@endsection
