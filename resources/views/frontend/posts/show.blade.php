@extends('layouts.frontend')

@section('title', $post->title.' | Konservasi Bersenyum')
@section('meta_description', $post->excerpt ?: $post->title)

@section('content')
<section class="page-hero">
    <div class="container page-hero-content">
        <span class="page-hero-kicker">{{ $post->published_at->translatedFormat('d F Y') }}</span>
        <h1>{{ $post->title }}</h1>
        @if($post->excerpt)
            <p>{{ $post->excerpt }}</p>
        @endif
    </div>
</section>

<article class="content-section">
    <div class="container" style="max-width: 850px;">
        <a href="{{ route('frontend.posts') }}" class="editorial-link"><i class="bi bi-arrow-left"></i> Kembali ke berita</a>
        @if ($post->tags->count() > 0)
            <div class="my-4">
                @foreach ($post->tags as $tag)
                    <span class="badge text-bg-light me-1 editorial-meta">{{ $tag->name }}</span>
                @endforeach
            </div>
        @endif
        @if ($post->image)
            <img class="editorial-image my-4" src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}">
        @endif
        <div class="lh-lg text-secondary">{!! nl2br(e(strip_tags($post->content))) !!}</div>
    </div>
</article>
@endsection
