@extends('layouts.app')

@section('title', 'Tambah User Baru')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-0">Tambah User Baru</h2>
                    <p class="text-muted mb-0">Isi form untuk menambahkan pengguna baru</p>
                </div>
                <div>
                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Data User</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Nama -->
                        <div class="mb-3">
                            <label for="nama" class="form-label">
                                Nama Lengkap <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   id="nama"
                                   name="nama"
                                   value="{{ old('nama') }}"
                                   placeholder="Contoh: John Doe, ST"
                                   required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- NIP -->
                        <div class="mb-3">
                            <label for="nip" class="form-label">
                                NIP <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control @error('nip') is-invalid @enderror"
                                   id="nip"
                                   name="nip"
                                   value="{{ old('nip') }}"
                                   placeholder="Contoh: 199001012020121001"
                                   required>
                            @error('nip')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">NIP harus unik dan tidak boleh sama dengan user lain</small>
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label">
                                Email <span class="text-danger">*</span>
                            </label>
                            <input type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   id="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   placeholder="Contoh: johndoe@puprd-tomohon.go.id"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label for="password" class="form-label">
                                Password <span class="text-danger">*</span>
                            </label>
                            <input type="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   id="password"
                                   name="password"
                                   placeholder="Minimal 8 karakter"
                                   required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">
                                Konfirmasi Password <span class="text-danger">*</span>
                            </label>
                            <input type="password"
                                   class="form-control"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   placeholder="Ulangi password"
                                   required>
                        </div>

                        <hr class="my-4">

                        <!-- Role -->
                        <div class="mb-3">
                            <label for="role" class="form-label">
                                Role <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('role') is-invalid @enderror"
                                    id="role"
                                    name="role"
                                    required>
                                <option value="">-- Pilih Role --</option>
                                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="kabid" {{ old('role') == 'kabid' ? 'selected' : '' }}>Kepala Bidang</option>
                                <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Staff</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Bidang -->
                        <div class="mb-3">
                            <label for="bidang" class="form-label">
                                Bidang <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('bidang') is-invalid @enderror"
                                    id="bidang"
                                    name="bidang"
                                    required>
                                <option value="">-- Pilih Bidang --</option>
                                <option value="PTR" {{ old('bidang') == 'PTR' ? 'selected' : '' }}>Penataan Ruang dan Pertanahan</option>
                                <option value="BM" {{ old('bidang') == 'BM' ? 'selected' : '' }}>Bina Marga</option>
                                <option value="CK" {{ old('bidang') == 'CK' ? 'selected' : '' }}>Cipta Karya</option>
                                <option value="SDA" {{ old('bidang') == 'SDA' ? 'selected' : '' }}>Sumber Daya Air</option>
                                <option value="UMUM" {{ old('bidang') == 'UMUM' ? 'selected' : '' }}>Umum</option>
                            </select>
                            @error('bidang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Jabatan -->
                        <div class="mb-3">
                            <label for="jabatan" class="form-label">
                                Jabatan <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control @error('jabatan') is-invalid @enderror"
                                   id="jabatan"
                                   name="jabatan"
                                   value="{{ old('jabatan') }}"
                                   placeholder="Contoh: Staf Penataan Ruang"
                                   required>
                            @error('jabatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="mb-3">
                            <label for="status" class="form-label">
                                Status <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('status') is-invalid @enderror"
                                    id="status"
                                    name="status"
                                    required>
                                <option value="aktif" {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Foto -->
                        <div class="mb-4">
                            <label for="foto" class="form-label">
                                Foto Profil <span class="text-muted">(Optional)</span>
                            </label>
                            <input type="file"
                                   class="form-control @error('foto') is-invalid @enderror"
                                   id="foto"
                                   name="foto"
                                   accept="image/jpeg,image/png,image/jpg"
                                   onchange="previewImage(event)">
                            @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Format: JPG, JPEG, PNG. Maksimal 2MB</small>

                            <!-- Image Preview -->
                            <div id="image-preview" class="mt-3" style="display: none;">
                                <img id="preview-img" src="" class="img-thumbnail" style="max-width: 200px;">
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-2"></i>Simpan User
                            </button>
                            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Info Card -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm bg-info bg-opacity-10">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-info-circle me-2"></i>Informasi
                    </h6>
                    <ul class="small mb-0 ps-3">
                        <li class="mb-2">Field yang bertanda <span class="text-danger">*</span> wajib diisi</li>
                        <li class="mb-2">NIP dan Email harus unik (tidak boleh sama dengan user lain)</li>
                        <li class="mb-2">Password minimal 8 karakter</li>
                        <li class="mb-2">Foto profil bersifat optional dan maksimal 2MB</li>
                        <li class="mb-2">User dengan status "Nonaktif" tidak bisa login ke sistem</li>
                    </ul>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-shield-check me-2"></i>Role & Akses
                    </h6>
                    <div class="small">
                        <div class="mb-2">
                            <strong>Admin:</strong> Akses penuh ke semua fitur
                        </div>
                        <div class="mb-2">
                            <strong>Kepala Bidang:</strong> Akses ke kegiatan di bidangnya
                        </div>
                        <div class="mb-2">
                            <strong>Pimpinan:</strong> Input & monitoring kegiatan
                        </div>
                        <div class="mb-2">
                            <strong>Staff:</strong> Input laporan progress
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function() {
        const preview = document.getElementById('preview-img');
        preview.src = reader.result;
        document.getElementById('image-preview').style.display = 'block';
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>
@endpush
