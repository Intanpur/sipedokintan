@extends('layouts.app')

@section('title', 'Tugas Editing')

@section('content')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    :root {
        --toska-primary: #0d9488;
        --toska-dark: #0f766e;
        --font-sans: 'Plus Jakarta Sans', sans-serif;
    }

    body,
    .editor-page-wrapper {
        font-family: var(--font-sans) !important;
    }

    .welcome-banner {
        background: var(--toska-primary) !important;
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 1.5rem 2rem !important;
    }

    .welcome-banner h4 {
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 6px;
        color: #fff;
    }

    .welcome-banner p {
        font-size: 14px;
        opacity: .92;
        margin: 0;
        color: #fff;
    }

    .folder-card-item {
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 14px 16px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #fff;
        cursor: pointer;
        transition: .2s ease;
    }

    .folder-card-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, .06);
        border-color: var(--toska-primary);
    }

    .icon-folder-box {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #fef3c7;
        color: #d97706;
        border-radius: 10px;
        font-size: 1.15rem;
    }

    .instruction-box-top {
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-left: 4px solid #f59e0b;
        border-radius: 8px;
        padding: 10px 14px;
        margin-top: 12px;
    }

    .btn-toska {
        background: var(--toska-primary);
        color: #fff;
        border: none;
    }

    .btn-toska:hover,
    .btn-toska:focus {
        background: var(--toska-dark);
        color: #fff;
    }

    .folder-list-item {
        padding: 12px 16px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #fff;
        cursor: pointer;
        transition: .15s ease;
    }

    .folder-list-item:hover {
        background: #f8fafc;
        border-color: var(--toska-primary);
    }

    .media-card {
        height: 100%;
        overflow: hidden;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        transition: .2s ease;
    }

    .media-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, .08);
    }

    .media-preview-box {
        height: 160px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
        background: #f8fafc;
        cursor: pointer;
    }

    .media-preview-box img,
    .media-preview-box video {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .media-card-body {
        padding: 10px;
    }

    /* MODAL PREVIEW FULLSCREEN */
    #previewMediaModal {
        z-index: 1090;
    }

    #previewMediaModal .modal-dialog {
        width: 100vw !important;
        max-width: 100vw !important;
        height: 100vh !important;
        margin: 0 !important;
    }

    #previewMediaModal .modal-content {
        width: 100%;
        height: 100vh !important;
        background: #17191d !important;
        border: none !important;
        border-radius: 0 !important;
        color: #fff;
    }

    #previewMediaModal .modal-header {
        position: absolute;
        z-index: 20;
        top: 0;
        left: 0;
        right: 0;
        min-height: 54px;
        background: rgba(15, 23, 42, .92) !important;
        border-bottom: 1px solid rgba(255, 255, 255, .15) !important;
    }

    #previewMediaModal .modal-body {
        width: 100%;
        height: 100vh;
        padding: 0 !important;
        overflow: hidden;
        position: relative;
    }

    .preview-media-container {
        position: absolute;
        inset: 54px 0 0;
        width: 100%;
        height: calc(100vh - 54px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px 85px;
        overflow: hidden;
    }

    .preview-media-container img {
        display: block;
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
        object-fit: contain;
    }

    .preview-media-container video {
        display: block;
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
        object-fit: contain;
    }

    /* TOMBOL SEBELUMNYA DAN BERIKUTNYA */
    .preview-nav-btn {
        position: absolute;
        z-index: 30;
        top: 50%;
        transform: translateY(-50%);
        width: 48px;
        height: 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255, 255, 255, .25);
        border-radius: 10px;
        background: rgba(0, 0, 0, .48);
        color: #fff;
        font-size: 30px;
        line-height: 1;
        cursor: pointer;
        transition: background .2s, transform .2s;
    }

    .preview-nav-btn:hover {
        background: var(--toska-primary);
        color: #fff;
    }

    .preview-nav-btn:active {
        transform: translateY(-50%) scale(.96);
    }

    .preview-prev {
        left: 20px;
    }

    .preview-next {
        right: 20px;
    }

    .preview-nav-btn:disabled {
        opacity: .3;
        cursor: not-allowed;
    }

    .preview-counter {
        position: absolute;
        z-index: 25;
        bottom: 15px;
        left: 50%;
        transform: translateX(-50%);
        padding: 6px 13px;
        border-radius: 20px;
        background: rgba(0, 0, 0, .6);
        color: #fff;
        font-size: 12px;
        white-space: nowrap;
    }

    #previewModalTitle {
        max-width: calc(100vw - 100px);
    }

    @media (max-width: 576px) {
        .welcome-banner {
            padding: 1.25rem !important;
        }

        #folderDetailView .card-header,
        #folderDetailView .card-body {
            padding: 1rem !important;
        }

        .folder-list-item {
            align-items: flex-start !important;
        }

        .preview-media-container {
            padding: 20px 55px;
        }

        .preview-nav-btn {
            width: 38px;
            height: 48px;
            font-size: 24px;
        }

        .preview-prev {
            left: 8px;
        }

        .preview-next {
            right: 8px;
        }
    }
