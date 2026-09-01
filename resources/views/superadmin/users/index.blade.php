@extends('superadmin.layouts.app')

@section('title', 'Pengguna')

@section('content')

<div class="space-y-6">

    {{-- =========================================================
         HEADER
    ========================================================== --}}
    <div class="flex flex-col sm:flex-row sm:items-center
                sm:justify-between gap-4">

        <div>

            <h1 class="text-2xl font-bold text-white">
                Pengguna
            </h1>

            <p class="mt-1 text-sm text-slate-400">
                Kelola akun Super Admin dan Admin Masjid.
            </p>

        </div>


        {{-- TAMBAH PENGGUNA --}}
        <a href="{{ route('superadmin.users.create') }}"
           class="inline-flex items-center justify-center
                  gap-2 px-4 py-2.5
                  rounded-lg
                  bg-emerald-600
                  text-white
                  text-sm font-medium
                  hover:bg-emerald-500
                  transition
                  shadow-lg
                  shadow-emerald-900/20">

            <i class="fa-solid fa-plus"></i>

            Tambah Pengguna

        </a>

    </div>


    {{-- =========================================================
         ALERT SUCCESS
    ========================================================== --}}
    @if (session('success'))

        <div class="flex items-start gap-3
                    p-4
                    rounded-xl
                    bg-emerald-950/40
                    border border-emerald-900/60
                    text-emerald-400">

            <div class="w-8 h-8
                        rounded-lg
                        bg-emerald-900/50
                        flex items-center
                        justify-center
                        shrink-0">

                <i class="fa-solid fa-circle-check"></i>

            </div>

            <div>

                <p class="text-sm font-medium text-emerald-300">
                    Berhasil
                </p>

                <p class="text-sm text-emerald-400/80 mt-0.5">
                    {{ session('success') }}
                </p>

            </div>

        </div>

    @endif


    {{-- =========================================================
         ALERT ERROR
    ========================================================== --}}
    @if (session('error'))

        <div class="flex items-start gap-3
                    p-4
                    rounded-xl
                    bg-red-950/40
                    border border-red-900/60
                    text-red-400">

            <div class="w-8 h-8
                        rounded-lg
                        bg-red-900/50
                        flex items-center
                        justify-center
                        shrink-0">

                <i class="fa-solid fa-circle-exclamation"></i>

            </div>

            <div>

                <p class="text-sm font-medium text-red-300">
                    Terjadi Kesalahan
                </p>

                <p class="text-sm text-red-400/80 mt-0.5">
                    {{ session('error') }}
                </p>

            </div>

        </div>

    @endif


    {{-- =========================================================
         VALIDATION ERROR
    ========================================================== --}}
    @if ($errors->any())

        <div class="p-4
                    rounded-xl
                    bg-red-950/40
                    border border-red-900/60
                    text-red-400">

            <div class="flex items-start gap-3">

                <div class="w-8 h-8
                            rounded-lg
                            bg-red-900/50
                            flex items-center
                            justify-center
                            shrink-0">

                    <i class="fa-solid fa-circle-exclamation"></i>

                </div>

                <div>

                    <p class="text-sm font-semibold text-red-300">
                        Terdapat kesalahan:
                    </p>

                    <ul class="mt-2 text-sm text-red-400/80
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


    {{-- =========================================================
         TABLE CARD
    ========================================================== --}}
    <div class="bg-slate-900
                rounded-xl
                border border-slate-800
                shadow-xl
                overflow-hidden">


        {{-- =====================================================
             TABLE HEADER
        ====================================================== --}}
        <div class="px-5 py-4
                    border-b border-slate-800">

            <div class="flex items-center
                        justify-between">

                <div>

                    <div class="flex items-center gap-3">

                        <div class="w-9 h-9
                                    rounded-lg
                                    bg-emerald-900/30
                                    border border-emerald-900/50
                                    flex items-center
                                    justify-center">

                            <i class="fa-solid fa-users
                                      text-emerald-400
                                      text-sm">
                            </i>

                        </div>

                        <div>

                            <h2 class="text-sm
                                       font-semibold
                                       text-white">

                                Daftar Pengguna

                            </h2>

                            <p class="text-xs
                                      text-slate-500
                                      mt-0.5">

                                Total {{ $users->total() }} pengguna

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- =====================================================
             RESPONSIVE TABLE
        ====================================================== --}}
        <div class="overflow-x-auto">

            <table class="w-full text-sm">


                {{-- TABLE HEAD --}}
                <thead class="bg-slate-950/50
                              border-b border-slate-800">

                    <tr>

                        <th class="px-5 py-3
                                   text-left
                                   text-[11px]
                                   font-semibold
                                   text-slate-500
                                   uppercase
                                   tracking-wider">

                            Pengguna

                        </th>


                        <th class="px-5 py-3
                                   text-left
                                   text-[11px]
                                   font-semibold
                                   text-slate-500
                                   uppercase
                                   tracking-wider">

                            Role

                        </th>


                        <th class="px-5 py-3
                                   text-left
                                   text-[11px]
                                   font-semibold
                                   text-slate-500
                                   uppercase
                                   tracking-wider">

                            Masjid

                        </th>


                        <th class="px-5 py-3
                                   text-left
                                   text-[11px]
                                   font-semibold
                                   text-slate-500
                                   uppercase
                                   tracking-wider">

                            Dibuat

                        </th>


                        <th class="px-5 py-3
                                   text-right
                                   text-[11px]
                                   font-semibold
                                   text-slate-500
                                   uppercase
                                   tracking-wider">

                            Aksi

                        </th>

                    </tr>

                </thead>


                {{-- =================================================
                     TABLE BODY
                ================================================== --}}
                <tbody class="divide-y divide-slate-800">


                    @forelse ($users as $user)

                        <tr class="hover:bg-slate-800/50
                                   transition">


                            {{-- =====================================
                                 USER
                            ====================================== --}}
                            <td class="px-5 py-4">

                                <div class="flex items-center gap-3">


                                    {{-- AVATAR --}}
                                    <div class="w-10 h-10
                                                rounded-full
                                                bg-emerald-900/40
                                                border border-emerald-800/50
                                                text-emerald-400
                                                flex items-center
                                                justify-center
                                                font-semibold
                                                shrink-0">

                                        {{ strtoupper(
                                            substr($user->name, 0, 1)
                                        ) }}

                                    </div>


                                    {{-- INFO --}}
                                    <div class="min-w-0">

                                        <p class="font-medium
                                                  text-slate-200
                                                  truncate">

                                            {{ $user->name }}

                                        </p>

                                        <p class="text-xs
                                                  text-slate-500
                                                  mt-0.5
                                                  truncate">

                                            {{ $user->email }}

                                        </p>

                                    </div>

                                </div>

                            </td>


                            {{-- =====================================
                                 ROLE
                            ====================================== --}}
                            <td class="px-5 py-4">

                                @if ($user->role === 'super_admin')

                                    <span class="inline-flex
                                                 items-center
                                                 gap-1.5
                                                 px-2.5 py-1
                                                 rounded-full
                                                 bg-purple-900/30
                                                 border border-purple-800/50
                                                 text-purple-400
                                                 text-xs
                                                 font-medium">

                                        <i class="fa-solid
                                                  fa-shield-halved">
                                        </i>

                                        Super Admin

                                    </span>


                                @elseif ($user->role === 'admin_masjid')

                                    <span class="inline-flex
                                                 items-center
                                                 gap-1.5
                                                 px-2.5 py-1
                                                 rounded-full
                                                 bg-blue-900/30
                                                 border border-blue-800/50
                                                 text-blue-400
                                                 text-xs
                                                 font-medium">

                                        <i class="fa-solid
                                                  fa-user-tie">
                                        </i>

                                        Admin Masjid

                                    </span>


                                @else

                                    <span class="inline-flex
                                                 items-center
                                                 px-2.5 py-1
                                                 rounded-full
                                                 bg-slate-800
                                                 border border-slate-700
                                                 text-slate-400
                                                 text-xs
                                                 font-medium">

                                        {{ $user->role }}

                                    </span>

                                @endif

                            </td>


                            {{-- =====================================
                                 MASJID
                            ====================================== --}}
                            <td class="px-5 py-4">

                                @if ($user->masjid)

                                    <div class="flex items-center gap-2">

                                        <div class="w-7 h-7
                                                    rounded-md
                                                    bg-slate-800
                                                    flex items-center
                                                    justify-center">

                                            <i class="fa-solid fa-mosque
                                                      text-slate-500
                                                      text-xs">
                                            </i>

                                        </div>

                                        <span class="text-slate-300">

                                            {{ $user->masjid->nama }}

                                        </span>

                                    </div>

                                @else

                                    <span class="text-slate-600">
                                        —
                                    </span>

                                @endif

                            </td>


                            {{-- =====================================
                                 CREATED
                            ====================================== --}}
                            <td class="px-5 py-4">

                                <div class="flex items-center gap-2">

                                    <i class="fa-regular fa-calendar
                                              text-slate-600">
                                    </i>

                                    <span class="text-slate-400">

                                        {{ $user->created_at
                                            ? $user->created_at->format('d M Y')
                                            : '—'
                                        }}

                                    </span>

                                </div>

                            </td>


                            {{-- =====================================
                                 ACTIONS
                            ====================================== --}}
                            <td class="px-5 py-4">

                                <div class="flex items-center
                                            justify-end gap-1.5">


                                    {{-- DETAIL --}}
                                    <a href="{{ route(
                                            'superadmin.users.show',
                                            $user
                                        ) }}"
                                       title="Detail"
                                       class="w-9 h-9
                                              rounded-lg
                                              flex items-center
                                              justify-center
                                              text-slate-500
                                              hover:text-emerald-400
                                              hover:bg-emerald-900/20
                                              transition">

                                        <i class="fa-solid fa-eye"></i>

                                    </a>


                                    {{-- EDIT --}}
                                    <a href="{{ route(
                                            'superadmin.users.edit',
                                            $user
                                        ) }}"
                                       title="Edit"
                                       class="w-9 h-9
                                              rounded-lg
                                              flex items-center
                                              justify-center
                                              text-slate-500
                                              hover:text-blue-400
                                              hover:bg-blue-900/20
                                              transition">

                                        <i class="fa-solid fa-pen"></i>

                                    </a>


                                    {{-- DELETE --}}
                                    @if ($user->id !== auth()->id())

                                        <form method="POST"
                                              action="{{ route(
                                                  'superadmin.users.destroy',
                                                  $user
                                              ) }}"
                                              onsubmit="return confirm(
                                                  'Yakin ingin menghapus pengguna ini?'
                                              )">

                                            @csrf

                                            @method('DELETE')

                                            <button type="submit"
                                                    title="Hapus"
                                                    class="w-9 h-9
                                                           rounded-lg
                                                           flex items-center
                                                           justify-center
                                                           text-slate-500
                                                           hover:text-red-400
                                                           hover:bg-red-900/20
                                                           transition">

                                                <i class="fa-solid fa-trash"></i>

                                            </button>

                                        </form>

                                    @endif

                                </div>

                            </td>

                        </tr>


                    @empty

                        {{-- =========================================
                             EMPTY STATE
                        ========================================== --}}
                        <tr>

                            <td colspan="5"
                                class="px-5 py-14 text-center">

                                <div class="flex flex-col
                                            items-center">


                                    <div class="w-14 h-14
                                                rounded-xl
                                                bg-slate-800
                                                border border-slate-700
                                                flex items-center
                                                justify-center">

                                        <i class="fa-solid fa-users
                                                  text-slate-600
                                                  text-xl">
                                        </i>

                                    </div>


                                    <p class="mt-4
                                              text-sm
                                              font-medium
                                              text-slate-400">

                                        Belum ada pengguna

                                    </p>


                                    <p class="mt-1
                                              text-xs
                                              text-slate-600">

                                        Tambahkan pengguna untuk mulai
                                        mengelola akun.

                                    </p>


                                    <a href="{{ route(
                                            'superadmin.users.create'
                                        ) }}"
                                       class="mt-4
                                              inline-flex
                                              items-center
                                              gap-2
                                              px-3.5 py-2
                                              rounded-lg
                                              bg-emerald-600
                                              text-white
                                              text-xs
                                              font-medium
                                              hover:bg-emerald-500
                                              transition">

                                        <i class="fa-solid fa-plus"></i>

                                        Tambah Pengguna

                                    </a>

                                </div>

                            </td>

                        </tr>

                    @endforelse


                </tbody>

            </table>

        </div>


        {{-- =====================================================
             PAGINATION
        ====================================================== --}}
        @if ($users->hasPages())

            <div class="px-5 py-4
                        border-t border-slate-800">

                {{ $users->links() }}

            </div>

        @endif

    </div>


    {{-- =========================================================
         FOOTER INFO
    ========================================================== --}}
    <div class="flex items-center
                justify-between
                text-[11px]
                text-slate-600
                px-1">

        <p>
            eMasjid TV Super Admin
        </p>

        <p>
            Manajemen Pengguna
        </p>

    </div>

</div>

@endsection