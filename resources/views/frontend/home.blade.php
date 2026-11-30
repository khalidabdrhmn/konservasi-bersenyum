
@extends('layouts.frontend')

@section('title', 'Beranda | Konservasi Bersenyum')

@push('styles')
<style>
    :root {
        --kobe-blue: #102f50;
        --kobe-blue-dark: #0a2038;
        --kobe-blue-light: #eaf1f7;
        --kobe-gold: #e5b94f;
        --kobe-text: #263445;
        --kobe-muted: #718096;
    }

    body {
        color: var(--kobe-text);
    }

    /* =========================
       HERO SECTION - UNIVET INSPIRED
    ========================= */

    .kobe-hero {
        position: relative;
        min-height: 760px;
        height: calc(100vh - 76px);
        max-height: 900px;
        display: flex;
        align-items: flex-end;
        overflow: hidden;
        isolation: isolate;
        background: #062a45;
    }

    .kobe-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: -2;
        background:
            linear-gradient(
                90deg,
                rgba(2, 23, 40, .78) 0%,
                rgba(2, 23, 40, .42) 55%,
                rgba(2, 23, 40, .22) 100%
            ),
            linear-gradient(
                0deg,
                rgba(2, 23, 40, .78) 0%,
                transparent 75%
            ),
            url("{{ asset('storage/images/alun-alun.jpeg') }}")
            center/cover no-repeat;
        transform: scale(1.02);
        animation: kobeHeroZoom 18s ease-in-out infinite alternate;
        will-change: transform;
    }

    .kobe-hero::after {
        content: "KOBE";
        position: absolute;
        z-index: -1;
        top: 7%;
        left: 50%;
        transform: translateX(-50%);
        color: rgba(255, 255, 255, .13);
        font-size: clamp(9rem, 25vw, 25rem);
        font-weight: 900;
        letter-spacing: -12px;
        line-height: 1;
        white-space: nowrap;
        pointer-events: none;
    }

    .kobe-hero-content {
        position: relative;
        z-index: 2;
        max-width: 850px;
        padding: 100px 0 115px;
        color: white;
        animation: kobeHeroContentIn 1s cubic-bezier(.2, .65, .3, 1) both;
    }

    .hero-label {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        color: var(--kobe-gold);
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        margin-bottom: 22px;
    }

    .hero-label::before {
        content: "";
        width: 35px;
        height: 2px;
        background: var(--kobe-gold);
    }

    .kobe-hero h1 {
        color: white;
        font-size: clamp(3rem, 6vw, 5.5rem);
        line-height: 1.08;
        font-weight: 800;
        letter-spacing: -2px;
        margin-bottom: 25px;
        max-width: 850px;
    }

    .kobe-hero h1 span {
        color: var(--kobe-gold);
    }

    .kobe-hero p {
        color: rgba(255, 255, 255, .85);
        font-size: 16px;
        line-height: 1.9;
        max-width: 620px;
        margin-bottom: 32px;
    }

    .hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
    }

    .btn-kobe-gold,
    .btn-kobe-outline {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        padding: 15px 27px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: all .35s ease;
    }

    .btn-kobe-gold {
        background: var(--kobe-gold);
        color: var(--kobe-blue-dark);
        border: 1px solid var(--kobe-gold);
    }

    .btn-kobe-gold:hover {
        background: white;
        border-color: white;
        color: var(--kobe-blue-dark);
        transform: translateY(-4px);
    }

    .btn-kobe-outline {
        border: 1px solid rgba(255, 255, 255, .65);
        color: white;
        background: rgba(255, 255, 255, .04);
    }

    .btn-kobe-outline:hover {
        background: white;
        border-color: white;
        color: var(--kobe-blue);
        transform: translateY(-4px);
    }

    .hero-bottom-line {
        display: none;
    }

    @keyframes kobeHeroZoom {
        from { transform: scale(1.02); }
        to { transform: scale(1.09); }
    }

    @keyframes kobeHeroContentIn {
        from {
            opacity: 0;
            transform: translateY(35px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* =========================
       SECTION GLOBAL
    ========================= */

    .kobe-section {
        padding: 100px 0;
    }

    .section-eyebrow {
        color: #b68b2f;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 14px;
    }

    .section-heading {
        color: var(--kobe-blue);
        font-size: clamp(2rem, 3vw, 2.8rem);
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 18px;
    }

    .section-description {
        color: var(--kobe-muted);
        line-height: 1.9;
        max-width: 650px;
    }

    .section-heading-line {
        width: 55px;
        height: 4px;
        background: var(--kobe-gold);
        margin: 20px 0 25px;
    }

    /* =========================
       ABOUT SECTION
    ========================= */

    .about-section {
        background: #fff;
    }

    .about-image-wrapper {
        position: relative;
        padding: 0 25px 25px 0;
    }

    .about-image-wrapper::after {
        content: "";
        position: absolute;
        right: 0;
        bottom: 0;
        width: 75%;
        height: 75%;
        background: var(--kobe-blue-light);
        z-index: 0;
    }

    .about-image {
        position: relative;
        z-index: 1;
        width: 100%;
        height: 410px;
        object-fit: cover;
        border-radius: 4px;
    }

    .about-content {
        padding-left: 35px;
    }

    .about-content p {
        color: var(--kobe-muted);
        line-height: 1.95;
        margin-bottom: 25px;
    }

    .about-link {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        color: var(--kobe-blue);
        font-size: 14px;
        font-weight: 800;
        text-decoration: none;
        border-bottom: 2px solid var(--kobe-gold);
        padding-bottom: 8px;
    }

    .about-link:hover {
        color: #b68b2f;
    }

    /* =========================
       PROGRAM SECTION
    ========================= */

    .program-section {
        background: #f4f7fa;
    }

    .program-card {
        height: 100%;
        background: white;
        border: 1px solid #e7edf2;
        border-radius: 5px;
        overflow: hidden;
        transition: .35s;
    }

    .program-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(16,47,80,.12);
    }

    .program-image-wrapper {
        position: relative;
        overflow: hidden;
        height: 235px;
        background: var(--kobe-blue-light);
    }

    .program-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: .5s;
    }

    .program-card:hover img {
        transform: scale(1.06);
    }

    .program-card-content {
        padding: 27px;
    }

    .program-category {
        display: inline-block;
        color: #a57a20;
        background: #fbf5e7;
        padding: 6px 12px;
        border-radius: 3px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .7px;
        margin-bottom: 15px;
    }

    .program-card h5 {
        color: var(--kobe-blue);
        font-size: 20px;
        font-weight: 800;
        margin-bottom: 13px;
    }

    .program-card p {
        color: var(--kobe-muted);
        font-size: 14px;
        line-height: 1.8;
        margin-bottom: 20px;
    }

    .program-link {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: var(--kobe-blue);
        font-size: 13px;
        font-weight: 800;
        text-decoration: none;
    }

    .program-link:hover {
        color: #b68b2f;
    }

    .btn-kobe-blue {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 13px 25px;
        color: white;
        background: var(--kobe-blue);
        border-radius: 4px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        transition: .3s;
    }

    .btn-kobe-blue:hover {
        background: var(--kobe-gold);
        color: var(--kobe-blue-dark);
    }

    /* =========================
       GALLERY SECTION
    ========================= */

    .gallery-section {
        background: white;
    }

    .gallery-item {
        position: relative;
        display: block;
        height: 260px;
        overflow: hidden;
        border-radius: 4px;
        background: var(--kobe-blue-light);
    }

    .gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: .5s;
    }

    .gallery-item:hover img {
        transform: scale(1.08);
    }

    .gallery-overlay {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: end;
        padding: 20px;
        background: linear-gradient(
            transparent 30%,
            rgba(7,28,49,.82)
        );
        opacity: 0;
        transition: .3s;
    }

    .gallery-item:hover .gallery-overlay {
        opacity: 1;
    }

    .gallery-overlay span {
        color: white;
        font-size: 15px;
        font-weight: 700;
    }

    /* =========================
       CTA SECTION
    ========================= */

    .kobe-cta {
        position: relative;
        padding: 80px 0;
        overflow: hidden;
        background: var(--kobe-blue);
    }

    .kobe-cta::before {
        content: "";
        position: absolute;
        top: -100px;
        right: -80px;
        width: 350px;
        height: 350px;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 50%;
    }

    .kobe-cta h2 {
        color: white;
        font-size: clamp(2rem, 4vw, 2.8rem);
        font-weight: 800;
        margin-bottom: 15px;
    }

    .kobe-cta p {
        color: rgba(255,255,255,.75);
        line-height: 1.8;
        margin-bottom: 0;
    }

    /* =========================
       RESPONSIVE
    ========================= */

    @media (max-width: 991.98px) {
        .kobe-hero {
            min-height: 680px;
            height: 80vh;
        }

        .kobe-hero-content {
            padding: 80px 0 90px;
        }

        .about-content {
            padding-left: 0;
            margin-top: 35px;
        }

        .kobe-section {
            padding: 75px 0;
        }
    }

    @media (max-width: 767.98px) {
        .kobe-hero {
            min-height: 620px;
            height: 85vh;
        }

        .kobe-hero::before {
            background-position: 60% center;
        }

        .kobe-hero::after {
            top: 15%;
            font-size: 30vw;
            letter-spacing: -5px;
        }

        .kobe-hero-content {
            padding: 70px 0 75px;
        }

        .kobe-hero h1 {
            font-size: clamp(2.7rem, 10vw, 4rem);
            letter-spacing: -1px;
        }

        .kobe-hero p {
            font-size: 14px;
        }

        .hero-actions {
            flex-direction: row;
            gap: 10px;
        }

        .btn-kobe-gold,
        .btn-kobe-outline {
            padding: 13px 19px;
            font-size: 12px;
        }

        .about-image {
            height: 290px;
        }

        .program-image-wrapper {
            height: 210px;
        }

        .gallery-item {
            height: 190px;
        }

        .kobe-section {
            padding: 60px 0;
        }

        .kobe-cta {
            padding: 60px 0;
        }
    }

    /* =========================
       SMOOTH SCROLL REVEAL
    ========================= */

    [data-reveal] {
        opacity: 0;
        transform: translateY(30px);
        transition:
            opacity .8s ease,
            transform .8s cubic-bezier(.2, .65, .3, 1);
    }

    [data-reveal].is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    html {
        scroll-behavior: smooth;
    }

    @media (prefers-reduced-motion: reduce) {
        html { scroll-behavior: auto; }

        [data-reveal] {
            opacity: 1;
            transform: none;
            transition: none;
        }

        .kobe-hero::before {
            animation: none;
        }

        .program-card,
        .program-card img,
        .gallery-item img,
        .gallery-overlay,
        .btn-kobe-gold,
        .btn-kobe-outline {
            transition: none;
        }
    }
