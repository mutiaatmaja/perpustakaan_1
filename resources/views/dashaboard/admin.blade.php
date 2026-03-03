<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — Perpustakaan Digital</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #0b1d13;
        }

        .login-container {
            display: flex;
            min-height: 100vh;
        }

        /* ===== LEFT PANEL ===== */
        .left-panel {
            flex: 1;
            background: linear-gradient(135deg, #0f2a1d, #0b1d13);
            padding: 4rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: #ecfdf5;
        }

        .left-panel h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .left-panel span {
            color: #34d399;
        }

        .left-panel p {
            color: #9ca3af;
            margin-bottom: 2rem;
            max-width: 400px;
        }

        .feature-box {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
            background: rgba(52,211,153,0.08);
            padding: 1rem;
            border-radius: 12px;
            border: 1px solid rgba(52,211,153,0.15);
        }

        /* ===== RIGHT PANEL ===== */
        .right-panel {
            width: 420px;
            background: #111827;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem;
        }

        .login-card {
            width: 100%;
        }

        .login-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #ecfdf5;
            margin-bottom: 0.5rem;
            text-align: center;
        }

        .login-subtitle {
            text-align: center;
            color: #6b7280;
            margin-bottom: 2rem;
            font-size: 0.9rem;
        }

        .form-group {
            margin-bottom: 1.2rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.4rem;
            color: #9ca3af;
            font-size: 0.85rem;
        }

        .form-input {
            width: 100%;
            padding: 0.75rem;
            border-radius: 8px;
            border: 1px solid #374151;
            background: #1f2937;
            color: #ecfdf5;
        }

        .form-input:focus {
            outline: none;
            border-color: #34d399;
            box-shadow: 0 0 0 2px rgba(52,211,153,0.2);
        }

        .login-btn {
            width: 100%;
            padding: 0.85rem;
            background: linear-gradient(135deg, #34d399, #10b981);
            border: none;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 0.5rem;
        }

        .login-btn:hover {
            opacity: 0.9;
        }

        .login-footer {
            text-align: center;
            margin-top: 1.5rem;
            color: #6b7280;
            font-size: 0.85rem;
        }

        .login-footer a {
            color: #34d399;
            text-decoration: none;
            font-weight: 600;
        }

        .error-box {
            background: rgba(248,113,113,0.1);
            border: 1px solid rgba(248,113,113,0.3);
            padding: 0.75rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            color: #f87171;
            font-size: 0.85rem;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .left-panel {
                display: none;
            }
            .right-panel {
                width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="login-container">

    <!-- LEFT SIDE -->
    <div class="left-panel">
        <h1>Selamat Datang di <span>Perpustakaan Digital</span></h1>
        <p>Kelola buku, pantau peminjaman, dan akses koleksi dengan mudah.</p>

        <div class="feature-box">
            📚 Kelola ribuan koleksi buku
        </div>

        <div class="feature-box">
            ⏳ Pantau status peminjaman
        </div>

        <div class="feature-box">
            ⭐ Simpan buku favorit
        </div>
    </div>

    <!-- RIGHT SIDE -->
    <div class="right-panel">
        <div class="login-card">

            <h2 class="login-title">Masuk ke Akun</h2>
            <p class="login-subtitle">Gunakan username dan password Anda</p>

            @if($errors->any())
                <div class="error-box">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">Username</label>
                    <input type="text" name="Username" class="form-input"
                        value="{{ old('Username') }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="Password" class="form-input" required>
                </div>

                <button type="submit" class="login-btn">
                    Masuk
                </button>
            </form>

            <p class="login-footer">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar</a>
            </p>

        </div>
    </div>

</div>

</body>
</html>