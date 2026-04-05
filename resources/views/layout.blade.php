<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Koperasi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #F4F7F5;
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            background: #1F3D2B;
            color: white;
            min-height: 100vh;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
        }

        .sidebar h2 {
            font-size: 20px;
            margin-bottom: 20px;
        }

        .sidebar a {
            display: block;
            color: #ccc;
            text-decoration: none;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 8px;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #355E3B;
            color: white;
        }

        /* Main */
        .main {
            flex: 1;
            padding: 40px;
        }

        /* 🔥 CARD DASHBOARD */
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 18px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-title {
            font-size: 13px;
            color: gray;
        }

        .stat-number {
            font-size: 26px;
            font-weight: bold;
            color: #1F3D2B;
        }
    </style>
</head>

<body>

    <div class="sidebar">

        <div>
            <h2>POS Koperasi</h2>

            <div class="mb-3 p-3 text-center" style="background: rgba(255,255,255,0.1); border-radius:12px;">
                <div style="font-weight:bold;">
                    {{ session('nama') ?? 'User' }}
                </div>

                <span class="badge bg-light text-dark">
                    {{ strtoupper(session('role')) }}
                </span>

                <div style="font-size:12px;">
                    {{ session('nama_sekolah') ?? '-' }}
                </div>
            </div>

            {{-- SUPERADMIN --}}
            @if (session('role') === 'superadmin')
                <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="/produk" class="{{ request()->is('produk*') ? 'active' : '' }}">Manajemen Barang</a>
                <a href="/kategori" class="{{ request()->is('kategori*') ? 'active' : '' }}">Manajemen Kategori</a>
                <a href="/supplier" class="{{ request()->is('supplier*') ? 'active' : '' }}">Manajemen Supplier</a>
                <a href="/users" class="{{ request()->is('users*') ? 'active' : '' }}">Tambah User</a>
                <a href="/sekolah" class="{{ request()->is('sekolah*') ? 'active' : '' }}">Tambah Sekolah</a>

                {{-- ADMIN --}}
            @elseif (session('role') === 'admin')
                <a href="/admin/dashboard" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="/admin/produk" class="{{ request()->is('admin/produk*') ? 'active' : '' }}">Produk</a>
                <a href="/admin/kategori" class="{{ request()->is('admin/kategori*') ? 'active' : '' }}">Kategori</a>
                <a href="/admin/users" class="{{ request()->is('admin/users*') ? 'active' : '' }}">User</a>
                <a href="/admin/supplier" class="{{ request()->is('admin/supplier*') ? 'active' : '' }}">Supplier</a>
                <a href="/admin/pelanggan"
                    class="{{ request()->is('admin/pelanggan*') ? 'active' : '' }}">Pelanggan</a>
                <a href="/admin/laporan" class="{{ request()->is('admin/laporan*') ? 'active' : '' }}">Laporan</a>
                <a href="/admin/pembelian"
                    class="{{ request()->is('admin/pembelian*') ? 'active' : '' }}">Pembelian</a>
                <a href="/cashier" class="{{ request()->is('cashier*') ? 'active' : '' }}">Kasir</a>
                <a href="/cashier/rekap" class="{{ request()->is('cashier/rekap') ? 'active' : '' }}">Rekap
                    Penjualan</a>
            @elseif (session('role') === 'kasir')
                <a href="/cashier" class="{{ request()->is('cashier*') ? 'active' : '' }}">Kasir</a>
                <a href="/cashier/rekap" class="{{ request()->is('cashier/rekap') ? 'active' : '' }}">Rekap
                    Penjualan</a>
            @endif
        </div>

        <!-- Logout -->
        <div class="mt-auto pt-4">
            <hr style="border-color: rgba(255,255,255,0.2);">

            <form action="/logout" method="POST">
                @csrf
                <button type="submit" style="background:none;border:none;color:#ccc;width:100%;text-align:left;">
                    Logout
                </button>
            </form>
        </div>

    </div>

    <!-- 🔥 CONTENT -->
    <div class="main">
        @yield('content')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
