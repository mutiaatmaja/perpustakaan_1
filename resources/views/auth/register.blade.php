<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — Perpustakaan Digital</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .register-wrap {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.5rem;
            position: relative;
        }

        .register-bg-grid {
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(52,211,153,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(52,211,153,0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
        }

        .register-bg-glow1 {
            position: fixed;
            top: -200px;
            right: -200px;
            width: 700px;
            height: 700px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(52,211,153,0.06) 0%, transparent 70%);
            pointer-events: none;
        }

        .register-bg-glow2 {
            position: fixed;
            bottom: -200px;
            left: -200px;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(16,185,129,0.04) 0%, transparent 70%);
            pointer-events: none;
        }

        .register-card {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 520px;
            background: var(--bg-card);
            border: 1px solid var(--border-primary);
            border-radius: 24px;
            padding: 2.5rem 2rem;
            box-shadow: 0 24px 80px rgba(0,0,0,0.6), 0 0 60px rgba(52,211,153,0.05);
        }

        .register-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .register-icon {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, rgba(52,211,153,0.15), rgba(16,185,129,0.08));
            border: 1px solid rgba(52,211,153,0.2);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.625rem;
            color: #34d399;
            margin: 0 auto 1.25rem;
        }

        .register-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.75rem;
            font-weight: 700;
            color: #ecfdf5;
            margin-bottom: 0.375rem;
        }

        .register-subtitle {
            font-size: 0.875rem;
            color: #6b7280;
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .form-group {
            margin-bottom: 1.125rem;
        }

        .form-group-full {
            grid-column: 1 / -1;
        }

        .form-input-wrap {
            position: relative;
        }

        .form-input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #4b5563;
            font-size: 0.875rem;
            pointer-events: none;
        }

        .form-input-wrap .form-input {
            padding-left: 2.75rem;
        }

        .register-btn {
            width: 100%;
            padding: 0.875rem;
            background: linear-gradient(135deg, #34d399, #10b981);
            color: #0a0f0d;
            font-weight: 700;
            font-size: 0.9375rem;
            font-family: inherit;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 6px 24px rgba(52,211,153,0.3);
            margin-top: 0.25rem;
        }

        .register-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 32px rgba(52,211,153,0.4);
        }

        .register-footer {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.875rem;
            color: #6b7280;
        }

        .register-footer a {
            color: #34d399;
            font-weight: 600;
            text-decoration: none;
        }

        .register-footer a:hover {
            text-decoration: underline;
        }

        .error-box {
            background: rgba(248,113,113,0.08);
            border: 1px solid rgba(248,113,113,0.2);
            border-radius: 10px;
            padding: 0.875rem 1rem;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.625rem;
            color: #f87171;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            color: #6b7280;
            font-size: 0.8rem;
            text-decoration: none;
            margin-bottom: 1.5rem;
            transition: color 0.2s;
        }

        .back-link:hover { color: #34d399; }

        .divider-line {
            height: 1px;
            background: rgba(52,211,153,0.08);
            margin: 1.5rem 0;
        }
    </style>
</head>
<body>

<div class="register-bg-grid"></div>
<div class="register-bg-glow1"></div>
<div class="register-bg-glow2"></div>

<div class="register-wrap">
    <div class="register-card">

        <a href="{{ route('login') }}" class="back-link">
            <i class="fas fa-arrow-left"></i>
            Kembali ke Login
        </a>

        <div class="register-header">
            <div class="register-icon">
                <i class="fas fa-user-plus"></i>
            </div>
            <h1 class="register-title">Daftar Akun perpustakaan Digital</h1>
            <p class="register-subtitle">Isi data diri Anda untuk mendaftar</p>
        </div>

        @if($errors->any())
            <div class="error-box">
                <i class="fas fa-circle-exclamation"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('register.submit') }}">
            @csrf

            <div class="form-grid-2">
                <div class="form-group form-group-full">
                    <label class="form-label">Nama Lengkap</label>
                    <div class="form-input-wrap">
                        <span class="form-input-icon"><i class="fas fa-id-card"></i></span>
                        <input type="text" name="NamaLengkap" id="nama_lengkap" class="form-input" placeholder="Nama lengkap Anda" value="{{ old('NamaLengkap') }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Username</label>
                    <div class="form-input-wrap">
                        <span class="form-input-icon"><i class="fas fa-at"></i></span>
                        <input type="text" name="Username" id="username" class="form-input" placeholder="username" value="{{ old('Username') }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Email</label>
                    <div class="form-input-wrap">
                        <span class="form-input-icon"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="Email" id="email" class="form-input" placeholder="email@contoh.com" value="{{ old('Email') }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="form-input-wrap">
                        <span class="form-input-icon"><i class="fas fa-lock"></i></span>
                        <input type="password" name="Password" id="password" class="form-input" placeholder="Minimal 8 karakter" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Konfirmasi Password</label>
                    <div class="form-input-wrap">
                        <span class="form-input-icon"><i class="fas fa-lock-open"></i></span>
                        <input type="password" name="Password_confirmation" id="password_confirm" class="form-input" placeholder="Ulangi password" required>
                    </div>
                </div>

                <div class="form-group form-group-full">
                    <label class="form-label">Daftar Sebagai</label>
                    <div class="form-input-wrap">
                        <span class="form-input-icon"><i class="fas fa-user-shield"></i></span>
                        <select name="Role" id="role" class="form-input" required>
                            <option value="">— Pilih Role —</option>
                            <option value="administrator" {{ old('Role') == 'administrator' ? 'selected' : '' }}>Administrator</option>
                            <option value="peminjam" {{ old('Role') == 'peminjam' ? 'selected' : '' }}>Peminjam</option>
                        </select>
                    </div>
                </div>
            </div>

            <button type="submit" id="register-btn" class="register-btn">
                <i class="fas fa-user-plus" style="margin-right:0.5rem;"></i>
                Buat Akun
            </button>

        </form>

        <p class="register-footer">
            Sudah punya akun?
            <a href="{{ route('login') }}">Masuk di sini</a>
        </p>
    </div>
</div>

</body>
</html>
