@extends('layouts.dashboard')

@section('title', 'Tinjau Aspirasi Masyarakat - SIPAM')
@section('page_title', 'Tinjau Aspirasi Masyarakat')
@section('page_subtitle', 'Berikan tanggapan resmi pemerintah daerah terhadap aspirasi warga')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.aspirations.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Aspirasi
    </a>
</div>

<div class="row g-4 justify-content-center">
    <div class="col-lg-8">
        <!-- Detail Aspirasi -->
        <div class="card card-stat bg-white border mb-4">
            @php $badge = $aspiration->getStatusBadge(); @endphp
            <div class="d-flex justify-content-between align-items-center pb-3 border-bottom mb-3">
                <span class="badge bg-light text-dark border px-3 py-2">
                    Kategori: <strong>{{ $aspiration->category ? $aspiration->category->name : '-' }}</strong>
                </span>
                <span class="badge {{ $badge['class'] }} fs-6 px-3 py-2">
                    <i class="bi {{ $badge['icon'] }} me-1"></i> {{ $aspiration->status }}
                </span>
            </div>

            <h4 class="fw-bold text-navy mb-3">{{ $aspiration->title }}</h4>

            <div class="p-3 bg-light rounded-3 border mb-3">
                <div class="row g-2 small">
                    <div class="col-md-6">
                        <span class="text-muted">Pelapor:</span>
                        <div class="fw-bold text-navy">{{ $aspiration->user ? $aspiration->user->name : 'Anonim' }}</div>
                        <div class="text-muted">{{ $aspiration->user ? $aspiration->user->email : '' }}</div>
                    </div>
                    <div class="col-md-6">
                        <span class="text-muted">Instansi Tujuan:</span>
                        <div class="fw-bold text-primary">{{ $aspiration->department ? $aspiration->department->name : 'Pemerintah Daerah Umum' }}</div>
                        <div class="text-muted">Diajukan: {{ $aspiration->created_at->translatedFormat('d F Y, H:i') }} WIB</div>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold text-navy">Isi Aspirasi & Usulan:</label>
                <div class="p-3 bg-light rounded-3 border text-secondary" style="line-height: 1.8;">
                    {{ $aspiration->content }}
                </div>
            </div>

            @if($aspiration->response)
                <div class="alert alert-success border-success p-3 rounded-3 mb-4">
                    <h6 class="fw-bold text-success mb-2 d-flex align-items-center gap-1">
                        <i class="bi bi-check-circle-fill"></i> Tanggapan Resmi yang Telah Diberikan:
                    </h6>
                    <p class="mb-2 text-dark">{{ $aspiration->response }}</p>
                    <div class="small text-muted">
                        Ditanggapi oleh: <strong>{{ $aspiration->responder ? $aspiration->responder->name : 'Pemerintah Daerah' }}</strong> pada {{ $aspiration->responded_at ? $aspiration->responded_at->translatedFormat('d F Y, H:i') . ' WIB' : '-' }}
                    </div>
                </div>
            @endif

            <!-- Form Tanggapan -->
            <div class="p-3 rounded-3 border bg-light">
                <h6 class="fw-bold text-navy mb-3 d-flex align-items-center gap-2">
                    <i class="bi bi-reply-fill text-primary"></i> Beri / Perbarui Tanggapan Aspirasi
                </h6>
                <form action="{{ route('admin.aspirations.respond', $aspiration) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-navy">Ubah Status Aspirasi</label>
                        <select name="status" class="form-select form-select-sm" required>
                            <option value="Ditinjau" {{ $aspiration->status == 'Ditinjau' ? 'selected' : '' }}>Ditinjau (Dalam pengkajian)</option>
                            <option value="Direspon" {{ $aspiration->status == 'Direspon' ? 'selected' : '' }}>Direspon (Telah ditanggapi resmi)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-navy">Isi Tanggapan Resmi <span class="text-danger">*</span></label>
                        <textarea name="response" rows="4" class="form-control form-control-sm" placeholder="Tuliskan apresiasi, penjelasan, atau tindak lanjut terkait aspirasi pembangunan ini..." required>{{ old('response', $aspiration->response) }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-sm px-4 fw-semibold" style="background-color: var(--sipam-blue);">
                        <i class="bi bi-send-check me-1"></i> Simpan & Kirim Tanggapan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