</style>

<div class="editor-page-wrapper">

    {{-- HEADER --}}
    <div class="card welcome-banner mb-4">
        <h4>Tugas Editing</h4>
        <p>Kelola dan unduh file hasil pilihan pimpinan yang perlu ditindaklanjuti.</p>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4 rounded-3 d-flex align-items-center py-2 px-3 small">
            <i class="bi bi-check-circle-fill me-2"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm mb-4 rounded-3 d-flex align-items-center py-2 px-3 small">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    {{-- DAFTAR FOLDER --}}
    <div id="folderListView">

        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-folder-fill text-warning fs-5"></i>
                <h6 class="fw-bold text-dark mb-0">Daftar Folder</h6>
                <span class="badge bg-light text-secondary border rounded-pill fw-normal" style="font-size:11px">
                    {{ $folders->count() }} Folder
                </span>
            </div>

            <div class="btn-group btn-group-sm border rounded bg-white shadow-sm" role="group">
                <button type="button"
                        class="btn btn-light btn-sm active"
                        id="btnGridView"
                        onclick="switchFolderLayout('grid')"
                        title="Tampilan Grid">
                    <i class="bi bi-grid-fill"></i>
                </button>

                <button type="button"
                        class="btn btn-light btn-sm text-muted"
                        id="btnListView"
                        onclick="switchFolderLayout('list')"
                        title="Tampilan List">
                    <i class="bi bi-list-ul"></i>
                </button>
            </div>
        </div>

        {{-- GRID FOLDER --}}
        <div class="row g-3" id="folders-grid">

            @forelse($folders as $folder)

                @php
                    $filesACC = $folder->dokumentasi->filter(function ($file) {
                        return in_array(strtolower($file->status ?? ''), [
                            'dipilih', 'editing', 'selesai'
                        ]);
                    });

                    $firstInstruksi = $folder->catatan_pimpinan;

                    if (empty($firstInstruksi)) {
                        $fileWithInstruksi = $filesACC->first(function ($file) {
                            return !empty($file->instruksi_edit);
                        });

                        if ($fileWithInstruksi) {
                            $firstInstruksi = $fileWithInstruksi->instruksi_edit;
                        }
                    }

                    $filesData = $filesACC->map(function ($file) {
                        $rawPath = ltrim(
                            str_replace('\\', '/', $file->path_file ?? $file->file_path ?? $file->path ?? ''),
                            '/'
                        );

                        if (str_starts_with($rawPath, 'public/')) {
                            $rawPath = substr($rawPath, 7);
                        }

                        $cleanPath = preg_replace('#^storage/#', '', $rawPath);

                        $fileUrl = preg_match('#^https?://#i', $rawPath)
                            ? $rawPath
                            : route('media.file', $file->id);

                        $tipeFile = strtolower($file->tipe_file ?? '');
                        $extPath = strtolower(pathinfo($rawPath, PATHINFO_EXTENSION));
                        $extName = strtolower(pathinfo($file->nama_file ?? '', PATHINFO_EXTENSION));

                        $imageExts = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'bmp', 'svg'];
                        $videoExts = ['mp4', 'mov', 'avi', 'mkv', 'webm'];

                        $isImage = $tipeFile === 'foto'
                            || in_array($extPath, $imageExts)
                            || in_array($extName, $imageExts);

                        $isVideo = $tipeFile === 'video'
                            || in_array($extPath, $videoExts)
                            || in_array($extName, $videoExts);

                        return [
                            'id' => $file->id,
                            'nama_file' => $file->nama_file ?? 'File tanpa nama',
                            'url' => $fileUrl,
                            'type' => $isVideo ? 'video' : ($isImage ? 'image' : 'file'),
                            'download_url' => route('editor.editing.download', $file->id),
                        ];
                    })->values();
                @endphp

                <div class="col-xl-3 col-lg-4 col-md-6"
                     id="folder-card-{{ $folder->id }}">

                    <div class="folder-card-item shadow-sm"
                         role="button"
                         tabindex="0"
                         onclick="openFolderInline(
                            @js($folder->nama_folder),
                            @js($firstInstruksi),
                            @js($filesData),
                            @js(route('editor.downloadZip', $folder->id))
                         )"
                         onkeydown="if(event.key === 'Enter' || event.key === ' ') { event.preventDefault(); this.click(); }">

                        <div>
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <div class="icon-folder-box">
                                    <i class="bi bi-folder-fill"></i>
                                </div>

                                <div class="overflow-hidden">
                                    <h6 class="fw-bold text-dark text-truncate mb-0"
                                        style="font-size:14px"
                                        title="{{ $folder->nama_folder }}">
                                        {{ $folder->nama_folder }}
                                    </h6>

                                    <span class="text-muted d-block" style="font-size:11px">
                                        <i class="bi bi-files me-1"></i>
                                        {{ $filesACC->count() }} File
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="pt-2 border-top d-flex align-items-center justify-content-between gap-2 mt-3">
                            <span class="text-muted" style="font-size:11px">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ \Carbon\Carbon::parse($folder->created_at)->format('d M Y') }}
                            </span>

                            <div class="d-flex gap-1"
                                 onclick="event.stopPropagation()">

                                <button type="button"
                                        class="btn btn-toska btn-sm px-2 py-1 rounded-pill fw-medium"
                                        style="font-size:11px"
                                        onclick="event.stopPropagation(); openFolderInline(
                                            @js($folder->nama_folder),
                                            @js($firstInstruksi),
                                            @js($filesData),
                                            @js(route('editor.downloadZip', $folder->id))
                                        )">
                                    <i class="bi bi-folder2-open me-1"></i>Buka
                                </button>

                                <a href="{{ route('editor.downloadZip', $folder->id) }}"
                                   class="btn btn-warning text-dark btn-sm px-2 py-1 rounded-pill fw-medium"
                                   style="font-size:11px"
                                   onclick="event.stopPropagation()">
                                    <i class="bi bi-file-earmark-zip-fill me-1"></i>ZIP
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            @empty
                <div class="col-12">
                    <div class="card border-0 shadow-sm p-4 text-center rounded-3">
                        <i class="bi bi-folder-x fs-2 text-muted mb-2"></i>
                        <h6 class="fw-bold text-dark mb-1">Belum Ada Folder</h6>
                        <small class="text-muted">
                            Belum ada folder yang dikirim dari pimpinan saat ini.
                        </small>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- LIST FOLDER --}}
        <div class="d-none flex-column gap-2" id="folders-list">

            @foreach($folders as $folder)

                @php
                    $filesACC = $folder->dokumentasi->filter(function ($file) {
                        return in_array(strtolower($file->status ?? ''), [
                            'dipilih', 'editing', 'selesai'
                        ]);
                    });

                    $firstInstruksi = $folder->catatan_pimpinan;

                    if (empty($firstInstruksi)) {
                        $fileWithInstruksi = $filesACC->first(function ($file) {
                            return !empty($file->instruksi_edit);
                        });

                        if ($fileWithInstruksi) {
                            $firstInstruksi = $fileWithInstruksi->instruksi_edit;
                        }
                    }

                    $filesData = $filesACC->map(function ($file) {
                        $rawPath = ltrim(
                            str_replace('\\', '/', $file->path_file ?? $file->file_path ?? $file->path ?? ''),
                            '/'
                        );

                        if (str_starts_with($rawPath, 'public/')) {
                            $rawPath = substr($rawPath, 7);
                        }

                        $cleanPath = preg_replace('#^storage/#', '', $rawPath);

                        $fileUrl = preg_match('#^https?://#i', $rawPath)
                            ? $rawPath
                            : route('media.file', $file->id);

                        $tipeFile = strtolower($file->tipe_file ?? '');
                        $extPath = strtolower(pathinfo($rawPath, PATHINFO_EXTENSION));
                        $extName = strtolower(pathinfo($file->nama_file ?? '', PATHINFO_EXTENSION));

                        $imageExts = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'bmp', 'svg'];
                        $videoExts = ['mp4', 'mov', 'avi', 'mkv', 'webm'];

                        $isImage = $tipeFile === 'foto'
                            || in_array($extPath, $imageExts)
                            || in_array($extName, $imageExts);

                        $isVideo = $tipeFile === 'video'
                            || in_array($extPath, $videoExts)
                            || in_array($extName, $videoExts);

                        return [
                            'id' => $file->id,
                            'nama_file' => $file->nama_file ?? 'File tanpa nama',
                            'url' => $fileUrl,
                            'type' => $isVideo ? 'video' : ($isImage ? 'image' : 'file'),
                            'download_url' => route('editor.editing.download', $file->id),
                        ];
                    })->values();
                @endphp

                <div class="folder-list-item d-flex align-items-center justify-content-between gap-3 shadow-sm"
                     id="folder-list-{{ $folder->id }}"
                     role="button"
                     tabindex="0"
                     onclick="openFolderInline(
                        @js($folder->nama_folder),
                        @js($firstInstruksi),
                        @js($filesData),
                        @js(route('editor.downloadZip', $folder->id))
                     )"
                     onkeydown="if(event.key === 'Enter' || event.key === ' ') { event.preventDefault(); this.click(); }">

                    <div class="d-flex align-items-center gap-3 overflow-hidden">
                        <div class="icon-folder-box">
                            <i class="bi bi-folder-fill"></i>
                        </div>

                        <div class="overflow-hidden">
                            <h6 class="fw-bold text-dark text-truncate mb-0" style="font-size:13.5px">
                                {{ $folder->nama_folder }}
                            </h6>

                            <div class="d-flex align-items-center gap-2 text-muted flex-wrap" style="font-size:11px">
                                <span><i class="bi bi-files me-1"></i>{{ $filesACC->count() }} File</span>
                                <span>•</span>
                                <span><i class="bi bi-calendar3 me-1"></i>{{ \Carbon\Carbon::parse($folder->created_at)->format('d M Y') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-shrink-0"
                         onclick="event.stopPropagation()">

                        <button type="button"
                                class="btn btn-toska btn-sm rounded-pill px-3 py-1"
                                style="font-size:11px"
                                onclick="event.stopPropagation(); openFolderInline(
                                    @js($folder->nama_folder),
                                    @js($firstInstruksi),
                                    @js($filesData),
                                    @js(route('editor.downloadZip', $folder->id))
                                )">
                            <i class="bi bi-folder2-open me-1"></i>Buka
                        </button>

                        <a href="{{ route('editor.downloadZip', $folder->id) }}"
                           class="btn btn-warning text-dark btn-sm rounded-pill px-3 py-1"
                           style="font-size:11px"
                           onclick="event.stopPropagation()">
                            <i class="bi bi-file-earmark-zip-fill me-1"></i>Unduh ZIP
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- DETAIL ISI FOLDER --}}
    <div id="folderDetailView" class="d-none">
        <div class="card border-0 shadow-sm rounded-3">

            <div class="card-header bg-white py-3 px-4 border-bottom">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold text-dark mb-1" id="detailFolderTitle">Nama Folder</h5>
                        <small class="text-muted" id="detailFolderCount">0 File</small>
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <a href="#"
                           id="detailZipBtn"
                           class="btn btn-warning text-dark fw-bold btn-sm rounded-pill px-3 py-2">
                            <i class="bi bi-file-earmark-zip-fill me-1"></i>
                            Unduh Semua (ZIP)
                        </a>

                        <button type="button"
                                class="btn btn-secondary btn-sm rounded-pill px-3 py-2 fw-medium"
                                onclick="closeFolderInline()">
                            <i class="bi bi-arrow-left me-1"></i>Kembali
                        </button>
                    </div>
                </div>

                <div id="detailInstructionContainer" class="instruction-box-top d-none">
                    <div class="d-flex align-items-start gap-2">
                        <i class="bi bi-chat-left-text-fill text-warning fs-6 mt-1"></i>
                        <div>
                            <strong class="text-dark small d-block fw-bold">CATATAN PIMPINAN:</strong>
                            <span class="text-secondary small fw-medium" id="detailInstructionText"></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body p-4">
                <div class="row g-3" id="detailFilesGrid"></div>
            </div>
        </div>
    </div>

