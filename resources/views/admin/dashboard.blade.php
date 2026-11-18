@extends('layouts.dashboard')

@section('title', 'Dashboard Administrator - SIPAM')
@section('page_title', 'Dashboard Administrator')
@section('page_subtitle', 'Pantau ringkasan statistik dan penanganan pengaduan daerah secara langsung')

@section('content')
<!-- Statistik Cards -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-sm-6">
        <div class="card-stat d-flex align-items-center justify-content-between">
            <div>
                <span class="text-muted small fw-semibold text-uppercase">Total Pengaduan</span>
                <h3 class="fw-bold text-navy my-1">{{ number_format($stats['total_complaints']) }}</h3>
                <span class="text-muted small"><i class="bi bi-inbox me-1"></i> Seluruh Pengaduan</span>
            </div>
            <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-megaphone-fill"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="card-stat d-flex align-items-center justify-content-between border-start border-4 border-warning">
            <div>
                <span class="text-muted small fw-semibold text-uppercase">Menunggu Verifikasi</span>
                <h3 class="fw-bold text-warning my-1">{{ number_format($stats['pending_verification']) }}</h3>
                <span class="text-muted small"><i class="bi bi-hourglass-split me-1"></i> Perlu Validasi Admin</span>
            </div>
            <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                <i class="bi bi-exclamation-diamond-fill"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="card-stat d-flex align-items-center justify-content-between border-start border-4 border-primary">
            <div>
                <span class="text-muted small fw-semibold text-uppercase">Pengaduan Diproses</span>
                <h3 class="fw-bold text-primary my-1">{{ number_format($stats['in_progress']) }}</h3>
                <span class="text-muted small"><i class="bi bi-gear-fill me-1"></i> Ditangani Petugas</span>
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
                <span class="text-muted small"><i class="bi bi-check2-circle me-1"></i> Tuntas Dikerjakan</span>
            </div>
            <div class="stat-icon bg-success bg-opacity-10 text-success">
                <i class="bi bi-check-circle-fill"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="card-stat d-flex align-items-center justify-content-between border-start border-4 border-info">
            <div>
                <span class="text-muted small fw-semibold text-uppercase">Total Aspirasi</span>
                <h3 class="fw-bold text-info my-1">{{ number_format($stats['total_aspirations']) }}</h3>
                <span class="text-muted small"><i class="bi bi-lightbulb me-1"></i> Masukan Warga</span>
            </div>
            <div class="stat-icon bg-info bg-opacity-10 text-info">
                <i class="bi bi-chat-quote-fill"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="card-stat d-flex align-items-center justify-content-between border-start border-4 border-danger">
            <div>
                <span class="text-muted small fw-semibold text-uppercase">Pengaduan Ditolak</span>
                <h3 class="fw-bold text-danger my-1">{{ number_format($stats['rejected']) }}</h3>
                <span class="text-muted small"><i class="bi bi-x-circle me-1"></i> Tidak Sesuai Syarat</span>
            </div>
            <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                <i class="bi bi-slash-circle-fill"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="card-stat d-flex align-items-center justify-content-between">
            <div>
                <span class="text-muted small fw-semibold text-uppercase">Petugas Teknis</span>
                <h3 class="fw-bold text-navy my-1">{{ number_format($stats['total_officers']) }}</h3>
                <span class="text-muted small"><i class="bi bi-person-badge me-1"></i> Siap Menangani</span>
            </div>
            <div class="stat-icon bg-secondary bg-opacity-10 text-secondary">
                <i class="bi bi-person-vcard-fill"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6">
        <div class="card-stat d-flex align-items-center justify-content-between">
            <div>
                <span class="text-muted small fw-semibold text-uppercase">Total Pengguna</span>
                <h3 class="fw-bold text-navy my-1">{{ number_format($stats['total_users']) }}</h3>
                <span class="text-muted small"><i class="bi bi-people me-1"></i> Akun Terdaftar</span>
            </div>
            <div class="stat-icon bg-dark bg-opacity-10 text-dark">
                <i class="bi bi-person-check-fill"></i>
            </div>
        </div>
    </div>
</div>

<!-- Grafik Chart.js -->
<div class="row g-4 mb-4">
    <!-- Chart Status -->
    <div class="col-lg-5">
        <div class="card card-stat bg-white border h-100">
            <h5 class="fw-bold text-navy mb-1 d-flex align-items-center gap-2">
                <i class="bi bi-pie-chart-fill text-primary"></i> Pengaduan Berdasarkan Status
            </h5>
            <p class="text-muted small mb-3">Distribusi status seluruh pengaduan yang masuk ke dalam sistem</p>
            <div class="chart-container" style="position: relative; height:280px;">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart Kategori -->
    <div class="col-lg-7">
        <div class="card card-stat bg-white border h-100">
            <h5 class="fw-bold text-navy mb-1 d-flex align-items-center gap-2">
                <i class="bi bi-bar-chart-fill text-primary"></i> Pengaduan Berdasarkan Kategori
            </h5>
            <p class="text-muted small mb-3">Jumlah laporan per bidang fasilitas publik</p>
            <div class="chart-container" style="position: relative; height:280px;">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Pengaduan Terbaru -->
