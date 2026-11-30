
@extends('layouts.frontend')

@section('title', 'Program | Konservasi Bersenyum')

@section('content')

<section class="page-hero">
    <div class="container page-hero-content">
        <span class="page-hero-kicker">Program &amp; Kegiatan</span>
        <h1>Ruang untuk bergerak dan bertumbuh.</h1>
        <p>Berbagai inisiatif yang membuka ruang kolaborasi dan memberi dampak positif bagi masyarakat.</p>
    </div>
</section>

<section class="content-section">

    <div class="container">
        <div class="row g-4">

            @forelse($programs as $program)

                <div class="col-md-6 col-lg-4">

                    <div class="program-card">

                        @if($program->image)
                            <img
                                src="{{ asset('storage/'.$program->image) }}"
                                alt="{{ $program->title }}">
                        @endif

                        <div class="p-4">

                            <span class="badge text-bg-warning mb-2">
                                {{ $program->category }}
                            </span>

                            <h5 class="editorial-heading fs-4">
                                {{ $program->title }}
                            </h5>

                            <p class="text-secondary">
                                {{ $program->excerpt }}
                            </p>

                            <a href="{{ route('frontend.programs.show', $program->slug) }}"
                               class="btn btn-primary-custom btn-sm">

                                Lihat Detail

                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12 text-center py-5">
                    <i class="bi bi-inbox display-3 text-secondary"></i>
                    <p class="mt-3">Belum ada program yang dipublikasikan.</p>
                </div>

            @endforelse

        </div>

        <div class="mt-5">
            {{ $programs->links('pagination::bootstrap-5') }}
        </div>

    </div>

</section>

@endsection
