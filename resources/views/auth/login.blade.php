<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | {{ config('app.name') }}</title>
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
        }

        /* Animated background blobs */
        body::before {
            content: '';
            position: fixed;
            top: -200px; left: -200px;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(99,102,241,0.3) 0%, transparent 70%);
            animation: blob1 8s ease-in-out infinite;
            z-index: 0;
        }
        body::after {
            content: '';
            position: fixed;
            bottom: -200px; right: -200px;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(139,92,246,0.25) 0%, transparent 70%);
            animation: blob2 10s ease-in-out infinite;
            z-index: 0;
        }
        @keyframes blob1 { 0%,100%{transform:translate(0,0) scale(1);} 50%{transform:translate(60px,40px) scale(1.1);} }
        @keyframes blob2 { 0%,100%{transform:translate(0,0) scale(1);} 50%{transform:translate(-40px,-60px) scale(1.08);} }

        .login-container {
            position: relative; z-index: 1;
            width: 100%; max-width: 460px;
            padding: 20px;
        }

        .login-card {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 24px;
            padding: 40px 36px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.4);
        }

        /* Logo */
        .logo-section { text-align: center; margin-bottom: 32px; }
        .logo-icon {
            width: 72px; height: 72px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 36px;
            margin: 0 auto 14px;
            box-shadow: 0 8px 24px rgba(99,102,241,0.4);
        }
        .app-title { color: #fff; font-size: 1.6rem; font-weight: 700; }
        .app-subtitle { color: #94a3b8; font-size: 0.875rem; margin-top: 4px; }

        /* Form */
        .form-label {
            display: block;
            color: #e2e8f0;
            font-weight: 500;
            font-size: 0.875rem;
            margin-bottom: 8px;
        }
        .input-group {
            position: relative;
            margin-bottom: 20px;
        }
        .input-icon {
            position: absolute;
            left: 14px; top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 1rem;
            z-index: 1;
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
        .invalid-feedback { color: #f87171; font-size: 0.8rem; margin-top: -14px; margin-bottom: 12px; }

        /* Remember me */
        .remember-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }
        .remember-label {
            display: flex; align-items: center; gap: 8px;
            color: #94a3b8; font-size: 0.875rem; cursor: pointer;
        }
        .remember-label input[type=checkbox] { accent-color: #6366f1; width: 16px; height: 16px; }
        .forgot-link { color: #818cf8; font-size: 0.875rem; text-decoration: none; transition: color 0.2s; }
        .forgot-link:hover { color: #a5b4fc; }

        /* Button */
        .btn-login {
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
            letter-spacing: 0.3px;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(99,102,241,0.5);
            filter: brightness(1.05);
        }
        .btn-login:active { transform: translateY(0); }

        /* Divider */
        .divider {
            text-align: center;
            color: #475569;
            font-size: 0.8rem;
            margin: 20px 0;
            position: relative;
        }
        .divider::before, .divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: calc(50% - 30px);
            height: 1px;
            background: rgba(255,255,255,0.1);
        }
        .divider::before { left: 0; }
        .divider::after  { right: 0; }

        /* Register link */
        .register-link {
            text-align: center;
            color: #94a3b8;
            font-size: 0.875rem;
        }
        .register-link a {
            color: #818cf8; font-weight: 600;
            text-decoration: none; transition: color 0.2s;
        }
        .register-link a:hover { color: #a5b4fc; }

        /* Error alert */
        .alert-error {
            background: rgba(239,68,68,0.15);
            border: 1px solid rgba(239,68,68,0.3);
            border-radius: 10px;
            padding: 12px 16px;
            color: #fca5a5;
            font-size: 0.875rem;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-card">

        <!-- Logo -->
        <div class="logo-section">
            <div class="logo-icon">🍎</div>
            <div class="app-title">Rinjani Shoes</div>
            <div class="app-subtitle">Masuk ke akun Anda</div>
        </div>

        <!-- Validation Errors -->
        @if($errors->any())
        <div class="alert-error">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            @foreach($errors->all() as $error)
                {{ $error }}<br>
            @endforeach
        </div>
        @endif

        <!-- Session Status -->
        @if(session('status'))
        <div class="alert-error" style="background:rgba(16,185,129,0.15); border-color:rgba(16,185,129,0.3); color:#6ee7b7;">
            {{ session('status') }}
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <label class="form-label" for="email">
                <i class="bi bi-envelope me-1"></i> Email
            </label>
            <div class="input-group">
                <i class="bi bi-envelope input-icon"></i>
                <input type="email" class="form-control @error('email') is-invalid @enderror"
                       id="email" name="email" value="{{ old('email') }}"
                       placeholder="nama@email.com" required autofocus autocomplete="username">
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
                       placeholder="••••••••" required autocomplete="current-password">
            </div>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            <!-- Remember & Forgot -->
            <div class="remember-row">
                <label class="remember-label">
                    <input type="checkbox" name="remember"> Ingat saya
                </label>
                @if(Route::has('password.request'))
                    <a class="forgot-link" href="{{ route('password.request') }}">Lupa password?</a>
                @endif
            </div>

            <!-- Submit -->
            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right me-2"></i> Masuk
            </button>
        </form>

        @if(Route::has('register'))
        <div class="divider">atau</div>
        <div class="register-link">
            Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
        </div>
        @endif

    </div>
</div>

</body>
</html>