</style>
@endpush


@section('content')

{{-- =========================
     HERO SECTION
========================= --}}

<section class="kobe-hero">
    <div class="container">
        <div class="kobe-hero-content">

            <div class="hero-label">
                Konservasi Bersenyum
            </div>

            <h1>
                {{ $profile->hero_title ?? 'Bersama Bergerak, Membangun Asa' }}
            </h1>

            <p>
                {{ $profile->hero_description ?? 'Bersama membangun ruang untuk bertumbuh, berkarya, dan memberikan kontribusi nyata bagi masyarakat.' }}
            </p>

            <div class="hero-actions">
                <a href="{{ route('frontend.about') }}" class="btn-kobe-gold">
                    Mengenal KOBE
                    <i class="bi bi-arrow-up-right"></i>
                </a>

                <a href="{{ route('frontend.programs') }}" class="btn-kobe-outline">
                    Jelajahi Program
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

        </div>
    </div>
</section>


{{-- =========================
     ABOUT SECTION
========================= --}}

<section class="kobe-section about-section">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <div class="about-image-wrapper">

                    @if($profile?->hero_image)
                        <img
                            src="{{ asset('storage/'.$profile->hero_image) }}"
                            class="about-image"
                            alt="Konservasi Bersenyum">
                    @else
                        <img
                            src="{{ asset('storage/images/alun-alun.jpeg') }}"
                            class="about-image"
                            alt="Konservasi Bersenyum">
                    @endif

                </div>
            </div>

            <div class="col-lg-6">
                <div class="about-content">

                    <div class="section-eyebrow">
                        Tentang Kami
                    </div>

                    <h2 class="section-heading">
                        Ruang Bertumbuh,
                        Bergerak, dan Berdampak
                    </h2>

                    <div class="section-heading-line"></div>

                    <p>
                        {{ $profile->hero_description ?? 'Konservasi Bersenyum merupakan ruang bagi mahasiswa asal Temanggung untuk saling terhubung, berkembang, dan berkontribusi melalui berbagai kegiatan yang bermanfaat bagi masyarakat.' }}
                    </p>

                    <a href="{{ route('frontend.about') }}" class="about-link">
                        Selengkapnya Tentang Kami
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>
            </div>

        </div>
    </div>
