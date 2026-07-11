<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>DKR Kebakkramat - @yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('images/dkrkebakkramat-logo.png') }}">
    <style>
        /* ===== SIDEBAR & LAYOUT ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #fdf8f0;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
        }

        .app-container {
            display: flex;
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 260px;
            background: #ffffff;
            border-right: 1px solid #e5d5c0;
            height: 100vh;
            position: sticky;
            top: 0;
            overflow-y: auto;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            padding: 1.8rem 1.5rem 1.2rem;
            text-align: center;
            border-bottom: 1px solid #f0e0cc;
        }

        .sidebar-brand .logo-icon {
            width: 56px;
            height: 56px;
            background: #f5e6d3;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.6rem;
        }

        .sidebar-brand .logo-icon i {
            font-size: 2rem;
            color: #6B3F23;
        }

        .sidebar-brand h2 {
            font-size: 1.15rem;
            font-weight: 700;
            color: #4A2810;
            margin: 0;
        }

        .sidebar-brand p {
            font-size: 0.7rem;
            color: #8B5E3C;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 0.15rem;
        }

        .sidebar-nav {
            flex: 1;
            padding: 1.2rem 1rem 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.15rem;
        }

        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.6rem 0.9rem;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            color: #5D3A1A;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .sidebar-nav .nav-link i {
            width: 1.3rem;
            text-align: center;
            font-size: 1rem;
            color: #8B5E3C;
        }

        .sidebar-nav .nav-link:hover {
            background: #f5e6d3;
            color: #4A2810;
        }

        .sidebar-nav .nav-link:hover i {
            color: #4A2810;
        }

        .sidebar-nav .nav-link.active {
            background: #f5e6d3;
            color: #4A2810;
            font-weight: 600;
            border-left: 3px solid #8B5E3C;
        }

        .sidebar-nav .nav-link.active i {
            color: #4A2810;
        }

        .sidebar-nav .nav-divider {
            border: none;
            border-top: 1px solid #f0e0cc;
            margin: 0.5rem 0.8rem;
        }

        .sidebar-footer {
            padding: 1rem 1rem 1.5rem;
            border-top: 1px solid #f0e0cc;
        }

        .sidebar-footer .btn-logout {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            width: 100%;
            padding: 0.6rem;
            border: 1.5px solid #8B5E3C;
            border-radius: 8px;
            background: transparent;
            color: #8B5E3C;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .sidebar-footer .btn-logout:hover {
            background: #8B5E3C;
            color: white;
        }

        .sidebar-footer .btn-logout i {
            font-size: 0.9rem;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            flex: 1;
            padding: 1.8rem 2.2rem;
            overflow-y: auto;
            max-height: 100vh;
            background: #fdf8f0;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                border-right: none;
                border-bottom: 1px solid #e5d5c0;
            }
            .main-content {
                padding: 1rem;
                max-height: none;
            }
        }

        /* ===== KARTU & TOMBOL ===== */
        .card-pramuka {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(139,94,60,0.08);
            border: 1px solid #f0e0cc;
            padding: 1.5rem;
            transition: all 0.3s ease;
        }

        .card-pramuka:hover {
            box-shadow: 0 6px 24px rgba(139,94,60,0.12);
        }

        .btn-pramuka {
            background: #8B5E3C;
            color: white;
            border: none;
            padding: 0.6rem 1.4rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s;
        }

        .btn-pramuka:hover {
            background: #6B3F23;
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(107,63,35,0.3);
        }

        .btn-outline-pramuka {
            background: transparent;
            color: #8B5E3C;
            border: 2px solid #8B5E3C;
            padding: 0.55rem 1.3rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s;
        }

        .btn-outline-pramuka:hover {
            background: #8B5E3C;
            color: white;
        }

        .btn-danger {
            background: #c0392b;
            color: white;
            border: none;
            padding: 0.5rem 1.2rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s;
        }

        .btn-danger:hover {
            background: #a93226;
        }

        .btn-sm {
            padding: 0.35rem 0.8rem;
            font-size: 0.8rem;
            border-radius: 6px;
        }

        .btn-xs {
            padding: 0.25rem 0.55rem;
            font-size: 0.7rem;
            border-radius: 5px;
        }

        .input-pramuka {
            width: 100%;
            padding: 0.65rem 1rem;
            border: 2px solid #e0d5c5;
            border-radius: 8px;
            font-size: 0.95rem;
            transition: all 0.25s;
            background: #fefdfb;
            outline: none;
        }

        .input-pramuka:focus {
            border-color: #8B5E3C;
            box-shadow: 0 0 0 3px rgba(139,94,60,0.1);
            background: white;
        }

        .status-lunas {
            background: #d4edda;
            color: #155724;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 600;
            display: inline-block;
        }

        .status-belum {
            background: #fce4e4;
            color: #721c24;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 600;
            display: inline-block;
        }

        /* ===== TABEL ===== */
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background: #f5e6d3;
            color: #4A2810;
            font-weight: 700;
            padding: 0.7rem 0.8rem;
            text-align: left;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        td {
            padding: 0.65rem 0.8rem;
            border-bottom: 1px solid #f0e0cc;
            font-size: 0.9rem;
        }
        tr:hover td {
            background: #fef9f2;
        }

        /* ===== TEXT COLORS ===== */
        .text-pramuka-700 { color: #4A2810; }
        .text-pramuka-600 { color: #6B3F23; }
        .text-pramuka-500 { color: #8B5E3C; }
        .text-pramuka-400 { color: #B0895E; }

        .bg-pramuka-50 { background: #fdf8f0; }
        .bg-pramuka-100 { background: #f5e6d3; }

        .border-pramuka-100 { border-color: #f0e0cc; }
        .border-pramuka-200 { border-color: #e5d5c0; }
    </style>
</head>
<body>

<div class="app-container">

    <!-- ============================================================ -->
    <!-- SIDEBAR -->
    <!-- ============================================================ -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="logo-icon" style="background: transparent;">
                <img src="{{ asset('images/dkrkebakkramat-logo.png') }}" alt="DKR Kebakkramat" class="w-12 h-12 object-contain rounded-lg">
            </div>
            <h2>DKR Kebakkramat</h2>
            <p>Role: {{ strtoupper(auth()->user()->role ?? 'guest') }}</p>
        </div>

        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i> Beranda
            </a>
            <a href="{{ route('program-kerja.index') }}" class="nav-link {{ request()->routeIs('program-kerja.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-check"></i> Program Kerja
            </a>
            <a href="{{ route('anggota.index') }}" class="nav-link {{ request()->routeIs('anggota.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Daftar Anggota
            </a>
            <a href="{{ route('best-staff.index') }}" class="nav-link {{ request()->routeIs('best-staff.*') ? 'active' : '' }}">
                <i class="fas fa-star"></i> Best Staff
            </a>
            <a href="{{ route('rapat.index') }}" class="nav-link {{ request()->routeIs('rapat.*') ? 'active' : '' }}">
                <i class="fas fa-clock"></i> Jadwal Rapat
            </a>
            <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="fas fa-user"></i> Profil Saya
            </a>
        </nav>

        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- ============================================================ -->
    <!-- MAIN CONTENT -->
    <!-- ============================================================ -->
    <main class="main-content">

        <!-- Top Bar -->
        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-pramuka-700">@yield('page-title', 'Beranda')</h1>
                <p class="text-sm text-pramuka-500">Selamat datang, {{ auth()->user()->name ?? 'Guest' }}</p>
            </div>
            <div class="text-sm text-pramuka-600 font-semibold bg-pramuka-50 rounded-lg px-3 py-1.5">
                🕐 {{ now()->locale('id')->isoFormat('ddd, D MMM YYYY HH:mm:ss') }}
            </div>
        </div>

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="bg-green-100 text-green-800 border border-green-200 rounded-lg px-4 py-2 mb-4">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 text-red-800 border border-red-200 rounded-lg px-4 py-2 mb-4">
                {{ session('error') }}
            </div>
        @endif

        <!-- Yield Content -->
        @yield('content')

    </main>

</div>

<!-- ============================================================ -->
<!-- SCRIPT JAM REAL-TIME -->
<!-- ============================================================ -->
<script>
    function updateClock() {
        const now = new Date();
        const options = {
            weekday: 'short',
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        };
        const clock = document.querySelector('.text-sm.text-pramuka-600.font-semibold');
        if (clock) {
            clock.textContent = '🕐 ' + now.toLocaleDateString('id-ID', options);
        }
    }
    setInterval(updateClock, 1000);
</script>

</body>
</html>