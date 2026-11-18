<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Dashboard - SIPAM')</title>

    <!-- Google Fonts Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --sipam-navy: #123B63;
            --sipam-navy-dark: #0c2742;
            --sipam-blue: #2563EB;
            --sipam-blue-light: #eff6ff;
            --sipam-light-bg: #F5F7FA;
            --sipam-white: #FFFFFF;
            --sipam-border: #E2E8F0;
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--sipam-light-bg);
            color: #1E293B;
            min-height: 100vh;
        }

        /* Sidebar Styling */
        #sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background-color: var(--sipam-navy);
            color: #FFFFFF;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            transition: all 0.3s ease-in-out;
            overflow-y: auto;
        }

        #sidebar .sidebar-brand {
            padding: 1.25rem 1.5rem;
            background-color: var(--sipam-navy-dark);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        #sidebar .nav-header {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #94A3B8;
            padding: 1.25rem 1.5rem 0.5rem;
            font-weight: 600;
        }

        #sidebar .nav-link {
            color: #CBD5E1;
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.92rem;
            font-weight: 500;
            border-left: 4px solid transparent;
            transition: all 0.2s ease;
        }

        #sidebar .nav-link:hover {
            color: #FFFFFF;
            background-color: rgba(255, 255, 255, 0.06);
            border-left-color: var(--sipam-blue);
        }

        #sidebar .nav-link.active {
            color: #FFFFFF;
            background-color: rgba(37, 99, 235, 0.2);
            border-left-color: var(--sipam-blue);
            font-weight: 600;
        }

        #sidebar .nav-link i {
            font-size: 1.15rem;
        }

        /* Main Content Wrapper */
        #content-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s ease-in-out;
        }

        /* Top Navbar */
        .top-navbar {
            background-color: #FFFFFF;
            border-bottom: 1px solid var(--sipam-border);
            padding: 0.85rem 1.75rem;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        /* Modern Cards */
        .card-stat {
            background: #FFFFFF;
            border: 1px solid var(--sipam-border);
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card-stat:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        .table-modern {
            border-collapse: separate;
            border-spacing: 0;
        }

        .table-modern thead th {
            background-color: #F8FAFC;
            color: #475569;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
            border-bottom: 1px solid var(--sipam-border);
            padding: 0.85rem 1rem;
        }

        .table-modern tbody td {
            padding: 0.95rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid var(--sipam-border);
            font-size: 0.9rem;
        }

        .table-modern tbody tr:last-child td {
            border-bottom: none;
        }

        .table-modern tbody tr:hover {
            background-color: #F8FAFC;
        }

        .btn-sipam-primary {
            background-color: var(--sipam-blue);
            color: #ffffff;
            border: none;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .btn-sipam-primary:hover {
            background-color: #1d4ed8;
            color: #ffffff;
        }

        /* Mobile Responsive */
        @media (max-width: 991.98px) {
            #sidebar {
                margin-left: calc(-1 * var(--sidebar-width));
            }
            #sidebar.show {
                margin-left: 0;
            }
            #content-wrapper {
                margin-left: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-brand d-flex align-items-center justify-content-between">
            <a href="{{ route('home') }}" class="d-flex align-items-center gap-2 text-decoration-none text-white">
                <div class="bg-primary text-white rounded-3 p-1 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                    <i class="bi bi-shield-check fs-5"></i>
                </div>
                <div>
                    <span class="fw-bold fs-5 text-white d-block lh-1">SIPAM</span>
                    <small class="text-white-50" style="font-size: 0.7rem;">Sistem Pengaduan</small>
                </div>
            </a>
            <button class="btn btn-sm btn-outline-light d-lg-none" id="sidebarCloseBtn">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="px-3 py-3 border-bottom border-white border-opacity-10 d-flex align-items-center gap-3">
            <div class="rounded-circle bg-primary bg-opacity-25 text-white d-flex align-items-center justify-content-center fw-bold" style="width: 42px; height: 42px; font-size: 1.1rem;">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="overflow-hidden">
                <div class="fw-semibold text-truncate text-white" style="font-size: 0.9rem;">{{ auth()->user()->name }}</div>
                @php
                    $roleBadge = match(auth()->user()->role) {
                        'admin' => '<span class="badge bg-danger">ADMINISTRATOR</span>',
                        'petugas' => '<span class="badge bg-warning text-dark">PETUGAS</span>',
                        'masyarakat' => '<span class="badge bg-info text-dark">MASYARAKAT</span>',
                        default => '',
                    };
                @endphp
                <div>{!! $roleBadge !!}</div>
            </div>
        </div>

        <ul class="nav flex-column py-2">
            @if(auth()->user()->role === 'admin')
                <div class="nav-header">Menu Utama</div>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.complaints.*') ? 'active' : '' }}" href="{{ route('admin.complaints.index') }}">
                        <i class="bi bi-megaphone"></i> Data Pengaduan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.aspirations.*') ? 'active' : '' }}" href="{{ route('admin.aspirations.index') }}">
                        <i class="bi bi-lightbulb"></i> Data Aspirasi
                    </a>
                </li>

                <div class="nav-header">Master Data</div>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                        <i class="bi bi-people"></i> Pengguna & Petugas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.departments.*') ? 'active' : '' }}" href="{{ route('admin.departments.index') }}">
                        <i class="bi bi-building"></i> Data Instansi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                        <i class="bi bi-tags"></i> Kategori Pengaduan
                    </a>
                </li>

                <div class="nav-header">Laporan</div>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">
                        <i class="bi bi-file-earmark-bar-graph"></i> Laporan & Statistik
                    </a>
                </li>

            @elseif(auth()->user()->role === 'petugas')
                <div class="nav-header">Menu Petugas</div>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}" href="{{ route('petugas.dashboard') }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('petugas.complaints.*') ? 'active' : '' }}" href="{{ route('petugas.complaints.index') }}">
                        <i class="bi bi-clipboard-check"></i> Pengaduan Ditugaskan
                    </a>
                </li>

            @elseif(auth()->user()->role === 'masyarakat')
                <div class="nav-header">Menu Masyarakat</div>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('masyarakat.dashboard') ? 'active' : '' }}" href="{{ route('masyarakat.dashboard') }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('masyarakat.complaints.create') ? 'active' : '' }}" href="{{ route('masyarakat.complaints.create') }}">
                        <i class="bi bi-plus-circle"></i> Kirim Pengaduan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('masyarakat.complaints.index') || request()->routeIs('masyarakat.complaints.show') ? 'active' : '' }}" href="{{ route('masyarakat.complaints.index') }}">
                        <i class="bi bi-clock-history"></i> Riwayat Pengaduan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('masyarakat.aspirations.create') ? 'active' : '' }}" href="{{ route('masyarakat.aspirations.create') }}">
                        <i class="bi bi-send-plus"></i> Kirim Aspirasi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('masyarakat.aspirations.index') || request()->routeIs('masyarakat.aspirations.show') ? 'active' : '' }}" href="{{ route('masyarakat.aspirations.index') }}">
                        <i class="bi bi-lightbulb"></i> Riwayat Aspirasi
                    </a>
                </li>
            @endif

            <div class="nav-header">Akun Saya</div>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                    <i class="bi bi-person-gear"></i> Pengaturan Profil
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('home') }}" target="_blank">
                    <i class="bi bi-box-arrow-up-right"></i> Lihat Beranda
                </a>
            </li>
            <li class="nav-item mt-2">
                <form action="{{ route('logout') }}" method="POST" class="px-3">
                    @csrf
                    <button type="submit" class="btn btn-danger w-100 btn-sm d-flex align-items-center justify-content-center gap-2 py-2">
                        <i class="bi bi-box-arrow-right"></i> Keluar
                    </button>
                </form>
            </li>
        </ul>
    </nav>

    <!-- Content Wrapper -->
    <div id="content-wrapper">
        <!-- Top Navbar -->
        <header class="top-navbar d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" id="sidebarToggleBtn">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div class="d-flex flex-column">
                    <h5 class="mb-0 fw-bold text-navy">@yield('page_title', 'Dashboard')</h5>
                    <small class="text-muted">@yield('page_subtitle', 'Sistem Informasi Pengaduan dan Aspirasi Masyarakat')</small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('tracking') }}" class="btn btn-outline-primary btn-sm d-none d-md-flex align-items-center gap-1 rounded-pill px-3">
                    <i class="bi bi-search"></i> Lacak Pengaduan
                </a>

                <!-- User Dropdown -->
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2 border" type="button" data-bs-toggle="dropdown">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px; font-size: 0.85rem;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <span class="d-none d-sm-inline fw-medium text-dark" style="font-size: 0.88rem;">{{ auth()->user()->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                        <li>
                            <div class="px-3 py-2 border-bottom">
                                <div class="fw-bold small">{{ auth()->user()->name }}</div>
                                <div class="text-muted small text-truncate" style="max-width: 180px;">{{ auth()->user()->email }}</div>
                            </div>
                        </li>
                        <li>
                            <a class="dropdown-item py-2" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person-gear me-2 text-primary"></i> Profil Saya
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger py-2">
                                    <i class="bi bi-box-arrow-right me-2"></i> Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Main Body -->
        <main class="p-3 p-md-4 flex-grow-1">
            <!-- Alert Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm mb-4" role="alert">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
                    <div class="fw-bold mb-1 d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-octagon-fill"></i> Terdapat kesalahan pada pengisian formulir:
                    </div>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer in Dashboard -->
        <footer class="py-3 px-4 bg-white border-top text-center text-muted small">
            &copy; {{ date('Y') }} SIPAM &bull; Sistem Informasi Pengaduan dan Aspirasi Masyarakat Kabupaten / Kota
        </footer>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Sidebar toggle for mobile
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('sidebarToggleBtn');
        const closeBtn = document.getElementById('sidebarCloseBtn');

        if (toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('show');
            });
        }
        if (closeBtn) {
            closeBtn.addEventListener('click', () => {
                sidebar.classList.remove('show');
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
