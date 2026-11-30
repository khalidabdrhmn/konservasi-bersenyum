@extends('layouts.frontend')

@section('title', 'Berita | Konservasi Bersenyum')
@section('meta_description', 'Berita dan artikel terbaru dari Konservasi Bersenyum.')

@section('content')
<section class="page-hero">
    <div class="container page-hero-content">
        <span class="page-hero-kicker">Kabar dari KOBE</span>
        <h1>Cerita, gagasan, dan kabar terbaru.</h1>
        <p>Ikuti perkembangan kegiatan dan cerita terbaru dari Konservasi Bersenyum.</p>
    </div>
</section>

<section class="content-section">
    <div class="container">
        <div class="row g-4">
            @forelse ($posts as $post)
                <div class="col-md-6 col-lg-4">
                    <article class="editorial-card">
                        @if ($post->image)
                            <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}" loading="lazy">
                        @endif
                        <div class="editorial-card-body">
                            <small class="editorial-meta">{{ $post->published_at->translatedFormat('d F Y') }}</small>
                            <h2 class="h5 editorial-heading mt-2">{{ $post->title }}</h2>
                            <p class="text-secondary">{{ $post->excerpt }}</p>
                            <a class="editorial-link" href="{{ route('frontend.posts.show', $post->slug) }}">Baca selengkapnya <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </article>
                </div>
            @empty
                <p class="text-center text-secondary">Belum ada berita yang dipublikasikan.</p>
            @endforelse
        </div>
        <div class="mt-5 d-flex justify-content-center">{{ $posts->links() }}</div>
    </div>
</section>
@endsection
