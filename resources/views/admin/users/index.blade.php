@extends('layouts.dashboard')

@section('title', 'Kelola Pengguna & Petugas - SIPAM')
@section('page_title', 'Kelola Pengguna & Petugas')
@section('page_subtitle', 'Manajemen akun Administrator, Petugas Instansi, dan Masyarakat terdaftar')

@section('content')
<div class="card card-stat bg-white border">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <!-- Filter & Search -->
        <form action="{{ route('admin.users.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <select name="role" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                <option value="">Semua Role</option>
                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="petugas" {{ request('role') == 'petugas' ? 'selected' : '' }}>Petugas</option>
                <option value="masyarakat" {{ request('role') == 'masyarakat' ? 'selected' : '' }}>Masyarakat</option>
            </select>

            <div class="input-group input-group-sm" style="width: 250px;">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama, email, NIK...">
                <button class="btn btn-primary" type="submit" style="background-color: var(--sipam-blue);">
                    <i class="bi bi-search"></i>
                </button>
            </div>

            @if(request('role') || request('search'))
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            @endif
        </form>

        <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm px-3 fw-semibold" style="background-color: var(--sipam-blue);">
            <i class="bi bi-person-plus-fill me-1"></i> Tambah Pengguna Baru
        </a>
    </div>

    <!-- Users Table -->
    <div class="table-responsive">
        <table class="table table-modern align-middle mb-0">
            <thead>
                <tr>
                    <th>Nama & Email</th>
                    <th>Role</th>
                    <th>Instansi / NIK</th>
                    <th>Kontak & Alamat</th>
                    <th>Terdaftar Pada</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                    <tr>
                        <td>
                            <div class="fw-bold text-navy">{{ $u->name }}</div>
                            <small class="text-muted">{{ $u->email }}</small>
                        </td>
                        <td>
                            @if($u->role === 'admin')
                                <span class="badge bg-danger">ADMINISTRATOR</span>
                            @elseif($u->role === 'petugas')
                                <span class="badge bg-warning text-dark">PETUGAS</span>
                            @else
                                <span class="badge bg-info text-dark">MASYARAKAT</span>
                            @endif
                        </td>
                        <td>
                            @if($u->role === 'petugas')
                                <span class="badge bg-light text-primary border">{{ $u->department ? $u->department->name : 'Semua Instansi' }}</span>
                            @elseif($u->role === 'masyarakat')
                                <small class="text-muted">NIK: {{ $u->nik ?? '-' }}</small>
                            @else
                                <span class="text-muted small">Pusat Sistem</span>
                            @endif
                        </td>
                        <td>
                            <small class="d-block">{{ $u->phone ?? '-' }}</small>
                            <small class="text-muted text-truncate d-block" style="max-width: 200px;">{{ $u->address ?? '-' }}</small>
                        </td>
                        <td>
                            <small class="text-muted">{{ $u->created_at->translatedFormat('d M Y') }}</small>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                @if($u->id !== auth()->id())
                                    <form action="{{ route('admin.users.destroy', $u) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Tidak ditemukan data pengguna.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $users->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
