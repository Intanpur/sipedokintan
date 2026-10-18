@extends('layouts.app')

@section('title', 'Folder Dokumentasi - SIPEDOK')

@section('content')

<!-- Font & Icons -->
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
:root {
    --primary-color: #0b8a7c;
    --primary-dark: #086b60;
    --bg-main: #f8fafc;
    --card-border: #e2e8f0;
}

body {
    background-color: var(--bg-main);
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: #334155;
}

.card-modern {
    background: #ffffff;
    border: 1px solid var(--card-border);
    border-radius: 12px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03);
}

.banner-hero {
    background-color: var(--primary-color);
    border-radius: 12px;
    position: relative;
    overflow: hidden;
}

.stat-card {
    background: #ffffff;
    border: 1px solid var(--card-border);
    border-radius: 12px;
    padding: 1rem 1.25rem;
    transition: all 0.2s ease;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 12px -3px rgba(0, 0, 0, 0.04);
}

.icon-box {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.15rem;
}

.table-custom thead th {
    background-color: #f8fafc;
    color: #64748b;
    font-size: 0.75rem;
    text-transform: uppercase;
    font-weight: 700;
    padding: 0.75rem 1rem;
    border-bottom: 1px solid #e2e8f0;
}

.table-custom tbody td {
    padding: 0.75rem 1rem;
    border-bottom: 1px solid #f1f5f9;
    font-size: 0.875rem;
    transition: background-color 0.15s ease-in-out;
}

/* HOVER WARNA ABU-ABU SESUAI GAMBAR REFERENSI */
.table-custom tbody tr.table-row-clickable {
    cursor: pointer;
}

.table-custom tbody tr.table-row-clickable:hover td {
    background-color: #f1f5f9 !important; /* Abu-abu lembut */
}

/* KONTEN MEDIA: STYLE ABU-ABU NETRAL SESUAI GAMBAR REFERENSI */
.badge-media-grey {
    background-color: #f1f5f9;
    color: #475569;
    border: 1px solid #cbd5e1;
    font-weight: 600;
    font-size: 0.75rem;
}

.btn-action-icon {
    background-color: #ecfdf5;
    color: var(--primary-dark);
    border: 1px solid #a7f3d0;
    border-radius: 8px;
    width: 32px;
    height: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
}

.btn-action-icon:hover {
    background-color: var(--primary-color);
    color: #ffffff;
}
</style>

<div class="container-fluid px-4 py-3">

    {{-- Banner Header --}}
    <div class="banner-hero text-white py-3 px-4 mb-3">
        <div class="position-relative" style="z-index: 2;">
            <h4 class="fw-bold mb-1 fs-5">Folder Dokumentasi</h4>
            <p class="mb-0 text-white-50 fs-7">
                Kelola dan jelajahi seluruh direktori foto & video liputan kegiatan Diskominfo secara terpusat.
            </p>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="row g-3 mb-3">
        {{-- Total Foto --}}
        <div class="col-12 col-md-4">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fw-bold fs-7 text-uppercase">Total Foto</span>
                        <h3 class="fw-bold fs-3 mt-1 mb-0 text-dark">{{ $totalFoto ?? 0 }}</h3>
                    </div>
                    <div class="icon-box" style="background: #ffe4e6; color: #e11d48;">
                        <i class="bi bi-image-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Video --}}
        <div class="col-12 col-md-4">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fw-bold fs-7 text-uppercase">Total Video</span>
                        <h3 class="fw-bold fs-3 mt-1 mb-0 text-dark">{{ $totalVideo ?? 0 }}</h3>
                    </div>
                    <div class="icon-box" style="background: #e0f2fe; color: #0284c7;">
                        <i class="bi bi-camera-video-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Ukuran --}}
        <div class="col-12 col-md-4">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fw-bold fs-7 text-uppercase">Total Ukuran</span>
                        <h3 class="fw-bold fs-3 mt-1 mb-0 text-dark">{{ $totalUkuranStorage ?? '0 MB' }}</h3>
                    </div>
                    <div class="icon-box" style="background: #ccfbf1; color: #0b8a7c;">
                        <i class="bi bi-hdd-network-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content Table --}}
    <div class="card card-modern">
        <div class="p-3 border-bottom">
            <div class="row g-3 align-items-center justify-content-between">
                <div class="col-md-6">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-folder2-open me-2 text-success"></i>Daftar Folder Dokumentasi
                    </h6>
                </div>
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted" style="border-radius: 8px 0 0 8px;">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Cari nama folder atau pengunggah..." onkeyup="filterTable()" style="border-radius: 0 8px 8px 0;">
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="text-center" width="50">NO</th>
                            <th>NAMA FOLDER</th>
                            <th>PETUGAS UPLOADER</th>
                            <th class="text-center">KONTEN MEDIA</th>
                            <th>TANGGAL BUAT</th>
                            <th class="text-center" width="80">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($folders as $folder)
                            @php
                                $uploaderUser = $folder->user ?? $folder->uploader ?? null;
                                $userName = $uploaderUser->name ?? '-';
                            @endphp
                            <tr class="table-row table-row-clickable" 
                                data-search="{{ strtolower($folder->nama_folder . ' ' . $userName) }}"
                                onclick="window.location.href='{{ route('admin.folder.show', $folder->id) }}';"
                                title="Klik untuk melihat isi folder">
                                
                                <td class="text-center fw-semibold text-muted">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="fw-semibold text-dark d-flex align-items-center">
                                        <i class="bi bi-folder-fill me-2 text-warning fs-6"></i>
                                        <span>{{ $folder->nama_folder }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-medium text-dark">{{ $userName }}</span>
                                </td>

                                {{-- KONTEN MEDIA (HANYA BAGIAN INI YANG DIUBAH MENJADI ABU-ABU) --}}
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <span class="badge badge-media-grey rounded-pill px-2 py-1">
                                            <i class="bi bi-image me-1"></i>{{ $folder->foto_count ?? 0 }} Foto
                                        </span>
                                        <span class="badge badge-media-grey rounded-pill px-2 py-1">
                                            <i class="bi bi-camera-video me-1"></i>{{ $folder->video_count ?? 0 }} Video
                                        </span>
                                    </div>
                                </td>

                                <td class="text-secondary fs-7">
                                    {{ $folder->created_at ? $folder->created_at->format('d M Y H:i') : '-' }}
                                </td>
                                <td class="text-center" onclick="event.stopPropagation();">
                                    <a href="{{ route('admin.folder.show', $folder->id) }}" class="btn-action-icon" title="Buka Folder">
                                        <i class="bi bi-eye-fill"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-folder-x display-6 d-block mb-2 text-secondary"></i>
                                    Tidak ada folder ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if(method_exists($folders, 'hasPages') && $folders->hasPages())
            <div class="p-3 border-top bg-light rounded-bottom">
                {{ $folders->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

</div>

<script>
function filterTable() {
    let keyword = document.getElementById('searchInput').value.toLowerCase();
    let rows = document.querySelectorAll('.table-row');

    rows.forEach(function(row) {
        let text = row.dataset.search;
        if (text.includes(keyword)) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
}
</script>

@endsection