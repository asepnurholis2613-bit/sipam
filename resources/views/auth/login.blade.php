@extends('layouts.app')

@section('title', 'Masuk ke Akun SIPAM')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="card card-modern bg-white p-4 p-md-5 border">
                <div class="text-center mb-4">
                    <div class="bg-navy text-white rounded-3 p-2 d-inline-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px;">
                        <i class="bi bi-shield-lock fs-3"></i>
                    </div>
                    <h3 class="fw-bold text-navy mb-1">Masuk SIPAM</h3>
                    <p class="text-muted small">Silakan masukkan akun Anda untuk mengakses sistem.</p>
                </div>

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold text-navy">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                        </div>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold text-navy">Kata Sandi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="••••••••" required>
                        </div>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label small text-muted" for="remember">
                                Ingat Saya
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold shadow-sm mb-3" style="background-color: var(--sipam-blue); border: none;">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
                    </button>
                </form>

                <div class="text-center small text-muted mb-4">
                    Belum punya akun masyarakat? <a href="{{ route('register') }}" class="text-primary fw-semibold text-decoration-none">Daftar Akun Baru</a>
                </div>

                <!-- Quick Demo Login Card for Lecturer / Testing -->
                <div class="p-3 bg-light rounded-3 border">
                    <div class="fw-bold small text-navy mb-2 d-flex align-items-center gap-1">
                        <i class="bi bi-key-fill text-warning"></i> Akun Demo Cepat (Klik untuk Isi):
                    </div>
                    <div class="d-flex flex-column gap-2">
                        <button type="button" class="btn btn-outline-danger btn-sm text-start d-flex justify-content-between align-items-center" onclick="fillLogin('admin@sipam.go.id', 'password')">
                            <span><i class="bi bi-shield-fill-check me-1"></i> <strong>Admin</strong>: admin@sipam.go.id</span>
                            <span class="badge bg-danger">Isi Akun</span>
                        </button>
                        <button type="button" class="btn btn-outline-warning text-dark btn-sm text-start d-flex justify-content-between align-items-center" onclick="fillLogin('petugas@sipam.go.id', 'password')">
                            <span><i class="bi bi-person-badge-fill me-1"></i> <strong>Petugas</strong>: petugas@sipam.go.id</span>
                            <span class="badge bg-warning text-dark">Isi Akun</span>
                        </button>
                        <button type="button" class="btn btn-outline-info text-dark btn-sm text-start d-flex justify-content-between align-items-center" onclick="fillLogin('masyarakat@sipam.go.id', 'password')">
                            <span><i class="bi bi-people-fill me-1"></i> <strong>Masyarakat</strong>: masyarakat@sipam.go.id</span>
                            <span class="badge bg-info text-dark">Isi Akun</span>
                        </button>
                    </div>
                    <div class="form-text text-muted mt-2 small">Password seluruh akun demo: <code>password</code></div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function fillLogin(email, pass) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = pass;
    }
</script>
@endpush
@endsection
