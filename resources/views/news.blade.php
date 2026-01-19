@extends('layouts.main')

@section('container')

{{-- BREADCRUMB --}}
<div class="row">
    <div class="col-12 col-md-6 col-lg-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="/" class="text-decoration-none fw-bold text-success">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="/blog" class="text-decoration-none fw-bold text-success">
                        Semua Berita
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    {{ $news->jenberita->name }}
                </li>
            </ol>
        </nav>
    </div>
</div>

{{-- IMAGE --}}
<div class="row justify-content-center mb-4">
    <div class="col-lg-12">
        @if ($news->image)
            <img src="{{ asset('storage/' . $news->image) }}"
                 alt="{{ $news->title }}"
                 class="img-fluid rounded"
                 style="width:100%; max-height:400px; object-fit:cover;">
        @else
            <img src="https://source.unsplash.com/1200x400?{{ $news->jenberita->name }}"
                 class="img-fluid rounded"
                 style="width:100%; max-height:400px; object-fit:cover;">
        @endif
    </div>
</div>

{{-- CONTENT --}}
<div class="row justify-content-center mb-5">
    <div class="col-md-8">
        <article class="blog-post">
            <h1 class="fw-bold mb-2">
                {{ $news->title }}
            </h1>

            <p class="text-muted">
                Dibuat {{ $news->created_at->diffForHumans() }}
                oleh
                <a href="/news?author={{ $news->author->username }}"
                   class="text-decoration-none text-muted fw-semibold">
                    {{ $news->author->name }}
                </a>
                ·
                <a href="/news?jenberita={{ $news->jenberita->slug }}"
                   class="btn btn-sm btn-outline-success">
                    {{ $news->jenberita->name }}
                </a>
            </p>

            <hr>

            <div class="mt-4">
                {!! $news->body !!}
            </div>
        </article>
    </div>

    {{-- SIDEBAR --}}
    <div class="col-md-4">
        <div class="position-sticky" style="top: 2rem;">
            <div class="p-4 mb-3 bg-light rounded">
                <h4 class="fst-italic">Tentang</h4>
                <p class="mb-0">
                    {{ strip_tags(\Illuminate\Support\Str::words($news->body, 15)) }}
                </p>
            </div>
        </div>
    </div>
</div>

@endsection
