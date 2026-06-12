@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-0">Kelola Pengguna</h2>
                    <p class="text-muted mb-0">Manajemen data pengguna sistem</p>
                </div>
                <div>
                    <a href="{{ route('users.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Tambah User Baru
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Pengguna</p>
                            <h3 class="fw-bold mb-0">{{ $totalUsers }}</h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded">
                            <i class="bi bi-people fs-2 text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Admin</p>
                            <h3 class="fw-bold mb-0">{{ $totalAdmin }}</h3>
                        </div>
                        <div class="bg-danger bg-opacity-10 p-3 rounded">
                            <i class="bi bi-shield-check fs-2 text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Kepala Bidang</p>
                            <h3 class="fw-bold mb-0">{{ $totalKabid }}</h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded">
                            <i class="bi bi-person-badge fs-2 text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Staff</p>
                            <h3 class="fw-bold mb-0">{{ $totalStaff }}</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <i class="bi bi-person fs-2 text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('users.index') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small text-muted">Cari User</label>
                    <input type="text" name="search" class="form-control"
                           placeholder="Nama, NIP, Email..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-muted">Role</label>
                    <select name="role" class="form-select">
                        <option value="">Semua Role</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="kabid" {{ request('role') == 'kabid' ? 'selected' : '' }}>Kepala Bidang</option>
                        <option value="staff" {{ request('role') == 'staff' ? 'selected' : '' }}>Staff</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-muted">Bidang</label>
                    <select name="bidang" class="form-select">
                        <option value="">Semua Bidang</option>
                        <option value="PTR" {{ request('bidang') == 'PTR' ? 'selected' : '' }}>PTR</option>
                        <option value="BM" {{ request('bidang') == 'BM' ? 'selected' : '' }}>BM</option>
                        <option value="CK" {{ request('bidang') == 'CK' ? 'selected' : '' }}>CK</option>
                        <option value="SDA" {{ request('bidang') == 'SDA' ? 'selected' : '' }}>SDA</option>
                        <option value="UMUM" {{ request('bidang') == 'UMUM' ? 'selected' : '' }}>UMUM</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-muted">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label small text-muted">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="bi bi-search me-1"></i>Filter
                        </button>
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-clockwise"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="mb-0 fw-bold">Daftar Pengguna</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Foto</th>
                            <th>Nama & NIP</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Bidang</th>
                            <th>Jabatan</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr>
                            <td class="ps-4">
                                @if($user->foto && file_exists(public_path('storage/foto_user/' . $user->foto)))
                                    <img src="{{ asset('storage/foto_user/' . $user->foto) }}"
                                         class="rounded-circle"
                                         width="45"
                                         height="45"
                                         style="object-fit: cover;">
                                @else
                                    <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center"
                                         style="width: 45px; height: 45px;">
                                        <span class="fw-bold text-primary">{{ $user->initials }}</span>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $user->nama }}</div>
                                <small class="text-muted">NIP: {{ $user->nip }}</small>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if($user->role == 'admin')
                                    <span class="badge bg-danger">Admin</span>
                                @elseif($user->role == 'kabid')
                                    <span class="badge bg-warning">Kepala Bidang</span>
                                @else
                                    <span class="badge bg-success">Staff</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge
                                    @if($user->bidang == 'PTR') bg-primary
                                    @elseif($user->bidang == 'BM') bg-warning
                                    @elseif($user->bidang == 'CK') bg-success
                                    @elseif($user->bidang == 'SDA') bg-info
                                    @else bg-secondary
                                    @endif">
                                    {{ $user->bidang }}
                                </span>
                            </td>
                            <td>{{ Str::limit($user->jabatan, 30) }}</td>
                            <td>
                                @if($user->status == 'aktif')
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('users.show', $user->id) }}"
                                       class="btn btn-outline-primary"
                                       title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('users.edit', $user->id) }}"
                                       class="btn btn-outline-warning"
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    @if($user->id != auth()->id())
                                    <button type="button"
                                            class="btn btn-outline-danger"
                                            onclick="confirmDelete({{ $user->id }}, '{{ addslashes($user->nama) }}')"
                                            title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 d-block mb-3 text-muted"></i>
                                <p class="text-muted mb-0">Tidak ada data user</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        
        @if($users->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $users->links('vendor.pagination.bootstrap-5') }}
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Form untuk submit DELETE -->
<form id="delete-form" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmDelete(userId, namaUser) {
    Swal.fire({
        title: 'Hapus User?',
        html: `Akun <strong>${namaUser}</strong> akan dihapus permanen dan tidak dapat dipulihkan!`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.getElementById('delete-form');
            form.action = `/users/${userId}`;
            form.submit();
        }
    });
}

// Auto hide alerts
setTimeout(function() {
    let alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        let bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
    });
}, 5000);
</script>
@endpush