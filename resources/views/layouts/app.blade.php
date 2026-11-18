<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'SIPAM - Sistem Informasi Pengaduan dan Aspirasi Masyarakat')</title>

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
            --sipam-blue: #2563EB;
            --sipam-blue-hover: #1d4ed8;
            --sipam-light-bg: #F5F7FA;
            --sipam-white: #FFFFFF;
            --sipam-text-dark: #1E293B;
            --sipam-text-muted: #64748B;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--sipam-light-bg);
            color: var(--sipam-text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .bg-navy {
            background-color: var(--sipam-navy) !important;
        }

        .text-navy {
            color: var(--sipam-navy) !important;
        }

        .btn-sipam-primary {
            background-color: var(--sipam-blue);
            color: #ffffff;
            border: none;
            font-weight: 500;
            padding: 0.6rem 1.4rem;
            border-radius: 8px;
            transition: all 0.2s ease-in-out;
        }

        .btn-sipam-primary:hover {
            background-color: var(--sipam-blue-hover);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }

        .btn-sipam-outline {
            border: 2px solid var(--sipam-blue);
            color: var(--sipam-blue);
            font-weight: 500;
            padding: 0.55rem 1.3rem;
            border-radius: 8px;
            transition: all 0.2s ease-in-out;
            background: transparent;
        }

        .btn-sipam-outline:hover {
            background-color: var(--sipam-blue);
            color: #ffffff;
        }

        .navbar-sipam {
            background: #ffffff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .nav-link {
            font-weight: 500;
            color: var(--sipam-navy);
            padding: 0.5rem 1rem !important;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--sipam-blue);
        }

        .footer-sipam {
            background-color: var(--sipam-navy);
            color: #e2e8f0;
            margin-top: auto;
        }

        .card-modern {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card-modern:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        }

        .badge-status {
            padding: 0.45rem 0.75rem;
            font-size: 0.82rem;
            font-weight: 500;
            border-radius: 6px;
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-sipam sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <div class="bg-navy text-white rounded-3 p-2 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                    <i class="bi bi-shield-check fs-4"></i>
                </div>
                <div>
                    <span class="fw-bold fs-5 text-navy d-block lh-1">SIPAM</span>
                    <small class="text-muted" style="font-size: 0.72rem; letter-spacing: 0.5px;">Pengaduan & Aspirasi</small>
                </div>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}#beranda">
                            <i class="bi bi-house-door me-1"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#tentang">
                            <i class="bi bi-info-circle me-1"></i> Tentang
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#cara-kerja">
                            <i class="bi bi-diagram-3 me-1"></i> Cara Kerja
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tracking') ? 'active' : '' }}" href="{{ route('tracking') }}">
                            <i class="bi bi-search me-1"></i> Lacak Pengaduan
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @auth
                        @php
                            $dashboardRoute = match(auth()->user()->role) {
                                'admin' => route('admin.dashboard'),
                                'petugas' => route('petugas.dashboard'),
                                'masyarakat' => route('masyarakat.dashboard'),
                                default => route('home'),
                            };
                        @endphp
                        <a href="{{ $dashboardRoute }}" class="btn btn-sipam-primary d-flex align-items-center gap-2">
                            <i class="bi bi-speedometer2"></i> Dashboard ({{ ucfirst(auth()->user()->role) }})
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-sipam-outline">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-sipam-primary">
                            <i class="bi bi-person-plus me-1"></i> Daftar Akun
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow-1">
        <!-- Flash Messages -->
        <div class="container mt-3">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer-sipam py-5 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="bg-white text-navy rounded-3 p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="bi bi-shield-check fs-4"></i>
                        </div>
                        <span class="fs-4 fw-bold text-white">SIPAM</span>
                    </div>
                    <p class="text-light opacity-75 pe-lg-4" style="line-height: 1.7;">
                        Sistem Informasi Pengaduan dan Aspirasi Masyarakat terpadu untuk mewujudkan pelayanan publik pemerintah kabupaten/kota yang cepat, transparan, dan akuntabel.
                    </p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h6 class="text-white fw-bold mb-3">Tautan Cepat</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 text-light opacity-75">
                        <li><a href="{{ route('home') }}" class="text-decoration-none text-light hover-opacity">Beranda</a></li>
                        <li><a href="{{ route('tracking') }}" class="text-decoration-none text-light hover-opacity">Lacak Pengaduan</a></li>
                        <li><a href="{{ route('login') }}" class="text-decoration-none text-light hover-opacity">Masuk Petugas / Masyarakat</a></li>
                        <li><a href="{{ route('register') }}" class="text-decoration-none text-light hover-opacity">Registrasi Masyarakat</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h6 class="text-white fw-bold mb-3">Pusat Bantuan Daerah</h6>
                    <div class="text-light opacity-75 d-flex flex-column gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-geo-alt text-primary"></i>
                            <span>Gedung Pelayanan Publik Terpadu Pemda Lt. 1</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-envelope text-primary"></i>
                            <span>pengaduan@pemda.go.id</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-telephone text-primary"></i>
                            <span>(021) 8899-7766 / Layanan 112</span>
                        </div>
                    </div>
                </div>
            </div>
            <hr class="my-4 border-secondary opacity-25">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center text-light opacity-75 small">
                <div>&copy; {{ date('Y') }} SIPAM. Proyek Perkuliahan Pengembangan Web (Laravel & MySQL).</div>
                <div class="mt-2 mt-md-0">Pemerintah Kabupaten / Kota</div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
