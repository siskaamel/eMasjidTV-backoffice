@php
    $masjid = $masjid ?? auth()->user()->masjid;

    $prayerSchedule = $prayerSchedule ?? null;
    $announcements = $announcements ?? collect();
@endphp

<div
    id="{{ $previewId ?? 'tv-preview' }}"
    class="tv-preview relative w-full aspect-video overflow-hidden rounded-xl bg-[#061b17] text-white"
>
    {{-- =========================================================
        BACKGROUND
    ========================================================== --}}
    <div class="absolute inset-0 bg-gradient-to-br
        from-emerald-950
        via-emerald-900
        to-slate-950">
    </div>

    <div class="absolute -top-32 -right-32
        w-96 h-96
        rounded-full
        bg-emerald-400/20
        blur-3xl">
    </div>

    <div class="absolute -bottom-32 -left-32
        w-96 h-96
        rounded-full
        bg-teal-500/20
        blur-3xl">
    </div>


    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <header
        class="absolute
        top-0 left-0 right-0
        z-20
        px-5 py-4
        flex items-center justify-between
        bg-gradient-to-b from-black/50 to-transparent"
    >

        <div class="flex items-center gap-3">

            {{-- LOGO --}}
            <div
                class="w-10 h-10
                rounded-xl
                bg-white/10
                backdrop-blur
                flex items-center justify-center
                overflow-hidden"
            >

                @if($masjid?->logo)

                    <img
                        src="{{ asset('storage/' . $masjid->logo) }}"
                        alt="{{ $masjid->nama }}"
                        class="w-full h-full object-cover"
                    >

                @else

                    <i class="fa-solid fa-mosque text-white"></i>

                @endif

            </div>


            {{-- IDENTITAS --}}
            <div>

                <h2 class="text-sm font-bold leading-tight">
                    {{ $masjid?->nama ?? 'Nama Masjid' }}
                </h2>

                <p
                    id="{{ ($previewId ?? 'tv-preview') }}-date"
                    class="text-[9px] text-emerald-200"
                >
                    Memuat tanggal...
                </p>

            </div>

        </div>


        {{-- JAM --}}
        <div
            id="{{ ($previewId ?? 'tv-preview') }}-clock"
            class="text-2xl font-bold tabular-nums"
        >
            00:00:00
        </div>

    </header>


    {{-- =========================================================
        MAIN
    ========================================================== --}}
    <main
        class="absolute inset-0
        pt-20 pb-12
        px-6
        flex items-center"
    >

        <div class="w-full grid grid-cols-12 gap-5 items-center">

            {{-- =================================================
                KIRI
            ================================================== --}}
            <section class="col-span-8">

                <p class="text-emerald-200 text-xs font-medium">
                    Selamat Datang
                </p>

                <h1 class="text-white text-3xl font-bold mt-1 leading-tight">
                    {{ $masjid?->nama ?? 'Nama Masjid' }}
                </h1>

                <p class="text-emerald-100/70 text-xs mt-2">
                    Informasi dan layanan digital masjid
                </p>


                {{-- COUNTDOWN --}}
                <div
                    class="mt-5
                    inline-flex
                    items-center
                    gap-3
                    px-4 py-3
                    rounded-2xl
                    bg-white/10
                    border border-white/10
                    backdrop-blur"
                >

                    <div
                        class="w-9 h-9
                        rounded-xl
                        bg-emerald-500/20
                        flex items-center justify-center"
                    >
                        <i class="fa-solid fa-clock text-emerald-300 text-sm"></i>
                    </div>

                    <div>

                        <p class="text-emerald-200 text-[9px]">
                            Jadwal Sholat
                        </p>

                        <p
                            class="text-white text-sm font-semibold"
                            data-next-prayer
                        >
                            Menunggu data jadwal
                        </p>

                    </div>

                </div>

            </section>


            {{-- =================================================
                KANAN - JADWAL SHOLAT
            ================================================== --}}
            <section class="col-span-4">

                <div
                    class="rounded-2xl
                    bg-black/25
                    border border-white/10
                    backdrop-blur
                    overflow-hidden"
                >

                    <div
                        class="px-4 py-3
                        border-b border-white/10"
                    >

                        <div class="flex items-center gap-2">

                            <div
                                class="w-7 h-7
                                rounded-lg
                                bg-emerald-500/20
                                flex items-center justify-center"
                            >
                                <i
                                    class="fa-solid fa-mosque
                                    text-emerald-300 text-xs"
                                ></i>
                            </div>

                            <div>

                                <h3 class="text-xs font-semibold">
                                    Jadwal Sholat
                                </h3>

                                <p class="text-[8px] text-emerald-200/60">
                                    Hari ini
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="p-2">

                        @if($prayerSchedule)

                            @php
                                $prayers = [
                                    'Subuh' => $prayerSchedule->subuh,
                                    'Dzuhur' => $prayerSchedule->dhuhur,
                                    'Ashar' => $prayerSchedule->ashar,
                                    'Maghrib' => $prayerSchedule->maghrib,
                                    'Isya' => $prayerSchedule->isya,
                                ];
                            @endphp

                            <div
                                class="prayer-list space-y-0.5"
                                data-prayers='@json($prayers)'
                            >

                                @foreach($prayers as $name => $time)

                                    <div
                                        class="prayer-row
                                        flex items-center justify-between
                                        px-3 py-1.5
                                        rounded-lg
                                        text-[9px]"
                                        data-prayer="{{ $name }}"
                                        data-time="{{ $time }}"
                                    >

                                        <span>
                                            {{ $name }}
                                        </span>

                                        <span class="font-semibold tabular-nums">
                                            {{ $time }}
                                        </span>

                                    </div>

                                @endforeach

                            </div>

                        @else

                            <div class="text-center py-6">

                                <i
                                    class="fa-solid fa-clock
                                    text-emerald-300/50
                                    text-xl"
                                ></i>

                                <p class="text-white/60 text-[9px] mt-2">
                                    Jadwal sholat belum tersedia
                                </p>

                            </div>

                        @endif

                    </div>

                </div>

            </section>

        </div>

    </main>


    {{-- =========================================================
        RUNNING TEXT
    ========================================================== --}}
    <footer
        class="absolute
        bottom-0 left-0 right-0
        z-30
        h-8
        bg-black/50
        backdrop-blur
        border-t border-white/10
        flex items-center"
    >

        <div
            class="px-4 h-full
            flex items-center
            bg-emerald-600
            text-white
            font-bold
            text-[9px]"
        >
            INFO
        </div>

        <div class="overflow-hidden flex-1 whitespace-nowrap">

            <div
                class="text-white
                text-[10px]
                px-4
                truncate"
                data-running-text
            >

                {{ $announcements->first()?->content_text
                    ?? 'Selamat datang di ' . ($masjid?->nama ?? 'masjid') }}

            </div>

        </div>

    </footer>

