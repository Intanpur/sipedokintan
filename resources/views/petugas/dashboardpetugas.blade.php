@extends('layouts.app')

@section('title', 'Dashboard Petugas')

@section('content')

<style>
/* =========================================================
   VAR & GLOBAL DASHBOARD
========================================================= */
:root {
    --navbar-green: #11a394;
    --navbar-green-dark: #0e8a7d;
    --border-color: #e2e8f0;
    --card-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
    --card-shadow-hover: 0 8px 20px rgba(15, 23, 42, 0.08);
}

.content-wrapper > h1, 
.content-wrapper > h2, 
main > h1, 
main > h2,
.page-title-outside {
    display: none !important;
}

.drive-dashboard {
    width: 100%;
    padding: 10px 4px 40px;
    color: #1e293b;
    font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
}

/* =========================================================
   PAPAN INFORMASI / BANNER
========================================================= */
.info-banner-cyan {
    background: linear-gradient(135deg, var(--navbar-green) 0%, var(--navbar-green-dark) 100%);
    border-radius: 12px;
    padding: 20px 24px;
    color: #ffffff;
    margin-bottom: 20px;
    box-shadow: 0 6px 16px -4px rgba(17, 163, 148, 0.25);
}

.banner-title {
    font-size: 20px;
    font-weight: 800;
    margin: 0 0 4px 0;
    letter-spacing: -0.3px;
}

.banner-subtitle {
    font-size: 12.5px;
    color: rgba(255, 255, 255, 0.92);
    margin: 0;
    line-height: 1.4;
}

/* =========================================================
   PANDUAN FITUR PETUGAS (ACCORDION TOGGLE)
========================================================= */
.feature-icon-box {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.95rem;
    background-color: var(--navbar-green-dark);
    color: #ffffff;
    flex-shrink: 0;
}

.panduan-grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 12px;
}

.panduan-toggle-btn {
    background: transparent;
    border: none;
    width: 100%;
    text-align: left;
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    cursor: pointer;
    color: #0f172a;
}

.panduan-toggle-btn:focus {
    outline: none;
}

/* =========================================================
   STATISTIK CARDS (TAMPILAN MODERN KONSISTEN DENGAN ROLE LAIN)
========================================================= */
.stat-grid-4 {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 20px;
}

.stat-card-clean {
    background: #ffffff;
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 16px;
    box-shadow: var(--card-shadow);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-height: 110px;
    transition: all 0.2s ease;
}

.stat-card-clean:hover {
    transform: translateY(-2px);
    box-shadow: var(--card-shadow-hover);
}

.stat-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

