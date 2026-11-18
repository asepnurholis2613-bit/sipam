@extends('layouts.dashboard')

@section('title', 'Pengaturan Profil - SIPAM')
@section('page_title', 'Profil Pengguna')
@section('page_subtitle', 'Kelola informasi identitas akun dan kata sandi Anda')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card card-stat bg-white border">
            <h5 class="fw-bold text-navy mb-4 d-flex align-items-center gap-2">
                <i class="bi bi-person-gear text-primary"></i> Data Identitas Pengguna
            </h5>

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold text-navy">Nama Lengkap</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold text-navy">Alamat Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @if($user->role === 'masyarakat')
                        <div class="col-md-6">
                            <label for="nik" class="form-label fw-semibold text-navy">Nomor Induk Kependudukan (NIK)</label>
                            <input type="text" class="form-control @error('nik') is-invalid @enderror" id="nik" name="nik" value="{{ old('nik', $user->nik) }}" maxlength="16" required>
                            @error('nik')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif

                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-semibold text-navy">Nomor WhatsApp / HP</label>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="address" class="form-label fw-semibold text-navy">Alamat Lengkap</label>
                        <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="2">{{ old('address', $user->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr class="my-4">

                <h6 class="fw-bold text-navy mb-3 d-flex align-items-center gap-2">
                    <i class="bi bi-shield-lock text-primary"></i> Ganti Kata Sandi (Opsional)
                </h6>
                <div class="text-muted small mb-3">Kosongkan jika Anda tidak ingin mengubah kata sandi.</div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="current_password" class="form-label fw-semibold text-navy">Kata Sandi Saat Ini</label>
                        <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" placeholder="••••••••">
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="password" class="form-label fw-semibold text-navy">Kata Sandi Baru</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Minimal 6 karakter">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="password_confirmation" class="form-label fw-semibold text-navy">Konfirmasi Sandi Baru</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Ulangi sandi baru">
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary px-4 fw-semibold" style="background-color: var(--sipam-blue);">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan Profil
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card card-stat bg-white border">
            <h6 class="fw-bold text-navy mb-3">Ringkasan Akun</h6>
            <div class="text-center py-3">
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary mx-auto d-flex align-items-center justify-content-center fw-bold fs-2 mb-3" style="width: 80px; height: 80px;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h5 class="fw-bold text-navy mb-1">{{ $user->name }}</h5>
                <div class="text-muted small mb-2">{{ $user->email }}</div>
                <span class="badge bg-primary text-uppercase px-3 py-1">{{ $user->role }}</span>
            </div>

            @if($user->department)
                <div class="mt-3 pt-3 border-top small">
                    <div class="text-muted">Instansi Dinas:</div>
                    <div class="fw-semibold text-navy">{{ $user->department->name }} ({{ $user->department->code }})</div>
                </div>
            @endif

            <div class="mt-3 pt-3 border-top small text-muted">
                <div>Terdaftar sejak: {{ $user->created_at->translatedFormat('d F Y') }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