</section>


{{-- =========================
     PROGRAM SECTION
========================= --}}

<section class="kobe-section program-section">
    <div class="container">

        <div class="row align-items-end mb-5">
            <div class="col-lg-8">

                <div class="section-eyebrow">
                    Apa yang Kami Kerjakan
                </div>

                <h2 class="section-heading">
                    Program Unggulan
                </h2>

                <p class="section-description">
                    Berbagai program dan kegiatan yang menjadi ruang
                    untuk berkolaborasi, mengembangkan potensi,
                    serta memberikan dampak positif.
                </p>

            </div>

            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="{{ route('frontend.programs') }}" class="btn-kobe-blue">
                    Semua Program
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>


        <div class="row g-4">

            @forelse($programs as $program)

                <div class="col-md-6 col-lg-4">
                    <article class="program-card">

                        <div class="program-image-wrapper">

                            @if($program->image)
                                <img
                                    src="{{ asset('storage/'.$program->image) }}"
                                    alt="{{ $program->title }}">
                            @else
                                <div class="h-100 d-flex align-items-center justify-content-center">
                                    <i class="bi bi-image fs-1 text-secondary"></i>
                                </div>
                            @endif

                        </div>

                        <div class="program-card-content">

                            <span class="program-category">
                                {{ $program->category }}
                            </span>

                            <h5>
                                {{ $program->title }}
                            </h5>

                            <p>
                                {{ $program->excerpt }}
                            </p>

                            <a
                                href="{{ route('frontend.programs.show', $program->slug) }}"
                                class="program-link">

                                Selengkapnya
                                <i class="bi bi-arrow-right"></i>

                            </a>

                        </div>
                    </article>
                </div>

            @empty

                <div class="col-12 text-center py-5">
                    <p class="text-secondary mb-0">
                        Belum ada program yang dipublikasikan.
                    </p>
                </div>

            @endforelse

        </div>

    </div>
