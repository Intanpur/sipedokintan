@extends('layouts.app')

@section('title', 'Dashboard Admin - SIPEDOK')

@section('content')
<!-- GOOGLE FONTS & BOOTSTRAP ICONS -->
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<!-- TEMA CLEAN & READABILITY -->
<style>
    :root {
        --toska-primary: #0d9488;
        --toska-dark: #0f766e;
        --toska-subtle: #ccfbf1;
        
        --bg-body: #f8fafc;
        --card-bg: #ffffff;
        --text-dark: #0f172a;
        --text-muted: #475569;
        --border-color: #e2e8f0;
    }

    body {
        background-color: var(--bg-body) !important;
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: var(--text-dark);
    }

    /* Cards Clean & Compact */
    .toska-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        transition: all 0.2s ease-in-out;
    }

    .toska-card-hover:hover {
        transform: translateY(-2px);
        border-color: var(--toska-primary);
        box-shadow: 0 6px 14px rgba(13, 148, 136, 0.08);
    }

    /* Banner Hijau/Toska Gradien Elegan */
    .toska-banner {
        background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%);
        border-radius: 12px;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(13, 148, 136, 0.15);
    }

    /* Badges Custom */
    .badge-toska {
        background-color: var(--toska-subtle);
        color: var(--toska-dark);
        font-weight: 700;
        border: 1px solid rgba(13, 148, 136, 0.2);
        border-radius: 6px;
        padding: 4px 8px;
    }

    .badge-rose {
        background-color: #ffe4e6;
        color: #9f1239;
        font-weight: 700;
        border: 1px solid #fecdd3;
        border-radius: 6px;
        padding: 4px 8px;
    }

    .badge-cyan {
        background-color: #e0f2fe;
        color: #075985;
        font-weight: 700;
        border: 1px solid #bae6fd;
        border-radius: 6px;
        padding: 4px 8px;
    }

    /* Tabel & Dynamic Hover Effect */
    .table-toska {
        color: var(--text-dark) !important;
    }

    .table-toska th {
        background-color: #f1f5f9 !important;
        color: #0f172a !important;
        font-weight: 700;
    }

    .table-toska td {
        color: #0f172a !important;
        vertical-align: middle;
    }

    /* BARIS TABEL HOVER & CLICKABLE DIRECT TO ROUTE */
    .clickable-row {
        cursor: pointer;
        transition: background-color 0.2s ease;
    }

    .clickable-row:hover {
        background-color: #f0fdf4 !important; /* Highlight hijau muda saat mouse hover */
    }

    /* Indicator Status Online */
    .online-indicator {
        width: 8px;
        height: 8px;
        background-color: #22c55e;
        border-radius: 50%;
        display: inline-block;
        box-shadow: 0 0 0 2px #ffffff, 0 0 6px #22c55e;
    }

    .feature-icon-box {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }
</style>

