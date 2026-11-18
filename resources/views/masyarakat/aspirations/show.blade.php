@extends('layouts.dashboard')

@section('title', 'Detail Aspirasi - SIPAM')
@section('page_title', 'Detail Aspirasi Saya')
@section('page_subtitle', 'Pantau status dan tanggapan dari pemerintah daerah')

@section('content')
<div class="mb-3">
    <a href="{{ route('masyarakat.aspirations.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat Aspirasi
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-stat bg-white border p-4 p-md-5">
            @php $badge = $aspiration->getStatusBadge(); @endphp
            <div class="d-flex justify-content-between align-items-center pb-3 border-bottom mb-4">
                <div>
                    <span class="badge bg-light text-dark border px-3 py-2">
                        Kategori: <strong>{{ $aspiration->category ? $aspiration->category->name : '-' }}</strong>
                    </span>
                </div>
                <div>
                    <span class="badge {{ $badge['class'] }} fs-6 px-3 py-2">
                        <i class="bi {{ $badge['icon'] }} me-1"></i> {{ $aspiration->status }}
                    </span>
                </div>
            </div>

            <h4 class="fw-bold text-navy mb-3">{{ $aspiration->title }}</h4>

            <div class="p-3 bg-light rounded-3 border mb-4">
                <div class="row g-2 small">
                    <div class="col-md-6">
                        <span class="text-muted d-block">Instansi Tujuan:</span>
                        <div class="fw-bold text-primary">{{ $aspiration->department ? $aspiration->department->name : 'Pemerintah Daerah Umum' }}</div>
                    </div>
                    <div class="col-md-6">
                        <span class="text-muted d-block">Tanggal Pengiriman:</span>
                        <div class="fw-medium text-navy">{{ $aspiration->created_at->translatedFormat('d F Y, H:i') }} WIB</div>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold text-navy">Isi Usulan & Aspirasi Anda:</label>
                <div class="p-3 bg-light rounded-3 border text-secondary" style="line-height: 1.8;">
                    {{ $aspiration->content }}
                </div>
            </div>

            <!-- Respon Resmi Pemerintah -->
            @if($aspiration->response)
                <div class="alert alert-success border-success p-4 rounded-3 shadow-sm">
                    <h6 class="fw-bold text-success mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill fs-5"></i> Tanggapan Resmi Pemerintah Daerah:
                    </h6>
                    <p class="mb-3 text-dark" style="line-height: 1.7;">{{ $aspiration->response }}</p>
                    <div class="small text-muted border-top pt-2">
                        Ditanggapi oleh: <strong>{{ $aspiration->responder ? $aspiration->responder->name : 'Pemerintah Daerah' }}</strong> pada {{ $aspiration->responded_at ? $aspiration->responded_at->translatedFormat('d F Y, H:i') . ' WIB' : '-' }}
                    </div>
                </div>
            @else
                <div class="alert alert-info border-info p-3 rounded-3 d-flex align-items-center gap-3">
                    <i class="bi bi-info-circle fs-3 text-info"></i>
                    <div>
                        <div class="fw-bold">Menunggu Tanggapan Resmi</div>
                        <div class="small">Aspirasi Anda telah masuk ke dalam sistem dan sedang dalam proses pengkajian oleh instansi dinas terkait.</div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
