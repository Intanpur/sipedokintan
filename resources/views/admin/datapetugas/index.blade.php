
@extends('layouts.app')

@section('title', 'Data Petugas - SIPEDOK')

@section('content')

<div class="container-fluid p-0 space-y-4">

    {{-- Alert Success --}}
    @if(session('success'))
        <div id="autoDismissAlertSuccess"
             class="alert alert-success border-0 shadow-md rounded-4 mb-4 p-3 d-flex align-items-center justify-content-between"
             role="alert"
             style="background:#ecfdf5;color:#065f46;border-left:5px solid #10b981!important;transition:opacity .5s ease-out;">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle text-white d-flex align-items-center justify-content-center shadow-sm"
                     style="width:38px;height:38px;background-color:#10b981;">
                    <i class="bi bi-check-lg fs-5"></i>
                </div>
                <div>
                    <strong class="d-block fw-bold" style="color:#064e3b;">Berhasil!</strong>
                    <span class="small" style="color:#047857;">{{ session('success') }}</span>
                </div>
            </div>
        </div>
    @endif

    {{-- Alert Error --}}
    @if(session('error'))
        <div id="autoDismissAlertError"
             class="alert alert-danger border-0 shadow-md rounded-4 mb-4 p-3 d-flex align-items-center justify-content-between"
             role="alert"
             style="background:#fef2f2;color:#991b1b;border-left:5px solid #ef4444!important;transition:opacity .5s ease-out;">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle text-white d-flex align-items-center justify-content-center shadow-sm"
                     style="width:38px;height:38px;background-color:#ef4444;">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                </div>
                <div>
                    <strong class="d-block fw-bold" style="color:#7f1d1d;">Perhatian!</strong>
                    <span class="small" style="color:#991b1b;">{{ session('error') }}</span>
                </div>
            </div>
        </div>
    @endif

    {{-- Hero Banner --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4"
         style="background:linear-gradient(135deg,#0d9488 0%,#0f766e 100%);">
        <div class="card-body p-4 text-white">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h2 class="fw-bold mb-1 tracking-tight text-white" style="font-size:1.5rem;">
                        Kelola Data Petugas SIPEDOK
                    </h2>
                    <p class="opacity-90 small mb-0"
                       style="font-size:.85rem;color:#e6fffa;max-width:650px;">
                        Kelola data pengguna, hak akses, serta status aktif akun operasional staf peliputan secara terpusat.
                    </p>
                </div>

                <div class="flex-shrink-0">
                    <a href="{{ route('admin.datapetugas.create') }}"
                       class="btn btn-light fw-bold px-3 py-2 rounded-3 shadow-sm hover-scale transition-all d-inline-flex align-items-center gap-2 text-decoration-none"
                       style="background:#fff;color:#0d9488;border:none;font-size:.875rem;">
                        <i class="bi bi-plus-lg fw-bold"></i>
                        <span>Tambah Petugas Baru</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    @php
        // Mengecualikan admin dari daftar petugas.
        // Jika menggunakan paginator, koleksi asli tidak diubah.
        $filteredPetugas = is_a($petugas, \Illuminate\Pagination\AbstractPaginator::class)
            ? $petugas->getCollection()->filter(
                fn($p) => strtolower($p->role ?? '') !== 'admin'
            )
            : collect($petugas)->filter(
                fn($p) => strtolower($p->role ?? '') !== 'admin'
            );
    @endphp

    {{-- Stat Cards --}}
    <div class="row g-3 mb-4">

        {{-- Total User --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-3 hover-card transition-all h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-xs text-muted fw-bold text-uppercase tracking-wider d-block mb-1"
                              style="font-size:.7rem;">TOTAL USER</span>
                        <h3 class="fs-3 fw-extrabold text-dark mb-0">
                            {{ $filteredPetugas->count() }}
                        </h3>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:40px;height:40px;background-color:#ccfbf1;color:#0d9488;">
                        <i class="bi bi-people-fill fs-5"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pimpinan --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-3 hover-card transition-all h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-xs text-muted fw-bold text-uppercase tracking-wider d-block mb-1"
                              style="font-size:.7rem;">PIMPINAN</span>
                        <h3 class="fs-3 fw-extrabold text-dark mb-0">
                            {{ $filteredPetugas->filter(fn($p) => strtolower($p->role ?? '') === 'pimpinan')->count() }}
                        </h3>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:40px;height:40px;background-color:#f0fdf4;color:#0f766e;">
                        <i class="bi bi-star-fill fs-5"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Editor --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-3 hover-card transition-all h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-xs text-muted fw-bold text-uppercase tracking-wider d-block mb-1"
                              style="font-size:.7rem;">EDITOR</span>
                        <h3 class="fs-3 fw-extrabold text-dark mb-0">
                            {{ $filteredPetugas->filter(fn($p) => strtolower($p->role ?? '') === 'editor')->count() }}
                        </h3>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:40px;height:40px;background-color:#fef3c7;color:#d97706;">
                        <i class="bi bi-pencil-square fs-5"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Petugas / Staff --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-3 hover-card transition-all h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-xs text-muted fw-bold text-uppercase tracking-wider d-block mb-1"
                              style="font-size:.7rem;">PETUGAS / STAFF</span>
                        <h3 class="fs-3 fw-extrabold text-dark mb-0">
                            {{ $filteredPetugas->filter(fn($p) => strtolower($p->role ?? 'petugas') === 'petugas')->count() }}
                        </h3>
                    </div>
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:40px;height:40px;background-color:#e0f2fe;color:#0284c7;">
                        <i class="bi bi-person-badge-fill fs-5"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Table Container --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">

        {{-- Filter Header --}}
        <div class="card-header py-3 px-4 border-bottom bg-white"
             style="border-color:#f1f5f9!important;">
            <div class="row align-items-center g-3">
                <div class="col-12 col-md-6">
                    <div class="input-group rounded-3 overflow-hidden border shadow-sm bg-white">
                        <span class="input-group-text bg-white border-0 ps-3" style="color:#0d9488;">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text"
                               id="searchInput"
                               class="form-control border-0 bg-white py-2 text-dark shadow-none"
                               placeholder="Cari nama petugas atau email..."
                               onkeyup="filterTable()">
                        <button class="btn btn-white border-0 text-muted px-3"
                                type="button"
                                onclick="resetSearch()"
                                title="Bersihkan Pencarian">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                </div>

                <div class="col-12 col-md-6 d-flex justify-content-md-end gap-2">
                    <select id="roleFilter"
                            class="form-select rounded-3 shadow-sm py-2 px-3 font-semibold w-auto"
                            style="min-width:170px;"
                            onchange="filterTable()">
                        <option value="">-- Semua Role --</option>
                        <option value="petugas">Petugas</option>
                        <option value="pimpinan">Pimpinan</option>
                        <option value="editor">Editor</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Table Body --}}
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0 custom-green-table"
                       id="petugasTable">
                    <thead>
                        <tr>
                            <th class="ps-4 py-3 text-uppercase fs-7 fw-bold text-white text-center"
                                style="width:60px;">No</th>
                            <th class="py-3 text-uppercase fs-7 fw-bold text-white">
                                Petugas / Nama
                            </th>
                            <th class="py-3 text-uppercase fs-7 fw-bold text-white text-center"
                                style="width:180px;">Hak Akses / Role</th>
                            <th class="py-3 text-uppercase fs-7 fw-bold text-white text-center"
                                style="width:160px;">Status Akun</th>
                            <th class="pe-4 py-3 text-uppercase fs-7 fw-bold text-white text-center"
                                style="width:120px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($filteredPetugas as $index => $p)

                            @php
                                $rawNama = trim(
                                    $p->nama
                                    ?? $p->nama_petugas
                                    ?? $p->nama_lengkap
                                    ?? $p->name
                                    ?? ''
                                );

                                $namaFinal = ($rawNama === '' || $rawNama === '-')
                                    ? ('Petugas ' . $p->id)
                                    : $rawNama;

                                // Username ditampilkan sebagai alamat email.
                                $rawUsername = strtolower(trim($p->username ?? ''));

                                if ($rawUsername === '' || $rawUsername === '-') {
                                    $rawUsername = 'petugas' . $p->id;
                                }

                                $usernameFinal = $rawUsername;

                                $cleanNameForInitial = preg_replace(
                                    '/[^a-zA-Z]/',
                                    '',
                                    $namaFinal
                                );

                                $initial = !empty($cleanNameForInitial)
                                    ? strtoupper(substr($cleanNameForInitial, 0, 1))
                                    : 'P';

                                $isActive = $p->is_active ?? true;
                            @endphp

                            <tr class="petugas-row hover-row-teal"
                                data-name="{{ strtolower($namaFinal) }}"
                                data-username="{{ strtolower($usernameFinal) }}"
                                data-email="{{ strtolower($usernameFinal . '@sipedok.com') }}"
                                data-role="{{ strtolower($p->role ?? 'petugas') }}">

                                {{-- Nomor --}}
                                <td class="ps-4 text-center fw-bold" style="color:#0f766e;">
                                    {{ $loop->iteration }}
                                </td>

                                {{-- Petugas / Nama --}}
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-box rounded-circle fw-bold text-white d-flex align-items-center justify-content-center shadow-sm"
                                             style="width:38px;height:38px;background:linear-gradient(135deg,#0d9488 0%,#042f2e 100%);font-size:14px;flex-shrink:0;">
                                            {{ $initial }}
                                        </div>

                                        <div>
                                            <span class="fw-bold d-block mb-0"
                                                  style="color:#0f766e;font-size:.9rem;">
                                                {{ $namaFinal }}
                                            </span>
                                            <div class="text-muted" style="font-size: 11px;">
                                                <i class="bi bi-envelope"></i> {{ strtolower(trim($namaFinal)) }}@sipedok.com
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                {{-- Role Badge --}}
                                <td class="text-center">
                                    <span class="badge rounded-pill px-3 py-1 fw-semibold"
                                          style="background-color:#f0fdf4;color:#0f766e;border:1px solid #a7f3d0;font-size:.75rem;">
                                        {{ ucfirst($p->role ?? 'petugas') }}
                                    </span>
                                </td>

                                {{-- Status Akun --}}
                                <td class="text-center">
                                    <div class="d-inline-flex align-items-center justify-content-center gap-2 cursor-pointer"
                                         onclick="showStatusModal(
                                             '{{ $p->id }}',
                                             {{ Js::from($namaFinal) }},
                                             {{ $isActive ? 'true' : 'false' }}
                                         )"
                                         title="Klik untuk mengubah status">

                                        <div class="toggle-switch {{ $isActive ? 'active' : 'inactive' }}">
                                            <div class="toggle-circle"></div>
                                        </div>

                                        <span class="fw-bold small {{ $isActive ? 'text-success' : 'text-muted' }}">
                                            {{ $isActive ? 'ON' : 'OFF' }}
                                        </span>
                                    </div>

                                    {{-- Form Hidden Status --}}
                                    <form id="form-status-{{ $p->id }}"
                                          action="{{ $isActive
                                              ? route('admin.users.nonaktifkan', $p->id)
                                              : route('admin.users.aktifkan', $p->id) }}"
                                          method="POST"
                                          class="d-none">
                                        @csrf
                                        @method('PATCH')
                                    </form>
                                </td>

                                {{-- Aksi --}}
                                <td class="pe-4 text-center">
                                    <div class="d-inline-flex align-items-center justify-content-center gap-2">
                                        <a href="{{ route('admin.datapetugas.edit', $p->id) }}"
                                           class="btn btn-sm btn-outline-warning border rounded-circle d-flex align-items-center justify-content-center shadow-sm hover-scale"
                                           style="width:32px;height:32px;padding:0;"
                                           title="Edit Data">
                                            <i class="bi bi-pencil-square fs-6"></i>
                                        </a>

                                        <button type="button"
                                                class="btn btn-sm btn-outline-danger border rounded-circle d-flex align-items-center justify-content-center shadow-sm hover-scale"
                                                style="width:32px;height:32px;padding:0;"
                                                title="Hapus Data"
                                                onclick="showDeleteModal(
                                                    '{{ $p->id }}',
                                                    {{ Js::from($namaFinal) }}
                                                )">
                                            <i class="bi bi-trash3 fs-6"></i>
                                        </button>

                                        <form id="form-delete-{{ $p->id }}"
                                              action="{{ route('admin.users.destroy', $p->id) }}"
                                              method="POST"
                                              class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="py-3">
                                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-sm"
                                             style="width:50px;height:50px;background-color:#ccfbf1;color:#0f766e;">
                                            <i class="bi bi-people-fill fs-4"></i>
                                        </div>
                                        <h6 class="fw-bold mb-1" style="color:#0f766e;">
                                            Belum Ada Data Petugas
                                        </h6>
                                        <p class="small text-muted mb-0">
                                            Belum ada data petugas operasional yang terdaftar.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                        <tr id="noResultsRow" style="display:none;">
                            <td colspan="5" class="text-center py-5">
                                <div class="py-2">
                                    <h6 class="fw-bold mb-1 text-danger">Data Tidak Ditemukan</h6>
                                    <p class="small text-muted mb-0">
                                        Tidak ada data yang cocok dengan kata kunci filter Anda.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Footer Info dan Pagination --}}
        <div class="card-footer py-3 px-4 border-top d-flex flex-column flex-md-row justify-content-between align-items-center bg-white gap-3"
             style="border-color:#f1f5f9!important;">

            <div class="text-muted small">
                @if(method_exists($petugas, 'firstItem'))
                    Menampilkan
                    <strong class="fw-bold" style="color:#0f766e;">
                        {{ $petugas->firstItem() ?? 0 }}
                    </strong>
                    -
                    <strong class="fw-bold" style="color:#0f766e;">
                        {{ $petugas->lastItem() ?? 0 }}
                    </strong>
                    dari
                    <strong class="fw-bold" style="color:#0f766e;">
                        {{ $petugas->total() }}
                    </strong>
                    data petugas.
                @else
                    Menampilkan
                    <strong id="visibleCount" class="fw-bold" style="color:#0f766e;">
                        {{ $filteredPetugas->count() }}
                    </strong>
                    data petugas.
                @endif
            </div>

            <div>
                @if(method_exists($petugas, 'links'))
                    {{ $petugas->links('pagination::bootstrap-5') }}
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Modal Konfirmasi Status --}}
<div class="modal fade" id="statusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-body text-center p-4">
                <div id="statusIconContainer"
                     class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-sm"
                     style="width:56px;height:56px;">
                    <i class="bi fs-3" id="statusIcon"></i>
                </div>

                <h5 class="fw-bold mb-2 text-dark" id="statusModalTitle">Konfirmasi</h5>
                <p class="small text-muted mb-4" id="statusModalBody">Apakah Anda yakin?</p>

                <div class="d-flex justify-content-center gap-2">
                    <button type="button"
                            class="btn btn-light rounded-3 px-3 fw-semibold small"
                            data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="button"
                            class="btn rounded-3 px-3 fw-semibold small text-white"
                            id="btnConfirmStatus">
                        Ya, Lanjutkan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Konfirmasi Hapus --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-body text-center p-4">
                <div class="rounded-circle bg-danger-subtle text-danger d-inline-flex align-items-center justify-content-center mb-3 shadow-sm"
                     style="width:56px;height:56px;">
                    <i class="bi bi-trash3-fill fs-3"></i>
                </div>

                <h5 class="fw-bold mb-2 text-dark">Hapus Data</h5>
                <p class="small text-muted mb-4">
                    Apakah Anda yakin ingin menghapus petugas
                    <strong class="text-dark" id="deletePetugasName"></strong>?
                    Data yang dihapus tidak dapat dikembalikan.
                </p>

                <div class="d-flex justify-content-center gap-2">
                    <button type="button"
                            class="btn btn-light rounded-3 px-3 fw-semibold small"
                            data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="button"
                            class="btn btn-danger rounded-3 px-3 fw-semibold small"
                            id="btnConfirmDelete">
                        Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-green-table {
        border-collapse: collapse !important;
        width: 100%;
        border: 1px solid #0d9488 !important;
    }

    .custom-green-table th,
    .custom-green-table td {
        border-right: 1px solid #2dd4bf !important;
        border-bottom: 1px solid #a7f3d0 !important;
        color: #0f766e !important;
        vertical-align: middle;
    }

    .custom-green-table th:last-child,
    .custom-green-table td:last-child {
        border-right: none !important;
    }

    .custom-green-table thead th {
        background-color: #0f766e !important;
        color: #ffffff !important;
        border-bottom: 2px solid #042f2e !important;
        border-right: 1px solid rgba(255,255,255,.2) !important;
        font-weight: 700;
    }

    .custom-green-table thead th:last-child {
        border-right: none !important;
    }

    .hover-row-teal:hover {
        background-color: #f0fdf4 !important;
    }

    #roleFilter {
        background-color: #ffffff !important;
        color: #0f766e !important;
        border: 1px solid #81c784 !important;
        font-weight: 600;
    }

    .hover-scale {
        transition: transform .15s ease, background-color .15s ease;
    }

    .hover-scale:hover {
        transform: scale(1.1);
    }

    .toggle-switch {
        width: 42px;
        height: 22px;
        border-radius: 20px;
        position: relative;
        transition: background-color .2s ease;
        cursor: pointer;
        flex-shrink: 0;
    }

    .toggle-switch.active {
        background-color: #10b981;
    }

    .toggle-switch.inactive {
        background-color: #cbd5e1;
    }

    .toggle-circle {
        width: 16px;
        height: 16px;
        background-color: #ffffff;
        border-radius: 50%;
        position: absolute;
        top: 3px;
        transition: transform .2s ease;
        box-shadow: 0 1px 3px rgba(0,0,0,.2);
    }

    .toggle-switch.active .toggle-circle {
        transform: translateX(22px);
    }

    .toggle-switch.inactive .toggle-circle {
        transform: translateX(3px);
    }

    .cursor-pointer {
        cursor: pointer;
    }

    .pagination {
        margin-bottom: 0 !important;
    }

    .pagination .page-item .page-link {
        color: #0f766e;
        border-color: #ccfbf1;
        font-size: .85rem;
    }

    .pagination .page-item.active .page-link {
        background-color: #0f766e;
        border-color: #0f766e;
        color: #ffffff;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const alerts = document.querySelectorAll(
            '#autoDismissAlertSuccess, #autoDismissAlertError'
        );

        alerts.forEach(function (alert) {
            setTimeout(function () {
                alert.style.opacity = '0';

                setTimeout(function () {
                    alert.remove();
                }, 500);
            }, 3000);
        });

        const confirmStatusButton = document.getElementById('btnConfirmStatus');
        const confirmDeleteButton = document.getElementById('btnConfirmDelete');

        if (confirmStatusButton) {
            confirmStatusButton.addEventListener('click', function () {
                if (activeFormId) {
                    const form = document.getElementById(activeFormId);

                    if (form) {
                        form.submit();
                    }
                }
            });
        }

        if (confirmDeleteButton) {
            confirmDeleteButton.addEventListener('click', function () {
                if (activeFormId) {
                    const form = document.getElementById(activeFormId);

                    if (form) {
                        form.submit();
                    }
                }
            });
        }
    });

    let activeFormId = null;

    function filterTable() {
        const searchElement = document.getElementById('searchInput');
        const roleElement = document.getElementById('roleFilter');

        const searchInput = searchElement.value.toLowerCase().trim();
        const roleFilter = roleElement.value.toLowerCase().trim();

        const rows = document.querySelectorAll('.petugas-row');
        let visibleCount = 0;

        rows.forEach(function (row) {
            const name = row.getAttribute('data-name') || '';
            const username = row.getAttribute('data-username') || '';
            const email = row.getAttribute('data-email') || '';
            const role = row.getAttribute('data-role') || '';

            const matchesSearch =
                name.includes(searchInput) ||
                username.includes(searchInput) ||
                email.includes(searchInput);

            const matchesRole =
                roleFilter === '' || role === roleFilter;

            if (matchesSearch && matchesRole) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        const visibleCountElement = document.getElementById('visibleCount');

        if (visibleCountElement) {
            visibleCountElement.textContent = visibleCount;
        }

        const noResultsRow = document.getElementById('noResultsRow');

        if (noResultsRow) {
            noResultsRow.style.display =
                visibleCount === 0 && rows.length > 0 ? '' : 'none';
        }
    }

    function resetSearch() {
        document.getElementById('searchInput').value = '';
        document.getElementById('roleFilter').value = '';

        filterTable();
    }

    function showStatusModal(id, name, isActive) {
        activeFormId = 'form-status-' + id;

        const titleElement = document.getElementById('statusModalTitle');
        const bodyElement = document.getElementById('statusModalBody');
        const iconContainer = document.getElementById('statusIconContainer');
        const iconElement = document.getElementById('statusIcon');
        const confirmButton = document.getElementById('btnConfirmStatus');

        // Gunakan textContent agar nama tidak diproses sebagai HTML.
        bodyElement.replaceChildren();

        const message = document.createTextNode(
            isActive
                ? 'Nonaktifkan akun untuk '
                : 'Aktifkan kembali akun untuk '
        );

        const nameElement = document.createElement('strong');
        nameElement.textContent = name;

        const ending = document.createTextNode(
            isActive
                ? '? Staf tidak akan bisa mengakses sistem.'
                : '? Staf dapat login kembali ke sistem.'
        );

        bodyElement.append(message, nameElement, ending);

        if (isActive) {
            titleElement.textContent = 'Nonaktifkan Akun';
            iconContainer.className =
                'rounded-circle bg-warning-subtle text-warning d-inline-flex align-items-center justify-content-center mb-3 shadow-sm';
            iconElement.className = 'bi bi-person-x-fill fs-3';
            confirmButton.className =
                'btn btn-warning rounded-3 px-3 fw-semibold small text-dark';
        } else {
            titleElement.textContent = 'Aktifkan Akun';
            iconContainer.className =
                'rounded-circle bg-success-subtle text-success d-inline-flex align-items-center justify-content-center mb-3 shadow-sm';
            iconElement.className = 'bi bi-person-check-fill fs-3';
            confirmButton.className =
                'btn btn-success rounded-3 px-3 fw-semibold small text-white';
        }

        bootstrap.Modal.getOrCreateInstance(
            document.getElementById('statusModal')
        ).show();
    }

    function showDeleteModal(id, name) {
        activeFormId = 'form-delete-' + id;

        document.getElementById('deletePetugasName').textContent = name;

        bootstrap.Modal.getOrCreateInstance(
            document.getElementById('deleteModal')
        ).show();
    }
</script>

@endsection
