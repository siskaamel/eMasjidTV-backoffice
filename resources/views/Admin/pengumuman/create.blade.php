@extends('Admin.layouts.app')

@section('title','Tambah Pengumuman')

@section('content')

{{-- Breadcrumb --}}
<div class="flex items-center gap-2 mb-6 text-sm">
    <a href="{{ route('admin.pengumuman.index') }}" class="text-gray-500 hover:text-emerald-700">Pengumuman</a>
    <span class="text-gray-400">&rsaquo;</span>
    <span class="text-gray-700">Tambah Baru</span>
</div>

{{-- Heading --}}
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Tambah Konten Slideshow TV</h2>
    <p class="text-sm text-gray-500 mt-1">
        Pilih jenis konten untuk ditampilkan secara bergantian di layar TV masjid.
    </p>
</div>

@if (session('success'))
    <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-4 py-3">
        {{ session('success') }}
    </div>
@endif

{{-- Form Container --}}
<div class="max-w-2xl">
    <form action="{{ route('admin.pengumuman.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">

        @csrf

        {{-- Pilih Jenis Konten --}}
        <div class="mb-4">
            <label class="block text-xs font-semibold text-gray-700 mb-1">Jenis Konten Slideshow</label>
            <select name="type" id="content-type-select"
                class="w-full h-10 px-3 rounded-md border border-gray-300 text-sm outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600/20 bg-white">
                <option value="quote">📝 Teks / Pengumuman / Kutipan</option>
                <option value="image">🖼️ Gambar / Poster / Foto</option>
                <option value="video">🎥 Video Kajian / Dakwah</option>
                <option value="audio">🔊 Suara / Murottal / Audio</option>
            </select>
        </div>

        {{-- Group Judul & Isi Teks (Khusus Teks) --}}
        <div id="section-text-group">
            <div class="mb-4">
                <label class="block text-xs font-medium text-gray-700 mb-1">Judul Konten</label>
                <input
                    type="text"
                    name="title"
                    id="input-title"
                    value="{{ old('title') }}"
                    placeholder="Contoh: Kajian Rutin Ahad"
                    class="w-full h-10 px-3 rounded-md border border-gray-300 text-sm outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600/20">
            </div>

            <div class="mb-4">
                <label class="block text-xs font-medium text-gray-700 mb-1">Isi Pengumuman / Teks</label>
                <textarea
                    name="content_text"
                    rows="5"
                    placeholder="Tuliskan detail pengumuman (mendukung baris baru/Enter)..."
                    class="w-full px-3 py-2 rounded-md border border-gray-300 text-sm outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600/25">{{ old('content_text') }}</textarea>
            </div>
        </div>

        {{-- Group Input Judul & File Media (Khusus Gambar, Video, Audio) --}}
        <div id="section-media-group" style="display: none;">
            <div class="mb-4">
                <label class="block text-xs font-medium text-gray-700 mb-1">Judul Konten</label>
                <input
                    type="text"
                    name="media_title"
                    id="input-media-title"
                    value="{{ old('media_title') }}"
                    placeholder="Contoh: Poster Kajian Akbar"
                    class="w-full h-10 px-3 rounded-md border border-gray-300 text-sm outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600/20">
            </div>

            <div class="mb-5">
                <label class="block text-xs font-medium text-gray-700 mb-1" id="file-label-title">Unggah File Media</label>
                
                <div class="flex items-center gap-2">
                    <label for="media-file" id="dropzone-box"
                        class="flex-1 h-28 border border-dashed border-gray-300 rounded-md flex flex-col items-center justify-center cursor-pointer hover:bg-gray-50 transition p-3 text-center">
                        <svg class="w-6 h-6 text-gray-400 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 16a4 4 0 01-.88-7.903A5.002 5.002 0 0116.9 6H17a4 4 0 010 8h-1m-4-4v8m0-8l-3 3m3-3l3 3"/>
                        </svg>
                        <span class="text-xs font-medium text-emerald-700 truncate max-w-full px-2" id="file-filename">
                            Klik untuk unggah file atau tarik ke sini
                        </span>
                        <span class="text-[10px] text-gray-400 mt-0.5" id="file-hint">Mendukung File Media</span>
                    </label>

                    {{-- Tombol Batal/Hapus File yang sudah dipilih --}}
                    <button type="button" id="btn-clear-file" class="hidden px-3 h-28 bg-red-50 border border-red-200 text-red-600 rounded-md hover:bg-red-100 transition flex flex-col items-center justify-center text-xs font-medium">
                        <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Batal
                    </button>
                </div>

                <input id="media-file" type="file" name="file_path" class="hidden">

                {{-- Warning khusus frontend (muncul instan tanpa reload) --}}
                <div id="file-size-warning" class="hidden mt-2 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs flex items-center gap-2">
                    <span>⚠️</span>
                    <span id="warning-text">Ukuran file terlalu besar! Maksimal ukuran yang diizinkan adalah 50 MB.</span>
                </div>

                {{-- Kotak Preview File (Gambar/Video) secara langsung --}}
                <div id="preview-box" class="mt-3 hidden">
                    <p class="text-[11px] font-medium text-gray-500 mb-1">Pratinjau (Preview):</p>
                    <div class="relative w-full h-48 bg-black rounded-md overflow-hidden border border-gray-200 flex items-center justify-center">
                        <img id="image-preview" src="" alt="Preview Gambar" class="w-full h-full object-contain hidden">
                        <video id="video-preview" src="" controls class="w-full h-full object-contain hidden"></video>
                    </div>
                </div>
            </div>
        </div>

        {{-- Toggle Tampil TV --}}
        <div class="mb-6">
            <div class="flex items-center justify-between bg-gray-50 border border-gray-200 rounded-md px-4 py-3">
                <div>
                    <p class="text-xs font-medium text-gray-700">Tampilkan di TV</p>
                    <p class="text-[11px] text-gray-500">Tayangkan konten ini secara otomatis di layar TV masjid.</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" class="sr-only peer" checked>
                    <div class="w-9 h-5 bg-gray-300 rounded-full peer peer-checked:bg-emerald-700
                            after:content-[''] after:absolute after:top-[2px] after:left-[2px]
                            after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all
                            peer-checked:after:translate-x-4 relative"></div>
                </label>
            </div>
        </div>

        {{-- Buttons --}}
        <div class="flex justify-end gap-2">
            <a href="{{ route('admin.pengumuman.index') }}"
                class="px-4 py-2 rounded-md border border-emerald-700 text-emerald-700 text-xs font-medium hover:bg-emerald-50 transition">
                Batal
            </a>
            <button type="submit" id="submit-btn"
                class="px-4 py-2 rounded-md bg-emerald-700 text-white text-xs font-medium hover:bg-emerald-800 transition">
                Simpan & Masukkan Slideshow
            </button>
        </div>
    </form>
