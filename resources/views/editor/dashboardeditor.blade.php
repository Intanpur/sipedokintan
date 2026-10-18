
@extends('layouts.app')

@section('title', 'Dashboard Editor')

@section('content')

<!-- Import Font Plus Jakarta Sans -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    :root {
        --toska-primary: #0d9488;
        --toska-dark: #0f766e;
        --font-sans: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    body, .editor-page-wrapper {
        font-family: var(--font-sans) !important;
    }

    /* BANNER EDITOR */
    .welcome-banner {
        background-color: #0d9488 !important;
        color: #ffffff;
        border-radius: 12px;
        border: none;
        box-shadow: none;
    }

    .welcome-banner h4 {
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 6px;
        color: #ffffff;
        letter-spacing: -0.2px;
    }

    .welcome-banner p {
        font-size: 13.5px;
        opacity: 0.92;
        margin: 0;
        line-height: 1.5;
        color: #ffffff;
    }

    /* PUSAT BANTUAN & PANDUAN FITUR */
    .help-guide-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
    }

    .help-guide-header {
        cursor: pointer;
        user-select: none;
    }

    .btn-toggle-guide {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #334155;
        font-size: 12px;
        font-weight: 600;
        padding: 4px 14px;
        border-radius: 50px;
        transition: all 0.2s ease;
    }

    .btn-toggle-guide:hover {
        background: #f8fafc;
        border-color: #94a3b8;
    }

    .guide-item-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 16px;
        height: 100%;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .guide-item-icon {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    /* STAT CARD */
    .dashboard-stat-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        transition: all .2s ease-in-out;
        min-height: 110px;
    }

    .dashboard-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15,23,42,.06) !important;
    }

    .dashboard-stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }

    .icon-folder {
        background: #fef3c7;
        color: #d97706;
    }

    .icon-photo {
        background: #e0f2fe;
        color: #0284c7;
    }

    .icon-zip {
        background: #fce7f3;
        color: #db2777;
    }

    .icon-status {
        background: #dcfce7;
        color: #16a34a;
    }

    .dashboard-stat-title {
        color: #64748b;
        font-size: .82rem;
        font-weight: 600;
    }

    .dashboard-stat-number {
        color: #1e293b;
        font-size: 1.65rem;
        font-weight: 700;
        line-height: 1.2;
    }

    /* MONITORING & TABEL */
    .monitoring-card {
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        background: #fff;
    }

    .monitoring-card .card-header {
        border-bottom: 1px solid #e2e8f0;
        background: #fff;
    }

    .btn-see-all {
        background: #0d9488 !important;
        border-color: #0d9488 !important;
        color: #fff !important;
    }

    .btn-see-all:hover {
        background: #0f766e !important;
        border-color: #0f766e !important;
        color: #fff !important;
    }

    .section-title-sm {
        font-size: 13.5px !important;
        font-weight: 700 !important;
        letter-spacing: .4px;
        color: #1e293b;
    }

    .table-green-header thead {
        background: #f8fafc;
    }

    .table-green-header th {
        color: #64748b !important;
        font-size: 11px;
        letter-spacing: .4px;
        text-transform: uppercase;
        font-weight: 700;
        padding: 14px 18px;
    }

    .table-green-header tbody td {
        color: #334155;
        font-size: 13px;
        padding: 14px 18px;
    }

    .tr-clickable {
        cursor: pointer;
        user-select: none;
        transition: background-color 0.15s ease;
    }

    .tr-clickable:hover {
        background-color: #f0fdfa !important;
    }

    .file-count-badge {
        background: #f1f5f9 !important;
        color: #475569 !important;
        border: 1px solid #e2e8f0 !important;
        font-size: 11px;
        font-weight: 500;
        padding: 5px 12px !important;
    }

    .btn-zip-compact {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 5px !important;
        white-space: nowrap !important;
        padding: 5px 14px !important;
        font-size: 11.5px !important;
        font-weight: 700 !important;
        border-radius: 50px !important;
    }
</style>

