@extends('Admin.layouts.app')

@section('title','Teks Berjalan')

@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Teks Berjalan</h2>
        <p class="text-sm text-gray-500 mt-1">Kelola teks berjalan (running text) yang tampil di layar TV masjid.</p>
    </div>
    <a href="{{ route('admin.running-text.create') }}"
       class="px-4 py-2 rounded-md bg-emerald-700 text-white text-sm font-medium hover:bg-emerald-800 transition">
        <i class="fa-solid fa-plus mr-1"></i> Tambah Teks
    </a>
</div>

@if (session('success'))
    <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-4 py-3">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

    @if ($runningTexts->isEmpty())

        <div class="p-10 text-center text-gray-500">
            <i class="fa-solid fa-rectangle-ad text-3xl mb-3 text-gray-300"></i>
            <p class="text-sm">Belum ada teks berjalan. Klik "Tambah Teks" untuk membuat yang pertama.</p>
        </div>

    @else

        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                <tr>
                    <th class="text-left px-6 py-3 w-16">Urutan Tampil</th>
                    <th class="text-left px-6 py-3">Isi Teks</th>
                    <th class="text-left px-6 py-3 w-36">Status</th>
                    <th class="text-right px-6 py-3 w-40">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($runningTexts as $item)
                    <tr>
                        <td class="px-6 py-4 text-gray-500 font-medium">
                            {{ $item->order_number }}
                        </td>

                        <td class="px-6 py-4">
                            <p class="text-gray-800 line-clamp-2">{{ $item->text }}</p>
                        </td>

                        <td class="px-6 py-4">
                            @if ($item->is_active)
                                <span class="px-2 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-medium">Tampil di TV</span>
                            @else
                                <span class="px-2 py-1 rounded-full bg-gray-100 text-gray-500 text-xs font-medium">Nonaktif</span>
                            @endif
                        </td>

                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-3">

                                
                                                                    
                            <a href="{{ route('admin.running-text.edit', $item->id) }}"
                                    class="text-emerald-600 hover:text-emerald-800 text-xs font-medium"
                                >
                                    <i class="fa-solid fa-pen-to-square"></i>
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.running-text.destroy', $item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Hapus teks berjalan ini?');"
                                    class="inline"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="text-red-500 hover:text-red-700 text-xs font-medium"
                                    >
                                        <i class="fa-solid fa-trash"></i>
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @endif

</div>

@endsection