<div class="card card-stat bg-white border">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold text-navy mb-1 d-flex align-items-center gap-2">
                <i class="bi bi-table text-primary"></i> Pengaduan Terbaru
            </h5>
            <p class="text-muted small mb-0">Daftar pengaduan masyarakat yang baru diajukan dan membutuhkan penanganan</p>
        </div>

        <!-- Filter & Search Form -->
        <form action="{{ route('admin.dashboard') }}" method="GET" class="d-flex flex-wrap gap-2">
            <select name="status" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Menunggu Verifikasi" {{ request('status') == 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="Diproses" {{ request('status') == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="Menunggu Informasi" {{ request('status') == 'Menunggu Informasi' ? 'selected' : '' }}>Menunggu Informasi</option>
                <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>

            <div class="input-group input-group-sm" style="width: 250px;">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari tiket, judul, pelapor...">
                <button class="btn btn-primary" type="submit" style="background-color: var(--sipam-blue);">
                    <i class="bi bi-search"></i>
                </button>
            </div>
            @if(request('status') || request('search'))
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm" title="Reset Filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            @endif
        </form>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-modern align-middle mb-0">
            <thead>
                <tr>
                    <th>Tiket & Tanggal</th>
                    <th>Pelapor</th>
                    <th>Judul & Lokasi</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Instansi / Petugas</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentComplaints as $c)
                    @php $badge = $c->getStatusBadge(); @endphp
                    <tr>
                        <td>
                            <div class="fw-bold text-navy">{{ $c->ticket_number }}</div>
                            <small class="text-muted">{{ $c->created_at->translatedFormat('d M Y, H:i') }}</small>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $c->user ? $c->user->name : 'Anonim' }}</div>
                            <small class="text-muted">{{ $c->user ? $c->user->phone : '-' }}</small>
                        </td>
                        <td style="max-width: 260px;">
                            <div class="fw-semibold text-truncate" title="{{ $c->title }}">{{ $c->title }}</div>
                            <small class="text-muted text-truncate d-block"><i class="bi bi-geo-alt me-1"></i> {{ $c->location }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $c->category ? $c->category->name : '-' }}</span>
                        </td>
                        <td>
                            <span class="badge {{ $badge['class'] }} d-inline-flex align-items-center gap-1">
                                <i class="bi {{ $badge['icon'] }}"></i> {{ $c->status }}
                            </span>
                        </td>
                        <td>
                            @if($c->department)
                                <div class="fw-semibold text-primary small">{{ $c->department->code }}</div>
                                <small class="text-muted">{{ $c->assignedOfficer ? $c->assignedOfficer->name : 'Belum ditugaskan' }}</small>
                            @else
                                <span class="badge bg-secondary">Belum Ditugaskan</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.complaints.show', $c) }}" class="btn btn-sm btn-outline-primary" title="Lihat Detail & Verifikasi">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            Tidak ditemukan data pengaduan yang sesuai dengan filter pencarian.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $recentComplaints->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection

@push('scripts')
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // 1. Chart Pengaduan Berdasarkan Status
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($statuses) !!},
            datasets: [{
                data: {!! json_encode($statusCounts) !!},
                backgroundColor: [
                    '#F59E0B', // Menunggu Verifikasi (Warning)
                    '#2563EB', // Diproses (Primary Blue)
                    '#06B6D4', // Menunggu Informasi (Cyan/Info)
                    '#10B981', // Selesai (Success Green)
                    '#EF4444'  // Ditolak (Danger Red)
                ],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 12,
                        font: { family: 'Poppins', size: 11 }
                    }
                }
            }
        }
    });

    // 2. Chart Pengaduan Berdasarkan Kategori
    const categoryCtx = document.getElementById('categoryChart').getContext('2d');
    new Chart(categoryCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($categoryLabels) !!},
            datasets: [{
                label: 'Jumlah Pengaduan',
                data: {!! json_encode($categoryCounts) !!},
                backgroundColor: '#123B63',
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        font: { family: 'Poppins' }
                    }
                },
                x: {
                    ticks: {
                        font: { family: 'Poppins', size: 10 }
                    }
                }
            }
        }
    });
</script>
@endpush
