<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - Gourmet Place</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --bg-main: #1e272e;
            --bg-sidebar: #2c3a47;
            --bg-content: #222d32;
            --text-primary: #f1f2f6;
            --text-secondary: #a4b0be;
            --accent-primary: #e67e22;
            --accent-secondary: #d35400;
            --border-color: #444;
        }
        body {
            margin: 0;
            font-family: 'Roboto', sans-serif;
            background-color: var(--bg-main);
            color: var(--text-primary);
            display: flex;
        }
        .sidebar {
            width: 260px;
            background-color: var(--bg-sidebar);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding: 20px 0;
            display: flex;
            flex-direction: column;
        }
        .sidebar-header {
            padding: 0 20px 20px 20px;
            text-align: center;
            border-bottom: 1px solid var(--border-color);
        }
        .sidebar-header h2 {
            margin: 0;
            font-family: 'Montserrat', sans-serif;
            color: var(--accent-primary);
            font-size: 1.5rem;
        }
        .sidebar-nav {
            list-style: none;
            padding: 20px 0;
            margin: 0;
            flex-grow: 1;
        }
        .sidebar-nav a {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .sidebar-nav a:hover, .sidebar-nav a.active {
            background-color: var(--accent-primary);
            color: var(--text-primary);
        }
        .sidebar-nav a i {
            width: 30px;
            font-size: 1.1rem;
            margin-right: 10px;
        }
        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid var(--border-color);
        }
        .main-content {
            margin-left: 260px;
            width: calc(100% - 260px);
            padding: 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: var(--bg-content);
            padding: 15px 25px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-family: 'Montserrat', sans-serif;
            font-size: 1.8rem;
        }
        .user-menu form {
             display: inline;
        }
        .user-menu button {
            background: none;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            font-size: 1rem;
            font-family: 'Roboto', sans-serif;
            margin-left: 20px;
            transition: color 0.3s ease;
        }
        .user-menu button:hover {
            color: var(--accent-primary);
        }
        .content-body {
            background-color: var(--bg-content);
            padding: 25px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-utensils"></i> Gourmet Place</h2>
        </div>
        <!-- Kode BARU yang sudah diperbaiki -->
<ul class="sidebar-nav">
    {{-- Tautan ini akan muncul untuk SEMUA peran --}}
    <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>

    {{-- Tautan KHUSUS untuk Administrator --}}
    @if (Auth::user()->role == 'administrator')
    <li><a href="{{ route('menus.index') }}" class="..."><i class="fas fa-book-open"></i> Kelola Menu</a></li>
    {{-- <li><a href="{{ route('mejas.index') }}" ...>Kelola Meja</a></li> --}}
    <li><a href="{{ route('pelanggan.index') }}" class="{{ request()->routeIs('pelanggan.*') ? 'active' : '' }}"><i class="fas fa-users"></i> Kelola Pelanggan</a></li> {{-- <-- TAMBAHKAN BARIS INI --}}
    <li><a href="{{ route('meja.index') }}" class="{{ request()->routeIs('meja.*') ? 'active' : '' }}"><i class="fas fa-chair"></i> Kelola Meja</a></li>
    @endif

    {{-- Tautan KHUSUS untuk Kasir --}}
    @if (Auth::user()->role == 'kasir')
        <li><a href="{{ route('transaksi.index') }}" class="{{ request()->routeIs('transaksi.*') ? 'active' : '' }}"><i class="fas fa-cash-register"></i> Transaksi</a></li>
    @endif

    {{-- Tautan KHUSUS untuk Waiter --}}
    @if (Auth::user()->role == 'waiter')
    {{-- Ubah route() ke 'pesanan.pilihMeja' --}}
    <li><a href="{{ route('pesanan.pilihMeja') }}" class="{{ request()->routeIs('pesanan.*') ? 'active' : '' }}"><i class="fas fa-concierge-bell"></i> Entri Pesanan</a></li>
    @endif
    
    {{-- Tautan Laporan untuk Kasir, Waiter, dan Owner --}}
    @if (in_array(Auth::user()->role, ['kasir', 'waiter', 'owner']))
        <li><a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}"><i class="fas fa-chart-line"></i> Laporan</a></li>
    @endif
</ul>
    </aside>

    <main class="main-content">
        <header class="header">
            <h1>@yield('header-title', 'Dashboard')</h1>
            <div class="user-menu">
                <span>Selamat datang, <strong>{{ Auth::user()->name }}</strong></span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
                </form>
            </div>
        </header>

        <div class="content-body">
            @yield('content')
        </div>
    </main>

    @stack('scripts')
</body>
</html>