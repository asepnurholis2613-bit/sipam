@extends('layouts.dashboard')

@section('title', 'Data Seluruh Pengaduan - SIPAM')
@section('page_title', 'Data Seluruh Pengaduan')
@section('page_subtitle', 'Kelola, verifikasi, dan pantau pengaduan masyarakat se-kabupaten/kota')

@section('content')
<div class="card card-stat bg-white border">
    <!-- Filter Bar -->
    <form action="{{ route('admin.complaints.index') }}" method="GET" class="row g-2 mb-4">
        <div class="col-lg-3 col-md-6">
            <label class="form-label small fw-semibold text-muted">Pencarian</label>
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Tiket, judul, lokasi, pelapor...">
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <label class="form-label small fw-semibold text-muted">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                <option value="Menunggu Verifikasi" {{ request('status') == 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="Diproses" {{ request('status') == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="Menunggu Informasi" {{ request('status') == 'Menunggu Informasi' ? 'selected' : '' }}>Menunggu Informasi</option>
                <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>

        <div class="col-lg-3 col-md-6">
            <label class="form-label small fw-semibold text-muted">Kategori</label>
            <select name="category_id" class="form-select form-select-sm">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-lg-3 col-md-6">
            <label class="form-label small fw-semibold text-muted">Instansi</label>
            <select name="department_id" class="form-select form-select-sm">
                <option value="">Semua Instansi</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->code }} - {{ $dept->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-12 d-flex justify-content-end gap-2 mt-3">
            @if(request()->hasAny(['search', 'status', 'category_id', 'department_id']))
                <a href="{{ route('admin.complaints.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset Filter
                </a>
            @endif
            <button type="submit" class="btn btn-primary btn-sm px-3" style="background-color: var(--sipam-blue);">
                <i class="bi bi-funnel me-1"></i> Terapkan Filter
            </button>
        </div>
    </form>

    <!-- Complaints Table -->
    <div class="table-responsive">
        <table class="table table-modern align-middle mb-0">
            <thead>
                <tr>
                    <th>Tiket & Tanggal</th>
                    <th>Pelapor (NIK)</th>
                    <th>Judul & Lokasi</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Instansi / Petugas</th>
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
                        <td>
                            <div class="fw-semibold">{{ $c->user ? $c->user->name : 'Anonim' }}</div>
                            <small class="text-muted d-block">NIK: {{ $c->user && $c->user->nik ? $c->user->nik : '-' }}</small>
                            <small class="text-muted">{{ $c->user && $c->user->phone ? $c->user->phone : '' }}</small>
                        </td>
                        <td style="max-width: 250px;">
                            <div class="fw-semibold text-truncate" title="{{ $c->title }}">{{ $c->title }}</div>
                            <small class="text-muted text-truncate d-block"><i class="bi bi-geo-alt me-1 text-danger"></i> {{ $c->location }}</small>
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
                        <td>
                            @if($c->department)
                                <div class="fw-semibold text-primary small">{{ $c->department->code }}</div>
                                <small class="text-muted">{{ $c->assignedOfficer ? $c->assignedOfficer->name : 'Belum ada petugas' }}</small>
                            @else
                                <span class="badge bg-secondary">Belum Diverifikasi</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('admin.complaints.show', $c) }}" class="btn btn-sm btn-outline-primary" title="Detail & Verifikasi">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                                <form action="{{ route('admin.complaints.destroy', $c) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pengaduan ini secara permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary opacity-50"></i>
                            Tidak ada data pengaduan yang ditemukan.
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
