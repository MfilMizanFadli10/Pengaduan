<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Halaman Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            overflow-x: hidden;
        }

        /* SIDEBAR */
        .sidebar {
            background: linear-gradient(180deg, #1e293b, #0f172a);
            min-height: 100vh;
        }

        .sidebar h4 {
            font-weight: bold;
        }

        .sidebar-menu {
            display: block;
            padding: 10px 15px;
            margin-bottom: 8px;
            border-radius: 8px;
            color: #cbd5e1;
            text-decoration: none;
            transition: 0.3s;
        }

        .sidebar-menu:hover {
            background-color: rgba(255,255,255,0.1);
            padding-left: 18px;
            color: white;
        }

        .active-menu {
            background-color: #0d6efd;
            color: white !important;
        }

        /* HEADER ATAS */
        .header-top {
            background: linear-gradient(90deg, #111827, #1f2937);
        }

        /* Dashboard Card */
        .dashboard-card {
            transition: 0.3s;
            cursor: pointer;
        }

        .dashboard-card:hover {
            transform: scale(1.05);
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 text-white sidebar p-3">

            <h4 class="text-center mb-3 text-white">
                Admin Panel
            </h4>

            <hr class="text-secondary">

            <a href="/admin/dashboard"
               class="sidebar-menu {{ request()->is('admin/dashboard') ? 'active-menu' : '' }}">
                 <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>

            <a href="/admin/data"
               class="sidebar-menu {{ request()->is('admin/data') ? 'active-menu' : '' }}">
                 <i class="fas fa-folder-open"></i> Data Pengaduan
            </a>

            <a href="/admin/laporan"
               class="sidebar-menu {{ request()->is('admin/laporan') ? 'active-menu' : '' }}">
                <i class="fas fa-file-lines"></i> Laporan
            </a>

            <a href="/admin/arsip"
               class="sidebar-menu {{ request()->is('admin/arsip') ? 'active-menu' : '' }}">
              <i class="fas fa-box-archive"></i> Arsip
            </a>

            <a href="/admin/pengaturan"
               class="sidebar-menu {{ request()->is('admin/pengaturan') ? 'active-menu' : '' }}">
                <i class="fas fa-gear"></i> Pengaturan
            </a>

            <!-- Logout via JS untuk menghindari 419 -->
            <a href="#" class="sidebar-menu mt-4"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
               <i class="fas fa-sign-out-alt"></i> Logout
            </a>
            
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>

        </div>

        <!-- CONTENT -->
        <div class="col-md-10 p-0">

            <!-- HEADER -->
            <div class="header-top text-white d-flex justify-content-between align-items-center px-4 py-3">

                <h5 class="mb-0">
                    Sistem Informasi Pengaduan Dengan Fitur Terbaik
                </h5>

                <div class="d-flex align-items-center">
                    <span class="me-2">Admin</span>
                    <img src="{{ asset('foto/admin.jpg') }}"
                         class="rounded-circle border border-light"
                         width="40"
                         height="40">
                </div>

            </div>

            <!-- ISI HALAMAN -->
            <div class="p-4 bg-light" style="min-height:90vh;">
                @yield('content')
            </div>

        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@stack('scripts')

</body>
</html>