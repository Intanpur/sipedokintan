@extends('layouts.app')

@section('title', 'Detail Folder - SIPEDOK')

@section('content')

<style>
:root{
    --cyan-primary:#00b4a2;
    --cyan-dark:#007a6e;
    --cyan-hover:#009b8f;
    --cyan-light:rgba(0,180,162,.08);
    --cyan-glow:rgba(0,180,162,.2);
    --border-color:#e2e8f0;
}

.folder-page{min-height:100vh}
.drive-header{background:#fff;border:1px solid #e2e8f0;border-radius:18px;padding:20px 24px;box-shadow:0 3px 12px rgba(15,23,42,.04)}
.folder-header-icon{width:52px;height:52px;border-radius:14px;display:flex;align-items:center;justify-content:center;background:#f8fafc;color:#f59e0b;border:1px solid #e5e7eb;flex-shrink:0}
.folder-header-icon i{font-size:27px}
.folder-title{font-size:22px;font-weight:700;color:#1e293b;margin:0}
.folder-meta{display:flex;align-items:center;flex-wrap:wrap;gap:14px;margin-top:5px;color:#64748b;font-size:12px}
.folder-meta-item{display:inline-flex;align-items:center;gap:4px}
.folder-meta-item i{font-size:13px}
.folder-count{color:#64748b;font-weight:500}

.btn-cyan{background:linear-gradient(135deg,var(--cyan-primary),var(--cyan-dark));color:#fff!important;border:none;font-weight:700;box-shadow:0 4px 12px var(--cyan-glow);transition:.2s}
.btn-cyan:hover{color:#fff!important;transform:translateY(-1px);box-shadow:0 6px 18px rgba(0,180,162,.3)}

.file-toolbar{background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:12px 14px;box-shadow:0 3px 12px rgba(15,23,42,.035)}
.search-wrapper{position:relative}
.search-wrapper .search-icon{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:14px;z-index:3;transition:.2s}
.search-input{height:38px;padding-left:38px!important;padding-right:14px!important;border:1px solid #dbe2ea!important;border-radius:9px!important;background:#fff!important;font-size:12px;box-shadow:none!important;transition:.2s}
.search-input:hover,.search-input:focus{border-color:var(--cyan-primary)!important}
.search-input:focus{box-shadow:0 0 0 3px rgba(0,180,162,.1)!important}
.search-wrapper:focus-within .search-icon{color:var(--cyan-primary)}

.file-filter-tabs{display:flex;align-items:center;gap:5px}
.file-filter-btn{display:inline-flex;align-items:center;justify-content:center;gap:4px;height:27px;padding:3px 9px;border-radius:5px;border:1px solid #b8c5d1;background:#fff;color:#475569;font-size:10px;font-weight:600;line-height:1;cursor:pointer;white-space:nowrap;transition:.18s}
.file-filter-btn i{font-size:10px}
.file-filter-btn.active,.file-filter-btn:hover{background:var(--cyan-primary);border-color:var(--cyan-primary);color:#fff;box-shadow:0 2px 6px rgba(0,180,162,.18)}
.file-filter-btn.active:hover{background:var(--cyan-dark);border-color:var(--cyan-dark)}

.sort-wrapper{display:flex;align-items:center;justify-content:flex-end;gap:7px}
.sort-label{font-size:11px;color:#94a3b8;white-space:nowrap}
.sort-select{width:auto;min-width:115px;height:34px;border:1px solid #dbe2ea;border-radius:8px;background:#fff;color:#475569;font-size:11px;font-weight:600;cursor:pointer;box-shadow:none!important}
.sort-select:hover,.sort-select:focus{border-color:var(--cyan-primary)}

.view-buttons{display:flex;align-items:center;gap:3px}
.view-btn{width:32px;height:32px;border:1px solid #e2e8f0;background:#fff;color:#94a3b8;border-radius:8px;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:.2s}
.view-btn:hover,.view-btn.active{color:var(--cyan-dark);border-color:var(--cyan-primary)}
.view-btn.active{background:var(--cyan-light)}

.file-card{background:#fff;border:1px solid var(--border-color);border-radius:15px;transition:.2s;user-select:none;position:relative;overflow:hidden}
.file-card:hover{border-color:var(--cyan-primary);box-shadow:0 8px 22px rgba(0,180,162,.12);transform:translateY(-2px)}
.file-thumbnail{height:145px;background:#f8fafc;display:flex;align-items:center;justify-content:center;overflow:hidden;position:relative;cursor:pointer}
.file-thumbnail img,.file-thumbnail video{width:100%;height:100%;object-fit:cover;transition:.25s}
.file-card:hover .file-thumbnail img,.file-card:hover .file-thumbnail video{transform:scale(1.025)}

.video-play-icon{position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);width:46px;height:46px;border-radius:50%;background:rgba(0,0,0,.48);color:#fff;display:flex;align-items:center;justify-content:center;pointer-events:none;transition:.2s}
.file-card:hover .video-play-icon{background:rgba(0,180,162,.9);transform:translate(-50%,-50%) scale(1.05)}

.file-type-label{position:absolute;top:9px;left:9px;z-index:5;font-size:9px;font-weight:700;letter-spacing:.4px;color:#64748b;background:rgba(255,255,255,.92);padding:4px 7px;border-radius:6px;border:1px solid rgba(226,232,240,.9);pointer-events:none}
.card-actions-overlay{position:absolute;top:8px;right:8px;z-index:20}
.btn-dots{width:31px;height:31px;border-radius:50%;background:rgba(255,255,255,.95);border:1px solid #e2e8f0;display:flex;align-items:center;justify-content:center;color:#64748b;cursor:pointer;transition:.2s;box-shadow:0 2px 6px rgba(15,23,42,.08)}
.btn-dots:hover{color:#fff;background:var(--cyan-primary);border-color:var(--cyan-primary);transform:scale(1.04)}

.dropdown-menu{min-width:155px;border:1px solid #e2e8f0!important;box-shadow:0 10px 25px rgba(15,23,42,.14)!important;z-index:9999!important}
.dropdown-item{font-size:12px;transition:.15s}
.dropdown-item:hover{background:rgba(0,180,162,.08);color:var(--cyan-dark)}

.inline-name-input{transition:.2s;border-radius:6px;padding:2px 6px!important}
.inline-name-input:hover{background:rgba(0,180,162,.08)!important;cursor:pointer}
.inline-name-input:focus{background:#fff!important;border:1px solid var(--cyan-primary)!important;box-shadow:0 0 0 3px rgba(0,180,162,.1)!important}

#listView{background:#fff;border:1px solid var(--border-color);border-radius:15px;overflow:visible!important}
#listView .table-responsive{overflow-x:auto!important;overflow-y:visible!important;border-radius:15px}
#listView table{min-width:760px}
#listView thead th{background:#f8fafc;color:#64748b;font-size:10px;text-transform:uppercase;letter-spacing:.04em;font-weight:700;padding:13px 15px;border-bottom:1px solid #e2e8f0;white-space:nowrap}
#listView tbody td{padding:13px 15px;border-bottom:1px solid #f1f5f9;font-size:12px;vertical-align:middle}
#listView tbody tr{cursor:pointer;transition:.15s}
#listView tbody tr:hover{background:rgba(0,180,162,.045)}
#listView tbody tr:last-child td{border-bottom:none}
#listView .action-column{width:90px;min-width:90px;text-align:right}
#listView .action-wrapper{position:relative;display:flex;justify-content:flex-end;align-items:center}
#listView .action-wrapper .dropdown-menu{z-index:99999!important}
#listView .file-name-wrapper{max-width:320px}
#listView .file-name-input{max-width:300px}
#listView .clickable-file{cursor:pointer}

.empty-state{background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:60px 20px;text-align:center}
.empty-state i{font-size:52px;color:#cbd5e1}

/* FULLSCREEN PREVIEW */
.media-preview-overlay{position:fixed;inset:0;width:100vw;height:100vh;background:rgba(0,0,0,.94);z-index:999999;display:none;align-items:center;justify-content:center;padding:55px 35px 35px;animation:previewFadeIn .18s ease}
.media-preview-overlay.show{display:flex}
@keyframes previewFadeIn{from{opacity:0}to{opacity:1}}

.preview-close{position:fixed;top:18px;right:22px;width:42px;height:42px;border-radius:50%;border:1px solid rgba(255,255,255,.25);background:rgba(255,255,255,.12);color:#fff;display:flex;align-items:center;justify-content:center;font-size:20px;cursor:pointer;z-index:1000003;transition:.2s}
.preview-close:hover{background:var(--cyan-primary);border-color:var(--cyan-primary);transform:rotate(90deg)}

.preview-title{position:fixed;top:23px;left:25px;max-width:calc(100vw - 120px);color:rgba(255,255,255,.85);font-size:13px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;z-index:1000000}
.preview-content{max-width:96vw;max-height:88vh;display:flex;align-items:center;justify-content:center;position:relative;z-index:999999}
.preview-content img{max-width:96vw;max-height:88vh;width:auto;height:auto;object-fit:contain;border-radius:5px;box-shadow:0 15px 50px rgba(0,0,0,.4)}
.preview-content video{max-width:96vw;max-height:88vh;width:auto;height:auto;border-radius:5px;background:#000;box-shadow:0 15px 50px rgba(0,0,0,.4)}

/* Tombol navigasi preview */
.preview-nav{position:fixed;top:50%;transform:translateY(-50%);width:48px;height:48px;border-radius:50%;border:1px solid rgba(255,255,255,.28);background:rgba(255,255,255,.13);color:#fff;display:flex;align-items:center;justify-content:center;font-size:23px;cursor:pointer;z-index:1000002;transition:background .2s,transform .2s,opacity .2s}
.preview-nav:hover{background:var(--cyan-primary);border-color:var(--cyan-primary);transform:translateY(-50%) scale(1.07)}
.preview-nav:disabled{opacity:.3;cursor:not-allowed}
.preview-nav:disabled:hover{background:rgba(255,255,255,.13);border-color:rgba(255,255,255,.28);transform:translateY(-50%)}
.preview-prev{left:22px}
.preview-next{right:22px}

.detail-modal-card{border:none;border-radius:16px;overflow:hidden}
.detail-modal-header{background:#fff;border-bottom:1px solid #e2e8f0;padding:16px 20px}
.detail-modal-title{font-size:16px;font-weight:700;color:#1e293b}
.detail-row{display:flex;align-items:flex-start;justify-content:space-between;gap:20px;padding:10px 0;border-bottom:1px solid #f1f5f9;font-size:12px}
.detail-row:last-child{border-bottom:none}
.detail-label{color:#94a3b8;white-space:nowrap}
.detail-value{color:#334155;font-weight:600;text-align:right;word-break:break-word}

.upload-file-list{max-height:180px;overflow-y:auto}
.upload-file-item{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:8px 4px;border-bottom:1px solid #f1f5f9;font-size:12px}
.upload-file-item:last-child{border-bottom:none}

.pagination-wrap{margin-top:25px;margin-bottom:10px}
.pagination-wrap .pagination{margin-bottom:0}
.pagination-wrap .page-link{color:var(--cyan-dark);border-color:#e2e8f0;font-size:12px;min-width:34px;text-align:center}
.pagination-wrap .page-item.active .page-link{background:var(--cyan-primary);border-color:var(--cyan-primary);color:#fff}
.pagination-wrap .page-link:hover{color:#fff;background:var(--cyan-primary);border-color:var(--cyan-primary)}

@media(max-width:992px){
    .file-filter-tabs{justify-content:flex-start}
    .sort-wrapper{justify-content:flex-start}
}
@media(max-width:768px){
    .drive-header{padding:17px}
    .folder-title{font-size:19px}
    .folder-meta{gap:9px}
    .file-toolbar{padding:12px}
    .sort-wrapper{justify-content:space-between}
    .preview-close{top:12px;right:12px}
    .preview-title{top:22px;left:15px;max-width:calc(100vw - 75px)}
    .preview-content img,.preview-content video{max-width:100vw;max-height:82vh}
    .preview-nav{width:40px;height:40px;font-size:19px}
    .preview-prev{left:10px}
    .preview-next{right:10px}
}
</style>

<div class="container-fluid py-4 px-4 folder-page">

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4">
    <i class="bi bi-check-circle-fill me-2"></i>
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif
{{-- TOMBOL KEMBALI DI POJOK KANAN ATAS --}}
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('petugas.kegiatan.index') }}"
       class="btn btn-secondary rounded-pill px-4 py-2 fw-bold text-white text-decoration-none shadow-sm d-inline-flex align-items-center gap-2">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

{{-- HEADER CARD --}}
<div class="drive-header mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="folder-header-icon"><i class="bi bi-folder-fill"></i></div>
            <div>
                <h3 class="folder-title">{{ $folder->nama_folder }}</h3>
                <div class="folder-meta">
                    <span class="folder-meta-item">
                        <i class="bi bi-geo-alt text-danger"></i>
                        {{ $folder->kegiatan->lokasi ?? 'Lokasi tidak diisi' }}
                    </span>
                    <span class="folder-meta-item">
                        <i class="bi bi-calendar-event text-primary"></i>
                        {{ $folder->kegiatan->tanggal_kegiatan ? \Carbon\Carbon::parse($folder->kegiatan->tanggal_kegiatan)->format('d M Y') : '-' }}
                    </span>
                    <span class="folder-meta-item folder-count">
                        <i class="bi bi-files"></i> {{ $dokumentasi->total() }} File
                    </span>
                    <span class="folder-meta-item folder-count">
                        <i class="bi bi-image"></i> {{ $folder->total_foto }} Foto
                    </span>
                    <span class="folder-meta-item folder-count">
                        <i class="bi bi-film"></i> {{ $folder->total_video }} Video
                    </span>
                </div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <button type="button"
                    class="btn btn-success rounded-pill px-4 py-2 fw-bold shadow-sm d-inline-flex align-items-center gap-2 text-nowrap"
                    data-bs-toggle="modal" data-bs-target="#modalKirimWA">
                📲 Kirim Notifikasi WA
            </button>

            <button type="button"
                    class="btn btn-cyan rounded-pill px-4 py-2 d-inline-flex align-items-center gap-2 shadow-sm"
                    data-bs-toggle="modal" data-bs-target="#uploadModal">
                <i class="bi bi-cloud-arrow-up-fill fs-5"></i>
                <span>Upload Dokumentasi</span>
            </button>
        </div>
    </div>
</div>

{{-- TOOLBAR --}}
<form method="GET" action="{{ route('petugas.folder.show', $folder->id) }}" id="filterForm">
    <div class="file-toolbar mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-xl-5 col-lg-5 col-md-12">
                <div class="search-wrapper">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" id="searchFile" name="search"
                           value="{{ request('search') }}"
                           class="form-control search-input"
                           placeholder="Cari nama file..." autocomplete="off">
                </div>
            </div>

            <div class="col-xl-4 col-lg-4 col-md-6">
                <div class="file-filter-tabs">
                    <button type="button" class="file-filter-btn {{ !request('type') ? 'active' : '' }}" onclick="submitFilter('')">
                        <i class="bi bi-collection"></i> Semua Media
                    </button>
                    <button type="button" class="file-filter-btn {{ request('type') === 'foto' ? 'active' : '' }}" onclick="submitFilter('foto')">
                        <i class="bi bi-image"></i> Foto
                    </button>
                    <button type="button" class="file-filter-btn {{ request('type') === 'video' ? 'active' : '' }}" onclick="submitFilter('video')">
                        <i class="bi bi-film"></i> Video
                    </button>
                    <input type="hidden" name="type" id="typeFilter" value="{{ request('type') }}">
                </div>
            </div>

            <div class="col-xl-3 col-lg-3 col-md-6">
                <div class="sort-wrapper">
                    <span class="sort-label">Sort:</span>
                    <select id="sortSelect" name="sort" class="form-select sort-select" onchange="this.form.submit()">
                        <option value="nama" {{ request('sort') === 'nama' ? 'selected' : '' }}>Nama File</option>
                        <option value="terbaru" {{ request('sort', 'terbaru') === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="terlama" {{ request('sort') === 'terlama' ? 'selected' : '' }}>Terlama</option>
                        <option value="ukuran" {{ request('sort') === 'ukuran' ? 'selected' : '' }}>Ukuran File</option>
                    </select>
                    <div class="view-buttons">
                        <button type="button" class="view-btn active" id="btnGrid" onclick="setView('grid')"><i class="bi bi-grid-fill"></i></button>
                        <button type="button" class="view-btn" id="btnList" onclick="setView('list')"><i class="bi bi-list-task"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

{{-- FILE GRID --}}
<div id="gridView" class="row g-3">
    @forelse($dokumentasi as $doc)
        @php
            $isFoto = $doc->tipe_file === 'foto';
            $fileUrl = asset('storage/' . $doc->path_file);
            $fileSizeFormatted = number_format($doc->ukuran_file / 1024, 2) . ' KB';
            $uploadDate = $doc->uploaded_at ? \Carbon\Carbon::parse($doc->uploaded_at) : null;
        @endphp

        <div class="col-xl-3 col-lg-4 col-md-6 file-item"
             data-id="{{ $doc->id }}"
             data-type="{{ $doc->tipe_file }}"
             data-nama="{{ strtolower($doc->nama_file) }}"
             data-size="{{ $doc->ukuran_file }}"
             data-date="{{ $doc->uploaded_at }}">
            <div class="card file-card h-100">
                <span class="file-type-label">{{ strtoupper($doc->tipe_file) }}</span>

                <div class="card-actions-overlay">
                    <div class="dropdown">
                        <button class="btn-dots" type="button" data-bs-toggle="dropdown" aria-expanded="false" onclick="event.stopPropagation();">
                            <i class="bi bi-three-dots-vertical"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                            <li>
                                <button type="button" class="dropdown-item py-2"
                                        onclick="openDetail({{ $doc->id }}, @js($doc->nama_file), @js($doc->tipe_file), @js($fileSizeFormatted), @js($doc->uploaded_at), @js($doc->uploader->name ?? 'Petugas'))">
                                    <i class="bi bi-info-circle me-2" style="color:var(--cyan-dark)"></i> Detail
                                </button>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <form action="{{ route('petugas.dokumentasi.destroy', $doc->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus file ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="dropdown-item py-2 text-danger"><i class="bi bi-trash me-2"></i> Hapus File</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="file-thumbnail"
                     data-preview-url="{{ $fileUrl }}"
                     data-preview-type="{{ $doc->tipe_file }}"
                     data-preview-name="{{ $doc->nama_file }}"
                     onclick="openPreview(@js($fileUrl), @js($doc->tipe_file), @js($doc->nama_file))">
                    @if($isFoto)
                        <img src="{{ $fileUrl }}" alt="{{ $doc->nama_file }}" loading="lazy">
                    @else
                        <video src="{{ $fileUrl }}#t=0.5" preload="metadata" muted></video>
                        <div class="video-play-icon"><i class="bi bi-play-fill fs-3"></i></div>
                    @endif
                </div>

                <div class="p-3">
                    <form action="{{ route('petugas.folder.renameFile', $doc->id) }}"
                          method="POST" class="mb-1 rename-form"
                          data-doc-id="{{ $doc->id }}"
                          onclick="event.stopPropagation();" onsubmit="event.preventDefault();">
                        @csrf
                        @method('PUT')
                        <input type="text" name="nama_file" value="{{ $doc->nama_file }}"
                               data-original-name="{{ $doc->nama_file }}"
                               class="form-control form-control-sm border-0 bg-transparent fw-bold text-dark p-0 shadow-none text-truncate inline-name-input"
                               title="Klik untuk mengubah nama" autocomplete="off">
                    </form>
                    <div class="d-flex justify-content-between text-muted small">
                        <span>{{ $fileSizeFormatted }}</span>
                        <span>{{ $uploadDate ? $uploadDate->format('d M Y') : '-' }}</span>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="empty-state">
                <i class="bi bi-folder-x"></i>
                <p class="text-muted mt-3 mb-3 fw-semibold">Belum ada foto atau video di folder ini.</p>

               {{-- TOMBOL UPLOAD DI TAMPILAN KOSONG (WARNA PUTIH / ABU-ABU MUDA) --}}
            <button type="button"
                    class="btn btn-secondary rounded-pill px-4 py-2 d-inline-flex align-items-center gap-2 shadow-sm fw-bold"
                    data-bs-toggle="modal" data-bs-target="#uploadModal">
                <i class="bi bi-folder-plus fs-5"></i>
                <span>Tambah Dokumentasi</span>
            </button>   
            </div>
        </div>
    @endforelse
</div>

{{-- LIST VIEW --}}
<div id="listView" class="table-responsive d-none">
    <table class="table table-hover align-middle bg-white mb-0">
        <thead>
            <tr>
                <th class="ps-3">Nama File</th>
                <th>Tipe</th>
                <th>Ukuran</th>
                <th>Tanggal Upload</th>
                <th class="text-end pe-3 action-column">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dokumentasi as $doc)
                @php
                    $isFoto = $doc->tipe_file === 'foto';
                    $fileUrl = asset('storage/' . $doc->path_file);
                    $fileSizeFormatted = number_format($doc->ukuran_file / 1024, 2) . ' KB';
                    $uploadDate = $doc->uploaded_at ? \Carbon\Carbon::parse($doc->uploaded_at) : null;
                @endphp
                <tr class="file-item clickable-file"
                    onclick="openPreview(@js($fileUrl), @js($doc->tipe_file), @js($doc->nama_file))">
                    <td class="ps-3">
                        <div class="d-flex align-items-center gap-2 file-name-wrapper">
                            <i class="bi {{ $isFoto ? 'bi-image' : 'bi-film' }} fs-5" style="color:var(--cyan-dark)"></i>
                            <form action="{{ route('petugas.folder.renameFile', $doc->id) }}"
                                  method="POST" class="d-inline mb-0 rename-form"
                                  data-doc-id="{{ $doc->id }}"
                                  onclick="event.stopPropagation();" onsubmit="event.preventDefault();">
                                @csrf
                                @method('PUT')
                                <input type="text" name="nama_file" value="{{ $doc->nama_file }}"
                                       data-original-name="{{ $doc->nama_file }}"
                                       class="form-control form-control-sm border-0 bg-transparent fw-bold text-dark p-0 shadow-none text-truncate inline-name-input file-name-input"
                                       title="Klik untuk mengubah nama" autocomplete="off"
                                       onblur="renameFile(this)"
                                       onkeydown="if(event.key==='Enter'){event.preventDefault();this.blur();}">
                            </form>
                        </div>
                    </td>
                    <td><span class="text-muted small">{{ strtoupper($doc->tipe_file) }}</span></td>
                    <td class="small text-muted">{{ $fileSizeFormatted }}</td>
                    <td class="small text-muted">{{ $uploadDate ? $uploadDate->format('d M Y') : '-' }}</td>
                    <td class="text-end pe-3 action-column">
                        <div class="action-wrapper" onclick="event.stopPropagation();">
                            <div class="dropdown">
                                <button class="btn-dots" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                                    <li>
                                        <button type="button" class="dropdown-item py-2"
                                                onclick="openDetail({{ $doc->id }}, @js($doc->nama_file), @js($doc->tipe_file), @js($fileSizeFormatted), @js($doc->uploaded_at), @js($doc->uploader->name ?? 'Petugas'))">
                                            <i class="bi bi-info-circle me-2" style="color:var(--cyan-dark)"></i> Detail
                                        </button>
                                    </li>
                                    <li><hr class="dropdown-divider my-1"></li>
                                    <li>
                                        <form action="{{ route('petugas.dokumentasi.destroy', $doc->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus file ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item py-2 text-danger"><i class="bi bi-trash me-2"></i> Hapus File</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <div class="text-muted">
                            <i class="bi bi-folder-x d-block mb-2" style="font-size:40px;color:#cbd5e1"></i>
                            <p class="text-muted mb-3 fw-semibold">Belum ada foto atau video di folder ini.</p>

                            {{-- TOMBOL UPLOAD TAMBAHAN DI BAGIAN KOSONG LIST --}}
                            <button type="button"
                                    class="btn btn-cyan rounded-pill px-4 py-2 d-inline-flex align-items-center gap-2 shadow-sm"
                                    data-bs-toggle="modal" data-bs-target="#uploadModal">
                                <i class="bi bi-cloud-arrow-up-fill fs-5"></i>
                                <span>Upload Dokumentasi</span>
                            </button>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- PAGINATION --}}
@if($dokumentasi->hasPages())
    <div class="pagination-wrap d-flex justify-content-center align-items-center">
        {{ $dokumentasi->links('pagination::bootstrap-5') }}
    </div>
@endif

</div>

{{-- UPLOAD MODAL --}}
<div class="modal fade" id="uploadModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form action="{{ route('petugas.folder.upload', $folder->id) }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                @csrf
                <div class="modal-header border-0 pb-2">
                    <h5 class="modal-title fw-bold"><i class="bi bi-cloud-arrow-up-fill me-2" style="color:var(--cyan-primary)"></i> Upload Dokumentasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body pt-2">
                    <div class="mb-3">
                        <label for="dokumentasiFiles" class="form-label fw-semibold small">Pilih Foto / Video</label>
                        <input type="file" id="dokumentasiFiles" name="files[]" class="form-control rounded-3" multiple accept="image/*,video/*" required>
                        <div class="form-text mt-2"><i class="bi bi-info-circle me-1"></i> Bisa memilih beberapa foto atau video sekaligus.</div>
                    </div>
                    <div id="uploadPreview" class="d-none">
                        <div class="small fw-semibold text-muted mb-2">File yang dipilih:</div>
                        <div id="uploadFileList" class="border rounded-3 p-2 upload-file-list"></div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-cyan rounded-pill px-4" id="btnUpload"><i class="bi bi-cloud-arrow-up-fill me-1"></i> Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- DETAIL MODAL --}}
<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content detail-modal-card shadow-lg">
            <div class="detail-modal-header d-flex justify-content-between align-items-center">
                <div class="detail-modal-title"><i class="bi bi-info-circle me-2" style="color:var(--cyan-dark)"></i> Detail File</div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="detail-row"><span class="detail-label">Nama File</span><span class="detail-value" id="detailName">-</span></div>
                <div class="detail-row"><span class="detail-label">Tipe File</span><span class="detail-value" id="detailType">-</span></div>
                <div class="detail-row"><span class="detail-label">Ukuran</span><span class="detail-value" id="detailSize">-</span></div>
                <div class="detail-row"><span class="detail-label">Pengunggah</span><span class="detail-value" id="detailUploader">-</span></div>
                <div class="detail-row"><span class="detail-label">Tanggal Upload</span><span class="detail-value" id="detailDate">-</span></div>
            </div>
        </div>
    </div>
</div>

{{-- FULLSCREEN PREVIEW --}}
<div id="mediaPreview" class="media-preview-overlay" onclick="closePreview(event)">
    <div id="previewTitle" class="preview-title"></div>

    <button type="button" class="preview-close" onclick="closePreview()" aria-label="Tutup preview">
        <i class="bi bi-x-lg"></i>
    </button>

    <button type="button" id="previewPrev" class="preview-nav preview-prev"
            onclick="changePreview(-1,event)" aria-label="Media sebelumnya" title="Sebelumnya">
        <i class="bi bi-chevron-left"></i>
    </button>

    <div id="previewContent" class="preview-content" onclick="event.stopPropagation();"></div>

    <button type="button" id="previewNext" class="preview-nav preview-next"
            onclick="changePreview(1,event)" aria-label="Media berikutnya" title="Berikutnya">
        <i class="bi bi-chevron-right"></i>
    </button>
</div>

{{-- WHATSAPP MODAL --}}
<div class="modal fade" id="modalKirimWA" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-whatsapp text-success me-2"></i> Pilih Pimpinan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('petugas.folder.kirimPimpinan', $folder->id) }}" method="POST">
                @csrf
                <div class="modal-body py-3">
                    <p class="text-muted small mb-3">Pilih pimpinan yang akan menerima laporan dokumentasi kegiatan ini via WhatsApp:</p>
                    <div class="mb-3">
                        <label for="pimpinan_id" class="form-label fw-semibold">Nama Pimpinan</label>
                        <select name="pimpinan_id" id="pimpinan_id" class="form-select rounded-3" required>
                            <option value="" selected disabled>-- Pilih Pimpinan --</option>
                            @if(isset($pimpinanList) && count($pimpinanList) > 0)
                                @foreach($pimpinanList as $pimpinan)
                                    <option value="{{ $pimpinan->id }}">{{ $pimpinan->name }} ({{$pimpinan->no_hp ?? 'No HP belum diisi' }})</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold"><i class="bi bi-send me-1"></i> Kirim Pesan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
/* =========================================
   FILTER FOTO / VIDEO
   ========================================= */
function submitFilter(type) {
    const form = document.getElementById('filterForm');
    const input = document.getElementById('typeFilter');

    if (!form || !input) return;

    input.value = type;
    form.requestSubmit();
}

/* =========================================
   NOTIFIKASI HILANG SETELAH 3 DETIK
   ========================================= */
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.alert-success, .alert-danger')
        .forEach(function (alert) {
            setTimeout(function () {
                if (!alert.isConnected) return;

                if (window.bootstrap?.Alert) {
                    bootstrap.Alert.getOrCreateInstance(alert).close();
                } else {
                    alert.remove();
                }
            }, 3000);
        });
});

/* =========================================
   AUTOCOMPLETE PENCARIAN FILE
   ========================================= */
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('searchFile');
    const box = document.getElementById('searchSuggestions');
    const form = document.getElementById('filterForm');

    if (!input || !box || !form) return;

    let activeIndex = -1;
    let timer = null;

    function getFiles() {
        const elements = document.querySelectorAll(
            '#gridView .file-item[data-id]'
        );

        const files = new Map();

        elements.forEach(function (element) {
            const nameInput = element.querySelector('.inline-name-input');

            const file = {
                id: element.dataset.id,
                name: nameInput?.value || element.dataset.nama || '',
                type: element.dataset.type || 'foto',
                url: element.querySelector('.file-thumbnail')
                    ?.dataset.previewUrl || ''
            };

            if (file.id && file.name) files.set(file.id, file);
        });

        return Array.from(files.values());
    }

    function closeSuggestions() {
        box.classList.remove('show');
        box.replaceChildren();
        activeIndex = -1;
    }

    function chooseFile(file) {
        if (!file) return;

        input.value = file.name;
        closeSuggestions();

        form.requestSubmit();
    }

    function showSuggestions(keyword) {
        const query = keyword.trim().toLocaleLowerCase('id');

        box.replaceChildren();
        activeIndex = -1;

        if (!query) {
            closeSuggestions();
            return;
        }

        const matches = getFiles()
            .filter(function (file) {
                return file.name.toLocaleLowerCase('id').includes(query);
            })
            .slice(0, 8);

        if (!matches.length) {
            const empty = document.createElement('div');
            empty.className = 'search-suggestion-empty';
            empty.textContent = 'Tidak ada file yang cocok pada halaman ini.';
            box.appendChild(empty);
            box.classList.add('show');
            return;
        }

        matches.forEach(function (file, index) {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'search-suggestion-item';
            button.setAttribute('role', 'option');
            button.setAttribute('aria-selected', 'false');

            const icon = document.createElement('i');
            icon.className = file.type === 'video'
                ? 'bi bi-film'
                : 'bi bi-image';

            const name = document.createElement('span');
            name.className = 'search-suggestion-name';
            name.textContent = file.name;

            const type = document.createElement('small');
            type.className = 'text-muted';
            type.textContent = file.type.toUpperCase();

            button.append(icon, name, type);

            button.addEventListener('click', function () {
                chooseFile(file);
            });

            box.appendChild(button);
        });

        box.classList.add('show');
    }

    input.addEventListener('input', function () {
        clearTimeout(timer);

        const keyword = this.value;

        timer = setTimeout(function () {
            showSuggestions(keyword);
        }, 100);
    });

    input.addEventListener('keydown', function (event) {
        if (!box.classList.contains('show')) return;

        const items = Array.from(
            box.querySelectorAll('.search-suggestion-item')
        );

        if (event.key === 'ArrowDown' && items.length) {
            event.preventDefault();
            activeIndex = (activeIndex + 1) % items.length;
        } else if (event.key === 'ArrowUp' && items.length) {
            event.preventDefault();
            activeIndex = activeIndex <= 0
                ? items.length - 1
                : activeIndex - 1;
        } else if (event.key === 'Enter' && activeIndex >= 0) {
            event.preventDefault();
            items[activeIndex]?.click();
            return;
        } else if (event.key === 'Escape') {
            closeSuggestions();
            return;
        } else {
            return;
        }

        items.forEach(function (item, index) {
            item.setAttribute(
                'aria-selected',
                index === activeIndex ? 'true' : 'false'
            );

            if (index === activeIndex) {
                item.scrollIntoView({ block: 'nearest' });
            }
        });
    });

    document.addEventListener('click', function (event) {
        if (!event.target.closest('.search-wrapper')) {
            closeSuggestions();
        }
    });

    form.addEventListener('submit', closeSuggestions);
});

/* =========================================
   PREVIEW FOTO / VIDEO
   ========================================= */
let previewMediaItems = [];
let previewCurrentIndex = -1;

function collectPreviewMedia() {
    previewMediaItems = Array.from(
        document.querySelectorAll(
            '#gridView .file-thumbnail[data-preview-url]'
        )
    ).map(function (element) {
        return {
            url: element.dataset.previewUrl,
            type: element.dataset.previewType,
            name: element.dataset.previewName || 'Preview File'
        };
    });
}

function openPreview(url, type, name) {
    collectPreviewMedia();

    previewCurrentIndex = previewMediaItems.findIndex(function (item) {
        return item.url === url &&
            item.type === type &&
            item.name === (name || 'Preview File');
    });

    if (previewCurrentIndex < 0) {
        previewMediaItems.push({
            url: url,
            type: type,
            name: name || 'Preview File'
        });
        previewCurrentIndex = previewMediaItems.length - 1;
    }

    renderPreview();
}

function renderPreview() {
    const overlay = document.getElementById('mediaPreview');
    const content = document.getElementById('previewContent');
    const title = document.getElementById('previewTitle');
    const prev = document.getElementById('previewPrev');
    const next = document.getElementById('previewNext');

    const item = previewMediaItems[previewCurrentIndex];

    if (!overlay || !content || !item) return;

    title.textContent = item.name;
    content.replaceChildren();

    if (item.type === 'foto') {
        const image = document.createElement('img');
        image.src = item.url;
        image.alt = item.name;
        content.appendChild(image);
    } else {
        const video = document.createElement('video');
        video.src = item.url;
        video.controls = true;
        video.autoplay = true;
        video.playsInline = true;
        content.appendChild(video);
    }

    prev.disabled = previewCurrentIndex <= 0;
    next.disabled = previewCurrentIndex >= previewMediaItems.length - 1;

    overlay.classList.add('show');
    document.body.style.overflow = 'hidden';
}

function changePreview(direction, event) {
    if (event) event.stopPropagation();

    const target = previewCurrentIndex + direction;

    if (target < 0 || target >= previewMediaItems.length) return;

    const video = document.querySelector('#previewContent video');

    if (video) {
        video.pause();
        video.currentTime = 0;
    }

    previewCurrentIndex = target;
    renderPreview();
}

function closePreview(event = null) {
    if (event && event.target.id !== 'mediaPreview') return;

    const overlay = document.getElementById('mediaPreview');
    const content = document.getElementById('previewContent');

    if (!overlay || !content) return;

    const video = content.querySelector('video');

    if (video) {
        video.pause();
        video.currentTime = 0;
    }

    content.replaceChildren();
    overlay.classList.remove('show');
    document.body.style.overflow = '';
    previewCurrentIndex = -1;
}

document.addEventListener('keydown', function (event) {
    const overlay = document.getElementById('mediaPreview');

    if (!overlay?.classList.contains('show')) return;

    if (event.key === 'Escape') {
        closePreview();
    } else if (event.key === 'ArrowRight') {
        changePreview(1);
    } else if (event.key === 'ArrowLeft') {
        changePreview(-1);
    }
});

/* =========================================
   DETAIL FILE
   ========================================= */
function openDetail(id, name, type, size, date, uploader) {
    if (!window.bootstrap?.Modal) return;

    document.getElementById('detailName').textContent = name || '-';
    document.getElementById('detailType').textContent =
        type ? type.toUpperCase() : '-';
    document.getElementById('detailSize').textContent = size || '-';
    document.getElementById('detailUploader').textContent =
        uploader || 'Petugas';
    document.getElementById('detailDate').textContent = formatDate(date);

    bootstrap.Modal.getOrCreateInstance(
        document.getElementById('detailModal')
    ).show();
}

function formatDate(value) {
    if (!value) return '-';

    const date = new Date(value);

    if (Number.isNaN(date.getTime())) return value;

    return date.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'long',
        year: 'numeric'
    });
}

/* =========================================
   TAMPILAN GRID / LIST
   ========================================= */
function setView(view) {
    const grid = document.getElementById('gridView');
    const list = document.getElementById('listView');
    const btnGrid = document.getElementById('btnGrid');
    const btnList = document.getElementById('btnList');

    if (!grid || !list) return;

    const isGrid = view === 'grid';

    grid.classList.toggle('d-none', !isGrid);
    list.classList.toggle('d-none', isGrid);

    btnGrid?.classList.toggle('active', isGrid);
    btnList?.classList.toggle('active', !isGrid);

    try {
        localStorage.setItem('sipedok_folder_view', view);
    } catch (error) {
        console.warn('Preferensi tampilan tidak dapat disimpan.', error);
    }
}

/* =========================================
   RENAME FILE
   ========================================= */
let renameTimers = {};
let renameRequests = {};

function scheduleRename(input) {
    if (!input) return;

    const form = input.closest('.rename-form');
    if (!form) return;

    const id = form.dataset.docId;

    clearTimeout(renameTimers[id]);

    renameTimers[id] = setTimeout(function () {
        renameFile(input);
    }, 150);
}

async function renameFile(input) {
    if (!input) return;

    const form = input.closest('.rename-form');
    if (!form) return;

    const id = form.dataset.docId;
    const original = input.dataset.originalName || input.defaultValue;
    const newName = input.value.trim();

    if (!newName) {
        input.value = original;
        return;
    }

    if (newName === original || renameRequests[id]) return;

    renameRequests[id] = true;

    const related = document.querySelectorAll(
        '.rename-form[data-doc-id="' + id + '"] input[name="nama_file"]'
    );

    related.forEach(function (field) {
        field.disabled = true;
    });

    try {
        const csrf = document.querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content');

        const response = await fetch(form.action, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf || '',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                _method: 'PUT',
                nama_file: newName
            })
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Nama file gagal disimpan.');
        }

        related.forEach(function (field) {
            field.value = data.nama_file;
            field.defaultValue = data.nama_file;
            field.dataset.originalName = data.nama_file;
        });
    } catch (error) {
        related.forEach(function (field) {
            field.value = original;
        });

        alert(error.message || 'Terjadi kesalahan saat mengganti nama file.');
    } finally {
        related.forEach(function (field) {
            field.disabled = false;
        });

        delete renameRequests[id];
        delete renameTimers[id];
    }
}

document.addEventListener('focusin', function (event) {
    const input = event.target.closest('.inline-name-input');
    if (!input) return;

    input.dataset.originalName = input.value;
    input.defaultValue = input.value;
});

document.addEventListener('focusout', function (event) {
    const input = event.target.closest('.inline-name-input');
    if (input) scheduleRename(input);
});

document.addEventListener('keydown', function (event) {
    const input = event.target.closest('.inline-name-input');
    if (!input) return;

    const form = input.closest('.rename-form');
    const id = form?.dataset.docId;

    if (event.key === 'Enter') {
        event.preventDefault();

        if (id) clearTimeout(renameTimers[id]);

        renameFile(input);
        input.blur();
    } else if (event.key === 'Escape') {
        input.value = input.dataset.originalName || input.defaultValue;

        if (id) clearTimeout(renameTimers[id]);

        input.blur();
    }
});

/* =========================================
   INISIALISASI
   ========================================= */
document.addEventListener('DOMContentLoaded', function () {
    let view = 'grid';

    try {
        view = localStorage.getItem('sipedok_folder_view') || 'grid';
    } catch (error) {
        console.warn('Preferensi tampilan tidak dapat dibaca.', error);
    }

    setView(view === 'list' ? 'list' : 'grid');
});
</script>

@endsection