</div>

<script>
    const typeSelect = document.getElementById('content-type-select');
    const sectionTextGroup = document.getElementById('section-text-group');
    const sectionMediaGroup = document.getElementById('section-media-group');
    const fileHint = document.getElementById('file-hint');
    const fileLabelTitle = document.getElementById('file-label-title');
    const mediaInput = document.getElementById('media-file');
    const posterLabel = document.getElementById('file-filename');
    const inputTitle = document.getElementById('input-title');
    const inputMediaTitle = document.getElementById('input-media-title');
    const submitBtn = document.getElementById('submit-btn');
    
    const warningBox = document.getElementById('file-size-warning');
    const warningText = document.getElementById('warning-text');
    const clearFileBtn = document.getElementById('btn-clear-file');
    const dropzoneBox = document.getElementById('dropzone-box');

    const previewBox = document.getElementById('preview-box');
    const imagePreview = document.getElementById('image-preview');
    const videoPreview = document.getElementById('video-preview');

    const MAX_SIZE_MB = 50;
    const MAX_SIZE_BYTES = MAX_SIZE_MB * 1024 * 1024; // 50MB dalam bytes

    function updateFormVisibility() {
        const val = typeSelect.value;
        
        // Reset form file saat ganti jenis konten
        resetFileSelection();

        if (val === 'quote') {
            sectionTextGroup.style.display = 'block';
            sectionMediaGroup.style.display = 'none';
            inputTitle.required = true;
            if(inputMediaTitle) inputMediaTitle.required = false;
        } else {
            sectionTextGroup.style.display = 'none';
            sectionMediaGroup.style.display = 'block';
            inputTitle.required = false;
            if(inputMediaTitle) inputMediaTitle.required = true;

            if (val === 'image') {
                fileHint.textContent = 'Format: PNG, JPG, JPEG, GIF (Maks. 50MB)';
                fileLabelTitle.textContent = 'Unggah File Gambar / Poster / Foto';
                mediaInput.setAttribute('accept', '.png,.jpg,.jpeg,.gif');
            } else if (val === 'video') {
                fileHint.textContent = 'Format: MP4, MOV, AVI (Maks. 50MB)';
                fileLabelTitle.textContent = 'Unggah File Video Kajian / Dakwah';
                mediaInput.setAttribute('accept', '.mp4,.mov,.avi');
            } else if (val === 'audio') {
                fileHint.textContent = 'Format: MP3, WAV, AAC, MPEG(Maks. 50MB)';
                fileLabelTitle.textContent = 'Unggah File Suara / Murottal';
                mediaInput.setAttribute('accept', '.mp3,.wav,.aac,.mpeg');
            }
        }
    }

    function resetFileSelection() {
        mediaInput.value = '';
        posterLabel.textContent = 'Klik untuk unggah file atau tarik ke sini';
        previewBox.classList.add('hidden');
        imagePreview.classList.add('hidden');
        videoPreview.classList.add('hidden');
        imagePreview.src = '';
        videoPreview.src = '';
        
        warningBox.classList.add('hidden');
        clearFileBtn.classList.add('hidden');
        dropzoneBox.classList.remove('border-red-400', 'bg-red-50');
        
        // Aktifkan kembali tombol simpan
        submitBtn.disabled = false;
        submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
    }

    typeSelect.addEventListener('change', updateFormVisibility);
    updateFormVisibility();

    // Event saat tombol Batal File diklik admin
    clearFileBtn.addEventListener('click', function () {
        resetFileSelection();
    });

    // Deteksi instan begitu file dipilih oleh admin
    mediaInput.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;

        // Cek Ukuran File secara instan (Frontend)
        if (file.size > MAX_SIZE_BYTES) {
            const currentSizeMB = (file.size / (1024 * 1024)).toFixed(1);
            warningText.textContent = `Ukuran file terlalu besar (${currentSizeMB} MB)! Maksimal ukuran yang diizinkan adalah ${MAX_SIZE_MB} MB.`;
            warningBox.classList.remove('hidden');
            
            dropzoneBox.classList.add('border-red-400', 'bg-red-50');
            posterLabel.textContent = file.name;
            clearFileBtn.classList.remove('hidden');
            
            // Kunci tombol simpan agar tidak bisa diklik
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
            
            // Sembunyikan preview karena file kebesaran
            previewBox.classList.add('hidden');
            return;
        }

        // Jika ukuran file aman (<= 50MB)
        warningBox.classList.add('hidden');
        dropzoneBox.classList.remove('border-red-400', 'bg-red-50');
        clearFileBtn.classList.remove('hidden');
        posterLabel.textContent = file.name;

        // Buka kunci tombol simpan
        submitBtn.disabled = false;
        submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');

        // Tampilkan Preview Media
        const fileURL = URL.createObjectURL(file);
        previewBox.classList.remove('hidden');

        if (typeSelect.value === 'image') {
            imagePreview.src = fileURL;
            imagePreview.classList.remove('hidden');
            videoPreview.classList.add('hidden');
        } else if (typeSelect.value === 'video') {
            videoPreview.src = fileURL;
            videoPreview.classList.remove('hidden');
            imagePreview.classList.add('hidden');
        } else {
            previewBox.classList.add('hidden');
        }
    });
</script>

@endsection