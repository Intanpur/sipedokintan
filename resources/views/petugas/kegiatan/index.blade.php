@extends('layouts.app')

@section('title', 'Kegiatan Liputan - SIPEDOK')

@section('content')

<style>

    :root {
        --cyan-primary: #00b4a2;
        --cyan-dark: #007a6e;
        --cyan-light: rgba(0, 180, 162, 0.08);
        --cyan-glow: rgba(0, 180, 162, 0.25);
        --border-color: #e2e8f0;
    }


    /* =========================================================
       BANNER HEADER HIJAU
    ========================================================= */

    .kegiatan-banner {

        width: 100%;

        min-height: 90px;

        padding: 18px 20px;

        border-radius: 16px;

        background:
            linear-gradient(
                135deg,
                #00b3a4 0%,
                #009b8f 55%,
                #007f75 100%
            );

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 20px;

        position: relative;

        overflow: hidden;

        box-shadow:
            0 8px 24px rgba(0, 150, 136, 0.18);

        color: #ffffff;
    }


    .kegiatan-banner::before {

        content: "";

        position: absolute;

        width: 220px;

        height: 220px;

        border-radius: 50%;

        background: rgba(255, 255, 255, 0.05);

        right: -80px;

        top: -100px;

        pointer-events: none;
    }


    .kegiatan-banner::after {

        content: "";

        position: absolute;

        width: 140px;

        height: 140px;

        border-radius: 50%;

        background: rgba(255, 255, 255, 0.035);

        right: 160px;

        bottom: -100px;

        pointer-events: none;
    }


    .kegiatan-banner-content {

        position: relative;

        z-index: 2;

        min-width: 0;
    }


    /* =========================================================
       BREADCRUMB
    ========================================================= */

    .kegiatan-breadcrumb {

        display: flex;

        align-items: center;

        gap: 7px;

        font-size: 11px;

        font-weight: 500;

        color: rgba(255, 255, 255, 0.9);

    }


    .kegiatan-breadcrumb i {

        font-size: 12px;

    }


    .breadcrumb-separator {

        opacity: 0.7;

        margin: 0 2px;

    }


    .breadcrumb-active {

        color: #ffffff;

        font-weight: 700;

    }


    /* =========================================================
       JUDUL BANNER
    ========================================================= */

    .kegiatan-banner-title {

        margin: 0;

        font-size: 20px;

        line-height: 1.2;

        font-weight: 600;

        color: #ffffff;

    }


    .kegiatan-banner-description {

        margin-top: 3px;

        font-size: 11px;

        color: rgba(255, 255, 255, 0.88);

    }


    /* =========================================================
       BUTTON TAMBAH
    ========================================================= */

    .kegiatan-banner-button {

        position: relative;

        z-index: 5;

        flex-shrink: 0;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        gap: 7px;

        padding: 9px 18px;

        min-height: 34px;

        border-radius: 999px;

        background: #ffffff;

        color: #008f83 !important;

        text-decoration: none;

        font-size: 11px;

        font-weight: 700;

        border: 1px solid rgba(255,255,255,0.8);

        box-shadow:
            0 4px 12px rgba(0, 0, 0, 0.08);

        transition: all 0.2s ease;

    }


    .kegiatan-banner-button i {

        font-size: 14px;

    }


    .kegiatan-banner-button:hover {

        background: #f0fffd;

        color: #00766d !important;

        transform: translateY(-2px);

        box-shadow:
            0 7px 18px rgba(0, 0, 0, 0.12);

    }


    /* =========================================================
       BUTTON CYAN
    ========================================================= */

    .btn-cyan {

        background:
            linear-gradient(
                135deg,
                var(--cyan-primary) 0%,
                var(--cyan-dark) 100%
            );

        color: #ffffff !important;

        border: none;

        font-weight: 600;

        box-shadow:
            0 4px 12px var(--cyan-glow);

        transition: all 0.25s ease;
    }


    .btn-cyan:hover {

        transform: translateY(-2px);

        box-shadow:
            0 6px 18px rgba(0, 180, 162, 0.35);

    }


    /* =========================================================
       TOOLBAR
    ========================================================= */

    .toolbar-card {

        background: #ffffff;

        border: 1px solid var(--border-color);

        border-radius: 16px;

        box-shadow:
            0 2px 8px rgba(0, 0, 0, 0.02);

        position: relative;

        z-index: 10;

    }


    /* =========================================================
       SEARCH
    ========================================================= */

    .search-input-group {

        background: #f8fafc;

        border: 1.5px solid #cbd5e1;

        border-radius: 12px;

        transition: all 0.2s ease;

    }


    .search-input-group:focus-within {

        border-color: var(--cyan-primary);

        box-shadow:
            0 0 10px var(--cyan-glow);

        background: #ffffff;

    }


    /* =========================================================
       VIEW TOGGLE
    ========================================================= */

    .view-toggle-btn {

        border-radius: 10px;

        padding: 6px 14px;

        color: #64748b;

        border: 1px solid transparent;

        transition: all 0.2s ease;

    }


    .view-toggle-btn.active {

        background: #ffffff;

        color: var(--cyan-dark);

        border-color: var(--border-color);

        box-shadow:
            0 2px 6px rgba(0, 0, 0, 0.05);

        font-weight: 700;

    }


    /* =========================================================
       FOLDER CARD
    ========================================================= */

    .folder-card {

        background: #ffffff;

        border: 1.5px solid var(--border-color);

        border-radius: 20px;

        transition:
            all 0.25s cubic-bezier(0.4, 0, 0.2, 1);

        cursor: pointer;

        position: relative;

        overflow: visible;

        z-index: 1;

    }


    .folder-card:hover {

        border-color: var(--cyan-primary);

        transform: translateY(-4px);

        box-shadow:
            0 12px 24px rgba(0, 180, 162, 0.12);

        z-index: 50;

    }


    /* =========================================================
       FOLDER ICON
    ========================================================= */

    .folder-icon-wrapper {

        width: 64px;

        height: 64px;

        background: rgba(255, 193, 7, 0.12);

        border-radius: 18px;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        color: #ffb100;

        transition: all 0.25s ease;

    }


    .folder-card:hover .folder-icon-wrapper {

        transform: scale(1.05);

        background: var(--cyan-light);

        color: var(--cyan-primary);

    }


    /* =========================================================
       DOT BUTTON
    ========================================================= */

    .dropdown-action-btn {

        width: 32px;

        height: 32px;

        border-radius: 50%;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        color: #64748b;

        background: transparent;

        border: none;

        transition: all 0.2s;

        cursor: pointer;

    }


    .dropdown-action-btn:hover {

        background: rgba(0, 0, 0, 0.06);

        color: #0f172a;

    }


    /* =========================================================
       HILANGKAN BUTTON BUKA FOLDER DI BAWAH CARD
    ========================================================= */

    .folder-open-button {

        display: none !important;

    }


    /* =========================================================
       LIST VIEW
    ========================================================= */

    .list-view-table {

        background: #ffffff;

        border-radius: 16px;

        border: 1px solid var(--border-color);

        position: relative;

        z-index: 20;

        overflow: visible !important;

    }


    #listView .table-responsive {

        overflow-x: auto;

        overflow-y: visible !important;

        position: relative;

    }


    #listView table {

        overflow: visible !important;

    }


    #listView tbody,
    #listView tr,
    #listView td {

        overflow: visible !important;

    }


    #listView td:last-child {

        position: relative;

        z-index: 100;

    }


    #listView tr:hover {

        background-color: var(--cyan-light);

    }


    .list-view-table th {

        background: #f8fafc;

        color: #475569;

        font-size: 0.78rem;

        font-weight: 700;

        text-transform: uppercase;

        letter-spacing: 0.04em;

        border-bottom: 1px solid var(--border-color);

        padding: 14px 18px;

    }


    .list-view-table td {

        padding: 14px 18px;

        vertical-align: middle;

        border-bottom: 1px solid #f1f5f9;

    }


    /* =========================================================
       POPUP ACTION
    ========================================================= */

    .action-popup {

        position: fixed !important;

        display: none;

        min-width: 175px;

        background: #ffffff;

        border: 1px solid #e2e8f0;

        border-radius: 10px;

        padding: 6px 0;

        box-shadow:
            0 10px 30px rgba(15, 23, 42, 0.15);

        z-index: 999999 !important;

    }


    .action-popup.show {

        display: block;

    }


    .action-popup-item {

        width: 100%;

        display: flex;

        align-items: center;

        gap: 8px;

        padding: 9px 13px;

        border: none;

        background: transparent;

        color: #334155;

        text-decoration: none;

        font-size: 12px;

        text-align: left;

        cursor: pointer;

        transition: background 0.15s ease;

    }


    .action-popup-item:hover {

        background: #f0fdfa;

        color: #0f172a;

    }


    .action-popup-item i {

        width: 17px;

        text-align: center;

    }


    .action-popup-divider {

        height: 1px;

        background: #e2e8f0;

        margin: 5px 0;

    }


    .action-popup-delete {

        color: #dc2626;

    }


    .action-popup-delete:hover {

        background: #fef2f2;

        color: #b91c1c;

    }


    /* =========================================================
       RENAME
    ========================================================= */

    .inline-folder-name {

        transition: all 0.2s ease;

        border-radius: 6px;

        padding: 2px 6px !important;

    }


    .inline-folder-name:hover {

        background-color:
            rgba(0, 180, 162, 0.1) !important;

    }


    .inline-folder-name:focus {

        background-color: #ffffff !important;

        border: 1px solid var(--cyan-primary) !important;

        box-shadow:
            0 0 0 0.2rem
            rgba(0, 180, 162, 0.25) !important;

    }


    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 768px) {

        .kegiatan-banner {

            align-items: flex-start;

            flex-direction: column;

            padding: 18px;

            min-height: auto;

        }


        .kegiatan-banner-button {

            width: 100%;

        }


        .list-view-table {

            overflow-x: auto !important;

        }


        #listView .table-responsive {

            overflow-x: auto;

            overflow-y: visible !important;

        }

    }

