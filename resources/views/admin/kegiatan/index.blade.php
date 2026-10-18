@extends('layouts.app')

@section('title', 'Monitoring Unggahan & Aktivitas - SIPEDOK')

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
    background-color: #0b8a7c;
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
    width: 42px;
    height: 42px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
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

/* EFEK HOVER WARNA ABU-ABU */
.table-custom tbody tr.table-row-clickable {
    cursor: pointer;
}

.table-custom tbody tr.table-row-clickable:hover td {
    background-color: #f1f5f9 !important;
}

/* Tombol Aksi Ikon Mata Saja */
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

@php
    // 1. Ambil semua koleksi dokumentasi dari seluruh kegiatan
    $allDokumentasi = $kegiatan->flatMap(function($item) {
        return $item->folder ? $item->folder->dokumentasi : collect();
    });

    // 2. Hitung statistik variatif (Foto vs Video vs Petugas)
    $totalFoto = $allDokumentasi->filter(function($doc) {
        $tipe = strtolower($doc->tipe_file ?? $doc->tipe ?? '');
        $ext = strtolower(pathinfo($doc->nama_file ?? '', PATHINFO_EXTENSION));
        return in_array($tipe, ['foto', 'image']) || in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
    })->count();

    $totalVideo = $allDokumentasi->filter(function($doc) {
        $tipe = strtolower($doc->tipe_file ?? $doc->tipe ?? '');
        $ext = strtolower(pathinfo($doc->nama_file ?? '', PATHINFO_EXTENSION));
        return in_array($tipe, ['video', 'vid']) || in_array($ext, ['mp4', 'mov', 'mkv', 'avi', '3gp']);
    })->count();

    // 3. Hitung total kapasitas file
    $totalBytes = $allDokumentasi->sum(function($doc) {
        return (float) ($doc->ukuran_file ?? $doc->ukuran ?? 0);
    });

    if ($totalBytes >= 1073741824) {
        $formatUkuran = number_format($totalBytes / 1073741824, 2) . ' GB';
    } elseif ($totalBytes >= 1048576) {
        $formatUkuran = number_format($totalBytes / 1048576, 2) . ' MB';
    } elseif ($totalBytes >= 1024) {
        $formatUkuran = number_format($totalBytes / 1024, 2) . ' KB';
    } else {
        $formatUkuran = $totalBytes > 0 ? number_format($totalBytes, 0) . ' B' : '0 B';
    }

    // 4. Hitung jumlah petugas unik yang mengunggah
    $totalPetugasAktif = $kegiatan->pluck('created_by')->unique()->filter()->count();
@endphp

<div class="container-fluid px-4 py-3">

    {{-- Banner Header --}}
    <div class="banner-hero text-white py-3 px-4 mb-3">
        <div class="position-relative" style="z-index: 2;">
            <h4 class="fw-bold mb-1 fs-5">Monitoring Unggahan & Aktivitas Petugas</h4>
            <p class="mb-0 text-white-50 fs-7">
                Pantau rincian dokumentasi media, kapasitas penyimpanan, dan aktivitas petugas secara real-time.
            </p>
        </div>
    </div>

    {{-- Stat Cards Variatif (4 Kolom Kategori) --}}
    <div class="row g-3 mb-3">

        {{-- Total Foto --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fw-bold fs-7 text-uppercase">Total Foto</span>
                        <h3 class="fw-bold fs-3 mt-1 mb-0 text-dark">{{ $totalFoto }}</h3>
                    </div>
                    <div class="icon-box" style="background: #fef2f2; color: #dc2626;">
                        <i class="bi bi-image-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Video --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fw-bold fs-7 text-uppercase">Total Video</span>
                        <h3 class="fw-bold fs-3 mt-1 mb-0 text-dark">{{ $totalVideo }}</h3>
                    </div>
                    <div class="icon-box" style="background: #eff6ff; color: #2563eb;">
                        <i class="bi bi-camera-video-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Kapasitas Penyimpanan --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fw-bold fs-7 text-uppercase">Ukuran Storage</span>
                        <h3 class="fw-bold fs-3 mt-1 mb-0 text-dark">{{ $formatUkuran }}</h3>
                    </div>
                    <div class="icon-box" style="background: #f0fdf4; color: #16a34a;">
                        <i class="bi bi-hdd-stack-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Petugas Aktif --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fw-bold fs-7 text-uppercase">Petugas Contributor</span>
                        <h3 class="fw-bold fs-3 mt-1 mb-0 text-dark">{{ $totalPetugasAktif }}</h3>
                    </div>
                    <div class="icon-box" style="background: #fefce8; color: #ca8a04;">
                        <i class="bi bi-people-fill"></i>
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
                        <i class="bi bi-journal-text me-2 text-success"></i>Tabel Monitoring Aktivitas
                    </h6>
                </div>
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted" style="border-radius: 8px 0 0 8px;">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Cari kegiatan atau pengunggah..." onkeyup="filterTable()" style="border-radius: 0 8px 8px 0;">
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
                            <th>NAMA KEGIATAN</th>
                            <th>PENGUNGGAH</th>
                            <th class="text-center">JUMLAH FILE</th>
                            <th>UPLOAD TERAKHIR</th>
                            <th class="text-center" width="80">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kegiatan as $item)
                            @php
                                $folder = $item->folder;
                                $files = $folder ? $folder->dokumentasi : collect();
                                $filesCount = $files->count();
                                $lastFile = $files->sortByDesc('created_at')->first();
                            @endphp
                            <tr class="table-row table-row-clickable" 
                                data-search="{{ strtolower($item->nama_kegiatan . ' ' . ($item->createdBy->name ?? '')) }}"
                                onclick="window.location.href='{{ route('admin.kegiatan.show', $item->id) }}';"
                                title="Klik untuk melihat detail">
                                
                                <td class="text-center fw-semibold text-muted">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="fw-semibold text-dark d-flex align-items-center">
                                        <i class="bi bi-folder-fill me-2 text-warning fs-6"></i>
                                        <span>{{ $item->nama_kegiatan }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-medium text-dark">{{ $item->createdBy->name ?? '-' }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-secondary rounded-pill px-2 py-1">{{ $filesCount }} File</span>
                                </td>
                                <td class="text-secondary fs-7">
                                    {{ $lastFile ? \Carbon\Carbon::parse($lastFile->created_at)->format('d M Y H:i') : '-' }}
                                </td>
                                <td class="text-center" onclick="event.stopPropagation();">
                                    <a href="{{ route('admin.kegiatan.show', $item->id) }}" class="btn-action-icon" title="Lihat Detail">
                                        <i class="bi bi-eye-fill"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox display-6 d-block mb-2"></i>
                                    Belum ada data kegiatan & aktivitas log.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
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