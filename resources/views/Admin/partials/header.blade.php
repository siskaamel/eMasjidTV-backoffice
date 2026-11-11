@php
    $user = auth()->user();
    $masjid = $user?->masjid;

    /*
    |--------------------------------------------------------------------------
    | Notifikasi
    |--------------------------------------------------------------------------
    | Notifikasi diambil dari data yang sudah ada.
    | Status sudah dibaca disimpan di tabel notification_reads.
    */

    $notificationItems = collect();

    if ($masjid && $user) {

        // ==========================================================
        // 1. NOTIFIKASI TV OFFLINE
        // ==========================================================

        $devices = $masjid->devices()->get();

        foreach ($devices as $device) {

            if (!$device->isOnline()) {

                $notificationItems->push([
                    'key' => 'device_offline_' . $device->id,
                    'type' => 'warning',
                    'icon' => 'fa-tv',
                    'title' => 'TV tidak terhubung',
                    'message' => $device->nama . ' sedang offline.',
                    'url' => route('admin.kelola-tv.index'),
                ]);
            }
        }


        // ==========================================================
        // 2. NOTIFIKASI KONTEN TERBARU
        // ==========================================================

        $latestContents = \App\Models\Content::where(
            'masjid_id',
            $masjid->id
        )
        ->latest()
        ->limit(3)
        ->get();

        foreach ($latestContents as $content) {

            $notificationItems->push([
                'key' => 'content_' . $content->id,
                'type' => 'info',
                'icon' => 'fa-bullhorn',
                'title' => 'Konten terbaru',
                'message' => $content->title,
                'url' => route('admin.pengumuman.index'),
            ]);
        }


        // ==========================================================
        // 3. CEK NOTIFIKASI YANG SUDAH DIBACA
        // ==========================================================

        $notificationKeys = $notificationItems
            ->pluck('key')
            ->values();

        $readNotificationKeys = \App\Models\NotificationRead::where(
            'user_id',
            $user->id
        )
        ->whereIn(
            'notification_key',
            $notificationKeys
        )
        ->whereNotNull('read_at')
        ->pluck('notification_key')
        ->flip();


        // ==========================================================
        // 4. TAMBAHKAN STATUS is_read
        // ==========================================================

        $notificationItems = $notificationItems->map(
            function ($notification) use ($readNotificationKeys) {

                $notification['is_read'] =
                    $readNotificationKeys->has(
                        $notification['key']
                    );

                return $notification;
            }
        );
    }


    // ==============================================================
    // JUMLAH BADGE
    // HANYA NOTIFIKASI YANG BELUM DIBACA
    // ==============================================================

    $notificationCount = $notificationItems
        ->where('is_read', false)
        ->count();
@endphp


<header
    class="h-20 bg-white border-b px-8 flex items-center justify-between relative"
