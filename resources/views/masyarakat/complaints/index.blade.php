@extends('layouts.dashboard')

@section('title', 'Riwayat Pengaduan Saya - SIPAM')
@section('page_title', 'Riwayat Pengaduan Saya')
@section('page_subtitle', 'Pantau seluruh laporan keluhan yang pernah Anda ajukan ke pemerintah daerah')

@section('content')
<div class="card card-stat bg-white border">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <!-- Filter & Search -->
        <form action="{{ route('masyarakat.complaints.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <select name="status" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Menunggu Verifikasi" {{ request('status') == 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="Diproses" {{ request('status') == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="Menunggu Informasi" {{ request('status') == 'Menunggu Informasi' ? 'selected' : '' }}>Menunggu Informasi</option>
                <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>

            <div class="input-group input-group-sm" style="width: 250px;">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari tiket, judul, lokasi...">
                <button class="btn btn-primary" type="submit" style="background-color: var(--sipam-blue);">
                    <i class="bi bi-search"></i>
                </button>
            </div>

            @if(request('status') || request('search'))
                <a href="{{ route('masyarakat.complaints.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            @endif
        </form>

        <a href="{{ route('masyarakat.complaints.create') }}" class="btn btn-primary btn-sm px-3 fw-semibold" style="background-color: var(--sipam-blue);">
            <i class="bi bi-plus-circle me-1"></i> Buat Pengaduan Baru
        </a>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-modern align-middle mb-0">
            <thead>
                <tr>
                    <th>Nomor Tiket & Tanggal</th>
                    <th>Judul & Lokasi Pengaduan</th>
                    <th>Kategori</th>
                    <th>Instansi Penanganan</th>
                    <th>Status Terkini</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($complaints as $c)
                    @php $badge = $c->getStatusBadge(); @endphp
                    <tr>
                        <td>
                            <div class="fw-bold text-navy">{{ $c->ticket_number }}</div>
                            <small class="text-muted">{{ $c->created_at->translatedFormat('d M Y, H:i') }}</small>
                        </td>
                        <td style="max-width: 280px;">
                            <div class="fw-semibold text-truncate" title="{{ $c->title }}">{{ $c->title }}</div>
                            <small class="text-muted text-truncate d-block"><i class="bi bi-geo-alt text-danger me-1"></i> {{ $c->location }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $c->category ? $c->category->name : '-' }}</span>
                        </td>
                        <td>
                            @if($c->department)
                                <div class="fw-semibold text-primary small">{{ $c->department->name }} ({{ $c->department->code }})</div>
                                <small class="text-muted">Petugas: {{ $c->assignedOfficer ? $c->assignedOfficer->name : 'Dalam antrean' }}</small>
                            @else
                                <span class="badge bg-secondary">Menunggu Verifikasi Pemda</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $badge['class'] }} d-inline-flex align-items-center gap-1">
                                <i class="bi {{ $badge['icon'] }}"></i> {{ $c->status }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('masyarakat.complaints.show', $c) }}" class="btn btn-outline-primary btn-sm px-3">
                                <i class="bi bi-eye"></i> Lacak Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary opacity-50"></i>
                            Anda belum memiliki riwayat pengaduan.
                            <div class="mt-2">
                                <a href="{{ route('masyarakat.complaints.create') }}" class="btn btn-primary btn-sm" style="background-color: var(--sipam-blue);">
                                    Ajukan Pengaduan Sekarang
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $complaints->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