.stat-label {
    font-size: 10px;
    font-weight: 800;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.stat-icon-square {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
}

/* WARNA PASTEL SAMA DENGAN DOKUMEN / FITUR ROLE LAIN */
.bg-amber-light { background: #fef3c7; color: #f59e0b; }
.bg-teal-light  { background: #ccfbf1; color: #14b8a6; }
.bg-emerald-light { background: #dcfce7; color: #16a34a; }
.bg-rose-light  { background: #ffe4e6; color: #f43f5e; }

.stat-body {
    margin-top: 6px;
}

.stat-number {
    font-size: 22px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1;
    margin-bottom: 4px;
}

.stat-desc {
    font-size: 10px;
    font-weight: 600;
    color: #94a3b8;
    margin: 0;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.storage-progress-container {
    width: 100%;
    margin-top: 6px;
}

.storage-bar-bg {
    width: 100%;
    height: 5px;
    background: #e2e8f0;
    border-radius: 10px;
    overflow: hidden;
}

.storage-bar-fill {
    height: 100%;
    background: #f43f5e;
    border-radius: 10px;
}

/* =========================================================
   SECTION BARIS UTAMA (3 KOLOM SEJAJAR)
========================================================= */
.top-actions-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 24px;
    align-items: stretch;
}

.dashboard-card-item {
    background: #ffffff;
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 16px;
    box-shadow: var(--card-shadow);
    height: 100%;
    display: flex;
    flex-direction: column;
}

.card-item-header {
    margin-bottom: 12px;
}

.card-item-title {
    font-size: 13.5px;
    font-weight: 800;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 6px;
    margin: 0;
}

.card-item-subtitle {
    font-size: 10.5px;
    color: #64748b;
    margin-top: 2px;
}

/* QUICK UPLOAD STYLING */
.upload-dropzone-link {
    display: block;
    text-decoration: none;
    height: 100%;
}

.upload-dropzone {
    border: 1.5px dashed #99f6e4;
    background: #f0fdfa;
    border-radius: 10px;
    padding: 14px;
    text-align: center;
    cursor: pointer;
    transition: all 0.25s ease;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    height: 100%;
    min-height: 120px;
}

.upload-dropzone:hover {
    background: #ccfbf1;
    border-color: var(--navbar-green);
}

.upload-icon-circle {
    width: 34px;
    height: 34px;
    background: #0f172a;
    color: #ffffff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
}

.dropzone-text-main {
    font-size: 11.5px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 2px;
}

.dropzone-text-sub {
    font-size: 10px;
    color: #64748b;
}

/* AKTIVITAS STYLING */
.activity-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.activity-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px;
    background: #f8fafc;
    border-radius: 8px;
    border: 1px solid #f1f5f9;
    font-size: 11px;
}

.activity-icon {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: #ccfbf1;
    color: var(--navbar-green-dark);
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 24px;
    font-size: 10px;
}

/* STREAM DOKUMENTASI STYLING (KOMPAK) */
.stream-folder-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
    max-height: 170px;
    overflow-y: auto;
    padding-right: 4px;
}

.folder-card-compact {
    display: flex;
    align-items: center;
    padding: 8px 12px;
    border-radius: 8px;
    background: #f8fafc;
    border: 1px solid var(--border-color);
    text-decoration: none;
    color: #0f172a;
    transition: all 0.2s ease;
}

.folder-card-compact:hover {
    background: #ffffff;
    border-color: #f59e0b;
    transform: translateX(2px);
    box-shadow: 0 4px 10px -2px rgba(245, 158, 11, 0.2);
}

.folder-icon-compact {
    font-size: 16px;
    color: #f59e0b;
    margin-right: 8px;
    display: flex;
    align-items: center;
}

.folder-name-compact {
    font-size: 11.5px;
    font-weight: 700;
    color: #1e293b;
    overflow: hidden;
    white-space: nowrap;
    text-overflow: ellipsis;
}

/* =========================================================
   MEDIA QUERIES (RESPONSIVE)
========================================================= */
@media (max-width: 1200px) {
    .stat-grid-4 {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 992px) {
    .top-actions-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .panduan-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 768px) {
    .top-actions-grid {
        grid-template-columns: 1fr;
    }
    .panduan-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 576px) {
    .stat-grid-4 {
        grid-template-columns: 1fr;
    }
    .panduan-grid {
        grid-template-columns: 1fr;
    }
    .banner-title {
        font-size: 18px;
    }
}
</style>

@php
    $userName = auth()->user()->name ?? 'Petugas';
    $bytes = (float) ($totalBytes ?? (($storageMB ?? 0) * 1048576));
    $storageLimitBytes = 1073741824;
    if ($bytes >= 1073741824) {
        $formattedStorage = number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        $formattedStorage = number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        $formattedStorage = number_format($bytes / 1024, 2) . ' KB';
    } else {
        $formattedStorage = number_format($bytes, 0) . ' B';
    }
    $storagePercentage = $storageLimitBytes > 0 ? min(($bytes / $storageLimitBytes) * 100, 100) : 0;
@endphp

<div class="drive-dashboard">

    {{-- ALERT FEEDBACK UMUM --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- 1. BANNER INFORMASI --}}
    <div class="info-banner-cyan">
        <div class="banner-content">
            <h2 class="banner-title">
                Selamat Datang Kembali, {{ $userName }}!
            </h2>
            <p class="banner-subtitle">
                Papan informasi sistem dokumentasi liputan SIPEDOK. Pastikan seluruh foto dan video kegiatan ter-unggah secara rapi.
            </p>
        </div>
    </div>

    {{-- 2. PANDUAN FITUR UTAMA PETUGAS (ACCORDION TOGGLE) --}}
    <div class="card border-0 shadow-sm mb-3" style="border-radius: 12px;">
        <div class="card-header bg-white py-3 border-0" style="border-radius: 12px;">
            <button class="panduan-toggle-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePanduan" aria-expanded="false" aria-controls="collapsePanduan">
                <span class="fw-bold text-dark" style="font-size: 13.5px;">
                    <i class="bi bi-question-circle-fill text-primary me-2"></i>Pusat Bantuan & Panduan Fitur
                </span>
                <span class="btn btn-sm btn-light border rounded-pill px-3 py-1 text-muted fw-bold" style="font-size: 11px;">
                    Buka Panduan disini <i class="bi bi-chevron-down ms-1"></i>
                </span>
            </button>
        </div>

        <div id="collapsePanduan" class="collapse">
            <div class="card-body pt-0 border-top">
                <div class="panduan-grid pt-3">
                    <!-- Fitur 1: Data Kegiatan -->
                    <div>
                        <div class="p-3 border rounded-3 bg-light h-100">
                            <div class="d-flex align-items-center mb-2">
                                <div class="feature-icon-box me-2">
                                    <i class="bi bi-calendar2-event-fill"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-0" style="font-size: 12px;">1. Data Kegiatan</h6>
                            </div>
                            <p class="small text-muted mb-0" style="font-size: 10.5px; line-height: 1.4;">
                                Mencari, memfilter (bulan/tahun), dan menjelajahi folder dokumentasi liputan secara interaktif.
                            </p>
                        </div>
                    </div>

                    <!-- Fitur 2: Kelola Folder -->
                    <div>
                        <div class="p-3 border rounded-3 bg-light h-100">
                            <div class="d-flex align-items-center mb-2">
                                <div class="feature-icon-box me-2">
                                    <i class="bi bi-folder-plus"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-0" style="font-size: 12px;">2. Kelola Folder</h6>
                            </div>
                            <p class="small text-muted mb-0" style="font-size: 10.5px; line-height: 1.4;">
                                Membuat folder agenda baru dengan mengisi nama kegiatan, lokasi, serta tanggal pelaksanaan.
                            </p>
                        </div>
                    </div>

                    <!-- Fitur 3: Pilih Pimpinan -->
                    <div>
                        <div class="p-3 border rounded-3 bg-light h-100">
                            <div class="d-flex align-items-center mb-2">
                                <div class="feature-icon-box me-2" style="background-color: #0284c7;">
                                    <i class="bi bi-person-lines-fill"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-0" style="font-size: 12px;">3. Pilih Pimpinan</h6>
                            </div>
                            <p class="small text-muted mb-0" style="font-size: 10.5px; line-height: 1.4;">
                                Buka detail folder, pilih nama pimpinan dari menu <strong>dropdown</strong> yang tersedia di dalam folder tersebut.
                            </p>
                        </div>
                    </div>

                    <!-- Fitur 4: Notifikasi WA -->
                    <div>
                        <div class="p-3 border rounded-3 bg-light h-100">
                            <div class="d-flex align-items-center mb-2">
                                <div class="feature-icon-box me-2" style="background-color: #25d366;">
                                    <i class="bi bi-whatsapp"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-0" style="font-size: 12px;">4. Kirim WA Pimpinan</h6>
                            </div>
                            <p class="small text-muted mb-0" style="font-size: 10.5px; line-height: 1.4;">
                                Setelah pimpinan dipilih, tekan tombol <strong>📲 Kirim Notifikasi WA</strong> untuk mengirim pesan otomatis via Fonnte.
                            </p>
                        </div>
                    </div>

                    <!-- Fitur 5: Unggah Media & Storage -->
                    <div>
                        <div class="p-3 border rounded-3 bg-light h-100">
                            <div class="d-flex align-items-center mb-2">
                                <div class="feature-icon-box me-2">
                                    <i class="bi bi-cloud-arrow-up"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-0" style="font-size: 12px;">5. Unggah & Pantau</h6>
                            </div>
                            <p class="small text-muted mb-0" style="font-size: 10.5px; line-height: 1.4;">
                                Buka menu <strong>Data Kegiatan</strong> untuk mengunggah media ke folder terkait. Gunakan <strong>Quick Upload Hub</strong> di dashboard sebagai pintasan cepat, serta pantau kapasitas penyimpanan secara real-time.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. CARDS STATISTIK (ISI VERSI AWAL + DESAIN VISUAL CONTOH ROLE LAIN) --}}
    <div class="stat-grid-4">
        <!-- CARD 1: TOTAL FOLDER LIPUTAN -->
        <div class="stat-card-clean">
            <div class="stat-header">
                <span class="stat-label">TOTAL FOLDER LIPUTAN</span>
                <div class="stat-icon-square bg-amber-light">
                    <i class="bi bi-folder-fill"></i>
                </div>
            </div>
            <div class="stat-body">
                <div class="stat-number">{{ $totalFolder ?? 0 }}</div>
                <p class="stat-desc">Direktori Terbanyak Bulan Ini</p>
            </div>
        </div>

        <!-- CARD 2: TOTAL FILE UNGGAHAN -->
        <div class="stat-card-clean">
            <div class="stat-header">
                <span class="stat-label">TOTAL FILE UNGGAHAN</span>
                <div class="stat-icon-square bg-teal-light">
                    <i class="bi bi-cloud-arrow-up-fill"></i>
                </div>
            </div>
            <div class="stat-body">
                <div class="stat-number">{{ ($totalFoto ?? 0) + ($totalVideo ?? 0) }}</div>
                <p class="stat-desc">
                    <span>{{ $totalFoto ?? 0 }} Foto</span>
                    <span>{{ $totalVideo ?? 0 }} Video</span>
                </p>
            </div>
        </div>

        <!-- CARD 3: AKTIVITAS HARI INI -->
        <div class="stat-card-clean">
            <div class="stat-header">
                <span class="stat-label">AKTIVITAS HARI INI</span>
                <div class="stat-icon-square bg-emerald-light">
                    <i class="bi bi-lightning-charge-fill"></i>
                </div>
            </div>
            <div class="stat-body">
                <div class="stat-number">{{ $uploadHariIni ?? 0 }}</div>
                <p class="stat-desc">Pembaruan Real-time</p>
            </div>
        </div>

        <!-- CARD 4: PENGGUNAAN STORAGE -->
       <!-- CARD 4: PENGGUNAAN STORAGE -->
        <div class="stat-card-clean">
            <div class="stat-header">
                <span class="stat-label">PENGGUNAAN STORAGE</span>
                <div class="stat-icon-square bg-rose-light">
                    <i class="bi bi-hdd-stack-fill"></i>
                </div>
            </div>
            <div class="stat-body">
                <div class="stat-number">{{ $formattedStorage }}</div>
            </div>
        </div>
    </div>

    {{-- 4. BARIS TAMPILAN 3 KOLOM SEJAJAR --}}
    <div class="top-actions-grid">
        
        {{-- KOLOM 1: QUICK UPLOAD HUB --}}
        <div class="dashboard-card-item">
            <div class="card-item-header">
                <h3 class="card-item-title">⚡ Quick Upload Hub</h3>
                <div class="card-item-subtitle">Unggah dokumentasi baru secara kilat</div>
            </div>

            <a href="{{ Route::has('petugas.kegiatan.create') ? route('petugas.kegiatan.create') : url('petugas/kegiatan/create') }}" class="upload-dropzone-link">
                <div class="upload-dropzone">
                    <div class="upload-icon-circle">
                        <i class="bi bi-arrow-up"></i>
                    </div>
                    <div>
                        <div class="dropzone-text-main">
                            Upload Cepat Media
                        </div>
                        <div class="dropzone-text-sub">
                            Klik untuk menambah foto/video baru
                        </div>
                    </div>
                </div>
            </a>
        </div>

        {{-- KOLOM 2: AKTIVITAS TERAKHIR --}}
        <div class="dashboard-card-item">
            <div class="card-item-header">
                <h3 class="card-item-title">
                    <i class="bi bi-activity text-info"></i> Aktivitas Terakhir
                </h3>
                <div class="card-item-subtitle">Riwayat tindakan terbaru petugas</div>
            </div>

            @if(isset($recentActivities) && count($recentActivities) > 0)
                <ul class="activity-list">
                    @foreach($recentActivities->take(2) as $act)
                        <li class="activity-item">
                            <div class="activity-icon"><i class="bi bi-check-circle-fill"></i></div>
                            <div>
                                <strong style="color: #0f172a; display: block; font-size: 11px;">{{ $act->title ?? 'Mengunggah File' }}</strong>
                                <span style="color: #64748b; font-size: 9.5px;">{{ isset($act->created_at) ? \Carbon\Carbon::parse($act->created_at)->diffForHumans() : 'Baru saja' }}</span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="text-center py-3 text-muted" style="font-size: 11px;">
                    <i class="bi bi-clock-history d-block mb-1 fs-5 text-secondary"></i>
                    Belum ada riwayat aktivitas.
                </div>
            @endif
        </div>

        {{-- KOLOM 3: STREAM DOKUMENTASI TERBARU --}}
        <div class="dashboard-card-item">
            <div class="card-item-header">
                <h3 class="card-item-title">
                    <i class="bi bi-play-btn-fill text-danger"></i> Dokumentasi Terbaru
                </h3>
                <div class="card-item-subtitle">Daftar folder liputan aktif</div>
            </div>

            @if(isset($folders) && $folders->count() > 0)
                <div class="stream-folder-list">
                    @foreach($folders->take(4) as $folder)
                        @php $folderName = $folder->nama_folder ?? $folder->nama ?? 'Folder Liputan'; @endphp
                        <a href="{{ Route::has('petugas.folder.show') ? route('petugas.folder.show', $folder->id) : '#' }}" class="folder-card-compact">
                            <div class="folder-icon-compact">
                                <i class="bi bi-folder-fill"></i>
                            </div>
                            <div class="folder-name-compact" title="{{ $folderName }}">{{ $folderName }}</div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="text-center py-3 text-muted" style="font-size: 11px;">
                    <i class="bi bi-folder-x d-block mb-1 fs-5 text-secondary"></i>
                    Belum ada folder dokumentasi.
                </div>
            @endif
        </div>

    </div>

</div>

@endsection