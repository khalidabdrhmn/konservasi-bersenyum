
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $orgProfile = $profile ?? \App\Models\OrganizationProfile::first();

        $logoUrl = ($orgProfile && $orgProfile->logo_path)
            ? asset('storage/' . $orgProfile->logo_path)
            : asset('storage/images/logo.png');
    @endphp

    <link rel="icon" href="{{ $logoUrl }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ $logoUrl }}">

    <title>@yield('title', 'Konservasi Bersenyum')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #102f50;
            --primary-dark: #0a2038;
            --primary-light: #eaf1f7;
            --gold: #e5b94f;
            --gold-dark: #b68b2f;
            --text: #263445;
            --muted: #718096;
            --border: #e7edf2;
            --white: #ffffff;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            background: var(--white);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Manrope', sans-serif;
        }

        a {
            transition: all .25s ease;
        }

        /* =========================
           TOP BAR
        ========================= */

        .topbar {
            background: var(--primary-dark);
            color: rgba(255,255,255,.8);
            padding: 9px 0;
            font-size: 12px;
        }

        .topbar-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .topbar-info {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 22px;
        }

        .topbar-info span {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .topbar-info i {
            color: var(--gold);
        }

        .topbar-social {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .topbar-social a {
            color: white;
            font-size: 14px;
            text-decoration: none;
        }

        .topbar-social a:hover {
            color: var(--gold);
        }

        /* =========================
           NAVBAR
        ========================= */

        .main-navbar {
            position: sticky;
            top: 0;
            z-index: 1050;
            background: white;
            border-bottom: 1px solid rgba(16,47,80,.08);
            box-shadow: 0 5px 22px rgba(10,32,56,.05);
            padding: 0;
        }

        .main-navbar .container {
            min-height: 84px;
            display: flex;
            align-items: center;
        }

        .navbar-brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin: 0;
            padding: 0;
            color: var(--primary);
            text-decoration: none;
            max-width: 310px;
        }

        .navbar-brand:hover {
            color: var(--primary);
        }

        .navbar-logo {
            width: 49px;
            height: 49px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.3;
        }

        .brand-name {
            color: var(--primary);
            font-family: 'Manrope', sans-serif;
            font-size: 15px;
            font-weight: 800;
            letter-spacing: .2px;
        }

        .brand-caption {
            color: var(--muted);
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            margin-top: 3px;
        }

        .main-navbar .navbar-nav {
            align-items: center;
            gap: 5px;
        }

        .main-navbar .nav-link {
            position: relative;
            color: #455468;
            font-size: 13px;
            font-weight: 700;
            padding: 32px 12px !important;
            transition: .25s;
        }

        .main-navbar .nav-link::after {
            content: "";
            position: absolute;
            left: 12px;
            right: 12px;
            bottom: 20px;
            height: 2px;
            background: var(--gold);
            transform: scaleX(0);
            transform-origin: left;
            transition: .25s;
        }

        .main-navbar .nav-link:hover,
        .main-navbar .nav-link.active {
            color: var(--primary);
        }

        .main-navbar .nav-link:hover::after,
        .main-navbar .nav-link.active::after {
            transform: scaleX(1);
        }

        .navbar-contact {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            margin-left: 18px;
            padding: 12px 19px;
            color: white;
            background: var(--primary);
            border-radius: 4px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
            transition: .3s;
        }

        .navbar-contact:hover {
            color: var(--primary-dark);
            background: var(--gold);
        }

        .navbar-toggler {
            border: 1px solid var(--border);
            border-radius: 4px;
            padding: 7px 10px;
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 3px rgba(16,47,80,.1);
        }

        /* =========================
           GLOBAL BUTTON
        ========================= */

        .btn-primary-custom {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            background: var(--primary);
            color: white;
            border: 1px solid var(--primary);
            border-radius: 4px;
            padding: 12px 22px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: .3s;
        }

        .btn-primary-custom:hover {
            background: var(--gold);
            border-color: var(--gold);
            color: var(--primary-dark);
        }

        .section-title {
            color: var(--primary);
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
        }

        .content-section {
            padding: 85px 0;
        }

        /* =========================
           FOOTER
        ========================= */

        .site-footer {
            position: relative;
            overflow: hidden;
            background: var(--primary-dark);
            color: white;
            padding: 75px 0 0;
        }

        .footer-main {
            padding-bottom: 55px;
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 23px;
        }

        .footer-logo {
            width: 55px;
            height: 55px;
            object-fit: contain;
            background: white;
            border-radius: 50%;
            padding: 5px;
        }

        .footer-brand-name {
            color: white;
            font-family: 'Manrope', sans-serif;
            font-size: 17px;
            font-weight: 800;
            margin: 0;
        }

        .footer-description {
            max-width: 390px;
            color: rgba(255,255,255,.62);
            font-size: 13px;
            line-height: 1.9;
        }

        .footer-heading {
            position: relative;
            color: white;
            font-family: 'Manrope', sans-serif;
            font-size: 15px;
            font-weight: 800;
            margin-bottom: 27px;
            padding-bottom: 13px;
        }

        .footer-heading::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 35px;
            height: 3px;
            background: var(--gold);
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 13px;
        }

        .footer-links a {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: rgba(255,255,255,.65);
            font-size: 13px;
            text-decoration: none;
        }

        .footer-links a::before {
            content: "›";
            color: var(--gold);
            font-size: 18px;
            line-height: 10px;
        }

        .footer-links a:hover {
            color: var(--gold);
            padding-left: 4px;
        }

        .footer-contact-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-contact-list li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            color: rgba(255,255,255,.68);
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 15px;
            overflow-wrap: anywhere;
        }

        .footer-contact-list i {
            color: var(--gold);
            font-size: 16px;
            margin-top: 2px;
        }

        .footer-social {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 23px;
        }

        .footer-social a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            color: white;
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 50%;
            text-decoration: none;
            transition: .3s;
        }

        .footer-social a:hover {
            background: var(--gold);
            color: var(--primary-dark);
            border-color: var(--gold);
            transform: translateY(-3px);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.12);
            padding: 20px 0;
        }

        .footer-bottom p {
            color: rgba(255,255,255,.48);
            font-size: 12px;
            margin: 0;
        }

        .footer-bottom a {
            color: var(--gold);
            text-decoration: none;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 1199.98px) {
            .main-navbar .nav-link {
                padding-left: 8px !important;
                padding-right: 8px !important;
                font-size: 12px;
            }

            .navbar-contact {
                margin-left: 10px;
                padding: 11px 13px;
            }

            .navbar-brand {
                max-width: 250px;
            }
        }

        @media (max-width: 991.98px) {
            .topbar {
                display: none;
            }

            .main-navbar .container {
                min-height: 72px;
                flex-wrap: wrap;
            }

            .navbar-brand {
                max-width: calc(100% - 60px);
            }

            .navbar-logo {
                width: 42px;
                height: 42px;
            }

            .main-navbar .navbar-collapse {
                flex-basis: 100%;
                padding: 10px 0 20px;
            }

            .main-navbar .navbar-nav {
                align-items: stretch;
                gap: 0;
            }

            .main-navbar .nav-link {
                padding: 12px 5px !important;
                border-bottom: 1px solid var(--border);
            }

            .main-navbar .nav-link::after {
                display: none;
            }

            .main-navbar .nav-link.active {
                color: var(--gold-dark);
            }

            .navbar-contact {
                display: inline-flex;
                margin: 15px 0 0;
            }

            .site-footer {
                padding-top: 55px;
            }
        }

        @media (max-width: 767.98px) {
            .brand-name {
                font-size: 12px;
            }

            .brand-caption {
                font-size: 9px;
            }

            .footer-main {
                padding-bottom: 35px;
            }

            .footer-main > div {
                margin-bottom: 20px;
            }

            .content-section {
                padding: 55px 0;
            }
        }

        @media (max-width: 576px) {
            .main-navbar .container {
                min-height: 62px;
                padding-left: 15px;
                padding-right: 15px;
            }

            .navbar-logo {
                width: 36px;
                height: 36px;
            }

            .navbar-brand {
                gap: 8px;
            }

            .brand-name {
                font-size: 11px;
            }

            .brand-caption {
                font-size: 8px;
                letter-spacing: .8px;
            }

            .footer-brand-name {
                font-size: 15px;
            }

            .site-footer {
                padding-top: 45px;
            }

            .footer-bottom {
                text-align: center;
            }

            .footer-bottom .text-end {
                text-align: center !important;
                margin-top: 8px;
            }
        }
    </style>

    @stack('styles')

    <meta name="description"
          content="@yield('meta_description', 'Konservasi Bersenyum merupakan organisasi yang menjadi ruang bertumbuh, berkarya, dan berkontribusi bagi masyarakat.')">

    <meta name="keywords"
          content="Konservasi Bersenyum, KOBE, Temanggung, mahasiswa, organisasi, kegiatan sosial">

    <meta name="author" content="Konservasi Bersenyum">
    <meta name="robots" content="index, follow">

    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'Konservasi Bersenyum')">
    <meta property="og:description"
          content="@yield('meta_description', 'Bersama bergerak, membangun asa.')">
    <meta property="og:url" content="{{ url()->current() }}">

    <meta name="theme-color" content="#102f50">

    @yield('meta_image')
