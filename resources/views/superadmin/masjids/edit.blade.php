@extends('superadmin.layouts.app')

@section('title', 'Edit Masjid')

@section('content')

<div class="max-w-5xl mx-auto space-y-6">

    {{-- =========================================================
         HEADER
    ========================================================== --}}
    <div>

        
        <a href="{{ route('superadmin.masjids.show', $masjid) }}"
           class="inline-flex items-center gap-2
                  text-sm text-slate-500
                  hover:text-emerald-400
                  mb-3 transition">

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


    {{-- =========================================================
         VALIDATION ERROR
    ========================================================== --}}
    @if($errors->any())

        
        <div class="bg-red-950/40
                    border border-red-900/60
                    rounded-xl
                    p-4">

            <div class="flex items-start gap-3">

                <div class="w-8 h-8
                            rounded-lg
                            bg-red-900/40
                            flex items-center
                            justify-center
                            shrink-0">

                    <i class="fa-solid fa-circle-exclamation
                              text-red-400">
                    </i>

                </div>

                <div>

                    <p class="text-sm
                              font-semibold
                              text-red-300">

                        Terdapat kesalahan

                    </p>

                    <ul class="mt-1
                               text-xs
                               text-red-400
                               list-disc
                               list-inside">

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            </div>

        </div>

    @endif


    {{-- =========================================================
         FORM
    ========================================================== --}}
    <form action="{{ route('superadmin.masjids.update', $masjid) }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6">

        @csrf

        @method('PUT')


        {{-- =====================================================
             INFORMASI MASJID
        ====================================================== --}}

        
        <div class="bg-slate-900
                    rounded-xl
                    border border-slate-800
                    shadow-xl
                    overflow-hidden">


            
            <div class="px-5 py-4
                        border-b border-slate-800">

            
                <h2 class="text-sm
                           font-semibold
                           text-white">

                    Informasi Masjid

                </h2>

                <p class="text-xs
                          text-slate-500
                          mt-1">

                    Perbarui informasi dasar masjid.

                </p>

            </div>


            {{-- FORM CONTENT --}}
            <div class="p-5
                        grid grid-cols-1
                        md:grid-cols-2
                        gap-5">


                {{-- =================================================
                     NAMA MASJID
                ================================================== --}}
                <div class="md:col-span-2">

                   
                    <label class="block
                                  text-xs
                                  font-medium
                                  text-slate-300
                                  mb-1.5">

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


                {{-- =================================================
                     ALAMAT
                ================================================== --}}
                <div class="md:col-span-2">

                    <label class="block
                                  text-xs
                                  font-medium
                                  text-slate-300
                                  mb-1.5">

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


                {{-- =================================================
                     LATITUDE
                ================================================== --}}
                <div>

                    <label class="block
                                  text-xs
                                  font-medium
                                  text-slate-300
                                  mb-1.5">

                        Latitude

                    </label>


                    <input
                        type="number"
                        name="latitude"
                        step="any"
                        value="{{ old('latitude', $masjid->latitude) }}"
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

                </div>


                {{-- =================================================
                     LONGITUDE
                ================================================== --}}
                <div>

                    <label class="block
                                  text-xs
                                  font-medium
                                  text-slate-300
                                  mb-1.5">

                        Longitude

                    </label>


                    <input
                        type="number"
                        name="longitude"
                        step="any"
                        value="{{ old('longitude', $masjid->longitude) }}"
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

                </div>


                {{-- =================================================
                     TIMEZONE
                ================================================== --}}
                <div>

                    <label class="block
                                  text-xs
                                  font-medium
                                  text-slate-300
                                  mb-1.5">

                        Zona Waktu

                    </label>


                    <select
                        name="timezone"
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

                        @foreach([
                            'Asia/Jakarta' => 'WIB — Asia/Jakarta',
                            'Asia/Makassar' => 'WITA — Asia/Makassar',
                            'Asia/Jayapura' => 'WIT — Asia/Jayapura'
                        ] as $value => $label)

                            <option
                                value="{{ $value }}"
                                @selected(
                                    old(
                                        'timezone',
                                        $masjid->timezone
                                    ) === $value
                                )
                                class="bg-slate-800 text-slate-100"
                            >

                                {{ $label }}

                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- =================================================
                     LOGO
                ================================================== --}}
                <div>

                    <label class="block
                                  text-xs
                                  font-medium
                                  text-slate-300
                                  mb-1.5">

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

                                <p class="text-xs
                                          text-slate-400">

                                    Logo saat ini

                                </p>

                                <p class="text-[11px]
                                          text-slate-600
                                          mt-0.5">

                                    Upload logo baru untuk menggantinya.

                                </p>

                            </div>

                        </div>

                    @endif

                </div>


                {{-- =================================================
                     STATUS
                ================================================== --}}
                <div class="md:col-span-2">

                    <label class="flex items-center gap-3
                                  cursor-pointer
                                  group">

                        {{-- Checkbox --}}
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

                            <span class="text-sm
                                         font-medium
                                         text-slate-300
                                         group-hover:text-white">

                                Masjid aktif

                            </span>

                            <p class="text-xs
                                      text-slate-600
                                      mt-0.5">

                                Masjid yang aktif dapat menggunakan
                                layanan eMasjid TV.

                            </p>

                        </div>

                    </label>

                </div>

            </div>

        </div>


        {{-- =========================================================
             ACTION BUTTON
        ========================================================== --}}
        <div class="flex justify-end gap-3">


            {{-- BATAL --}}
            <a
                href="{{ route(
                    'superadmin.masjids.show',
                    $masjid
                ) }}"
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


            {{-- SIMPAN --}}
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
            Pengaturan Informasi Masjid
        </p>

    </div>

</div>

@endsection