@extends('Admin.layouts.app')

@section('title', 'Profil Admin')

@section('content')
<div class="min-h-full bg-gray-50">

    {{-- PAGE HEADER --}}
    <div class="mb-6">
        <div class="flex items-center gap-2 text-sm text-gray-400 mb-2">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-emerald-600 transition">
                Dashboard
            </a>
            <i class="fa-solid fa-chevron-right text-[10px]"></i>
            <span class="text-gray-500">Profil Admin</span>
        </div>

        <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 flex items-center justify-center">
                <i class="fa-solid fa-user text-emerald-600"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Profil Admin</h1>
                <p class="text-sm text-gray-400 mt-0.5">Informasi akun administrator.</p>
            </div>
        </div>
    </div>

    

    {{-- PROFILE CARD --}}
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">

        {{-- Identity --}}
        <div class="px-6 py-6 border-b border-gray-100 flex items-center gap-4">
            <div class="w-16 h-16 rounded-full bg-emerald-700 text-white flex items-center justify-center font-bold text-2xl flex-shrink-0">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="min-w-0">
                <h2 class="text-xl font-bold text-gray-800">
                    {{ auth()->user()->name }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    {{ auth()->user()->email }}
                </p>
            </div>
        </div>

        {{-- INFORMASI AKUN --}}
        <div class="p-6">
            <div class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-emerald-50/60 border border-emerald-100 mb-5">
                <div class="w-9 h-9 rounded-xl bg-white flex items-center justify-center shadow-sm">
                    <i class="fa-solid fa-user text-emerald-600 text-sm"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-gray-800">Informasi Akun</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Informasi administrator yang sedang masuk.</p>
                </div>
            </div>

            <div class="divide-y divide-gray-100">
                <div class="flex items-center gap-4 py-4">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-user text-emerald-600"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs text-gray-400">Nama</p>
                        <p class="text-sm font-semibold text-gray-700 mt-1">{{ auth()->user()->name }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-4 py-4">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-envelope text-blue-600"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs text-gray-400">Email</p>
                        <p class="text-sm font-semibold text-gray-700 mt-1 break-all">{{ auth()->user()->email }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-4 py-4">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-mosque text-emerald-600"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs text-gray-400">Masjid</p>
                        <p class="text-sm font-semibold text-gray-700 mt-1">{{ $masjid?->nama ?? 'Belum terhubung' }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-4 py-4">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-user-shield text-blue-600"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs text-gray-400">Peran</p>
                        <p class="text-sm font-semibold text-gray-700 mt-1">Administrator</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- KEAMANAN AKUN --}}
        <div class="px-6 pb-6">
            <div class="border border-gray-100 rounded-2xl overflow-hidden">
                <div class="px-5 py-4 bg-gray-50 border-b border-gray-100 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center">
                        <i class="fa-solid fa-lock text-emerald-600"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-gray-800">Keamanan Akun</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Kelola keamanan akun administrator.</p>
                    </div>
                </div>

                <div class="px-5 py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-key text-amber-500"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Ganti Password</p>
                            <p class="text-xs text-gray-400 mt-1">Perbarui password akun Anda.</p>
                        </div>
                    </div>

                    <a href="{{ route('admin.account.password.edit') }}"
                       class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition shadow-sm">
                        <i class="fa-solid fa-key text-xs"></i>
                        <span>Ganti Password</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection