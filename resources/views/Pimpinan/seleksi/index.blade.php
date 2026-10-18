
@extends('layouts.app')

@section('title', 'Daftar Folder')
@section('page-title', '')

@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    :root {
        --toska-primary: #0d9488;
        --toska-dark: #0f766e;
        --font-sans: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    body, .folder-page-wrapper {
        font-family: var(--font-sans) !important;
    }

    .folder-banner {
        background-color: #0d9488 !important;
        color: #fff;
        border-radius: 10px;
        margin-bottom: 12px;
    }

    .folder-banner h4 {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 6px;
        color: #fff;
        letter-spacing: -0.2px;
    }

    .folder-banner p {
        font-size: 13.5px;
        margin: 0;
        opacity: 0.92;
        color: #fff;
        line-height: 1.5;
    }

    .guide-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
    }

    .guide-header-btn {
        background: transparent;
        border: none;
        width: 100%;
        padding: 12px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 13px;
        font-weight: 700;
        color: #1e293b;
        cursor: pointer;
    }

    .btn-toggle-guide {
        font-size: 12px;
        font-weight: 500;
        border: 1px solid #cbd5e1;
        background: #fff;
        border-radius: 20px;
        padding: 4px 12px;
        color: #334155;
    }

    .guide-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 12px;
        height: 100%;
        display: flex;
        gap: 12px;
        align-items: flex-start;
    }

    .guide-icon-box {
        width: 34px;
        height: 34px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        color: #fff;
        flex-shrink: 0;
    }

    .guide-title {
        font-size: 12.5px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 2px;
    }

    .guide-desc {
        font-size: 11px;
        color: #64748b;
        margin: 0;
        line-height: 1.4;
    }

    .folder-table-card {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
    }

    .clickable-row {
        cursor: pointer;
        user-select: none;
        transition: background-color .15s ease;
    }

    .clickable-row:hover {
        background-color: #f8fafc !important;
    }

    .folder-name-container {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .folder-icon {
        font-size: 22px;
        color: #f59e0b;
        flex-shrink: 0;
    }

    .folder-name-text {
        font-size: 13px;
        font-weight: 600;
        color: #1e293b;
        line-height: 1.4;
        text-decoration: none;
        transition: color .15s ease;
    }

    .folder-name-text:hover {
        color: var(--toska-primary) !important;
    }

    .file-count-badge {
        background: #f1f5f9 !important;
        color: #475569 !important;
        border: 1px solid #e2e8f0 !important;
        font-size: 11px;
        font-weight: 500;
        padding: 5px 12px !important;
        letter-spacing: 0.2px;
    }

    .date-text {
        font-size: 12px;
        color: #64748b;
        font-weight: 400;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        line-height: 1.2;
    }

    .status-badge-pending {
        color: #b45309;
        background-color: #fffbeb;
        border: 1px solid #fde68a;
    }

    .status-badge-terkirim {
        color: #0f766e;
        background-color: #f0fdfa;
        border: 1px solid #99f6e4;
    }

    .btn-delete-folder {
        width: 32px;
        height: 32px;
        padding: 0;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #ef4444;
        border: 1px solid #fee2e2;
        background: #fff;
        font-size: 14px;
        transition: all .15s ease;
    }

    .btn-delete-folder:hover {
        color: #dc2626;
        background: #fef2f2;
        border-color: #fca5a5;
    }

    .table thead th {
        font-size: 11px;
        letter-spacing: .05em;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        white-space: nowrap;
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 14px 18px;
    }

    .table tbody td {
        font-size: 13px;
        padding: 14px 18px;
        color: #334155;
    }

    .empty-state {
        padding: 50px 20px !important;
    }

    .empty-state i {
        font-size: 38px;
        color: #cbd5e1;
    }

    .empty-state-text {
        font-size: 13px;
        color: #94a3b8;
        font-weight: 500;
    }
</style>

<div class="folder-page-wrapper">

    <!-- BANNER -->
    <div class="card folder-banner p-4 mb-3">
        <h4 class="fw-bold">Daftar Folder</h4>
        <p>Kelola dan tinjau file dokumentasi secara interaktif.</p>
    </div>

    <!-- PESAN BERHASIL -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-3"
             role="alert"
             style="border-radius:10px; font-size:13px;">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"></button>
        </div>
    @endif

    <!-- PESAN ERROR -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-3"
             role="alert"
             style="border-radius:10px; font-size:13px;">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            {{ session('error') }}
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-3"
             role="alert"
             style="border-radius:10px; font-size:13px;">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            {{ $errors->first() }}
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"></button>
        </div>
    @endif

<!-- TABEL FOLDER -->
    <div class="card border-0 shadow-sm folder-table-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th width="60" class="text-center">NO</th>
                            <th>NAMA FOLDER</th>
                            <th class="text-center">JUMLAH FILE</th>
                            <th>TANGGAL DIBUAT</th>
                            <th>PETUGAS</th>
                            <th class="text-center">STATUS</th>
                            <th width="80" class="text-center">AKSI</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($folders as $item)
                            @php
                                $disposisi = $item->disposisi
                                    ? $item->disposisi
                                        ->where('pimpinan_id', Auth::id())
                                        ->first()
                                    : null;

                                $status = $disposisi
                                    ? $disposisi->status_review
                                    : 'pending';

                                $isSelesai = in_array(
                                    $status,
                                    ['terkirim', 'completed', 'selesai'],
                                    true
                                );

                                $showUrl = route(
                                    'pimpinan.seleksi.show',
                                    $item->id
                                );

                                // Petugas yang membuat kegiatan / folder ini
                                $namaPetugas = optional(optional($item->kegiatan)->creator)->name ?? 'Tidak diketahui';
                                $inisialPetugas = strtoupper(mb_substr($namaPetugas, 0, 1));
                            @endphp

                            <tr class="clickable-row"
                                onclick="window.location.href='{{ $showUrl }}'"
                                title="Klik untuk membuka folder">

                                <td class="text-center fw-bold text-muted">
                                    {{ method_exists($folders, 'firstItem') && $folders->firstItem() !== null
                                        ? $folders->firstItem() + $loop->index
                                        : $loop->iteration }}
                                </td>

                                <td>
                                    <div class="folder-name-container">
                                        <i class="bi bi-folder-fill folder-icon"></i>

                                        <a href="{{ $showUrl }}"
                                           class="folder-name-text"
                                           onclick="event.stopPropagation();">
                                            {{ $item->nama_folder ?? 'Folder Tanpa Nama' }}
                                        </a>
                                    </div>
                                </td>

                                <td class="text-center">
                                    <span class="badge file-count-badge rounded-pill">
                                        <i class="bi bi-images me-1"></i>
                                        {{ $item->dokumentasi ? $item->dokumentasi->count() : 0 }}
                                        File
                                    </span>
                                </td>

                                <td>
                                    <span class="date-text">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        {{ $item->created_at
                                            ? \Carbon\Carbon::parse($item->created_at)->translatedFormat('d M Y')
                                            : '-' }}
                                    </span>
                                </td>

                                <!-- PETUGAS PENGUNGGAH -->
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0"
                                              style="width:28px;height:28px;font-size:12px;background:#0f766e;">
                                            {{ $inisialPetugas }}
                                        </span>
                                        <span class="fw-semibold text-dark text-truncate"
                                              style="font-size:12px;max-width:140px;"
                                              title="{{ $namaPetugas }}">
                                            {{ $namaPetugas }}
                                        </span>
                                    </div>
                                </td>

                                <td class="text-center">
                                    @if($isSelesai)
                                        <span class="status-badge status-badge-terkirim">
                                            <i class="bi bi-check-circle-fill"></i>
                                            Sudah Diseleksi
                                        </span>
                                    @else
                                        <span class="status-badge status-badge-pending">
                                            <i class="bi bi-clock-history"></i>
                                            Belum Diseleksi
                                        </span>
                                    @endif
                                </td>

                                <!-- AKSI HAPUS -->
                                <td class="text-center"
                                    onclick="event.stopPropagation();">

                                    <button type="button"
                                            class="btn-delete-folder"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalHapusFolder{{ $item->id }}"
                                            title="Hapus Folder"
                                            aria-label="Hapus folder {{ $item->nama_folder }}">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                    <!-- MODAL KONFIRMASI HAPUS -->
                                    <div class="modal fade"
                                         id="modalHapusFolder{{ $item->id }}"
                                         tabindex="-1"
                                         aria-labelledby="judulHapusFolder{{ $item->id }}"
                                         aria-hidden="true">

                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content text-start border-0 shadow">

                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-bold text-danger"
                                                        id="judulHapusFolder{{ $item->id }}"
                                                        style="font-size:15px;">
                                                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                                        Konfirmasi Hapus Folder
                                                    </h5>

                                                    <button type="button"
                                                            class="btn-close"
                                                            data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                </div>

                                                <div class="modal-body text-dark"
                                                     style="font-size:13px;">
                                                    Apakah Anda yakin ingin menghapus folder
                                                    <strong>{{ $item->nama_folder ?? 'Folder Tanpa Nama' }}</strong>
                                                    beserta seluruh file di dalamnya?
                                                    <div class="text-danger mt-2">
                                                        <small>Tindakan ini tidak dapat dibatalkan.</small>
                                                    </div>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button"
                                                            class="btn btn-light btn-sm rounded-pill px-3 fw-semibold"
                                                            data-bs-dismiss="modal">
                                                        Batal
                                                    </button>

                                                    <form action="{{ route('pimpinan.folder.destroy', $item->id) }}"
                                                          method="POST"
                                                          class="d-inline"
                                                          onsubmit="this.querySelector('button[type=submit]').disabled = true; this.querySelector('button[type=submit]').innerHTML = 'Menghapus...';">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                class="btn btn-danger btn-sm rounded-pill px-3 fw-semibold">
                                                            Ya, Hapus
                                                        </button>
                                                    </form>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center empty-state">
                                    <i class="bi bi-folder2-open d-block mb-2"></i>
                                    <div class="empty-state-text">
                                        Belum ada folder yang perlu diseleksi.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
