@extends('layouts.app')

@section('title', 'Detail Monitoring Aktivitas - SIPEDOK')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    .monitoring-page {
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #334155;
        padding: 24px;
    }

    .monitoring-page .card-modern {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 3px 8px rgba(15, 23, 42, .03);
    }

    .monitoring-page .section-title {
        font-size: 15px;
        font-weight: 700;
        color: #1e293b;
    }

    .monitoring-page .page-title {
        font-size: 21px;
        font-weight: 700;
        color: #0f172a;
    }

    .monitoring-page .muted-label {
        font-size: 12px;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    .monitoring-page .info-value {
        font-size: 14px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .monitoring-page .btn-cyan {
        background: #0b8a7c;
        border: 1px solid #0b8a7c;
        color: #fff;
        border-radius: 8px;
    }

    .monitoring-page .btn-cyan:hover {
        background: #086b60;
        color: #fff;
    }

    .monitoring-page .btn-outline-cyan {
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #086b60;
        border-radius: 8px;
    }

    .monitoring-page .btn-outline-cyan:hover,
    .monitoring-page .btn-outline-cyan.active {
        background: #0b8a7c;
        border-color: #0b8a7c;
        color: #fff;
    }

    .monitoring-page .stat-card {
        padding: 16px;
        text-align: center;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #fff;
        height: 100%;
    }

    .monitoring-page .stat-card strong {
        display: block;
        font-size: 21px;
        color: #0f172a;
        margin-top: 5px;
    }

    .monitoring-page .stat-card span {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
    }

    /* KARTU DOKUMENTASI */
    .monitoring-page .media-card {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        height: 100%;
        background: #fff;
        transition: .2s;
    }

    .monitoring-page .media-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(15, 23, 42, .08);
    }

    .monitoring-page .media-preview {
        width: 100%;
        height: 160px;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .monitoring-page .media-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .monitoring-page .js-preview {
        cursor: pointer;
    }

    .monitoring-page .media-name {
        font-size: 13px;
        font-weight: 700;
        overflow-wrap: anywhere;
        color: #1e293b;
    }

    .monitoring-page .media-meta {
        font-size: 11px;
        color: #64748b;
    }

    /* TAMPILAN LIST */
    .monitoring-page .media-list-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        margin-bottom: 10px;
        background: #fff;
    }

    .monitoring-page .media-list-item.js-preview:hover {
        background: #f8fafc;
        border-color: #0b8a7c;
    }

    .monitoring-page .media-list-thumb {
        width: 80px;
        height: 65px;
        flex-shrink: 0;
        background: #f1f5f9;
        border-radius: 7px;
        overflow: hidden;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .monitoring-page .media-list-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .monitoring-page .empty-state {
        padding: 40px 15px;
        text-align: center;
        color: #64748b;
    }

    .monitoring-page .empty-state i {
        font-size: 40px;
        color: #94a3b8;
    }

    /* TIMELINE RINGKAS */
    .monitoring-page .timeline {
        padding-left: 8px;
    }

    .monitoring-page .timeline-item {
        position: relative;
        border-left: 2px solid #dbeafe;
        padding: 0 0 16px 17px;
        margin-left: 4px;
    }

    .monitoring-page .timeline-item:last-child {
        border-left-color: transparent;
        padding-bottom: 0;
    }

    .monitoring-page .timeline-dot {
        position: absolute;
        left: -6px;
        top: 3px;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #0b8a7c;
        border: 2px solid #fff;
        box-shadow: 0 0 0 1px #99f6e4;
    }

    .monitoring-page .timeline-time {
        color: #64748b;
        font-size: 11px;
        line-height: 1.5;
    }

    .monitoring-page .timeline-description {
        font-size: 12px;
        line-height: 1.5;
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    .monitoring-page .timeline-user {
        font-size: 12px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 3px;
    }

    .monitoring-page .timeline-log {
        max-height: 540px;
        overflow-y: auto;
        overflow-x: hidden;
        padding-right: 5px;
    }

    .monitoring-page .timeline-log::-webkit-scrollbar {
        width: 5px;
    }

    .monitoring-page .timeline-log::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }

    .monitoring-page .search-control {
        border-radius: 8px;
        border-color: #cbd5e1;
    }

    /* MODAL PREVIEW FULLSCREEN */
    #modalPreviewDokumentasi .modal-dialog {
        width: 100%;
        max-width: 100%;
        height: 100%;
        margin: 0;
    }

    #modalPreviewDokumentasi .modal-content {
        position: relative;
        width: 100%;
        height: 100%;
        min-height: 100vh;
        border: 0;
        border-radius: 0;
        background: #101318;
        overflow: hidden;
    }

    #modalPreviewDokumentasi .preview-header {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        z-index: 10;
        min-height: 60px;
        padding: 10px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        background: rgba(15, 23, 42, .82);
        color: #fff;
    }

    #modalPreviewDokumentasi .preview-title {
        font-size: 14px;
        font-weight: 700;
        overflow-wrap: anywhere;
        padding-right: 10px;
    }

    #modalPreviewDokumentasi .preview-close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 42px;
        height: 42px;
        border: none;
        border-radius: 50%;
        background: rgba(255, 255, 255, .15);
        color: #fff;
        font-size: 22px;
        cursor: pointer;
        transition: background .2s ease;
    }

    #modalPreviewDokumentasi .preview-close:hover {
        background: #dc2626;
    }

    #modalPreviewDokumentasi .preview-stage {
        width: 100%;
        height: 100%;
        min-height: 100vh;
        padding: 76px 20px 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: auto;
        background: #101318;
    }

    #modalPreviewDokumentasi #gambarPreview {
        display: block;
        width: auto;
        height: auto;
        max-width: 100%;
        max-height: calc(100vh - 100px);
        object-fit: contain;
        object-position: center;
        margin: auto;
    }

    #modalPreviewDokumentasi #videoPreview {
        width: auto;
        height: auto;
        max-width: 100%;
        max-height: calc(100vh - 100px);
        object-fit: contain;
        margin: auto;
    }

    #modalPreviewDokumentasi .preview-empty {
        color: #fff;
        text-align: center;
        padding: 30px;
        max-width: 480px;
    }

    #modalPreviewDokumentasi .preview-empty i {
        font-size: 48px;
    }

    #modalPreviewDokumentasi .preview-empty p {
        margin: 12px 0;
    }

    #modalPreviewDokumentasi .preview-loading {
        color: #fff;
        text-align: center;
    }

    @media(max-width: 767px) {
        .monitoring-page {
            padding: 12px;
        }

        .monitoring-page .media-preview {
            height: 125px;
        }

        .monitoring-page .page-title {
            font-size: 18px;
        }

        .monitoring-page .media-list-item {
            gap: 8px;
            padding: 9px;
        }

        .monitoring-page .media-list-thumb {
            width: 65px;
            height: 58px;
        }

        .monitoring-page .timeline-log {
            max-height: 360px;
        }

        #modalPreviewDokumentasi .preview-header {
            padding: 9px 12px;
        }

        #modalPreviewDokumentasi .preview-stage {
            padding: 66px 8px 12px;
        }

        #modalPreviewDokumentasi #gambarPreview,
        #modalPreviewDokumentasi #videoPreview {
            max-width: 100%;
            max-height: calc(100vh - 82px);
        }
    }
