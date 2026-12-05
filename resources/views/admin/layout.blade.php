<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin Dahlia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            background: #f5f6f8;
            font-family: Arial, sans-serif;
            color: #444444;
        }
        /* NAVBAR ATAS */
        .topbar {
            background: #ffffff;
            padding: 18px 25px;
            min-height: 85px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 10px #eeeeee;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #244d91;
            font-size: 23px;
            font-weight: bold;
        }
        .brand img {
            width: 55px;
            height: 55px;
            object-fit: contain;
        }
        .topbar a {
            color: #244d91;
            text-decoration: none;
            font-weight: bold;
            margin-left: 20px;
        }
        .topbar a:hover {
            color: #3568ad;
        }
        .btn-logout {
            color: #244d91 !important;
            font-weight: bold;
        }
        /* SIDEBAR */
        .sidebar {
            background: #26364f;
            min-height: calc(100vh - 85px);
            padding: 0;
        }
        .sidebar-title {
            color: white;
            padding: 22px 20px;
            font-size: 18px;
            font-weight: bold;
            border-bottom: 1px solid #40516c;
        }
        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 14px 20px;
            border-left: 4px solid transparent;
            transition: 0.2s;
        }
        .sidebar a:hover,
        .sidebar a.active {
            background: #3568ad;
            border-left-color: #8eb8f3;
        }
        /* KONTEN */
        .main-content {
            padding: 30px;
        }
        .page-heading,
        .content-card {
            background: #ffffff;
            padding: 22px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 3px 15px #eeeeee;
        }
        .page-heading h4,
        .content-card h5 {
            color: #244d91;
        }
        /* TOMBOL */
        .btn-primary {
            background: #244d91;
            border-color: #244d91;
        }
        .btn-primary:hover {
            background: #3568ad;
            border-color: #3568ad;
        }
        /* TABEL */
        .table th {
            background: #e9eef7;
            color: #26364f;
        }
        .product-image {
            width: 65px;
            height: 55px;
            object-fit: contain;
        }
        @media(max-width: 768px) {
            .sidebar {
                min-height: auto;
            }
            .main-content {
                padding: 15px;
            }
            .brand {
                font-size: 17px;
            }
            .brand img {
                width: 45px;
                height: 45px;
            }
        }
    </style>
</head>
<body>
    <!-- NAVBAR ATAS -->
    <div class="topbar">
        <div class="brand">
            <img src="{{ asset('images/logo-unitama.png') }}"
                 alt="Logo PT. Unitama Sari Mas">
            <span>PT. Unitama Sari Mas</span>
        </div>
        <div>
            <a href="{{ route('admin.home') }}">Dashboard</a>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-link text-decoration-none btn-logout">
                    Logout
                </button>
            </form>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <!-- SIDEBAR -->
            <div class="col-md-2 sidebar">
                <div class="sidebar-title">
                    ADMIN DAHLIA
                </div>
                <a href="{{ route('admin.home') }}"
                   class="{{ request()->routeIs('admin.home') ? 'active' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.artikel.index') }}"
                   class="{{ request()->routeIs('admin.artikel.*') ? 'active' : '' }}">
                    Data Artikel
                <a href="{{ route('admin.profil.index') }}"
                   class="{{ request()->routeIs('admin.profil.*') ? 'active' : '' }}">
                    Profil Perusahaan
                <a href="{{ route('admin.galeri.index') }}"
                   class="{{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}">
                    Galeri Perusahaan
                </a>
                <a href="{{ route('admin.produk.index') }}"
                   class="{{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
                    Data Produk
                </a>
            </div>
            <!-- KONTEN UTAMA -->
            <div class="col-md-10 main-content">
                <div class="page-heading">
                    <h4 class="mb-0">@yield('heading')</h4>
                </div>
                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>