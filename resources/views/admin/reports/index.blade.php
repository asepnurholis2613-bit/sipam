@extends('layouts.dashboard')

@section('title', 'Laporan & Rekapitulasi Pengaduan - SIPAM')
@section('page_title', 'Laporan & Rekapitulasi Pengaduan')
@section('page_subtitle', 'Cetak dan ekspor rekapitulasi data pengaduan masyarakat untuk arsip atau evaluasi pimpinan')

@section('content')
<div class="card card-stat bg-white border mb-4">
    <h6 class="fw-bold text-navy mb-3 d-flex align-items-center gap-2">
        <i class="bi bi-funnel text-primary"></i> Filter Rekapitulasi Data Laporan
    </h6>

    <form action="{{ route('admin.reports.index') }}" method="GET" class="row g-3">
        <div class="col-md-3">
            <label class="form-label small fw-semibold text-muted">Dari Tanggal Kejadian</label>
            <input type="date" name="from_date" value="{{ request('from_date') }}" class="form-control form-control-sm">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold text-muted">Sampai Tanggal</label>
            <input type="date" name="to_date" value="{{ request('to_date') }}" class="form-control form-control-sm">
        </div>
        <div class="col-md-2">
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
        <div class="col-md-2">
            <label class="form-label small fw-semibold text-muted">Instansi</label>
            <select name="department_id" class="form-select form-select-sm">
                <option value="">Semua Instansi</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->code }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold text-muted">Kategori</label>
            <select name="category_id" class="form-select form-select-sm">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-12 d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
            <div>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset Filter
                </a>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm px-3" style="background-color: var(--sipam-blue);">
                    <i class="bi bi-filter me-1"></i> Terapkan Filter
                </button>
                <a href="{{ request()->fullUrlWithQuery(['print' => 1]) }}" target="_blank" class="btn btn-success btn-sm px-3">
                    <i class="bi bi-printer-fill me-1"></i> Cetak Dokumen Rekapitulasi
                </a>
            </div>
        </div>
    </form>
</div>

<!-- Summary Cards of filtered data -->
<div class="row g-3 mb-4">
    <div class="col-md-2 col-4">
        <div class="p-3 bg-white border rounded-3 text-center">
            <small class="text-muted fw-semibold d-block">TOTAL</small>
            <span class="fs-4 fw-bold text-navy">{{ $summary['total'] }}</span>
        </div>
    </div>
    <div class="col-md-2 col-4">
        <div class="p-3 bg-white border rounded-3 text-center border-start border-3 border-warning">
            <small class="text-warning fw-semibold d-block">VERIFIKASI</small>
            <span class="fs-4 fw-bold text-warning">{{ $summary['pending'] }}</span>
        </div>
    </div>
    <div class="col-md-2 col-4">
        <div class="p-3 bg-white border rounded-3 text-center border-start border-3 border-primary">
            <small class="text-primary fw-semibold d-block">DIPROSES</small>
            <span class="fs-4 fw-bold text-primary">{{ $summary['process'] }}</span>
        </div>
    </div>
    <div class="col-md-2 col-4">
        <div class="p-3 bg-white border rounded-3 text-center border-start border-3 border-info">
            <small class="text-info fw-semibold d-block">MENUNGGU INFO</small>
            <span class="fs-4 fw-bold text-info">{{ $summary['need_info'] }}</span>
        </div>
    </div>
    <div class="col-md-2 col-4">
        <div class="p-3 bg-white border rounded-3 text-center border-start border-3 border-success">
            <small class="text-success fw-semibold d-block">SELESAI</small>
            <span class="fs-4 fw-bold text-success">{{ $summary['resolved'] }}</span>
        </div>
    </div>
    <div class="col-md-2 col-4">
        <div class="p-3 bg-white border rounded-3 text-center border-start border-3 border-danger">
            <small class="text-danger fw-semibold d-block">DITOLAK</small>
            <span class="fs-4 fw-bold text-danger">{{ $summary['rejected'] }}</span>
        </div>
    </div>
</div>

<!-- Filtered Table -->
<div class="card card-stat bg-white border">
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle mb-0" style="font-size: 0.88rem;">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nomor Tiket</th>
                    <th>Tanggal</th>
                    <th>Pelapor</th>
                    <th>Kategori</th>
                    <th>Judul & Lokasi</th>
                    <th>Instansi Terkait</th>
                    <th>Petugas</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($complaints as $index => $c)
                    @php $badge = $c->getStatusBadge(); @endphp
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="fw-bold">{{ $c->ticket_number }}</td>
                        <td>{{ $c->created_at->translatedFormat('d/m/Y') }}</td>
                        <td>
                            <div>{{ $c->user ? $c->user->name : 'Anonim' }}</div>
                            <small class="text-muted">NIK: {{ $c->user && $c->user->nik ? $c->user->nik : '-' }}</small>
                        </td>
                        <td>{{ $c->category ? $c->category->name : '-' }}</td>
                        <td>
                            <div class="fw-semibold">{{ $c->title }}</div>
                            <small class="text-muted"><i class="bi bi-geo-alt me-1"></i> {{ $c->location }}</small>
                        </td>
                        <td>{{ $c->department ? $c->department->code : 'Belum Ditentukan' }}</td>
                        <td>{{ $c->assignedOfficer ? $c->assignedOfficer->name : '-' }}</td>
                        <td>
                            <span class="badge {{ $badge['class'] }}">{{ $c->status }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">
                            Tidak ada data pengaduan yang sesuai filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