</div>

{{-- MODAL PREVIEW FULLSCREEN --}}
<div class="modal fade" id="previewMediaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">

            {{-- HEADER DENGAN TOMBOL X DI POJOK KANAN ATAS --}}
            <div class="modal-header py-2 px-3">
                <h6 class="modal-title fw-bold text-truncate" id="previewModalTitle">
                    Preview File
                </h6>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                        aria-label="Tutup"
                        title="Tutup preview"></button>
            </div>

            <div class="modal-body">
                <div id="modalMediaContent" class="preview-media-container"></div>

                {{-- PANAH KIRI --}}
                <button type="button"
                        id="previewPrevBtn"
                        class="preview-nav-btn preview-prev d-none"
                        aria-label="Media sebelumnya"
                        title="Sebelumnya"
                        onclick="navigatePreview(-1)">
                    &#8249;
                </button>

                {{-- PANAH KANAN --}}
                <button type="button"
                        id="previewNextBtn"
                        class="preview-nav-btn preview-next d-none"
                        aria-label="Media berikutnya"
                        title="Berikutnya"
                        onclick="navigatePreview(1)">
                    &#8250;
                </button>

                {{-- NOMOR FOTO/VIDEO --}}
                <div id="previewCounter" class="preview-counter d-none"></div>
            </div>
        </div>
    </div>
