
@extends('layouts.frontend')

@section('title', $program->title . ' | Konservasi Bersenyum')

@section('content')

<section class="page-hero">
    <div class="container page-hero-content">
        <span class="page-hero-kicker">{{ $program->programCategory?->name ?? $program->category }}</span>
        <h1>{{ $program->title }}</h1>
        <p>{{ $program->excerpt }}</p>
    </div>
</section>

<section class="content-section">

    <div class="container">

        <a href="{{ route('frontend.programs') }}" class="editorial-link">
            <i class="bi bi-arrow-left"></i> Kembali ke Program
        </a>

        <div class="row mt-4 g-5">

            <div class="col-lg-8">

                @if($program->image)
                    <img
                        src="{{ Storage::url($program->image) }}"
                        class="editorial-image mb-4"
                        alt="{{ $program->title }}">
                @endif

                <span class="badge text-bg-warning mb-3">
                    {{ $program->programCategory?->name ?? $program->category }}
                </span>

                @if($program->implementation_status)
                <span class="badge text-bg-secondary mb-3">
                    {{ ucfirst($program->implementation_status) }}
                </span>
                @endif

                <hr>

                <div class="text-secondary" style="line-height:1.9;white-space:pre-line">
                    {{ $program->description }}
                </div>

            </div>

            <div class="col-lg-4">

                <div class="editorial-panel">

                    <h2 class="editorial-heading fs-4">
                        Program Lainnya
                    </h2>

                    @forelse($relatedPrograms as $related)

                        <div class="border-bottom py-3">

                            <a
                                href="{{ route('frontend.programs.show', $related->slug) }}"
                                class="fw-bold text-decoration-none"
                                style="color: var(--primary); text-decoration:none">

                                {{ $related->title }}

                            </a>

                            <p class="small text-secondary mb-0">
                                {{ $related->category }}
                            </p>

                        </div>

                    @empty

                        <p class="text-secondary">
                            Belum ada program lainnya.
                        </p>

                    @endforelse

                </div>

            </div>

        </div>

    </div>

</section>

@endsection
