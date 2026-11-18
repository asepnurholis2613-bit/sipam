@extends('layouts.dashboard')

@section('title', 'Kirim Aspirasi Masyarakat - SIPAM')
@section('page_title', 'Kirim Aspirasi & Usulan Pembangunan')
@section('page_subtitle', 'Sampaikan ide, gagasan, atau aspirasi konstruktif untuk kemajuan daerah kita')

@section('content')
<div class="mb-3">
    <a href="{{ route('masyarakat.aspirations.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat Aspirasi
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-stat bg-white border p-4 p-md-5">
            <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                <div class="bg-info text-dark rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="bi bi-lightbulb fs-3"></i>
                </div>
                <div>
                    <h5 class="fw-bold text-navy mb-1">Formulir Aspirasi & Usulan</h5>
                    <p class="text-muted small mb-0">Aspirasi Anda akan ditinjau langsung oleh pemerintah daerah dan dinas terkait.</p>
                </div>
            </div>

            <form action="{{ route('masyarakat.aspirations.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <!-- Judul Aspirasi -->
                    <div class="col-12">
                        <label for="title" class="form-label fw-semibold text-navy">Judul Aspirasi / Usulan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" placeholder="Contoh: Usulan Penambahan Lampu PJU di Jalur Menuju Desa Sukamulya" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Kategori -->
                    <div class="col-md-6">
                        <label for="category_id" class="form-label fw-semibold text-navy">Kategori Bidang <span class="text-danger">*</span></label>
                        <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Bidang Kategori --</option>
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

                    <!-- Instansi Tujuan (Opsional) -->
                    <div class="col-md-6">
                        <label for="department_id" class="form-label fw-semibold text-navy">Instansi Tujuan <span class="text-muted fw-normal">(Opsional)</span></label>
                        <select name="department_id" id="department_id" class="form-select @error('department_id') is-invalid @enderror">
                            <option value="">-- Pemerintah Daerah / Umum --</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                    {{ $dept->code }} - {{ $dept->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('department_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Isi Aspirasi -->
                    <div class="col-12">
                        <label for="content" class="form-label fw-semibold text-navy">Isi Usulan & Aspirasi <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content" rows="5" placeholder="Tuliskan secara jelas usulan pembangunan, manfaat bagi masyarakat, serta rincian lokasi atau gagasan Anda..." required>{{ old('content') }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center">
                    <a href="{{ route('masyarakat.aspirations.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold shadow-sm" style="background-color: var(--sipam-blue); border: none;">
                        <i class="bi bi-send-plus-fill me-1"></i> Kirim Aspirasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
