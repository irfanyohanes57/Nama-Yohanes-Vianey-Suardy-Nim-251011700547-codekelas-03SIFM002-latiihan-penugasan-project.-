<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Web Profile')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.css">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-size: 14px; color: #212529; background: #f8f9fa; min-height: 100vh; display: flex; flex-direction: column; }

        /* Navbar kuning */
        .atas { background: #ffc107; display: flex; justify-content: space-between; align-items: center; padding: 8px 20px; min-height: 58px; gap: 12px; }
        .brand { display: flex; align-items: center; gap: 10px; color: #14366f; text-decoration: none; line-height: 1.15; }
        .brand img { height: 42px; }
        .brand small { display: block; font-size: 11px; font-weight: 600; }
        .brand strong { display: block; font-size: 18px; }
        .nav-kanan { display: flex; align-items: center; gap: 20px; }
        .nav-kanan > a, .nav-kanan .menu-user { color: #fff; text-decoration: none; background: none; border: 0; padding: 0; }

        /* Layout */
        .wrapper { display: flex; flex: 1; }
        .sidebar { width: 210px; background: #343a40; color: #fff; flex-shrink: 0; }
        .sidebar-title { text-align: center; font-size: 19px; padding: 8px 10px 20px; }
        .sidebar a { display: block; padding: 12px 18px; color: #fff; text-decoration: none; }
        .sidebar a:hover, .sidebar a.active { background: #495057; }
        .main { flex: 1; min-width: 0; display: flex; flex-direction: column; }
        .content { padding: 28px 40px; flex: 1; }
        .footer { text-align: center; padding: 20px; background: #fff; border-top: 1px solid #dee2e6; }

        .page-title { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; gap: 12px; }
        .page-title h1 { margin: 0; font-size: 26px; font-weight: 500; }
        .card { border: 0; padding: 20px; box-shadow: 0 1px 6px rgba(0,0,0,.08); }

        @media (max-width: 768px) {
            .wrapper { flex-direction: column; }
            .sidebar { width: 100%; }
            .content { padding: 16px; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <header class="atas">
        <a class="brand" href="{{ route('admin.dashboard') }}">
            {{-- Simpan logo kampus sebagai public/images/logo.png supaya muncul di sini --}}
            @if (file_exists(public_path('images/logo.png')))
                <img src="{{ asset('images/logo.png') }}" alt="Logo">
            @endif
            <span><small>UNIVERSITAS PAMULANG</small><strong>SISTEM INFORMASI</strong></span>
        </a>
        <div class="nav-kanan">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <div class="dropdown">
                <button class="menu-user dropdown-toggle" type="button" data-bs-toggle="dropdown">{{ auth()->user()->name ?? 'Administrator' }}</button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="/">Lihat Website</a></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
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

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>
    <script>
        toastr.options = { positionClass: 'toast-top-right', timeOut: 3000, progressBar: true };
        @if (session('sukses'))
            toastr.success(@json(session('sukses')));
        @endif
    </script>
    @stack('scripts')
</body>
</html>
