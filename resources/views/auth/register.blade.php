<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar - DKR Kebakkramat</title>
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
        .register-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(139,94,60,0.15);
            padding: 2.5rem 2rem;
            max-width: 480px;
            width: 100%;
            border: 1px solid #f0e0cc;
            transition: all 0.3s ease;
        }
        .register-card:hover {
            box-shadow: 0 25px 70px rgba(139,94,60,0.2);
        }
        .register-logo {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 1.8rem;
        }
        .register-logo .icon {
            width: 72px;
            height: 72px;
            background: #f5e6d3;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.8rem;
        }
        .register-logo .icon i {
            font-size: 2.5rem;
            color: #6B3F23;
        }
        .register-logo h1 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #4A2810;
            margin: 0;
        }
        .register-logo p {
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
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 0.7rem 1rem;
            border: 2px solid #e0d5c5;
            border-radius: 10px;
            font-size: 0.95rem;
            transition: all 0.25s;
            background: #fefdfb;
            outline: none;
        }
        .form-group input:focus,
        .form-group select:focus {
            border-color: #8B5E3C;
            box-shadow: 0 0 0 4px rgba(139,94,60,0.08);
            background: white;
        }
        .btn-register {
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
        .btn-register:hover {
            background: #6B3F23;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(107,63,35,0.3);
        }
        .login-link {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.9rem;
            color: #6B3F23;
        }
        .login-link a {
            color: #8B5E3C;
            font-weight: 600;
            text-decoration: underline;
            cursor: pointer;
        }
        .login-link a:hover {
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
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        @media (max-width: 480px) {
            .grid-2 {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="register-card">
        <div class="register-logo">
            <div class="icon">
                <i class="fas fa-tree"></i>
                {{-- Ganti dengan logo asli:
                <img src="{{ asset('images/logo-dkr.png') }}" alt="DKR Kebakkramat" class="w-full h-full object-contain">
                --}}
            </div>
            <h1>DKR Kebakkramat</h1>
            <p>Dewan Kerja Ranting Kebakkramat</p>
        </div>

        @if ($errors->any())
            <div class="flash-error">
                <ul class="list-disc pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="grid-2">
                <div class="form-group">
                    <label for="name">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
                    @error('name') <div class="error-message">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="username">Username <span class="text-red-500">*</span></label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}" required>
                    @error('username') <div class="error-message">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label for="email">Email <span class="text-red-500">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                    @error('email') <div class="error-message">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="jabatan">Jabatan <span class="text-red-500">*</span></label>
                    <select id="jabatan" name="jabatan" required>
                        <option value="">-- Pilih --</option>
                        <option value="Ketua" {{ old('jabatan') == 'Ketua' ? 'selected' : '' }}>Ketua</option>
                        <option value="Wakil Ketua" {{ old('jabatan') == 'Wakil Ketua' ? 'selected' : '' }}>Wakil Ketua</option>
                        <option value="Sekretaris" {{ old('jabatan') == 'Sekretaris' ? 'selected' : '' }}>Sekretaris</option>
                        <option value="Bendahara" {{ old('jabatan') == 'Bendahara' ? 'selected' : '' }}>Bendahara</option>
                        <option value="Anggota" {{ old('jabatan') == 'Anggota' ? 'selected' : '' }}>Anggota</option>
                    </select>
                    @error('jabatan') <div class="error-message">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label for="password">Password <span class="text-red-500">*</span></label>
                    <input type="password" id="password" name="password" required>
                    @error('password') <div class="error-message">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password <span class="text-red-500">*</span></label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required>
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label for="tgl_lahir">Tanggal Lahir</label>
                    <input type="date" id="tgl_lahir" name="tgl_lahir" value="{{ old('tgl_lahir') }}">
                    @error('tgl_lahir') <div class="error-message">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="no_hp">No HP</label>
                    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}">
                    @error('no_hp') <div class="error-message">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat</label>
                <input type="text" id="alamat" name="alamat" value="{{ old('alamat') }}">
                @error('alamat') <div class="error-message">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn-register">
                <i class="fas fa-user-plus"></i> Daftar
            </button>
        </form>

        <div class="login-link">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </div>
    </div>
</body>
</html>