</head>

<body>

{{-- =========================
     TOP BAR
========================= --}}

<div class="topbar">
    <div class="container">
        <div class="topbar-content">

            <div class="topbar-info">
                @if($orgProfile?->email)
                    <span>
                        <i class="bi bi-envelope"></i>
                        {{ $orgProfile->email }}
                    </span>
                @endif

                @if($orgProfile?->address)
                    <span>
                        <i class="bi bi-geo-alt"></i>
                        {{ $orgProfile->address }}
                    </span>
                @endif
            </div>

            <div class="topbar-social">
                @if($orgProfile?->instagram)
                    <a href="{{ $orgProfile->instagram }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                        <i class="bi bi-instagram"></i>
                    </a>
                @endif

                @if($orgProfile?->facebook)
                    <a href="{{ $orgProfile->facebook }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                        <i class="bi bi-facebook"></i>
                    </a>
                @endif
                @if($orgProfile?->youtube)
                    <a href="{{ $orgProfile->youtube }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
                        <i class="bi bi-youtube"></i>
                    </a>
                @endif

                @if($orgProfile?->tiktok)
                    <a href="{{ $orgProfile->tiktok }}" target="_blank" rel="noopener noreferrer" aria-label="TikTok">
                        <i class="bi bi-tiktok"></i>
                    </a>
                @endif

            </div>

        </div>
    </div>
