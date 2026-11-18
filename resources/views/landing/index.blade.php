@extends('layouts.app')

@section('title', 'SIPAM - Suara Anda, Perubahan untuk Daerah Kita')

@section('content')
<!-- Hero Section -->
<section id="beranda" class="py-5" style="background: linear-gradient(135deg, #123B63 0%, #1e4a77 100%); color: #ffffff;">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white bg-opacity-10 text-white small mb-3 border border-white border-opacity-25">
                    <i class="bi bi-shield-check text-warning"></i>
                    <span>Portal Resmi Pelayanan Publik Kabupaten / Kota</span>
                </div>
                <h1 class="display-4 fw-bold lh-sm mb-3">
                    Suara Anda, Perubahan untuk Daerah Kita.
                </h1>
                <p class="lead opacity-90 mb-4" style="line-height: 1.8; font-size: 1.15rem;">
                    Sampaikan keluhan, pengaduan fasilitas umum, dan aspirasi pembangunan secara mudah, transparan, dan dapat dipantau langsung perkembangannya hingga selesai oleh instansi pemerintah terkait.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    @auth
                        @php
                            $targetRoute = match(auth()->user()->role) {
                                'admin' => route('admin.dashboard'),
                                'petugas' => route('petugas.dashboard'),
                                'masyarakat' => route('masyarakat.complaints.create'),
                                default => route('home'),
                            };
                        @endphp
                        <a href="{{ $targetRoute }}" class="btn btn-primary btn-lg px-4 py-3 fw-semibold shadow-sm d-flex align-items-center gap-2" style="background-color: var(--sipam-blue); border: none;">
                            <i class="bi bi-pencil-square"></i> Kirim Pengaduan Sekarang
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-4 py-3 fw-semibold shadow-sm d-flex align-items-center gap-2" style="background-color: var(--sipam-blue); border: none;">
                            <i class="bi bi-pencil-square"></i> Kirim Pengaduan Sekarang
                        </a>
                    @endauth
                    <a href="{{ route('tracking') }}" class="btn btn-outline-light btn-lg px-4 py-3 fw-semibold d-flex align-items-center gap-2">
                        <i class="bi bi-search"></i> Lacak Status Tiket
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="bg-white rounded-4 p-4 text-dark shadow-lg">
                    <div class="d-flex align-items-center gap-2 mb-3 text-navy">
                        <i class="bi bi-search fs-4 text-primary"></i>
                        <h5 class="fw-bold mb-0">Cek Status Pengaduan Cepat</h5>
                    </div>
                    <p class="text-muted small mb-3">Masukkan nomor tiket pengaduan Anda untuk melihat progres penanganan secara langsung.</p>
                    <form action="{{ route('tracking') }}" method="GET">
                        <div class="input-group mb-3">
                            <input type="text" name="ticket" class="form-control form-control-lg fs-6" placeholder="Contoh: SIPAM-{{ date('Y') }}-000001" required>
                            <button class="btn btn-primary px-3" type="submit" style="background-color: var(--sipam-blue);">
                                <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>
                    </form>
                    <div class="p-3 bg-light rounded-3 border small">
                        <div class="fw-semibold text-secondary mb-1">Status Pengaduan:</div>
                        <div class="d-flex flex-wrap gap-1">
                            <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                            <span class="badge bg-primary">Diproses</span>
                            <span class="badge bg-info text-dark">Menunggu Informasi</span>
                            <span class="badge bg-success">Selesai</span>
                            <span class="badge bg-danger">Ditolak</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistik Counter Section -->
<section class="py-4" style="margin-top: -30px;">
    <div class="container">
        <div class="row g-3">
            <div class="col-md-3 col-6">
                <div class="card card-modern bg-white p-3 text-center border-0">
                    <div class="text-muted small fw-semibold">TOTAL PENGADUAN</div>
                    <div class="fs-2 fw-bold text-navy my-1">{{ number_format($stats['total_complaints']) }}</div>
                    <div class="small text-muted"><i class="bi bi-inbox me-1"></i> Seluruh Laporan</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card card-modern bg-white p-3 text-center border-0">
                    <div class="text-muted small fw-semibold">SEDANG DIPROSES</div>
                    <div class="fs-2 fw-bold text-primary my-1">{{ number_format($stats['process_complaints']) }}</div>
                    <div class="small text-muted"><i class="bi bi-gear-wide-connected me-1"></i> Penanganan Petugas</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card card-modern bg-white p-3 text-center border-0">
                    <div class="text-muted small fw-semibold">SELESAI DITANGANI</div>
                    <div class="fs-2 fw-bold text-success my-1">{{ number_format($stats['resolved_complaints']) }}</div>
                    <div class="small text-muted"><i class="bi bi-check-circle me-1"></i> Tuntas Terselesaikan</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card card-modern bg-white p-3 text-center border-0">
                    <div class="text-muted small fw-semibold">TOTAL ASPIRASI</div>
                    <div class="fs-2 fw-bold text-info my-1">{{ number_format($stats['total_aspirations']) }}</div>
                    <div class="small text-muted"><i class="bi bi-lightbulb me-1"></i> Masukan Pembangunan</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tentang Section -->