<div class="editor-page-wrapper">

    {{-- 1. WELCOME BANNER --}}
    <div class="card welcome-banner p-4 mb-3">
        <div>
            <h4 class="fw-bold">
                Selamat Datang, {{ Auth::user()->name ?? 'Editor' }} 
            </h4>
            <p>
                Silakan cek berkas dan dokumentasi pilihan pimpinan yang perlu ditindak lanjuti hari ini.
            </p>
        </div>
    </div>

    {{-- 2. PUSAT BANTUAN & PANDUAN FITUR --}}
    <div class="card help-guide-card shadow-sm mb-4">
        <div class="card-body p-3">
            <div
                class="d-flex align-items-center justify-content-between help-guide-header"
                data-bs-toggle="collapse"
                data-bs-target="#collapseGuide"
                aria-expanded="false"
            >
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-question-circle-fill text-primary fs-5"></i>
                    <h6 class="fw-bold text-dark mb-0" style="font-size: 14px;">
                        Pusat Bantuan & Panduan Fitur
                    </h6>
                </div>

                <button type="button" class="btn btn-toggle-guide d-flex align-items-center gap-1">
                    <span>Buka Panduan disini</span>
                    <i class="bi bi-chevron-down" id="guideChevron"></i>
                </button>
            </div>

            <div class="collapse mt-3" id="collapseGuide">
                <p class="text-muted small mb-3">
                    Ringkasan fungsi dan modul yang dapat digunakan dalam sistem SIPEDOK:
                </p>

                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="guide-item-box">
                            <div class="guide-item-icon bg-success bg-opacity-10 text-success">
                                <i class="bi bi-folder-check"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1" style="font-size: 13px;">
                                    Folder Pilihan Pimpinan
                                </h6>
                                <p class="text-muted mb-0" style="font-size: 12px; line-height: 1.4;">
                                    Memantau daftar folder dan jumlah berkas foto/video yang telah disetujui pimpinan.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="guide-item-box">
                            <div class="guide-item-icon bg-warning bg-opacity-10 text-warning">
                                <i class="bi bi-chat-left-text-fill"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1" style="font-size: 13px;">
                                    Catatan & Instruksi Pimpinan
                                </h6>
                                <p class="text-muted mb-0" style="font-size: 12px; line-height: 1.4;">
                                    Melihat catatan khusus atau instruksi yang diberikan oleh pimpinan pada setiap folder.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="guide-item-box">
                            <div class="guide-item-icon bg-info bg-opacity-10 text-info">
                                <i class="bi bi-download"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1" style="font-size: 13px;">
                                    Unduh Berkas & ZIP
                                </h6>
                                <p class="text-muted mb-0" style="font-size: 12px; line-height: 1.4;">
                                    Mengunduh semua foto/video sekaligus dalam format ZIP atau unduh satu per satu secara langsung.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. STATISTIK CARDS --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card dashboard-stat-card shadow-sm p-3">
                <div class="d-flex align-items-center justify-content-between h-100">
                    <div>
                        <span class="dashboard-stat-title">Total Folder Masuk</span>
                        <h2 class="dashboard-stat-number mb-0 mt-1">
                            {{ $folders->count() }}
                        </h2>
                    </div>
                    <div class="dashboard-stat-icon icon-folder">
                        <i class="bi bi-folder-symlink-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card dashboard-stat-card shadow-sm p-3">
                <div class="d-flex align-items-center justify-content-between h-100">
                    <div>
                        <span class="dashboard-stat-title">Berkas Terpilih (ACC)</span>

                        @php
                            $totalFile = 0;

                            foreach ($folders as $f) {
                                $totalFile += $f->dokumentasi
                                    ->whereIn('status', ['dipilih', 'editing', 'selesai'])
                                    ->count();
                            }
                        @endphp

                        <h2 class="dashboard-stat-number mb-0 mt-1">
                            {{ $totalFile }}
                        </h2>
                    </div>
                    <div class="dashboard-stat-icon icon-photo">
                        <i class="bi bi-images"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card dashboard-stat-card shadow-sm p-3">
                <div class="d-flex align-items-center justify-content-between h-100">
                    <div>
                        <span class="dashboard-stat-title">Siap Diunduh</span>
                        <h2 class="dashboard-stat-number mb-0 mt-1">
                            {{ $folders->count() }}
                            <small class="fs-6 text-muted fw-normal">ZIP</small>
                        </h2>
                    </div>
                    <div class="dashboard-stat-icon icon-zip">
                        <i class="bi bi-file-earmark-zip-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card dashboard-stat-card shadow-sm p-3">
                <div class="d-flex align-items-center justify-content-between h-100">
                    <div>
                        <span class="dashboard-stat-title">Status Sistem</span>
                        <h2 class="dashboard-stat-number mb-0 mt-1 text-success fs-5">
                            <i class="bi bi-check-circle-fill me-1"></i> Aktif
                        </h2>
                    </div>
                    <div class="dashboard-stat-icon icon-status">
                        <i class="bi bi-person-check-fill"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- 4. KONTEN UTAMA --}}
    <div class="row g-4">

        {{-- TABEL FOLDER PILIHAN TERBARU --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm monitoring-card">

                <div class="card-header py-3 px-4 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-clock-history fs-6" style="color: #0d9488;"></i>
                        <span class="section-title-sm text-uppercase">
                            Folder Pilihan Terbaru
                        </span>
                    </div>

                    <a
                        href="{{ route('editor.editing.index') }}"
                        class="btn btn-sm btn-see-all rounded-pill px-3 fw-semibold"
                        style="font-size: 12px;"
                    >
                        Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 table-green-header">

                            <thead>
                                <tr>
                                    <th>NAMA FOLDER</th>
                                    <th class="text-center">BERKAS TERPILIH</th>
                                    <th class="text-center">TANGGAL</th>
                                    <th class="text-center" width="110">AKSI</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($folders->take(5) as $folder)

                                    @php
                                        $filesACC = $folder->dokumentasi->filter(function ($file) {
                                            return in_array(
                                                strtolower($file->status),
                                                ['dipilih', 'editing', 'selesai']
                                            );
                                        });
                                    @endphp

                                    {{-- PERBAIKAN KLIK FOLDER:
                                         Gunakan ID FolderDokumentasi dan buka halaman detail.
                                         Tidak lagi diarahkan ke daftar seluruh Tugas Editing. --}}
                                    <tr
                                        class="tr-clickable"
                                        onclick="window.location.href='{{ route('editor.editing.show', $folder->id) }}'"
                                        title="Buka isi folder {{ $folder->nama_folder }}"
                                    >
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <i class="bi bi-folder-fill text-warning fs-5"></i>
                                                <span class="fw-bold text-dark">
                                                    {{ $folder->nama_folder }}
                                                </span>
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            <span class="badge file-count-badge rounded-pill">
                                                <i class="bi bi-images me-1"></i>
                                                {{ $filesACC->count() }} File
                                            </span>
                                        </td>

                                        <td class="text-center small text-muted">
                                            {{ \Carbon\Carbon::parse($folder->created_at)->translatedFormat('d M Y') }}
                                        </td>

                                        <td class="text-center" onclick="event.stopPropagation();">
                                            <a
                                                href="{{ route('editor.downloadZip', $folder->id) }}"
                                                class="btn btn-warning text-dark btn-zip-compact shadow-sm"
                                            >
                                                <i class="bi bi-download"></i> ZIP
                                            </a>
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">
                                            <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                                            Belum ada folder dokumentasi masuk.
                                        </td>
                                    </tr>

                                @endforelse
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- SIDEBAR: INSTRUKSI PIMPINAN TERAKHIR --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm monitoring-card h-100">

                <div class="card-header py-3 px-4 d-flex align-items-center justify-content-between">
                    <h6 class="fw-bold mb-0 text-danger" style="font-size: 13.5px;">
                        <i class="bi bi-chat-left-quote-fill me-2"></i>
                        Instruksi Pimpinan Terakhir
                    </h6>

                    @if($instruksiTerakhir)
                        <small class="text-muted" style="font-size: 11px;">
                            <i class="bi bi-clock me-1"></i>
                            {{ \Carbon\Carbon::parse($instruksiTerakhir->updated_at)->diffForHumans() }}
                        </small>
                    @endif
                </div>

                <div class="card-body p-4">

                    @if($instruksiTerakhir)

                        <div
                            class="d-flex align-items-start"
                            style="cursor: pointer;"
                            onclick="window.location.href='{{ route('editor.editing.show', $instruksiTerakhir->folder_id) }}'"
                            title="Buka isi folder {{ $instruksiTerakhir->folder->nama_folder ?? '' }}"
                        >
                            <div class="badge bg-danger bg-opacity-10 text-danger p-2 rounded-circle me-3 flex-shrink-0">
                                <i class="bi bi-exclamation-lg fs-4"></i>
                            </div>

                            <div>
                                <span class="badge bg-secondary mb-2" style="font-size: 11px;">
                                    Folder: {{ $instruksiTerakhir->folder->nama_folder ?? '-' }}
                                </span>

                                <p class="text-dark fw-semibold mb-0" style="font-size: 13.5px; line-height: 1.5;">
                                    "{{ $instruksiTerakhir->instruksi_edit }}"
                                </p>
                            </div>
                        </div>

                    @else

                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-chat-square-dots fs-1 d-block mb-2 text-secondary"></i>
                            <p class="mb-0 small">
                                Tidak ada instruksi khusus dari pimpinan saat ini.
                            </p>
                        </div>

                    @endif

                </div>
            </div>
        </div>

    </div>

</div>

<script>
    const guideElement = document.getElementById('collapseGuide');
    const guideChevron = document.getElementById('guideChevron');

    if (guideElement && guideChevron) {
        guideElement.addEventListener('show.bs.collapse', function () {
            guideChevron.classList.replace(
                'bi-chevron-down',
                'bi-chevron-up'
            );
        });

        guideElement.addEventListener('hide.bs.collapse', function () {
            guideChevron.classList.replace(
                'bi-chevron-up',
                'bi-chevron-down'
            );
        });
    }
</script>

@endsection
