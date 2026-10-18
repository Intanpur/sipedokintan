@extends('layouts.app')

@section('title', 'Tambah Kegiatan')
@section('page-title', )

@section('content')

<!-- CSS Tom Select CDN -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">

<style>
/* CSS khusus warna tema SIPEDOK */
.btn-sipedok-green {
    background-color: #11a394 !important;
    border-color: #11a394 !important;
    color: #ffffff !important;
    font-weight: 600;
}

.btn-sipedok-green:hover {
    background-color: #0e8a7d !important;
    border-color: #0e8a7d !important;
}

.btn-kembali-pill {
    background-color: #6c757d;
    color: #ffffff;
    border-radius: 50px;
    padding: 8px 22px;
    font-weight: 700;
    font-size: 14px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease-in-out;
    border: none;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.btn-kembali-pill:hover {
    background-color: #5a6268;
    color: #ffffff;
    transform: translateY(-1px);
}

/* Custom warna Hijau untuk Dropdown Hover & Focus */
.ts-control:focus, 
.ts-wrapper.focus .ts-control {
    border-color: #11a394 !important;
    box-shadow: 0 0 0 0.25rem rgba(17, 163, 148, 0.25) !important;
}

/* Mengubah warna hover list dropdown menjadi Hijau SIPEDOK */
.ts-dropdown .active {
    background-color: #11a394 !important;
    color: #ffffff !important;
}

.form-control:focus {
    border-color: #11a394 !important;
    box-shadow: 0 0 0 0.25rem rgba(17, 163, 148, 0.25) !important;
}
</style>

<div class="card shadow-sm border-0" style="border-radius: 12px;">
    <div class="card-body p-4">

        <h5 class="fw-bold text-dark mb-4">
            Tambah Kegiatan Liputan
        </h5>

        @if ($errors->any())
            <div class="alert alert-danger rounded-3 mb-4">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('petugas.kegiatan.store') }}" method="POST">
            @csrf

            {{-- Nama Kegiatan --}}
            <div class="mb-3">
                <label class="form-label text-secondary fw-semibold" style="font-size: 13px;">
                    Nama Kegiatan
                </label>

                <input
                    type="text"
                    name="nama_kegiatan"
                    class="form-control"
                    value="{{ old('nama_kegiatan') }}"
                    required
                >
            </div>

            {{-- Lokasi --}}
            <div class="mb-3">
                <label class="form-label text-secondary fw-semibold" style="font-size: 13px;">
                    Lokasi
                </label>

                <input
                    type="text"
                    name="lokasi"
                    class="form-control"
                    value="{{ old('lokasi') }}"
                    required
                >
            </div>

            <div class="row">

                {{-- Tanggal --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label text-secondary fw-semibold" style="font-size: 13px;">
                        Tanggal Kegiatan
                    </label>

                    <input
                        type="date"
                        name="tanggal_kegiatan"
                        class="form-control"
                        value="{{ old('tanggal_kegiatan') }}"
                        required
                    >
                </div>

                {{-- Waktu --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label text-secondary fw-semibold" style="font-size: 13px;">
                        Waktu Mulai
                    </label>

                    <input
                        type="time"
                        name="waktu_mulai"
                        class="form-control"
                        value="{{ old('waktu_mulai') }}"
                    >
                </div>

            </div>

            {{-- Pimpinan --}}
            <div class="mb-4">
                <label class="form-label text-secondary fw-semibold" style="font-size: 13px;">
                    Pimpinan
                </label>

                <select
                    id="select-pimpinan"
                    name="pimpinan_id"
                    required
                >
                    <option value="">-- Pilih Pimpinan --</option>
                    @foreach ($pimpinan as $item)
                        <option
                            value="{{ $item->id }}"
                            {{ old('pimpinan_id') == $item->id ? 'selected' : '' }}
                        >
                            {{ $item->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Tombol Aksi --}}
            <div class="d-flex align-items-center gap-2">
                <button
                    type="submit"
                    class="btn btn-sipedok-green px-4 py-2 rounded-3"
                >
                    <i class="bi bi-box-arrow-in-down me-1"></i>
                    Simpan Kegiatan
                </button>

                <a href="{{ route('petugas.kegiatan.index') }}" class="btn-kembali-pill">
                    Kembali
                </a>
            </div>

        </form>

    </div>
</div>

<!-- JS Tom Select CDN -->
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<script>
    new TomSelect("#select-pimpinan", {
        create: false,
        sortField: {
            field: "text",
            direction: "asc"
        }
    });
</script>

@endsection