</div>


{{-- =========================================================
    PREVIEW SCRIPT
========================================================= --}}
<script>
(function () {

    const previewId = @json($previewId ?? 'tv-preview');

    const root = document.getElementById(previewId);

    if (!root) {
        return;
    }


    /*
    |--------------------------------------------------------------------------
    | CLOCK
    |--------------------------------------------------------------------------
    */

    function updateClock() {

        const clock = root.querySelector('[id$="-clock"]');

        if (!clock) {
            return;
        }

        const now = new Date();

        clock.textContent = now.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        });

    }


    /*
    |--------------------------------------------------------------------------
    | DATE
    |--------------------------------------------------------------------------
    */

    function updateDate() {

        const date = root.querySelector('[id$="-date"]');

        if (!date) {
            return;
        }

        const now = new Date();

        date.textContent = now.toLocaleDateString('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });

    }


    /*
    |--------------------------------------------------------------------------
    | HIGHLIGHT PRAYER
    |--------------------------------------------------------------------------
    */

    function updatePrayer() {

        const rows = root.querySelectorAll('.prayer-row');

        if (!rows.length) {
            return;
        }

        const now = new Date();

        const currentMinutes =
            now.getHours() * 60 +
            now.getMinutes();


        let nextPrayer = null;
        let nextDifference = Infinity;


        rows.forEach(row => {

            row.classList.remove(
                'bg-emerald-600/40',
                'font-semibold'
            );

            const time = row.dataset.time;

            if (!time) {
                return;
            }

            const parts = time.split(':');

            if (parts.length < 2) {
                return;
            }

            const hour = parseInt(parts[0]);
            const minute = parseInt(parts[1]);

            const prayerMinutes =
                hour * 60 + minute;


            let difference =
                prayerMinutes - currentMinutes;


            if (difference < 0) {
                difference += 24 * 60;
            }


            if (difference < nextDifference) {

                nextDifference = difference;

                nextPrayer = row;

            }

        });


        if (nextPrayer) {

            nextPrayer.classList.add(
                'bg-emerald-600/40',
                'font-semibold'
            );


            const nextPrayerText =
                root.querySelector('[data-next-prayer]');


            if (nextPrayerText) {

                const name =
                    nextPrayer.dataset.prayer;

                const time =
                    nextPrayer.dataset.time;

                nextPrayerText.textContent =
                    `${name} • ${time}`;

            }

        }

    }


    updateClock();
    updateDate();
    updatePrayer();


    setInterval(updateClock, 1000);

    setInterval(updateDate, 60000);

    setInterval(updatePrayer, 30000);

})();
</script>