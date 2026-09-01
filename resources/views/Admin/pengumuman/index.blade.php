@extends('Admin.layouts.app')

@section('title','Pengumuman')

@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Pengumuman</h2>
        <p class="text-sm text-gray-500 mt-1">Kelola pengumuman yang tampil di portal dan layar TV masjid.</p>
    </div>
    <a href="{{ route('admin.pengumuman.create') }}"
       class="px-4 py-2 rounded-md bg-emerald-700 text-white text-sm font-medium hover:bg-emerald-800 transition">
        <i class="fa-solid fa-plus mr-1"></i> Tambah Pengumuman
    </a>
</div>

@if (session('success'))
    <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-4 py-3">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

    @if ($pengumuman->isEmpty())

        <div class="p-10 text-center text-gray-500">
            <i class="fa-solid fa-bullhorn text-3xl mb-3 text-gray-300"></i>
            <p class="text-sm">Belum ada pengumuman. Klik "Tambah Pengumuman" untuk membuat yang pertama.</p>
        </div>

    @else

        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                <tr>
                    <th class="text-left px-6 py-3 w-28">Media</th>
                    <th class="text-left px-6 py-3">Judul</th>
                    <th class="text-left px-6 py-3">Status</th>
                    <th class="text-right px-6 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($pengumuman as $item)
                    <tr>
                        {{-- Kolom Pratinjau Gambar / Video --}}
                        <td class="px-6 py-4">
                            @if($item->type === 'image' && !empty($item->file_path))
                                <img src="{{ asset('storage/' . $item->file_path) }}" 
                                     alt="Preview" 
                                     class="w-16 h-12 object-cover rounded-md border border-gray-200 shadow-sm"
                                     onerror="this.onerror=null; this.src='https://via.placeholder.com/150?text=Error';">
                           @elseif($item->type === 'video' && !empty($item->file_path))
                                <video src="{{ asset('storage/' . $item->file_path) }}" 
                                     class="w-16 h-12 object-cover rounded-md border border-gray-200 shadow-sm bg-black" 
                                     muted preload="metadata">
                                </video>
                            @elseif($item->type === 'audio')
                                <div class="w-16 h-12 bg-emerald-50 rounded-md border border-emerald-200 flex items-center justify-center text-emerald-700 text-[10px] font-bold">
                                    🔊 AUDIO
                                </div>
                            @else
                                <div class="w-16 h-12 bg-gray-100 rounded-md border border-gray-200 flex items-center justify-center text-gray-400 text-[10px] font-semibold">
                                    TEKS
                                </div>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            <p class="font-medium text-gray-800">{{ $item->title }}</p>
                            <p class="text-xs text-gray-500 line-clamp-1">{{ $item->content_text }}</p>
                        </td>
                        <td class="px-6 py-4">
                            @if ($item->is_active)
                                <span class="px-2 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-medium">Tampil di TV</span>
                            @else
                                <span class="px-2 py-1 rounded-full bg-gray-100 text-gray-500 text-xs font-medium">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <form action="{{ route('admin.pengumuman.destroy', $item->id) }}" method="POST"
                                  onsubmit="return confirm('Hapus pengumuman ini?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-medium">
                                    <i class="fa-solid fa-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @endif

</div>

@endsection