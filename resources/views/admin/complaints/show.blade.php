@extends('layouts.dashboard')

@section('title', 'Detail Pengaduan ' . $complaint->ticket_number . ' - SIPAM')
@section('page_title', 'Detail Pengaduan: ' . $complaint->ticket_number)
@section('page_subtitle', 'Tinjau laporan, verifikasi, dan tentukan petugas instansi penanggung jawab')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.complaints.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pengaduan
    </a>
</div>

<div class="row g-4">
    <!-- Kolom Kiri: Detail Laporan, Foto & Aksi Admin -->
    <div class="col-lg-8">
        <!-- Card Detail Pengaduan -->
        <div class="card card-stat bg-white border mb-4">
            @php $badge = $complaint->getStatusBadge(); @endphp
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 pb-3 border-bottom">
                <div>
                    <span class="badge bg-secondary mb-1">Tiket Pengaduan</span>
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
                            <span class="text-muted small d-block mb-1">Data Pelapor:</span>
                            <div class="fw-bold text-navy">{{ $complaint->user ? $complaint->user->name : 'Anonim' }}</div>
                            <div class="small text-muted">NIK: {{ $complaint->user && $complaint->user->nik ? $complaint->user->nik : '-' }}</div>
                            <div class="small text-muted"><i class="bi bi-whatsapp text-success me-1"></i> {{ $complaint->user && $complaint->user->phone ? $complaint->user->phone : '-' }}</div>
                            <div class="small text-muted"><i class="bi bi-geo me-1"></i> {{ $complaint->user && $complaint->user->address ? $complaint->user->address : '-' }}</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <span class="text-muted small d-block mb-1">Informasi Kejadian:</span>
                            <div class="small mb-1"><strong>Kategori:</strong> <span class="badge bg-white text-dark border">{{ $complaint->category ? $complaint->category->name : '-' }}</span></div>
                            <div class="small mb-1"><strong>Tanggal Kejadian:</strong> {{ $complaint->incident_date ? $complaint->incident_date->translatedFormat('d F Y') : '-' }}</div>
                            <div class="small mb-1"><strong>Diajukan Pada:</strong> {{ $complaint->created_at->translatedFormat('d M Y, H:i') }} WIB</div>
                            <div class="small"><strong>Lokasi Kejadian:</strong> <span class="text-danger">{{ $complaint->location }}</span></div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-navy">Deskripsi Lengkap Pengaduan:</label>
                    <div class="p-3 bg-light rounded-3 border text-secondary" style="line-height: 1.8;">
                        {{ $complaint->description }}
                    </div>
                </div>

                @if($complaint->evidence_photo)
                    <div class="mb-3">
                        <label class="form-label fw-bold text-navy"><i class="bi bi-image text-primary me-1"></i> Foto Bukti Laporan Masyarakat:</label>
                        <div>
                            <a href="{{ asset($complaint->evidence_photo) }}" target="_blank">
                                <img src="{{ asset($complaint->evidence_photo) }}" alt="Foto Bukti" class="img-fluid rounded-3 border shadow-sm" style="max-height: 300px; object-fit: cover;">
                            </a>
                        </div>
                    </div>
                @endif

                @if($complaint->status === 'Selesai' && $complaint->resolution_notes)
                    <div class="alert alert-success p-3 rounded-3 mt-4 border-success">
                        <h6 class="fw-bold text-success mb-2 d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill fs-5"></i> Keterangan Penyelesaian Tuntas:
                        </h6>
                        <p class="mb-2 text-dark">{{ $complaint->resolution_notes }}</p>
                        <small class="text-muted d-block">
                            Diselesaikan pada: {{ $complaint->resolved_at ? $complaint->resolved_at->translatedFormat('d F Y, H:i') . ' WIB' : '-' }}
                        </small>

                        @if($complaint->resolution_photo)
                            <div class="mt-3">
                                <div class="fw-semibold small text-success mb-1">Bukti Foto Hasil Penanganan:</div>
                                <a href="{{ asset($complaint->resolution_photo) }}" target="_blank">
                                    <img src="{{ asset($complaint->resolution_photo) }}" alt="Bukti Selesai" class="img-fluid rounded-3 border shadow-sm" style="max-height: 250px;">
                                </a>
                            </div>
                        @endif
                    </div>
                @endif

                @if($complaint->status === 'Ditolak' && $complaint->rejection_reason)
                    <div class="alert alert-danger p-3 rounded-3 mt-4">
                        <h6 class="fw-bold text-danger mb-1"><i class="bi bi-x-circle-fill me-1"></i> Alasan Penolakan Pengaduan:</h6>
                        <p class="mb-0 text-dark">{{ $complaint->rejection_reason }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Card Tindakan Verifikasi & Penugasan (Khusus Admin) -->
        <div class="card card-stat bg-white border">
            <h5 class="fw-bold text-navy mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-sliders text-primary"></i> Tindakan Pengelolaan Admin
            </h5>

            <div class="accordion" id="accordionAdminActions">
                <!-- 1. Verifikasi & Alokasikan ke Petugas -->
                <div class="accordion-item border rounded-3 mb-3 overflow-hidden">
                    <h2 class="accordion-header" id="headingVerify">
                        <button class="accordion-button fw-bold text-primary bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#collapseVerify" aria-expanded="true">
                            <i class="bi bi-check-circle me-2"></i> Verifikasi & Tentukan Petugas Penanganan
                        </button>
                    </h2>
                    <div id="collapseVerify" class="accordion-collapse collapse show" data-bs-parent="#accordionAdminActions">
                        <div class="accordion-body">
                            <form action="{{ route('admin.complaints.verify', $complaint) }}" method="POST">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold text-navy">Pilih Instansi Penanggung Jawab <span class="text-danger">*</span></label>
                                        <select name="department_id" class="form-select form-select-sm" required>
                                            <option value="">-- Pilih Instansi Terkait --</option>
                                            @foreach($departments as $dept)
                                                <option value="{{ $dept->id }}" {{ ($complaint->department_id == $dept->id) ? 'selected' : '' }}>
                                                    {{ $dept->code }} - {{ $dept->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold text-navy">Pilih Petugas Penanganan <span class="text-danger">*</span></label>
                                        <select name="assigned_to" class="form-select form-select-sm" required>
                                            <option value="">-- Pilih Petugas Teknis --</option>
                                            @foreach($officers as $officer)
                                                <option value="{{ $officer->id }}" {{ ($complaint->assigned_to == $officer->id) ? 'selected' : '' }}>
                                                    {{ $officer->name }} ({{ $officer->department ? $officer->department->code : 'Umum' }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label small fw-semibold text-navy">Catatan Verifikasi & Arahan Tindak Lanjut <span class="text-danger">*</span></label>
                                        <textarea name="notes" rows="2" class="form-control form-control-sm" placeholder="Contoh: Laporan terverifikasi valid. Ditugaskan untuk segera melakukan peninjauan lapangan dan perbaikan." required>Pengaduan telah diverifikasi valid oleh admin dan dialokasikan untuk penanganan teknis.</textarea>
                                    </div>

                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary btn-sm px-4 fw-semibold" style="background-color: var(--sipam-blue);">
                                            <i class="bi bi-send-check me-1"></i> Simpan & Verifikasi Pengaduan
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- 2. Minta Informasi Tambahan -->
                <div class="accordion-item border rounded-3 mb-3 overflow-hidden">
                    <h2 class="accordion-header" id="headingInfo">
                        <button class="accordion-button collapsed fw-bold text-info bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#collapseInfo">
                            <i class="bi bi-info-circle me-2"></i> Minta Informasi Tambahan dari Pelapor
                        </button>
                    </h2>
                    <div id="collapseInfo" class="accordion-collapse collapse" data-bs-parent="#accordionAdminActions">
                        <div class="accordion-body">
                            <form action="{{ route('admin.complaints.request-info', $complaint) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-navy">Keterangan Informasi yang Dibutuhkan <span class="text-danger">*</span></label>
                                    <textarea name="notes" rows="2" class="form-control form-control-sm" placeholder="Jelaskan data atau keterangan tambahan yang diperlukan dari pelapor..." required></textarea>
                                </div>
                                <button type="submit" class="btn btn-info btn-sm px-4 fw-semibold text-dark">
                                    <i class="bi bi-question-circle me-1"></i> Ubah Status ke Menunggu Informasi
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- 3. Tolak Pengaduan -->
                <div class="accordion-item border rounded-3 overflow-hidden">
                    <h2 class="accordion-header" id="headingReject">
                        <button class="accordion-button collapsed fw-bold text-danger bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#collapseReject">
                            <i class="bi bi-x-circle me-2"></i> Tolak Pengaduan
                        </button>
                    </h2>
                    <div id="collapseReject" class="accordion-collapse collapse" data-bs-parent="#accordionAdminActions">
                        <div class="accordion-body">
                            <form action="{{ route('admin.complaints.reject', $complaint) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-danger">Alasan Penolakan Pengaduan <span class="text-danger">*</span></label>
                                    <textarea name="rejection_reason" rows="2" class="form-control form-control-sm" placeholder="Jelaskan alasan mengapa pengaduan ini tidak dapat diproses (contoh: bukan wewenang Pemda, data fiktif, dll)..." required></textarea>
                                </div>
                                <button type="submit" class="btn btn-danger btn-sm px-4 fw-semibold" onclick="return confirm('Apakah Anda yakin ingin menolak pengaduan ini?')">
                                    <i class="bi bi-slash-circle me-1"></i> Konfirmasi Penolakan Pengaduan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Timeline Riwayat & Tanggapan -->
    <div class="col-lg-4">
        <!-- Timeline Riwayat -->
        <div class="card card-stat bg-white border mb-4">
            <h6 class="fw-bold text-navy mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-clock-history text-primary"></i> Riwayat Perkembangan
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

        <!-- Tanggapan Percakapan -->
        <div class="card card-stat bg-white border">
            <h6 class="fw-bold text-navy mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-chat-left-dots text-primary"></i> Tanggapan Petugas & Pelapor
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
                <div class="text-muted small py-3 text-center">Belum ada pesan tanggapan.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
