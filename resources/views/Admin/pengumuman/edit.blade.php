@extends('Admin.layouts.app')

@section('title', 'Edit Konten')

@section('content')

{{-- Breadcrumb --}}

<div class="flex items-center gap-2 mb-6 text-sm">

    <a
        href="{{ route('admin.pengumuman.index') }}"
        class="text-gray-500 hover:text-emerald-700"
    >
        Konten
    </a>

    <span class="text-gray-400">&rsaquo;</span>

    <span class="text-gray-700">Edit</span>

</div>

{{-- Heading --}}

<div class="mb-6">

    <h2 class="text-2xl font-bold text-gray-800">
        Edit Konten Slideshow TV
    </h2>

    <p class="text-sm text-gray-500 mt-1">
        Perbarui informasi konten yang ditampilkan pada slideshow TV masjid.
    </p>

</div>

@if ($errors->any())

    <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3">

        <ul class="list-disc list-inside">

            @foreach ($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif


<div class="max-w-2xl">

    <form
        action="{{ route('admin.pengumuman.update', $pengumuman->id) }}"
        method="POST"
        enctype="multipart/form-data"
        class="bg-white rounded-xl shadow-sm border border-gray-100 p-6"
    >

        @csrf

        @method('PUT')


        {{-- =========================================================
            JENIS KONTEN
        ========================================================== --}}

        <div class="mb-4">

            <label class="block text-xs font-semibold text-gray-700 mb-1">
                Jenis Konten Slideshow
            </label>

            <select
    name="type"
    id="content-type-select"
    class="w-full h-10 px-3 rounded-md border border-gray-300 text-sm outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600/20 bg-white"
>
    <option value="quote" {{ old('type', $pengumuman->type) === 'quote' ? 'selected' : '' }}>
        📝 Teks / Pengumuman / Kutipan
    </option>

    <option value="image" {{ old('type', $pengumuman->type) === 'image' ? 'selected' : '' }}>
        🖼️ Gambar / Poster / Foto
    </option>

    <option value="video" {{ old('type', $pengumuman->type) === 'video' ? 'selected' : '' }}>
        🎥 Video Kajian / Dakwah
    </option>

    <option value="audio" {{ old('type', $pengumuman->type) === 'audio' ? 'selected' : '' }}>
        🔊 Suara / Murottal / Audio
    </option>

    <option value="youtube" {{ old('type', $pengumuman->type) === 'youtube' ? 'selected' : '' }}>
        ▶️ Video YouTube
    </option>

    <option value="stream" {{ old('type', $pengumuman->type) === 'stream' ? 'selected' : '' }}>
        📡 Live Streaming YouTube
    </option>
</select>

        </div>


        {{-- =========================================================
            JUDUL
        ========================================================== --}}

        <div class="mb-4">

            <label class="block text-xs font-medium text-gray-700 mb-1">
                Judul Konten
            </label>

            <input
                type="text"
                name="title"
                value="{{ old('title', $pengumuman->title) }}"
                placeholder="Contoh: Kajian Rutin Ahad"
                required
                class="w-full h-10 px-3 rounded-md border border-gray-300 text-sm outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600/20"
            >

        </div>


        {{-- =========================================================
            ISI TEKS
        ========================================================== --}}

        <div
            id="section-text-group"
            class="mb-4"
        >

            <label class="block text-xs font-medium text-gray-700 mb-1">
                Isi Pengumuman / Teks
            </label>

            <textarea
                name="content_text"
                rows="5"
                placeholder="Tuliskan detail pengumuman..."
                class="w-full px-3 py-2 rounded-md border border-gray-300 text-sm outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600/20"
            >{{ old('content_text', $pengumuman->content_text) }}</textarea>

        </div>

        {{-- URL YOUTUBE / LIVE STREAMING --}}

<div id="section-url-group" class="mb-4" style="display: none;">

    <label
        id="url-label-title"
        class="block text-xs font-medium text-gray-700 mb-1"
    >
        URL Konten
    </label>

    <input
        type="url"
        name="content_text"
        id="input-content-url"
        value="{{ old('content_text', $pengumuman->content_text) }}"
        placeholder="https://www.youtube.com/watch?v=..."
        disabled
        class="w-full h-10 px-3 rounded-md border border-gray-300 text-sm outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600/20"
    >

    <p id="url-hint" class="text-[11px] text-gray-400 mt-1">
        Masukkan URL konten YouTube.
    </p>

</div>




        {{-- =========================================================
            MEDIA
        ========================================================== --}}

        <div
            id="section-media-group"
            class="mb-5"
        >

            {{-- File Lama --}}

            @if ($pengumuman->file_path)

                <div class="mb-4">

                    <p class="text-xs font-medium text-gray-700 mb-2">
                        Media Saat Ini
                    </p>


                    @if ($pengumuman->type === 'image')

                        <img
                            src="{{ asset('storage/' . $pengumuman->file_path) }}"
                            alt="Media saat ini"
                            class="w-full max-h-60 object-contain rounded-md border border-gray-200 bg-gray-50"
                        >

                    @elseif ($pengumuman->type === 'video')

                        <video
                            src="{{ asset('storage/' . $pengumuman->file_path) }}"
                            controls
                            class="w-full max-h-60 rounded-md border border-gray-200 bg-black"
                        ></video>

                    @elseif ($pengumuman->type === 'audio')

                        <audio
                            src="{{ asset('storage/' . $pengumuman->file_path) }}"
                            controls
                            class="w-full"
                        ></audio>

                    @endif

                </div>

            @endif


            {{-- Upload File Baru --}}

            <div>

                <label class="block text-xs font-medium text-gray-700 mb-1">
                    Ganti File Media
                </label>

                <input
                    id="media-file"
                    type="file"
                    name="file_path"
                    class="w-full text-sm border border-gray-300 rounded-md p-2"
                >

                <p class="text-[11px] text-gray-400 mt-1">
                    Kosongkan jika tidak ingin mengganti file.
                    Maksimal 100 MB.
                </p>

            </div>

        </div>


        {{-- =========================================================
            DURASI & URUTAN
        ========================================================== --}}

        <div class="grid grid-cols-2 gap-4 mb-4">

            <div>

                <label class="block text-xs font-medium text-gray-700 mb-1">
                    Durasi Tampil (detik)
                </label>

                <input
                    type="number"
                    name="duration"
                    min="1"
                    max="600"
                    value="{{ old('duration', $pengumuman->duration) }}"
                    placeholder="10"
                    class="w-full h-10 px-3 rounded-md border border-gray-300 text-sm outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600/20"
                >

                <p class="text-[11px] text-gray-400 mt-1">
                    Berapa lama konten ini tampil sebelum berganti
                    (1–600 detik).
                </p>

            </div>


            <div>

                <label class="block text-xs font-medium text-gray-700 mb-1">
                    Urutan Tampil
                </label>

                <input
                    type="number"
                    name="order_number"
                    min="1"
                    value="{{ old('order_number', $pengumuman->order_number) }}"
                    class="w-full h-10 px-3 rounded-md border border-gray-300 text-sm outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600/20"
                >

                <p class="text-[11px] text-gray-400 mt-1">
                    Konten lain otomatis bergeser menyesuaikan urutan baru.
                </p>

            </div>

        </div>


        {{-- =========================================================
            TAMPILKAN DI TV
        ========================================================== --}}

        <div class="mb-6">

            <div class="flex items-center justify-between bg-gray-50 border border-gray-200 rounded-md px-4 py-3">

                <div>

                    <p class="text-xs font-medium text-gray-700">
                        Tampilkan di TV
                    </p>

                    <p class="text-[11px] text-gray-500">
                        Tayangkan konten ini secara otomatis di layar TV masjid.
                    </p>

                </div>

                <label class="relative inline-flex items-center cursor-pointer">

                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        class="sr-only peer"
                        {{ old('is_active', $pengumuman->is_active) ? 'checked' : '' }}
                    >

                    <div class="w-9 h-5 bg-gray-300 rounded-full peer peer-checked:bg-emerald-700
                        after:content-[''] after:absolute after:top-[2px] after:left-[2px]
                        after:bg-white after:rounded-full after:h-4 after:w-4
                        after:transition-all peer-checked:after:translate-x-4 relative">
                    </div>

                </label>

            </div>

        </div>


        {{-- =========================================================
            BUTTON
        ========================================================== --}}

        <div class="flex justify-end gap-2">

            <a
                href="{{ route('admin.pengumuman.index') }}"
                class="px-4 py-2 rounded-md border border-emerald-700 text-emerald-700 text-xs font-medium hover:bg-emerald-50 transition"
            >
                Batal
            </a>

            <button
                type="submit"
                class="px-4 py-2 rounded-md bg-emerald-700 text-white text-xs font-medium hover:bg-emerald-800 transition"
            >
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>


{{-- =========================================================
    TOGGLE FIELD BERDASARKAN TYPE
========================================================== --}}

<script>
    const typeSelect = document.getElementById('content-type-select');

    const sectionTextGroup = document.getElementById('section-text-group');
    const sectionUrlGroup = document.getElementById('section-url-group');
    const sectionMediaGroup = document.getElementById('section-media-group');

    const textInput = document.querySelector(
        '#section-text-group textarea[name="content_text"]'
    );

    const urlInput = document.getElementById('input-content-url');
    const urlLabelTitle = document.getElementById('url-label-title');
    const urlHint = document.getElementById('url-hint');

    const mediaInput = document.getElementById('media-file');

    function updateFormVisibility() {
        const type = typeSelect.value;

        const isQuote = type === 'quote';
        const isYoutube = type === 'youtube';
        const isStream = type === 'stream';

        const isUrlContent = isYoutube || isStream;
        const isFileContent = ['image', 'video', 'audio'].includes(type);

        // Tampilkan bagian sesuai jenis konten
        sectionTextGroup.style.display = isQuote ? 'block' : 'none';
        sectionUrlGroup.style.display = isUrlContent ? 'block' : 'none';
        sectionMediaGroup.style.display = isFileContent ? 'block' : 'none';

        // Aktifkan hanya input yang digunakan
        textInput.disabled = !isQuote;
        textInput.required = isQuote;

        urlInput.disabled = !isUrlContent;
        urlInput.required = isUrlContent;

        mediaInput.disabled = !isFileContent;
        mediaInput.required = false;

        if (isYoutube) {
            urlLabelTitle.textContent = 'URL Video YouTube';
            urlInput.placeholder =
                'https://www.youtube.com/watch?v=...';

            urlHint.textContent =
                'Masukkan link video YouTube yang ingin ditampilkan di TV.';
        }

        if (isStream) {
            urlLabelTitle.textContent = 'URL Live Streaming YouTube';
            urlInput.placeholder =
                'https://www.youtube.com/watch?v=...';

            urlHint.textContent =
                'Masukkan URL live streaming YouTube yang ingin ditampilkan di TV.';
        }
    }

    typeSelect.addEventListener('change', updateFormVisibility);

    updateFormVisibility();
</script>

@endsection