</style>


<div class="container-fluid py-4 px-4">


    {{-- =====================================================
         HEADER BANNER
    ====================================================== --}}

    <div class="kegiatan-banner mb-4">

        <div class="kegiatan-banner-content">

          


            <h2 class="kegiatan-banner-title">
                Kegiatan Liputan
            </h2>


            <p class="kegiatan-banner-description mb-0">
                Kelola dan jelajahi folder kegiatan dokumentasi secara interaktif.
            </p>

        </div>


        <a href="{{ route('petugas.kegiatan.create') }}"
           class="kegiatan-banner-button">

            <i class="bi bi-folder-plus"></i>

            <span>
                Tambah Kegiatan
            </span>

        </a>

    </div>


   {{-- =====================================================
         TOOLBAR
    ====================================================== --}}

    <div class="toolbar-card p-3 mb-4">

        <div class="row g-2 g-md-3 align-items-center">


            {{-- SEARCH (KOLOM DIKECILKAN SEIKIT) --}}

            <div class="col-12 col-md-4 col-lg-4">

                <div class="input-group search-input-group">

                    <span class="input-group-text bg-transparent border-0 text-muted ps-3">

                        <i class="bi bi-search"
                           style="color: var(--cyan-dark);">
                        </i>

                    </span>


                    <input type="text"
                           id="searchKegiatan"
                           class="form-control bg-transparent border-0 py-2 fs-6"
                           placeholder="Cari nama kegiatan / lokasi...">

                </div>

            </div>


            {{-- BULAN (DIPANJANGKAN) --}}

            <div class="col-6 col-md-3 col-lg-3">

                <select class="form-select border-0 bg-light rounded-3 py-2 fw-semibold text-secondary w-100"
                        id="filterBulan">

                    <option value="">
                        Semua Bulan
                    </option>

                    <option value="01">Januari</option>
                    <option value="02">Februari</option>
                    <option value="03">Maret</option>
                    <option value="04">April</option>
                    <option value="05">Mei</option>
                    <option value="06">Juni</option>
                    <option value="07">Juli</option>
                    <option value="08">Agustus</option>
                    <option value="09">September</option>
                    <option value="10">Oktober</option>
                    <option value="11">November</option>
                    <option value="12">Desember</option>

                </select>

            </div>


            {{-- TAHUN (DIPANJANGKAN) --}}

            @php

                $yearsList = [];

                if (isset($kegiatan)) {

                    foreach ($kegiatan as $k) {

                        if (!empty($k->tanggal_kegiatan)) {

                            try {

                                $yearsList[] =
                                    \Carbon\Carbon::parse(
                                        $k->tanggal_kegiatan
                                    )->format('Y');

                            } catch (\Exception $e) {

                            }

                        }

                    }

                    $yearsList =
                        array_unique($yearsList);

                    rsort($yearsList);

                }

            @endphp


            <div class="col-6 col-md-3 col-lg-3">

                <select class="form-select border-0 bg-light rounded-3 py-2 fw-semibold text-secondary w-100"
                        id="filterTahun">

                    <option value="">
                        Semua Tahun
                    </option>


                    @foreach ($yearsList as $year)

                        <option value="{{ $year }}">
                            {{ $year }}
                        </option>

                    @endforeach

                </select>

            </div>


            {{-- VIEW SWITCHER (GRID / LIST) --}}

            <div class="col-12 col-md-2 col-lg-2 text-end">

                <div class="bg-light p-1 rounded-3 d-flex border w-100">


                    <button type="button"
                            class="btn view-toggle-btn active flex-fill text-center"
                            id="btnGridView"
                            onclick="switchView('grid')">

                        <i class="bi bi-grid-3x3-gap-fill me-1"></i>

                        Grid

                    </button>


                    <button type="button"
                            class="btn view-toggle-btn flex-fill text-center"
                            id="btnListView"
                            onclick="switchView('list')">

                        <i class="bi bi-list-task me-1"></i>

                        List

                    </button>

                </div>

            </div>

        </div>

    </div>


           
            

    {{-- =====================================================
         GRID VIEW
    ====================================================== --}}

    <div id="gridView"
         class="row g-4">


        @forelse ($kegiatan as $item)


            @php

                try {

                    $itemDate =
                        \Carbon\Carbon::parse(
                            $item->tanggal_kegiatan
                        );

                } catch (\Exception $e) {

                    $itemDate = now();

                }


                $folderUrl =
                    route(
                        'petugas.folder.show',
                        $item->folder->id ?? $item->id
                    );

            @endphp


            <div class="col-xl-4 col-md-6 kegiatan-item"

                 data-nama="{{ strtolower($item->nama_kegiatan) }}"

                 data-lokasi="{{ strtolower($item->lokasi ?? '') }}"

                 data-tahun="{{ $itemDate->format('Y') }}"

                 data-bulan="{{ $itemDate->format('m') }}">


                <div class="card folder-card h-100 p-3"
                     onclick="window.location.href='{{ $folderUrl }}';">


                    <div class="card-body d-flex flex-column p-2">


                        {{-- TOP --}}

                        <div class="d-flex justify-content-between align-items-center mb-3">


                            <span class="badge rounded-pill bg-light text-secondary border px-3 py-1 fw-semibold"
                                  style="font-size: 0.75rem;">

                                <i class="bi bi-file-earmark-image me-1 text-info"></i>

                                {{ $item->folder->files_count ?? 0 }}

                                File

                            </span>


                            {{-- DOT MENU --}}

                            <div onclick="event.stopPropagation();">

                                <button type="button"
                                        class="dropdown-action-btn"
                                        onclick="openActionMenu(event, this, {{ $item->id }}, 'grid');">

                                    <i class="bi bi-three-dots-vertical"></i>

                                </button>

                            </div>

                        </div>


                        {{-- FOLDER ICON --}}

                        <div class="text-center my-2">


                            <div class="folder-icon-wrapper mb-3">

                                <i class="bi bi-folder-fill fs-1"></i>

                            </div>


                            {{-- RENAME --}}

                            <form action="{{ route('petugas.kegiatan.update', $item->id) }}"
                                  method="POST"
                                  class="mb-2"
                                  onclick="event.stopPropagation();">

                                @csrf

                                @method('PUT')


                                <input type="text"

                                       id="input-grid-{{ $item->id }}"

                                       name="nama_kegiatan"

                                       value="{{ $item->nama_kegiatan }}"

                                       class="form-control border-0 bg-transparent fw-bold text-dark text-center p-0 shadow-none text-truncate inline-folder-name fs-6"

                                       title="Klik untuk mengubah nama kegiatan"

                                       onblur="renameOnBlur(this)"

                                       onkeydown="if(event.key === 'Enter'){event.preventDefault();this.blur();}">

                            </form>

                        </div>


                        {{-- INFO --}}

                        <div class="bg-light p-2 rounded-3 mt-auto text-muted small">


                            <div class="d-flex align-items-center mb-1 text-truncate">

                                <i class="bi bi-geo-alt me-2 text-danger"></i>

                                <span class="text-truncate">

                                    {{ $item->lokasi ?? 'Lokasi tidak diisi' }}

                                </span>

                            </div>


                            <div class="d-flex align-items-center">

                                <i class="bi bi-calendar-event me-2 text-primary"></i>

                                <span>

                                    {{ $itemDate->format('d M Y') }}

                                </span>

                            </div>

                        </div>


                    </div>

                </div>

            </div>


        @empty


            <div class="col-12">

                <div class="card border-0 shadow-sm rounded-4 p-5 text-center">

                    <div class="py-4">

                        <div class="mb-3">

                            <i class="bi bi-folder-x display-1 text-muted opacity-50"></i>

                        </div>


                        <h5 class="fw-bold text-dark">
                            Belum ada kegiatan liputan
                        </h5>


                        <p class="text-muted small">

                            Silakan tambahkan kegiatan baru
                            untuk memulai unggah dokumentasi.

                        </p>


                        <a href="{{ route('petugas.kegiatan.create') }}"
                           class="btn btn-cyan rounded-pill px-4 mt-2">

                            <i class="bi bi-plus-circle me-1"></i>

                            Tambah Kegiatan

                        </a>

                    </div>

                </div>

            </div>


        @endforelse


    </div>


    {{-- =====================================================
         LIST VIEW
    ====================================================== --}}

    <div id="listView"
         class="list-view-table d-none">


        <div class="table-responsive">


            <table class="table align-middle mb-0">


                <thead>

                    <tr>

                        <th>
                            Nama Kegiatan
                        </th>

                        <th>
                            Lokasi
                        </th>

                        <th>
                            Tanggal
                        </th>

                        <th>
                            Jumlah File
                        </th>

                        <th class="text-end">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody>


                    @forelse ($kegiatan as $item)


                        @php

                            try {

                                $itemDate =
                                    \Carbon\Carbon::parse(
                                        $item->tanggal_kegiatan
                                    );

                            } catch (\Exception $e) {

                                $itemDate = now();

                            }


                            $folderUrl =
                                route(
                                    'petugas.folder.show',
                                    $item->folder->id ?? $item->id
                                );

                        @endphp


                        <tr class="kegiatan-item"

                            data-nama="{{ strtolower($item->nama_kegiatan) }}"

                            data-lokasi="{{ strtolower($item->lokasi ?? '') }}"

                            data-tahun="{{ $itemDate->format('Y') }}"

                            data-bulan="{{ $itemDate->format('m') }}"

                            onclick="window.location.href='{{ $folderUrl }}';"

                            style="cursor:pointer;">


                            {{-- NAMA --}}

                            <td>

                                <div class="d-flex align-items-center gap-3">


                                    <i class="bi bi-folder-fill fs-4 text-warning"></i>


                                    <form action="{{ route('petugas.kegiatan.update', $item->id) }}"
                                          method="POST"
                                          class="mb-0 flex-grow-1"
                                          onclick="event.stopPropagation();">

                                        @csrf

                                        @method('PUT')


                                        <input type="text"

                                               id="input-list-{{ $item->id }}"

                                               name="nama_kegiatan"

                                               value="{{ $item->nama_kegiatan }}"

                                               class="form-control border-0 bg-transparent fw-bold text-dark p-0 shadow-none text-truncate inline-folder-name fs-6"

                                               title="Klik untuk mengubah nama kegiatan"

                                               onblur="renameOnBlur(this)"

                                               onkeydown="if(event.key === 'Enter'){event.preventDefault();this.blur();}">

                                    </form>

                                </div>

                            </td>


                            {{-- LOKASI --}}

                            <td class="text-secondary small">

                                <i class="bi bi-geo-alt me-1 text-danger"></i>

                                {{ $item->lokasi ?? 'Lokasi tidak diisi' }}

                            </td>


                            {{-- TANGGAL --}}

                            <td class="text-secondary small">

                                <i class="bi bi-calendar-event me-1 text-primary"></i>

                                {{ $itemDate->format('d M Y') }}

                            </td>


                            {{-- FILE --}}

                            <td>

                                <span class="badge bg-light text-dark border fw-semibold">

                                    {{ $item->folder->files_count ?? 0 }}

                                    File

                                </span>

                            </td>


                            {{-- AKSI --}}

                            <td class="text-end"
                                onclick="event.stopPropagation();">


                                <button type="button"
                                        class="dropdown-action-btn"
                                        onclick="openActionMenu(event, this, {{ $item->id }}, 'list');">

                                    <i class="bi bi-three-dots-vertical"></i>

                                </button>

                            </td>


                        </tr>


                    @empty


                        <tr>

                            <td colspan="5"
                                class="text-center py-4 text-muted">

                                Belum ada kegiatan tersedia.

                            </td>

                        </tr>


                    @endforelse


                </tbody>

            </table>

        </div>

    </div>


