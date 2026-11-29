@extends('Admin.layouts.app')

@section('title', 'Pengumuman')

@section('content')

<div class="flex items-center justify-between mb-6">

    <div>
        <h2 class="text-2xl font-bold text-gray-800">
            Konten
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Kelola konten yang tampil di portal dan layar TV masjid.
        </p>
    </div>

    <a
        href="{{ route('admin.pengumuman.create') }}"
        class="px-4 py-2 rounded-md bg-emerald-700 text-white text-sm font-medium hover:bg-emerald-800 transition"
    >
        <i class="fa-solid fa-plus mr-1"></i>
        Tambah Konten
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

            <p class="text-sm">
                Belum ada pengumuman.
                Klik "Tambah Konten" untuk membuat yang pertama.
            </p>

        </div>

    @else

        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-gray-50 text-gray-500 text-xs uppercase">

                    <tr>

                        {{-- Media --}}
                        <th class="text-left px-6 py-3 w-32">
                            Media
                        </th>

                        {{-- Judul --}}
                        <th class="text-left px-6 py-3">
                            Judul
                        </th>

                        {{-- Urutan --}}
                        <th class="text-center px-6 py-3 w-32">
                            Urutan Tampil
                        </th>

                        {{-- Durasi --}}
                        <th class="text-center px-6 py-3 w-28">
                            Durasi
                        </th>

                        {{-- Status --}}
                        <th class="text-left px-6 py-3 w-36">
                            Status
                        </th>

                        {{-- Aksi --}}
                        <th class="text-right px-6 py-3 w-36">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-100">

                    @foreach ($pengumuman as $item)

                        <tr class="hover:bg-gray-50 transition">

                            {{-- ================================================= --}}
                            {{-- MEDIA --}}
                            {{-- ================================================= --}}

                            <td class="px-6 py-4">

                                @if ($item->type === 'image')

                                    <span class="text-gray-700 font-medium">
                                        Gambar
                                    </span>

                                @elseif ($item->type === 'video')

                                    <span class="text-gray-700 font-medium">
                                        Video
                                    </span>

                                @elseif ($item->type === 'audio')

                                    <span class="text-gray-700 font-medium">
                                        Audio
                                    </span>

                                @elseif ($item->type === 'quote')

                                    <span class="text-gray-700 font-medium">
                                        Teks
                                    </span>

                                @elseif ($item->type === 'youtube')

    <span class="text-red-600 font-medium">
        Video YouTube
    </span>

@elseif ($item->type === 'stream')

    <span class="text-red-600 font-medium">
        Live Streaming
    </span>

                                @else

                                    <span class="text-gray-400">
                                        -
                                    </span>

                                @endif

                            </td>


                            {{-- ================================================= --}}
                            {{-- JUDUL --}}
                            {{-- ================================================= --}}

                            <td class="px-6 py-4">

                                <p class="font-medium text-gray-800">
                                    {{ $item->title }}
                                </p>

                                @if ($item->content_text)

                                    <p class="text-xs text-gray-500 line-clamp-1 mt-1">
                                        {{ $item->content_text }}
                                    </p>

                                @endif

                            </td>


                            {{-- ================================================= --}}
                            {{-- URUTAN TAMPIL --}}
                            {{-- ================================================= --}}

                            <td class="px-6 py-4 text-center">

                                <span class="inline-flex items-center justify-center min-w-8 h-8 px-2 rounded-md bg-gray-100 text-gray-700 font-semibold">

                                    {{ $item->order_number }}

                                </span>

                            </td>


                            {{-- ================================================= --}}
                            {{-- DURASI --}}
                            {{-- ================================================= --}}

                            <td class="px-6 py-4 text-center">

                                @if ($item->duration !== null)

                                    <span class="text-gray-700">
                                        {{ $item->duration }} detik
                                    </span>

                                @else

                                    <span class="text-gray-400">
                                        -
                                    </span>

                                @endif

                            </td>


                            {{-- ================================================= --}}
                            {{-- STATUS --}}
                            {{-- ================================================= --}}

                            <td class="px-6 py-4">

                                @if ($item->is_active)

                                    <span class="px-2 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-medium">
                                        Tampil di TV
                                    </span>

                                @else

                                    <span class="px-2 py-1 rounded-full bg-gray-100 text-gray-500 text-xs font-medium">
                                        Nonaktif
                                    </span>

                                @endif

                            </td>


                            {{-- ================================================= --}}
                            {{-- AKSI --}}
                            {{-- ================================================= --}}

                            <td class="px-6 py-4 text-right">

                                <div class="flex items-center justify-end gap-3">

                                    {{-- Edit --}}

                                    <a
                                        href="{{ route('admin.pengumuman.edit', $item->id) }}"
                                        class="text-emerald-600 hover:text-emerald-800 text-xs font-medium"
                                    >

                                        <i class="fa-solid fa-pen-to-square"></i>

                                        Edit

                                    </a>


                                    {{-- Hapus --}}

                                    <form
                                        action="{{ route('admin.pengumuman.destroy', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Hapus pengumuman ini?');"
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

        </div>

    @endif

</div>

@endsection