</section>


{{-- =========================
     GALLERY SECTION
========================= --}}

<section class="kobe-section gallery-section">
    <div class="container">

        <div class="text-center mb-5">

            <div class="section-eyebrow">
                Cerita dan Perjalanan
            </div>

            <h2 class="section-heading">
                Dokumentasi Kegiatan
            </h2>

            <p class="section-description mx-auto">
                Mengabadikan setiap proses, kebersamaan,
                dan perjalanan Konservasi Bersenyum.
            </p>

        </div>


        <div class="row g-3">

            @forelse($galleries as $gallery)

                <div class="col-6 col-md-4">

                    <a
                        href="{{ route('frontend.galleries.show', $gallery->slug) }}"
                        class="gallery-item">

                        <img
                            src="{{ asset('storage/'.$gallery->image) }}"
                            alt="{{ $gallery->title }}">

                        <div class="gallery-overlay">
                            <span>
                                {{ $gallery->title }}
                            </span>
                        </div>

                    </a>

                </div>

            @empty

                <div class="col-12 text-center py-5">
                    <p class="text-secondary mb-0">
                        Belum ada dokumentasi kegiatan.
                    </p>
                </div>

            @endforelse

        </div>


        <div class="text-center mt-5">

            <a href="{{ route('frontend.galleries') }}" class="btn-kobe-blue">
                Lihat Semua Dokumentasi
                <i class="bi bi-arrow-right"></i>
            </a>

        </div>

    </div>
</section>


{{-- =========================
     KEPENGURUSAN
========================= --}}

