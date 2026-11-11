@extends('Admin.layouts.app')

@section('title','Tambah Teks Berjalan')

@section('content')

<div class="flex items-center gap-2 mb-6 text-sm">
    <a href="{{ route('admin.running-text.index') }}" class="text-gray-500 hover:text-emerald-700">Teks Berjalan</a>
    <span class="text-gray-400">&rsaquo;</span>
    <span class="text-gray-700">Tambah Baru</span>
</div>

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Tambah Teks Berjalan</h2>
    <p class="text-sm text-gray-500 mt-1">
        Teks ini akan tampil berjalan (marquee) di bagian bawah layar TV masjid.
    </p>
</div>

@if (session('success'))
    <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-4 py-3">
        {{ session('success') }}
    </div>
@endif

<div class="max-w-2xl">
    <form action="{{ route('admin.running-text.store') }}"
          method="POST"
          class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">

        @csrf

        <div class="mb-4">
            <label class="block text-xs font-medium text-gray-700 mb-1">Isi Teks Berjalan</label>
            <textarea
                name="text"
                rows="4"
                placeholder="Contoh: Selamat datang di Masjid Al-Ikhlas, mari makmurkan masjid dengan sholat berjamaah."
                class="w-full px-3 py-2 rounded-md border border-gray-300 text-sm outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600/25">{{ old('text') }}</textarea>
            @error('text')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label class="block text-xs font-medium text-gray-700 mb-1">Urutan Tampil</label>
            <input
                type="number"
                name="order_number"
                min="1"
                value="{{ old('order_number', 1) }}"
                class="w-32 h-10 px-3 rounded-md border border-gray-300 text-sm outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600/20">
            <p class="text-[11px] text-gray-500 mt-1">Semakin kecil angka, semakin dulu tampil kalau ada beberapa teks aktif.</p>
        </div>

        <div class="mb-6">
            <div class="flex items-center justify-between bg-gray-50 border border-gray-200 rounded-md px-4 py-3">
                <div>
                    <p class="text-xs font-medium text-gray-700">Tampilkan di TV</p>
                    <p class="text-[11px] text-gray-500">Aktifkan supaya teks ini ikut berjalan di layar TV.</p>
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

        <div class="flex justify-end gap-2">
            <a href="{{ route('admin.running-text.index') }}"
                class="px-4 py-2 rounded-md border border-emerald-700 text-emerald-700 text-xs font-medium hover:bg-emerald-50 transition">
                Batal
            </a>
            <button type="submit"
                class="px-4 py-2 rounded-md bg-emerald-700 text-white text-xs font-medium hover:bg-emerald-800 transition">
                Simpan Teks Berjalan
            </button>
        </div>
    </form>
</div>

@endsection