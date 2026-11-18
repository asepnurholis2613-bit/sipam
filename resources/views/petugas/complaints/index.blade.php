@extends('layouts.dashboard')

@section('title', 'Daftar Pengaduan Ditugaskan - SIPAM')
@section('page_title', 'Pengaduan Ditugaskan')
@section('page_subtitle', 'Seluruh pengaduan masyarakat yang dialokasikan oleh admin kepada Anda')

@section('content')
<div class="card card-stat bg-white border">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <form action="{{ route('petugas.complaints.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <select name="status" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Diproses" {{ request('status') == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="Menunggu Informasi" {{ request('status') == 'Menunggu Informasi' ? 'selected' : '' }}>Menunggu Informasi</option>
                <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
            </select>

            <div class="input-group input-group-sm" style="width: 250px;">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari tiket, judul, lokasi...">
                <button class="btn btn-primary" type="submit" style="background-color: var(--sipam-blue);">
                    <i class="bi bi-search"></i>
                </button>
            </div>

            @if(request('status') || request('search'))
                <a href="{{ route('petugas.complaints.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset">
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
                    <th>Judul & Lokasi</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th class="text-center">Aksi Penanganan</th>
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
                        <td>
                            <div class="fw-semibold">{{ $c->user ? $c->user->name : 'Anonim' }}</div>
                            <small class="text-muted">{{ $c->user ? $c->user->phone : '-' }}</small>
                        </td>
                        <td style="max-width: 280px;">
                            <div class="fw-semibold text-truncate" title="{{ $c->title }}">{{ $c->title }}</div>
                            <small class="text-muted text-truncate d-block"><i class="bi bi-geo-alt text-danger me-1"></i> {{ $c->location }}</small>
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
                            Tidak ada pengaduan yang ditemukan.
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
