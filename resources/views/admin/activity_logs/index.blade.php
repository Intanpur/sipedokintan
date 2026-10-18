@extends('layouts.app')

@section('title', 'Log Aktivitas')
@section('page-title',)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/responsive-admin.css') }}">
@endpush

@section('content')
<style>
    /* Pagination Laravel */
    .pagination svg {
        width: 1rem !important;
        height: 1rem !important;
    }

    .flex.justify-between.flex-1 {
        display: none;
    }

    /* Header Banner Hijau */
    .header-banner {
        background-color: #0b8a7c;
        color: #ffffff;
        border-radius: 10px;
        padding: 1.25rem 1.5rem;
        margin-bottom: 1.5rem;
    }

    .header-banner h4 {
        font-weight: 700;
        margin-bottom: 0.25rem;
        font-size: 1.25rem;
    }

    .header-banner p {
        margin-bottom: 0;
        opacity: 0.9;
        font-size: 0.875rem;
    }
</style>

<div class="container-fluid">

    {{-- BANNER HIJAU ATAS --}}
    <div class="header-banner">
        <h4>Log Aktivitas User</h4>
        <p>
            Kelola dan pantau riwayat aktivitas serta tindakan
            pengguna dari semua role secara terpusat.
        </p>
    </div>

    {{-- TABEL RIWAYAT AKTIVITAS --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">
                <i class="bi bi-clock-history me-2"></i>
                Riwayat Aktivitas Sistem
            </h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Waktu</th>
                            <th>Nama User</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                {{-- WAKTU --}}
                                <td>
                                    {{ $log->created_at
                                        ? $log->created_at->format('d M Y H:i')
                                        : '-' }}
                                </td>

                                {{-- NAMA USER --}}
                                <td>
                                    <strong>
                                        {{ $log->user->name ?? 'Pengguna Terhapus' }}
                                    </strong>

                                    @if(isset($log->user->role))
                                        <span class="text-muted">
                                            ({{ $log->user->role }})
                                        </span>
                                    @endif
                                </td>

                                {{-- KETERANGAN --}}
                                <td>
                                    {{ $log->description
                                        ?? $log->keterangan
                                        ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3"
                                    class="text-center text-muted py-4">
                                    Belum ada aktivitas tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $logs->links() }}
            </div>

        </div>
    </div>

</div>
@endsection