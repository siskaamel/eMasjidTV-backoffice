@extends('Admin.layouts.app')

@section('title', 'Tampilan Mode Sholat')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Tampilan Mode Sholat
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Atur tulisan yang akan ditampilkan pada TV ketika sedang berlangsung sholat.
        </p>
    </div>


    {{-- Success Message --}}
    @if(session('success'))
        <div
            class="rounded-xl border border-green-200 bg-green-50
                   px-4 py-3 text-sm text-green-700"
        >
            {{ session('success') }}
        </div>
    @endif


    {{-- Error Message --}}
    @if($errors->any())
        <div
            class="rounded-xl border border-red-200 bg-red-50
                   px-4 py-3 text-sm text-red-700"
        >

            <div class="mb-1 font-semibold">
                Terdapat kesalahan:
            </div>

            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>
                        {{ $error }}
                    </li>
                @endforeach
            </ul>

        </div>
    @endif


    {{-- Form --}}
    <form
        action="{{ route('admin.settings.tampilan-mode-sholat.update') }}"
        method="POST"
        class="space-y-6"
    >

        @csrf

        @method('PUT')


        {{-- Card --}}
        <div
            class="rounded-2xl border border-gray-200
                   bg-white shadow-sm"
        >

            {{-- Card Header --}}
            <div
                class="border-b border-gray-100
                       px-6 py-5"
            >

                <h2 class="text-lg font-semibold text-gray-800">
                    Tulisan Saat Sholat
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Tulisan ini akan ditampilkan pada TV ketika
                    memasuki Mode Sholat.
                </p>

            </div>


            {{-- Card Content --}}
            <div class="p-6">

                <label
                    for="prayer_mode_text"
                    class="mb-2 block text-sm font-semibold text-gray-700"
                >
                    Tulisan yang Ditampilkan
                </label>


                <textarea
                    id="prayer_mode_text"
                    name="prayer_mode_text"
                    rows="8"
                    maxlength="1000"
                    required
                    class="w-full rounded-xl border border-gray-300
                           bg-white px-4 py-3
                           text-sm text-gray-800
                           outline-none
                           transition
                           focus:border-emerald-500
                           focus:ring-2 focus:ring-emerald-100"
                    placeholder="Contoh:

MOHON MENJAGA KETENANGAN

SHOLAT SEDANG BERLANGSUNG

HARAP TIDAK BERBICARA"
                >{{ old('prayer_mode_text', $masjid->prayer_mode_text ?? '') }}</textarea>


                {{-- Validation Error --}}
                @error('prayer_mode_text')
                    <p class="mt-2 text-xs text-red-600">
                        {{ $message }}
                    </p>
                @enderror


                <div
                    class="mt-2 flex items-center
                           justify-between"
                >

                    <p class="text-xs text-gray-500">
                        Maksimal 1000 karakter.
                    </p>

                    <p
                        id="character-count"
                        class="text-xs text-gray-500"
                    >
                        0 / 1000
                    </p>

                </div>

            </div>

        </div>


        {{-- Button --}}
        <div class="flex justify-end">

            <button
                type="submit"
                class="inline-flex items-center
                       justify-center
                       rounded-xl
                       bg-emerald-600
                       px-6 py-3
                       text-sm font-semibold
                       text-white
                       shadow-sm
                       transition
                       hover:bg-emerald-700
                       focus:outline-none
                       focus:ring-2
                       focus:ring-emerald-300"
            >

                Simpan Perubahan

            </button>

        </div>

    </form>

</div>


{{-- Character Counter --}}
<script>

    document.addEventListener('DOMContentLoaded', function () {

        const textarea =
            document.getElementById('prayer_mode_text');

        const counter =
            document.getElementById('character-count');


        function updateCounter() {

            const length =
                textarea.value.length;

            counter.textContent =
                length + ' / 1000';

        }


        textarea.addEventListener(
            'input',
            updateCounter
        );


        updateCounter();

    });

</script>

@endsection