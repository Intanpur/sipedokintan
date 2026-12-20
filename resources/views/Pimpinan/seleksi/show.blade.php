@extends('layouts.app')

@section('title', 'Dokumentasi')
@section('page-title', '')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

    .media-page {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        padding: 4px 0 20px;
    }

    /* Banner Header */
    .media-banner {
        background: #ffffff;
        color: #1e293b;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 16px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }

    .media-banner-icon {
        width: 48px;
        height: 48px;
        background-color: #f8fafc;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #f1f5f9;
        flex-shrink: 0;
    }

    .media-banner-icon i {
        color: #f59e0b;
        font-size: 26px;
    }

    .media-banner h4 {
        font-size: 18px;
        font-weight: 700;
        margin: 0;
        line-height: 1.3;
        color: #0f172a;
    }

    .media-banner p {
        font-size: 13px;
        font-weight: 400;
        margin: 2px 0 0;
        color: #64748b;
    }

    .media-banner-count {
        font-size: 12px;
        font-weight: 600;
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
        border-radius: 20px;
        padding: 6px 14px;
        display: inline-flex;
        align-items: center;
    }

    /* Toolbar & Controls */
    .toolbar-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        margin-bottom: 16px;
    }

    .toolbar-card .toolbar-inner {
        padding: 12px 16px;
    }

    .toolbar-label {
        font-size: 12px;
        color: #64748b;
        font-weight: 500;
    }

    /* Tombol Pilih Semua */
    .btn-select-all {
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #475569;
        font-size: 12px;
        font-weight: 600;
        border-radius: 6px;
        padding: 6px 12px;
        transition: all .15s ease;
    }

    .btn-select-all:hover {
        background: #f8fafc;
        color: #0f766e;
    }

    .btn-select-all.active {
        background: #0f766e;
        border-color: #0f766e;
        color: #fff;
    }

    .view-switch {
        display: inline-flex;
        border: 1px solid #dbe3ea;
        border-radius: 6px;
        overflow: hidden;
    }

    .view-switch button {
        border: none;
        background: #fff;
        color: #64748b;
        font-size: 12px;
        padding: 6px 12px;
        transition: all .15s ease;
    }

    .view-switch button + button {
        border-left: 1px solid #dbe3ea;
    }

    .view-switch button.active {
        background: #f1f5f9;
        color: #0f766e;
        font-weight: 600;
    }

    /* Cards & Grid View */
    .media-card {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #fff;
        overflow: hidden;
        transition: all .18s ease;
    }

    .media-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 4px 12px rgba(15,23,42,.06);
    }

    .media-card.selected {
        border: 2px solid #0f766e;
        background-color: #f0fdfa;
    }

    .media-preview {
        height: 180px;
        background: #f8fafc;
        overflow: hidden;
        cursor: pointer;
        position: relative;
    }

    .media-preview img,
    .media-preview video {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .media-body {
        padding: 12px;
    }

    .media-name {
        color: #1e293b;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .media-file-type {
        font-size: 11px;
        color: #94a3b8;
        font-weight: 500;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    /* Checkbox */
    .media-select {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 6px 12px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        width: auto;
    }

    .media-select label {
        font-size: 12px;
        font-weight: 500;
        color: #475569;
        cursor: pointer;
        margin: 0;
        user-select: none;
    }

    .file-checkbox {
        width: 16px;
        height: 16px;
        cursor: pointer;
        margin: 0 !important;
        flex-shrink: 0;
    }

    .file-checkbox:checked {
        background-color: #0f766e;
        border-color: #0f766e;
    }

    /* List View */
    .list-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
    }

    .list-card .table {
        margin-bottom: 0;
    }

    .list-card thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        border-bottom: 1px solid #e2e8f0;
        padding: 12px;
    }

    .list-card tbody td {
        font-size: 12px;
        color: #334155;
        padding: 10px 12px;
    }

    .list-row {
        cursor: pointer;
        transition: background-color .15s ease;
    }

    .list-row:hover {
        background: #f8fafc;
    }

    .list-row.selected {
        background: #f0fdfa;
    }

    .list-preview {
        width: 42px;
        height: 42px;
        border-radius: 6px;
        overflow: hidden;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .list-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .list-video-icon {
        font-size: 20px;
        color: #64748b;
    }

    .list-file-name {
        font-weight: 600;
        color: #334155;
        max-width: 350px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .list-file-type {
        font-size: 11px;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
    }

    .btn-list-preview {
        width: 30px;
        height: 30px;
        padding: 0;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #64748b;
    }

    .btn-list-preview:hover {
        color: #0f766e;
        border-color: #0f766e;
        background: #f8fafc;
    }

    /* Instructions & Actions */
    .instruction-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 18px;
        margin-top: 16px;
    }

    .instruction-label {
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .instruction-card textarea {
        font-size: 13px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 10px 12px;
    }

    .instruction-card textarea:focus {
        border-color: #0f766e;
        box-shadow: 0 0 0 0.2rem rgba(15, 118, 110, .15);
    }

    .btn-back {
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        padding: 8px 16px;
    }

    .btn-send {
        background: #0f766e;
        border-color: #0f766e;
        color: #fff;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        padding: 8px 18px;
        transition: all .15s ease;
    }

    .btn-send:hover {
        background: #115e59;
        border-color: #115e59;
        color: #fff;
    }

    /* FULLSCREEN OVERLAY MEDIA VIEWER */
    .fullscreen-viewer {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: #000000;
        z-index: 99999;
        display: none;
        align-items: center;
        justify-content: center;
    }

    .fullscreen-viewer.active {
        display: flex;
    }

    .fullscreen-media-content {
        max-width: 95vw;
        max-height: 90vh;
        object-fit: contain;
    }

    .fullscreen-close-btn {
        position: absolute;
        top: 20px;
        right: 25px;
        width: 44px;
        height: 44px;
        background: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        color: #ffffff;
        font-size: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
        z-index: 100000;
    }

    .fullscreen-close-btn:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: scale(1.05);
    }

    .fullscreen-title {
        position: absolute;
        bottom: 25px;
        left: 25px;
        color: rgba(255, 255, 255, 0.85);
        background: rgba(0, 0, 0, 0.6);
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
    }
</style>

<div class="container-fluid media-page">


@php
    $petugasPembuat = optional(optional($folder->kegiatan)->creator)->name ?? 'Tidak diketahui';
    $pengunggahLain = $files
        ->map(fn ($f) => optional($f->uploader)->name)
        ->filter()
        ->unique()
        ->reject(fn ($nama) => $nama === $petugasPembuat)
        ->values();
@endphp

   <!-- Banner Header -->
    <div class="media-banner d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="media-banner-icon">
                <i class="bi bi-folder-fill"></i>
            </div>
            <div>
                <h4>{{ $folder->nama_folder }}</h4>

                <div class="d-flex align-items-center gap-2 my-1" style="font-size:13px;">
                    <i class="bi bi-person-circle" style="font-size:18px;color:#0f766e;line-height:1;"></i>
                    <span class="text-muted">
                        Diunggah oleh
                        <strong class="text-dark">{{ $petugasPembuat }}</strong>
                        @if($pengunggahLain->isNotEmpty())
                            <span class="mx-1">&middot;</span>bersama {{ $pengunggahLain->implode(', ') }}
                        @endif
                    </span>
                </div>

                <p>Pilih file foto dan video yang disetujui untuk diteruskan ke editor.</p>
            </div>
        </div>

        <div>
            <span class="media-banner-count">
                <i class="bi bi-images me-2"></i>
                {{ count($files) }} File
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-3" role="alert" style="border-radius:8px; font-size:12px;">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('pimpinan.seleksi.kirimEditor', $folder->id) }}" method="POST">
        @csrf

        <!-- Toolbar card -->
        <div class="toolbar-card">
            <div class="toolbar-inner d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <button type="button" class="btn-select-all" id="btnSelectAll" onclick="toggleSelectAll()">
                        <i class="bi bi-check2-all me-1"></i> Pilih Semua
                    </button>

                    <span class="toolbar-label">
                        <strong id="selectedCount" class="text-dark">0</strong> dari {{ count($files) }} file dipilih
                    </span>
                </div>

                <div class="view-switch">
                    <button type="button" id="btn-grid" class="active" onclick="switchView('grid')">
                        <i class="bi bi-grid-3x3-gap-fill me-1"></i> Grid
                    </button>
                    <button type="button" id="btn-list" onclick="switchView('list')">
                        <i class="bi bi-list me-1"></i> List
                    </button>
                </div>
            </div>
        </div>
<!-- Grid View -->
        <div id="view-grid" class="row g-3 mb-4">
            @forelse($files as $file)
                @php
                    $isFoto = strtolower($file->tipe_file ?? 'foto') === 'foto';
                    $filePath = $file->path_file ?? $file->path;
                    $fileUrl = route('media.file', $file->id);
                    $isSelected = $file->status == 'dipilih';
                    $namaUploader = optional($file->uploader)->name ?? 'Tidak diketahui';
                @endphp

                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="card h-100 media-card {{ $isSelected ? 'selected' : '' }}" data-file-id="{{ $file->id }}">
                        <div class="media-preview" onclick="openFullscreenMedia('{{ $fileUrl }}', '{{ $isFoto ? 'foto' : 'video' }}', @js($file->nama_file))">
                            @if($isFoto)
                                <img src="{{ $fileUrl }}" alt="{{ $file->nama_file }}">
                            @else
                                <video src="{{ $fileUrl }}#t=0.5" preload="metadata"></video>
                            @endif
                        </div>

                        <div class="media-body">
                            <div class="media-name" title="{{ $file->nama_file }}">{{ $file->nama_file }}</div>
                            <div class="media-file-type">{{ $isFoto ? 'Foto' : 'Video' }}</div>

                            <div class="media-select">
                                <input class="file-checkbox" 
                                       type="checkbox" 
                                       name="selected_files[]" 
                                       value="{{ $file->id }}" 
                                       id="grid_file_{{ $file->id }}"
                                       {{ $isSelected ? 'checked' : '' }}>
                                <label for="grid_file_{{ $file->id }}">Pilih File</label>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <!-- Tampilan Jika Folder Kosong -->
                <div class="col-12">
                    <div class="p-5 text-center bg-white border rounded-3">
                        <i class="bi bi-folder-x text-muted display-4 d-block mb-2"></i>
                        <p class="text-muted mb-0" style="font-size: 13px;">Folder ini masih kosong (belum ada file atau foto di dalamnya).</p>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- List View -->
        <div id="view-list" class="d-none mb-4">
            <div class="list-card table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="60" class="text-center">Pilih</th>
                            <th width="70">Preview</th>
                            <th>Nama File</th>
                            <th width="160">Pengunggah</th>
                            <th width="100">Tipe</th>
                            <th width="70" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($files as $file)
                            @php
                                $isFoto = strtolower($file->tipe_file ?? 'foto') === 'foto';
                                $filePath = $file->path_file ?? $file->path;
                                $fileUrl = route('media.file', $file->id);
                                $isSelected = $file->status == 'dipilih';
                                $namaUploader = optional($file->uploader)->name ?? 'Tidak diketahui';
                            @endphp

                            <tr class="list-row {{ $isSelected ? 'selected' : '' }}" data-file-id="{{ $file->id }}">
                                <td class="text-center" onclick="event.stopPropagation();">
                                    <input class="file-checkbox" 
                                           type="checkbox" 
                                           name="selected_files[]" 
                                           value="{{ $file->id }}" 
                                           id="list_file_{{ $file->id }}"
                                           {{ $isSelected ? 'checked' : '' }}>
                                </td>
                                <td onclick="openFullscreenMedia('{{ $fileUrl }}', '{{ $isFoto ? 'foto' : 'video' }}', @js($file->nama_file))">
                                    <div class="list-preview">
                                        @if($isFoto)
                                            <img src="{{ $fileUrl }}" alt="{{ $file->nama_file }}">
                                        @else
                                            <i class="bi bi-play-circle list-video-icon"></i>
                                        @endif
                                    </div>
                                </td>
                                <td onclick="openFullscreenMedia('{{ $fileUrl }}', '{{ $isFoto ? 'foto' : 'video' }}', @js($file->nama_file))">
                                    <div class="list-file-name" title="{{ $file->nama_file }}">{{ $file->nama_file }}</div>
                                </td>
                                <td>
                                    <span class="text-muted" style="font-size:12px;">
                                        <i class="bi bi-person me-1"></i>{{ $namaUploader }}
                                    </span>
                                </td>
                                <td>
                                    <span class="list-file-type">{{ $isFoto ? 'Foto' : 'Video' }}</span>
                                </td>
                                <td class="text-center" onclick="event.stopPropagation();">
                                    <button type="button" class="btn-list-preview" onclick="openFullscreenMedia('{{ $fileUrl }}', '{{ $isFoto ? 'foto' : 'video' }}', @js($file->nama_file))">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted" style="font-size:12px;">
                                    Belum ada file media yang diunggah ke dalam folder ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Instruksi Edit Card -->
        <div class="instruction-card">
            <label for="catatan_pimpinan" class="instruction-label">
                <i class="bi bi-pencil-square me-1"></i> Instruksi Edit untuk Editor
            </label>
            <textarea name="catatan_pimpinan" id="catatan_pimpinan" class="form-control" rows="3" placeholder="Tulis catatan atau instruksi khusus untuk editor..."></textarea>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-3 mb-4">
            <a href="{{ route('pimpinan.seleksi.index') }}" class="btn btn-outline-secondary btn-back">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
            <button type="submit" class="btn btn-send">
                <i class="bi bi-send-fill me-1"></i> Kirim ke Editor
            </button>
        </div>
    </form>
</div>

<!-- CONTAINER FULLSCREEN MEDIA VIEWER -->
<div id="fullscreenViewer" class="fullscreen-viewer">
    <button type="button" class="fullscreen-close-btn" onclick="closeFullscreenMedia()" title="Tutup (Esc)">
        <i class="bi bi-x-lg"></i>
    </button>
    
    <img id="fullscreenImage" class="fullscreen-media-content d-none" src="" alt="Fullscreen Preview">
    <video id="fullscreenVideo" class="fullscreen-media-content d-none" src="" controls></video>
    
    <div id="fullscreenTitle" class="fullscreen-title"></div>
</div>

<script>
    function switchView(viewType) {
        const gridView = document.getElementById('view-grid');
        const listView = document.getElementById('view-list');
        const btnGrid = document.getElementById('btn-grid');
        const btnList = document.getElementById('btn-list');

        if (viewType === 'list') {
            gridView.classList.add('d-none');
            listView.classList.remove('d-none');
            btnList.classList.add('active');
            btnGrid.classList.remove('active');
            localStorage.setItem('sipedok_pimpinan_view', 'list');
        } else {
            listView.classList.add('d-none');
            gridView.classList.remove('d-none');
            btnGrid.classList.add('active');
            btnList.classList.remove('active');
            localStorage.setItem('sipedok_pimpinan_view', 'grid');
        }
    }

    function updateSelectedCount() {
        const checkedCheckboxes = document.querySelectorAll('input.file-checkbox:checked');
        const uniqueSelectedIds = new Set();
        
        checkedCheckboxes.forEach(cb => uniqueSelectedIds.add(cb.value));

        const totalUniqueSelected = uniqueSelectedIds.size;
        document.getElementById('selectedCount').textContent = totalUniqueSelected;

        const allCheckboxes = document.querySelectorAll('input.file-checkbox');
        const allIds = new Set();
        allCheckboxes.forEach(cb => allIds.add(cb.value));

        const selectAllButton = document.getElementById('btnSelectAll');

        if (allIds.size > 0 && totalUniqueSelected === allIds.size) {
            selectAllButton.classList.add('active');
            selectAllButton.innerHTML = '<i class="bi bi-x-circle me-1"></i> Batalkan Semua';
        } else {
            selectAllButton.classList.remove('active');
            selectAllButton.innerHTML = '<i class="bi bi-check2-all me-1"></i> Pilih Semua';
        }

        document.querySelectorAll('.media-card').forEach(card => {
            const id = card.getAttribute('data-file-id');
            const checkbox = document.querySelector('#grid_file_' + id);
            if (checkbox && checkbox.checked) {
                card.classList.add('selected');
            } else {
                card.classList.remove('selected');
            }
        });

        document.querySelectorAll('.list-row').forEach(row => {
            const id = row.getAttribute('data-file-id');
            const checkbox = document.querySelector('#list_file_' + id);
            if (checkbox && checkbox.checked) {
                row.classList.add('selected');
            } else {
                row.classList.remove('selected');
            }
        });
    }

    function syncCheckbox(fileId, checked) {
        document.querySelectorAll('input.file-checkbox[value="' + fileId + '"]').forEach(function(checkbox) {
            checkbox.checked = checked;
        });
        updateSelectedCount();
    }

    function toggleSelectAll() {
        const checkboxes = document.querySelectorAll('input.file-checkbox');
        if (checkboxes.length === 0) return;

        const checkedCheckboxes = document.querySelectorAll('input.file-checkbox:checked');
        const uniqueSelectedIds = new Set();
        checkedCheckboxes.forEach(cb => uniqueSelectedIds.add(cb.value));

        const allIds = new Set();
        checkboxes.forEach(cb => allIds.add(cb.value));

        const shouldCheck = uniqueSelectedIds.size !== allIds.size;

        checkboxes.forEach(function(checkbox) {
            checkbox.checked = shouldCheck;
        });

        updateSelectedCount();
    }

    function openFullscreenMedia(url, type, fileName) {
        const viewer = document.getElementById('fullscreenViewer');
        const image = document.getElementById('fullscreenImage');
        const video = document.getElementById('fullscreenVideo');
        const title = document.getElementById('fullscreenTitle');

        image.classList.add('d-none');
        video.classList.add('d-none');
        video.pause();
        video.src = '';

        title.textContent = fileName || '';

        if (type === 'foto') {
            image.src = url;
            image.classList.remove('d-none');
        } else {
            video.src = url;
            video.classList.remove('d-none');
        }

        viewer.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeFullscreenMedia() {
        const viewer = document.getElementById('fullscreenViewer');
        const image = document.getElementById('fullscreenImage');
        const video = document.getElementById('fullscreenVideo');

        viewer.classList.remove('active');
        video.pause();
        video.src = '';
        image.src = '';
        document.body.style.overflow = '';
    }

    document.addEventListener('DOMContentLoaded', function() {
        const savedView = localStorage.getItem('sipedok_pimpinan_view') || 'grid';
        switchView(savedView);

        document.querySelectorAll('input.file-checkbox').forEach(function(checkbox) {
            checkbox.addEventListener('change', function(event) {
                event.stopPropagation();
                syncCheckbox(this.value, this.checked);
            });
        });

        updateSelectedCount();

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeFullscreenMedia();
            }
        });
    });
</script>

@endsection