@if(isset($members) && $members->count() > 0)
<section class="content-section" style="background: var(--kobe-blue-light);">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="section-title mb-3">Kepengurusan</h2>
                <p class="text-muted">
                    Struktur kepengurusan periode {{ $activePeriod?->name ?? 'aktif' }}.
                </p>
            </div>
        </div>
        <div class="row g-4">
            @foreach($members as $member)
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm text-center">
                    @if($member->photo)
                    <img src="{{ Storage::url($member->photo) }}" class="card-img-top" alt="{{ $member->name }}" style="height:200px;object-fit:cover;">
                    @else
                    <div class="bg-light d-flex align-items-center justify-content-center" style="height:200px;">
                        <i class="bi bi-person fs-1 text-muted"></i>
                    </div>
                    @endif
                    <div class="card-body">
                        <h6 class="fw-bold mb-1">{{ $member->name }}</h6>
                        <span class="badge bg-primary mb-2">{{ $member->position }}</span>
                        @if($member->division)
                        <p class="text-muted small mb-0">{{ $member->division->name }}</p>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif


{{-- =========================
     AGENDA
========================= --}}

@if(isset($agenda) && $agenda->count() > 0)
<section class="content-section">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="section-title mb-3">Agenda</h2>
                <p class="text-muted">Kegiatan mendatang.</p>
            </div>
        </div>
        <div class="row g-3">
            @foreach($agenda as $item)
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="fw-bold">{{ $item->title }}</h6>
                        <p class="text-muted small mb-2">{{ $item->published_at?->format('d M Y') }}</p>
                        <p class="text-muted small">{{ Str::limit($item->excerpt ?? $item->content, 100) }}</p>
                        <a href="{{ route('frontend.posts.show', $item->slug) }}" class="btn btn-primary-custom btn-sm">Detail</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif


{{-- =========================
     PENGUMUMAN
========================= --}}

@if(isset($pengumuman) && $pengumuman->count() > 0)
<section class="content-section" style="background: var(--kobe-blue-light);">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="section-title mb-3">Pengumuman</h2>
                <p class="text-muted">Informasi penting untuk publik.</p>
            </div>
        </div>
        <div class="row g-3">
            @foreach($pengumuman as $item)
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="fw-bold">{{ $item->title }}</h6>
                        <p class="text-muted small mb-2">{{ $item->published_at?->format('d M Y') }}</p>
                        <p class="text-muted small">{{ Str::limit($item->excerpt ?? $item->content, 100) }}</p>
                        <a href="{{ route('frontend.posts.show', $item->slug) }}" class="btn btn-primary-custom btn-sm">Baca</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif


{{-- =========================
     BERITA TERBARU
========================= --}}

@if(isset($posts) && $posts->count() > 0)
<section class="content-section">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="section-title mb-3">Berita & Artikel</h2>
                <p class="text-muted">Kabar dan cerita terbaru dari KOBE.</p>
            </div>
        </div>
        <div class="row g-4">
            @foreach($posts as $post)
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    @if($post->image)
                    <img src="{{ Storage::url($post->image) }}" class="card-img-top" alt="{{ $post->title }}" style="height:200px;object-fit:cover;">
                    @endif
                    <div class="card-body">
                        <h6 class="fw-bold">{{ $post->title }}</h6>
                        <p class="text-muted small mb-2">{{ $post->published_at?->format('d M Y') }}</p>
                        <p class="text-muted small">{{ Str::limit($post->excerpt ?? $post->content, 100) }}</p>
                        <a href="{{ route('frontend.posts.show', $post->slug) }}" class="btn btn-primary-custom btn-sm">Baca</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif


{{-- =========================
     CALL TO ACTION
========================= --}}

<section class="kobe-cta">
    <div class="container position-relative">

        <div class="row align-items-center g-4">

            <div class="col-lg-8">

                <h2>
                    Mari Bergerak Bersama KOBE
                </h2>

                <p>
                    Setiap langkah memiliki arti ketika dilakukan bersama.
                    Mari menjadi bagian dari perjalanan dan kontribusi
                    Konservasi Bersenyum.
                </p>

            </div>

            <div class="col-lg-4 text-lg-end">

                <a href="{{ route('frontend.contact') }}" class="btn-kobe-gold">
                    Hubungi Kami
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>

        </div>

    </div>
</section>


@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const revealElements = document.querySelectorAll(
            '.about-section, .program-section, .gallery-section, .kobe-cta, .content-section'
        );

        if (!('IntersectionObserver' in window)) {
            revealElements.forEach(element => element.classList.add('is-visible'));
            return;
        }

        revealElements.forEach(element => element.setAttribute('data-reveal', ''));

        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.10,
            rootMargin: '0px 0px -35px 0px'
        });

        revealElements.forEach(element => observer.observe(element));
    });
</script>
@endpush

@endsection
