@extends('layouts.dashboard')

@section('title', 'Data Aspirasi Masyarakat - SIPAM')
@section('page_title', 'Data Aspirasi Masyarakat')
@section('page_subtitle', 'Tinjau ide, saran, dan aspirasi pembangunan dari warga daerah')

@section('content')
<div class="card card-stat bg-white border">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <form action="{{ route('admin.aspirations.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <select name="status" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Terkirim" {{ request('status') == 'Terkirim' ? 'selected' : '' }}>Terkirim</option>
                <option value="Ditinjau" {{ request('status') == 'Ditinjau' ? 'selected' : '' }}>Ditinjau</option>
                <option value="Direspon" {{ request('status') == 'Direspon' ? 'selected' : '' }}>Direspon</option>
            </select>

            <div class="input-group input-group-sm" style="width: 250px;">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari judul, isi, pelapor...">
                <button class="btn btn-primary" type="submit" style="background-color: var(--sipam-blue);">
                    <i class="bi bi-search"></i>
                </button>
            </div>

            @if(request('status') || request('search'))
                <a href="{{ route('admin.aspirations.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-modern align-middle mb-0">
            <thead>
                <tr>
                    <th>Tanggal & Warga</th>
                    <th>Judul Aspirasi</th>
                    <th>Kategori & Instansi</th>
                    <th>Status</th>
                    <th>Tanggapan</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($aspirations as $a)
                    @php $badge = $a->getStatusBadge(); @endphp
                    <tr>
                        <td>
                            <div class="fw-bold text-navy">{{ $a->user ? $a->user->name : 'Anonim' }}</div>
                            <small class="text-muted">{{ $a->created_at->translatedFormat('d M Y, H:i') }}</small>
                        </td>
                        <td style="max-width: 280px;">
                            <div class="fw-semibold text-truncate" title="{{ $a->title }}">{{ $a->title }}</div>
                            <small class="text-muted text-truncate d-block">{{ $a->content }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border d-block mb-1 text-start">{{ $a->category ? $a->category->name : '-' }}</span>
                            @if($a->department)
                                <small class="text-primary fw-medium"><i class="bi bi-building me-1"></i> {{ $a->department->code }}</small>
                            @else
                                <small class="text-muted">Pemerintah Umum</small>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $badge['class'] }} d-inline-flex align-items-center gap-1">
                                <i class="bi {{ $badge['icon'] }}"></i> {{ $a->status }}
                            </span>
                        </td>
                        <td style="max-width: 200px;">
                            @if($a->response)
                                <small class="text-success d-block fw-semibold"><i class="bi bi-check-circle me-1"></i> Telah Direspon</small>
                                <small class="text-muted text-truncate d-block">{{ $a->response }}</small>
                            @else
                                <span class="badge bg-secondary">Belum ada respon</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('admin.aspirations.show', $a) }}" class="btn btn-sm btn-outline-primary" title="Tinjau & Beri Respon">
                                    <i class="bi bi-eye"></i> Tinjau
                                </a>
                                <form action="{{ route('admin.aspirations.destroy', $a) }}" method="POST" onsubmit="return confirm('Hapus aspirasi ini?')">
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
                        <td colspan="6" class="text-center py-4 text-muted">
                            Belum ada aspirasi masyarakat yang tercatat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $aspirations->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
