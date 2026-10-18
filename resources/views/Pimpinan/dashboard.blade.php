@extends('layouts.app')

@section('title','Dashboard Pimpinan')
@section('page-title','')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

    body {
        font-family: 'Plus Jakarta Sans', sans-serif !important;
    }

    .table-responsive{
        overflow:visible!important;
    }

    /* BANNER DASHBOARD (Disamakan dengan Referensi Gambar) */
    .welcome-banner {
        background-color: #0d9488 !important; /* Warna Hijau Toska Pekat */
        color: #ffffff;
        border-radius: 10px;
        border: none;
        box-shadow: none;
    }
    .welcome-banner h4 {
        font-size: 20px;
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

    /* STAT CARD */
    .dashboard-stat-card{
        background:#fff;
        border:1px solid #e2e8f0;
        border-radius:14px;
        transition:all .2s ease-in-out;
        min-height:118px;
    }
    .dashboard-stat-card:hover{
        transform:translateY(-2px);
        box-shadow:0 8px 20px rgba(15,23,42,.06)!important;
    }
    .dashboard-stat-icon{
        width:48px;
        height:48px;
        border-radius:12px;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:1.35rem;
    }
    .icon-calendar{ background:#e0f2fe; color:#0284c7; }
    .icon-photo{ background:#fef3c7; color:#d97706; }
    .icon-video{ background:#fce7f3; color:#db2777; }
    .icon-folder{ background:#dcfce7; color:#16a34a; }
    .dashboard-stat-title{ color:#64748b; font-size:.82rem; font-weight:600; }
    .dashboard-stat-number{ color:#1e293b; font-size:1.65rem; font-weight:700; line-height:1.2; }

    .monitoring-card{ border-radius:14px; overflow:visible; }
    .monitoring-card .card-header{ border-bottom:1px solid #e2e8f0; border-radius:14px 14px 0 0; }
    .monitoring-title{ color:#1e293b; font-size:.95rem; }
    .btn-see-all{ background:#198754!important; border-color:#198754!important; color:#fff!important; }
    .table-green-header thead{ background:#f8fafc; }
    .table-green-header th{ color:#64748b!important; font-size:12px; letter-spacing:.4px; text-transform:uppercase; font-weight:600; }
    .file-count-badge{ background:#fff!important; color:#64748b!important; border:1px solid #e2e8f0!important; font-weight:500; }
    .action-dropdown-container{ position:relative; display:inline-block; }
    .btn-action-dots{ border:none; background:transparent; color:#64748b; font-size:1.15rem; padding:4px 9px; border-radius:50%; cursor:pointer; }
    .dropdown-menu-floating{ position:absolute!important; z-index:1050!important; right:0; top:100%; min-width:145px; box-shadow:0 10px 25px rgba(0,0,0,.12)!important; border:1px solid #e2e8f0!important; border-radius:9px; }
    .row-kegiatan{ cursor:pointer; transition:background-color .15s ease; }
    .row-kegiatan:hover{ background-color:#f8fafc!important; }
</style>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius:10px;">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- BANNER UCAPAN SELAMAT DATANG -->
<div class="card welcome-banner p-4 mb-3">
    <h4 class="fw-bold">Selamat Datang, {{ Auth::user()->name }}!</h4>
    <p>Pusat pemantauan dan pengelolaan dokumentasi media terpadu Kabupaten Pringsewu.</p>
</div>

<!-- ACCORDION PANDUAN PIMPINAN -->
<div class="guide-card mb-4 shadow-sm">
    <button class="guide-header-btn" type="button" data-bs-toggle="collapse" data-bs-target="#collapseGuide" aria-expanded="false" aria-controls="collapseGuide">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-question-circle-fill text-primary fs-6"></i>
            <span>Pusat Bantuan & Panduan Fitur Pimpinan</span>
        </div>
        <span class="btn-toggle-guide">
            Buka Panduan disini <i class="bi bi-chevron-down ms-1"></i>
        </span>
    </button>
    
    <div class="collapse" id="collapseGuide">
        <div class="p-3 border-top bg-white">
            <p class="text-muted mb-3" style="font-size: 12px;">Ringkasan fungsi dan alur kerja kurasi dokumentasi untuk Pimpinan:</p>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="guide-box">
                        <div class="guide-icon-box" style="background: #0f766e;">
                            <i class="bi bi-folder-check"></i>
                        </div>
                        <div>
                            <div class="guide-title">Peninjauan & Seleksi Folder</div>
                            <p class="guide-desc">Melihat daftar folder kegiatan liputan yang masuk dan siap untuk dikurasi atau didisposisikan.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="guide-box">
                        <div class="guide-icon-box" style="background: #0284c7;">
                            <i class="bi bi-images"></i>
                        </div>
                        <div>
                            <div class="guide-title">Kurasi Berkas Foto & Video</div>
                            <p class="guide-desc">Memilih foto dan video terbaik yang layak diteruskan ke tim editor untuk diproses lebih lanjut.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="guide-box">
                        <div class="guide-icon-box" style="background: #d97706;">
                            <i class="bi bi-pencil-square"></i>
                        </div>
                        <div>
                            <div class="guide-title">Instruksi & Catatan Disposisi</div>
                            <p class="guide-desc">Memberikan instruksi khusus atau catatan revisi pengerjaan langsung kepada tim editor.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- STATISTIK RINGKAS -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card dashboard-stat-card shadow-sm p-3">
            <div class="d-flex align-items-center justify-content-between h-100">
                <div>
                    <span class="dashboard-stat-title">Total Kegiatan</span>
                    <h2 class="dashboard-stat-number mb-0 mt-1">{{ $totalKegiatan }}</h2>
                </div>
                <div class="dashboard-stat-icon icon-calendar">
                    <i class="bi bi-calendar-event"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card dashboard-stat-card shadow-sm p-3">
            <div class="d-flex align-items-center justify-content-between h-100">
                <div>
                    <span class="dashboard-stat-title">Dokumentasi Foto</span>
                    <h2 class="dashboard-stat-number mb-0 mt-1">{{ $totalFoto }}</h2>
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
                    <span class="dashboard-stat-title">Dokumentasi Video</span>
                    <h2 class="dashboard-stat-number mb-0 mt-1">{{ $totalVideo }}</h2>
                </div>
                <div class="dashboard-stat-icon icon-video">
                    <i class="bi bi-film"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card dashboard-stat-card shadow-sm p-3">
            <div class="d-flex align-items-center justify-content-between h-100">
                <div>
                    <span class="dashboard-stat-title">Total Berkas Media</span>
                    <h2 class="dashboard-stat-number mb-0 mt-1">{{ $totalBerkas ?? ($totalTerkurasi ?? 0) }}</h2>
                </div>
                <div class="dashboard-stat-icon icon-folder">
                    <i class="bi bi-folder2-open"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- TABEL KEGIATAN TERBARU -->
<div class="card border-0 shadow-sm monitoring-card">
    <div class="card-header bg-white py-3 px-4 d-flex align-items-center justify-content-between">
        <h6 class="fw-bold mb-0 monitoring-title">
            <i class="bi bi-clock-history me-2"></i>Kegiatan Liputan Terbaru
        </h6>

        <a href="{{ route('pimpinan.kurasi.index') }}" class="btn btn-sm btn-see-all rounded-pill px-3 fw-semibold">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 table-green-header">
                <thead>
                    <tr>
                        <th width="60" class="text-center">No</th>
                        <th>Nama Kegiatan</th>
                        <th>Tanggal Liputan</th>
                        <th>Petugas</th>
                        <th class="text-center">Total Berkas (Foto & Video)</th>
                        <th class="text-center" width="80">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($kegiatanTerbaru as $k)
                    @php
                        $cntFoto = $k->dokumentasi ? $k->dokumentasi->where('tipe_file', 'foto')->count() : 0;
                        $cntVideo = $k->dokumentasi ? $k->dokumentasi->where('tipe_file', 'video')->count() : 0;
                        $folderKegiatan = $k->folder instanceof \Illuminate\Support\Collection
                            ? $k->folder->sortByDesc('id')->first()
                            : $k->folder;

                        $targetUrl = $folderKegiatan
                            ? route('pimpinan.seleksi.show', $folderKegiatan->id)
                            : route('pimpinan.kurasi.index');                    
                            
                            
                    // Petugas yang membuat kegiatan / folder ini
                         $namaPetugas = optional($k->createdBy)->name ?? 'Tidak diketahui';
                        $inisialPetugas = strtoupper(mb_substr($namaPetugas, 0, 1));    
                            
                            
                    @endphp

                    <tr class="row-kegiatan user-select-none"
                        data-url="{{ $targetUrl }}"
                        title="Klik untuk membuka daftar isi foto & video">

                        <td class="text-center fw-bold text-muted">
                            {{ $loop->iteration }}
                        </td>

                        <td>
                            <span class="fw-semibold text-dark">
                                {{ $k->nama_kegiatan }}
                            </span>
                        </td>

                        <td>
                            <small class="text-muted">
                                <i class="bi bi-calendar-check me-1"></i>
                                {{ \Carbon\Carbon::parse($k->created_at)->translatedFormat('d M Y') }}
                            </small>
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
                            <span class="badge file-count-badge px-2 py-1 rounded-pill me-1">
                                <i class="bi bi-image me-1"></i>{{ $cntFoto }} Foto
                            </span>

                            <span class="badge file-count-badge px-2 py-1 rounded-pill">
                                <i class="bi bi-camera-reels me-1"></i>{{ $cntVideo }} Video
                            </span>
                        </td>

                        <td class="text-center" onclick="event.stopPropagation();">
                            <div class="action-dropdown-container dropdown">
                                <button class="btn-action-dots"
                                        type="button"
                                        data-bs-toggle="dropdown"
                                        data-bs-boundary="viewport"
                                        aria-expanded="false">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>

                                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-floating">
                                    <li>
                                        <a href="{{ $targetUrl }}" class="dropdown-item py-2">
                                            <i class="bi bi-eye text-primary me-2"></i>Review
                                        </a>
                                    </li>

                                    <li>
                                        <hr class="dropdown-divider my-1">
                                    </li>

                                    <li>
                                        <button type="button"
                                                class="dropdown-item text-danger py-2"
                                                onclick="eksekusiHapus('{{ $k->id }}', '{{ addslashes($k->nama_kegiatan) }}')">
                                            <i class="bi bi-trash me-2"></i>Hapus
                                        </button>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                            Belum ada data kegiatan terbaru.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<form id="formHapusKegiatan" action="" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>

@endsection

@push('scripts')
<script>
function eksekusiHapus(id,nama){
    if(confirm('Apakah Anda yakin ingin menghapus kegiatan "'+nama+'"? Seluruh berkas di dalamnya akan terhapus secara permanen.')){
        let form=document.getElementById('formHapusKegiatan');
        form.action="{{ url('/pimpinan/kegiatan') }}/"+id;
        form.submit();
    }
}

document.addEventListener('DOMContentLoaded',function(){
    document.querySelectorAll('.row-kegiatan').forEach(function(row){
        row.addEventListener('click',function(e){
            if(e.target.closest('.action-dropdown-container')){
                return;
            }

            let url=this.getAttribute('data-url');

            if(url){
                window.location.href=url;
            }
        });
    });
});
</script>
@endpush