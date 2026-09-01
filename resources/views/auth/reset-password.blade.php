<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reset Password</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .reset-container {
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }

        .reset-card {
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }

        .icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 20px;
            background: #e8f0fe;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
        }

        h1 {
            text-align: center;
            font-size: 26px;
            color: #222;
            margin-bottom: 10px;
        }

        .description {
            text-align: center;
            color: #777;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            color: #444;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }

        input:focus {
            border-color: #1d5b3e;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 8px;
            background: #1d5b3e;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: #1d5b3e;
        }

        .back-login {
            text-align: center;
            margin-top: 22px;
        }

        .back-login a {
            color: #1d5b3e;
            text-decoration: none;
            font-size: 14px;
        }

        .back-login a:hover {
            text-decoration: underline;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }
    </style>
</head>

<body>

    <div class="reset-container">

        <div class="reset-card">

            <!-- Icon -->
            <div class="icon">
                🔐
            </div>

            <!-- Judul -->
            <h1>Reset Password</h1>

            <!-- Deskripsi -->
            <p class="description">
                Buat password baru untuk akun Anda.
                Pastikan password yang digunakan mudah diingat
                tetapi tetap aman.
            </p>

            <!-- Form -->
            <form method="POST" action="{{ route('password.update') }}">

                @csrf

                <!-- Token -->
                <input
                    type="hidden"
                    name="token"
                    value="{{ $token }}">

                <!-- Email -->
                <input
                    type="hidden"
                    name="email"
                    value="{{ $email }}">

                <!-- Password Baru -->
                <div class="form-group">

                    <label for="password">
                        Password Baru
                    </label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Masukkan password baru"
                        required
                        autocomplete="new-password">

                    @error('password')
                        <p class="error">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <!-- Konfirmasi Password -->
                <div class="form-group">

                    <label for="password_confirmation">
                        Konfirmasi Password
                    </label>

                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        placeholder="Masukkan kembali password"
                        required
                        autocomplete="new-password">

                </div>

                <!-- Button -->
                <button type="submit">
                    Reset Password
                </button>

            </form>

            <!-- Kembali -->
            <div class="back-login">

                <a href="{{ route('login') }}">
                    ← Kembali ke Login
                </a>

            </div>

        </div>

    </div>

</body>

</html>