<div class="container-fluid pb-5 pt-3">

    <!-- 1. WELCOME BANNER UTAMA -->
    <div class="toska-banner p-3 p-lg-4 mb-3">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h4 class="fw-bold mb-1 text-white">
                    Selamat Datang, {{ Auth::user()->name ?? 'Admin' }}! 
                </h4>
                <p class="fs-7 text-white text-opacity-75 mb-0">
                    Pusat pemantauan dan pengelolaan dokumentasi media terpadu Kabupaten Pringsewu.
                </p>
            </div>
        </div>
    </div>

    <!-- PUSAT BANTUAN (DROPDOWN / ACCORDION) -->
    <div class="toska-card mb-4">
        <div class="p-3 d-flex justify-content-between align-items-center" 
             data-bs-toggle="collapse" 
             data-bs-target="#collapsePusatBantuan" 
             aria-expanded="false" 
             aria-controls="collapsePusatBantuan" 
             style="cursor: pointer;">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-question-circle-fill text-primary"></i>
                <h6 class="fw-bold mb-0 text-dark" style="font-size: 15px;">Pusat Bantuan & Panduan Fitur</h6>
            </div>
            <span class="badge bg-light text-dark border fw-bold rounded-pill px-3 py-1" style="font-size: 12px;">
                Buka Panduan disini <i class="bi bi-chevron-down ms-1"></i>
            </span>
        </div>

        <div class="collapse" id="collapsePusatBantuan">
            <div class="p-3 pt-0 border-top mt-2">
                <small class="text-muted d-block mb-3">Ringkasan fungsi dan modul yang dapat digunakan dalam sistem SIPEDOK:</small>
                <div class="row g-3">
                    <div class="col-lg-4 col-md-6">
                        <div class="p-3 border rounded bg-light h-100 d-flex align-items-start">
                            <div class="feature-icon-box me-3 text-white" style="background: var(--toska-dark);">
                                <i class="bi bi-speedometer2"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1" style="font-size: 13px;">Statistik & Ringkasan Berkas</h6>
                                <p class="small text-muted mb-0" style="font-size: 12px;">Memantau jumlah total petugas, folder, serta berkas foto dan video secara terpusat.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="p-3 border rounded bg-light h-100 d-flex align-items-start">
                            <div class="feature-icon-box me-3 bg-primary text-white">
                                <i class="bi bi-bar-chart-line"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1" style="font-size: 13px;">Analistik & Grafik Media</h6>
                                <p class="small text-muted mb-0" style="font-size: 12px;">Visualisasi grafis aktivitas unggahan bulanan dan komparasi persentase antara berkas foto dan video.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="p-3 border rounded bg-light h-100 d-flex align-items-start">
                            <div class="feature-icon-box me-3 bg-warning text-dark">
                                <i class="bi bi-calendar-check"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1" style="font-size: 13px;">Monitoring Agenda Kegiatan</h6>
                                <p class="small text-muted mb-0" style="font-size: 12px;">Melihat daftar kegiatan liputan terbaru, status pengerjaan, serta petugas penanggung jawab.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="p-3 border rounded bg-light h-100 d-flex align-items-start">
                            <div class="feature-icon-box me-3 text-purple" style="background: #f3e8ff; color: #6b21a8;">
                                <i class="bi bi-people"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1" style="font-size: 13px;">Manajemen Petugas</h6>
                                <p class="small text-muted mb-0" style="font-size: 12px;">Pengelolaan data pengguna sistem, pembagian tugas liputan, serta hak akses untuk petugas dan staf.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="p-3 border rounded bg-light h-100 d-flex align-items-start">
                            <div class="feature-icon-box me-3 bg-danger text-white">
                                <i class="bi bi-folder-symlink"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1" style="font-size: 13px;">Manajemen Direktori Folder</h6>
                                <p class="small text-muted mb-0" style="font-size: 12px;">Pengelompokan dokumentasi media berdasarkan kategori kegiatan agar terstruktur dan mudah dicari.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="p-3 border rounded bg-light h-100 d-flex align-items-start">
                            <div class="feature-icon-box me-3 bg-success text-white">
                                <i class="bi bi-broadcast"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1" style="font-size: 13px;">Aktivitas Tim Real-Time</h6>
                                <p class="small text-muted mb-0" style="font-size: 12px;">Memantau status login (online/offline) anggota tim serta catatan aktivitas (log) terakhir yang dilakukan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. METRICS STATISTIK DINAMIS (4 CARD: PETUGAS, FOLDER, FOTO, VIDEO) -->
    <div class="row g-3 mb-4">
        <!-- Total Petugas -->
        <div class="col-xl-3 col-md-6 col-12">
            <div class="toska-card toska-card-hover p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold small text-muted" style="font-size: 11px;">PETUGAS</span>
                    <div class="p-2 rounded" style="background: #f3e8ff;">
                        <i class="bi bi-people-fill fs-6" style="color: #7c3aed;"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-0 text-dark">{{ $totalPetugas ?? 0 }}</h3>
                <span class="fw-semibold text-muted" style="font-size: 11px;">Pengguna Aktif</span>
            </div>
        </div>

        <!-- Total Folder -->
        <div class="col-xl-3 col-md-6 col-12">
            <div class="toska-card toska-card-hover p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold small text-muted" style="font-size: 11px;">FOLDER</span>
                    <div class="p-2 rounded" style="background: #fef3c7;">
                        <i class="bi bi-folder-fill fs-6 text-warning"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-0 text-dark">{{ $totalFolder ?? 0 }}</h3>
                <span class="fw-semibold text-muted" style="font-size: 11px;">Direktori File</span>
            </div>
        </div>

        <!-- Total Foto -->
        <div class="col-xl-3 col-md-6 col-12">
            <div class="toska-card toska-card-hover p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold small text-muted" style="font-size: 11px;">FOTO</span>
                    <div class="p-2 rounded" style="background: #ffe4e6;">
                        <i class="bi bi-image-fill fs-6 text-danger"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-0 text-dark">{{ $totalFoto ?? 0 }}</h3>
                <span class="fw-semibold text-muted" style="font-size: 11px;">Berkas Gambar</span>
            </div>
        </div>

        <!-- Total Video -->
        <div class="col-xl-3 col-md-6 col-12">
            <div class="toska-card toska-card-hover p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold small text-muted" style="font-size: 11px;">VIDEO</span>
                    <div class="p-2 rounded" style="background: #e0f2fe;">
                        <i class="bi bi-camera-video-fill fs-6" style="color: #0284c7;"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-0 text-dark">{{ $totalVideo ?? 0 }}</h3>
                <span class="fw-semibold text-muted" style="font-size: 11px;">Rekaman Video</span>
            </div>
        </div>
    </div>

    <!-- 3. GRAFIK ANALISTIK -->
    <div class="row g-3 mb-4">
        <!-- Bar Chart -->
        <div class="col-lg-8">
            <div class="toska-card h-100 p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0 text-dark" style="font-size: 15px;">
                        <i class="bi bi-bar-chart-line-fill me-2" style="color: var(--toska-primary);"></i>Aktivitas Upload Bulanan
                    </h6>
                    <span class="badge-toska">TAHUN {{ date('Y') }}</span>
                </div>
                <div style="height: 220px; position: relative;">
                    <canvas id="uploadChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Donut Chart -->
        <div class="col-lg-4">
            <div class="toska-card h-100 p-3 p-md-4">
                <h6 class="fw-bold mb-3 text-dark" style="font-size: 15px;">
                    <i class="bi bi-pie-chart-fill me-2 text-warning"></i>Proporsi Foto vs Video
                </h6>
                <div class="d-flex flex-column align-items-center justify-content-center">
                    <div style="width: 160px; height: 160px;">
                        <canvas id="pieChartMedia"></canvas>
                    </div>
                    <div class="d-flex justify-content-center gap-3 mt-3 small fw-bold" style="font-size: 12px;">
                        <span class="text-danger"><i class="bi bi-square-fill me-1"></i> Foto ({{ $totalFoto ?? 0 }})</span>
                        <span style="color: #0284c7;"><i class="bi bi-square-fill me-1"></i> Video ({{ $totalVideo ?? 0 }})</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. MONITORING KEGIATAN TERBARU (KLIK BARIS LANGSUNG KE ROUTE) -->
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="toska-card h-100">
                <div class="p-3 border-bottom d-flex justify-content-between align-items-center bg-white" style="border-radius: 12px 12px 0 0;">
                    <h6 class="fw-bold mb-0 text-dark" style="font-size: 15px;">
                        <i class="bi bi-calendar-check-fill me-2" style="color: var(--toska-primary);"></i>Monitoring Kegiatan Terbaru
                    </h6>
                    <a href="{{ route('admin.kegiatan.index') }}" class="btn btn-sm btn-outline-success rounded-pill fw-bold" style="font-size: 12px;">
                        Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-toska align-middle mb-0" style="font-size: 13px;">
                            <thead>
                                <tr>
                                    <th class="ps-3 py-2">NAMA KEGIATAN</th>
                                    <th>PETUGAS LAPANGAN</th>
                                    <th class="text-end pe-3">DETAIL</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($kegiatanTerbaru ?? [] as $kegiatan)
                                @php
                                    $petugasUploader = $kegiatan->folder->user->name 
                                                    ?? $kegiatan->createdBy->name 
                                                    ?? 'Belum Ada Upload';
                                @endphp
                                
                                <!-- BARIS TABEL: KLIK LANGSUNG MENUJU ROUTE KEGIATAN/FOLDER -->
                                <tr class="clickable-row" onclick="window.location.href='{{ route('admin.kegiatan.show', $kegiatan->id) }}';">
                                    <td class="ps-3 py-2">
                                        <div class="fw-bold text-dark">{{ $kegiatan->nama_kegiatan }}</div>
                                        <small class="text-muted" style="font-size: 11px;">
                                            <i class="bi bi-calendar3 me-1"></i>{{ $kegiatan->created_at ? \Carbon\Carbon::parse($kegiatan->created_at)->format('d M Y') : '-' }}
                                        </small>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle me-2 d-flex align-items-center justify-content-center text-white fw-bold" style="width: 24px; height: 24px; background: var(--toska-dark); font-size: 10px;">
                                                {{ strtoupper(substr($petugasUploader, 0, 1)) }}
                                            </div>
                                            <span class="fw-semibold text-secondary">{{ $petugasUploader }}</span>
                                        </div>
                                    </td>
                                    <td class="text-end pe-3">
                                        <span class="btn btn-sm btn-light border text-dark fw-bold rounded-pill px-2 py-1" style="font-size: 12px;">
                                            <i class="bi bi-eye text-primary me-1"></i> Buka
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">
                                        <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                                        Belum ada data kegiatan terbaru.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar: Folder Terbaru & Aktivitas Hari Ini -->
        <div class="col-lg-4">
            <div class="d-flex flex-column gap-3">
                
                <!-- Card 1: Folder Terbaru -->
                <div class="toska-card p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                        <h6 class="fw-bold mb-0 text-dark" style="font-size: 14px;">
                            <i class="bi bi-folder-symlink-fill me-2 text-warning"></i>Folder Terbaru
                        </h6>
                        <a href="{{ route('admin.folder.index') }}" class="small fw-bold text-decoration-none" style="color: var(--toska-dark); font-size: 12px;">
                            Semua <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                    
                    <div class="d-flex flex-column gap-2">
                        @forelse($folderTerbaru ?? [] as $folder)
                        <div class="p-2 rounded bg-light border">
                            <div class="fw-bold text-truncate text-dark" style="font-size: 13px;">
                                <i class="bi bi-folder2-open text-warning me-1"></i> {{ $folder->nama_folder }}
                            </div>
                            <div class="d-flex gap-2 mt-1" style="font-size: 10px;">
                                <span class="badge-rose"><i class="bi bi-image me-1"></i> {{ $folder->foto_count ?? 0 }} Foto</span>
                                <span class="badge-cyan"><i class="bi bi-camera-video me-1"></i> {{ $folder->video_count ?? 0 }} Video</span>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-2 text-muted">
                            <small>Belum ada folder terbaru</small>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Card 2: Aktivitas Hari Ini -->
                <div class="toska-card p-3">
                    <h6 class="fw-bold mb-2 pb-2 border-bottom text-dark" style="font-size: 14px;">
                        <i class="bi bi-activity me-2" style="color: var(--toska-primary);"></i>Aktivitas Hari Ini
                    </h6>
                    <ul class="list-unstyled mb-0 d-flex flex-column gap-2" style="font-size: 13px; color: #334155;">
                        <li class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <span><strong class="text-dark">{{ $folderHariIni ?? 0 }}</strong> Folder dibuat</span>
                        </li>
                        <li class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <span><strong class="text-dark">{{ $fotoHariIni ?? 0 }}</strong> Foto diupload</span>
                        </li>
                        <li class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <span><strong class="text-dark">{{ $videoHariIni ?? 0 }}</strong> Video diupload</span>
                        </li>
                        <li class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <span><strong class="text-dark">{{ $kegiatanSelesaiHariIni ?? 0 }}</strong> Kegiatan selesai</span>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </div>

    <!-- 5. STATUS & AKTIVITAS TIM AKTIF -->
    <div class="toska-card p-3 p-md-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
            <div>
                <h6 class="fw-bold mb-1 text-dark" style="font-size: 15px;">
                    <i class="bi bi-person-lines-fill me-2" style="color: var(--toska-primary);"></i>Status & Aktivitas Tim Aktif
                </h6>
                <small class="text-muted" style="font-size: 12px;">Pantau ketersediaan dan tindakan terkini dari Petugas, Editor, serta Pimpinan.</small>
            </div>
            <span class="badge-toska"><i class="bi bi-broadcast me-1 text-danger"></i> Log Real-time</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-toska align-middle mb-0" style="font-size: 13px;">
                <thead>
                    <tr class="text-muted fw-bold text-uppercase" style="font-size: 11px;">
                        <th class="ps-3 py-2">PENGGUNA / USER</th>
                        <th>PERAN / ROLE</th>
                        <th>STATUS LOGIN</th>
                        <th>AKTIVITAS TERAKHIR</th>
                        <th class="text-end pe-3">WAKTU</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentActivities ?? [] as $log)
                        @php
                            $isOnline = $log->created_at ? \Carbon\Carbon::parse($log->created_at)->gt(\Carbon\Carbon::now('Asia/Jakarta')->subMinutes(5)) : false;
                            $deskripsiAktivitas = $log->description ?? $log->activity ?? $log->aktivitas ?? $log->keterangan ?? 'Melakukan aktivitas sistem';
                        @endphp
                        <tr>
                            <td class="ps-3 py-2">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle me-2 d-flex align-items-center justify-content-center text-white fw-bold" style="width: 28px; height: 28px; background: var(--toska-dark); font-size: 11px;">
                                        {{ strtoupper(substr($log->user->name ?? 'U', 0, 1)) }}
                                    </div>
                                    <div class="d-flex flex-column">
                                        <span class="text-dark fw-bold">{{ $log->user->name ?? 'User Terhapus' }}</span>
                                        <small class="text-muted" style="font-size: 10px;">{{ $log->user->email ?? '-' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    {{ ucfirst($log->user->role ?? 'User') }}
                                </span>
                            </td>
                            <td>
                                @if($isOnline)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1 fw-bold" style="font-size: 11px;">
                                        <span class="online-indicator me-1"></span> Online
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border rounded-pill px-2 py-1 fw-bold" style="font-size: 11px;">
                                        Offline
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="text-dark fw-medium">
                                    {{ $deskripsiAktivitas }}
                                </span>
                            </td>
                            <td class="text-end pe-3 text-muted">
                                <span>
                                    {{ $log->created_at ? \Carbon\Carbon::parse($log->created_at)->locale('id')->settings(['timezone' => 'Asia/Jakarta'])->diffForHumans() : '-' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-3 text-muted">
                                <i class="bi bi-people fs-4 d-block mb-1"></i>
                                Belum ada aktivitas tim tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // --- GRAFIK CHART.JS ---
        Chart.defaults.color = '#334155';
        Chart.defaults.font.weight = '600';

        // Bar Chart (Aktivitas Upload Bulanan)
        const ctxBar = document.getElementById('uploadChart');
        if (ctxBar) {
            const uploadData = @json($dataUploadBulanan ?? array_fill(0, 12, 0));
            new Chart(ctxBar, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                    datasets: [{
                        label: 'Jumlah Upload',
                        data: uploadData,
                        backgroundColor: '#0d9488',
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } }
                }
            });
        }

        // Pie Chart (Media Foto vs Video)
        const ctxPie = document.getElementById('pieChartMedia');
        if (ctxPie) {
            new Chart(ctxPie, {
                type: 'doughnut',
                data: {
                    labels: ['Foto', 'Video'],
                    datasets: [{
                        data: [{{ $totalFoto ?? 0 }}, {{ $totalVideo ?? 0 }}],
                        backgroundColor: ['#e11d48', '#0284c7']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } }
                }
            });
        }
    });
</script>
@endpush