</div>


{{-- =========================================================
     GLOBAL ACTION POPUP
========================================================= --}}

<div id="actionPopup"
     class="action-popup">


    {{-- BUKA FOLDER --}}

    <a href="#"
       id="popupOpenFolder"
       class="action-popup-item">

        <i class="bi bi-folder2-open text-primary"></i>

        <span>
            Buka Folder
        </span>

    </a>


    {{-- RENAME --}}

    <button type="button"
            id="popupRename"
            class="action-popup-item">

        <i class="bi bi-pencil text-warning"></i>

        <span>
            Rename
        </span>

    </button>


    <div class="action-popup-divider"></div>


    {{-- HAPUS --}}

    <form id="popupDeleteForm"
          method="POST"
          style="margin:0;">

        @csrf

        @method('DELETE')


        <button type="submit"
                class="action-popup-item action-popup-delete"
                onclick="return confirm('Yakin ingin menghapus seluruh kegiatan beserta foldernya?');">

            <i class="bi bi-trash"></i>

            <span>
                Hapus
            </span>

        </button>

    </form>

</div>


<script>

    let currentActionId = null;

    let currentActionView = null;


    /* =========================================================
       OPEN ACTION MENU
    ========================================================== */

    function openActionMenu(event, button, id, view) {

        event.preventDefault();

        event.stopPropagation();


        const popup =
            document.getElementById(
                'actionPopup'
            );


        const openFolder =
            document.getElementById(
                'popupOpenFolder'
            );


        const renameButton =
            document.getElementById(
                'popupRename'
            );


        const deleteForm =
            document.getElementById(
                'popupDeleteForm'
            );


        currentActionId = id;

        currentActionView = view;


        let folderUrl = null;


        /*
         * Cari element kegiatan
         */

        const item =
            button.closest(
                '.kegiatan-item'
            );


        /*
         * LIST
         */

        if (item) {

            const onclickValue =
                item.getAttribute(
                    'onclick'
                );


            if (onclickValue) {

                const match =
                    onclickValue.match(
                        /window\.location\.href='([^']+)'/
                    );


                if (match) {

                    folderUrl =
                        match[1];

                }

            }

        }


        /*
         * GRID
         */

        if (!folderUrl) {

            const card =
                button.closest(
                    '.folder-card'
                );


            if (card) {

                const onclickValue =
                    card.getAttribute(
                        'onclick'
                    );


                if (onclickValue) {

                    const match =
                        onclickValue.match(
                            /window\.location\.href='([^']+)'/
                        );


                    if (match) {

                        folderUrl =
                            match[1];

                    }

                }

            }

        }


        /*
         * SET BUKA FOLDER
         */

        if (folderUrl) {

            openFolder.href =
                folderUrl;

        }


        /*
         * RENAME
         */

        renameButton.onclick =
            function(e) {

                e.preventDefault();

                e.stopPropagation();

                closeActionMenu();

                focusRename(
                    id,
                    view
                );

            };


        /*
         * DELETE
         */

        deleteForm.action =
            "{{ url('/petugas/kegiatan') }}/" + id;


        /*
         * SHOW POPUP
         */

        popup.classList.add(
            'show'
        );


        /*
         * POSISI POPUP
         */

        const rect =
            button.getBoundingClientRect();


        const popupWidth =
            popup.offsetWidth;


        const popupHeight =
            popup.offsetHeight;


        const gap = 6;


        let left =
            rect.right -
            popupWidth;


        let top =
            rect.bottom +
            gap;


        /*
         * Cegah keluar kanan
         */

        if (
            left +
            popupWidth >
            window.innerWidth -
            8
        ) {

            left =
                window.innerWidth -
                popupWidth -
                8;

        }


        /*
         * Cegah keluar kiri
         */

        if (left < 8) {

            left = 8;

        }


        /*
         * Kalau bawah tidak cukup,
         * tampil ke atas
         */

        if (
            top +
            popupHeight >
            window.innerHeight -
            8
        ) {

            top =
                rect.top -
                popupHeight -
                gap;

        }


        if (top < 8) {

            top = 8;

        }


        popup.style.left =
            left + 'px';


        popup.style.top =
            top + 'px';

    }


    /* =========================================================
       CLOSE POPUP
    ========================================================== */

    function closeActionMenu() {

        const popup =
            document.getElementById(
                'actionPopup'
            );


        if (popup) {

            popup.classList.remove(
                'show'
            );

        }


        currentActionId = null;

        currentActionView = null;

    }


    /* =========================================================
       CLICK OUTSIDE
    ========================================================== */

    document.addEventListener(
        'click',
        function(event) {

            const popup =
                document.getElementById(
                    'actionPopup'
                );


            if (!popup) {

                return;

            }


            if (

                popup.classList.contains('show')

                &&

                !popup.contains(
                    event.target
                )

                &&

                !event.target.closest(
                    '.dropdown-action-btn'
                )

            ) {

                closeActionMenu();

            }

        }
    );


    /* =========================================================
       ESC
    ========================================================== */

    document.addEventListener(
        'keydown',
        function(event) {

            if (
                event.key === 'Escape'
            ) {

                closeActionMenu();

            }

        }
    );


    /* =========================================================
       SCROLL
    ========================================================== */

    window.addEventListener(
        'scroll',
        function() {

            closeActionMenu();

        },
        true
    );


    /* =========================================================
       RESIZE
    ========================================================== */

    window.addEventListener(
        'resize',
        function() {

            closeActionMenu();

        }
    );


    /* =========================================================
       FOCUS RENAME
    ========================================================== */

    function focusRename(
        id,
        view = 'grid'
    ) {

        const input =
            document.getElementById(
                `input-${view}-${id}`
            );


        if (input) {

            input.focus();

            input.select();

        }

    }


    /* =========================================================
       RENAME ON BLUR
    ========================================================== */

    function renameOnBlur(input) {

        const originalValue =
            input.defaultValue || '';


        const newValue =
            input.value.trim();


        if (
            newValue === ''
        ) {

            input.value =
                originalValue;

            return;

        }


        if (
            newValue !==
            originalValue
        ) {

            input.form.submit();

        }

    }


    /* =========================================================
       SWITCH VIEW
    ========================================================== */

    function switchView(type) {

        const gridView =
            document.getElementById(
                'gridView'
            );


        const listView =
            document.getElementById(
                'listView'
            );


        const btnGrid =
            document.getElementById(
                'btnGridView'
            );


        const btnList =
            document.getElementById(
                'btnListView'
            );


        closeActionMenu();


        if (
            type === 'grid'
        ) {

            gridView.classList.remove(
                'd-none'
            );


            listView.classList.add(
                'd-none'
            );


            btnGrid.classList.add(
                'active'
            );


            btnList.classList.remove(
                'active'
            );

        }

        else {

            gridView.classList.add(
                'd-none'
            );


            listView.classList.remove(
                'd-none'
            );


            btnList.classList.add(
                'active'
            );


            btnGrid.classList.remove(
                'active'
            );

        }

    }


    /* =========================================================
       FILTER
    ========================================================== */

    function applyFilters() {

        const searchElement =
            document.getElementById(
                'searchKegiatan'
            );


        const bulanElement =
            document.getElementById(
                'filterBulan'
            );


        const tahunElement =
            document.getElementById(
                'filterTahun'
            );


        if (

            !searchElement ||

            !bulanElement ||

            !tahunElement

        ) {

            return;

        }


        const searchValue =
            searchElement.value
                .toLowerCase()
                .trim();


        const selectedBulan =
            bulanElement.value;


        const selectedTahun =
            tahunElement.value;


        const items =
            document.querySelectorAll(
                '.kegiatan-item'
            );


        items.forEach(
            function(item) {

                const nama =
                    item.getAttribute(
                        'data-nama'
                    ) || '';


                const lokasi =
                    item.getAttribute(
                        'data-lokasi'
                    ) || '';


                const bulan =
                    item.getAttribute(
                        'data-bulan'
                    ) || '';


                const tahun =
                    item.getAttribute(
                        'data-tahun'
                    ) || '';


                const matchesSearch =

                    nama.includes(
                        searchValue
                    )

                    ||

                    lokasi.includes(
                        searchValue
                    );


                const matchesBulan =

                    selectedBulan === ''

                    ||

                    bulan ===
                    selectedBulan;


                const matchesTahun =

                    selectedTahun === ''

                    ||

                    tahun ===
                    selectedTahun;


                if (

                    matchesSearch &&

                    matchesBulan &&

                    matchesTahun

                ) {

                    item.style.display =
                        '';

                }

                else {

                    item.style.display =
                        'none';

                }

            }
        );

    }


    /* =========================================================
       SEARCH EVENT
    ========================================================== */

    document
        .getElementById(
            'searchKegiatan'
        )
        ?.addEventListener(
            'input',
            applyFilters
        );


    /* =========================================================
       BULAN EVENT
    ========================================================== */

    document
        .getElementById(
            'filterBulan'
        )
        ?.addEventListener(
            'change',
            applyFilters
        );


    /* =========================================================
       TAHUN EVENT
    ========================================================== */

    document
        .getElementById(
            'filterTahun'
        )
        ?.addEventListener(
            'change',
            applyFilters
        );

</script>

@endsection