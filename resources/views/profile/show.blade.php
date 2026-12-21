
@extends('layouts.app')

@section('title', 'Profil Saya')


@section('content')
<div class="container-fluid px-3 px-md-4 py-3 profile-page">

    {{-- Header Profil --}}
    <div class="profile-header rounded-4 mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="profile-header-icon">
                <i class="bi bi-person-vcard"></i>
            </div>
            <div>
                <h4 class="fw-bold mb-1">Profil Saya</h4>
                <p class="mb-0">
                    Informasi akun dan hak akses pengguna SIPEDOK.
                </p>
            </div>
        </div>
    </div>

    {{-- Pesan Error --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm"
             role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"></button>
        </div>
    @endif

    <div class="row justify-content-center g-4">

        {{-- Kartu Identitas --}}
        <div class="col-12 col-lg-4 col-xl-3">
            <div class="card profile-card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 text-center">

                    <div class="profile-avatar mx-auto mb-3">
                        <i class="bi bi-person-fill"></i>
                    </div>

                    <h5 class="fw-bold mb-1 text-dark">
                        {{ $user->name ?: 'Pengguna SIPEDOK' }}
                    </h5>

                    <p class="text-muted small mb-3">
                        {{ $user->email ?: 'Email belum tersedia' }}
                    </p>

                    <span class="role-badge">
                        <i class="bi bi-shield-check me-1"></i>
                        {{ ucfirst($user->role ?? 'Pengguna') }}
                    </span>

                    <hr class="my-4">

                    <div class="d-flex align-items-center text-start gap-3">
                        <div class="mini-icon">
                            <i class="bi bi-person-check"></i>
                        </div>
                        <div>
                            <div class="small text-muted">Status Akun</div>
                            <div class="fw-semibold small text-success">
                                <i class="bi bi-circle-fill me-1"
                                   style="font-size: 7px;"></i>
                                Terdaftar
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Informasi Profil --}}
        <div class="col-12 col-lg-8 col-xl-7">
            <div class="card profile-card border-0 shadow-sm rounded-4 h-100">

                <div class="card-header bg-white border-0 px-4 pt-4 pb-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="section-icon">
                            <i class="bi bi-person-lines-fill"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Informasi Profil</h5>
                            <p class="text-muted small mb-0">
                                Detail identitas akun yang terdaftar di sistem.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="card-body px-4 pt-3 pb-4">

                    {{-- Nama Lengkap --}}
                    <div class="profile-field mb-3">
                        <label class="form-label">
                            <i class="bi bi-person me-2"></i>
                            Nama Lengkap
                        </label>

                        <div class="input-group profile-input">
                            <span class="input-group-text">
                                <i class="bi bi-person-badge"></i>
                            </span>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $user->name ?? '-' }}"
                                   readonly>
                            <span class="input-group-text readonly-label">
                                <i class="bi bi-lock-fill"></i>
                            </span>
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="profile-field mb-3">
                        <label class="form-label">
                            <i class="bi bi-envelope me-2"></i>
                            Alamat Email
                        </label>

                        <div class="input-group profile-input">
                            <span class="input-group-text">
                                <i class="bi bi-at"></i>
                            </span>
                            <input type="email"
                                   class="form-control"
                                   value="{{ $user->email ?? '-' }}"
                                   readonly>
                            <span class="input-group-text readonly-label">
                                <i class="bi bi-lock-fill"></i>
                            </span>
                        </div>
                    </div>

                    {{-- Nomor HP --}}
                    <div class="profile-field mb-3">
                        <label class="form-label">
                            <i class="bi bi-whatsapp me-2"></i>
                            Nomor WhatsApp / HP
                        </label>

                        <div class="input-group profile-input">
                            <span class="input-group-text">
                                <i class="bi bi-telephone"></i>
                            </span>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $user->no_hp ?: '-' }}"
                                   readonly>
                            <span class="input-group-text readonly-label">
                                <i class="bi bi-lock-fill"></i>
                            </span>
                        </div>
                    </div>

                    {{-- Role --}}
                    <div class="profile-field mb-4">
                        <label class="form-label">
                            <i class="bi bi-shield-check me-2"></i>
                            Role / Hak Akses
                        </label>

                        <div class="input-group profile-input">
                            <span class="input-group-text">
                                <i class="bi bi-person-gear"></i>
                            </span>
                            <input type="text"
                                   class="form-control text-capitalize"
                                   value="{{ $user->role ?? '-' }}"
                                   readonly>
                            <span class="input-group-text readonly-label">
                                <i class="bi bi-lock-fill"></i>
                            </span>
                        </div>
                    </div>

                    {{-- Informasi Hak Akses --}}
                    <div class="access-info rounded-3 p-3">
                        <div class="d-flex align-items-start gap-3">
                            <div class="access-info-icon">
                                <i class="bi bi-info-circle-fill"></i>
                            </div>

                            <div>
                                <h6 class="fw-bold mb-1">
                                    Informasi Pengelolaan Akun
                                </h6>
                                <p class="small mb-0">
                                    Informasi profil ini hanya dapat dilihat
                                    oleh pengguna. Perubahan data akun, status
                                    petugas, dan pengelolaan kegiatan dilakukan
                                    oleh Admin sesuai dengan hak akses yang
                                    diberikan melalui menu pengelolaan sistem.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

    {{-- Keamanan Akun: Autentikasi Dua Faktor (2FA) --}}
    <div class="row justify-content-center g-4 mt-0">
        <div class="col-12 col-xl-10">
            <div class="card profile-card border-0 shadow-sm rounded-4">

                <div class="card-header bg-white border-0 px-4 pt-4 pb-2">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <div class="d-flex align-items-center gap-2 flex-grow-1">
                        <div class="section-icon">
                            <i class="bi bi-shield-lock-fill"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="fw-bold mb-1">
                                Keamanan Akun (2FA)
                                @if($user->two_factor_confirmed_at)
                                    <span class="badge bg-success ms-1 align-middle">Aktif</span>
                                @else
                                    <span class="badge bg-secondary ms-1 align-middle">Nonaktif</span>
                                @endif
                            </h5>
                            <p class="text-muted small mb-0">
                                Verifikasi dua langkah dengan aplikasi autentikator saat login. Opsional.
                            </p>
                        </div>
                        </div>

                        {{-- Dropdown pengelolaan 2FA --}}
                        <div class="dropdown">
                            <button type="button"
                                    class="btn btn-sm btn-teal-profile dropdown-toggle"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                <i class="bi bi-gear me-1"></i> Kelola 2FA
                            </button>

                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                @if($user->two_factor_confirmed_at)
                                    <li>
                                        <button type="button" class="dropdown-item" id="btn-show-recovery">
                                            <i class="bi bi-key me-2"></i> Lihat kode pemulihan
                                        </button>
                                    </li>
                                    <li>
                                        <form method="POST" action="{{ route('two-factor.regenerate-recovery-codes') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                <i class="bi bi-arrow-repeat me-2"></i> Buat ulang kode pemulihan
                                            </button>
                                        </form>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('two-factor.disable') }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="bi bi-shield-x me-2"></i> Nonaktifkan 2FA
                                            </button>
                                        </form>
                                    </li>
                                @elseif($twoFactorPending)
                                    <li>
                                        <form method="POST" action="{{ route('two-factor.disable') }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="bi bi-x-circle me-2"></i> Batalkan setup
                                            </button>
                                        </form>
                                    </li>
                                @else
                                    <li>
                                        <form method="POST" action="{{ route('two-factor.enable') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                <i class="bi bi-shield-plus me-2"></i> Aktifkan 2FA
                                            </button>
                                        </form>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="card-body px-4 pt-3 pb-4">

                    @if(session('status'))
                        <div class="alert alert-success small py-2">{{ session('status') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger small py-2">{{ $errors->first() }}</div>
                    @endif

                    @if($user->two_factor_confirmed_at)

                        <div class="alert alert-success small py-2">
                            <i class="bi bi-check-circle-fill me-1"></i>
                            2FA aktif sejak {{ $user->two_factor_confirmed_at->format('d M Y H:i') }}.
                        </div>

                        <p class="small text-muted mb-2">
                            Gunakan menu <strong>Kelola 2FA</strong> di atas untuk melihat kode pemulihan atau menonaktifkan 2FA.
                        </p>

                        <pre id="recovery-codes" class="d-none small bg-light border rounded-3 p-3 mb-0"></pre>

                    @elseif($twoFactorPending)

                        <p class="small mb-3">
                            1. Pindai QR berikut dengan aplikasi autentikator (Google Authenticator, Microsoft Authenticator, Authy, dll.).<br>
                            2. Masukkan kode 6 digit yang muncul untuk menyelesaikan pengaktifan.
                        </p>

                        <div class="d-flex flex-wrap align-items-start gap-4 mb-3">
                            <div class="bg-white border rounded-3 p-2">
                                {!! $twoFactorQrSvg !!}
                            </div>
                            <div class="small">
                                <div class="text-muted mb-1">Atau masukkan kunci ini secara manual:</div>
                                <code class="fs-6">{{ $twoFactorSecret }}</code>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('two-factor.confirm') }}" class="d-flex flex-wrap gap-2 mb-2">
                            @csrf
                            <input type="text" name="code" inputmode="numeric" autocomplete="one-time-code"
                                   maxlength="6" placeholder="Kode 6 digit"
                                   class="form-control form-control-sm" style="max-width: 180px;" required>
                            <button type="submit" class="btn btn-sm btn-teal-profile">
                                <i class="bi bi-check2-circle me-1"></i> Konfirmasi &amp; Aktifkan
                            </button>
                        </form>

                        <form method="POST" action="{{ route('two-factor.disable') }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-link btn-sm text-muted p-0">Batalkan setup</button>
                        </form>

                    @else

                        <p class="small text-muted mb-3">
                            2FA belum aktif. Aktifkan untuk melindungi akun Anda dari akses yang tidak sah,
                            walaupun password Anda diketahui orang lain.
                        </p>

                        <form method="POST" action="{{ route('two-factor.enable') }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-teal-profile">
                                <i class="bi bi-shield-plus me-1"></i> Aktifkan 2FA
                            </button>
                        </form>

                    @endif

                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .btn-teal-profile {
        background: #0d9488;
        color: #ffffff;
        border: 0;
    }

    .btn-teal-profile:hover {
        background: #0f766e;
        color: #ffffff;
    }

    .profile-page {
        color: #334155;
    }

    .profile-header {
        background: linear-gradient(120deg, #0f766e, #0d9488);
        color: #ffffff;
        padding: 22px 26px;
        box-shadow: 0 4px 12px rgba(15, 118, 110, 0.12);
    }

    .profile-header h4 {
        font-size: 1.25rem;
        color: #ffffff;
    }

    .profile-header p {
        color: #e6fffa;
        font-size: 0.84rem;
    }

    .profile-header-icon {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.16);
        color: #ffffff;
        font-size: 1.5rem;
    }

    .profile-card {
        background: #ffffff;
        transition: box-shadow 0.2s ease;
    }

    .profile-card:hover {
        box-shadow: 0 8px 24px rgba(15, 118, 110, 0.09) !important;
    }

    .profile-avatar {
        width: 86px;
        height: 86px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #0d9488, #064e3b);
        color: #ffffff;
        font-size: 2.8rem;
        box-shadow: 0 5px 14px rgba(13, 148, 136, 0.22);
    }

    .role-badge {
        display: inline-flex;
        align-items: center;
        padding: 7px 15px;
        border-radius: 50px;
        color: #0f766e;
        background: #f0fdfa;
        border: 1px solid #99f6e4;
        font-size: 0.78rem;
        font-weight: 700;
    }

    .mini-icon,
    .section-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: #ccfbf1;
        color: #0f766e;
        font-size: 1.1rem;
    }

    .section-icon {
        width: 42px;
        height: 42px;
    }

    .profile-field .form-label {
        color: #475569;
        font-size: 0.82rem;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .profile-field .form-label i {
        color: #0d9488;
    }

    .profile-input {
        border-radius: 10px;
        overflow: hidden;
    }

    .profile-input .input-group-text {
        background: #f8fafc;
        color: #0f766e;
        border-color: #e2e8f0;
        padding-left: 14px;
        padding-right: 14px;
    }

    .profile-input .form-control {
        min-height: 43px;
        background: #f8fafc;
        color: #334155;
        border-color: #e2e8f0;
        font-size: 0.86rem;
        box-shadow: none;
    }

    .profile-input .form-control:focus {
        background: #f8fafc;
        border-color: #e2e8f0;
        box-shadow: none;
    }

    .readonly-label {
        color: #94a3b8 !important;
    }

    .access-info {
        background: #f0fdfa;
        border: 1px solid #ccfbf1;
    }

    .access-info-icon {
        color: #0d9488;
        font-size: 1.15rem;
        padding-top: 1px;
    }

    .access-info h6 {
        color: #115e59;
        font-size: 0.85rem;
    }

    .access-info p {
        color: #475569;
        line-height: 1.65;
        font-size: 0.78rem;
    }

    @media (max-width: 767.98px) {
        .profile-header {
            padding: 18px;
        }

        .profile-header-icon {
            width: 42px;
            height: 42px;
            font-size: 1.25rem;
        }

        .profile-header h4 {
            font-size: 1.1rem;
        }

        .profile-header p {
            line-height: 1.6;
        }

        .profile-card .card-body {
            padding: 20px !important;
        }
    }
</style>

@push('scripts')
<script>
    (function () {
        var btn = document.getElementById('btn-show-recovery');
        if (!btn) return;

        btn.addEventListener('click', async function () {
            var box = document.getElementById('recovery-codes');
            var res = await fetch("{{ route('two-factor.recovery-codes') }}", {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin'
            });

            // Jika belum konfirmasi password, Fortify mengalihkan ke halaman konfirmasi.
            var isJson = (res.headers.get('content-type') || '').indexOf('application/json') !== -1;
            if (!res.ok || !isJson) {
                window.location.href = "{{ route('password.confirm') }}";
                return;
            }

            var codes = await res.json();
            box.textContent = codes.join('\n');
            box.classList.remove('d-none');
        });
    })();
</script>
@endpush
@endsection
