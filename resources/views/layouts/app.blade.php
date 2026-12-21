<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SIPEDOK')</title>

    <link rel="icon" type="image/png" href="{{ asset('assets/images/logo_fix_sipedok.jpg') }}">

    <!-- BOOTSTRAP 5 & ICONS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet"
    >

    <!-- GOOGLE FONTS -->
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="{{ asset('css/responsive-admin.css') }}">

    <style>
        :root {
            --toska-dark: #0f766e;
            --toska-primary: #0d9488;
            --toska-light: #14b8a6;
            --toska-subtle: #ccfbf1;

            --body-bg: #f8fafc;
            --white: #ffffff;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --shadow: 0 10px 25px rgba(13, 148, 136, 0.08);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background: var(--body-bg);
            color: var(--text-dark);
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        a {
            text-decoration: none;
        }

        /**********************
        NAVBAR - GRADIENT HIJAU TOSKA
        **********************/
        .navbar {
            background: linear-gradient(
                135deg,
                #0f766e 0%,
                #0d9488 50%,
                #14b8a6 100%
            ) !important;
            padding: 12px 24px;
            box-shadow: 0 4px 20px rgba(13, 148, 136, 0.25);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 0.5px;
            color: var(--white) !important;
        }

        .navbar-brand span {
            color: #fef08a;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-size: 14px;
            font-weight: 600;
            padding: 9px 16px !important;
            border-radius: 10px;
            transition: all 0.2s ease-in-out;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.2);
            color: var(--white) !important;
        }

        .nav-link.active {
            background: var(--white) !important;
            color: var(--toska-dark) !important;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        /**********************
        USER PROFILE DROPDOWN
        **********************/
        .user-dropdown-btn {
            background: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(5px);
            padding: 6px 16px 6px 10px;
            border-radius: 30px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: var(--white);
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .user-dropdown-btn:hover,
        .user-dropdown-btn:focus {
            background: rgba(255, 255, 255, 0.28);
            color: var(--white);
        }

        .avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--toska-dark);
            font-weight: 800;
            font-size: 13px;
            flex-shrink: 0;
        }

        .dropdown-menu-end {
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            padding: 8px;
            min-width: 220px;
        }

        .dropdown-item {
            border-radius: 8px;
            padding: 9px 14px;
            font-weight: 600;
            font-size: 14px;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .dropdown-item:hover {
            background: var(--toska-subtle);
            color: var(--toska-dark);
        }

        .dropdown-item.text-danger:hover {
            background: #fee2e2;
            color: #dc2626;
        }

        /**********************
        CONTENT WRAPPER & FOOTER
        **********************/
        .content {
            padding: 30px;
            flex: 1;
        }

        .page-title {
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 24px;
            color: var(--text-dark);
        }

        .main-footer {
            background: linear-gradient(
                135deg,
                #0f766e 0%,
                #0d9488 50%,
                #14b8a6 100%
            );
            color: var(--white);
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            padding: 24px 0;
            margin-top: auto;
            box-shadow: 0 -4px 20px rgba(13, 148, 136, 0.15);
        }

        .footer-brand {
            font-size: 20px;
            font-weight: 800;
        }

        .footer-brand span {
            color: #fef08a;
        }

        .footer-text-muted {
            color: rgba(255, 255, 255, 0.85) !important;
            font-size: 13px;
        }

        /**********************
        LOGOUT MODAL
        **********************/
        .logout-modal {
            border: none;
            border-radius: 18px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .logout-icon {
            width: 64px;
            height: 64px;
            margin: 0 auto;
            border-radius: 50%;
            background: #fee2e2;
            color: #dc2626;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }

        .logout-modal .btn {
            border-radius: 10px;
            padding: 9px 14px;
        }

        /**********************
        RESPONSIVE
        **********************/
        @media (max-width: 991.98px) {
            .navbar {
                padding: 12px 16px;
            }

            .navbar-nav {
                padding-top: 12px;
            }

            .nav-link {
                margin-bottom: 4px;
            }

            .user-area {
                padding-top: 12px;
                padding-bottom: 4px;
            }

            .user-dropdown-btn {
                width: 100%;
                justify-content: flex-start;
            }

            .dropdown-menu-end {
                width: 100%;
            }

            .content {
                padding: 20px 16px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container-fluid">

        {{-- LOGO SIPEDOK DINAMIS MENGIKUTI ROLE --}}
        @php
            $dashboardRoute = route('login');

            if (Auth::check()) {
                switch (Auth::user()->role) {
                    case 'admin':
                        $dashboardRoute = route('admin.dashboard');
                        break;

                    case 'pimpinan':
                        $dashboardRoute = route('pimpinan.dashboard');
                        break;

                    case 'editor':
                        $dashboardRoute = route('editor.dashboard');
                        break;

                    default:
                        $dashboardRoute = route('petugas.dashboard');
                        break;
                }
            }
        @endphp

        <a class="navbar-brand" href="{{ $dashboardRoute }}">
            SIPE<span>DOK</span>
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar"
            aria-controls="mainNavbar"
            aria-expanded="false"
            aria-label="Buka navigasi"
        >
            <i class="bi bi-list"></i>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav me-auto">
                @auth

                    {{-- MENU KHUSUS ADMIN --}}
                    @if(Auth::user()->role === 'admin')

                        <li class="nav-item">
                            <a
                                class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                                href="{{ route('admin.dashboard') }}"
                            >
                                <i class="bi bi-grid-fill"></i>
                                Dashboard
                            </a>
                        </li>

                        <li class="nav-item">
                            <a
                                class="nav-link {{ request()->routeIs('admin.datapetugas*') ? 'active' : '' }}"
                                href="{{ route('admin.datapetugas.index') }}"
                            >
                                <i class="bi bi-people-fill"></i>
                                Data Petugas
                            </a>
                        </li>

                        <li class="nav-item">
                            <a
                                class="nav-link {{ request()->routeIs('admin.kegiatan*') ? 'active' : '' }}"
                                href="{{ route('admin.kegiatan.index') }}"
                            >
                                <i class="bi bi-calendar-event-fill"></i>
                                Kegiatan Liputan
                            </a>
                        </li>

                        <li class="nav-item">
                            <a
                                class="nav-link {{ request()->routeIs('admin.activity-logs*') ? 'active' : '' }}"
                                href="{{ route('admin.activity-logs.index') }}"
                            >
                                <i class="bi bi-clock-history"></i>
                                Log Aktivitas
                            </a>
                        </li>

                        <li class="nav-item">
                            <a
                                class="nav-link {{ request()->routeIs('admin.folder*') ? 'active' : '' }}"
                                href="{{ route('admin.folder.index') }}"
                            >
                                <i class="bi bi-folder-fill"></i>
                                Folder Dokumentasi
                            </a>
                        </li>

                        <li class="nav-item">
                            <a
                                class="nav-link {{ request()->routeIs('admin.hakakses*') ? 'active' : '' }}"
                                href="{{ route('admin.hakakses') }}"
                            >
                                <i class="bi bi-person-lock"></i>
                                Hak Akses
                            </a>
                        </li>

                        <li class="nav-item">
                            <a
                                class="nav-link {{ request()->routeIs('admin.permissions*') ? 'active' : '' }}"
                                href="{{ route('admin.permissions.index') }}"
                            >
                                <i class="bi bi-key-fill"></i>
                                Permission &amp; Peran
                            </a>
                        </li>

                    {{-- MENU KHUSUS PIMPINAN --}}
                    @elseif(Auth::user()->role === 'pimpinan')

                        <li class="nav-item">
                            <a
                                class="nav-link {{ request()->routeIs('pimpinan.dashboard') ? 'active' : '' }}"
                                href="{{ route('pimpinan.dashboard') }}"
                            >
                                <i class="bi bi-grid-fill"></i>
                                Dashboard
                            </a>
                        </li>

                        <li class="nav-item">
                            <a
                                class="nav-link {{ request()->routeIs('pimpinan.kurasi*') ? 'active' : '' }}"
                                href="{{ route('pimpinan.kurasi.index') }}"
                            >
                                <i class="bi bi-check2-square"></i>
                                Kurasi Dokumentasi
                            </a>
                        </li>

                    {{-- MENU KHUSUS EDITOR --}}
                    @elseif(Auth::user()->role === 'editor')

                        <li class="nav-item">
                            <a
                                class="nav-link {{ request()->routeIs('editor.dashboard') ? 'active' : '' }}"
                                href="{{ route('editor.dashboard') }}"
                            >
                                <i class="bi bi-grid-fill"></i>
                                Dashboard
                            </a>
                        </li>

                        <li class="nav-item">
                            <a
                                class="nav-link {{ request()->routeIs('editor.tugas*') ? 'active' : '' }}"
                                href="{{ route('editor.tugas.index') }}"
                            >
                                <i class="bi bi-film"></i>
                                Tugas Editing
                            </a>
                        </li>

                    {{-- MENU KHUSUS PETUGAS --}}
                    @else

                        <li class="nav-item">
                            <a
                                class="nav-link {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}"
                                href="{{ route('petugas.dashboard') }}"
                            >
                                <i class="bi bi-grid-fill"></i>
                                Dashboard
                            </a>
                        </li>

                        <li class="nav-item">
                            <a
                                class="nav-link {{ request()->routeIs('petugas.kegiatan*') ? 'active' : '' }}"
                                href="{{ route('petugas.kegiatan.index') }}"
                            >
                                <i class="bi bi-calendar-event-fill"></i>
                                Data Kegiatan
                            </a>
                        </li>

                    @endif
                @endauth
            </ul>

            {{-- PROFIL USER & LOGOUT DROPDOWN --}}
            <div class="user-area">
                @auth

                    <div class="dropdown">
                        <button
                            class="btn user-dropdown-btn dropdown-toggle"
                            type="button"
                            id="userDropdown"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                        >
                            <div class="avatar">
                                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}
                            </div>

                            <div class="text-start me-1">
                                <div
                                    class="fw-bold fs-6 style-name"
                                    style="font-size: 13px !important; line-height: 1;"
                                >
                                    {{ auth()->user()->name }}
                                </div>

                                <small style="font-size: 11px; color: #ccfbf1;">
                                    {{ ucfirst(auth()->user()->role ?? '') }}
                                </small>
                            </div>
                        </button>

                        <ul
                            class="dropdown-menu dropdown-menu-end"
                            aria-labelledby="userDropdown"
                        >

                            {{-- PROFIL & 2FA (SEMUA ROLE, TERMASUK ADMIN) --}}
                            <li>
                                <a
                                    class="dropdown-item"
                                    href="{{ route('profile.show') }}"
                                >
                                    <i class="bi bi-person-circle text-primary"></i>
                                    Profil Saya &amp; 2FA
                                </a>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            {{-- LOGOUT TERSEDIA UNTUK SEMUA ROLE (MEMBUKA MODAL KONFIRMASI) --}}
                            <li>
                                <form
                                    id="logoutForm"
                                    action="{{ route('logout') }}"
                                    method="POST"
                                    class="m-0"
                                >
                                    @csrf
                                </form>

                                <button
                                    type="button"
                                    class="dropdown-item text-danger w-100 border-0 bg-transparent"
                                    data-bs-toggle="modal"
                                    data-bs-target="#logoutModal"
                                >
                                    <i class="bi bi-box-arrow-right"></i>
                                    Logout
                                </button>
                            </li>

                        </ul>
                    </div>

                @else

                    <a
                        href="{{ route('login') }}"
                        class="btn btn-light rounded-pill px-4 fw-bold text-dark shadow-sm"
                    >
                        Login
                    </a>

                @endauth
            </div>

        </div>
    </div>
</nav>

{{-- KONTEN HALAMAN --}}
<main class="content">
    <h3 class="page-title">
        @yield('page-title')
    </h3>

    @yield('content')
</main>

{{-- FOOTER UTAMA --}}
<footer class="main-footer text-center">
    <div class="container">

        <div class="fw-bold footer-brand mb-1">
            SIPE<span>DOK</span>
        </div>

        <div class="footer-text-muted mb-0">
            Sistem Pengelolaan dan Dokumentasi Liputan
        </div>

        <div
            class="footer-text-muted mt-2"
            style="font-size: 12px; opacity: 0.9;"
        >
            &copy; {{ date('Y') }}
            <strong>SIPEDOK</strong>. All rights reserved.
        </div>

    </div>
</footer>

{{-- MODAL KONFIRMASI LOGOUT --}}
@auth
<div
    class="modal fade"
    id="logoutModal"
    tabindex="-1"
    aria-labelledby="logoutModalLabel"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content logout-modal">
            <div class="modal-body text-center p-4">

                <div class="logout-icon mb-3">
                    <i class="bi bi-box-arrow-right"></i>
                </div>

                <h5 class="fw-bold mb-2" id="logoutModalLabel">
                    Konfirmasi Logout
                </h5>

                <p class="text-muted mb-4" style="font-size: 14px;">
                    Apakah Anda yakin ingin keluar dari SIPEDOK?
                </p>

                <div class="d-flex gap-2">
                    <button
                        type="button"
                        class="btn btn-light border flex-fill fw-semibold"
                        data-bs-dismiss="modal"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        form="logoutForm"
                        class="btn btn-danger flex-fill fw-semibold"
                    >
                        Ya, Logout
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>