</div>

<script>
    let previewFiles = [];
    let currentPreviewIndex = 0;
    let previewModalInstance = null;

    function switchFolderLayout(mode) {
        const grid = document.getElementById('folders-grid');
        const list = document.getElementById('folders-list');
        const btnGrid = document.getElementById('btnGridView');
        const btnList = document.getElementById('btnListView');

        if (!grid || !list || !btnGrid || !btnList) return;

        if (mode === 'grid') {
            grid.classList.remove('d-none');
            list.classList.add('d-none');
            list.classList.remove('d-flex');

            btnGrid.classList.add('active');
            btnGrid.classList.remove('text-muted');
            btnList.classList.remove('active');
            btnList.classList.add('text-muted');
        } else {
            grid.classList.add('d-none');
            list.classList.remove('d-none');
            list.classList.add('d-flex');

            btnList.classList.add('active');
            btnList.classList.remove('text-muted');
            btnGrid.classList.remove('active');
            btnGrid.classList.add('text-muted');
        }
    }

    function openFolderInline(folderName, instruction, files, zipUrl) {
        const listView = document.getElementById('folderListView');
        const detailView = document.getElementById('folderDetailView');
        const title = document.getElementById('detailFolderTitle');
        const count = document.getElementById('detailFolderCount');
        const zipButton = document.getElementById('detailZipBtn');
        const grid = document.getElementById('detailFilesGrid');

        if (!listView || !detailView || !grid) return;

        files = Array.isArray(files) ? files : [];

        listView.classList.add('d-none');
        detailView.classList.remove('d-none');

        title.textContent = folderName || 'Folder tanpa nama';
        count.textContent = files.length + ' File';
        zipButton.href = zipUrl || '#';

        const instructionContainer = document.getElementById('detailInstructionContainer');
        const instructionText = document.getElementById('detailInstructionText');

        if (instruction && String(instruction).trim() !== '') {
            instructionText.textContent = instruction;
            instructionContainer.classList.remove('d-none');
        } else {
            instructionText.textContent = '';
            instructionContainer.classList.add('d-none');
        }

        grid.innerHTML = '';

        if (files.length === 0) {
            grid.innerHTML = `
                <div class="col-12 text-center py-5 text-muted">
                    <i class="bi bi-images fs-1 d-block mb-2 text-secondary"></i>
                    <div>Belum ada file berstatus dipilih, editing, atau selesai di folder ini.</div>
                </div>`;
        } else {
            files.forEach(function(file) {
                const col = document.createElement('div');
                col.className = 'col-xl-3 col-lg-4 col-md-6';

                const card = document.createElement('div');
                card.className = 'media-card';

                const previewBox = document.createElement('div');
                previewBox.className = 'media-preview-box';

                const name = file.nama_file || 'File tanpa nama';

                if (file.type === 'image') {
                    const img = document.createElement('img');
                    img.src = file.url;
                    img.alt = name;
                    img.loading = 'lazy';

                    img.onerror = function() {
                        previewBox.innerHTML = `
                            <div class="text-center text-muted p-3">
                                <i class="bi bi-image fs-1 d-block"></i>
                                <small>Foto tidak dapat dimuat</small>
                            </div>`;
                    };

                    previewBox.appendChild(img);

                } else if (file.type === 'video') {
                    const video = document.createElement('video');
                    video.src = file.url + '#t=0.5';
                    video.preload = 'metadata';
                    video.muted = true;
                    previewBox.appendChild(video);

                    const playIcon = document.createElement('div');
                    playIcon.className = 'position-absolute top-50 start-50 translate-middle bg-dark bg-opacity-50 rounded-circle p-2';
                    playIcon.innerHTML = '<i class="bi bi-play-fill text-white fs-5"></i>';
                    previewBox.appendChild(playIcon);

                } else {
                    previewBox.innerHTML = `
                        <div class="text-secondary text-center p-3">
                            <i class="bi bi-file-earmark fs-1"></i>
                            <div class="small">Pratinjau tidak tersedia</div>
                        </div>`;
                }

                previewBox.addEventListener('click', function() {
                    const mediaFiles = files.filter(function(item) {
                        return item.type === 'image' || item.type === 'video';
                    });

                    const clickedIndex = mediaFiles.findIndex(function(item) {
                        return String(item.id) === String(file.id);
                    });

                    if (clickedIndex !== -1) {
                        openPreviewGallery(mediaFiles, clickedIndex);
                    } else {
                        previewMedia(file.url, file.type, name);
                    }
                });

                const body = document.createElement('div');
                body.className = 'media-card-body';

                const fileName = document.createElement('span');
                fileName.className = 'fw-bold text-dark d-block text-truncate small';
                fileName.textContent = name;
                fileName.title = name;

                const footer = document.createElement('div');
                footer.className = 'd-flex align-items-center justify-content-between gap-2 mt-2 pt-2 border-top';

                const typeBadge = document.createElement('span');
                typeBadge.className = 'badge bg-light text-secondary border rounded-pill';

                if (file.type === 'image') {
                    typeBadge.innerHTML = '<i class="bi bi-image me-1"></i>Foto';
                } else if (file.type === 'video') {
                    typeBadge.innerHTML = '<i class="bi bi-camera-video me-1"></i>Video';
                } else {
                    typeBadge.innerHTML = '<i class="bi bi-file-earmark me-1"></i>File';
                }

                const downloadLink = document.createElement('a');
                downloadLink.href = file.download_url || '#';
                downloadLink.className = 'btn btn-sm btn-primary rounded-circle d-flex align-items-center justify-content-center';
                downloadLink.style.width = '28px';
                downloadLink.style.height = '28px';
                downloadLink.title = 'Unduh file ini';
                downloadLink.innerHTML = '<i class="bi bi-download"></i>';

                footer.appendChild(typeBadge);
                footer.appendChild(downloadLink);

                body.appendChild(fileName);
                body.appendChild(footer);

                card.appendChild(previewBox);
                card.appendChild(body);
                col.appendChild(card);
                grid.appendChild(col);
            });
        }

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    /*
     * Buka preview gallery. Panah menelusuri semua foto/video
     * dalam folder aktif, bukan berpindah ke folder lain.
     */
    function openPreviewGallery(mediaFiles, index) {
        previewFiles = Array.isArray(mediaFiles) ? mediaFiles : [];
        currentPreviewIndex = index;

        if (previewFiles.length === 0) return;

        renderPreviewAtIndex();

        const modalElement = document.getElementById('previewMediaModal');

        if (typeof bootstrap === 'undefined' || !bootstrap.Modal) {
            alert('Bootstrap Modal belum tersedia. Periksa JavaScript Bootstrap di layouts.app.');
            return;
        }

        previewModalInstance = bootstrap.Modal.getOrCreateInstance(modalElement);
        previewModalInstance.show();
    }

    function renderPreviewAtIndex() {
        if (!previewFiles.length) return;

        const file = previewFiles[currentPreviewIndex];
        const content = document.getElementById('modalMediaContent');
        const title = document.getElementById('previewModalTitle');
        const prevBtn = document.getElementById('previewPrevBtn');
        const nextBtn = document.getElementById('previewNextBtn');
        const counter = document.getElementById('previewCounter');

        // Hentikan video yang sedang diputar sebelum mengganti media.
        content.querySelectorAll('video').forEach(function(video) {
            video.pause();
            video.removeAttribute('src');
            video.load();
        });

        content.innerHTML = '';
        title.textContent = file.nama_file || 'Preview File';

        if (file.type === 'image') {
            const img = document.createElement('img');
            img.src = file.url;
            img.alt = file.nama_file || 'Foto';
            content.appendChild(img);

        } else if (file.type === 'video') {
            const video = document.createElement('video');
            video.src = file.url;
            video.controls = true;
            video.autoplay = true;
            video.playsInline = true;
            content.appendChild(video);
        }

        const hasMultiple = previewFiles.length > 1;

        prevBtn.classList.toggle('d-none', !hasMultiple);
        nextBtn.classList.toggle('d-none', !hasMultiple);
        counter.classList.toggle('d-none', !hasMultiple);

        counter.textContent = (currentPreviewIndex + 1) + ' / ' + previewFiles.length;
    }

    function navigatePreview(direction) {
        if (previewFiles.length <= 1) return;

        currentPreviewIndex += direction;

        // Ulangi dari awal/akhir ketika mencapai batas gallery.
        if (currentPreviewIndex < 0) {
            currentPreviewIndex = previewFiles.length - 1;
        } else if (currentPreviewIndex >= previewFiles.length) {
            currentPreviewIndex = 0;
        }

        renderPreviewAtIndex();
    }

    /*
     * Preview file non-media.
     */
    function previewMedia(url, type, fileName) {
        if (type === 'image' || type === 'video') {
            openPreviewGallery([{
                url: url,
                type: type,
                nama_file: fileName
            }], 0);
            return;
        }

        alert('File ini tidak mendukung pratinjau langsung.');
    }

    function closeFolderInline() {
        document.getElementById('folderDetailView').classList.add('d-none');
        document.getElementById('folderListView').classList.remove('d-none');
    }

    document.addEventListener('DOMContentLoaded', function() {
        const modalElement = document.getElementById('previewMediaModal');

        if (modalElement) {
            modalElement.addEventListener('hidden.bs.modal', function() {
                const content = document.getElementById('modalMediaContent');

                content.querySelectorAll('video').forEach(function(video) {
                    video.pause();
                    video.removeAttribute('src');
                    video.load();
                });

                content.innerHTML = '';
                previewFiles = [];
                currentPreviewIndex = 0;
            });
        }

        // Navigasi menggunakan tombol panah keyboard.
        document.addEventListener('keydown', function(event) {
            const modalOpen = modalElement &&
                modalElement.classList.contains('show');

            if (!modalOpen) return;

            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                navigatePreview(-1);
            } else if (event.key === 'ArrowRight') {
                event.preventDefault();
                navigatePreview(1);
            }
        });

        // Otomatis buka folder yang dipilih dari dashboard.
        const selectedFolderId = @js($selectedFolderId ?? null);

        if (selectedFolderId !== null && selectedFolderId !== '') {
            const wrapper = document.getElementById(
                'folder-card-' + selectedFolderId
            );

            const gridCard = wrapper
                ? wrapper.querySelector('.folder-card-item')
                : null;

            const listItem = document.getElementById(
                'folder-list-' + selectedFolderId
            );

            if (gridCard) {
                switchFolderLayout('grid');
                gridCard.click();
            } else if (listItem) {
                switchFolderLayout('list');
                listItem.click();
            }
        }
    });
</script>

@endsection
