@extends('layouts.dashboard')

@section('title', 'Kelola Data Instansi - SIPAM')
@section('page_title', 'Kelola Data Instansi Pemerintah Daerah')
@section('page_subtitle', 'Kelola Organisasi Perangkat Daerah (OPD) penanggung jawab penanganan pengaduan')

@section('content')
<div class="row g-4">
    <!-- Form Tambah Instansi -->
    <div class="col-lg-4">
        <div class="card card-stat bg-white border">
            <h6 class="fw-bold text-navy mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-plus-circle text-primary"></i> Tambah Instansi Baru
            </h6>
            <form action="{{ route('admin.departments.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-navy">Kode Singkatan Instansi <span class="text-danger">*</span></label>
                    <input type="text" name="code" class="form-control form-control-sm @error('code') is-invalid @enderror" placeholder="Contoh: DPUPR, DLH, DISHUB" value="{{ old('code') }}" required>
                    @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-navy">Nama Lengkap Instansi <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control form-control-sm @error('name') is-invalid @enderror" placeholder="Contoh: Dinas Pekerjaan Umum dan Penataan Ruang" value="{{ old('name') }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-navy">Nomor Telepon / Hotline</label>
                    <input type="text" name="phone" class="form-control form-control-sm" placeholder="(021) xxxxxxxx" value="{{ old('phone') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-navy">Email Resmi Instansi</label>
                    <input type="email" name="email" class="form-control form-control-sm" placeholder="dinas@daerah.go.id" value="{{ old('email') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-navy">Alamat Kantor Instansi</label>
                    <textarea name="address" class="form-control form-control-sm" rows="2" placeholder="Alamat kantor...">{{ old('address') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-navy">Deskripsi Tugas & Fungsi</label>
                    <textarea name="description" class="form-control form-control-sm" rows="2" placeholder="Penjelasan singkat ruang lingkup penanganan...">{{ old('description') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold" style="background-color: var(--sipam-blue);">
                    <i class="bi bi-save me-1"></i> Simpan Instansi
                </button>
            </form>
        </div>
    </div>

    <!-- Tabel Daftar Instansi -->
    <div class="col-lg-8">
        <div class="card card-stat bg-white border">
            <h6 class="fw-bold text-navy mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-building text-primary"></i> Daftar Instansi Terdaftar
            </h6>

            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kode & Nama Instansi</th>
                            <th>Kontak</th>
                            <th>Beban Tugas</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($departments as $dept)
                            <tr>
                                <td>
                                    <span class="badge bg-primary mb-1">{{ $dept->code }}</span>
                                    <div class="fw-bold text-navy">{{ $dept->name }}</div>
                                    <small class="text-muted d-block text-truncate" style="max-width: 250px;">{{ $dept->description ?? '-' }}</small>
                                </td>
                                <td>
                                    <small class="d-block"><i class="bi bi-telephone text-primary me-1"></i> {{ $dept->phone ?? '-' }}</small>
                                    <small class="text-muted d-block"><i class="bi bi-envelope me-1"></i> {{ $dept->email ?? '-' }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border d-block mb-1 text-start">
                                        <i class="bi bi-megaphone me-1"></i> {{ $dept->complaints_count }} Pengaduan
                                    </span>
                                    <span class="badge bg-light text-dark border d-block text-start">
                                        <i class="bi bi-person-badge me-1"></i> {{ $dept->users_count }} Petugas
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <!-- Edit Modal Trigger -->
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editDeptModal{{ $dept->id }}" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <!-- Delete Form -->
                                        <form action="{{ route('admin.departments.destroy', $dept) }}" method="POST" onsubmit="return confirm('Hapus data instansi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>

                                    <!-- Edit Modal -->
                                    <div class="modal fade" id="editDeptModal{{ $dept->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog text-start">
                                            <div class="modal-content">
                                                <form action="{{ route('admin.departments.update', $dept) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header">
                                                        <h5 class="modal-title fw-bold text-navy">Edit Instansi: {{ $dept->code }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label small fw-semibold text-navy">Kode Singkatan</label>
                                                            <input type="text" name="code" class="form-control form-control-sm" value="{{ $dept->code }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label small fw-semibold text-navy">Nama Lengkap Instansi</label>
                                                            <input type="text" name="name" class="form-control form-control-sm" value="{{ $dept->name }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label small fw-semibold text-navy">Telepon</label>
                                                            <input type="text" name="phone" class="form-control form-control-sm" value="{{ $dept->phone }}">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label small fw-semibold text-navy">Email</label>
                                                            <input type="email" name="email" class="form-control form-control-sm" value="{{ $dept->email }}">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label small fw-semibold text-navy">Alamat</label>
                                                            <textarea name="address" class="form-control form-control-sm" rows="2">{{ $dept->address }}</textarea>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label small fw-semibold text-navy">Deskripsi</label>
                                                            <textarea name="description" class="form-control form-control-sm" rows="2">{{ $dept->description }}</textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-primary btn-sm" style="background-color: var(--sipam-blue);">Simpan Perubahan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada data instansi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