<section id="tentang" class="py-5">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="p-4 p-md-5 bg-white rounded-4 shadow-sm border">
                    <div class="d-inline-flex p-3 rounded-3 bg-primary bg-opacity-10 text-primary mb-3">
                        <i class="bi bi-building fs-2"></i>
                    </div>
                    <h3 class="fw-bold text-navy mb-3">Pelayanan Pengaduan Modern & Akuntabel</h3>
                    <p class="text-muted" style="line-height: 1.8;">
                        SIPAM (Sistem Informasi Pengaduan dan Aspirasi Masyarakat) dibangun sebagai jembatan komunikasi antara warga masyarakat dengan instansi pemerintah daerah dalam menyelesaikan berbagai persoalan di lapangan.
                    </p>
                    <div class="d-flex flex-column gap-3 mt-4">
                        <div class="d-flex gap-3">
                            <div class="text-primary fs-4"><i class="bi bi-check2-circle"></i></div>
                            <div>
                                <h6 class="fw-bold mb-1">Transparansi Penanganan</h6>
                                <p class="text-muted small mb-0">Setiap tahapan penanganan disertai bukti riwayat dan keterangan tindak lanjut dari petugas terkait.</p>
                            </div>
                        </div>
                        <div class="d-flex gap-3">
                            <div class="text-primary fs-4"><i class="bi bi-speedometer"></i></div>
                            <div>
                                <h6 class="fw-bold mb-1">Respon Cepat Tanggap</h6>
                                <p class="text-muted small mb-0">Pengaduan langsung dialokasikan ke instansi teknis seperti Dinas PUPR, DLH, Dishub, dan Satpol PP.</p>
                            </div>
                        </div>
                        <div class="d-flex gap-3">
                            <div class="text-primary fs-4"><i class="bi bi-shield-lock"></i></div>
                            <div>
                                <h6 class="fw-bold mb-1">Keamanan Data Terjamin</h6>
                                <p class="text-muted small mb-0">Identitas NIK pelapor dilindungi dan hanya dapat diakses oleh petugas berwenang.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="ps-lg-4">
                    <span class="text-primary fw-semibold text-uppercase small" style="letter-spacing: 1px;">Kategori Pengaduan Populer</span>
                    <h2 class="fw-bold text-navy mb-4">Mencakup Berbagai Bidang Fasilitas Daerah</h2>
                    <div class="row g-3">
                        @foreach($categories as $cat)
                            <div class="col-sm-6">
                                <div class="p-3 bg-white rounded-3 border d-flex align-items-center gap-3">
                                    <div class="bg-light p-2 rounded-2 text-primary fs-4">
                                        <i class="bi bi-tag"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-navy">{{ $cat->name }}</div>
                                        <small class="text-muted">{{ $cat->complaints_count }} Laporan</small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Cara Kerja Section -->
