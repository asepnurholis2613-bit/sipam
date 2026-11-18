@extends('layouts.dashboard')

@section('title', 'Detail Pengaduan ' . $complaint->ticket_number . ' - SIPAM')
@section('page_title', 'Detail & Tracking Pengaduan: ' . $complaint->ticket_number)
@section('page_subtitle', 'Pantau perkembangan tindak lanjut, tanggapan petugas, dan status penyelesaian')

@section('content')
<div class="mb-3">
    <a href="{{ route('masyarakat.complaints.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat Pengaduan
    </a>
</div>

<div class="row g-4">
    <!-- Kolom Kiri: Rincian Pengaduan & Tanggapan Balasan -->
    <div class="col-lg-8">
        <div class="card card-stat bg-white border mb-4">
            @php $badge = $complaint->getStatusBadge(); @endphp
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 pb-3 border-bottom">
                <div>
                    <span class="badge bg-secondary mb-1">Nomor Tiket Anda</span>
                    <h4 class="fw-bold text-navy mb-0">{{ $complaint->ticket_number }}</h4>
                </div>
                <div>
                    <span class="badge {{ $badge['class'] }} fs-6 px-3 py-2">
                        <i class="bi {{ $badge['icon'] }} me-1"></i> {{ $complaint->status }}
                    </span>
                </div>
            </div>

            <div class="py-3">
                <h5 class="fw-bold text-navy mb-3">{{ $complaint->title }}</h5>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <span class="text-muted small d-block mb-1">Informasi Pengaduan:</span>
                            <div class="small mb-1"><strong>Kategori:</strong> <span class="badge bg-white text-dark border">{{ $complaint->category ? $complaint->category->name : '-' }}</span></div>
                            <div class="small mb-1"><strong>Tanggal Kejadian:</strong> {{ $complaint->incident_date ? $complaint->incident_date->translatedFormat('d F Y') : '-' }}</div>
                            <div class="small"><strong>Waktu Pengajuan:</strong> {{ $complaint->created_at->translatedFormat('d M Y, H:i') }} WIB</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <span class="text-muted small d-block mb-1">Instansi Penanggung Jawab:</span>
                            <div class="fw-bold text-primary mb-1">
                                <i class="bi bi-building me-1"></i> {{ $complaint->department ? $complaint->department->name : 'Menunggu Verifikasi Tim Pemda' }}
                            </div>
                            <div class="small text-muted mb-1">
                                Petugas: <strong>{{ $complaint->assignedOfficer ? $complaint->assignedOfficer->name : 'Dalam antrean penugasan' }}</strong>
                            </div>
                            <div class="small text-danger">
                                <i class="bi bi-geo-alt me-1"></i> {{ $complaint->location }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-navy">Deskripsi Keluhan Anda:</label>
                    <div class="p-3 bg-light rounded-3 border text-secondary" style="line-height: 1.8;">
                        {{ $complaint->description }}
                    </div>
                </div>

                @if($complaint->evidence_photo)
                    <div class="mb-3">
                        <label class="form-label fw-bold text-navy"><i class="bi bi-image text-primary me-1"></i> Foto Bukti yang Anda Unggah:</label>
                        <div>
                            <a href="{{ asset($complaint->evidence_photo) }}" target="_blank">
                                <img src="{{ asset($complaint->evidence_photo) }}" alt="Foto Bukti" class="img-fluid rounded-3 border shadow-sm" style="max-height: 280px; object-fit: cover;">
                            </a>
                        </div>
                    </div>
                @endif

                @if($complaint->status === 'Selesai' && $complaint->resolution_notes)
                    <div class="alert alert-success p-3 rounded-3 mt-4 border-success">
                        <h6 class="fw-bold text-success mb-2 d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill fs-5"></i> Keterangan Penyelesaian Tuntas oleh Petugas:
                        </h6>
                        <p class="mb-2 text-dark">{{ $complaint->resolution_notes }}</p>
                        <small class="text-muted d-block">
                            Diselesaikan pada: {{ $complaint->resolved_at ? $complaint->resolved_at->translatedFormat('d F Y, H:i') . ' WIB' : '-' }}
                        </small>

                        @if($complaint->resolution_photo)
                            <div class="mt-3">
                                <div class="fw-semibold small text-success mb-1">Foto Bukti Hasil Pengerjaan Lapangan:</div>
                                <a href="{{ asset($complaint->resolution_photo) }}" target="_blank">
                                    <img src="{{ asset($complaint->resolution_photo) }}" alt="Bukti Selesai" class="img-fluid rounded-3 border shadow-sm" style="max-height: 250px;">
                                </a>
                            </div>
                        @endif
                    </div>
                @endif

                @if($complaint->status === 'Ditolak' && $complaint->rejection_reason)
                    <div class="alert alert-danger p-3 rounded-3 mt-4">
                        <h6 class="fw-bold text-danger mb-1"><i class="bi bi-x-circle-fill me-1"></i> Alasan Penolakan Laporan:</h6>
                        <p class="mb-0 text-dark">{{ $complaint->rejection_reason }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Form Kirim Tanggapan Balasan -->
        <div class="card card-stat bg-white border">
            <h6 class="fw-bold text-navy mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-chat-left-text text-primary"></i> Beri Tanggapan Balasan / Keterangan Tambahan
            </h6>
            <form action="{{ route('masyarakat.complaints.add-response', $complaint) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-navy">Pesan Tanggapan <span class="text-danger">*</span></label>
                    <textarea name="response" rows="3" class="form-control form-control-sm" placeholder="Tulis tanggapan atau informasi tambahan yang diminta oleh petugas..." required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-navy">Unggah Lampiran Foto (Opsional)</label>
                    <input type="file" name="attachment" class="form-control form-control-sm" accept="image/*">
                </div>

                <button type="submit" class="btn btn-primary btn-sm px-4 fw-semibold" style="background-color: var(--sipam-blue);">
                    <i class="bi bi-send me-1"></i> Kirim Tanggapan
                </button>
            </form>
        </div>
    </div>

    <!-- Kolom Kanan: Timeline Riwayat & Tanggapan Petugas -->
    <div class="col-lg-4">
        <!-- Timeline Perkembangan -->
        <div class="card card-stat bg-white border mb-4">
            <h6 class="fw-bold text-navy mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-clock-history text-primary"></i> Riwayat Perkembangan Laporan
            </h6>

            <div class="position-relative ps-3 border-start border-2 border-primary ms-1 small">
                @forelse($complaint->histories as $h)
                    <div class="position-relative mb-3 pb-2 border-bottom">
                        <span class="position-absolute translate-middle rounded-circle bg-primary" style="left: -17px; top: 6px; width: 10px; height: 10px; border: 2px solid #ffffff;"></span>
                        <div class="fw-bold text-navy">{{ $h->action }}</div>
                        <span class="badge bg-secondary" style="font-size: 0.7rem;">{{ $h->status }}</span>
                        <p class="text-muted mt-1 mb-1" style="font-size: 0.85rem;">{{ $h->notes }}</p>
                        <div class="text-muted" style="font-size: 0.75rem;">
                            <i class="bi bi-person me-1"></i> {{ $h->user ? $h->user->name : 'Sistem' }} &bull; {{ $h->created_at->translatedFormat('d M, H:i') }}
                        </div>
                    </div>
                @empty
                    <div class="text-muted">Belum ada riwayat tercatat.</div>
                @endforelse
            </div>
        </div>

        <!-- Tanggapan & Diskusi -->
        <div class="card card-stat bg-white border">
            <h6 class="fw-bold text-navy mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-chat-left-dots text-primary"></i> Tanggapan Petugas
            </h6>

            @forelse($complaint->responses as $resp)
                <div class="p-2 rounded-3 bg-light border mb-2 small">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="fw-bold text-navy" style="font-size: 0.82rem;">{{ $resp->user->name }}</span>
                        <span class="badge bg-secondary" style="font-size: 0.65rem;">{{ ucfirst($resp->user->role) }}</span>
                    </div>
                    <p class="mb-1 text-secondary" style="font-size: 0.82rem;">{{ $resp->response }}</p>
                    @if($resp->attachment)
                        <div class="my-1">
                            <a href="{{ asset($resp->attachment) }}" target="_blank">
                                <img src="{{ asset($resp->attachment) }}" alt="Lampiran" class="img-fluid rounded border" style="max-height: 80px;">
                            </a>
                        </div>
                    @endif
                    <div class="text-end text-muted" style="font-size: 0.7rem;">{{ $resp->created_at->translatedFormat('d M Y, H:i') }}</div>
                </div>
            @empty
                <div class="text-muted small py-3 text-center">Belum ada pesan tanggapan dari petugas.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
