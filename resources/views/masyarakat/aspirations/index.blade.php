@extends('layouts.dashboard')

@section('title', 'Riwayat Aspirasi Saya - SIPAM')
@section('page_title', 'Riwayat Aspirasi Saya')
@section('page_subtitle', 'Pantau status dan tanggapan resmi pemerintah daerah atas aspirasi yang telah Anda kirim')

@section('content')
<div class="card card-stat bg-white border">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold text-navy mb-1 d-flex align-items-center gap-2">
                <i class="bi bi-lightbulb text-info"></i> Aspirasi yang Pernah Anda Kirimkan
            </h5>
            <p class="text-muted small mb-0">Lihat tanggapan dari dinas atau pimpinan daerah atas masukan Anda</p>
        </div>
        <a href="{{ route('masyarakat.aspirations.create') }}" class="btn btn-primary btn-sm px-3 fw-semibold" style="background-color: var(--sipam-blue);">
            <i class="bi bi-send-plus me-1"></i> Kirim Aspirasi Baru
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-modern align-middle mb-0">
            <thead>
                <tr>
                    <th>Tanggal Kirim</th>
                    <th>Judul Aspirasi</th>
                    <th>Kategori & Tujuan</th>
                    <th>Status</th>
                    <th>Tanggapan Pemerintah</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($aspirations as $a)
                    @php $badge = $a->getStatusBadge(); @endphp
                    <tr>
                        <td>
                            <div class="fw-bold text-navy">{{ $a->created_at->translatedFormat('d M Y') }}</div>
                            <small class="text-muted">{{ $a->created_at->translatedFormat('H:i') }} WIB</small>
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
                                <small class="text-muted">Pemerintah Daerah Umum</small>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $badge['class'] }} d-inline-flex align-items-center gap-1">
                                <i class="bi {{ $badge['icon'] }}"></i> {{ $a->status }}
                            </span>
                        </td>
                        <td style="max-width: 220px;">
                            @if($a->response)
                                <span class="badge bg-success-subtle text-success border border-success-subtle d-block mb-1 text-start">
                                    <i class="bi bi-check-circle me-1"></i> Telah Ditanggapi
                                </span>
                                <small class="text-muted text-truncate d-block">{{ $a->response }}</small>
                            @else
                                <span class="badge bg-secondary">Menunggu Tanggapan</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('masyarakat.aspirations.show', $a) }}" class="btn btn-outline-primary btn-sm px-3">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-lightbulb fs-2 d-block mb-2 text-secondary opacity-50"></i>
                            Anda belum pernah mengirim aspirasi pembangunan.
                            <div class="mt-2">
                                <a href="{{ route('masyarakat.aspirations.create') }}" class="btn btn-primary btn-sm" style="background-color: var(--sipam-blue);">
                                    Kirim Aspirasi Sekarang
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
        {{ $aspirations->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
