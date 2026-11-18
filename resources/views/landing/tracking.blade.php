@extends('layouts.app')

@section('title', 'Lacak Status Pengaduan - SIPAM')

@section('content')
<div class="container py-5">
    <!-- Header -->
    <div class="text-center max-w-700 mx-auto mb-4">
        <div class="d-inline-flex p-3 rounded-circle bg-primary bg-opacity-10 text-primary mb-2">
            <i class="bi bi-search fs-3"></i>
        </div>
        <h2 class="fw-bold text-navy">Lacak Status Pengaduan</h2>
        <p class="text-muted">Masukkan nomor tiket pengaduan yang Anda peroleh saat mengirim laporan untuk memantau proses penanganan terkini.</p>
    </div>

    <!-- Search Box Card -->
    <div class="row justify-content-center mb-5">
        <div class="col-lg-7">
            <div class="card card-modern bg-white p-4 border">
                <form action="{{ route('tracking') }}" method="GET">
                    <label class="form-label fw-semibold text-navy">Nomor Tiket Pengaduan</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light"><i class="bi bi-ticket-perforated"></i></span>
                        <input type="text" name="ticket" value="{{ $ticketNumber }}" class="form-control" placeholder="Contoh: SIPAM-{{ date('Y') }}-000001" required>
                        <button class="btn btn-primary px-4 fw-semibold" type="submit" style="background-color: var(--sipam-blue);">
                            <i class="bi bi-search me-1"></i> Lacak
                        </button>
                    </div>
                    <div class="form-text mt-2 text-muted">
                        Nomor tiket tercantum pada riwayat akun atau konfirmasi pendaftaran pengaduan.
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Tracking Results -->
    @if($searched)
        @if($complaint)
            @php
                $badge = $complaint->getStatusBadge();
            @endphp
            <div class="row g-4 justify-content-center">
                <div class="col-lg-10">
                    <!-- Complaint Summary Card -->
                    <div class="card card-modern bg-white p-4 border mb-4">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 pb-3 border-bottom">
                            <div>
                                <span class="badge bg-secondary mb-1">Nomor Tiket</span>
                                <h4 class="fw-bold text-navy mb-0">{{ $complaint->ticket_number }}</h4>
                            </div>
                            <div class="text-md-end">
                                <span class="text-muted small d-block mb-1">Status Penanganan:</span>
                                <span class="badge {{ $badge['class'] }} fs-6 px-3 py-2">
                                    <i class="bi {{ $badge['icon'] }} me-1"></i> {{ $complaint->status }}
                                </span>
                            </div>
                        </div>

                        <div class="row g-3 py-3 border-bottom">
                            <div class="col-md-6">
                                <span class="text-muted small d-block">Judul Pengaduan:</span>
                                <span class="fw-semibold text-navy">{{ $complaint->title }}</span>
                            </div>
                            <div class="col-md-3 col-6">
                                <span class="text-muted small d-block">Tanggal Pengaduan:</span>
                                <span class="fw-medium">{{ $complaint->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
                            </div>
                            <div class="col-md-3 col-6">
                                <span class="text-muted small d-block">Kategori:</span>
                                <span class="badge bg-light text-dark border">{{ $complaint->category->name }}</span>
                            </div>
                            <div class="col-md-6">
                                <span class="text-muted small d-block">Instansi Penanggung Jawab:</span>
                                <span class="fw-medium text-primary">
                                    <i class="bi bi-building me-1"></i> {{ $complaint->department ? $complaint->department->name : 'Dalam Proses Verifikasi Pemda' }}
                                </span>
                            </div>
                            <div class="col-md-6">
                                <span class="text-muted small d-block">Lokasi Kejadian:</span>
                                <span class="fw-medium"><i class="bi bi-geo-alt text-danger me-1"></i> {{ $complaint->location }}</span>
                            </div>
                        </div>

                        <!-- Description & Photos -->
                        <div class="py-3">
                            <h6 class="fw-bold text-navy mb-2">Deskripsi Pengaduan:</h6>
                            <p class="text-secondary bg-light p-3 rounded-3 mb-3" style="line-height: 1.7;">
                                {{ $complaint->description }}
                            </p>

                            @if($complaint->evidence_photo)
                                <div class="mb-3">
                                    <h6 class="fw-bold text-navy mb-2"><i class="bi bi-image me-1"></i> Foto Bukti Laporan:</h6>
                                    <a href="{{ asset($complaint->evidence_photo) }}" target="_blank">
                                        <img src="{{ asset($complaint->evidence_photo) }}" alt="Foto Bukti" class="img-fluid rounded-3 border" style="max-height: 250px; object-fit: cover;">
                                    </a>
                                </div>
                            @endif

                            @if($complaint->status === 'Selesai' && $complaint->resolution_notes)
                                <div class="alert alert-success p-3 rounded-3 mt-3">
                                    <h6 class="fw-bold text-success mb-2">
                                        <i class="bi bi-check-circle-fill me-1"></i> Keterangan Penyelesaian Tuntas:
                                    </h6>
                                    <p class="mb-2 text-dark">{{ $complaint->resolution_notes }}</p>
                                    <small class="text-muted d-block">
                                        Diselesaikan pada: {{ $complaint->resolved_at ? $complaint->resolved_at->translatedFormat('d F Y, H:i') . ' WIB' : '-' }}
                                    </small>

                                    @if($complaint->resolution_photo)
                                        <div class="mt-3">
                                            <div class="fw-semibold small text-success mb-1">Bukti Foto Hasil Pengerjaan:</div>
                                            <a href="{{ asset($complaint->resolution_photo) }}" target="_blank">
                                                <img src="{{ asset($complaint->resolution_photo) }}" alt="Bukti Selesai" class="img-fluid rounded-3 border" style="max-height: 250px; object-fit: cover;">
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            @if($complaint->status === 'Ditolak' && $complaint->rejection_reason)
                                <div class="alert alert-danger p-3 rounded-3 mt-3">
                                    <h6 class="fw-bold text-danger mb-1"><i class="bi bi-x-circle-fill me-1"></i> Alasan Penolakan:</h6>
                                    <p class="mb-0 text-dark">{{ $complaint->rejection_reason }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Timeline & Responses Grid -->
                    <div class="row g-4">
                        <!-- Progress Timeline -->
                        <div class="col-lg-7">
                            <div class="card card-modern bg-white p-4 border h-100">
                                <h5 class="fw-bold text-navy mb-4 d-flex align-items-center gap-2">
                                    <i class="bi bi-clock-history text-primary"></i> Riwayat Perkembangan Pengaduan
                                </h5>

                                <div class="position-relative ps-4 border-start border-2 border-primary ms-2">
                                    @forelse($complaint->histories as $history)
                                        <div class="position-relative mb-4">
                                            <!-- Bullet point -->
                                            <span class="position-absolute translate-middle rounded-circle bg-primary" style="left: -25px; top: 8px; width: 14px; height: 14px; border: 3px solid #ffffff;"></span>
                                            
                                            <div class="p-3 rounded-3 bg-light border">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <span class="fw-bold text-navy" style="font-size: 0.95rem;">{{ $history->action }}</span>
                                                    <span class="badge bg-secondary small">{{ $history->status }}</span>
                                                </div>
                                                <p class="text-secondary small mb-2">{{ $history->notes }}</p>
                                                <div class="d-flex justify-content-between align-items-center small text-muted">
                                                    <span><i class="bi bi-person me-1"></i> {{ $history->user ? $history->user->name : 'Sistem' }}</span>
                                                    <span>{{ $history->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-muted small">Belum ada riwayat tercatat.</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <!-- Responses / Tanggapan Petugas -->
                        <div class="col-lg-5">
                            <div class="card card-modern bg-white p-4 border h-100">
                                <h5 class="fw-bold text-navy mb-4 d-flex align-items-center gap-2">
                                    <i class="bi bi-chat-left-dots text-primary"></i> Tanggapan Petugas
                                </h5>

                                @forelse($complaint->responses as $resp)
                                    <div class="p-3 rounded-3 bg-light border mb-3">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="fw-semibold text-navy small">
                                                <i class="bi bi-shield-check text-primary me-1"></i> {{ $resp->user->name }}
                                            </span>
                                            <span class="badge bg-info text-dark" style="font-size: 0.7rem;">{{ ucfirst($resp->user->role) }}</span>
                                        </div>
                                        <p class="text-dark small mb-2" style="line-height: 1.6;">{{ $resp->response }}</p>

                                        @if($resp->attachment)
                                            <div class="my-2">
                                                <a href="{{ asset($resp->attachment) }}" target="_blank">
                                                    <img src="{{ asset($resp->attachment) }}" alt="Lampiran" class="img-fluid rounded border" style="max-height: 120px;">
                                                </a>
                                            </div>
                                        @endif

                                        <div class="text-end text-muted small" style="font-size: 0.75rem;">
                                            {{ $resp->created_at->translatedFormat('d M Y, H:i') }} WIB
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-4 text-muted">
                                        <i class="bi bi-chat-square-text fs-2 d-block mb-2 text-secondary opacity-50"></i>
                                        <span class="small">Belum ada pesan tanggapan dari petugas terkait.</span>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Not Found Card -->
            <div class="row justify-content-center">
                <div class="col-lg-6 text-center">
                    <div class="card card-modern bg-white p-5 border text-center">
                        <i class="bi bi-search text-warning display-4 mb-3"></i>
                        <h4 class="fw-bold text-navy">Nomor Tiket Tidak Ditemukan</h4>
                        <p class="text-muted">
                            Nomor tiket <strong>"{{ $ticketNumber }}"</strong> tidak terdaftar dalam database kami. Pastikan format nomor tiket sudah benar (contoh: <code>SIPAM-{{ date('Y') }}-000001</code>).
                        </p>
                        <div class="mt-3">
                            <a href="{{ route('tracking') }}" class="btn btn-outline-secondary">Cari Ulang</a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endif
</div>
@endsection