>

    {{-- =========================================================
        JUDUL
    ========================================================== --}}

    <h1 class="text-3xl font-bold text-gray-800">
        Portal Manajemen
    </h1>


    <div class="flex items-center gap-6">


        {{-- =========================================================
            SEARCH
        ========================================================== --}}

        <form
            id="headerSearchForm"
            action="{{ route('admin.search') }}"
            method="GET"
            class="relative"
        >

            <input
                id="headerSearchInput"
                type="text"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari..."
                autocomplete="off"
                class="w-72 rounded-full
                bg-gray-50
                border border-gray-200
                px-5 py-3 pr-12
                focus:outline-none
                focus:ring-2
                focus:ring-emerald-500"
            >


            <button
                type="submit"
                aria-label="Cari"
                class="absolute right-2 top-1/2
                -translate-y-1/2
                w-9 h-9
                rounded-full
                flex items-center justify-center
                text-gray-400
                hover:bg-emerald-50
                hover:text-emerald-600
                transition"
            >

                <i class="fa-solid fa-search"></i>

            </button>

        </form>



        {{-- =========================================================
            NOTIFICATION
        ========================================================== --}}

        <div
            class="relative"
            id="notificationWrapper"
        >

            <button
                type="button"
                id="notificationButton"
                aria-label="Notifikasi"
                class="relative w-11 h-11 rounded-full
                bg-gray-50
                flex items-center justify-center
                hover:bg-emerald-50
                transition"
            >

                <i
                    class="fa-solid fa-bell
                    text-gray-500 text-lg"
                ></i>


                {{-- Badge hanya untuk notifikasi yang belum dibaca --}}

                @if ($notificationCount > 0)

                    <span
                        id="notificationBadge"
                        class="absolute -top-1 -right-1
                        min-w-5 h-5 px-1
                        rounded-full
                        bg-red-500
                        text-white
                        text-[10px]
                        font-bold
                        flex items-center justify-center
                        border-2 border-white"
                    >
                        {{ $notificationCount > 99 ? '99+' : $notificationCount }}
                    </span>

                @endif

            </button>



            {{-- =====================================================
                NOTIFICATION DROPDOWN
            ====================================================== --}}

            <div
                id="notificationDropdown"
                class="hidden absolute right-0 top-14
                w-96
                bg-white
                rounded-2xl
                border border-gray-100
                shadow-xl
                z-50
                overflow-hidden"
            >

                {{-- Header --}}

                <div
                    class="px-5 py-4
                    border-b border-gray-100
                    bg-white"
                >

                    <div class="flex items-center justify-between">

                        <div>

                            <h3 class="font-bold text-gray-800">
                                Notifikasi
                            </h3>

                            <p class="text-xs text-gray-500 mt-1">
                                Informasi terbaru sistem
                            </p>

                        </div>


                        @if ($notificationCount > 0)

                            <span
                                id="notificationCountText"
                                class="text-xs
                                text-emerald-600
                                font-medium"
                            >
                                {{ $notificationCount }} pemberitahuan
                            </span>

                        @else

                            <span
                                id="notificationCountText"
                                class="text-xs
                                text-gray-400
                                font-medium"
                            >
                                Semua sudah dibaca
                            </span>

                        @endif

                    </div>

                </div>



                {{-- Isi Notifikasi --}}

                <div class="max-h-96 overflow-y-auto">

                    @forelse ($notificationItems as $notification)

                        <a
                            href="{{ $notification['url'] }}"
                            data-notification-key="{{ $notification['key'] }}"
                            data-notification-read-url="{{ route('admin.notifications.read', ['notificationKey' => $notification['key']]) }}"
                            class="notification-item flex gap-3 px-4 py-3
                            border-b border-gray-100
                            transition hover:bg-gray-50
                            {{ $notification['is_read']
                                ? 'bg-gray-50'
                                : 'bg-white'
                            }}"
                        >

                            {{-- Icon --}}

                            <div class="flex-shrink-0">

                                <div
                                    class="w-9 h-9 rounded-full
                                    flex items-center justify-center
                                    {{ $notification['type'] === 'warning'
                                        ? 'bg-red-100 text-red-600'
                                        : 'bg-blue-100 text-blue-600'
                                    }}"
                                >

                                    <i
                                        class="fa-solid {{ $notification['icon'] }}"
                                    ></i>

                                </div>

                            </div>


                            {{-- Isi notifikasi --}}

                            <div class="flex-1 min-w-0">

                                <div
                                    class="flex items-start
                                    justify-between gap-2"
                                >

                                    <p
                                        class="text-sm
                                        {{ $notification['is_read']
                                            ? 'font-medium text-gray-600'
                                            : 'font-semibold text-gray-800'
                                        }}"
                                    >
                                        {{ $notification['title'] }}
                                    </p>


                                    {{-- Titik indikator belum dibaca --}}

                                    @if (!$notification['is_read'])

                                        <span
                                            class="notification-unread-dot
                                            flex-shrink-0
                                            w-2 h-2
                                            mt-1.5
                                            rounded-full
                                            bg-blue-600"
                                        ></span>

                                    @endif

                                </div>


                                <p
                                    class="text-xs
                                    text-gray-500
                                    mt-1
                                    line-clamp-2"
                                >
                                    {{ $notification['message'] }}
                                </p>

                            </div>

                        </a>

                    @empty

                        <div
                            class="px-4 py-8 text-center"
                        >

                            <div
                                class="w-12 h-12
                                mx-auto mb-3
                                rounded-full
                                bg-gray-100
                                flex items-center justify-center"
                            >

                                <i
                                    class="fa-regular
                                    fa-bell-slash
                                    text-gray-400
                                    text-lg"
                                ></i>

                            </div>

                            <p class="text-sm text-gray-500">
                                Tidak ada pemberitahuan.
                            </p>

                        </div>

                    @endforelse

                </div>

            </div>

        </div>



        {{-- =========================================================
            HELP
        ========================================================== --}}

        <button
            id="helpButton"
            type="button"
            aria-label="Bantuan"
            class="w-11 h-11 rounded-full
            bg-gray-50
            flex items-center justify-center
            hover:bg-emerald-50
            transition"
        >

            <i
                class="fa-solid fa-circle-question
                text-gray-500 text-lg"
            ></i>

        </button>



        {{-- =========================================================
            PROFILE ADMIN
            Klik nama admin untuk membuka halaman Profil Admin.
        ========================================================== --}}

        <a
            href="{{ route('admin.account.index') }}"
            aria-label="Profil Admin"
            class="flex items-center gap-3
            rounded-2xl px-2 py-1.5
            hover:bg-gray-50
            transition"
        >
            <div
                class="w-11 h-11
                rounded-full
                bg-emerald-700
                text-white
                flex items-center justify-center
                font-bold"
            >
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div class="text-left">
                <p class="font-semibold text-gray-800">
                    {{ auth()->user()->name }}
                </p>

                <p class="text-xs text-gray-500">
                    Administrator
                </p>
            </div>
        </a>


    {{-- =============================================================
        NOTIFIKASI SUKSES GANTI PASSWORD
    ========================================================== --}}

    @if (session('success_password'))

        <div
            id="accountSuccessToast"
            class="fixed top-6 right-6 z-[200]
            flex items-start gap-3
            bg-white border border-emerald-200
            rounded-2xl p-4 shadow-xl
            max-w-sm"
        >
            <div
                class="w-9 h-9 shrink-0 rounded-xl
                bg-emerald-50
                flex items-center justify-center"
            >
                <i class="fa-solid fa-check text-emerald-600"></i>
            </div>

            <p class="text-sm font-medium text-gray-700">
                {{ session('success_password') }}
            </p>
        </div>

        <script>
            setTimeout(function () {
                const toast = document.getElementById('accountSuccessToast');
                if (toast) {
                    toast.remove();
                }
            }, 4000);
        </script>

    @endif



    {{-- =============================================================
        HELP MODAL
    ========================================================== --}}

    <div
        id="helpModal"
        class="hidden fixed inset-0
        bg-black/40
        z-[100]
        items-center justify-center
        p-4"
    >

        <div
            id="helpModalContent"
            class="w-full max-w-lg
            bg-white
            rounded-3xl
            shadow-2xl
            overflow-hidden"
        >

            {{-- Modal Header --}}

            <div
                class="px-6 py-5
                border-b border-gray-100
                flex items-center justify-between"
            >

                <div class="flex items-center gap-3">

                    <div
                        class="w-10 h-10
                        rounded-xl
                        bg-emerald-50
                        flex items-center justify-center"
                    >

                        <i
                            class="fa-solid fa-circle-question
                            text-emerald-600"
                        ></i>

                    </div>


                    <div>

                        <h3 class="font-bold text-gray-800">
                            Bantuan
                        </h3>

                        <p class="text-xs text-gray-400 mt-0.5">
                            Panduan singkat Portal Manajemen
                        </p>

                    </div>

                </div>


                <button
                    id="closeHelpButton"
                    type="button"
                    aria-label="Tutup bantuan"
                    class="w-9 h-9
                    rounded-full
                    flex items-center justify-center
                    text-gray-400
                    hover:bg-gray-100
                    hover:text-gray-600
                    transition"
                >

                    <i class="fa-solid fa-xmark"></i>

                </button>

            </div>



            {{-- Modal Content --}}

            <div class="p-6 space-y-3">


                {{-- Ganti Tema --}}

                <a href="{{ route('admin.kelola-tv.index') }}"
                    class="flex items-center gap-4
                    p-4 rounded-2xl
                    bg-gray-50
                    hover:bg-emerald-50
                    transition"
                >

                    <div
                        class="w-10 h-10
                        shrink-0
                        rounded-xl
                        bg-white
                        flex items-center justify-center"
                    >

                        <i
                            class="fa-solid fa-tv
                            text-emerald-600"
                        ></i>

                    </div>


                    <div class="min-w-0">

                        <p class="text-sm font-semibold text-gray-800">
                            Ganti Tema
                        </p>

                        <p class="text-xs text-gray-400 mt-1">
                            Mengatur tampilan TV.
                        </p>

                    </div>

                </a>



                {{-- Konten --}}

                <a href="{{ route('admin.pengumuman.index') }}"
                    class="flex items-center gap-4
                    p-4 rounded-2xl
                    bg-gray-50
                    hover:bg-emerald-50
                    transition"
                >

                    <div
                        class="w-10 h-10
                        shrink-0
                        rounded-xl
                        bg-white
                        flex items-center justify-center"
                    >

                        <i
                            class="fa-solid fa-bullhorn
                            text-amber-500"
                        ></i>

                    </div>


                    <div class="min-w-0">

                        <p class="text-sm font-semibold text-gray-800">
                            Konten
                        </p>

                        <p class="text-xs text-gray-400 mt-1">
                            Mengelola informasi yang tampil di TV.
                        </p>

                    </div>

                </a>



                {{-- Teks Berjalan --}}

                <a href="{{ route('admin.running-text.index') }}"
                    class="flex items-center gap-4
                    p-4 rounded-2xl
                    bg-gray-50
                    hover:bg-emerald-50
                    transition"
                >

                    <div
                        class="w-10 h-10
                        shrink-0
                        rounded-xl
                        bg-white
                        flex items-center justify-center"
                    >

                        <i
                            class="fa-solid fa-scroll
                            text-emerald-600"
                        ></i>

                    </div>


                    <div class="min-w-0">

                        <p class="text-sm font-semibold text-gray-800">
                            Teks Berjalan
                        </p>

                        <p class="text-xs text-gray-400 mt-1">
                            Mengatur informasi yang berjalan di TV.
                        </p>

                    </div>

                </a>



                {{-- Pengaturan --}}

                <a href="{{ route('admin.settings.identitas') }}"
                    class="flex items-center gap-4
                    p-4 rounded-2xl
                    bg-gray-50
                    hover:bg-emerald-50
                    transition"
                >

                    <div
                        class="w-10 h-10
                        shrink-0
                        rounded-xl
                        bg-white
                        flex items-center justify-center"
                    >

                        <i
                            class="fa-solid fa-gear
                            text-blue-500"
                        ></i>

                    </div>


                    <div class="min-w-0">

                        <p class="text-sm font-semibold text-gray-800">
                            Pengaturan
                        </p>

                        <p class="text-xs text-gray-400 mt-1">
                            Mengatur identitas, waktu sholat, dan mode sholat.
                        </p>

                    </div>

                </a>

            </div>



            {{-- Modal Footer --}}

            <div
                class="px-6 py-4
                bg-gray-50
                border-t border-gray-100"
            >

                <p
                    class="text-xs
                    text-gray-400
                    text-center"
                >
                    Portal Manajemen eMasjid TV
                </p>

            </div>

        </div>

    </div>

