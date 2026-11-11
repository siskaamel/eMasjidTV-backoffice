@extends('Admin.layouts.app')

@section('title', 'Ganti Password')

@section('content')

<div class="min-h-full bg-gray-50">

    {{-- =========================================================
         PAGE HEADER
    ========================================================== --}}
    <div class="mb-6">

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-sm text-gray-400 mb-2">

            <a
                href="{{ route('admin.dashboard') }}"
                class="hover:text-emerald-600 transition"
            >
                Dashboard
            </a>

            <i class="fa-solid fa-chevron-right text-[10px]"></i>

            <a
                href="{{ route('admin.account.index') }}"
                class="hover:text-emerald-600 transition"
            >
                Profil Admin
            </a>

            <i class="fa-solid fa-chevron-right text-[10px]"></i>

            <span class="text-gray-500">
                Ganti Password
            </span>

        </div>


        {{-- Judul --}}
        <div class="flex items-center gap-3">

            <div
                class="w-11 h-11
                rounded-xl
                bg-emerald-50
                flex items-center justify-center"
            >
                <i class="fa-solid fa-key text-emerald-600"></i>
            </div>

            <div>

                <h1 class="text-2xl font-bold text-gray-800">
                    Ganti Password
                </h1>

                <p class="text-sm text-gray-400 mt-0.5">
                    Perbarui password akun administrator Anda.
                </p>

            </div>

        </div>

    </div>


    {{-- =========================================================
         SUCCESS MESSAGE
    ========================================================== --}}
    @if (session('success_password'))

        <div
            class="mb-6
            bg-emerald-50
            border border-emerald-200
            rounded-2xl
            px-5 py-4
            flex items-start gap-3"
        >

            <div
                class="w-9 h-9
                rounded-xl
                bg-white
                flex items-center justify-center
                flex-shrink-0"
            >
                <i class="fa-solid fa-check text-emerald-600"></i>
            </div>

            <div>

                <p class="text-sm font-semibold text-emerald-800">
                    Permintaan berhasil dikirim
                </p>

                <p class="text-sm text-emerald-700 mt-1">
                    {{ session('success_password') }}
                </p>

            </div>

        </div>

    @endif


    {{-- =========================================================
         ERROR MESSAGE UMUM
    ========================================================== --}}
    @if ($errors->any())

        <div
            class="mb-6
            bg-red-50
            border border-red-200
            rounded-2xl
            px-5 py-4"
        >

            <div class="flex items-start gap-3">

                <div
                    class="w-9 h-9
                    rounded-xl
                    bg-white
                    flex items-center justify-center
                    flex-shrink-0"
                >
                    <i class="fa-solid fa-circle-exclamation text-red-500"></i>
                </div>

                <div>

                    <p class="text-sm font-semibold text-red-800">
                        Periksa kembali data yang dimasukkan.
                    </p>

                    <ul class="mt-2 space-y-1">

                        @foreach ($errors->all() as $error)

                            <li class="text-xs text-red-600">
                                • {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            </div>

        </div>

    @endif


    {{-- =========================================================
         MAIN CARD
    ========================================================== --}}
    <div
        class="bg-white
        rounded-3xl
        border border-gray-100
        shadow-sm
        overflow-hidden"
    >


        {{-- =====================================================
             HEADER CARD
        ====================================================== --}}
        <div
            class="px-6 py-6
            border-b border-gray-100"
        >

            <div class="flex items-center gap-4">

                {{-- Icon --}}
                <div
                    class="w-14 h-14
                    rounded-2xl
                    bg-amber-50
                    flex items-center justify-center
                    flex-shrink-0"
                >

                    <i
                        class="fa-solid fa-lock
                        text-amber-500
                        text-xl"
                    ></i>

                </div>


                {{-- Informasi --}}
                <div class="min-w-0">

                    <h2 class="text-lg font-bold text-gray-800">
                        Keamanan Akun
                    </h2>

                    <p class="text-sm text-gray-400 mt-1">
                        Ganti password untuk menjaga keamanan akun administrator.
                    </p>

                </div>

            </div>

        </div>


        {{-- =====================================================
             INFORMASI AKUN
        ====================================================== --}}
        <div class="px-6 py-5 border-b border-gray-100">

            <div
                class="flex items-center gap-4
                bg-gray-50
                rounded-2xl
                px-4 py-4"
            >

                {{-- Avatar --}}
                <div
                    class="w-12 h-12
                    rounded-full
                    bg-emerald-700
                    text-white
                    flex items-center justify-center
                    font-bold
                    text-lg
                    flex-shrink-0"
                >

                    {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}

                </div>


                {{-- User --}}
                <div class="min-w-0">

                    <p class="text-sm font-semibold text-gray-800">
                        {{ $user->name }}
                    </p>

                    <p class="text-xs text-gray-500 mt-1 break-all">
                        {{ $user->email }}
                    </p>

                    @if ($masjid)

                        <p class="text-xs text-gray-400 mt-1">
                            <i class="fa-solid fa-mosque mr-1"></i>
                            {{ $masjid->nama }}
                        </p>

                    @endif

                </div>

            </div>

        </div>


        {{-- =====================================================
             FORM GANTI PASSWORD
        ====================================================== --}}
        <form
            action="{{ route('admin.account.password.update') }}"
            method="POST"
            class="p-6"
        >

            @csrf

            @method('PUT')


            {{-- =================================================
                 PASSWORD SAAT INI
            ================================================== --}}
            <div class="mb-5">

                <label
                    for="current_password"
                    class="block
                    text-sm
                    font-semibold
                    text-gray-700
                    mb-2"
                >
                    Password Saat Ini
                </label>


                <div class="relative">

                    <input
                        id="current_password"
                        type="password"
                        name="current_password"
                        autocomplete="current-password"
                        required
                        class="w-full
                        rounded-xl
                        border
                        @error('current_password')
                            border-red-300
                        @else
                            border-gray-200
                        @enderror
                        bg-white
                        px-4 py-3
                        pr-12
                        text-sm
                        text-gray-700
                        placeholder-gray-400
                        focus:outline-none
                        focus:ring-2
                        focus:ring-emerald-500
                        focus:border-emerald-500
                        transition"
                        placeholder="Masukkan password saat ini"
                    >


                    <button
                        type="button"
                        data-toggle-password="current_password"
                        class="absolute
                        right-3
                        top-1/2
                        -translate-y-1/2
                        w-9 h-9
                        rounded-lg
                        flex items-center justify-center
                        text-gray-400
                        hover:bg-gray-100
                        hover:text-gray-600
                        transition"
                        aria-label="Tampilkan password"
                    >

                        <i class="fa-solid fa-eye"></i>

                    </button>

                </div>


                @error('current_password')

                    <p class="text-xs text-red-500 mt-2">
                        {{ $message }}
                    </p>

                @enderror

            </div>


            {{-- =================================================
                 PASSWORD BARU
            ================================================== --}}
            <div class="mb-5">

                <label
                    for="password"
                    class="block
                    text-sm
                    font-semibold
                    text-gray-700
                    mb-2"
                >
                    Password Baru
                </label>


                <div class="relative">

                    <input
                        id="password"
                        type="password"
                        name="password"
                        autocomplete="new-password"
                        required
                        minlength="8"
                        class="w-full
                        rounded-xl
                        border
                        @error('password')
                            border-red-300
                        @else
                            border-gray-200
                        @enderror
                        bg-white
                        px-4 py-3
                        pr-12
                        text-sm
                        text-gray-700
                        placeholder-gray-400
                        focus:outline-none
                        focus:ring-2
                        focus:ring-emerald-500
                        focus:border-emerald-500
                        transition"
                        placeholder="Masukkan password baru"
                    >


                    <button
                        type="button"
                        data-toggle-password="password"
                        class="absolute
                        right-3
                        top-1/2
                        -translate-y-1/2
                        w-9 h-9
                        rounded-lg
                        flex items-center justify-center
                        text-gray-400
                        hover:bg-gray-100
                        hover:text-gray-600
                        transition"
                        aria-label="Tampilkan password"
                    >

                        <i class="fa-solid fa-eye"></i>

                    </button>

                </div>


                <p class="text-xs text-gray-400 mt-2">
                    Password baru minimal 8 karakter.
                </p>


                @error('password')

                    <p class="text-xs text-red-500 mt-1">
                        {{ $message }}
                    </p>

                @enderror

            </div>


            {{-- =================================================
                 KONFIRMASI PASSWORD
            ================================================== --}}
            <div class="mb-6">

                <label
                    for="password_confirmation"
                    class="block
                    text-sm
                    font-semibold
                    text-gray-700
                    mb-2"
                >
                    Konfirmasi Password Baru
                </label>


                <div class="relative">

                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        autocomplete="new-password"
                        required
                        minlength="8"
                        class="w-full
                        rounded-xl
                        border border-gray-200
                        bg-white
                        px-4 py-3
                        pr-12
                        text-sm
                        text-gray-700
                        placeholder-gray-400
                        focus:outline-none
                        focus:ring-2
                        focus:ring-emerald-500
                        focus:border-emerald-500
                        transition"
                        placeholder="Ulangi password baru"
                    >


                    <button
                        type="button"
                        data-toggle-password="password_confirmation"
                        class="absolute
                        right-3
                        top-1/2
                        -translate-y-1/2
                        w-9 h-9
                        rounded-lg
                        flex items-center justify-center
                        text-gray-400
                        hover:bg-gray-100
                        hover:text-gray-600
                        transition"
                        aria-label="Tampilkan password"
                    >

                        <i class="fa-solid fa-eye"></i>

                    </button>

                </div>


                @error('password_confirmation')

                    <p class="text-xs text-red-500 mt-2">
                        {{ $message }}
                    </p>

                @enderror

            </div>


            {{-- =================================================
                 INFORMASI VERIFIKASI EMAIL
            ================================================== --}}
            <div
                class="mb-6
                flex items-start gap-3
                rounded-2xl
                bg-blue-50
                border border-blue-100
                px-4 py-4"
            >

                <div
                    class="w-9 h-9
                    rounded-xl
                    bg-white
                    flex items-center justify-center
                    flex-shrink-0"
                >

                    <i class="fa-solid fa-envelope text-blue-600"></i>

                </div>


                <div>

                    <p class="text-sm font-semibold text-blue-800">
                        Verifikasi melalui email
                    </p>

                    <p class="text-xs text-blue-600 mt-1 leading-relaxed">

                        Setelah formulir dikirim, link verifikasi akan
                        dikirim ke email

                        <strong>
                            {{ $user->email }}
                        </strong>.

                        Link berlaku selama 15 menit.

                    </p>

                </div>

            </div>


            {{-- =================================================
                 ACTION BUTTON
            ================================================== --}}
            <div
                class="flex flex-col-reverse
                sm:flex-row
                sm:items-center
                sm:justify-end
                gap-3"
            >

                {{-- Kembali --}}
                <a
                    href="{{ route('admin.account.index') }}"
                    class="inline-flex
                    items-center
                    justify-center
                    gap-2
                    px-5 py-3
                    rounded-xl
                    border border-gray-200
                    bg-white
                    text-gray-600
                    text-sm
                    font-semibold
                    hover:bg-gray-50
                    transition"
                >

                    <i class="fa-solid fa-arrow-left text-xs"></i>

                    <span>
                        Kembali
                    </span>

                </a>


                {{-- Submit --}}
                <button
                    type="submit"
                    class="inline-flex
                    items-center
                    justify-center
                    gap-2
                    px-5 py-3
                    rounded-xl
                    bg-emerald-600
                    hover:bg-emerald-700
                    text-white
                    text-sm
                    font-semibold
                    shadow-sm
                    transition"
                >

                    <i class="fa-solid fa-paper-plane text-xs"></i>

                    <span>
                        Kirim Link Verifikasi
                    </span>

                </button>

            </div>

        </form>

    </div>


    {{-- =========================================================
         CATATAN KEAMANAN
    ========================================================== --}}
    <div
        class="mt-5
        flex items-start gap-3
        px-5 py-4
        rounded-2xl
        bg-white
        border border-gray-100"
    >

        <div
            class="w-9 h-9
            rounded-xl
            bg-emerald-50
            flex items-center justify-center
            flex-shrink-0"
        >

            <i class="fa-solid fa-shield-halved text-emerald-600"></i>

        </div>


        <div>

            <p class="text-sm font-semibold text-gray-700">
                Keamanan akun
            </p>

            <p class="text-xs text-gray-400 mt-1 leading-relaxed">

                Jangan berikan password kepada orang lain.
                Setelah mengirim permintaan perubahan password,
                pastikan Anda melakukan verifikasi melalui email
                yang terdaftar pada akun.

            </p>

        </div>

    </div>

</div>


{{-- =========================================================
     SHOW / HIDE PASSWORD
========================================================== --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const toggleButtons = document.querySelectorAll(
        '[data-toggle-password]'
    );

    toggleButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            const inputId = button.getAttribute(
                'data-toggle-password'
            );

            const input = document.getElementById(inputId);

            if (!input) {
                return;
            }

            const icon = button.querySelector('i');

            if (input.type === 'password') {

                input.type = 'text';

                if (icon) {
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                }

                button.setAttribute(
                    'aria-label',
                    'Sembunyikan password'
                );

            } else {

                input.type = 'password';

                if (icon) {
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }

                button.setAttribute(
                    'aria-label',
                    'Tampilkan password'
                );

            }

        });

    });

});
</script>

@endsection