</style>

@php
    /*
    |--------------------------------------------------------------------------
    | 1. DATA KEGIATAN DAN DOKUMENTASI
    |--------------------------------------------------------------------------
    */
    $folder = $folder ?? $kegiatan->folder;

    $files = $folder && $folder->dokumentasi
        ? $folder->dokumentasi
        : collect();

    $files = $files->sortByDesc(function ($file) {
        return $file->uploaded_at ?? $file->created_at;
    })->values();

    /*
    |--------------------------------------------------------------------------
    | 2. ROUTE PREVIEW DAN DOWNLOAD
    |--------------------------------------------------------------------------
    */
    $previewRoute = \Illuminate\Support\Facades\Route::has('admin.folder.preview')
        ? 'admin.folder.preview'
        : (
            \Illuminate\Support\Facades\Route::has('petugas.folder.preview')
                ? 'petugas.folder.preview'
                : null
        );

    $downloadRoute = \Illuminate\Support\Facades\Route::has('admin.folder.download')
        ? 'admin.folder.download'
        : (
            \Illuminate\Support\Facades\Route::has('petugas.folder.download')
                ? 'petugas.folder.download'
                : null
        );

    /*
    |--------------------------------------------------------------------------
    | 3. HELPER
    |--------------------------------------------------------------------------
    */
    $formatUkuran = function ($byte) {
        $byte = (float) $byte;

        if ($byte >= 1048576) {
            return number_format($byte / 1048576, 2) . ' MB';
        }

        if ($byte >= 1024) {
            return number_format($byte / 1024, 2) . ' KB';
        }

        return $byte > 0 ? number_format($byte, 0) . ' B' : '-';
    };

    // Deteksi Kategori File secara Presisi
    $tentukanKategori = function ($file, $nama) {
        $tipe = strtolower(trim($file->tipe_file ?? $file->tipe ?? ''));
        $mime = strtolower($file->mime_type ?? $file->mime ?? '');
        $ext  = strtolower(pathinfo($nama, PATHINFO_EXTENSION));

        $extFoto  = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg', 'avif'];
        $extVideo = ['mp4', 'mov', 'webm', 'mkv', 'avi', 'm4v', '3gp'];

        if (
            in_array($ext, $extFoto)
            || in_array($tipe, ['foto', 'gambar', 'image', 'photo', 'img'])
            || in_array($tipe, $extFoto)
            || str_starts_with($mime, 'image/')
        ) {
            return 'foto';
        }

        if (
            in_array($ext, $extVideo)
            || in_array($tipe, ['video', 'vid', 'movie'])
            || in_array($tipe, $extVideo)
            || str_starts_with($mime, 'video/')
        ) {
            return 'video';
        }

        return 'lainnya';
    };

    /*
    |--------------------------------------------------------------------------
    | 4. SIAPKAN DATA ITEM SEKALI SAJA
    |--------------------------------------------------------------------------
    */
    $items = $files->map(function ($file) use ($previewRoute, $downloadRoute, $formatUkuran, $tentukanKategori) {
        $nama = $file->nama_file ?? $file->nama ?? 'Berkas tanpa nama';
        $byte = (float) ($file->ukuran_file ?? $file->ukuran ?? 0);
        $waktu = $file->uploaded_at ?? $file->created_at;

        return [
            'nama'     => $nama,
            'kategori' => $tentukanKategori($file, $nama),
            'byte'     => $byte,
            'ukuran'   => $formatUkuran($byte),
            'waktu'    => $waktu ? \Carbon\Carbon::parse($waktu)->format('d/m/Y H:i') : '-',
            'preview'  => $previewRoute ? route($previewRoute, $file->id) : null,
            'download' => $downloadRoute ? route($downloadRoute, $file->id) : null,
        ];
    });

    $jumlahFoto  = $items->where('kategori', 'foto')->count();
    $jumlahVideo = $items->where('kategori', 'video')->count();
    $totalUkuran = $formatUkuran($items->sum('byte'));
    if ($totalUkuran === '-') {
        $totalUkuran = '0 B';
    }

    $fileTerakhir = $files->first();

    $waktuTerakhir = $fileTerakhir
        ? ($fileTerakhir->uploaded_at ?? $fileTerakhir->created_at)
        : null;

    $logs = collect($logs ?? []);
