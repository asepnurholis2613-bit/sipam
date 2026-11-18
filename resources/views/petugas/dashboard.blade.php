@extends('layouts.dashboard')

@section('title', 'Dashboard Petugas - SIPAM')
@section('page_title', 'Dashboard Petugas Teknis')
@section('page_subtitle', 'Kelola dan tindak lanjuti pengaduan masyarakat yang dialokasikan kepada Anda')

@section('content')
<!-- Statistik Cards Petugas -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-sm-6">
        <div class="card-stat d-flex align-items-center justify-content-between">
            <div>
                <span class="text-muted small fw-semibold text-uppercase">Total Ditugaskan</span>
                <h3 class="fw-bold text-navy my-1">{{ number_format($stats['total_assigned']) }}</h3>
                <span class="text-muted small"><i class="bi bi-inbox me-1"></i> Tanggung Jawab Saya</span>
            </div>
            <div class="stat-icon bg-secondary bg-opacity-10 text-secondary">
                <i class="bi bi-clipboard-data-fill"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="card-stat d-flex align-items-center justify-content-between border-start border-4 border-warning">
            <div>
                <span class="text-muted small fw-semibold text-uppercase">Belum Diproses</span>
                <h3 class="fw-bold text-warning my-1">{{ number_format($stats['pending_process']) }}</h3>
                <span class="text-muted small"><i class="bi bi-hourglass-split me-1"></i> Menunggu Respon</span>
            </div>
            <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                <i class="bi bi-clock-fill"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="card-stat d-flex align-items-center justify-content-between border-start border-4 border-primary">
            <div>
                <span class="text-muted small fw-semibold text-uppercase">Sedang Diproses</span>
                <h3 class="fw-bold text-primary my-1">{{ number_format($stats['in_progress']) }}</h3>
                <span class="text-muted small"><i class="bi bi-gear-fill me-1"></i> Pengerjaan Lapangan</span>
            </div>
            <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-tools"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="card-stat d-flex align-items-center justify-content-between border-start border-4 border-success">
            <div>
                <span class="text-muted small fw-semibold text-uppercase">Selesai Ditangani</span>
                <h3 class="fw-bold text-success my-1">{{ number_format($stats['resolved']) }}</h3>
                <span class="text-muted small"><i class="bi bi-check-circle me-1"></i> Tuntas Dikerjakan</span>
            </div>
            <div class="stat-icon bg-success bg-opacity-10 text-success">
                <i class="bi bi-check-circle-fill"></i>
            </div>
        </div>
    </div>
</div>

<!-- Assigned Complaints Table -->
<div class="card card-stat bg-white border">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold text-navy mb-1 d-flex align-items-center gap-2">
                <i class="bi bi-clipboard-check text-primary"></i> Pengaduan Ditugaskan kepada Saya
            </h5>
            <p class="text-muted small mb-0">Klik tombol "Tindak Lanjut" untuk melihat rincian dan memperbarui status pengerjaan</p>
        </div>

        <form action="{{ route('petugas.dashboard') }}" method="GET" class="d-flex flex-wrap gap-2">
            <select name="status" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Diproses" {{ request('status') == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="Menunggu Informasi" {{ request('status') == 'Menunggu Informasi' ? 'selected' : '' }}>Menunggu Informasi</option>
                <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
            </select>

            <div class="input-group input-group-sm" style="width: 220px;">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari tiket, judul...">
                <button class="btn btn-primary" type="submit" style="background-color: var(--sipam-blue);">
                    <i class="bi bi-search"></i>
                </button>
            </div>
            @if(request('status') || request('search'))
                <a href="{{ route('petugas.dashboard') }}" class="btn btn-outline-secondary btn-sm" title="Reset">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-modern align-middle mb-0">
            <thead>
                <tr>
                    <th>Tiket & Tanggal</th>
                    <th>Pelapor</th>
                    <th>Judul & Lokasi Pengaduan</th>
                    <th>Kategori</th>
                    <th>Status Terkini</th>
                    <th class="text-center">Aksi Penanganan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($assignedComplaints as $c)
                    @php $badge = $c->getStatusBadge(); @endphp
                    <tr>
                        <td>
                            <div class="fw-bold text-navy">{{ $c->ticket_number }}</div>
                            <small class="text-muted">{{ $c->created_at->translatedFormat('d M Y, H:i') }}</small>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $c->user ? $c->user->name : 'Anonim' }}</div>
                            <small class="text-muted"><i class="bi bi-whatsapp text-success me-1"></i> {{ $c->user ? $c->user->phone : '-' }}</small>
                        </td>
                        <td style="max-width: 280px;">
                            <div class="fw-semibold text-truncate" title="{{ $c->title }}">{{ $c->title }}</div>
                            <small class="text-muted text-truncate d-block"><i class="bi bi-geo-alt text-danger me-1"></i> {{ $c->location }}</small>
                            <small class="text-muted">Kejadian: {{ $c->incident_date ? $c->incident_date->translatedFormat('d M Y') : '-' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $c->category ? $c->category->name : '-' }}</span>
                        </td>
                        <td>
                            <span class="badge {{ $badge['class'] }} d-inline-flex align-items-center gap-1">
                                <i class="bi {{ $badge['icon'] }}"></i> {{ $c->status }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('petugas.complaints.show', $c) }}" class="btn btn-primary btn-sm px-3 fw-semibold" style="background-color: var(--sipam-blue);">
                                <i class="bi bi-pencil-square me-1"></i> Tindak Lanjut
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-check-circle fs-2 d-block mb-2 text-success opacity-50"></i>
                            Saat ini belum ada pengaduan yang ditugaskan kepada Anda.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $assignedComplaints->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
