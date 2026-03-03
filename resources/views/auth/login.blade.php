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
            background: linear-gradient(135deg, #0f1f14, #0a1f14);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-card {
            background: #111827;
            width: 100%;
            max-width: 400px;
            padding: 2.5rem;
            border-radius: 16px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.4);
            border: 1px solid rgba(52,211,153,0.15);
        }

        .login-title {
            text-align: center;
            font-size: 1.8rem;
            font-weight: 700;
            color: #ecfdf5;
            margin-bottom: 0.5rem;
        }

        .login-subtitle {
            text-align: center;
            font-size: 0.9rem;
            color: #6b7280;
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            font-size: 0.85rem;
            margin-bottom: 0.5rem;
            color: #9ca3af;
        }

        .form-input {
            width: 100%;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            border: 1px solid #374151;
            background: #1f2937;
            color: #ecfdf5;
            font-size: 0.9rem;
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
            color: #0a0f0d;
            font-weight: 700;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 0.5rem;
            transition: 0.3s;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(52,211,153,0.4);
        }

        .login-footer {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.85rem;
            color: #6b7280;
        }

        .login-footer a {
            color: #34d399;
            font-weight: 600;
            text-decoration: none;
        }

        .error-box {
            background: rgba(248,113,113,0.1);
            border: 1px solid rgba(248,113,113,0.3);
            padding: 0.75rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            font-size: 0.85rem;
            color: #f87171;
        }
    </style>
</head>
<body>

<div class="login-card">

    <h2 class="login-title">Perpustakaan Digital</h2>
    <p class="login-subtitle">Masuk ke akun Anda</p>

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
            Masuk Sekarang
        </button>
    </form>

    <p class="login-footer">
        Belum punya akun?
        <a href="{{ route('register') }}">Daftar</a>
    </p>

</div>

</body>
</html> 