</div>


{{-- =========================
     NAVBAR
========================= --}}

<nav class="navbar navbar-expand-lg main-navbar">
    <div class="container">

        <a class="navbar-brand" href="{{ route('frontend.home') }}">

            <img
                src="{{ $logoUrl }}"
                alt="Logo {{ $orgProfile->name ?? 'Konservasi Bersenyum' }}"
                class="navbar-logo">

            <span class="brand-text">
                <span class="brand-name">
                    {{ strtoupper($orgProfile->name ?? 'KONSERVASI BERSENYUM') }}
                </span>

                <span class="brand-caption">
                    Bersama Bergerak, Membangun Asa
                </span>
            </span>

        </a>


        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar"
            aria-controls="mainNavbar"
            aria-expanded="false"
            aria-label="Buka navigasi">

            <span class="navbar-toggler-icon"></span>
        </button>


        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('frontend.home') ? 'active' : '' }}"
                        href="{{ route('frontend.home') }}">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('frontend.about') ? 'active' : '' }}"
                        href="{{ route('frontend.about') }}">
                        Tentang Kami
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('frontend.programs*') ? 'active' : '' }}"
                        href="{{ route('frontend.programs') }}">
                        Program
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('frontend.galleries*') ? 'active' : '' }}"
                        href="{{ route('frontend.galleries') }}">
                        Galeri
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('frontend.kepengurusan*') ? 'active' : '' }}"
                        href="{{ route('frontend.kepengurusan') }}">
                        Kepengurusan
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('frontend.posts*') ? 'active' : '' }}"
                        href="{{ route('frontend.posts') }}">
                        Berita
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('frontend.contact*') ? 'active' : '' }}"
                        href="{{ route('frontend.contact') }}">
                        Kontak
                    </a>
                </li>

            </ul>

            <a href="{{ route('frontend.contact') }}" class="navbar-contact">
                Hubungi Kami
                <i class="bi bi-arrow-right"></i>
            </a>

        </div>

    </div>
