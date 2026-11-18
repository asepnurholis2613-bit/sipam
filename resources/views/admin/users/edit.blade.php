@extends('layouts.dashboard')

@section('title', 'Edit Pengguna - SIPAM')
@section('page_title', 'Edit Pengguna: ' . $user->name)
@section('page_subtitle', 'Perbarui data akun, hak akses role, atau ubah kata sandi')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pengguna
    </a>
</div>

<div class="card card-stat bg-white border max-w-700">
    <form action="{{ route('admin.users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-6">
                <label for="name" class="form-label fw-semibold text-navy">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" class="form-control form-control-sm @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label for="email" class="form-label fw-semibold text-navy">Alamat Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control form-control-sm @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label for="role" class="form-label fw-semibold text-navy">Role Akses <span class="text-danger">*</span></label>
                <select name="role" id="roleSelect" class="form-select form-select-sm @error('role') is-invalid @enderror" required onchange="toggleRoleFields()">
                    <option value="masyarakat" {{ old('role', $user->role) == 'masyarakat' ? 'selected' : '' }}>Masyarakat</option>
                    <option value="petugas" {{ old('role', $user->role) == 'petugas' ? 'selected' : '' }}>Petugas Instansi</option>
                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrator</option>
                </select>
                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6" id="deptField" style="display: {{ old('role', $user->role) == 'petugas' ? 'block' : 'none' }};">
                <label for="department_id" class="form-label fw-semibold text-navy">Instansi Terkait <span class="text-danger">*</span></label>
                <select name="department_id" id="department_id" class="form-select form-select-sm @error('department_id') is-invalid @enderror">
                    <option value="">-- Pilih Instansi --</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ old('department_id', $user->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->code }} - {{ $dept->name }}</option>
                    @endforeach
                </select>
                @error('department_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6" id="nikField" style="display: {{ old('role', $user->role) == 'masyarakat' ? 'block' : 'none' }};">
                <label for="nik" class="form-label fw-semibold text-navy">Nomor Induk Kependudukan (NIK)</label>
                <input type="text" class="form-control form-control-sm @error('nik') is-invalid @enderror" id="nik" name="nik" value="{{ old('nik', $user->nik) }}" maxlength="16">
                @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label for="phone" class="form-label fw-semibold text-navy">Nomor WhatsApp / Telepon</label>
                <input type="text" class="form-control form-control-sm @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label for="address" class="form-label fw-semibold text-navy">Alamat Lengkap</label>
                <textarea class="form-control form-control-sm @error('address') is-invalid @enderror" id="address" name="address" rows="2">{{ old('address', $user->address) }}</textarea>
                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label for="password" class="form-label fw-semibold text-navy">Kata Sandi Baru (Opsional)</label>
                <input type="password" class="form-control form-control-sm @error('password') is-invalid @enderror" id="password" name="password" placeholder="Kosongkan jika tidak diubah">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary btn-sm px-4 fw-semibold" style="background-color: var(--sipam-blue);">
                <i class="bi bi-check2 me-1"></i> Simpan Perubahan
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
</script>
@endpush
@endsection
