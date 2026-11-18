@extends('layouts.dashboard')

@section('title', 'Kirim Pengaduan Baru - SIPAM')
@section('page_title', 'Kirim Pengaduan Masyarakat')
@section('page_subtitle', 'Sampaikan keluhan fasilitas publik atau permasalahan daerah dengan data yang lengkap dan akurat')

@section('content')
<div class="mb-3">
    <a href="{{ route('masyarakat.complaints.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat Pengaduan
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card card-stat bg-white border p-4 p-md-5">
            <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                <div class="bg-primary text-white rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="bi bi-pencil-square fs-3"></i>
                </div>
                <div>
                    <h5 class="fw-bold text-navy mb-1">Formulir Pengaduan Masyarakat</h5>
                    <p class="text-muted small mb-0">Nomor tiket otomatis akan diterbitkan setelah formulir ini berhasil dikirim.</p>
                </div>
            </div>

            <form action="{{ route('masyarakat.complaints.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <!-- Judul Pengaduan -->
                    <div class="col-12">
                        <label for="title" class="form-label fw-semibold text-navy">Judul Pengaduan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" placeholder="Contoh: Jalan berlubang di dekat jembatan membahayakan pengendara motor" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Kategori -->
                    <div class="col-md-6">
                        <label for="category_id" class="form-label fw-semibold text-navy">Kategori Pengaduan <span class="text-danger">*</span></label>
                        <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Kategori Masalah --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tanggal Kejadian -->
                    <div class="col-md-6">
                        <label for="incident_date" class="form-label fw-semibold text-navy">Tanggal Kejadian / Ditemukan <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('incident_date') is-invalid @enderror" id="incident_date" name="incident_date" value="{{ old('incident_date', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required>
                        @error('incident_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Lokasi Kejadian -->
                    <div class="col-12">
                        <label for="location" class="form-label fw-semibold text-navy">Lokasi Kejadian Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location" value="{{ old('location') }}" placeholder="Contoh: Jl. Raya Ahmad Yani No. 12 depan RSUD, RT 01/RW 03, Kel. Sukamaju" required>
                        @error('location')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Deskripsi Pengaduan -->
                    <div class="col-12">
                        <label for="description" class="form-label fw-semibold text-navy">Deskripsi Lengkap Kejadian <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" placeholder="Ceritakan kronologi, dampak terhadap masyarakat sekitar, dan harapan penanganan..." required>{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Upload Foto Bukti (Opsional) -->
                    <div class="col-12">
                        <label for="evidence_photo" class="form-label fw-semibold text-navy">
                            Foto Bukti Lapangan <span class="text-muted fw-normal">(Opsional)</span>
                        </label>
                        <input type="file" class="form-control @error('evidence_photo') is-invalid @enderror" id="evidence_photo" name="evidence_photo" accept="image/jpeg,image/png,image/jpg">
                        <div class="form-text text-muted small">
                            Format file yang didukung: JPG, PNG. Ukuran maksimal 4MB. Foto bukti mempermudah petugas dalam memverifikasi dan mempercepat tindakan lapangan.
                        </div>
                        @error('evidence_photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center">
                    <a href="{{ route('masyarakat.complaints.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold shadow-sm" style="background-color: var(--sipam-blue); border: none;">
                        <i class="bi bi-send-fill me-1"></i> Kirim Pengaduan Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
