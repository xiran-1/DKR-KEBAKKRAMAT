<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - DKR Kebakkramat</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #fdf8f0 0%, #f5e6d3 40%, #e8d5b8 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            padding: 1rem;
        }
        .login-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(139,94,60,0.15);
            padding: 2.5rem 2rem;
            max-width: 420px;
            width: 100%;
            border: 1px solid #f0e0cc;
            transition: all 0.3s ease;
        }
        .login-card:hover {
            box-shadow: 0 25px 70px rgba(139,94,60,0.2);
        }
        .login-logo {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 1.8rem;
        }
        .login-logo .icon {
            width: 72px;
            height: 72px;
            background: #f5e6d3;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.8rem;
        }
        .login-logo .icon i {
            font-size: 2.5rem;
            color: #6B3F23;
        }
        .login-logo h1 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #4A2810;
            margin: 0;
        }
        .login-logo p {
            font-size: 0.9rem;
            color: #8B5E3C;
            margin-top: 0.2rem;
        }
        .form-group {
            margin-bottom: 1.2rem;
        }
        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #4A2810;
            margin-bottom: 0.3rem;
        }
        .form-group input {
            width: 100%;
            padding: 0.7rem 1rem;
            border: 2px solid #e0d5c5;
            border-radius: 10px;
            font-size: 0.95rem;
            transition: all 0.25s;
            background: #fefdfb;
            outline: none;
        }
        .form-group input:focus {
            border-color: #8B5E3C;
            box-shadow: 0 0 0 4px rgba(139,94,60,0.08);
            background: white;
        }
        .btn-login {
            width: 100%;
            padding: 0.75rem;
            background: #8B5E3C;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        .btn-login:hover {
            background: #6B3F23;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(107,63,35,0.3);
        }
        .btn-login i {
            font-size: 1.1rem;
        }
        .register-link {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.9rem;
            color: #6B3F23;
        }
        .register-link a {
            color: #8B5E3C;
            font-weight: 600;
            text-decoration: underline;
            cursor: pointer;
        }
        .register-link a:hover {
            color: #4A2810;
        }
        .error-message {
            color: #c0392b;
            font-size: 0.85rem;
            margin-top: 0.3rem;
        }
        .flash-error {
            background: #fce4e4;
            border-left: 4px solid #c0392b;
            padding: 0.7rem 1rem;
            border-radius: 8px;
            color: #721c24;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }
        .flash-success {
            background: #d4edda;
            border-left: 4px solid #2E7D32;
            padding: 0.7rem 1rem;
            border-radius: 8px;
            color: #155724;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <!-- Logo & Title -->
        <div class="login-logo">
            <div class="icon" style="background: transparent;">
                <img src="{{ asset('images/dkrkebakkramat-logo.png') }}" alt="DKR Kebakkramat" class="w-16 h-16 object-contain rounded-lg">
            </div>
            <h1>DKR Kebakkramat</h1>
            <p>Dewan Kerja Ranting Kebakkramat</p>
        </div>

        <!-- Flash Messages -->
        @if(session('status'))
            <div class="flash-success">{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="flash-error">{{ $errors->first() }}</div>
        @endif

        <!-- Form Login -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" required autofocus autocomplete="username" placeholder="Masukkan username">
                @error('username')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="Masukkan password">
                @error('password')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1.5rem;">
                <input type="checkbox" name="remember" id="remember" style="width: auto; margin: 0;">
                <label for="remember" style="margin: 0; font-weight: normal; font-size: 0.9rem;">Ingat saya</label>
            </div>

            <button type="submit" class="btn-login">
                <i class="fas fa-sign-in-alt"></i> Masuk
            </button>
        </form>

        <!-- Register Link -->
        <div class="register-link">
            Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
        </div>
    </div>
</body>
</html>