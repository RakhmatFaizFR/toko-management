
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Toko Management')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #4361ee;
            --sidebar: #172554;
            --background: #f5f7fb;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--background);
            font-family: 'Segoe UI', sans-serif;
            color: #26334d;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--sidebar);
            padding: 25px 16px;
            color: white;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 19px;
            font-weight: 700;
            padding: 5px 10px 30px;
        }

        .brand-icon {
            background: var(--primary);
            padding: 10px;
            border-radius: 10px;
        }

        .menu-label {
            color: #94a3b8;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 12px 12px 8px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 9px;
            margin-bottom: 5px;
            font-size: 14px;
            transition: .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2c4180;
            color: white;
        }

        .sidebar a.active {
            border-left: 3px solid #60a5fa;
        }

        .main-content {
            margin-left: 260px;
            padding: 25px 30px;
        }

        .topbar {
            background: white;
            border-radius: 13px;
            padding: 15px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 3px 15px rgba(0,0,0,.035);
            margin-bottom: 30px;
        }

        .page-title {
            font-weight: 700;
            font-size: 23px;
        }

        .content-card {
            background: white;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 3px 15px rgba(0,0,0,.035);
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 14px;
            box-shadow: 0 3px 15px rgba(0,0,0,.035);
            height: 100%;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 75px;
                padding: 20px 8px;
            }

            .sidebar .brand span,
            .sidebar .menu-label,
            .sidebar a span {
                display: none;
            }

            .sidebar a {
                justify-content: center;
            }

            .main-content {
                margin-left: 75px;
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-shop"></i>
            </div>
            <span>TOKO MANAGEMENT</span>
        </div>

        <div class="menu-label">MENU UTAMA</div>

        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid"></i><span>Dashboard</span>
        </a>

        <div class="menu-label">MASTER DATA</div>
<a href="{{ route('barang.index') }}" class="{{ request()->routeIs('barang.*') ? 'active' : '' }}">
    <i class="bi bi-box-seam"></i>
    <span>Data Barang</span>
</a>

<a href="{{ route('satuan.index') }}" class="{{ request()->routeIs('satuan.*') ? 'active' : '' }}">
    <i class="bi bi-rulers"></i>
    <span>Data Satuan</span>
</a>

<a href="{{ route('vendor.index') }}" class="{{ request()->routeIs('vendor.*') ? 'active' : '' }}">
    <i class="bi bi-truck"></i>
    <span>Data Vendor</span>
</a>

<a href="{{ route('pengguna.index') }}" class="{{ request()->routeIs('pengguna.*') ? 'active' : '' }}">
    <i class="bi bi-people"></i>
    <span>Data Pengguna</span>
</a>

        <div class="menu-label">TRANSAKSI</div>

        <a href="{{ route('pengadaan.index') }}" class="{{ request()->routeIs('pengadaan.*') ? 'active' : '' }}"><i class="bi bi-cart-plus"></i><span>Pengadaan</span></a>
        <a href="{{ route('penerimaan.index') }}" class="{{ request()->routeIs('penerimaan.*') ? 'active' : '' }}"><i class="bi bi-box-arrow-in-down"></i><span>Penerimaan</span></a>
        <a href="{{ route('penjualan.index') }}" class="{{ request()->routeIs('penjualan.*') ? 'active' : '' }}"><i class="bi bi-cart-check"></i><span>Penjualan</span></a>
        <a href="{{ route('retur.index') }}" class="{{ request()->routeIs('retur.*') ? 'active' : '' }}"><i class="bi bi-arrow-return-left"></i><span>Retur</span></a>

        <div class="menu-label">LAINNYA</div>

        <a href="{{ route('kartu-stok.index') }}" class="{{ request()->routeIs('kartu-stok.*') ? 'active' : '' }}"><i class="bi bi-clipboard-data"></i><span>Kartu Stok</span></a>
        <a href="{{ route('margin.index') }}" class="{{ request()->routeIs('margin.*') ? 'active' : '' }}"><i class="bi bi-percent"></i><span>Margin Penjualan</span></a>
    </aside>

    <main class="main-content">

        <nav class="topbar">
            <div>
                <div class="page-title">@yield('heading', 'Dashboard')</div>
                <small class="text-secondary">Sistem Informasi Manajemen Toko</small>
            </div>

            <div class="d-flex align-items-center gap-3">
                <i class="bi bi-bell fs-5 text-secondary"></i>
                <div class="text-end">
                    <strong class="d-block" style="font-size:13px">Administrator</strong>
                    <small class="text-secondary">Admin Sistem</small>
                </div>
                <i class="bi bi-person-circle fs-3 text-primary"></i>
            </div>
        </nav>

        @yield('content')

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
