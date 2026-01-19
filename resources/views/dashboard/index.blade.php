@extends('dashboard.layouts.main')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endpush

@section('container')

<!-- HEADER -->
<div class="dashboard-header mb-5">
    <h2 class="fw-bold mb-1">
        Selamat Datang, {{ auth()->user()->name }}
    </h2>
    <p class="text-muted mb-0">
        Kelola fitur dan berita aplikasi dengan mudah dan cepat
    </p>
</div>

<!-- FITUR ADMIN -->
<section class="mb-5">
    <h4 class="section-title mb-4">Fitur Admin</h4>

    <div class="row g-4">
        <!-- BERITA -->
        <div class="col-md-4">
            <div class="admin-card shadow-sm h-100 d-flex flex-column align-items-center text-center">
                <div class="icon-img mb-3">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSo8xBzaVwsB9h6eWk1qnct13XdR6DuKw471A&s" alt="Berita">
                </div>

                <h5 class="fw-bold">Berita</h5>
                <p class="text-muted small">
                    Tambah, edit, hapus, dan kelola berita.
                </p>

                <a href="/dashboard/news" class="btn btn-primary btn-sm mt-auto">
                    Kelola
                </a>
            </div>
        </div>

        <!-- INFO -->
        <div class="col-md-4">
            <div class="admin-card shadow-sm h-100 d-flex flex-column align-items-center text-center">
                <div class="icon-img mb-3">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR_zIEPx1CBY2aXdYWQ85if4pA51qWMPlqLHw&s" alt="Info">
                </div>

                <h5 class="fw-bold">Info</h5>
                <p class="text-muted small">
                    Lihat informasi dari pemilik kos atau sistem.
                </p>

                <a href="/dashboard/infos" class="btn btn-primary btn-sm mt-auto">
                    Lihat
                </a>
            </div>
        </div>

        <!-- USER -->
        <div class="col-md-4">
            <div class="admin-card shadow-sm h-100 d-flex flex-column align-items-center text-center">
                <div class="icon-img mb-3">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSoWNc68kC7-AoW3vh8WFp51JYfqMbyzDIIMg&s" alt="User">
                </div>

                <h5 class="fw-bold">User</h5>
                <p class="text-muted small">
                    Kelola seluruh data user aplikasi.
                </p>

                <a href="/dashboard/infouser" class="btn btn-warning btn-sm text-white mt-auto">
                    Kelola
                </a>
            </div>
        </div>
    </div>
</section>

<!-- BERITA TERBARU -->
<section>
    <h4 class="section-title mb-4">Berita Terbaru</h4>

    @if ($news->count())
        <div class="row g-4">
            @foreach ($news as $item)
                <div class="col-md-6 col-lg-4">
                    <div class="news-card shadow-sm h-100 d-flex flex-column">

                        <div class="news-img">
                            <img
                                src="{{ $item->image
                                    ? asset('storage/' . $item->image)
                                    : asset('images/kuliner.png') }}"
                                alt="{{ $item->title }}"
                                class="img-fluid">
                        </div>

                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <span class="badge bg-primary mb-2 w-fit">
                                {{ $item->jenberita->name }}
                            </span>

                            <h6 class="fw-bold">
                                {{ $item->title }}
                            </h6>

                            <p class="text-muted small flex-grow-1">
                                {{ Str::words(strip_tags($item->body), 15) }}
                            </p>

                            <a href="/blog/{{ $item->slug }}"
                               class="btn btn-outline-primary btn-sm mt-auto">
                                Detail
                            </a>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-muted">Belum ada berita.</p>
    @endif
</section>

@endsection
