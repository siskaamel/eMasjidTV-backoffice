<aside class="w-72 h-full shrink-0 bg-white border-r flex flex-col hidden md:flex">
    {{-- ========================================================= --}}
    {{-- HEADER / IDENTITAS MASJID --}}
    {{-- ========================================================= --}}

    <div class="p-6 border-b">

        <div class="flex items-center gap-3">

            <div
                class="w-14 h-14 rounded-xl
                       bg-emerald-50
                       flex items-center justify-center
                       overflow-hidden
                       border border-emerald-100"
            >

                @if(auth()->user()->masjid && auth()->user()->masjid->logo)

                    <img
                        src="{{ asset('storage/' . auth()->user()->masjid->logo) }}"
                        alt="Logo Masjid"
                        class="w-full h-full object-cover"
                    >

                @else

                    <i
                        class="fa-solid fa-mosque
                               text-2xl text-emerald-700"
                    ></i>

                @endif

            </div>

            <div class="min-w-0">

                <h2 class="font-bold text-gray-800 truncate">
                    {{ auth()->user()->masjid->nama ?? 'Masjid Al-Huda' }}
                </h2>

                <p class="text-sm text-gray-500">
                    Portal Admin
                </p>

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- NAVIGATION --}}
    {{-- ========================================================= --}}

    <nav class="flex-1 p-5 space-y-2 overflow-y-auto">

        {{-- ===================================================== --}}
        {{-- 1. BERANDA --}}
        {{-- ===================================================== --}}

        <a
            href="{{ route('admin.dashboard') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition
            {{ request()->routeIs('admin.dashboard')
                ? 'bg-emerald-50 text-emerald-700 font-semibold'
                : 'text-gray-600 hover:bg-gray-100' }}"
        >

            <i class="fa-solid fa-house w-5 text-center"></i>

            <span>
                Beranda
            </span>

        </a>


        {{-- ===================================================== --}}
        {{-- 2. KONTEN --}}
        {{-- ===================================================== --}}

        <a
            href="{{ route('admin.pengumuman.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition
            {{ request()->routeIs('admin.pengumuman.*')
                ? 'bg-emerald-50 text-emerald-700 font-semibold'
                : 'text-gray-600 hover:bg-gray-100' }}"
        >

            <i class="fa-solid fa-bullhorn w-5 text-center"></i>

            <span>
                Konten
            </span>

        </a>


        {{-- ===================================================== --}}
        {{-- 3. TEKS BERJALAN --}}
        {{-- ===================================================== --}}

        <a
            href="{{ route('admin.running-text.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition
            {{ request()->routeIs('admin.running-text.*')
                ? 'bg-emerald-50 text-emerald-700 font-semibold'
                : 'text-gray-600 hover:bg-gray-100' }}"
        >

            <i class="fa-solid fa-scroll w-5 text-center"></i>

            <span>
                Teks Berjalan
            </span>

        </a>


        {{-- ===================================================== --}}
        {{-- 4. GANTI TEMA --}}
        {{-- ===================================================== --}}

        <a
            href="{{ route('admin.kelola-tv.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition
            {{ request()->routeIs('admin.kelola-tv.*')
                ? 'bg-emerald-50 text-emerald-700 font-semibold'
                : 'text-gray-600 hover:bg-gray-100' }}"
        >

            <i class="fa-solid fa-tv w-5 text-center"></i>

            <span>
                Ganti Tema
            </span>

        </a>


        {{-- ===================================================== --}}
        {{-- 5. PENGATURAN --}}
        {{-- ===================================================== --}}

        @php
            $pengaturanAktif =
                request()->routeIs('admin.settings.*');
        @endphp

        <div>

            {{-- HEADER DROPDOWN PENGATURAN --}}

            <button
                type="button"
                id="pengaturanToggle"
                class="w-full flex items-center justify-between gap-3
                       px-4 py-3 rounded-xl transition
                       {{ $pengaturanAktif
                            ? 'bg-emerald-50 text-emerald-700 font-semibold'
                            : 'text-gray-600 hover:bg-gray-100' }}"
            >

                <div class="flex items-center gap-3">

                    <i class="fa-solid fa-gear w-5 text-center"></i>

                    <span>
                        Pengaturan
                    </span>

                </div>

                <i
                    id="pengaturanChevron"
                    class="fa-solid fa-chevron-down text-xs transition-transform duration-200
                    {{ $pengaturanAktif ? 'rotate-180' : '' }}"
                ></i>

            </button>


            
                {{-- ================================================= --}}
                {{-- SUBMENU PENGATURAN --}}
                {{-- ================================================= --}}

                <div
                    id="pengaturanSubmenu"
                    class="mt-1 ml-4 pl-4 border-l border-gray-200 space-y-1
                    {{ $pengaturanAktif ? '' : 'hidden' }}"
                >

                    {{-- ================================================= --}}
                    {{-- IDENTITAS MASJID --}}
                    {{-- ================================================= --}}

                    <a
                        href="{{ route('admin.settings.identitas') }}"
                        class="flex items-center gap-3
                            px-3 py-2.5 rounded-lg
                            text-sm transition
                            {{ request()->routeIs('admin.settings.identitas')
                                    ? 'bg-emerald-50 text-emerald-700 font-semibold'
                                    : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}"
                    >

                        <i
                            class="fa-solid fa-mosque w-4 text-center text-xs
                            {{ request()->routeIs('admin.settings.identitas')
                                ? 'text-emerald-700'
                                : 'text-gray-500' }}"
                        ></i>

                        <span>
                            Identitas Masjid
                        </span>

                    </a>




                    {{-- ================================================= --}}
                    {{-- WAKTU SHOLAT --}}
                    {{-- ================================================= --}}

                    <a
                        href="{{ route('admin.settings.waktu-sholat') }}"
                        class="flex items-center gap-3
                            px-3 py-2.5 rounded-lg
                            text-sm transition
                            {{ request()->routeIs('admin.settings.waktu-sholat')
                                    ? 'bg-emerald-50 text-emerald-700 font-semibold'
                                    : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}"
                    >

                        <i
                            class="fa-solid fa-clock w-4 text-center text-xs
                            {{ request()->routeIs('admin.settings.waktu-sholat')
                                ? 'text-emerald-700'
                                : 'text-gray-500' }}"
                        ></i>

                        <span>
                            Waktu Sholat
                        </span>

                    </a>


                    {{-- ================================================= --}}
                    {{-- TAMPILAN MODE SHOLAT --}}
                    {{-- ================================================= --}}

                    <a
                        href="{{ route('admin.settings.tampilan-mode-sholat') }}"
                        class="flex items-center gap-3
                            px-3 py-2.5 rounded-lg
                            text-sm transition
                            {{ request()->routeIs('admin.settings.tampilan-mode-sholat')
                                    ? 'bg-emerald-50 text-emerald-700 font-semibold'
                                    : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}"
                    >

                        <i
                            class="fa-solid fa-display w-4 text-center text-xs
                            {{ request()->routeIs('admin.settings.informasi')
                                ? 'text-emerald-700'
                                : 'text-gray-500' }}"
                        ></i>

                        <span>
                            Tampilan Mode Sholat
                        </span>

                    </a>

                </div>



        </div>


        {{-- ===================================================== --}}
        {{-- 6. LOG AKTIVITAS --}}
        {{-- ===================================================== --}}

        <a
            href="{{ route('admin.activity-log.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition
            {{ request()->routeIs('admin.activity-log.*')
                ? 'bg-emerald-50 text-emerald-700 font-semibold'
                : 'text-gray-600 hover:bg-gray-100' }}"
        >

            <i class="fa-solid fa-clock-rotate-left w-5 text-center"></i>

            <span>
                Log Aktivitas
            </span>

        </a>

    </nav>


    {{-- ========================================================= --}}
    {{-- LOGOUT --}}
    {{-- ========================================================= --}}

    <div class="p-5 border-t mt-auto">

        <form
            action="{{ route('logout') }}"
            method="POST"
        >

            @csrf

            <button
                type="submit"
                class="w-full
                       bg-red-500
                       hover:bg-red-600
                       text-white
                       py-3
                       rounded-xl
                       transition
                       flex items-center
                       justify-center
                       gap-2"
            >

                <i class="fa-solid fa-right-from-bracket"></i>

                <span>
                    Keluar
                </span>

            </button>

        </form>

    </div>

</aside>


{{-- ============================================================= --}}
{{-- JAVASCRIPT DROPDOWN PENGATURAN --}}
{{-- ============================================================= --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    const toggle = document.getElementById('pengaturanToggle');
    const submenu = document.getElementById('pengaturanSubmenu');
    const chevron = document.getElementById('pengaturanChevron');

    if (!toggle || !submenu || !chevron) {
        return;
    }

    toggle.addEventListener('click', function () {

        submenu.classList.toggle('hidden');

        chevron.classList.toggle('rotate-180');

    });

});
</script>