<section id="cara-kerja" class="py-5 bg-white border-top border-bottom">
    <div class="container py-4">
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="text-primary fw-semibold text-uppercase small" style="letter-spacing: 1px;">Alur Penanganan</span>
            <h2 class="fw-bold text-navy mt-1">Bagaimana SIPAM Bekerja?</h2>
            <p class="text-muted">Proses pengaduan yang mudah, terstruktur, dan terukur dalam 4 langkah terpadu.</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="p-4 rounded-4 bg-light text-center h-100 border">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3 fw-bold fs-4" style="width: 56px; height: 56px;">
                        1
                    </div>
                    <h5 class="fw-bold text-navy mb-2">Tulis Pengaduan</h5>
                    <p class="text-muted small mb-0">Masyarakat mengisi formulir pengaduan, memilih kategori, menjelaskan lokasi kejadian, serta mengunggah foto bukti.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="p-4 rounded-4 bg-light text-center h-100 border">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3 fw-bold fs-4" style="width: 56px; height: 56px;">
                        2
                    </div>
                    <h5 class="fw-bold text-navy mb-2">Verifikasi Admin</h5>
                    <p class="text-muted small mb-0">Admin memvalidasi pengaduan dan menugaskan petugas dari instansi teknis yang berwenang untuk menindaklanjuti.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="p-4 rounded-4 bg-light text-center h-100 border">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3 fw-bold fs-4" style="width: 56px; height: 56px;">
                        3
                    </div>
                    <h5 class="fw-bold text-navy mb-2">Tindak Lanjut</h5>
                    <p class="text-muted small mb-0">Petugas teknis turun ke lapangan, memberikan tanggapan status, dan memperbarui catatan tindak lanjut secara berkala.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="p-4 rounded-4 bg-light text-center h-100 border">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3 fw-bold fs-4" style="width: 56px; height: 56px;">
                        4
                    </div>
                    <h5 class="fw-bold text-navy mb-2">Penyelesaian</h5>
                    <p class="text-muted small mb-0">Pengaduan diselesaikan dengan melampirkan keterangan penyelesaian tuntas serta bukti foto hasil pengerjaan.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Laporan Terkini Transparan -->
<section class="py-5">
    <div class="container py-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
            <div>
                <span class="text-primary fw-semibold text-uppercase small" style="letter-spacing: 1px;">Transparansi Publik</span>
                <h2 class="fw-bold text-navy mt-1">Laporan Perkembangan Terkini</h2>
                <p class="text-muted mb-0">Contoh pengaduan masyarakat yang sedang ditangani atau telah selesai dikerjakan.</p>
            </div>
            <a href="{{ route('tracking') }}" class="btn btn-outline-primary mt-3 mt-md-0">
                <i class="bi bi-search me-1"></i> Cari Nomor Tiket
            </a>
        </div>

        <div class="row g-4">
            @forelse($recentComplaints as $c)
                @php $badge = $c->getStatusBadge(); @endphp
                <div class="col-lg-4 col-md-6">
                    <div class="card card-modern h-100 p-4 bg-white border">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge {{ $badge['class'] }} d-flex align-items-center gap-1">
                                <i class="bi {{ $badge['icon'] }}"></i> {{ $c->status }}
                            </span>
                            <span class="text-muted small fw-medium">{{ $c->ticket_number }}</span>
                        </div>
                        <h6 class="fw-bold text-navy mb-2 text-truncate" title="{{ $c->title }}">{{ $c->title }}</h6>
                        <p class="text-muted small mb-3 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                            {{ $c->description }}
                        </p>
                        <div class="pt-3 border-top mt-auto small text-muted d-flex flex-column gap-1">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-geo-alt text-primary"></i>
                                <span class="text-truncate">{{ $c->location }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mt-1">
                                <span><i class="bi bi-building me-1"></i> {{ $c->department ? $c->department->code : 'Pemda' }}</span>
                                <a href="{{ route('tracking', ['ticket' => $c->ticket_number]) }}" class="text-decoration-none fw-semibold text-primary">
                                    Lacak <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-4 text-muted">
                    Belum ada pengaduan yang diproses atau diselesaikan.
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Call to Action Banner -->
<section class="py-5" style="background: linear-gradient(135deg, #2563EB 0%, #123B63 100%); color: #ffffff;">
    <div class="container text-center py-4">
        <h2 class="display-6 fw-bold mb-3">Punya Masukan atau Temuan Masalah di Sekitar Anda?</h2>
        <p class="lead opacity-90 max-w-700 mx-auto mb-4">
            Jangan ragu untuk melaporkannya. Partisipasi Anda adalah kunci kemajuan infrastruktur dan pelayanan publik daerah kita.
        </p>
        <div class="d-flex justify-content-center gap-3">
            @auth
                <a href="{{ route('masyarakat.complaints.create') }}" class="btn btn-light btn-lg px-4 py-2 fw-semibold text-primary">
                    <i class="bi bi-pencil-square me-1"></i> Ajukan Pengaduan Sekarang
                </a>
            @else
                <a href="{{ route('register') }}" class="btn btn-light btn-lg px-4 py-2 fw-semibold text-primary">
                    <i class="bi bi-person-plus me-1"></i> Buat Akun & Lapor
                </a>
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4 py-2 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Akun
                </a>
            @endauth
        </div>
    </div>
</section>
@endsection
