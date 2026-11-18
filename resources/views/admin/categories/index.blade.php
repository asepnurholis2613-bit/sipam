@extends('layouts.dashboard')

@section('title', 'Kelola Kategori Pengaduan - SIPAM')
@section('page_title', 'Kelola Kategori Pengaduan')
@section('page_subtitle', 'Kelola klasifikasi bidang laporan pengaduan masyarakat')

@section('content')
<div class="row g-4">
    <!-- Form Tambah Kategori -->
    <div class="col-lg-4">
        <div class="card card-stat bg-white border">
            <h6 class="fw-bold text-navy mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-plus-circle text-primary"></i> Tambah Kategori Baru
            </h6>
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-navy">Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control form-control-sm @error('name') is-invalid @enderror" placeholder="Contoh: Lampu Penerangan Jalan (PJU)" value="{{ old('name') }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-navy">Instansi Terkait Default</label>
                    <select name="department_id" class="form-select form-select-sm">
                        <option value="">-- Tanpa Instansi Default --</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                {{ $dept->code }} - {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-navy">Deskripsi Kategori</label>
                    <textarea name="description" class="form-control form-control-sm" rows="3" placeholder="Penjelasan cakupan pengaduan...">{{ old('description') }}</textarea>
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" name="is_active" class="form-check-input" id="isActiveCheck" value="1" checked>
                    <label class="form-check-label small" for="isActiveCheck">Status Aktif (Dapat dipilih masyarakat)</label>
                </div>

                <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold" style="background-color: var(--sipam-blue);">
                    <i class="bi bi-save me-1"></i> Simpan Kategori
                </button>
            </form>
        </div>
    </div>

    <!-- Tabel Daftar Kategori -->
    <div class="col-lg-8">
        <div class="card card-stat bg-white border">
            <h6 class="fw-bold text-navy mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-tags text-primary"></i> Daftar Kategori Pengaduan
            </h6>

            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kategori & Slug</th>
                            <th>Instansi Default</th>
                            <th>Status & Pengaduan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $cat)
                            <tr>
                                <td>
                                    <div class="fw-bold text-navy">{{ $cat->name }}</div>
                                    <small class="text-muted d-block font-monospace" style="font-size: 0.75rem;">{{ $cat->slug }}</small>
                                    <small class="text-muted text-truncate d-block" style="max-width: 250px;">{{ $cat->description ?? '-' }}</small>
                                </td>
                                <td>
                                    @if($cat->department)
                                        <span class="badge bg-light text-primary border">{{ $cat->department->code }}</span>
                                        <small class="d-block text-muted text-truncate" style="max-width: 180px;">{{ $cat->department->name }}</small>
                                    @else
                                        <span class="text-muted small">Fleksibel / Verifikasi Manual</span>
                                    @endif
                                </td>
                                <td>
                                    @if($cat->is_active)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle d-block mb-1 text-center">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary d-block mb-1 text-center">Nonaktif</span>
                                    @endif
                                    <small class="text-muted d-block text-center">{{ $cat->complaints_count }} Pengaduan</small>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <!-- Edit Modal Trigger -->
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editCatModal{{ $cat->id }}" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <!-- Delete Form -->
                                        <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>

                                    <!-- Edit Modal -->
                                    <div class="modal fade" id="editCatModal{{ $cat->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog text-start">
                                            <div class="modal-content">
                                                <form action="{{ route('admin.categories.update', $cat) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header">
                                                        <h5 class="modal-title fw-bold text-navy">Edit Kategori: {{ $cat->name }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label small fw-semibold text-navy">Nama Kategori</label>
                                                            <input type="text" name="name" class="form-control form-control-sm" value="{{ $cat->name }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label small fw-semibold text-navy">Instansi Default</label>
                                                            <select name="department_id" class="form-select form-select-sm">
                                                                <option value="">-- Tanpa Instansi Default --</option>
                                                                @foreach($departments as $dept)
                                                                    <option value="{{ $dept->id }}" {{ $cat->department_id == $dept->id ? 'selected' : '' }}>
                                                                        {{ $dept->code }} - {{ $dept->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label small fw-semibold text-navy">Deskripsi</label>
                                                            <textarea name="description" class="form-control form-control-sm" rows="3">{{ $cat->description }}</textarea>
                                                        </div>
                                                        <div class="mb-3 form-check">
                                                            <input type="checkbox" name="is_active" class="form-check-input" id="editActive{{ $cat->id }}" value="1" {{ $cat->is_active ? 'checked' : '' }}>
                                                            <label class="form-check-label small" for="editActive{{ $cat->id }}">Status Aktif</label>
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
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada kategori pengaduan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
