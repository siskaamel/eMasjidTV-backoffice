@extends('admin.layouts.app')

@section('content')

@if(session('success'))

    <div class="mb-6 flex items-start gap-4
                bg-white border border-emerald-200
                rounded-2xl p-4 shadow-sm">

        <div class="w-10 h-10 shrink-0 rounded-xl
                    bg-emerald-50
                    flex items-center justify-center">

            <i class="fa-solid fa-check text-emerald-600"></i>

        </div>

        <div>

            <p class="text-sm font-semibold text-gray-800">
                Perubahan berhasil disimpan
            </p>

            <p class="text-xs text-gray-500 mt-1">
                {{ session('success') }}
            </p>

        </div>

    </div>

@endif
  

<div class="space-y-7">


    {{-- ========================================================= --}}
    {{-- HEADER --}}
    {{-- ========================================================= --}}

    <div class="flex items-center justify-between gap-4">

        <div>

            <div class="flex items-center gap-2 text-xs
                        text-gray-400 mb-2">

                <i class="fa-solid fa-sliders"></i>

                <span>Konfigurasi Sistem</span>

            </div>

            <h1 class="text-2xl font-bold tracking-tight text-gray-900">
                Pengaturan
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Kelola identitas masjid dan konfigurasi tampilan sistem.
            </p>

        </div>

    </div>



    {{-- ========================================================= --}}
    {{-- MAIN GRID --}}
    {{-- ========================================================= --}}

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">


        {{-- ===================================================== --}}
        {{-- LEFT --}}
        {{-- ===================================================== --}}

        <div class="xl:col-span-2">


            <div class="bg-white
                        border border-gray-200
                        rounded-2xl
                        shadow-sm
                        overflow-hidden">


                {{-- CARD HEADER --}}

                <div class="px-6 py-5
                            border-b border-gray-100
                            flex items-center gap-4">

                    <div class="w-11 h-11 rounded-xl
                                bg-emerald-50
                                flex items-center justify-center">

                        <i class="fa-solid fa-mosque
                                  text-emerald-600 text-lg"></i>

                    </div>


                    <div>

                        <h2 class="text-base font-semibold text-gray-900">
                            Identitas Masjid
                        </h2>

                        <p class="text-xs text-gray-500 mt-1">
                            Informasi yang akan digunakan pada sistem
                            dan layar TV masjid.
                        </p>

                    </div>

                </div>



                {{-- FORM --}}

                <form
                    action="{{ route('admin.settings.update') }}"
                    method="POST"
                    enctype="multipart/form-data"
                >

                    @csrf
                    @method('PUT')


                    <div class="p-6 space-y-7">


                        {{-- ===================================== --}}
                        {{-- LOGO --}}
                        {{-- ===================================== --}}

                        <div>

                            <div class="mb-3">

                                <h3 class="text-sm font-semibold text-gray-800">
                                    Logo Masjid
                                </h3>

                                <p class="text-xs text-gray-500 mt-1">
                                    Gunakan logo resmi masjid dengan kualitas
                                    yang jelas.
                                </p>

                            </div>


                            <div class="flex items-center gap-5
                                        p-4
                                        rounded-2xl
                                        border border-gray-100
                                        bg-gray-50/70">


                                {{-- PREVIEW --}}

                                <label
                                    for="logoInput"
                                    class="group
                                           relative
                                           w-24 h-24
                                           shrink-0
                                           rounded-2xl
                                           bg-white
                                           border border-gray-200
                                           overflow-hidden
                                           flex items-center justify-center
                                           cursor-pointer
                                           shadow-sm
                                           hover:border-emerald-300
                                           transition"
                                >

                                    <img
                                        id="logoPreview"
                                        src="{{ auth()->user()->masjid->logo
                                            ? asset('storage/' . auth()->user()->masjid->logo)
                                            : '' }}"
                                        class="w-full h-full object-cover
                                        {{ auth()->user()->masjid->logo
                                            ? ''
                                            : 'hidden' }}"
                                    >


                                    <i
                                        id="defaultLogo"
                                        class="fa-solid fa-mosque
                                               text-3xl
                                               text-emerald-500
                                        {{ auth()->user()->masjid->logo
                                            ? 'hidden'
                                            : '' }}"
                                    ></i>


                                    {{-- HOVER --}}

                                    <div
                                        class="absolute inset-0
                                               bg-black/40
                                               opacity-0
                                               group-hover:opacity-100
                                               transition
                                               flex items-center
                                               justify-center"
                                    >

                                        <i class="fa-solid fa-camera
                                                  text-white"></i>

                                    </div>

                                </label>



                                {{-- INFO LOGO --}}

                                <div class="flex-1">

                                    <label
                                        for="logoInput"
                                        class="inline-flex items-center gap-2
                                               px-4 py-2.5
                                               rounded-xl
                                               bg-emerald-600
                                               hover:bg-emerald-700
                                               text-white
                                               text-sm
                                               font-semibold
                                               cursor-pointer
                                               transition"
                                    >

                                        <i class="fa-solid fa-upload"></i>

                                        Ganti Logo

                                    </label>


                                    <input
                                        type="file"
                                        name="logo"
                                        id="logoInput"
                                        accept="image/png,image/jpeg"
                                        class="hidden"
                                    >


                                    <p class="text-xs text-gray-400 mt-2.5">
                                        PNG atau JPG · Maksimal 2MB
                                    </p>

                                </div>

                            </div>

                        </div>



                        {{-- DIVIDER --}}

                        <div class="border-t border-gray-100"></div>



                        {{-- ===================================== --}}
                        {{-- NAMA --}}
                        {{-- ===================================== --}}

                        <div>

                            <label
                                class="block text-sm
                                       font-semibold
                                       text-gray-800 mb-2"
                            >

                                Nama Masjid

                            </label>


                            <input
                                type="text"
                                value="{{ $masjid->nama ?? '' }}"
                                name="nama"
                                placeholder="Masukkan nama masjid"
                                class="w-full
                                       rounded-xl
                                       border-gray-200
                                       bg-white
                                       px-4 py-3
                                       text-sm
                                       text-gray-800
                                       placeholder:text-gray-400
                                       transition
                                       focus:border-emerald-500
                                       focus:ring-4
                                       focus:ring-emerald-500/10"
                            >


                            <p class="text-xs text-gray-400 mt-2">
                                Nama ini akan digunakan sebagai identitas
                                utama masjid pada sistem.
                            </p>

                        </div>



                        {{-- ===================================== --}}
                        {{-- ALAMAT --}}
                        {{-- ===================================== --}}

                        <div>

                            <label
                                class="block text-sm
                                       font-semibold
                                       text-gray-800 mb-2"
                            >

                                Alamat Lengkap

                            </label>


                            <textarea
                                name="alamat"
                                rows="4"
                                placeholder="Masukkan alamat lengkap masjid"
                                class="w-full
                                       rounded-xl
                                       border-gray-200
                                       bg-white
                                       px-4 py-3
                                       text-sm
                                       text-gray-800
                                       placeholder:text-gray-400
                                       resize-none
                                       transition
                                       focus:border-emerald-500
                                       focus:ring-4
                                       focus:ring-emerald-500/10"
                            >{{ $masjid->alamat ?? '' }}</textarea>


                            <p class="text-xs text-gray-400 mt-2">
                                Pastikan alamat ditulis dengan lengkap
                                agar mudah dikenali.
                            </p>

                        </div>

                    </div>



                    {{-- FORM FOOTER --}}

                    <div class="px-6 py-4
                                bg-gray-50/70
                                border-t border-gray-100
                                flex items-center justify-between
                                gap-4">

                        <p class="hidden sm:block text-xs text-gray-400">
                            Pastikan informasi sudah benar sebelum disimpan.
                        </p>


                        <button
                            type="submit"
                            class="inline-flex items-center gap-2
                                   bg-emerald-600
                                   hover:bg-emerald-700
                                   text-white
                                   font-semibold
                                   text-sm
                                   px-5 py-2.5
                                   rounded-xl
                                   shadow-sm
                                   hover:shadow
                                   transition"
                        >

                            <i class="fa-solid fa-floppy-disk"></i>

                            Simpan Perubahan

                        </button>

                    </div>


                </form>

            </div>

        </div>



        {{-- ===================================================== --}}
        {{-- RIGHT --}}
        {{-- ===================================================== --}}

        <div class="space-y-6">


            {{-- ================================================= --}}
            {{-- STATUS SISTEM --}}
            {{-- ================================================= --}}

            <div class="bg-white
                        border border-gray-200
                        rounded-2xl
                        shadow-sm
                        overflow-hidden">


                <div class="px-5 py-4
                            border-b border-gray-100
                            flex items-center justify-between">

                    <div>

                        <h3 class="text-sm font-semibold text-gray-900">
                            Status Sistem
                        </h3>

                        <p class="text-xs text-gray-500 mt-1">
                            Kondisi layanan saat ini.
                        </p>

                    </div>


                    <span
                        class="inline-flex items-center gap-1.5
                               px-2.5 py-1
                               rounded-full
                               bg-emerald-50
                               border border-emerald-100
                               text-emerald-700
                               text-xs font-semibold"
                    >

                        <span
                            class="w-1.5 h-1.5
                                   rounded-full
                                   bg-emerald-500"
                        ></span>

                        Online

                    </span>

                </div>



                <div class="p-5 space-y-3">


                    {{-- TV --}}

                    <div
                        class="flex items-center gap-3
                               p-3.5
                               rounded-xl
                               bg-gray-50
                               border border-gray-100"
                    >

                        <div
                            class="w-10 h-10
                                   rounded-xl
                                   bg-emerald-50
                                   flex items-center
                                   justify-center
                                   shrink-0"
                        >

                            <i class="fa-solid fa-tv
                                      text-emerald-600"></i>

                        </div>


                        <div class="min-w-0">

                            <p class="text-xs text-gray-500">
                                Sinkronisasi TV
                            </p>

                            <div class="flex items-center gap-2 mt-1">

                                <span
                                    class="w-1.5 h-1.5
                                           rounded-full
                                           bg-emerald-500"
                                ></span>

                                <p class="text-sm
                                          font-semibold
                                          text-gray-800">

                                    Terhubung

                                </p>

                            </div>

                        </div>

                    </div>



                    {{-- UPDATE --}}

                    <div
                        class="flex items-center gap-3
                               p-3.5
                               rounded-xl
                               bg-gray-50
                               border border-gray-100"
                    >

                        <div
                            class="w-10 h-10
                                   rounded-xl
                                   bg-blue-50
                                   flex items-center
                                   justify-center
                                   shrink-0"
                        >

                            <i class="fa-solid fa-clock
                                      text-blue-600"></i>

                        </div>


                        <div>

                            <p class="text-xs text-gray-500">
                                Update terakhir
                            </p>

                            <p class="text-sm
                                      font-semibold
                                      text-gray-800 mt-1">

                                2 menit lalu

                            </p>

                        </div>

                    </div>

                </div>

            </div>



            {{-- ================================================= --}}
            {{-- TIPS --}}
            {{-- ================================================= --}}

            <div
                class="relative overflow-hidden
                       rounded-2xl
                       bg-gradient-to-br
                       from-emerald-600
                       to-emerald-700
                       p-6
                       text-white
                       shadow-sm"
            >

                {{-- Decorative --}}

                <div
                    class="absolute -right-8 -top-8
                           w-32 h-32
                           rounded-full
                           bg-white/10"
                ></div>


                <div
                    class="absolute -right-12 -bottom-12
                           w-40 h-40
                           rounded-full
                           bg-white/5"
                ></div>


                <div class="relative">

                    <div
                        class="w-10 h-10
                               rounded-xl
                               bg-white/15
                               flex items-center
                               justify-center"
                    >

                        <i class="fa-solid fa-lightbulb"></i>

                    </div>


                    <h3 class="font-semibold text-lg mt-5">
                        Tips Pengaturan
                    </h3>


                    <p class="text-sm
                              text-emerald-50
                              mt-2
                              leading-relaxed">

                        Pastikan logo, nama, dan alamat masjid
                        selalu diperbarui agar informasi yang tampil
                        pada layar TV tetap akurat.

                    </p>

                </div>

            </div>



            {{-- ================================================= --}}
            {{-- INFORMASI MASJID --}}
            {{-- ================================================= --}}

            <div
                class="bg-white
                       border border-gray-200
                       rounded-2xl
                       shadow-sm
                       p-5"
            >

                <div class="flex items-center gap-3">

                    <div
                        class="w-10 h-10
                               rounded-xl
                               bg-gray-100
                               flex items-center
                               justify-center"
                    >

                        <i class="fa-solid fa-circle-info
                                  text-gray-500"></i>

                    </div>


                    <div>

                        <p class="text-xs text-gray-500">
                            Masjid aktif
                        </p>

                        <p class="text-sm
                                  font-semibold
                                  text-gray-800 mt-0.5">

                            {{ $masjid->nama ?? 'Masjid' }}

                        </p>

                    </div>

                </div>

            </div>


        </div>

    </div>

</div>



{{-- ============================================================= --}}
{{-- LOGO PREVIEW --}}
{{-- ============================================================= --}}

<script>

document.getElementById('logoInput')
    .addEventListener('change', function(event) {

        const file = event.target.files[0];

        if (file) {

            const reader = new FileReader();

            reader.onload = function(e) {

                const preview =
                    document.getElementById('logoPreview');

                const defaultLogo =
                    document.getElementById('defaultLogo');


                preview.src = e.target.result;

                preview.classList.remove('hidden');

                defaultLogo.classList.add('hidden');

            };

            reader.readAsDataURL(file);

        }

    });

</script>

@endsection