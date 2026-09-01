<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Jam Digital</title>

    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body class="font-['Poppins'] min-h-screen bg-slate-100 bg-[radial-gradient(ellipse_at_top_left,_var(--tw-gradient-stops))] from-slate-100 via-indigo-50/40 to-slate-100 flex items-center justify-center p-4">

<div class="w-full max-w-[420px] my-auto">

    <!-- CARD UTAMA -->
    <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 p-8 sm:p-10 border border-slate-100">

        <!-- Logo -->
        <div class="flex justify-center">
            <div class="w-20 h-20 rounded-full bg-slate-50 border border-slate-200/80 flex items-center justify-center shadow-inner overflow-hidden">
                <i class="fa-solid fa-clock text-3xl text-[#024936]"></i>
            </div>
        </div>

        <!-- Judul -->
        <div class="text-center mt-5">
            <p class="uppercase tracking-[2px] text-[#024936] text-[11px] font-bold">
                JAM DIGITAL
            </p>

            <h1 class="text-xl font-bold text-gray-800 mt-1.5">
                Masuk ke Portal Admin
            </h1>

            <p class="text-gray-400 text-xs mt-2 leading-relaxed max-w-[280px] mx-auto">
                Silakan masuk menggunakan akun administrator untuk mengelola sistem Jam Digital.
            </p>
        </div>

        <!-- Notifikasi Error -->
        @if ($errors->any())
            <div class="mt-5 rounded-lg bg-red-50 border border-red-200 text-red-600 text-xs px-4 py-3">
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('status'))
            <div class="mt-5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-600 text-xs px-4 py-3">
                {{ session('status') }}
            </div>
        @endif

        <!-- Form Login -->
        <form action="{{ route('login') }}" method="POST" class="mt-6 space-y-4">
            @csrf

            <!-- Email -->
            <div>
                <label for="email" class="block mb-1.5 text-xs font-medium text-gray-600">
                    Email
                </label>

                <div class="relative flex items-center">
                    <div class="absolute left-3.5 text-gray-400">
                        <i class="fa-regular fa-user text-sm"></i>
                    </div>

                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="Masukkan email"
                        class="w-full h-11 pl-10 pr-4 text-xs rounded-lg border border-gray-200 bg-slate-50/50 text-gray-700 outline-none focus:bg-white focus:border-[#024936] focus:ring-1 focus:ring-[#024936] transition placeholder:text-gray-300">
                </div>
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block mb-1.5 text-xs font-medium text-gray-600">
                    Kata Sandi
                </label>

                <div class="relative flex items-center">
                    <div class="absolute left-3.5 text-gray-400">
                        <i class="fa-solid fa-lock text-sm"></i>
                    </div>

                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        placeholder="Masukkan password"
                        class="w-full h-11 pl-10 pr-10 text-xs rounded-lg border border-gray-200 bg-slate-50/50 text-gray-700 outline-none focus:bg-white focus:border-[#024936] focus:ring-1 focus:ring-[#024936] transition placeholder:text-gray-300">

                    <button
                        id="togglePassword"
                        type="button"
                        class="absolute right-3 text-gray-400 hover:text-gray-600 transition">
                        <i id="eyeIcon" class="fa-regular fa-eye text-sm"></i>
                    </button>
                </div>
            </div>

            <!-- Remember -->
            <div class="flex justify-between items-center pt-1 text-xs">
                <label class="flex items-center gap-2 text-gray-500 cursor-pointer">
                    <input
                        type="checkbox"
                        name="remember"
                        class="w-3.5 h-3.5 rounded border-gray-300 text-[#024936] focus:ring-0">
                    Ingat Saya
                </label>
            </div>

            <!-- Lupa Password -->
            <div class="text-right text-xs mt-1">
                <a href="{{ route('password.request') }}" class="text-[#024936] hover:text-[#013527] font-medium transition">
                    Lupa Kata Sandi?
                </a>
            </div>

            <!-- Button Masuk -->
            <button
                type="submit"
                class="w-full h-11 mt-4 rounded-lg bg-[#024936] hover:bg-[#013527] text-white font-medium text-xs tracking-wide shadow-md transition-all flex items-center justify-center gap-2">
                Masuk
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </button>
        </form>

    </div>

</div>

<!-- Script Toggle Password -->
<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');

    if (togglePassword && passwordInput && eyeIcon) {
        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            eyeIcon.classList.toggle('fa-eye');
            eyeIcon.classList.toggle('fa-eye-slash');
        });
    }
</script>

</body>
</html>
