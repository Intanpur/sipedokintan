@extends('layouts.app')

@section('title', 'Edit Data Petugas - SIPEDOK')

@section('content')
<div class="container-fluid p-0 space-y-4">

    <!-- Top Header & Navigation -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
        <div>
            <h4 class="fw-bold mb-1 d-flex align-items-center gap-2" style="color: #0d9488; font-size: 1.35rem;">
                <i class="bi bi-person-fill-gear"></i> Edit Data Petugas
            </h4>
            <p class="text-muted mb-0" style="font-size: 0.85rem;">
                Perbarui formulir di bawah ini untuk mengubah data akun petugas
            </p>
        </div>
        <div>
            <a href="{{ route('admin.datapetugas.index') }}" class="btn btn-outline-secondary btn-sm px-3 py-1-5 rounded-2 fw-normal d-inline-flex align-items-center gap-1 shadow-sm" style="font-size: 0.85rem; border-color: #cbd5e1; color: #475569;">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    <!-- Alert Notifikasi Error -->
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3 p-3" role="alert" style="background: #fef2f2; color: #991b1b; border-left: 4px solid #ef4444 !important;">
            <div class="d-flex align-items-center gap-2 mb-1">
                <i class="bi bi-exclamation-circle-fill fs-5 text-danger"></i>
                <strong class="fw-bold" style="font-size: 0.9rem;">Terjadi Kesalahan Input:</strong>
            </div>
            <ul class="mb-0 ps-4 text-xs" style="font-size: 0.825rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Form Card Utama (Struktur Presisi dengan Tambah Petugas) -->
    <div class="card border-0 shadow-sm rounded-3 overflow-hidden bg-white mb-4">
        
        <!-- Header Strip Hijau (Ukuran, Font & Padding Persis Halaman Tambah) -->
        <div class="card-header py-2 px-3 border-0 text-white d-flex align-items-center gap-2" style="background-color: #0f766e; border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem;">
            <i class="bi bi-card-heading" style="font-size: 1.1rem;"></i>
            <span class="fw-semibold" style="font-size: 0.925rem;">Form Data Profil & Akun Petugas</span>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('admin.datapetugas.update', $petugas->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Input Hidden ID (Sembunyi dari UI) -->
                <input type="hidden" name="id" value="{{ $petugas->id }}">

                <div class="row g-4">
                    
                    <!-- Nama Lengkap Petugas -->
                    <div class="col-12 col-md-6">
                        <label for="nama" class="form-label fw-semibold mb-1" style="color: #0d9488; font-size: 0.875rem;">
                            Nama Lengkap Petugas <span class="text-danger">*</span>
                        </label>
                        <div class="input-group input-group-custom">
                            <span class="input-group-text bg-light border-end-0 px-3" style="color: #0d9488; border-color: #e2e8f0;">
                                <i class="bi bi-person-fill"></i>
                            </span>
                            <input type="text" class="form-control border-start-0 ps-0 bg-white" id="nama" name="nama" value="{{ old('nama', $petugas->nama ?? $petugas->nama_petugas ?? $petugas->name) }}" placeholder="Contoh: Ahmad Subagja, S.Kom" required style="border-color: #e2e8f0; font-size: 0.875rem;">
                        </div>
                    </div>

                    <!-- Username Login -->
                    <div class="col-12 col-md-6">
                        <label for="username" class="form-label fw-semibold mb-1" style="color: #0d9488; font-size: 0.875rem;">
                            Username (email login) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group input-group-custom">
                            <span class="input-group-text bg-light border-end-0 px-3" style="color: #0d9488; border-color: #e2e8f0;">
                                <i class="bi bi-at"></i>
                            </span>
                            <input type="text" class="form-control border-start-0 ps-0 bg-white" id="username" name="username" value="{{ old('username', $petugas->username) }}" placeholder="Contoh: ahmad_subagja" required style="border-color: #e2e8f0; font-size: 0.875rem;">
                        </div>
                        <div class="form-text">Login memakai email <strong>{{ $petugas->email }}</strong>.</div>
                    </div>

                    <!-- Password Akun -->
                    <div class="col-12 col-md-6">
                        <label for="password" class="form-label fw-semibold mb-1" style="color: #0d9488; font-size: 0.875rem;">
                            Password Akun <span class="text-muted fw-normal" style="font-size: 0.8rem;">(Opsional)</span>
                        </label>
                        <div class="input-group input-group-custom">
                            <span class="input-group-text bg-light border-end-0 px-3" style="color: #0d9488; border-color: #e2e8f0;">
                                <i class="bi bi-key-fill"></i>
                            </span>
                            <input type="password" class="form-control border-start-0 border-end-0 ps-0 bg-white" id="password" name="password" placeholder="Kosongkan jika tidak ubah password" style="border-color: #e2e8f0; font-size: 0.875rem;">
                            <button class="btn btn-light border border-start-0 text-muted px-3" type="button" onclick="togglePasswordVisibility()" style="border-color: #e2e8f0 !important;">
                                <i class="bi bi-eye-slash-fill" id="eyeIcon" style="font-size: 0.85rem;"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Nomor Telepon / WhatsApp -->
                    <div class="col-12 col-md-6">
                        <label for="no_hp" class="form-label fw-semibold mb-1" style="color: #0d9488; font-size: 0.875rem;">
                            Nomor Telepon / WhatsApp <span class="text-muted fw-normal" style="font-size: 0.8rem;">(Opsional)</span>
                        </label>
                        <div class="input-group input-group-custom">
                            <span class="input-group-text bg-light border-end-0 px-3" style="color: #0d9488; border-color: #e2e8f0;">
                                <i class="bi bi-telephone-fill"></i>
                            </span>
                            <input type="text" class="form-control border-start-0 ps-0 bg-white" id="no_hp" name="no_hp" value="{{ old('no_hp', $petugas->no_hp ?? $petugas->telepon) }}" placeholder="Contoh: 081234567890" style="border-color: #e2e8f0; font-size: 0.875rem;">
                        </div>
                        <span class="text-muted d-block mt-1" style="font-size: 0.75rem;">Digunakan sebagai kontak koordinasi atau kontak darurat.</span>
                    </div>

                    <!-- Hak Akses / Role -->
                    <div class="col-12 col-md-6">
                        <label for="role" class="form-label fw-semibold mb-1" style="color: #0d9488; font-size: 0.875rem;">
                            Hak Akses / Role <span class="text-danger">*</span>
                        </label>
                        <div class="input-group input-group-custom">
                            <span class="input-group-text bg-light border-end-0 px-3" style="color: #0d9488; border-color: #e2e8f0;">
                                <i class="bi bi-shield-lock-fill"></i>
                            </span>
                            @php $currentRole = strtolower(old('role', $petugas->role ?? 'petugas')); @endphp
                            <select class="form-select border-start-0 bg-white" id="role" name="role" required style="border-color: #e2e8f0; font-size: 0.875rem;">
                                <option value="" disabled>-- Pilih Peran / Role --</option>
                                <option value="petugas" {{ $currentRole === 'petugas' ? 'selected' : '' }}>Petugas</option>
                                <option value="pimpinan" {{ $currentRole === 'pimpinan' ? 'selected' : '' }}>Pimpinan</option>
                                <option value="editor" {{ $currentRole === 'editor' ? 'selected' : '' }}>Editor</option>
                            </select>
                        </div>
                    </div>

                    <!-- Status Pengaktifan Akun -->
                    <div class="col-12 col-md-6">
                        <label for="is_active" class="form-label fw-semibold mb-1" style="color: #0d9488; font-size: 0.875rem;">
                            Status Pengaktifan Akun <span class="text-danger">*</span>
                        </label>
                        <div class="input-group input-group-custom">
                            <span class="input-group-text bg-light border-end-0 px-3" style="color: #0d9488; border-color: #e2e8f0;">
                                <i class="bi bi-toggle-on"></i>
                            </span>
                            @php $isActive = old('is_active', $petugas->is_active ?? 1); @endphp
                            <select class="form-select border-start-0 bg-white" id="is_active" name="is_active" required style="border-color: #e2e8f0; font-size: 0.875rem;">
                                <option value="1" {{ $isActive == 1 ? 'selected' : '' }}>Aktif (Bisa Login)</option>
                                <option value="0" {{ $isActive == 0 ? 'selected' : '' }}>Nonaktif (Tidak Bisa Login)</option>
                            </select>
                        </div>
                    </div>

                </div>

                <!-- Tombol Aksi Bawah -->
                <div class="d-flex justify-content-end align-items-center gap-2 mt-4 pt-3">
                    <a href="{{ route('admin.datapetugas.index') }}" class="btn btn-light fw-normal px-4 py-2 rounded-2 text-secondary border" style="font-size: 0.875rem; background-color: #f8fafc; border-color: #e2e8f0 !important;">
                        Batal
                    </a>
                    <button type="submit" class="btn text-white fw-semibold px-4 py-2 rounded-2 shadow-sm d-inline-flex align-items-center gap-2" style="background-color: #0f766e; border: none; font-size: 0.875rem;">
                        <i class="bi bi-floppy-fill"></i>
                        <span>Simpan Data Petugas</span>
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>

<style>
    /* Style Penyesuaian Agar Persis Form Tambah */
    .form-control:focus, .form-select:focus {
        border-color: #0f766e !important;
        box-shadow: 0 0 0 0.2rem rgba(15, 118, 110, 0.15) !important;
    }
    
    .input-group-custom .form-control,
    .input-group-custom .form-select {
        padding-top: 0.55rem;
        padding-bottom: 0.55rem;
    }
    
    .input-group-custom .input-group-text {
        font-size: 1rem;
    }
</style>

<script>
    function togglePasswordVisibility() {
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.remove('bi-eye-slash-fill');
            eyeIcon.classList.add('bi-eye-fill');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.remove('bi-eye-fill');
            eyeIcon.classList.add('bi-eye-slash-fill');
        }
    }
</script>
@endsection