@extends('superadmin.layouts.app')

@section('title', 'Edit Perangkat')

@section('content')

<div class="max-w-4xl mx-auto space-y-6">

    {{-- HEADER --}}
    <div>

        <a href="{{ route('superadmin.devices.show', $device) }}"
           class="inline-flex items-center gap-2 text-sm
                  text-slate-400 hover:text-emerald-400
                  mb-3 transition">

            <i class="fa-solid fa-arrow-left"></i>

            Kembali

        </a>

        <h1 class="text-2xl font-bold text-white">
            Edit Perangkat
        </h1>

        <p class="text-sm text-slate-400 mt-1">
            Perbarui informasi perangkat TV yang terdaftar.
        </p>

    </div>


    {{-- ERROR --}}
    @if ($errors->any())

        <div class="bg-red-500/10
                    border border-red-500/20
                    rounded-xl p-4">

            <div class="flex gap-3">

                <i class="fa-solid fa-circle-exclamation
                          text-red-400 mt-0.5"></i>

                <div>

                    <p class="text-sm font-semibold text-red-400">
                        Terdapat kesalahan
                    </p>

                    <ul class="mt-1 text-xs text-red-300
                               list-disc list-inside space-y-1">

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


    {{-- FORM --}}
    <form action="{{ route('superadmin.devices.update', $device) }}"
          method="POST"
          class="space-y-6">

        @csrf

        @method('PUT')


        {{-- INFORMASI PERANGKAT --}}
        <div class="bg-slate-900 rounded-xl
                    border border-slate-800
                    shadow-sm overflow-hidden">

            {{-- HEADER CARD --}}
            <div class="px-5 py-4
                        border-b border-slate-800">

                <h2 class="text-sm font-semibold text-white">
                    Informasi Perangkat
                </h2>

                <p class="text-xs text-slate-500 mt-1">
                    Informasi dasar perangkat TV.
                </p>

            </div>


            <div class="p-5 space-y-5">


                {{-- MASJID --}}
                <div>

                    <label
                        for="masjid_id"
                        class="block text-xs font-medium
                               text-slate-300 mb-1.5">

                        Masjid

                    </label>

                    <select
                        id="masjid_id"
                        name="masjid_id"
                        required
                        class="w-full rounded-lg
                               bg-slate-800
                               border border-slate-700
                               text-slate-100 text-sm
                               focus:border-emerald-500
                               focus:ring-emerald-500"
                    >

                        @foreach($masjids as $masjid)

                            <option
                                value="{{ $masjid->id }}"
                                class="bg-slate-800 text-white"
                                @selected(
                                    old(
                                        'masjid_id',
                                        $device->masjid_id
                                    ) == $masjid->id
                                )
                            >

                                {{ $masjid->nama }}

                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- NAMA PERANGKAT --}}
                <div>

                    <label
                        for="nama"
                        class="block text-xs font-medium
                               text-slate-300 mb-1.5">

                        Nama Perangkat

                    </label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama', $device->nama) }}"
                        required
                        maxlength="255"
                        class="w-full rounded-lg
                               bg-slate-800
                               border border-slate-700
                               text-slate-100 text-sm
                               placeholder-slate-500
                               focus:border-emerald-500
                               focus:ring-emerald-500"
                        placeholder="Contoh: TV Utama"
                    >

                    <p class="text-[11px] text-slate-500 mt-1">
                        Gunakan nama yang mudah dikenali oleh pengelola.
                    </p>

                </div>


                {{-- DEVICE CODE --}}
                <div>

                    <label
                        for="device_code"
                        class="block text-xs font-medium
                               text-slate-300 mb-1.5">

                        Device Code

                    </label>

                    <input
                        type="text"
                        id="device_code"
                        value="{{ $device->device_code }}"
                        readonly
                        class="w-full rounded-lg
                               border border-slate-700
                               bg-slate-800/70
                               text-slate-500 text-sm
                               cursor-not-allowed"
                    >

                    <p class="text-[11px] text-slate-500 mt-1">

                        Device Code merupakan identitas unik perangkat
                        dan tidak dapat diubah.

                    </p>

                </div>


                {{-- STATUS --}}
                <div>

                    <label class="block text-xs font-medium
                                  text-slate-300 mb-2">

                        Status Perangkat

                    </label>

                    <label class="inline-flex items-center gap-3
                                  cursor-pointer">

                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            @checked(
                                old(
                                    'is_active',
                                    $device->is_active
                                )
                            )
                            class="rounded
                                   border-slate-600
                                   bg-slate-800
                                   text-emerald-600
                                   focus:ring-emerald-500"
                        >

                        <span class="text-sm text-slate-300">

                            Perangkat aktif

                        </span>

                    </label>

                    <p class="text-[11px] text-slate-500 mt-1">

                        Perangkat nonaktif tidak dianggap sebagai
                        perangkat aktif dalam sistem.

                    </p>

                </div>

            </div>

        </div>


        {{-- INFORMASI KONEKSI --}}
        <div class="bg-slate-900 rounded-xl
                    border border-slate-800
                    shadow-sm overflow-hidden">

            <div class="px-5 py-4
                        border-b border-slate-800">

                <h2 class="text-sm font-semibold text-white">
                    Informasi Koneksi
                </h2>

                <p class="text-xs text-slate-500 mt-1">
                    Informasi koneksi terakhir perangkat TV.
                </p>

            </div>


            <div class="p-5">

                <div class="flex flex-col sm:flex-row
                            sm:items-center
                            sm:justify-between
                            gap-4 p-4 rounded-lg
                            bg-slate-800/70
                            border border-slate-700">


                    {{-- STATUS SAAT INI --}}
                    <div>

                        <p class="text-xs text-slate-500">
                            Status saat ini
                        </p>

                        @if($device->isOnline())

                            <p class="mt-1 text-sm font-medium
                                      text-emerald-400">

                                <span class="inline-block w-2 h-2
                                             rounded-full
                                             bg-emerald-500
                                             mr-1"></span>

                                Online

                            </p>

                        @else

                            <p class="mt-1 text-sm font-medium
                                      text-slate-400">

                                <span class="inline-block w-2 h-2
                                             rounded-full
                                             bg-slate-500
                                             mr-1"></span>

                                Offline

                            </p>

                        @endif

                    </div>


                    {{-- LAST SEEN --}}
                    <div class="text-left sm:text-right">

                        <p class="text-xs text-slate-500">
                            Terakhir terhubung
                        </p>

                        <p class="mt-1 text-sm text-slate-300">

                            {{ $device->last_seen_at
                                ? $device->last_seen_at->diffForHumans()
                                : 'Belum pernah terhubung'
                            }}

                        </p>

                    </div>

                </div>

            </div>

        </div>


        {{-- ACTION --}}
        <div class="flex items-center justify-end gap-3">

            {{-- BATAL --}}
            <a
                href="{{ route('superadmin.devices.show', $device) }}"
                class="px-4 py-2.5 rounded-lg
                       border border-slate-700
                       bg-slate-900
                       text-sm font-medium
                       text-slate-300
                       hover:bg-slate-800
                       hover:text-white
                       transition"
            >

                Batal

            </a>


            {{-- SIMPAN --}}
            <button
                type="submit"
                class="inline-flex items-center gap-2
                       px-5 py-2.5 rounded-lg
                       bg-emerald-600
                       text-white
                       text-sm font-medium
                       hover:bg-emerald-500
                       transition"
            >

                <i class="fa-solid fa-save"></i>

                Simpan Perubahan

            </button>

        </div>

    </form>

</div>

@endsection