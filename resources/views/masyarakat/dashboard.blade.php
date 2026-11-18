@extends('layouts.dashboard')

@section('title', 'Dashboard Masyarakat - SIPAM')
@section('page_title', 'Dashboard Warga Masyarakat')
@section('page_subtitle', 'Pantau status laporan dan ajukan aspirasi pembangunan daerah Anda')

@section('content')
<!-- Tombol Aksi Utama -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <a href="{{ route('masyarakat.complaints.create') }}" class="card card-stat bg-primary text-white border-0 text-decoration-none p-3 d-flex flex-row align-items-center gap-3 shadow-sm hover-elevate" style="background-color: var(--sipam-blue) !important;">
            <div class="rounded-3 bg-white bg-opacity-25 p-3 text-white fs-3 d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                <i class="bi bi-pencil-square"></i>
            </div>
            <div>
                <h6 class="fw-bold mb-1 text-white">Buat Pengaduan Baru</h6>
                <small class="text-white-50">Laporkan kerusakan / keluhan fasilitas</small>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="{{ route('masyarakat.aspirations.create') }}" class="card card-stat bg-info text-dark border-0 text-decoration-none p-3 d-flex flex-row align-items-center gap-3 shadow-sm hover-elevate">
            <div class="rounded-3 bg-dark bg-opacity-10 p-3 fs-3 d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                <i class="bi bi-send-plus"></i>
            </div>
            <div>
                <h6 class="fw-bold mb-1 text-dark">Buat Aspirasi Daerah</h6>
                <small class="text-muted">Kirim saran & usulan pembangunan</small>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="{{ route('masyarakat.complaints.index') }}" class="card card-stat bg-white text-navy border text-decoration-none p-3 d-flex flex-row align-items-center gap-3 shadow-sm hover-elevate">
            <div class="rounded-3 bg-light p-3 text-primary fs-3 d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                <i class="bi bi-clock-history"></i>
            </div>
            <div>
                <h6 class="fw-bold mb-1 text-navy">Riwayat Pengaduan Saya</h6>
                <small class="text-muted">Cek seluruh perkembangan laporan Anda</small>
            </div>
        </a>
    </div>
</div>

<!-- Statistik Cards Masyarakat -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-sm-6">
        <div class="card-stat d-flex align-items-center justify-content-between">
            <div>
                <span class="text-muted small fw-semibold text-uppercase">Total Pengaduan Saya</span>
                <h3 class="fw-bold text-navy my-1">{{ number_format($stats['total_my_complaints']) }}</h3>
                <span class="text-muted small"><i class="bi bi-inbox me-1"></i> Laporan Dikirim</span>
            </div>
            <div class="stat-icon bg-secondary bg-opacity-10 text-secondary">
                <i class="bi bi-file-earmark-text-fill"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="card-stat d-flex align-items-center justify-content-between border-start border-4 border-warning">
            <div>
                <span class="text-muted small fw-semibold text-uppercase">Menunggu Verifikasi</span>
                <h3 class="fw-bold text-warning my-1">{{ number_format($stats['pending']) }}</h3>
                <span class="text-muted small"><i class="bi bi-hourglass-split me-1"></i> Dalam Antrean</span>
            </div>
            <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                <i class="bi bi-clock-history"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="card-stat d-flex align-items-center justify-content-between border-start border-4 border-primary">
            <div>
                <span class="text-muted small fw-semibold text-uppercase">Pengaduan Diproses</span>
                <h3 class="fw-bold text-primary my-1">{{ number_format($stats['in_progress']) }}</h3>
                <span class="text-muted small"><i class="bi bi-gear-fill me-1"></i> Penanganan Petugas</span>
            </div>
            <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-tools"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="card-stat d-flex align-items-center justify-content-between border-start border-4 border-success">
            <div>
                <span class="text-muted small fw-semibold text-uppercase">Pengaduan Selesai</span>
                <h3 class="fw-bold text-success my-1">{{ number_format($stats['resolved']) }}</h3>
                <span class="text-muted small"><i class="bi bi-check-circle me-1"></i> Tuntas Dikerjakan</span>
            </div>
            <div class="stat-icon bg-success bg-opacity-10 text-success">
                <i class="bi bi-check-circle-fill"></i>
            </div>
        </div>
    </div>
</div>

<!-- Grid Laporan & Aspirasi Terbaru -->
<div class="row g-4">
    <!-- Pengaduan Terbaru Saya -->
    <div class="col-lg-7">
        <div class="card card-stat bg-white border h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-navy mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-megaphone text-primary"></i> Pengaduan Terbaru Saya
                </h5>
                <a href="{{ route('masyarakat.complaints.index') }}" class="small text-decoration-none fw-semibold">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Tiket</th>
                            <th>Judul Pengaduan</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentComplaints as $c)
                            @php $badge = $c->getStatusBadge(); @endphp
                            <tr>
                                <td>
                                    <div class="fw-bold text-navy" style="font-size: 0.85rem;">{{ $c->ticket_number }}</div>
                                    <small class="text-muted">{{ $c->created_at->translatedFormat('d M Y') }}</small>
                                </td>
                                <td style="max-width: 220px;">
                                    <div class="fw-semibold text-truncate small" title="{{ $c->title }}">{{ $c->title }}</div>
                                    <small class="text-muted text-truncate d-block"><i class="bi bi-geo-alt me-1"></i> {{ $c->location }}</small>
                                </td>
                                <td>
                                    <span class="badge {{ $badge['class'] }}" style="font-size: 0.75rem;">
                                        <i class="bi {{ $badge['icon'] }}"></i> {{ $c->status }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('masyarakat.complaints.show', $c) }}" class="btn btn-outline-primary btn-sm" title="Lihat Status">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted small">
                                    Anda belum pernah mengirim pengaduan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Aspirasi Terbaru Saya -->
    <div class="col-lg-5">
        <div class="card card-stat bg-white border h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-navy mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-lightbulb text-info"></i> Aspirasi Saya
                </h5>
                <a href="{{ route('masyarakat.aspirations.index') }}" class="small text-decoration-none fw-semibold">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            @forelse($recentAspirations as $asp)
                @php $aBadge = $asp->getStatusBadge(); @endphp
                <div class="p-3 bg-light rounded-3 border mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="badge {{ $aBadge['class'] }}" style="font-size: 0.72rem;">{{ $asp->status }}</span>
                        <small class="text-muted">{{ $asp->created_at->translatedFormat('d M Y') }}</small>
                    </div>
                    <h6 class="fw-bold text-navy mb-1 small text-truncate" title="{{ $asp->title }}">{{ $asp->title }}</h6>
                    <p class="text-muted small mb-2 text-truncate">{{ $asp->content }}</p>
                    <div class="d-flex justify-content-between align-items-center border-top pt-2 mt-2">
                        <small class="text-primary fw-medium">{{ $asp->department ? $asp->department->code : 'Pemda' }}</small>
                        <a href="{{ route('masyarakat.aspirations.show', $asp) }}" class="small fw-semibold text-decoration-none">
                            Lihat Tanggapan <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="text-center py-4 text-muted small">
                    Belum ada aspirasi yang Anda kirimkan.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
