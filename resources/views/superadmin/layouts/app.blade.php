<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Super Admin') - eMasjid TV
    </title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

</head>

<body class="bg-slate-950 text-slate-200">

<div class="min-h-screen flex">

    {{-- ==========================================================
         SIDEBAR
    =========================================================== --}}

    <aside class="w-64 bg-slate-900 border-r border-slate-800
                  fixed inset-y-0 left-0 z-40">

        {{-- LOGO --}}

        <div class="h-16 px-5 flex items-center
                    border-b border-slate-800">

            <div class="w-9 h-9 rounded-lg
                        bg-emerald-600
                        flex items-center justify-center
                        shadow-lg shadow-emerald-900/30">

                <i class="fa-solid fa-mosque text-white"></i>

            </div>

            <div class="ml-3">

                <p class="font-bold text-white">
                    eMasjid TV
                </p>

                <p class="text-[10px] text-slate-500">
                    Super Admin
                </p>

            </div>

        </div>


        {{-- MENU --}}

        <nav class="p-3 space-y-1">

            <p class="px-3 pt-3 pb-2
                      text-[10px] font-semibold
                      uppercase tracking-wider
                      text-slate-600">

                Utama

            </p>


            {{-- DASHBOARD --}}

            <a href="{{ route('superadmin.dashboard') }}"
               class="flex items-center gap-3 px-3 py-2.5
                      rounded-lg text-sm font-medium transition

                      {{ request()->routeIs('superadmin.dashboard')
                            ? 'bg-emerald-600/15 text-emerald-400 border border-emerald-500/10'
                            : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">

                <i class="fa-solid fa-chart-pie w-5"></i>

                Dashboard

            </a>


            <p class="px-3 pt-5 pb-2
                      text-[10px] font-semibold
                      uppercase tracking-wider
                      text-slate-600">

                Manajemen

            </p>


            {{-- MASJID --}}

            <a href="{{ route('superadmin.masjids.index') }}"
               class="flex items-center gap-3 px-3 py-2.5
                      rounded-lg text-sm font-medium transition

                      {{ request()->routeIs('superadmin.masjids.*')
                            ? 'bg-emerald-600/15 text-emerald-400 border border-emerald-500/10'
                            : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">

                <i class="fa-solid fa-mosque w-5"></i>

                Kelola Masjid

            </a>


            {{-- USERS --}}

            <a href="{{ route('superadmin.users.index') }}"
               class="flex items-center gap-3 px-3 py-2.5
                      rounded-lg text-sm font-medium transition

                      {{ request()->routeIs('superadmin.users.*')
                            ? 'bg-emerald-600/15 text-emerald-400 border border-emerald-500/10'
                            : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">

                <i class="fa-solid fa-users w-5"></i>

                Pengguna

            </a>


            {{-- DEVICES --}}

            <a href="{{ route('superadmin.devices.index') }}"
               class="flex items-center gap-3 px-3 py-2.5
                      rounded-lg text-sm font-medium transition

                      {{ request()->routeIs('superadmin.devices.*')
                            ? 'bg-emerald-600/15 text-emerald-400 border border-emerald-500/10'
                            : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">

                <i class="fa-solid fa-tv w-5"></i>

                Perangkat

            </a>


            <p class="px-3 pt-5 pb-2
                      text-[10px] font-semibold
                      uppercase tracking-wider
                      text-slate-600">

                Sistem

            </p>


            {{-- MONITORING --}}

            <a href="{{ route('superadmin.monitoring.index') }}"
               class="flex items-center gap-3 px-3 py-2.5
                      rounded-lg text-sm font-medium transition

                      {{ request()->routeIs('superadmin.monitoring.*')
                            ? 'bg-emerald-600/15 text-emerald-400 border border-emerald-500/10'
                            : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">

                <i class="fa-solid fa-signal w-5"></i>

                Monitoring

            </a>


            {{-- SETTINGS --}}

            <a href="{{ route('superadmin.settings.index') }}"
               class="flex items-center gap-3 px-3 py-2.5
                      rounded-lg text-sm font-medium transition

                      {{ request()->routeIs('superadmin.settings.*')
                            ? 'bg-emerald-600/15 text-emerald-400 border border-emerald-500/10'
                            : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">

                <i class="fa-solid fa-gear w-5"></i>

                Pengaturan

            </a>

        </nav>


        {{-- USER --}}

        <div class="absolute bottom-0 left-0 right-0
                    p-3 border-t border-slate-800">

            <div class="flex items-center gap-3 px-2 py-2">

                <div class="w-9 h-9 rounded-full
                            bg-emerald-500/10
                            flex items-center justify-center">

                    <i class="fa-solid fa-user-shield
                              text-emerald-400">
                    </i>

                </div>

                <div class="min-w-0 flex-1">

                    <p class="text-xs font-semibold text-white truncate">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="text-[10px] text-slate-500">
                        Super Admin
                    </p>

                </div>


                <form method="POST"
                      action="{{ route('logout') }}">

                    @csrf

                    <button type="submit"
                            title="Logout"
                            class="text-slate-500
                                   hover:text-red-400
                                   transition">

                        <i class="fa-solid fa-right-from-bracket"></i>

                    </button>

                </form>

            </div>

        </div>

    </aside>


    {{-- ==========================================================
         MAIN
    =========================================================== --}}

    <div class="flex-1 ml-64">


        {{-- HEADER --}}

        <header class="h-16 bg-slate-900/80
                       border-b border-slate-800
                       flex items-center justify-between
                       px-6 sticky top-0 z-30
                       backdrop-blur">

            <div>

                <p class="text-xs text-slate-500">
                    Panel Administrasi
                </p>

                <p class="text-sm font-semibold text-slate-200">
                    eMasjid TV
                </p>

            </div>


            <div class="flex items-center gap-4">

                <div class="flex items-center gap-2">

                    <span class="relative flex h-2.5 w-2.5">

                        <span class="animate-ping absolute
                                     inline-flex h-full w-full
                                     rounded-full bg-emerald-400
                                     opacity-50">
                        </span>

                        <span class="relative inline-flex
                                     rounded-full h-2.5 w-2.5
                                     bg-emerald-500">
                        </span>

                    </span>

                    <span class="text-xs text-slate-400">
                        Sistem Aktif
                    </span>

                </div>

            </div>

        </header>


        {{-- CONTENT --}}

        <main class="p-6">

            @yield('content')

        </main>

    </div>

</div>

</body>
</html>