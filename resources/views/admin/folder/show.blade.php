@extends('layouts.app')

@section('title', 'Detail Monitoring Aktivitas - ' . ($folder->nama_folder ?? 'SIPEDOK'))

@section('content')
<!-- GOOGLE FONTS & BOOTSTRAP ICONS -->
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
        background-color: var(--bg-main) !important;
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #334155;
    }

    .card-modern {
        background: #ffffff;
        border: 1px solid var(--card-border);
        border-radius: 10px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
    }

    .media-card {
        border: 1px solid var(--card-border);
        border-radius: 8px;
        background: #ffffff;
        transition: all 0.2s ease-in-out;
        overflow: hidden;
        cursor: pointer;
    }

    .media-card:hover {
        transform: translateY(-2px);
        border-color: #cbd5e1;
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.05);
    }

    .media-thumb-container {
        height: 140px;
        background-color: #f1f5f9;
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .media-thumb-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .media-card:hover .media-thumb-img {
        transform: scale(1.03);
    }

    .play-overlay {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 40px;
        height: 40px;
        background: rgba(15, 23, 42, 0.65);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 18px;
    }

    /* BADGE GRID VIEW NETRAL (PUTIH / SLATE LIGHT) */
    .badge-media-neutral {
        background-color: #ffffff;
        color: #475569;
        font-weight: 600;
        font-size: 10px;
        border: 1px solid #cbd5e1;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    /* Filter Buttons */
    .filter-btn-custom {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #475569;
        font-weight: 600;
        font-size: 0.825rem;
        padding: 0.4rem 0.9rem;
        border-radius: 6px;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .filter-btn-custom.active, .filter-btn-custom:hover {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        color: #ffffff;
    }

    /* View Switcher Buttons (Grid / List) */
    .view-btn-custom {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #475569;
        font-weight: 600;
        font-size: 0.825rem;
        padding: 0.4rem 0.9rem;
        border-radius: 6px;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .view-btn-custom:hover {
        background-color: #f1f5f9;
        border-color: #cbd5e1;
        color: #1e293b;
    }

    .view-btn-custom.active {
        background-color: #e2e8f0;
        border-color: #94a3b8;
        color: #0f172a;
    }

    .search-container {
        width: 280px;
        max-width: 100%;
    }

    .search-container .input-group-text {
        background-color: #ffffff;
        border-color: #cbd5e1;
        color: #94a3b8;
        border-radius: 8px 0 0 8px;
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
    }

    .search-container .form-control {
        border-color: #cbd5e1;
        font-size: 0.875rem;
        padding: 0.375rem 0.75rem;
        height: auto;
    }

    .search-container .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: none;
    }

    .table-list-view tbody tr {
        cursor: pointer;
        transition: background-color 0.2s;
    }
    
    .table-list-view tbody tr:hover {
        background-color: #f1f5f9;
    }

    .modal-fullscreen-custom {
        width: 100vw;
        max-width: 100vw;
        height: 100vh;
        margin: 0;
        padding: 0;
    }

    .modal-fullscreen-custom .modal-content {
        height: 100vh;
        border: none;
        border-radius: 0;
        background-color: #0f172a;
    }

    .viewer-header-custom {
        background: #1e293b;
        padding: 12px 24px;
        border-bottom: 1px solid #334155;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .nav-drive-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(30, 41, 59, 0.8);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        transition: all 0.2s ease;
        z-index: 1060;
    }

    .nav-drive-btn:hover {
        background: var(--primary-color);
        color: white;
    }

    .nav-drive-prev { left: 24px; }
    .nav-drive-next { right: 24px; }

    .btn-icon-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.2s ease;
        text-decoration: none;
    }

    .btn-icon-circle:hover {
        background: rgba(255, 255, 255, 0.25);
        color: #fff;
    }
</style>

<div class="container-fluid px-4 py-3">

    {{-- HEADER HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0 text-dark">Detail Monitoring Aktivitas</h5>
        <a href="{{ route('admin.folder.index') }}" class="btn btn-outline-secondary btn-sm px-3 rounded-2 fw-medium">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    {{-- DETAIL INFORMASI --}}
    <div class="card card-modern mb-3">
        <div class="card-header bg-white border-bottom py-2 px-3">
            <span class="fw-bold text-dark fs-7"><i class="bi bi-folder-fill text-warning me-2"></i>Informasi Kegiatan & Pengunggah</span>
        </div>
        <div class="card-body p-3">
            <div class="row g-3 fs-7 align-items-center">
                <div class="col-md-3">
                    <span class="text-muted d-block text-uppercase fw-bold fs-8">NAMA KEGIATAN</span>
                    <span class="fw-semibold text-primary">{{ $folder->kegiatan->nama_kegiatan ?? $folder->nama_folder }}</span>
                </div>
                <div class="col-md-2">
                    <span class="text-muted d-block text-uppercase fw-bold fs-8">PENGUNGGAH</span>
                    <span class="fw-semibold text-dark">{{ $folder->user->name ?? $folder->uploader->name ?? '-' }}</span>
                </div>
                <div class="col-md-3">
                    <span class="text-muted d-block text-uppercase fw-bold fs-8">TANGGAL UPLOAD</span>
                    <span class="fw-semibold text-dark">{{ $folder->created_at ? $folder->created_at->format('d F Y, H:i') . ' WIB' : '-' }}</span>
                </div>
                <div class="col-md-4">
                    <div class="row text-center g-2">
                        <div class="col-4">
                            <span class="text-muted d-block text-uppercase fw-bold fs-8">FOTO</span>
                            <span class="fw-semibold text-dark fs-7">{{ $totalFoto ?? 0 }}</span>
                        </div>
                        <div class="col-4">
                            <span class="text-muted d-block text-uppercase fw-bold fs-8">VIDEO</span>
                            <span class="fw-semibold text-dark fs-7">{{ $totalVideo ?? 0 }}</span>
                        </div>
                        <div class="col-4">
                            <span class="text-muted d-block text-uppercase fw-bold fs-8">UKURAN</span>
                            <span class="fw-semibold text-dark fs-7">{{ $totalUkuranFormatted ?? '0 KB' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- BARIS FILTER & VIEW SWITCHER --}}
    <div class="card card-modern p-3 mb-3">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            
            <!-- SISI KIRI: FILTER KATEGORI -->
            <div class="d-flex align-items-center gap-2" id="filterContainer">
                <button class="filter-btn-custom active" data-filter="all">Semua Media</button>
                <button class="filter-btn-custom" data-filter="foto"><i class="bi bi-image me-1"></i> Foto</button>
                <button class="filter-btn-custom" data-filter="video"><i class="bi bi-camera-video me-1"></i> Video</button>
            </div>

            <!-- SISI KANAN: TOGGLE GRID / LIST -->
            <div class="d-flex align-items-center gap-2">
                <button class="view-btn-custom active" id="btnGridView" title="Tampilan Grid">
                    <i class="bi bi-grid-3x3-gap-fill me-1"></i> Grid
                </button>
                <button class="view-btn-custom" id="btnListView" title="Tampilan List">
                    <i class="bi bi-list-ul me-1"></i> List
                </button>
            </div>

        </div>
    </div>

    {{-- GALERI DOKUMENTASI MEDIA --}}
    <div class="card card-modern p-3">
        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom flex-wrap gap-2">
            <!-- JUDUL HEADER KIRI -->
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-table text-success fs-5"></i>
                <h6 class="fw-bold mb-0 text-dark fs-6">Tabel Monitoring Aktivitas</h6>
            </div>

            <!-- SEARCH BAR KANAN -->
            <div class="search-container">
                <div class="input-group">
                    <span class="input-group-text border-end-0">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Cari kegiatan atau pengunggah..." onkeyup="filterTable()" style="border-radius: 0 8px 8px 0;">
                </div>
            </div>
        </div>

        <!-- GRID VIEW -->
        <div class="row g-3" id="mediaGrid">
            @forelse($files as $index =>$file)
                @php
                    $fileName =$file->nama_file ?? 'Berkas Media';
                    $isImage = (strtolower($file->tipe_file ?? '') === 'foto');
                    $mediaType =$isImage ? 'foto' : 'video';
                    $fileUrl = route('media.file',$file->id);
                    
                    $bytes = (int) ($file->ukuran_file ?? 0);
                    if ($bytes >= 1048576) {
                        $displaySize = number_format($bytes / 1048576, 2) . ' MB';
                    } elseif ($bytes >= 1024) {
                        $displaySize = number_format($bytes / 1024, 2) . ' KB';
                    } elseif ($bytes > 0) {
                        $displaySize =$bytes . ' B';
                    } else {
                        $displaySize = '0 KB';
                    }
                @endphp

                <div class="col-xl-2 col-lg-3 col-md-4 col-6 media-item" data-index="{{ $index }}" data-type="{{ $mediaType }}" data-name="{{ strtolower($fileName) }}">
                    <div class="media-card h-100 d-flex flex-column" onclick="openDriveViewer({{ $index }})" title="{{ $fileName }}">
                        
                        <div class="media-thumb-container">
                            @if($isImage)
                                <img src="{{ $fileUrl }}" alt="{{ $fileName }}" class="media-thumb-img" loading="lazy">
                                <span class="badge badge-media-neutral position-absolute top-0 start-0 m-2 rounded-pill px-2">Foto</span>
                            @else
                                <video src="{{ $fileUrl }}#t=0.5" class="media-thumb-img" preload="metadata"></video>
                                <div class="play-overlay"><i class="bi bi-play-fill ms-1"></i></div>
                                <span class="badge badge-media-neutral position-absolute top-0 start-0 m-2 rounded-pill px-2">Video</span>
                            @endif
                        </div>

                        <div class="p-2 d-flex flex-column justify-content-between flex-grow-1">
                            <h6 class="fw-semibold text-truncate mb-1 fs-7 text-dark" title="{{ $fileName }}">
                                {{ $fileName }}
                            </h6>
                            <div class="text-muted fs-8 fw-medium">
                                <i class="bi bi-hdd me-1"></i>{{ $displaySize }}
                            </div>
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5 text-muted">
                    <i class="bi bi-images display-5 d-block mb-2 text-secondary"></i>
                    <h6 class="fw-bold mb-1">Folder Ini Masih Kosong</h6>
                    <p class="fs-7 mb-0">Belum ada foto atau video yang diunggah ke dalam folder ini.</p>
                </div>
            @endforelse
        </div>

        <!-- LIST VIEW -->
        <div class="table-responsive d-none" id="mediaListTable">
            <table class="table table-hover align-middle table-list-view fs-7 mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;"></th>
                        <th>Nama Berkas</th>
                        <th>Tipe Media</th>
                        <th>Ukuran File</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody id="mediaListTableBody"></tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        <div class="d-flex justify-content-between align-items-center mt-4 pt-2 border-top" id="paginationWrapper">
            <span class="text-muted fs-8" id="paginationInfo">Menampilkan 0 dari 0 item</span>
            <nav>
                <ul class="pagination pagination-sm mb-0" id="paginationList"></ul>
            </nav>
        </div>
    </div>

</div>

<!-- MODAL PREVIEW FULLSCREEN -->
<div class="modal fade" id="driveViewerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen-custom">
        <div class="modal-content text-white">
            
            <div class="viewer-header-custom">
                <div>
                    <h6 class="fw-bold text-white mb-0" id="viewerFileName">Nama Berkas</h6>
                    <small class="text-white-50 fs-8" id="viewerMetaInfo">-</small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a id="downloadBtn" href="#" download class="btn-icon-circle" title="Unduh File">
                        <i class="bi bi-download"></i>
                    </a>
                    <button type="button" class="btn-icon-circle border-0" data-bs-dismiss="modal" aria-label="Close">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>

            <div class="modal-body text-center p-0 d-flex align-items-center justify-content-center position-relative" style="background: #090d16; height: calc(100vh - 65px);">
                <button class="nav-drive-btn nav-drive-prev" onclick="prevMedia()">
                    <i class="bi bi-chevron-left"></i>
                </button>

                <div class="p-4 w-100 h-100 d-flex align-items-center justify-content-center">
                    <div id="photoViewerContainer" class="d-none w-100 h-100 d-flex align-items-center justify-content-center">
                        <img id="viewerImage" src="" class="img-fluid rounded-2" style="max-height: 85vh; max-width: 90vw; object-fit: contain;">
                    </div>

                    <div id="videoViewerContainer" class="d-none w-100 h-100 d-flex align-items-center justify-content-center">
                        <video id="viewerVideo" controls class="rounded-2" style="max-height: 85vh; max-width: 90vw;">
                            <source src="" id="viewerVideoSource" type="video/mp4">
                        </video>
                    </div>
                </div>

                <button class="nav-drive-btn nav-drive-next" onclick="nextMedia()">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Nama file dibuat pengguna (bisa diubah petugas), jadi wajib di-escape sebelum masuk innerHTML.
    function escHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    const rawFiles = @json($files);
    
    const mediaList = rawFiles.map((file, index) => {
        const fileName = file.nama_file || 'Berkas Media';
        const isImage = ((file.tipe_file || '').toLowerCase() === 'foto');
        const bytes = parseInt(file.ukuran_file || 0);
        
        let displaySize = '0 KB';
        if (bytes >= 1048576) {
            displaySize = (bytes / 1048576).toFixed(2) + ' MB';
        } else if (bytes >= 1024) {
            displaySize = (bytes / 1024).toFixed(2) + ' KB';
        } else if (bytes > 0) {
            displaySize = bytes + ' B';
        }

        return {
            id: file.id || index,
            index: index,
            url: "/media/file/" + file.id,
            fileName: fileName,
            type: isImage ? 'foto' : 'video',
            size: displaySize
        };
    });

    let currentIndex = 0;
    let currentPage = 1;
    const itemsPerPage = 12;
    let viewMode = 'grid';
    let currentFilter = 'all';
    let currentSearch = '';

    const driveModal = new bootstrap.Modal(document.getElementById('driveViewerModal'));
    const viewerImage = document.getElementById('viewerImage');
    const viewerVideo = document.getElementById('viewerVideo');
    const viewerVideoSource = document.getElementById('viewerVideoSource');
    const photoContainer = document.getElementById('photoViewerContainer');
    const videoContainer = document.getElementById('videoViewerContainer');
    const viewerFileName = document.getElementById('viewerFileName');
    const viewerMetaInfo = document.getElementById('viewerMetaInfo');
    const downloadBtn = document.getElementById('downloadBtn');

    function filterTable() {
        const input = document.getElementById('searchInput');
        currentSearch = input.value.toLowerCase().trim();
        currentPage = 1;
        renderMedia();
    }

    function getFilteredMedia() {
        return mediaList.filter(item => {
            const matchesFilter = (currentFilter === 'all') || (item.type === currentFilter);
            const matchesSearch = item.fileName.toLowerCase().includes(currentSearch);
            return matchesFilter && matchesSearch;
        });
    }

    function renderMedia() {
        const filtered = getFilteredMedia();
        const totalItems = filtered.length;
        const totalPages = Math.ceil(totalItems / itemsPerPage) || 1;

        if (currentPage > totalPages) currentPage = totalPages;

        const startIdx = (currentPage - 1) * itemsPerPage;
        const endIdx = startIdx + itemsPerPage;
        const paginatedItems = filtered.slice(startIdx, endIdx);

        if (viewMode === 'grid') {
            document.getElementById('mediaGrid').classList.remove('d-none');
            document.getElementById('mediaListTable').classList.add('d-none');

            document.querySelectorAll('.media-item').forEach(item => {
                const itemIdx = parseInt(item.getAttribute('data-index'));
                const isVisible = paginatedItems.some(p => p.index === itemIdx);
                item.style.display = isVisible ? 'block' : 'none';
            });
        } else {
            document.getElementById('mediaGrid').classList.add('d-none');
            document.getElementById('mediaListTable').classList.remove('d-none');

            const tbody = document.getElementById('mediaListTableBody');
            tbody.innerHTML = '';

            if (paginatedItems.length === 0) {
                tbody.innerHTML = `<tr><td colspan="5" class="text-center py-4 text-muted">Tidak ada data ditemukan.</td></tr>`;
            } else {
                paginatedItems.forEach((item, idx) => {
                    const row = document.createElement('tr');
                    row.onclick = () => openDriveViewer(item.index);
                    
                    // PENYESUAIAN TIPE MEDIA MENJADI TEKS NETRAL (TANPA BUTTON BIRU)
                    const tipeMediaFormatted = item.type === 'foto' 
                        ? '<span class="text-secondary fw-medium"><i class="bi bi-image me-1 text-muted"></i> Foto</span>' 
                        : '<span class="text-secondary fw-medium"><i class="bi bi-camera-video me-1 text-muted"></i> Video</span>';

                    row.innerHTML = `
                        <td>${startIdx + idx + 1}</td>
                        <td class="fw-semibold text-dark">${escHtml(item.fileName)}</td>
                        <td>${tipeMediaFormatted}</td>
                        <td class="text-muted">${item.size}</td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-light border" title="Lihat"><i class="bi bi-eye"></i></button>
                        </td>
                    `;
                    tbody.appendChild(row);
                });
            }
        }

        renderPagination(totalItems, totalPages, startIdx, endIdx);
    }

    function renderPagination(totalItems, totalPages, startIdx, endIdx) {
        const infoEl = document.getElementById('paginationInfo');
        const listEl = document.getElementById('paginationList');

        const displayEnd = Math.min(endIdx, totalItems);
        const displayStart = totalItems === 0 ? 0 : startIdx + 1;
        infoEl.textContent = `Menampilkan ${displayStart} - ${displayEnd} dari ${totalItems} item`;

        listEl.innerHTML = '';
        if (totalPages <= 1) return;

        listEl.innerHTML += `
            <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                <a class="page-link" href="#" onclick="changePage(${currentPage - 1}); return false;">&laquo;</a>
            </li>
        `;

        for (let i = 1; i <= totalPages; i++) {
            listEl.innerHTML += `
                <li class="page-item ${i === currentPage ? 'active' : ''}">
                    <a class="page-link" href="#" onclick="changePage(${i}); return false;">${i}</a>
                </li>
            `;
        }

        listEl.innerHTML += `
            <li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
                <a class="page-link" href="#" onclick="changePage(${currentPage + 1}); return false;">&raquo;</a>
            </li>
        `;
    }

    function changePage(page) {
        currentPage = page;
        renderMedia();
    }

    function openDriveViewer(index) {
        if (mediaList.length === 0) return;
        currentIndex = index;
        updateViewerContent();
        driveModal.show();
    }

    function updateViewerContent() {
        const item = mediaList[currentIndex];
        viewerFileName.textContent = item.fileName;
        viewerMetaInfo.textContent = `Item ${currentIndex + 1} dari ${mediaList.length} | Ukuran: ${item.size}`;
        downloadBtn.href = item.url;

        if (item.type === 'foto') {
            photoContainer.classList.remove('d-none');
            videoContainer.classList.add('d-none');
            viewerImage.src = item.url;
            viewerVideo.pause();
        } else {
            videoContainer.classList.remove('d-none');
            photoContainer.classList.add('d-none');
            viewerVideoSource.src = item.url;
            viewerVideo.load();
        }
    }

    function nextMedia() {
        if (mediaList.length === 0) return;
        currentIndex = (currentIndex + 1) % mediaList.length;
        updateViewerContent();
    }

    function prevMedia() {
        if (mediaList.length === 0) return;
        currentIndex = (currentIndex - 1 + mediaList.length) % mediaList.length;
        updateViewerContent();
    }

    document.getElementById('btnGridView').addEventListener('click', function() {
        this.classList.add('active');
        document.getElementById('btnListView').classList.remove('active');
        viewMode = 'grid';
        renderMedia();
    });

    document.getElementById('btnListView').addEventListener('click', function() {
        this.classList.add('active');
        document.getElementById('btnGridView').classList.remove('active');
        viewMode = 'list';
        renderMedia();
    });

    document.querySelectorAll('.filter-btn-custom').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.filter-btn-custom').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentFilter = this.getAttribute('data-filter');
            currentPage = 1;
            renderMedia();
        });
    });

    document.addEventListener('keydown', function(e) {
        const modalEl = document.getElementById('driveViewerModal');
        if (modalEl && modalEl.classList.contains('show')) {
            if (e.key === 'ArrowRight') nextMedia();
            else if (e.key === 'ArrowLeft') prevMedia();
        }
    });

    document.getElementById('driveViewerModal').addEventListener('hidden.bs.modal', function () {
        viewerVideo.pause();
    });

    renderMedia();
</script>
@endpush