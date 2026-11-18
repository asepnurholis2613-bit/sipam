@extends('layouts.dashboard')

@section('title', 'Tindak Lanjut Pengaduan ' . $complaint->ticket_number . ' - SIPAM')
@section('page_title', 'Tindak Lanjut: ' . $complaint->ticket_number)
@section('page_subtitle', 'Detail laporan, pembaruan status pengerjaan, dan pengiriman bukti penyelesaian')

@section('content')
<div class="mb-3">
    <a href="{{ route('petugas.complaints.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pengaduan
    </a>
</div>

<div class="row g-4">
    <!-- Kolom Kiri: Detail Laporan & Form Update Status -->
    <div class="col-lg-8">
        <!-- Detail Pengaduan -->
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
                            <span class="text-muted small d-block mb-1">Informasi Pelapor:</span>
                            <div class="fw-bold text-navy">{{ $complaint->user ? $complaint->user->name : 'Anonim' }}</div>
                            <div class="small text-muted"><i class="bi bi-whatsapp text-success me-1"></i> {{ $complaint->user && $complaint->user->phone ? $complaint->user->phone : '-' }}</div>
                            <div class="small text-muted"><i class="bi bi-geo me-1"></i> {{ $complaint->user && $complaint->user->address ? $complaint->user->address : '-' }}</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <span class="text-muted small d-block mb-1">Lokasi & Kategori:</span>
                            <div class="small mb-1"><strong>Kategori:</strong> <span class="badge bg-white text-dark border">{{ $complaint->category ? $complaint->category->name : '-' }}</span></div>
                            <div class="small mb-1"><strong>Tanggal Kejadian:</strong> {{ $complaint->incident_date ? $complaint->incident_date->translatedFormat('d F Y') : '-' }}</div>
                            <div class="small text-danger"><strong>Lokasi:</strong> {{ $complaint->location }}</div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-navy">Deskripsi Kejadian / Keluhan:</label>
                    <div class="p-3 bg-light rounded-3 border text-secondary" style="line-height: 1.8;">
                        {{ $complaint->description }}
                    </div>
                </div>

                @if($complaint->evidence_photo)
                    <div class="mb-3">
                        <label class="form-label fw-bold text-navy"><i class="bi bi-image text-primary me-1"></i> Foto Bukti Awal dari Pelapor:</label>
                        <div>
                            <a href="{{ asset($complaint->evidence_photo) }}" target="_blank">
                                <img src="{{ asset($complaint->evidence_photo) }}" alt="Bukti Pelapor" class="img-fluid rounded-3 border shadow-sm" style="max-height: 280px; object-fit: cover;">
                            </a>
                        </div>
                    </div>
                @endif

                @if($complaint->status === 'Selesai' && $complaint->resolution_notes)
                    <div class="alert alert-success p-3 rounded-3 mt-4 border-success">
                        <h6 class="fw-bold text-success mb-2 d-flex align-items-center gap-1">
                            <i class="bi bi-check-circle-fill fs-5"></i> Keterangan Penyelesaian Tuntas:
                        </h6>
                        <p class="mb-2 text-dark">{{ $complaint->resolution_notes }}</p>
                        <small class="text-muted d-block">
                            Diselesaikan pada: {{ $complaint->resolved_at ? $complaint->resolved_at->translatedFormat('d F Y, H:i') . ' WIB' : '-' }}
                        </small>

                        @if($complaint->resolution_photo)
                            <div class="mt-3">
                                <div class="fw-semibold small text-success mb-1">Foto Bukti Hasil Pengerjaan:</div>
                                <a href="{{ asset($complaint->resolution_photo) }}" target="_blank">
                                    <img src="{{ asset($complaint->resolution_photo) }}" alt="Bukti Pengerjaan" class="img-fluid rounded-3 border shadow-sm" style="max-height: 240px;">
                                </a>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Form Pembaruan Status & Tindak Lanjut Petugas -->
        <div class="card card-stat bg-white border mb-4">
            <h5 class="fw-bold text-navy mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-sliders text-primary"></i> Pembaruan Status & Tindak Lanjut Pengerjaan
            </h5>

            <form action="{{ route('petugas.complaints.update-status', $complaint) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="statusSelect" class="form-label small fw-semibold text-navy">Pilih Status Penanganan <span class="text-danger">*</span></label>
                        <select name="status" id="statusSelect" class="form-select form-select-sm" required onchange="toggleResolutionFields()">
                            <option value="Diproses" {{ $complaint->status == 'Diproses' ? 'selected' : '' }}>Diproses (Sedang dalam penanganan teknis)</option>
                            <option value="Menunggu Informasi" {{ $complaint->status == 'Menunggu Informasi' ? 'selected' : '' }}>Menunggu Informasi (Perlu info tambahan pelapor)</option>
                            <option value="Selesai" {{ $complaint->status == 'Selesai' ? 'selected' : '' }}>Selesai (Penanganan lapangan telah rampung)</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold text-navy">
                            Keterangan Tindak Lanjut Petugas <span class="text-danger">*</span>
                        </label>
                        <textarea name="notes" rows="3" class="form-control form-control-sm" placeholder="Wajib diisi: Jelaskan progres, tindakan yang telah diambil, atau kendala lapangan..." required></textarea>
                        <div class="form-text text-muted small">Catatan ini akan otomatis masuk ke dalam riwayat perkembangan yang dapat dipantau oleh pelapor dan admin.</div>
                    </div>

                    <!-- Input Khusus jika Status = Selesai -->
                    <div id="resolutionFields" style="display: {{ $complaint->status == 'Selesai' ? 'block' : 'none' }};" class="col-12 bg-light p-3 rounded-3 border">
                        <div class="fw-bold text-success mb-2 d-flex align-items-center gap-1">
                            <i class="bi bi-check-circle-fill"></i> Data Penyelesaian Pengaduan
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-navy">Keterangan Penyelesaian Tuntas <span class="text-danger">*</span></label>
                            <textarea name="resolution_notes" id="resolution_notes" rows="3" class="form-control form-control-sm" placeholder="Wajib diisi jika status Selesai: Jelaskan perbaikan yang telah tuntas dilakukan...">{{ old('resolution_notes', $complaint->resolution_notes) }}</textarea>
                            <div class="form-text text-muted small">Pengaduan tidak dapat dinyatakan selesai tanpa mengisi keterangan penyelesaian ini.</div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label small fw-semibold text-navy">Upload Foto Bukti Hasil Pengerjaan (Opsional)</label>
                            <input type="file" name="resolution_photo" class="form-control form-control-sm" accept="image/*">
                            <div class="form-text text-muted small">Format gambar JPG/PNG, ukuran maksimal 3MB.</div>
                        </div>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary px-4 fw-semibold" style="background-color: var(--sipam-blue);">
                            <i class="bi bi-check2-circle me-1"></i> Simpan & Perbarui Status
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Form Kirim Pesan Tanggapan / Komentar kepada Pelapor -->
        <div class="card card-stat bg-white border">
            <h5 class="fw-bold text-navy mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-chat-left-dots text-primary"></i> Kirim Pesan Tanggapan kepada Pelapor
            </h5>
            <form action="{{ route('petugas.complaints.add-response', $complaint) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-navy">Isi Pesan Tanggapan <span class="text-danger">*</span></label>
                    <textarea name="response" rows="3" class="form-control form-control-sm" placeholder="Tuliskan respon atau pertanyaan langsung untuk pelapor..." required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-navy">Lampiran Foto (Opsional)</label>
                    <input type="file" name="attachment" class="form-control form-control-sm" accept="image/*">
                </div>

                <button type="submit" class="btn btn-outline-primary btn-sm px-4 fw-semibold">
                    <i class="bi bi-send me-1"></i> Kirim Pesan Tanggapan
                </button>
            </form>
        </div>
    </div>

    <!-- Kolom Kanan: Timeline Riwayat & Tanggapan Sebelumnya -->
    <div class="col-lg-4">
        <!-- Timeline Perkembangan -->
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

        <!-- Tanggapan & Diskusi -->
        <div class="card card-stat bg-white border">
            <h6 class="fw-bold text-navy mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-chat-quote text-primary"></i> Percakapan Tanggapan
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

@push('scripts')
<script>
    function toggleResolutionFields() {
        const status = document.getElementById('statusSelect').value;
        const resDiv = document.getElementById('resolutionFields');
        const resNotes = document.getElementById('resolution_notes');

        if (status === 'Selesai') {
            resDiv.style.display = 'block';
            resNotes.required = true;
        } else {
            resDiv.style.display = 'none';
            resNotes.required = false;
        }
    }
</script>
@endpush
@endsection
