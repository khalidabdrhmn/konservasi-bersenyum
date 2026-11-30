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

        $siteName = $orgProfile->name ?? 'Konservasi Bersenyum';

        $siteDescription = trim($__env->yieldContent(
            'meta_description',
            'Konservasi Bersenyum merupakan organisasi yang menjadi ruang bertumbuh, berkarya, dan berkontribusi bagi masyarakat.'
        ));

        $currentUrl = url()->current();
    @endphp

    {{-- META --}}
    <title>@yield('title', 'Konservasi Bersenyum')</title>

    <meta name="description" content="{{ $siteDescription }}">
    <meta name="keywords" content="Konservasi Bersenyum, KOBE, Temanggung, mahasiswa, organisasi, kegiatan sosial">
    <meta name="author" content="{{ $siteName }}">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#003359">

    <link rel="canonical" href="{{ $currentUrl }}">
    <link rel="icon" href="{{ $logoUrl }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ $logoUrl }}">

    {{-- OPEN GRAPH --}}
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="@yield('title', $siteName)">
    <meta property="og:description" content="{{ $siteDescription }}">
    <meta property="og:url" content="{{ $currentUrl }}">
    <meta property="og:image" content="@yield('meta_image_url', $logoUrl)">

    {{-- TWITTER CARD --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', $siteName)">
    <meta name="twitter:description" content="{{ $siteDescription }}">
    <meta name="twitter:image" content="@yield('meta_image_url', $logoUrl)">

    @yield('meta_image')

    {{-- FONTS --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- BOOTSTRAP --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary: #003359;
            --primary-dark: #002642;
            --primary-light: #eaf1f6;

            --secondary: #FDC72F;
            --secondary-dark: #e6ae13;

            --text: #263746;
            --muted: #788795;
            --border: #e8edf1;
            --white: #ffffff;

            --font-main: 'Inter', sans-serif;
            --container-width: 1320px;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: var(--font-main);
            color: var(--text);
            background: var(--white);
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            transition: all .3s ease;
        }

        img {
            max-width: 100%;
        }

        /* =========================
           TOPBAR
        ========================= */

        .topbar {
            background: var(--primary);
            color: rgba(255,255,255,.85);
            font-size: 12px;
            padding: 11px 0;
        }

        .topbar-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .topbar-info {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 25px;
        }

        .topbar-info a,
        .topbar-info span {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: rgba(255,255,255,.85);
        }

        .topbar-info i {
            color: var(--secondary);
            font-size: 14px;
        }

        .topbar-social {
            display: flex;
            align-items: center;
            gap: 17px;
        }

        .topbar-social a {
            color: white;
            font-size: 14px;
        }

        .topbar-social a:hover {
            color: var(--secondary);
            transform: translateY(-2px);
        }

        /* =========================
           NAVBAR
        ========================= */

        .main-navbar {
            position: absolute;
            top: 40px;
            left: 0;
            width: 100%;
            z-index: 1050;
            background: transparent;
            padding: 0;
            border-bottom: 0;
            box-shadow: none;
        }

        .main-navbar .container {
            min-height: 88px;
            display: flex;
            align-items: center;
        }

        .main-navbar.navbar-overlay .brand-name,
        .main-navbar.navbar-overlay .nav-link {
            color: white;
        }

        .main-navbar.navbar-overlay .brand-caption {
            color: rgba(255, 255, 255, .72);
        }

        .main-navbar.navbar-overlay .nav-link:hover,
        .main-navbar.navbar-overlay .nav-link.active {
            color: var(--secondary);
        }

        .main-navbar.navbar-overlay .navbar-toggler {
            color: white;
            border-color: rgba(255, 255, 255, .45);
            filter: invert(1);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0;
            padding: 0;
            max-width: 300px;
        }

        .navbar-logo {
            width: 52px;
            height: 52px;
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
            font-size: 15px;
            font-weight: 800;
            letter-spacing: -.3px;
        }

        .brand-caption {
            color: var(--muted);
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-top: 4px;
        }

        .main-navbar .navbar-nav {
            align-items: center;
            gap: 3px;
        }

        .main-navbar .nav-link {
            position: relative;
            color: var(--primary);
            font-size: 13px;
            font-weight: 600;
            padding: 34px 13px !important;
            transition: .3s;
        }

        .main-navbar .nav-link::after {
            content: "";
            position: absolute;
            left: 13px;
            right: 13px;
            bottom: 23px;
            height: 2px;
            background: var(--secondary);
            transform: scaleX(0);
            transform-origin: left;
            transition: .3s;
        }

        .main-navbar .nav-link:hover,
        .main-navbar .nav-link.active {
            color: var(--secondary-dark);
        }

        .main-navbar .nav-link:hover::after,
        .main-navbar .nav-link.active::after {
            transform: scaleX(1);
        }

        .navbar-contact {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-left: 20px;
            padding: 14px 22px;
            background: var(--secondary);
            color: var(--primary-dark);
            border-radius: 6px;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
            transition: .3s;
        }

        .navbar-contact:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }

        .navbar-toggler {
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 8px 11px;
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 3px rgba(0, 51, 89, .1);
        }

        .navbar-toggler-icon {
            width: 22px;
            height: 22px;
        }

        /* =========================
           GLOBAL COMPONENTS
        ========================= */

        .btn-primary-custom {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 13px 23px;
            background: var(--secondary);
            color: var(--primary-dark);
            border: 1px solid var(--secondary);
            border-radius: 6px;
            font-size: 13px;
            font-weight: 700;
            transition: .3s;
        }

        .btn-primary-custom:hover {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        .section-title {
            color: var(--primary);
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
            padding: 80px 0 0;
        }

        .site-footer::before {
            content: "";
            position: absolute;
            top: -150px;
            right: -150px;
            width: 400px;
            height: 400px;
            border: 1px solid rgba(255,255,255,.05);
            border-radius: 50%;
            pointer-events: none;
        }

        .footer-main {
            position: relative;
            padding-bottom: 65px;
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 25px;
        }

        .footer-logo {
            width: 58px;
            height: 58px;
            object-fit: contain;
            background: white;
            border-radius: 8px;
            padding: 6px;
        }

        .footer-brand-name {
            color: white;
            font-size: 17px;
            font-weight: 800;
            margin: 0;
        }

        .footer-description {
            max-width: 380px;
            color: rgba(255,255,255,.65);
            font-size: 13px;
            line-height: 1.9;
            margin-bottom: 25px;
        }

        .footer-heading {
            position: relative;
            color: white;
            font-size: 15px;
            font-weight: 800;
            margin-bottom: 28px;
            padding-bottom: 14px;
        }

        .footer-heading::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 38px;
            height: 3px;
            background: var(--secondary);
            border-radius: 3px;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 14px;
        }

        .footer-links a {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: rgba(255,255,255,.65);
            font-size: 13px;
        }

        .footer-links a i {
            color: var(--secondary);
            font-size: 11px;
        }

        .footer-links a:hover {
            color: var(--secondary);
            padding-left: 5px;
        }

        .footer-contact-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-contact-list li {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            color: rgba(255,255,255,.68);
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 17px;
            overflow-wrap: anywhere;
        }

        .footer-contact-list i {
            color: var(--secondary);
            font-size: 16px;
            margin-top: 2px;
        }

        .footer-contact-list a {
            color: rgba(255,255,255,.68);
        }

        .footer-contact-list a:hover {
            color: var(--secondary);
        }

        .footer-social {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 25px;
        }

        .footer-social a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            color: white;
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 6px;
            font-size: 14px;
        }

        .footer-social a:hover {
            background: var(--secondary);
            border-color: var(--secondary);
            color: var(--primary-dark);
            transform: translateY(-3px);
        }

        .footer-bottom {
            position: relative;
            border-top: 1px solid rgba(255,255,255,.12);
            padding: 22px 0;
        }

        .footer-bottom p {
            color: rgba(255,255,255,.5);
            font-size: 12px;
            margin: 0;
        }

        .footer-bottom a {
            color: var(--secondary);
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 1199.98px) {
            .main-navbar .nav-link {
                padding-left: 9px !important;
                padding-right: 9px !important;
                font-size: 12px;
            }

            .navbar-contact {
                margin-left: 10px;
                padding: 12px 15px;
            }

            .navbar-brand {
                max-width: 260px;
            }
        }

        @media (max-width: 991.98px) {
            .topbar {
                display: none;
            }

            .main-navbar {
                top: 0;
            }

            .main-navbar .container {
                min-height: 75px;
                flex-wrap: wrap;
            }

            .navbar-brand {
                max-width: calc(100% - 65px);
            }

            .navbar-logo {
                width: 45px;
                height: 45px;
            }

            .main-navbar .navbar-collapse {
                flex-basis: 100%;
                padding: 10px 0 22px;
            }

            .main-navbar .navbar-nav {
                align-items: stretch;
                gap: 0;
            }

            .main-navbar .nav-link {
                padding: 13px 5px !important;
                border-bottom: 1px solid var(--border);
            }

            .main-navbar .nav-link::after {
                display: none;
            }

            .main-navbar .nav-link.active {
                color: var(--secondary-dark);
            }

            .navbar-contact {
                display: inline-flex;
                margin: 17px 0 0;
            }

            .site-footer {
                padding-top: 60px;
            }
        }

        @media (max-width: 767.98px) {
            .brand-name {
                font-size: 13px;
            }

            .brand-caption {
                font-size: 8px;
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
                min-height: 65px;
                padding-left: 15px;
                padding-right: 15px;
            }

            .navbar-logo {
                width: 38px;
                height: 38px;
            }

            .navbar-brand {
                gap: 9px;
            }

            .brand-name {
                font-size: 11px;
            }

            .brand-caption {
                font-size: 7px;
                letter-spacing: .7px;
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
                margin-top: 9px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

{{-- =========================
     TOPBAR
========================= --}}

<div class="topbar">
    <div class="container">
        <div class="topbar-content">

            <div class="topbar-info">

                @if($orgProfile?->email)
                    <a href="mailto:{{ $orgProfile->email }}">
                        <i class="bi bi-envelope"></i>
                        {{ $orgProfile->email }}
                    </a>
                @endif

                @if($orgProfile?->phone)
                    <a href="tel:{{ $orgProfile->phone }}">
                        <i class="bi bi-telephone"></i>
                        {{ $orgProfile->phone }}
                    </a>
                @endif

                @if($orgProfile?->address)
                    <span>
                        <i class="bi bi-geo-alt"></i>
                        {{ $orgProfile->address }}
                    </span>
                @endif

            </div>

            <div class="topbar-social">

                @if($orgProfile?->facebook)
                    <a href="{{ $orgProfile->facebook }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       aria-label="Facebook">
                        <i class="bi bi-facebook"></i>
                    </a>
                @endif

                @if($orgProfile?->instagram)
                    <a href="{{ $orgProfile->instagram }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       aria-label="Instagram">
                        <i class="bi bi-instagram"></i>
                    </a>
                @endif

                @if($orgProfile?->youtube)
                    <a href="{{ $orgProfile->youtube }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       aria-label="YouTube">
                        <i class="bi bi-youtube"></i>
                    </a>
                @endif

                @if($orgProfile?->tiktok)
                    <a href="{{ $orgProfile->tiktok }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       aria-label="TikTok">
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

<nav class="navbar navbar-expand-lg main-navbar {{ request()->routeIs('frontend.home') ? 'navbar-overlay' : '' }}">
    <div class="container">

        {{-- BRAND --}}

        <a class="navbar-brand" href="{{ route('frontend.home') }}">

            <img
                src="{{ $logoUrl }}"
                alt="Logo {{ $siteName }}"
                class="navbar-logo">

            <span class="brand-text">
                <span class="brand-name">
                    {{ strtoupper($siteName) }}
                </span>

                <span class="brand-caption">
                    Bersama Bergerak, Membangun Asa
                </span>
            </span>

        </a>


        {{-- MOBILE TOGGLER --}}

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


        {{-- NAVIGATION --}}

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

            </ul>


            {{-- CONTACT BUTTON --}}

            <a href="{{ route('frontend.contact') }}" class="navbar-contact">
                Hubungi Kami
                <i class="bi bi-arrow-up-right"></i>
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

            {{-- ORGANIZATION INFORMATION --}}

            <div class="col-lg-5 col-md-6">

                <div class="footer-brand">

                    <img
                        src="{{ $logoUrl }}"
                        alt="Logo {{ $siteName }}"
                        class="footer-logo">

                    <h5 class="footer-brand-name">
                        {{ $siteName }}
                    </h5>

                </div>

                <p class="footer-description">
                    {{ $orgProfile->footer_text ?? 'Ruang untuk bertumbuh, berkarya, dan memberikan kontribusi nyata bagi masyarakat.' }}
                </p>

                <div class="footer-social">

                    @if($orgProfile?->facebook)
                        <a href="{{ $orgProfile->facebook }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                    @endif

                    @if($orgProfile?->instagram)
                        <a href="{{ $orgProfile->instagram }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                    @endif

                    @if($orgProfile?->youtube)
                        <a href="{{ $orgProfile->youtube }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="YouTube">
                            <i class="bi bi-youtube"></i>
                        </a>
                    @endif

                    @if($orgProfile?->tiktok)
                        <a href="{{ $orgProfile->tiktok }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="TikTok">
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
                        <a href="{{ route('frontend.home') }}">
                            <i class="bi bi-chevron-right"></i>
                            Beranda
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('frontend.about') }}">
                            <i class="bi bi-chevron-right"></i>
                            Tentang Kami
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('frontend.programs') }}">
                            <i class="bi bi-chevron-right"></i>
                            Program
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('frontend.galleries') }}">
                            <i class="bi bi-chevron-right"></i>
                            Galeri
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('frontend.kepengurusan') }}">
                            <i class="bi bi-chevron-right"></i>
                            Kepengurusan
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('frontend.posts') }}">
                            <i class="bi bi-chevron-right"></i>
                            Berita
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('frontend.contact') }}">
                            <i class="bi bi-chevron-right"></i>
                            Kontak
                        </a>
                    </li>

                </ul>

            </div>


            {{-- CONTACT INFORMATION --}}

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
                            @if($orgProfile?->email)
                                <a href="mailto:{{ $orgProfile->email }}">
                                    {{ $orgProfile->email }}
                                </a>
                            @else
                                Email organisasi belum tersedia
                            @endif
                        </span>
                    </li>

                    <li>
                        <i class="bi bi-telephone"></i>
                        <span>
                            @if($orgProfile?->phone)
                                <a href="tel:{{ $orgProfile->phone }}">
                                    {{ $orgProfile->phone }}
                                </a>
                            @else
                                Kontak telepon belum tersedia
                            @endif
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
                        {{ $siteName }}.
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


{{-- JAVASCRIPT --}}

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>