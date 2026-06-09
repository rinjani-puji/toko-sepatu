<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | {{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 50%, #1e293b 100%);
            position: relative;
            overflow: hidden;
            padding: 20px 0;
        }
        body::before {
            content: '';
            position: fixed;
            top: -200px; right: -200px;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(139,92,246,0.3) 0%, transparent 70%);
            animation: blob1 8s ease-in-out infinite;
            z-index: 0;
        }
        body::after {
            content: '';
            position: fixed;
            bottom: -200px; left: -200px;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(99,102,241,0.25) 0%, transparent 70%);
            animation: blob2 10s ease-in-out infinite;
            z-index: 0;
        }
        @keyframes blob1 { 0%,100%{transform:translate(0,0) scale(1);} 50%{transform:translate(-60px,40px) scale(1.1);} }
        @keyframes blob2 { 0%,100%{transform:translate(0,0) scale(1);} 50%{transform:translate(40px,-60px) scale(1.08);} }

        .register-container {
            position: relative; z-index: 1;
            width: 100%; max-width: 480px;
            padding: 20px;
        }
        .register-card {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 24px;
            padding: 40px 36px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.4);
        }
        .logo-section { text-align: center; margin-bottom: 28px; }
        .logo-icon {
            width: 66px; height: 66px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            font-size: 32px;
            margin: 0 auto 12px;
            box-shadow: 0 8px 24px rgba(99,102,241,0.4);
        }
        .app-title    { color: #fff; font-size: 1.5rem; font-weight: 700; }
        .app-subtitle { color: #94a3b8; font-size: 0.875rem; margin-top: 4px; }

        .form-label {
            display: block;
            color: #e2e8f0;
            font-weight: 500;
            font-size: 0.875rem;
            margin-bottom: 7px;
        }
        .input-group { position: relative; margin-bottom: 18px; }
        .input-icon {
            position: absolute; left: 14px; top: 50%;
            transform: translateY(-50%);
            color: #64748b; font-size: 1rem; z-index: 1;
        }
        .form-control {
            width: 100%;
            background: rgba(255,255,255,0.08);
            border: 1.5px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            color: #fff;
            padding: 12px 14px 12px 42px;
            font-family: 'Inter', sans-serif;
            font-size: 0.9rem;
            transition: all 0.25s;
            outline: none;
        }
        .form-control::placeholder { color: #475569; }
        .form-control:focus {
            border-color: #6366f1;
            background: rgba(99,102,241,0.1);
            box-shadow: 0 0 0 3px rgba(99,102,241,0.2);
        }
        .form-control.is-invalid { border-color: #ef4444; }
        .invalid-feedback { color: #f87171; font-size: 0.8rem; margin-top: -12px; margin-bottom: 10px; }

        .btn-register {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-family: 'Inter', sans-serif;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(99,102,241,0.4);
            margin-top: 6px;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(99,102,241,0.5);
            filter: brightness(1.05);
        }
        .divider {
            text-align: center; color: #475569;
            font-size: 0.8rem; margin: 18px 0; position: relative;
        }
        .divider::before, .divider::after {
            content: '';
            position: absolute; top: 50%;
            width: calc(50% - 25px); height: 1px;
            background: rgba(255,255,255,0.1);
        }
        .divider::before { left: 0; }
        .divider::after  { right: 0; }
        .login-link { text-align: center; color: #94a3b8; font-size: 0.875rem; }
        .login-link a { color: #818cf8; font-weight: 600; text-decoration: none; }
        .login-link a:hover { color: #a5b4fc; }

        .alert-error {
            background: rgba(239,68,68,0.15);
            border: 1px solid rgba(239,68,68,0.3);
            border-radius: 10px;
            padding: 12px 16px; color: #fca5a5;
            font-size: 0.875rem; margin-bottom: 18px;
        }
    </style>
</head>
<body>

<div class="register-container">
    <div class="register-card">

        <!-- Logo -->
        <div class="logo-section">
            <div class="logo-icon">🍎</div>
            <div class="app-title">Crud Buah</div>
            <div class="app-subtitle">Buat akun baru Anda</div>
        </div>

        @if($errors->any())
        <div class="alert-error">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            @foreach($errors->all() as $error)
                {{ $error }}<br>
            @endforeach
        </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Nama -->
            <label class="form-label" for="name">
                <i class="bi bi-person me-1"></i> Nama Lengkap
            </label>
            <div class="input-group">
                <i class="bi bi-person input-icon"></i>
                <input type="text" class="form-control @error('name') is-invalid @enderror"
                       id="name" name="name" value="{{ old('name') }}"
                       placeholder="Nama Anda" required autofocus autocomplete="name">
            </div>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            <!-- Email -->
            <label class="form-label" for="email">
                <i class="bi bi-envelope me-1"></i> Email
            </label>
            <div class="input-group">
                <i class="bi bi-envelope input-icon"></i>
                <input type="email" class="form-control @error('email') is-invalid @enderror"
                       id="email" name="email" value="{{ old('email') }}"
                       placeholder="nama@email.com" required autocomplete="username">
            </div>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            <!-- Password -->
            <label class="form-label" for="password">
                <i class="bi bi-lock me-1"></i> Password
            </label>
            <div class="input-group">
                <i class="bi bi-lock input-icon"></i>
                <input type="password" class="form-control @error('password') is-invalid @enderror"
                       id="password" name="password"
                       placeholder="Min. 8 karakter" required autocomplete="new-password">
            </div>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            <!-- Confirm Password -->
            <label class="form-label" for="password_confirmation">
                <i class="bi bi-shield-lock me-1"></i> Konfirmasi Password
            </label>
            <div class="input-group">
                <i class="bi bi-shield-lock input-icon"></i>
                <input type="password" class="form-control"
                       id="password_confirmation" name="password_confirmation"
                       placeholder="Ulangi password" required autocomplete="new-password">
            </div>

            <button type="submit" class="btn-register">
                <i class="bi bi-person-plus me-2"></i> Buat Akun
            </button>
        </form>

        <div class="divider">atau</div>
        <div class="login-link">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </div>

    </div>
</div>

</body>
</html>