@endphp

<div class="monitoring-page">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="page-title mb-1">Detail Monitoring Aktivitas</h4>
            <div class="small text-muted">
                Informasi kegiatan dan dokumentasi yang diunggah petugas.
            </div>
        </div>

        <a href="{{ route('admin.kegiatan.index') }}"
           class="btn btn-outline-cyan btn-sm px-3 py-2">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- INFORMASI KEGIATAN --}}
    <div class="card-modern mb-4">
        <div class="p-3 border-bottom">
            <h6 class="section-title mb-0">
                <i class="bi bi-folder-fill text-warning me-2"></i>
                Informasi Kegiatan & Pengunggah
            </h6>
        </div>

        <div class="p-3">
            <div class="row g-4">
                <div class="col-12 col-md-4">
                    <div class="muted-label">Nama Kegiatan</div>
                    <div class="info-value">
                        {{ $kegiatan->nama_kegiatan ?? '-' }}
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="muted-label">Pengunggah / Petugas</div>
                    <div class="info-value">
                        {{ $kegiatan->createdBy->name ?? '-' }}
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="muted-label">Unggahan Terakhir</div>
                    <div class="info-value">
                        {{ $waktuTerakhir
                            ? \Carbon\Carbon::parse($waktuTerakhir)->format('d F Y, H:i') . ' WIB'
                            : '-' }}
                    </div>
                </div>
            </div>

            @if(!$folder)
                <div class="alert alert-warning mt-3 mb-0">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    Folder dokumentasi belum terhubung dengan kegiatan ini.
                </div>
            @endif

            @if(!$previewRoute && $files->isNotEmpty())
                <div class="alert alert-danger mt-3 mb-0">
                    <i class="bi bi-exclamation-octagon me-1"></i>
                    Route pratinjau belum terdaftar (<code>admin.folder.preview</code>).
                </div>
            @endif
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <i class="bi bi-files text-success fs-5"></i>
                <strong>{{ $files->count() }}</strong>
                <span>TOTAL FILE</span>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <i class="bi bi-image text-danger fs-5"></i>
                <strong>{{ $jumlahFoto }}</strong>
                <span>TOTAL FOTO</span>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <i class="bi bi-camera-video text-primary fs-5"></i>
                <strong>{{ $jumlahVideo }}</strong>
                <span>TOTAL VIDEO</span>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <i class="bi bi-hdd-stack text-success fs-5"></i>
                <strong>{{ $totalUkuran }}</strong>
                <span>TOTAL UKURAN PENYIMPANAN</span>
            </div>
        </div>
    </div>

    {{-- GALERI DAN TIMELINE --}}
    <div class="row g-4">

        {{-- DOKUMENTASI KEGIATAN --}}
        <div class="col-12 col-xl-8">
            <div class="card-modern">

                <div class="p-3 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h6 class="section-title mb-0">
                        <i class="bi bi-images text-success me-2"></i>
                        Dokumentasi Kegiatan
                    </h6>

                    <span class="badge bg-secondary rounded-pill">
                        {{ $files->count() }} Berkas
                    </span>
                </div>

                {{-- PENCARIAN DAN FILTER --}}
                <div class="p-3 border-bottom">
                    <div class="row g-2">
                        <div class="col-12 col-lg-5">
                            <input type="search"
                                   id="searchDokumentasi"
                                   class="form-control search-control"
                                   placeholder="Cari nama berkas...">
                        </div>

                        <div class="col-7 col-lg-4">
                            <select id="filterDokumentasi"
                                    class="form-select search-control">
                                <option value="all">Semua Media</option>
                                <option value="foto">Foto</option>
                                <option value="video">Video</option>
                            </select>
                        </div>

                        <div class="col-5 col-lg-3 d-flex justify-content-end gap-2">
                            <button type="button"
                                    id="btnGrid"
                                    class="btn btn-outline-cyan btn-sm active">
                                <i class="bi bi-grid"></i> Grid
                            </button>

                            <button type="button"
                                    id="btnList"
                                    class="btn btn-outline-cyan btn-sm">
                                <i class="bi bi-list-ul"></i> List
                            </button>
                        </div>
                    </div>
                </div>

                <div class="p-3">

                    @if($items->isEmpty())
                        <div class="empty-state">
                            <i class="bi bi-images d-block mb-3"></i>
                            <h6 class="fw-bold text-dark">Belum Ada Dokumentasi</h6>
                            <p class="small mb-0">
                                Belum ada foto atau video pada kegiatan ini.
                            </p>
                        </div>
                    @else

                        {{-- GRID --}}
                        <div id="galeriGrid" class="row g-3">

                            @foreach($items as $item)
                                @php
                                    $bisaPreview = $item['preview'] && in_array($item['kategori'], ['foto', 'video']);
                                @endphp

                                <div class="col-6 col-md-4 item-dokumentasi"
                                     data-name="{{ mb_strtolower($item['nama']) }}"
                                     data-type="{{ $item['kategori'] }}">

                                    <div class="media-card">
                                        <div class="media-preview {{ $bisaPreview ? 'js-preview' : '' }}"
                                             @if($bisaPreview)
                                                 data-url="{{ $item['preview'] }}"
                                                 data-name="{{ $item['nama'] }}"
                                                 data-type="{{ $item['kategori'] }}"
                                             @endif>

                                            @if($item['kategori'] === 'foto' && $item['preview'])
                                                <img src="{{ $item['preview'] }}"
                                                     alt="{{ $item['nama'] }}"
                                                     loading="lazy"
                                                     style="cursor: zoom-in;"
                                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                                <i class="bi bi-image fs-1 text-secondary" style="display: none;"></i>

                                            @elseif($item['kategori'] === 'video')
                                                <i class="bi bi-play-circle fs-1 text-success"></i>

                                            @elseif($item['kategori'] === 'foto')
                                                <i class="bi bi-image fs-1 text-secondary"></i>

                                            @else
                                                <i class="bi bi-file-earmark fs-1 text-secondary"></i>
                                            @endif

                                            <span class="badge bg-white text-dark border position-absolute top-0 start-0 m-2">
                                                {{ ucfirst($item['kategori']) }}
                                            </span>
                                        </div>

                                        <div class="p-2">
                                            <div class="media-name mb-1">
                                                {{ $item['nama'] }}
                                            </div>

                                            <div class="media-meta">
                                                <i class="bi bi-hdd me-1"></i>
                                                {{ $item['ukuran'] }}
                                            </div>

                                            <div class="media-meta mt-1">
                                                <i class="bi bi-clock me-1"></i>
                                                {{ $item['waktu'] }}
                                            </div>

                                            <div class="d-flex gap-2 mt-2">
                                                @if($bisaPreview)
                                                    <button type="button"
                                                            class="btn btn-sm btn-outline-success flex-fill js-preview"
                                                            title="Lihat berkas"
                                                            data-url="{{ $item['preview'] }}"
                                                            data-name="{{ $item['nama'] }}"
                                                            data-type="{{ $item['kategori'] }}">
                                                        <i class="bi bi-eye"></i>
                                                    </button>
                                                @endif

                                                @if($item['download'])
                                                    <a href="{{ $item['download'] }}"
                                                       class="btn btn-sm btn-outline-primary flex-fill"
                                                       title="Unduh berkas">
                                                        <i class="bi bi-download"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        </div>

                        {{-- LIST --}}
                        <div id="galeriList" class="d-none">

                            @foreach($items as $item)
                                @php
                                    $bisaPreview = $item['preview'] && in_array($item['kategori'], ['foto', 'video']);
                                @endphp

                                <div class="media-list-item item-dokumentasi {{ $bisaPreview ? 'js-preview' : '' }}"
                                     data-name="{{ mb_strtolower($item['nama']) }}"
                                     data-type="{{ $item['kategori'] }}"
                                     @if($bisaPreview)
                                         data-url="{{ $item['preview'] }}"
                                         data-name-asli="{{ $item['nama'] }}"
                                     @endif>

                                    <div class="media-list-thumb">
                                        @if($item['kategori'] === 'foto' && $item['preview'])
                                            <img src="{{ $item['preview'] }}"
                                                 alt="{{ $item['nama'] }}"
                                                 loading="lazy"
                                                 title="Klik untuk melihat foto"
                                                 style="cursor: zoom-in;"
                                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                            <i class="bi bi-image fs-2 text-secondary" style="display: none;"></i>

                                        @elseif($item['kategori'] === 'video')
                                            <i class="bi bi-play-circle fs-2 text-success"></i>

                                        @elseif($item['kategori'] === 'foto')
                                            <i class="bi bi-image fs-2 text-secondary"></i>

                                        @else
                                            <i class="bi bi-file-earmark fs-2 text-secondary"></i>
                                        @endif
                                    </div>

                                    <div class="flex-grow-1 overflow-hidden">
                                        <div class="media-name">
                                            {{ $item['nama'] }}
                                        </div>

                                        <div class="media-meta mt-1">
                                            {{ ucfirst($item['kategori']) }} · {{ $item['ukuran'] }}
                                        </div>

                                        <div class="media-meta">
                                            {{ $item['waktu'] }}
                                        </div>
                                    </div>

                                    <div class="d-flex gap-2">
                                        @if($bisaPreview)
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-success js-preview"
                                                    title="Lihat berkas"
                                                    data-url="{{ $item['preview'] }}"
                                                    data-name-asli="{{ $item['nama'] }}"
                                                    data-type="{{ $item['kategori'] }}">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        @endif

                                        @if($item['download'])
                                            <a href="{{ $item['download'] }}"
                                               class="btn btn-sm btn-outline-primary"
                                               title="Unduh berkas">
                                                <i class="bi bi-download"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach

                        </div>

                        {{-- HASIL PENCARIAN KOSONG --}}
                        <div id="hasilKosong" class="empty-state d-none">
                            <i class="bi bi-search d-block mb-3"></i>
                            <h6 class="fw-bold text-dark">Berkas Tidak Ditemukan</h6>
                            <p class="small mb-0">
                                Coba gunakan kata kunci atau filter lainnya.
                            </p>
                        </div>

                    @endif
                </div>
            </div>
        </div>

        {{-- TIMELINE AKTIVITAS --}}
        <div class="col-12 col-xl-4">
            <div class="card-modern">

                <div class="p-3 border-bottom">
                    <h6 class="section-title mb-1">
                        <i class="bi bi-clock-history text-info me-2"></i>
                        Timeline Aktivitas
                    </h6>
                    <small class="text-muted">
                        Riwayat aktivitas pengguna.
                    </small>
                </div>

                <div class="p-3">
                    @if($logs->isNotEmpty())

                        <div class="timeline timeline-log">
                            @foreach($logs as $log)
                                @php
                                    $namaPengguna = data_get($log, 'user.name')
                                        ?? data_get($log, 'user_name')
                                        ?? data_get($log, 'nama_user')
                                        ?? 'Pengguna';

                                    $aksi = data_get($log, 'aktivitas')
                                        ?? data_get($log, 'aksi')
                                        ?? data_get($log, 'action')
                                        ?? 'Melakukan aktivitas';

                                    $deskripsi = data_get($log, 'deskripsi')
                                        ?? data_get($log, 'keterangan')
                                        ?? data_get($log, 'description');

                                    $waktuLog = data_get($log, 'created_at');
                                @endphp

                                <div class="timeline-item">
                                    <span class="timeline-dot"></span>

                                    <div class="timeline-time mb-1">
                                        {{ $waktuLog
                                            ? \Carbon\Carbon::parse($waktuLog)->format('d M Y, H:i')
                                            : '-' }}
                                    </div>

                                    <div class="timeline-user">
                                        {{ $namaPengguna }}
                                    </div>

                                    <div class="timeline-description">
                                        <i class="bi bi-activity text-success me-1"></i>
                                        {{ $aksi }}
                                    </div>

                                    @if($deskripsi)
                                        <div class="timeline-description text-muted fst-italic mt-1">
                                            {{ $deskripsi }}
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                    @else
                        <div class="empty-state">
                            <i class="bi bi-clock-history d-block mb-3"></i>
                            <h6 class="fw-bold text-dark">Belum Ada Aktivitas</h6>
                            <p class="small mb-0">
                                Belum ada data timeline untuk ditampilkan.
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>