</nav>


{{-- =========================
     MAIN CONTENT
========================= --}}

<main>
    @yield('content')
</main>


{{-- =========================
     FOOTER
========================= --}}

<footer class="site-footer">

    <div class="container">

        <div class="row g-5 footer-main">

            {{-- BRAND --}}

            <div class="col-lg-5 col-md-6">

                <div class="footer-brand">

                    <img
                        src="{{ $logoUrl }}"
                        alt="Logo Konservasi Bersenyum"
                        class="footer-logo">

                    <h5 class="footer-brand-name">
                        {{ $orgProfile->name ?? 'Konservasi Bersenyum' }}
                    </h5>

                </div>

                <p class="footer-description">
                    {{ $orgProfile->footer_text ?? 'Ruang untuk bertumbuh, berkarya, dan memberikan kontribusi nyata bagi masyarakat.' }}
                </p>

                <div class="footer-social">

                    @if($orgProfile?->instagram)
                        <a href="{{ $orgProfile->instagram }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                    @endif

                    @if($orgProfile?->facebook)
                        <a href="{{ $orgProfile->facebook }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                    @endif

                    @if($orgProfile?->youtube)
                        <a href="{{ $orgProfile->youtube }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
                            <i class="bi bi-youtube"></i>
                        </a>
                    @endif

                    @if($orgProfile?->tiktok)
                        <a href="{{ $orgProfile->tiktok }}" target="_blank" rel="noopener noreferrer" aria-label="TikTok">
                            <i class="bi bi-tiktok"></i>
                        </a>
                    @endif

                </div>

            </div>


            {{-- NAVIGATION --}}

            <div class="col-lg-3 col-md-6">

                <h6 class="footer-heading">
                    Navigasi
                </h6>

                <ul class="footer-links">

                    <li>
                        <a href="{{ route('frontend.home') }}">Beranda</a>
                    </li>

                    <li>
                        <a href="{{ route('frontend.about') }}">Tentang Kami</a>
                    </li>

                    <li>
                        <a href="{{ route('frontend.programs') }}">Program</a>
                    </li>

                    <li>
                        <a href="{{ route('frontend.galleries') }}">Galeri</a>
                    </li>

                    <li>
                        <a href="{{ route('frontend.kepengurusan') }}">Kepengurusan</a>
                    </li>

                    <li>
                        <a href="{{ route('frontend.posts') }}">Berita</a>
                    </li>

                    <li>
                        <a href="{{ route('frontend.contact') }}">Kontak</a>
                    </li>

                </ul>

            </div>


            {{-- CONTACT --}}

            <div class="col-lg-4 col-md-6">

                <h6 class="footer-heading">
                    Hubungi Kami
                </h6>

                <ul class="footer-contact-list">

                    <li>
                        <i class="bi bi-geo-alt"></i>
                        <span>
                            {{ $orgProfile->address ?? 'Temanggung, Jawa Tengah' }}
                        </span>
                    </li>

                    <li>
                        <i class="bi bi-envelope"></i>
                        <span>
                            {{ $orgProfile->email ?? 'Email organisasi belum tersedia' }}
                        </span>
                    </li>

                    <li>
                        <i class="bi bi-telephone"></i>
                        <span>
                            {{ $orgProfile->phone ?? 'Kontak telepon belum tersedia' }}
                        </span>
                    </li>

                </ul>

            </div>

        </div>

    </div>


    {{-- COPYRIGHT --}}

    <div class="footer-bottom">
        <div class="container">

            <div class="row align-items-center">

                <div class="col-md-6">
                    <p>
                        &copy; {{ date('Y') }}
                        {{ $orgProfile->name ?? 'Konservasi Bersenyum' }}.
                        All Rights Reserved.
                    </p>
                </div>

                <div class="col-md-6 text-end">
                    <p>
                        Bersama Bergerak, Membangun Asa.
                    </p>
                </div>

            </div>

        </div>
    </div>

</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>
