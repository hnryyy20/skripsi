@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-0">Edit User</h2>
                    <p class="text-muted mb-0">Update data pengguna: <strong>{{ $user->nama }}</strong></p>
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
                    <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Nama -->
                        <div class="mb-3">
                            <label for="nama" class="form-label">
                                Nama Lengkap <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   id="nama"
                                   name="nama"
                                   value="{{ old('nama', $user->nama) }}"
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
                                   value="{{ old('nip', $user->nip) }}"
                                   required>
                            @error('nip')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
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
                                   value="{{ old('email', $user->email) }}"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4">

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Update Password:</strong> Kosongkan field password jika tidak ingin mengubah password
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label for="password" class="form-label">
                                Password Baru <span class="text-muted">(Optional)</span>
                            </label>
                            <input type="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   id="password"
                                   name="password"
                                   placeholder="Kosongkan jika tidak ingin mengubah">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">
                                Konfirmasi Password Baru
                            </label>
                            <input type="password"
                                   class="form-control"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   placeholder="Ulangi password baru">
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
                                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="kabid" {{ old('role', $user->role) == 'kabid' ? 'selected' : '' }}>Kepala Bidang</option>
                                <option value="staff" {{ old('role', $user->role) == 'staff' ? 'selected' : '' }}>Staff</option>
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
                                <option value="PTR" {{ old('bidang', $user->bidang) == 'PTR' ? 'selected' : '' }}>Penataan Ruang dan Pertanahan</option>
                                <option value="BM" {{ old('bidang', $user->bidang) == 'BM' ? 'selected' : '' }}>Bina Marga</option>
                                <option value="CK" {{ old('bidang', $user->bidang) == 'CK' ? 'selected' : '' }}>Cipta Karya</option>
                                <option value="SDA" {{ old('bidang', $user->bidang) == 'SDA' ? 'selected' : '' }}>Sumber Daya Air</option>
                                <option value="UMUM" {{ old('bidang', $user->bidang) == 'UMUM' ? 'selected' : '' }}>Umum</option>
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
                                   value="{{ old('jabatan', $user->jabatan) }}"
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
                                <option value="aktif" {{ old('status', $user->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="nonaktif" {{ old('status', $user->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Foto Profil -->
                        <div class="mb-4">
                            <label class="form-label">
                                Foto Profil <span class="text-muted">(Optional)</span>
                            </label>

                            {{-- Tampilkan foto saat ini jika ada --}}
                            @if($user->foto && file_exists(public_path('storage/foto_user/' . $user->foto)))
                            <div class="mb-2" id="fotoSaatIni">
                                <img src="{{ asset('storage/foto_user/' . $user->foto) }}"
                                     class="img-thumbnail"
                                     style="max-width: 200px;"
                                     id="imgSaatIni">
                                <p class="small text-muted mt-1 mb-2">Foto saat ini</p>

                                {{-- Tombol Hapus Foto --}}
                                <div class="form-check">
                                    <input class="form-check-input border-danger"
                                           type="checkbox"
                                           name="hapus_foto"
                                           value="1"
                                           id="hapusFoto"
                                           onchange="toggleHapusFoto(this)">
                                    <label class="form-check-label text-danger fw-semibold" for="hapusFoto">
                                        <i class="bi bi-trash me-1"></i>Hapus foto ini
                                    </label>
                                </div>
                                <small class="text-muted">Centang untuk menghapus foto profil secara permanen</small>
                            </div>
                            @endif

                            {{-- Input upload foto baru --}}
                            <div class="mt-3" id="uploadFotoBaru">
                                <input type="file"
                                       class="form-control @error('foto') is-invalid @enderror"
                                       id="foto"
                                       name="foto"
                                       accept="image/jpeg,image/png,image/jpg"
                                       onchange="previewImage(event)">
                                @error('foto')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Format: JPG, JPEG, PNG. Maksimal 2MB. Kosongkan jika tidak ingin mengubah foto</small>
                            </div>

                            <!-- Preview foto baru -->
                            <div id="image-preview" class="mt-3" style="display: none;">
                                <p class="small text-muted">Preview foto baru:</p>
                                <img id="preview-img" src="" class="img-thumbnail" style="max-width: 200px;">
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-2"></i>Update User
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
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-person-circle me-2"></i>Informasi User
                    </h6>
                    <table class="table table-sm small">
                        <tr>
                            <td class="text-muted">User ID:</td>
                            <td class="fw-semibold">#{{ $user->id }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Dibuat:</td>
                            <td>{{ $user->created_at->format('d M Y, H:i') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Terakhir Update:</td>
                            <td>{{ $user->updated_at->format('d M Y, H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-3 bg-warning bg-opacity-10">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-exclamation-triangle me-2"></i>Peringatan
                    </h6>
                    <ul class="small mb-0 ps-3">
                        <li class="mb-2">Perubahan role dan bidang akan mempengaruhi akses user ke sistem</li>
                        <li class="mb-2">Jika status diubah menjadi "Nonaktif", user tidak akan bisa login</li>
                        <li class="mb-2">Foto yang dicentang "Hapus" akan dihapus permanen</li>
                        <li>Pastikan data yang diinput sudah benar sebelum menyimpan</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Preview foto baru yang diupload
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function() {
        const preview = document.getElementById('preview-img');
        preview.src = reader.result;
        document.getElementById('image-preview').style.display = 'block';
    }
    reader.readAsDataURL(event.target.files[0]);
}

// Toggle tampilan foto saat checkbox hapus dicentang
function toggleHapusFoto(checkbox) {
    const imgSaatIni = document.getElementById('imgSaatIni');
    if (imgSaatIni) {
        if (checkbox.checked) {
            imgSaatIni.style.opacity = '0.3';
            imgSaatIni.style.filter = 'grayscale(100%)';
        } else {
            imgSaatIni.style.opacity = '1';
            imgSaatIni.style.filter = 'none';
        }
    }
}
</script>
@endpush