{{-- MODAL PREVIEW FULLSCREEN --}}
<div class="modal fade"
     id="modalPreviewDokumentasi"
     tabindex="-1"
     aria-hidden="true"
     data-bs-backdrop="true"
     data-bs-keyboard="true">

    <div class="modal-dialog modal-fullscreen m-0">
        <div class="modal-content">

            <div class="preview-header">
                <div class="preview-title" id="judulPreview">
                    Pratinjau Dokumentasi
                </div>

                <button type="button"
                        class="preview-close"
                        data-bs-dismiss="modal"
                        aria-label="Tutup"
                        title="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="preview-stage">

                {{-- Loading --}}
                <div id="previewLoading" class="preview-loading d-none">
                    <div class="spinner-border text-light" role="status"></div>
                    <div class="mt-2 small">Memuat pratinjau...</div>
                </div>

                <img id="gambarPreview"
                     src=""
                     alt=""
                     class="d-none">

                <video id="videoPreview"
                       controls
                       playsinline
                       class="d-none">
                    Browser tidak mendukung pemutaran video.
                </video>

                {{-- Jenis berkas tidak didukung --}}
                <div id="previewTidakTersedia"
                     class="preview-empty d-none">
                    <i class="bi bi-file-earmark-x"></i>
                    <p>Pratinjau tidak tersedia untuk jenis berkas ini.</p>
                </div>

                {{-- Gagal memuat --}}
                <div id="previewError"
                     class="preview-empty d-none">
                    <i class="bi bi-exclamation-triangle"></i>
                    <p id="previewErrorText">
                        Berkas gagal dimuat. Periksa koneksi internet Anda atau coba lagi.
                    </p>
                    <a id="previewErrorLink"
                       href="#"
                       target="_blank"
                       rel="noopener"
                       class="btn btn-light btn-sm">
                        <i class="bi bi-box-arrow-up-right me-1"></i>
                        Buka di tab baru
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchDokumentasi');
    const filterInput = document.getElementById('filterDokumentasi');

    const grid = document.getElementById('galeriGrid');
    const list = document.getElementById('galeriList');

    const btnGrid = document.getElementById('btnGrid');
    const btnList = document.getElementById('btnList');

    const hasilKosong = document.getElementById('hasilKosong');

    let mode = 'grid';

    function filterDokumentasi() {
        const keyword = (searchInput?.value || '').toLowerCase().trim();
        const tipe = filterInput?.value || 'all';

        [grid, list].forEach(function (container) {
            if (!container) return;

            let jumlah = 0;

            container.querySelectorAll('.item-dokumentasi').forEach(function (item) {
                const nama = item.dataset.name || '';
                const kategori = item.dataset.type || '';

                const cocok = nama.includes(keyword)
                    && (tipe === 'all' || tipe === kategori);

                item.classList.toggle('d-none', !cocok);

                if (cocok) jumlah++;
            });

            if (container === (mode === 'grid' ? grid : list) && hasilKosong) {
                hasilKosong.classList.toggle('d-none', jumlah > 0);
            }
        });
    }

    function ubahTampilan(tampilan) {
        mode = tampilan;

        grid?.classList.toggle('d-none', mode !== 'grid');
        list?.classList.toggle('d-none', mode !== 'list');

        btnGrid?.classList.toggle('active', mode === 'grid');
        btnList?.classList.toggle('active', mode === 'list');

        filterDokumentasi();
    }

    searchInput?.addEventListener('input', filterDokumentasi);
    filterInput?.addEventListener('change', filterDokumentasi);
    btnGrid?.addEventListener('click', function () { ubahTampilan('grid'); });
    btnList?.addEventListener('click', function () { ubahTampilan('list'); });

    /*
    |--------------------------------------------------------------------------
    | MODAL PREVIEW
    |--------------------------------------------------------------------------
    */
    const modalElement = document.getElementById('modalPreviewDokumentasi');

    if (modalElement && modalElement.parentElement !== document.body) {
        document.body.appendChild(modalElement);
    }

    const gambar = document.getElementById('gambarPreview');
    const video = document.getElementById('videoPreview');
    const judul = document.getElementById('judulPreview');
    const loading = document.getElementById('previewLoading');
    const tidakTersedia = document.getElementById('previewTidakTersedia');
    const errorBox = document.getElementById('previewError');
    const errorText = document.getElementById('previewErrorText');
    const errorLink = document.getElementById('previewErrorLink');

    function resetPreview() {
        gambar.onload = null;
        gambar.onerror = null;
        video.onloadeddata = null;
        video.onerror = null;

        gambar.classList.add('d-none');
        video.classList.add('d-none');
        loading.classList.add('d-none');
        tidakTersedia.classList.add('d-none');
        errorBox.classList.add('d-none');

        gambar.removeAttribute('src');
        gambar.alt = '';

        video.pause();
        video.removeAttribute('src');
        video.load();
    }

    function tampilkanError(url, pesan) {
        loading.classList.add('d-none');
        gambar.classList.add('d-none');
        video.classList.add('d-none');

        errorText.textContent = pesan
            || 'Berkas gagal dimuat. Periksa koneksi internet Anda atau coba lagi.';

        if (url) {
            errorLink.href = url;
            errorLink.classList.remove('d-none');
        } else {
            errorLink.classList.add('d-none');
        }

        errorBox.classList.remove('d-none');
    }

    window.bukaPreview = function (url, nama, tipe) {
        if (!modalElement || typeof bootstrap === 'undefined') {
            console.error('Modal Bootstrap tidak ditemukan.');
            return;
        }

        const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
        const jenis = (tipe || '').toLowerCase();

        resetPreview();
        judul.textContent = nama || 'Pratinjau Dokumentasi';

        if (!url) {
            tampilkanError(null, 'URL pratinjau tidak tersedia untuk berkas ini.');
        } else if (jenis === 'foto') {
            loading.classList.remove('d-none');

            gambar.onload = function () {
                loading.classList.add('d-none');
                gambar.classList.remove('d-none');
            };

            gambar.onerror = function () {
                tampilkanError(url, 'Gambar gagal dimuat. Periksa koneksi internet atau route pratinjau, lalu coba lagi.');
            };

            gambar.alt = nama || 'Foto dokumentasi';
            gambar.src = url;

        } else if (jenis === 'video') {
            loading.classList.remove('d-none');

            video.onloadeddata = function () {
                loading.classList.add('d-none');
                video.classList.remove('d-none');
            };

            video.onerror = function () {
                tampilkanError(url, 'Video gagal dimuat. Periksa koneksi internet atau route pratinjau, lalu coba lagi.');
            };

            video.src = url;
            video.load();

        } else {
            tidakTersedia.classList.remove('d-none');
        }

        modal.show();
    };

    modalElement?.addEventListener('hidden.bs.modal', resetPreview);

    /*
    |--------------------------------------------------------------------------
    | KLIK PREVIEW
    |--------------------------------------------------------------------------
    */
    document.addEventListener('click', function (e) {
        if (e.target.closest('a[href]')) {
            return;
        }

        const el = e.target.closest('.js-preview');

        if (!el) {
            return;
        }

        const nama = el.dataset.nameAsli || el.dataset.name;
        window.bukaPreview(el.dataset.url, nama, el.dataset.type);
    });

    filterDokumentasi();
});
</script>
@endpush

@endsection