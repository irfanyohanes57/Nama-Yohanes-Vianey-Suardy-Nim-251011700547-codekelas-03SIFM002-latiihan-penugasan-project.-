<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Web Profile')</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-size: 14px; color: #212529; background: #f8f9fa; min-height: 100vh; display: flex; flex-direction: column; }

        /* Navbar kuning */
        .navbar { background: #ffc107; display: flex; justify-content: space-between; align-items: center; padding: 8px 20px; min-height: 58px; gap: 12px; }
        .brand { display: flex; align-items: center; gap: 10px; color: #14366f; text-decoration: none; line-height: 1.15; }
        .brand img { height: 42px; }
        .brand small { display: block; font-size: 11px; font-weight: 600; }
        .brand strong { display: block; font-size: 18px; }
        .nav-kanan { display: flex; align-items: center; gap: 20px; }
        .nav-kanan > a, .nav-kanan summary { color: #fff; text-decoration: none; cursor: pointer; }
        .dropdown { position: relative; }
        .dropdown summary { list-style: none; }
        .dropdown summary::-webkit-details-marker { display: none; }
        .dropdown summary::after { content: " \25BE"; }
        .dropdown-menu { position: absolute; right: 0; top: 30px; background: #fff; border: 1px solid #dee2e6; border-radius: 6px; padding: 6px 0; min-width: 150px; z-index: 10; box-shadow: 0 6px 16px rgba(0,0,0,.12); }
        .dropdown-menu a, .dropdown-menu button { display: block; width: 100%; padding: 8px 16px; border: 0; background: none; text-align: left; font: inherit; color: #212529; text-decoration: none; cursor: pointer; }
        .dropdown-menu a:hover, .dropdown-menu button:hover { background: #f1f3f5; }

        /* Layout */
        .wrapper { display: flex; flex: 1; }
        .sidebar { width: 210px; background: #343a40; color: #fff; flex-shrink: 0; }
        .sidebar-title { text-align: center; font-size: 19px; padding: 8px 10px 20px; }
        .sidebar a { display: block; padding: 12px 18px; color: #fff; text-decoration: none; }
        .sidebar a:hover, .sidebar a.active { background: #495057; }
        .main { flex: 1; min-width: 0; display: flex; flex-direction: column; }
        .content { padding: 28px 40px; flex: 1; }
        .footer { text-align: center; padding: 20px; background: #fff; border-top: 1px solid #dee2e6; }

        /* Komponen */
        .page-title { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; gap: 12px; }
        .page-title h1 { margin: 0; font-size: 26px; font-weight: 500; }
        .card { background: #fff; border: 0; border-radius: 6px; padding: 20px; box-shadow: 0 1px 6px rgba(0,0,0,.08); }
        .btn { display: inline-block; padding: 8px 14px; border-radius: 5px; border: 0; color: #fff; text-decoration: none; font-size: 13px; cursor: pointer; font-family: inherit; }
        .btn-primary { background: #0d6efd; }
        .btn-warning { background: #ffc107; color: #212529; }
        .btn-danger { background: #dc3545; }
        .btn-secondary { background: #6c757d; }
        .btn-sm { padding: 4px 10px; font-size: 12px; }

        /* Notifikasi pojok kanan atas */
        .toast { position: fixed; top: 70px; right: 20px; z-index: 20; padding: 14px 20px; border-radius: 5px; color: #fff; box-shadow: 0 6px 16px rgba(0,0,0,.2); }
        .toast-sukses { background: #198754; }
        .toast-gagal { background: #dc3545; }
        .alert { padding: 12px 16px; border-radius: 4px; margin-bottom: 18px; }
        .alert-danger { background: #f8d7da; color: #842029; border: 1px solid #f5c2c7; }

        @media (max-width: 768px) {
            .wrapper { flex-direction: column; }
            .sidebar { width: 100%; }
            .content { padding: 16px; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <header class="navbar">
        <a class="brand" href="{{ route('admin.dashboard') }}">
            {{-- Simpan logo kampus sebagai public/images/logo.png supaya muncul di sini --}}
            @if (file_exists(public_path('images/logo.png')))
                <img src="{{ asset('images/logo.png') }}" alt="Logo">
            @endif
            <span><small>UNIVERSITAS PAMULANG</small><strong>SISTEM INFORMASI</strong></span>
        </a>
        <div class="nav-kanan">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <details class="dropdown">
                <summary>{{ auth()->user()->name ?? 'Administrator' }}</summary>
                <div class="dropdown-menu">
                    <a href="/">Lihat Website</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                </div>
            </details>
        </div>
    </header>

    <div class="wrapper">
        <aside class="sidebar">
            <div class="sidebar-title">Admin Menu</div>
            <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])>Dashboard</a>
            <a href="{{ route('admin.index') }}" @class(['active' => request()->routeIs('admin.index', 'admin.create', 'admin.edit')])>Data Project</a>
            <a href="{{ route('admin.users.index') }}" @class(['active' => request()->routeIs('admin.users.*')])>Data Users</a>
        </aside>

        <div class="main">
            <main class="content">
                @yield('content')
            </main>
            <footer class="footer">&copy; 2026 MyProfile. All rights reserved.</footer>
        </div>
    </div>

    @if (session('sukses'))
        <div class="toast toast-sukses">{{ session('sukses') }}</div>
    @endif
    @if (session('gagal'))
        <div class="toast toast-gagal">{{ session('gagal') }}</div>
    @endif
    <script>
        setTimeout(() => document.querySelectorAll('.toast').forEach(t => t.remove()), 3500);
    </script>
    @stack('scripts')
</body>
</html>
