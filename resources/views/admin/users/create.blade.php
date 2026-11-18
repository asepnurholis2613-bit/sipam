@extends('layouts.dashboard')

@section('title', 'Tambah Pengguna Baru - SIPAM')
@section('page_title', 'Tambah Pengguna Baru')
@section('page_subtitle', 'Buat akun Admin, Petugas Instansi, atau Masyarakat')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pengguna
    </a>
</div>

<div class="card card-stat bg-white border max-w-700">
    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label for="name" class="form-label fw-semibold text-navy">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" class="form-control form-control-sm @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label for="email" class="form-label fw-semibold text-navy">Alamat Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control form-control-sm @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label for="role" class="form-label fw-semibold text-navy">Role Akses <span class="text-danger">*</span></label>
                <select name="role" id="roleSelect" class="form-select form-select-sm @error('role') is-invalid @enderror" required onchange="toggleRoleFields()">
                    <option value="masyarakat" {{ old('role') == 'masyarakat' ? 'selected' : '' }}>Masyarakat</option>
                    <option value="petugas" {{ old('role') == 'petugas' ? 'selected' : '' }}>Petugas Instansi</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrator</option>
                </select>
                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6" id="deptField" style="display: none;">
                <label for="department_id" class="form-label fw-semibold text-navy">Instansi Terkait <span class="text-danger">*</span></label>
                <select name="department_id" id="department_id" class="form-select form-select-sm @error('department_id') is-invalid @enderror">
                    <option value="">-- Pilih Instansi --</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->code }} - {{ $dept->name }}</option>
                    @endforeach
                </select>
                @error('department_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6" id="nikField">
                <label for="nik" class="form-label fw-semibold text-navy">Nomor Induk Kependudukan (NIK)</label>
                <input type="text" class="form-control form-control-sm @error('nik') is-invalid @enderror" id="nik" name="nik" value="{{ old('nik') }}" maxlength="16" placeholder="16 digit">
                @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label for="phone" class="form-label fw-semibold text-navy">Nomor WhatsApp / Telepon</label>
                <input type="text" class="form-control form-control-sm @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}">
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label for="address" class="form-label fw-semibold text-navy">Alamat Lengkap</label>
                <textarea class="form-control form-control-sm @error('address') is-invalid @enderror" id="address" name="address" rows="2">{{ old('address') }}</textarea>
                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label for="password" class="form-label fw-semibold text-navy">Kata Sandi Akun <span class="text-danger">*</span></label>
                <input type="password" class="form-control form-control-sm @error('password') is-invalid @enderror" id="password" name="password" placeholder="Minimal 6 karakter" required>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary btn-sm px-4 fw-semibold" style="background-color: var(--sipam-blue);">
                <i class="bi bi-save me-1"></i> Simpan Pengguna Baru
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function toggleRoleFields() {
        const role = document.getElementById('roleSelect').value;
        const deptField = document.getElementById('deptField');
        const nikField = document.getElementById('nikField');

        if (role === 'petugas') {
            deptField.style.display = 'block';
            nikField.style.display = 'none';
        } else if (role === 'masyarakat') {
            deptField.style.display = 'none';
            nikField.style.display = 'block';
        } else {
            deptField.style.display = 'none';
            nikField.style.display = 'none';
        }
    }
    document.addEventListener('DOMContentLoaded', toggleRoleFields);
</script>
@endpush
@endsection
