
@extends('layouts.frontend')

@section('title', $gallery->title . ' | Galeri')

@section('content')

<section class="page-hero">
    <div class="container page-hero-content">
        <span class="page-hero-kicker">
            {{ $gallery->event_date
                ? \Carbon\Carbon::parse($gallery->event_date)->format('d F Y')
                : 'Dokumentasi Kegiatan' }}
        </span>
        <h1>{{ $gallery->title }}</h1>
    </div>
</section>

<section class="content-section">

    <div class="container">

        <a href="{{ route('frontend.galleries') }}" class="editorial-link">
            <i class="bi bi-arrow-left"></i> Kembali ke Galeri
        </a>

        <div class="row justify-content-center mt-4">

            <div class="col-lg-9">

                @if($gallery->items->count() > 0)
                <div class="row g-3">
                    @foreach($gallery->items as $item)
                    <div class="col-md-6">
                        <figure class="mb-0">
                            @if($item->media_type === 'image')
                            <img src="{{ Storage::url($item->file_path) }}"
                                 class="editorial-image"
                                 alt="{{ $item->alt_text ?? $gallery->title }}">
                            @elseif($item->media_type === 'video')
                            <video class="w-100" controls>
                                <source src="{{ Storage::url($item->file_path) }}">
                            </video>
                            @else
                            <a href="{{ Storage::url($item->file_path) }}"
                               class="btn btn-primary-custom" target="_blank" rel="noopener noreferrer">
                                <i class="bi bi-file-earmark"></i> Unduh Dokumen
                            </a>
                            @endif
                            @if($item->caption)
                            <figcaption class="text-muted small mt-2">{{ $item->caption }}</figcaption>
                            @endif
                        </figure>
                    </div>
                    @endforeach
                </div>
                @else
                <img
                    src="{{ $gallery->image ? Storage::url($gallery->image) : asset('storage/images/placeholder.png') }}"
                    class="editorial-image"
                    alt="{{ $gallery->title }}">
                @endif

                <div class="mt-4 text-secondary"
                     style="line-height:1.9;white-space:pre-line">

                    {{ $gallery->description }}

                </div>

            </div>

        </div>

    </div>

</section>

@endsection
