@extends('Admin.layouts.app')

@section('title', 'Pencarian')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div>

        <p class="text-sm font-medium text-emerald-600 mb-1">
            Pencarian
        </p>

        <h1 class="text-2xl font-bold text-gray-900">
            Hasil Pencarian
        </h1>

        @if($keyword)
            <p class="text-sm text-gray-500 mt-2">
                Menampilkan hasil untuk
                <span class="font-semibold text-gray-700">
                    "{{ $keyword }}"
                </span>
            </p>
        @else
            <p class="text-sm text-gray-500 mt-2">
                Masukkan kata yang ingin dicari.
            </p>
        @endif

    </div>


    @if($keyword)

        {{-- =========================================================
             MENU
        ========================================================== --}}

        @if($menus->isNotEmpty())

            <div>

                <h2 class="text-sm font-bold text-gray-700 mb-3">
                    Menu
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

                    @foreach($menus as $menu)

                        <a
                            href="{{ $menu['url'] }}"
                            class="flex items-center gap-4
                            bg-white
                            border border-gray-100
                            rounded-2xl
                            p-4
                            shadow-sm
                            hover:border-emerald-200
                            hover:bg-emerald-50/30
                            transition">

                            <div
                                class="w-11 h-11
                                rounded-xl
                                bg-emerald-50
                                flex items-center justify-center">

                                <i class="fa-solid {{ $menu['icon'] }}
                                text-emerald-600"></i>

                            </div>

                            <div>

                                <p class="text-sm font-semibold text-gray-800">
                                    {{ $menu['name'] }}
                                </p>

                                <p class="text-xs text-gray-400 mt-1">
                                    {{ $menu['description'] }}
                                </p>

                            </div>

                        </a>

                    @endforeach

                </div>

            </div>

        @endif


        {{-- =========================================================
             CONTENT
        ========================================================== --}}

        @if($contents->isNotEmpty())

            <div>

                <h2 class="text-sm font-bold text-gray-700 mb-3">
                    Konten & Pengumuman
                </h2>

                <div class="space-y-3">

                    @foreach($contents as $content)

                        <a
                            href="{{ route('admin.pengumuman.index') }}"
                            class="block bg-white
                            border border-gray-100
                            rounded-2xl
                            p-5
                            shadow-sm
                            hover:border-emerald-200
                            hover:bg-emerald-50/20
                            transition">

                            <div class="flex items-start gap-4">

                                <div
                                    class="w-11 h-11
                                    rounded-xl
                                    bg-gray-50
                                    flex items-center justify-center
                                    flex-shrink-0">

                                    @if($content->type === 'audio')

                                        <i class="fa-solid fa-music
                                        text-purple-500"></i>

                                    @elseif($content->type === 'image')

                                        <i class="fa-solid fa-image
                                        text-blue-500"></i>

                                    @elseif($content->type === 'video')

                                        <i class="fa-solid fa-video
                                        text-red-500"></i>

                                    @else

                                        <i class="fa-solid fa-bullhorn
                                        text-amber-500"></i>

                                    @endif

                                </div>


                                <div class="min-w-0">

                                    <p class="text-sm font-semibold text-gray-800">
                                        {{ $content->title }}
                                    </p>

                                    @if($content->content_text)

                                        <p class="text-sm text-gray-500 mt-1 line-clamp-2">
                                            {{ $content->content_text }}
                                        </p>

                                    @endif

                                    <div class="flex items-center gap-2 mt-2">

                                        <span
                                            class="text-xs
                                            px-2 py-1
                                            rounded-full
                                            bg-gray-100
                                            text-gray-500">

                                            {{ ucfirst($content->type) }}

                                        </span>

                                        <span class="text-xs text-gray-400">

                                            {{ $content->created_at->diffForHumans() }}

                                        </span>

                                    </div>

                                </div>

                            </div>

                        </a>

                    @endforeach

                </div>

            </div>

        @endif


        {{-- =========================================================
             TIDAK ADA HASIL
        ========================================================== --}}

        @if($menus->isEmpty() && $contents->isEmpty())

            <div
                class="bg-white
                border border-gray-100
                rounded-3xl
                shadow-sm
                py-16
                text-center">

                <div
                    class="w-16 h-16
                    mx-auto
                    rounded-2xl
                    bg-gray-50
                    flex items-center justify-center">

                    <i class="fa-solid fa-magnifying-glass
                    text-2xl
                    text-gray-300"></i>

                </div>

                <h3 class="text-sm font-semibold text-gray-700 mt-4">
                    Tidak ada hasil
                </h3>

                <p class="text-xs text-gray-400 mt-1">
                    Coba gunakan kata kunci yang berbeda.
                </p>

            </div>

        @endif

    @endif

</div>

@endsection