</header>



{{-- ================================================================
    JAVASCRIPT HEADER
================================================================ --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | ELEMENT
    |--------------------------------------------------------------------------
    */

    const searchForm =
        document.getElementById('headerSearchForm');

    const searchInput =
        document.getElementById('headerSearchInput');

    const notificationButton =
        document.getElementById('notificationButton');

    const notificationDropdown =
        document.getElementById('notificationDropdown');

    const notificationWrapper =
        document.getElementById('notificationWrapper');

    const helpButton =
        document.getElementById('helpButton');

    const helpModal =
        document.getElementById('helpModal');

    const closeHelpButton =
        document.getElementById('closeHelpButton');


    // ==============================================================
    // PROFILE ELEMENT
    // ==============================================================

    const profileButton =
        document.getElementById('profileButton');

    const profileDropdown =
        document.getElementById('profileDropdown');

    const profileWrapper =
        document.getElementById('profileWrapper');

    const profileChevron =
        document.getElementById('profileChevron');


    // ==============================================================
    // GANTI PASSWORD ELEMENT
    // ==============================================================

    const openChangePasswordButton =
        document.getElementById('openChangePasswordButton');

    const changePasswordModal =
        document.getElementById('changePasswordModal');

    const closeChangePasswordButton =
        document.getElementById('closeChangePasswordButton');



    /*
    |--------------------------------------------------------------------------
    | SEARCH
    |--------------------------------------------------------------------------
    |
    | Search sekarang ditangani oleh Laravel melalui:
    | GET /admin/search?q=...
    |
    | Tidak ada lagi JavaScript search menu di sini.
    |
    */

    if (searchForm && searchInput) {

        searchForm.addEventListener('submit', function (event) {

            const keyword =
                searchInput.value.trim();

            if (keyword === '') {

                event.preventDefault();

                searchInput.focus();

            }

        });

    }



    /*
    |--------------------------------------------------------------------------
    | NOTIFICATION
    |--------------------------------------------------------------------------
    |
    | Membuka dropdown TIDAK menandai notifikasi sebagai sudah dibaca.
    |
    | Notifikasi baru dianggap sudah dibaca ketika user mengklik
    | notifikasi tersebut.
    |
    */

    if (
        notificationButton &&
        notificationDropdown &&
        notificationWrapper
    ) {

        // ==========================================================
        // BUKA / TUTUP DROPDOWN
        // ==========================================================

        notificationButton.addEventListener(
            'click',
            function (event) {

                event.stopPropagation();

                notificationDropdown.classList.toggle(
                    'hidden'
                );


                // Tutup Help jika sedang terbuka

                if (helpModal) {

                    helpModal.classList.add('hidden');
                    helpModal.classList.remove('flex');

                }


                // Tutup Profile jika sedang terbuka

                if (profileDropdown) {

                    profileDropdown.classList.add('hidden');

                }

                if (profileChevron) {

                    profileChevron.classList.remove(
                        'rotate-180'
                    );

                }

            }
        );


        // ==========================================================
        // KLIK NOTIFIKASI
        // ==========================================================

        const notificationItems =
            document.querySelectorAll(
                '.notification-item'
            );


        notificationItems.forEach(
            function (notificationItem) {

                notificationItem.addEventListener(
                    'click',
                    function (event) {

                        event.preventDefault();


                        const destinationUrl =
                            this.getAttribute('href');

                        const readUrl =
                            this.dataset.notificationReadUrl;


                        /*
                        |--------------------------------------------------------------------------
                        | Jika URL read tidak tersedia
                        |--------------------------------------------------------------------------
                        */

                        if (!readUrl) {

                            window.location.href =
                                destinationUrl;

                            return;

                        }


                        /*
                        |--------------------------------------------------------------------------
                        | Simpan status READ ke Laravel
                        |--------------------------------------------------------------------------
                        */

                        fetch(
                            readUrl,
                            {
                                method: 'POST',

                                headers: {
                                    'X-CSRF-TOKEN':
                                        '{{ csrf_token() }}',

                                    'Accept':
                                        'application/json',

                                    'Content-Type':
                                        'application/json'
                                }
                            }
                        )
                        .then(
                            function (response) {

                                if (!response.ok) {

                                    throw new Error(
                                        'Gagal menyimpan status notifikasi.'
                                    );

                                }

                                return response.json();

                            }
                        )
                        .catch(
                            function (error) {

                                console.error(
                                    'Notification read error:',
                                    error
                                );

                            }
                        )
                        .finally(
                            function () {

                                /*
                                |--------------------------------------------------------------------------
                                | Setelah request selesai,
                                | pindah ke halaman tujuan.
                                |--------------------------------------------------------------------------
                                */

                                window.location.href =
                                    destinationUrl;

                            }
                        );

                    }
                );

            }
        );

    }



    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    |
    | Klik profile untuk membuka / menutup dropdown profile.
    |
    */

    if (
        profileButton &&
        profileDropdown &&
        profileWrapper
    ) {

        profileButton.addEventListener(
            'click',
            function (event) {

                event.stopPropagation();


                const isOpening =
                    profileDropdown.classList.contains(
                        'hidden'
                    );


                profileDropdown.classList.toggle(
                    'hidden'
                );


                // Rotasi icon chevron

                if (profileChevron) {

                    if (isOpening) {

                        profileChevron.classList.add(
                            'rotate-180'
                        );

                    } else {

                        profileChevron.classList.remove(
                            'rotate-180'
                        );

                    }

                }


                // Tutup notification ketika profile dibuka

                if (
                    isOpening &&
                    notificationDropdown
                ) {

                    notificationDropdown.classList.add(
                        'hidden'
                    );

                }


                // Tutup Help ketika profile dibuka

                if (
                    isOpening &&
                    helpModal
                ) {

                    helpModal.classList.add(
                        'hidden'
                    );

                    helpModal.classList.remove(
                        'flex'
                    );

                }

            }
        );

    }



    /*
    |--------------------------------------------------------------------------
    | HELP
    |--------------------------------------------------------------------------
    */

    if (helpButton && helpModal) {

        helpButton.addEventListener(
            'click',
            function (event) {

                event.stopPropagation();

                helpModal.classList.remove('hidden');
                helpModal.classList.add('flex');


                // Tutup notification ketika help dibuka.

                if (notificationDropdown) {

                    notificationDropdown.classList.add(
                        'hidden'
                    );

                }


                // Tutup profile ketika help dibuka.

                if (profileDropdown) {

                    profileDropdown.classList.add(
                        'hidden'
                    );

                }

                if (profileChevron) {

                    profileChevron.classList.remove(
                        'rotate-180'
                    );

                }

            }
        );

    }



    /*
    |--------------------------------------------------------------------------
    | CLOSE HELP
    |--------------------------------------------------------------------------
    */

    function closeHelpModal() {

        if (!helpModal) {
            return;
        }

        helpModal.classList.add('hidden');
        helpModal.classList.remove('flex');

    }


    if (closeHelpButton) {

        closeHelpButton.addEventListener(
            'click',
            function () {

                closeHelpModal();

            }
        );

    }



    /*
    |--------------------------------------------------------------------------
    | GANTI PASSWORD
    |--------------------------------------------------------------------------
    */

    function openChangePasswordModal() {

        if (!changePasswordModal) {
            return;
        }

        changePasswordModal.classList.remove('hidden');
        changePasswordModal.classList.add('flex');

        if (profileDropdown) {
            profileDropdown.classList.add('hidden');
        }

        if (profileChevron) {
            profileChevron.classList.remove('rotate-180');
        }

    }

    function closeChangePasswordModal() {

        if (!changePasswordModal) {
            return;
        }

        changePasswordModal.classList.add('hidden');
        changePasswordModal.classList.remove('flex');

    }

    if (openChangePasswordButton) {

        openChangePasswordButton.addEventListener(
            'click',
            function (event) {

                event.stopPropagation();
                openChangePasswordModal();

            }
        );

    }

    if (closeChangePasswordButton) {

        closeChangePasswordButton.addEventListener(
            'click',
            function () {

                closeChangePasswordModal();

            }
        );

    }

    if (changePasswordModal) {

        changePasswordModal.addEventListener(
            'click',
            function (event) {

                if (event.target === changePasswordModal) {
                    closeChangePasswordModal();
                }

            }
        );

    }

    @if ($errors->any() && old('current_password') !== null)
        openChangePasswordModal();
    @endif



    /*
    |--------------------------------------------------------------------------
    | CLICK DI LUAR
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'click',
        function (event) {

            // ==========================================================
            // Tutup notification
            // ==========================================================

            if (
                notificationWrapper &&
                !notificationWrapper.contains(event.target)
            ) {

                if (notificationDropdown) {

                    notificationDropdown.classList.add(
                        'hidden'
                    );

                }

            }


            // ==========================================================
            // Tutup profile
            // ==========================================================

            if (
                profileWrapper &&
                !profileWrapper.contains(event.target)
            ) {

                if (profileDropdown) {

                    profileDropdown.classList.add(
                        'hidden'
                    );

                }

                if (profileChevron) {

                    profileChevron.classList.remove(
                        'rotate-180'
                    );

                }

            }


            // ==========================================================
            // Tutup help jika klik area overlay
            // ==========================================================

            if (
                helpModal &&
                event.target === helpModal
            ) {

                closeHelpModal();

            }

        }
    );



    /*
    |--------------------------------------------------------------------------
    | ESC
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'keydown',
        function (event) {

            if (event.key !== 'Escape') {
                return;
            }


            // Tutup notification

            if (notificationDropdown) {

                notificationDropdown.classList.add(
                    'hidden'
                );

            }


            // Tutup profile

            if (profileDropdown) {

                profileDropdown.classList.add(
                    'hidden'
                );

            }

            if (profileChevron) {

                profileChevron.classList.remove(
                    'rotate-180'
                );

            }


            // Tutup help

            closeHelpModal();


            // Tutup ganti password

            closeChangePasswordModal();

        }
    );

});
</script>