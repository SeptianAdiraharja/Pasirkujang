<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK UKT - Perguruan Silat Pasir Kujang</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Bootstrap Icons & CDN Fallback --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    {{-- Chart.js untuk Diagram --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --sidebar-width: 270px;
            --sidebar-bg: #0f172a;
            --sidebar-hover: #1e293b;
            --sidebar-active-bg: rgba(59, 130, 246, 0.15);
            --sidebar-active-color: #60a5fa;
            --sidebar-text: #94a3b8;
        }

        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8fafc;
        }

        #wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }

        /* Styling Sidebar */
        #sidebar {
            min-width: var(--sidebar-width);
            max-width: var(--sidebar-width);
            min-height: 100vh;
            background: var(--sidebar-bg);
            color: #fff;
            transition: all 0.3s ease;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.05);
            z-index: 100;
        }

        #sidebar .sidebar-header {
            padding: 24px 20px;
            background: #090d16;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .sidebar-brand-icon {
            width: 44px;
            height: 44px;
            background: #ffffff;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            padding: 4px;
            overflow: hidden;
        }

        .sidebar-logo {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        #sidebar ul.components {
            padding: 20px 12px;
        }

        .menu-category {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #64748b;
            padding: 16px 12px 6px 12px;
            margin-top: 8px;
        }

        .sidebar-link {
            padding: 10px 14px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            color: var(--sidebar-text);
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 4px;
            transition: all 0.2s ease;
        }

        .sidebar-link:hover {
            color: #f8fafc;
            background: var(--sidebar-hover);
        }

        .sidebar-link.active {
            color: var(--sidebar-active-color);
            background: var(--sidebar-active-bg);
            font-weight: 600;
        }

        .sidebar-link i {
            font-size: 1.25rem;
            margin-right: 12px;
            width: 24px;
            text-align: center;
            transition: color 0.2s ease;
        }

        .sidebar-link.active i {
            color: var(--sidebar-active-color);
        }

        .menu-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .menu-subtitle {
            font-size: 0.72rem;
            color: #64748b;
            font-weight: 400;
            margin-top: 3px;
        }

        .sidebar-link:hover .menu-subtitle,
        .sidebar-link.active .menu-subtitle {
            color: #94a3b8;
        }

        /* Layout Content & Navbar */
        #content {
            width: 100%;
            min-height: 100vh;
        }

        .main-navbar {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }

        .card-stat {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            transition: transform 0.2s;
        }

        .card-stat:hover {
            transform: translateY(-3px);
        }
    </style>
</head>
<body>

<div id="wrapper">
    {{-- Sidebar --}}
    <nav id="sidebar">
        {{-- Header App --}}
        <div class="sidebar-header d-flex align-items-center gap-3">
            <div class="sidebar-brand-icon">
                <img src="{{ asset('images/pasirkujanglogo.jpeg') }}" alt="Logo Pasir Kujang" class="sidebar-logo"onerror="this.onerror=null; this.src=''; this.outerHTML='<i class=\'bi bi-shield-lock-fill text-white fs-4\'></i>';">
            </div>
            <div>
                <h6 class="mb-0 fw-bold text-white" style="letter-spacing: 0.5px;">SPK UKT</h6>
                <small class="text-muted" style="font-size: 11px;">PS Pasir Kujang</small>
            </div>
        </div>

        <ul class="list-unstyled components mb-0">
            {{-- Kelompok: Utama (Semua Role) --}}
            <div class="menu-category">Ringkasan</div>
            <li>
                <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <div class="menu-text">
                        <span>Dashboard</span>
                        <span class="menu-subtitle">Statistik & info umum</span>
                    </div>
                </a>
            </li>

            {{-- Kelompok: Master Data — KHUSUS ADMIN --}}
            @if(auth()->user()->isAdmin())
            <div class="menu-category">Master Data</div>
            <li>
                <a href="{{ route('kriteria.index') }}" class="sidebar-link {{ request()->routeIs('kriteria.*') ? 'active' : '' }}">
                    <i class="bi bi-sliders"></i>
                    <div class="menu-text">
                        <span>Kriteria SAW</span>
                        <span class="menu-subtitle">Bobot & jenis penilaian</span>
                    </div>
                </a>
            </li>
            <li>
                <a href="{{ route('anggota.index') }}" class="sidebar-link {{ request()->routeIs('anggota.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i>
                    <div class="menu-text">
                        <span>Data Anggota</span>
                        <span class="menu-subtitle">Peserta ujian / pesilat</span>
                    </div>
                </a>
            </li>
            <li>
                <a href="{{ route('periode-ukt.index') }}" class="sidebar-link {{ request()->routeIs('periode-ukt.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-event-fill"></i>
                    <div class="menu-text">
                        <span>Periode UKT</span>
                        <span class="menu-subtitle">Jadwal & ambang batas</span>
                    </div>
                </a>
            </li>
            <li>
                <a href="{{ route('ujian.index') }}" class="sidebar-link {{ request()->routeIs('ujian.*') ? 'active' : '' }}">
                    <i class="bi bi-award-fill"></i>
                    <div class="menu-text">
                        <span>Ujian</span>
                        <span class="menu-subtitle">Sesi ujian & kategori</span>
                    </div>
                </a>
            </li>
            @endif

            {{-- Kelompok: Proses Penilaian — ADMIN & PELATIH --}}
            <div class="menu-category">Proses Penilaian</div>
            <li>
                <a href="{{ route('penilaian.index') }}" class="sidebar-link {{ request()->routeIs('penilaian.*') ? 'active' : '' }}">
                    <i class="bi bi-pencil-square"></i>
                    <div class="menu-text">
                        <span>Input Penilaian</span>
                        <span class="menu-subtitle">Form nilai tiap kriteria</span>
                    </div>
                </a>
            </li>
            <li>
                <a href="{{ route('hasil-saw.index') }}" class="sidebar-link {{ request()->routeIs('hasil-saw.*') ? 'active' : '' }}">
                    <i class="bi bi-trophy-fill"></i>
                    <div class="menu-text">
                        <span>Hasil SAW</span>
                        <span class="menu-subtitle">{{ auth()->user()->isAdmin() ? 'Hitung, ranking & lulus' : 'Lihat ranking & status' }}</span>
                    </div>
                </a>
            </li>
        </ul>
    </nav>

    {{-- Main Content Container --}}
    <div id="content">
        {{-- Top Navbar --}}
        <nav class="navbar navbar-expand-lg navbar-light main-navbar px-4 py-3">
            <div class="container-fluid p-0">
                <span class="navbar-text fw-medium text-dark">
                    Sistem Pendukung Keputusan Ujian Kenaikan Tingkat
                </span>

                <div class="d-flex align-items-center ms-auto gap-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width:38px; height:38px; font-weight: 600;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="fw-bold lh-1" style="font-size: 14px;">{{ auth()->user()->name }}</div>
                            <span class="badge bg-secondary mt-1" style="font-size: 10px;">{{ ucfirst(auth()->user()->role) }}</span>
                        </div>
                    </div>
                    <div class="vr mx-1"></div>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1">
                            <i class="bi bi-box-arrow-right"></i> Keluar
                        </button>
                    </form>
                </div>
            </div>
        </nav>

        {{-- Page Content --}}
        <div class="p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>