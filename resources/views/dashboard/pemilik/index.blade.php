@extends('dashboard.layouts.main')

@section('container')
<div class="container-fluid px-4">
    <!-- Header Dashboard yang Fresh -->
    <div class="d-flex justify-content-between align-items-center py-4 mb-4">
        <div>
            <h1 class="h4 fw-bold text-primary mb-1">Halo, {{ auth()->user()->name }} 👋</h1>
            <p class="text-muted mb-0">Selamat datang kembali di Dashboard Ngekos Kuy!</p>
        </div>
        <div class="d-flex align-items-center">
            <div class="user-badge px-3 py-2 rounded-pill">
                @can('pemilik')
                <i class="fas fa-home me-2"></i> Pemilik Kos
                @endcan
                @can('admin')
                <i class="fas fa-user-shield me-2"></i> Administrator
                @endcan
            </div>
        </div>
    </div>

    <!-- Quick Stats dengan Warna Sama (Blue Theme) -->
    <div class="row mb-5">
        <!-- Berita Terbaru -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card bg-white rounded-3 p-4 border-0 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0 text-muted">Berita Terbaru</h6>
                    <div class="icon-circle" style="background: linear-gradient(135deg, #4361ee, #3a56d4);">
                        <i class="fas fa-newspaper text-white"></i>
                    </div>
                </div>
                <h2 class="fw-bold mb-3" style="color: #4361ee;">{{ $news->count() }}</h2>
                <a href="/blog" class="link-primary text-decoration-none small d-flex align-items-center">
                    Lihat semua <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>

        @can('pemilik')
        <!-- Kos Anda -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card bg-white rounded-3 p-4 border-0 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0 text-muted">Kos Anda</h6>
                    <div class="icon-circle" style="background: linear-gradient(135deg, #4361ee, #3a56d4);">
                        <i class="fas fa-home text-white"></i>
                    </div>
                </div>
                <h2 class="fw-bold mb-3" style="color: #4361ee;">0</h2>
                <a href="/dashboard/kos" class="link-primary text-decoration-none small d-flex align-items-center">
                    Kelola kos <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
        @endcan

        <!-- Favorit -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card bg-white rounded-3 p-4 border-0 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0 text-muted">Favorit</h6>
                    <div class="icon-circle" style="background: linear-gradient(135deg, #4361ee, #3a56d4);">
                        <i class="fas fa-heart text-white"></i>
                    </div>
                </div>
                <h2 class="fw-bold mb-3" style="color: #4361ee;">0</h2>
                <a href="/dashboard/favorit" class="link-primary text-decoration-none small d-flex align-items-center">
                    Lihat favorit <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>

        <!-- Pemesanan -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card bg-white rounded-3 p-4 border-0 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0 text-muted">Pemesanan</h6>
                    <div class="icon-circle" style="background: linear-gradient(135deg, #4361ee, #3a56d4);">
                        <i class="fas fa-shopping-cart text-white"></i>
                    </div>
                </div>
                <h2 class="fw-bold mb-3" style="color: #4361ee;">0</h2>
                <a href="/dashboard/pemesanan" class="link-primary text-decoration-none small d-flex align-items-center">
                    Lihat pemesanan <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Fitur Dashboard -->
    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold text-dark mb-1" style="color: #4361ee;">Navigasi Dashboard</h5>
                <p class="text-muted mb-0">Akses cepat ke semua fitur utama</p>
            </div>
            <div class="feature-tabs">
                <span class="active">Semua</span>
                @can('pemilik')
                <span>Pemilik</span>
                @endcan
                @can('admin')
                <span>Admin</span>
                @endcan
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="feature-card bg-white rounded-3 p-4 border-0 shadow-sm hover-card">
                    <div class="d-flex align-items-start mb-3">
                        <div class="feature-icon me-3" style="background: #eef2ff; color: #4361ee;">
                            <i class="fas fa-home"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">Dashboard</h6>
                            <p class="text-muted mb-0 small">Kembali ke halaman utama dashboard</p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start mb-3">
                        <div class="feature-icon me-3" style="background: #eef2ff; color: #4361ee;">
                            <i class="fas fa-heart"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">Favorit</h6>
                            <p class="text-muted mb-0 small">Simpan dan kelola kos favorit Anda</p>
                            <a href="/dashboard/favorit" class="link-primary small fw-medium d-inline-flex align-items-center mt-1">
                                Akses sekarang <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start">
                        <div class="feature-icon me-3" style="background: #eef2ff; color: #4361ee;">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">Pemesanan</h6>
                            <p class="text-muted mb-0 small">Lihat dan lanjutkan pembayaran kos yang sudah dipesan</p>
                            <a href="/dashboard/pemesanan" class="link-primary small fw-medium d-inline-flex align-items-center mt-1">
                                Akses sekarang <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="feature-card bg-white rounded-3 p-4 border-0 shadow-sm hover-card">
                    @can('pemilik')
                    <div class="d-flex align-items-start mb-3">
                        <div class="feature-icon me-3" style="background: #eef2ff; color: #4361ee;">
                            <i class="fas fa-building"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">Kelola Kos</h6>
                            <p class="text-muted mb-0 small">Input, edit, dan hapus kos Anda</p>
                            <a href="/dashboard/kos/create" class="link-primary small fw-medium d-inline-flex align-items-center mt-1">
                                Tambah kos baru <i class="fas fa-plus-circle ms-2"></i>
                            </a>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start">
                        <div class="feature-icon me-3" style="background: #eef2ff; color: #4361ee;">
                            <i class="fas fa-bell"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">Info & Notifikasi</h6>
                            <p class="text-muted mb-0 small">Notifikasi pembayaran dari penyewa</p>
                            <a href="/dashboard/info" class="link-primary small fw-medium d-inline-flex align-items-center mt-1">
                                Lihat info <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                    @endcan
                    
                    @can('admin')
                    <div class="d-flex align-items-start mb-3">
                        <div class="feature-icon me-3" style="background: #eef2ff; color: #4361ee;">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">Kelola Berita</h6>
                            <p class="text-muted mb-0 small">Kelola berita dan artikel</p>
                            <a href="/dashboard/berita" class="link-primary small fw-medium d-inline-flex align-items-center mt-1">
                                Akses sekarang <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start mb-3">
                        <div class="feature-icon me-3" style="background: #eef2ff; color: #4361ee;">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">Dashboard Admin</h6>
                            <p class="text-muted mb-0 small">Monitor semua informasi sistem</p>
                            <a href="/dashboard/semua-info" class="link-primary small fw-medium d-inline-flex align-items-center mt-1">
                                Akses sekarang <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start">
                        <div class="feature-icon me-3" style="background: #eef2ff; color: #4361ee;">
                            <i class="fas fa-users"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">Kelola User</h6>
                            <p class="text-muted mb-0 small">Kelola pengguna sistem</p>
                            <a href="/dashboard/semua-user" class="link-primary small fw-medium d-inline-flex align-items-center mt-1">
                                Akses sekarang <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                    @endcan
                </div>
            </div>
        </div>
    </div>

    <!-- Berita Terbaru Section -->
    @if($news->count())
    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold text-dark mb-1" style="color: #4361ee;">Berita Terbaru</h5>
                <p class="text-muted mb-0">Update terbaru dari Ngekos Kuy!</p>
            </div>
            <a href="/blog" class="btn-outline-primary">
                Lihat Semua <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
        
        <div class="row g-4">
            @foreach($news as $index => $new)
            <div class="col-md-6 col-lg-4">
                <div class="news-card bg-white rounded-3 overflow-hidden border-0 shadow-sm hover-card">
                    @if($new->image)
                    <div class="news-image" style="background-image: url('{{ asset('storage/' . $new->image) }}')"></div>
                    @else
                    <div class="news-image" style="background-image: url('https://source.unsplash.com/400x300?{{ $new->jenberita->name }}')"></div>
                    @endif
                    <div class="p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="news-category badge rounded-pill">
                                {{ $new->jenberita->name }}
                            </span>
                            <small class="text-muted">{{ $new->updated_at->format('d/m/Y') }}</small>
                        </div>
                        <h6 class="fw-bold text-dark mb-2">
                            <a href="/blog/{{ $new->slug }}" class="text-decoration-none text-dark hover-primary">
                                {{ \Illuminate\Support\Str::limit($new->title, 60) }}
                            </a>
                        </h6>
                        <p class="text-muted small mb-3">
                            {{ strip_tags(\Illuminate\Support\Str::words($new->body, 15, '...')) }}
                        </p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <div class="author-avatar me-2" style="background: #eef2ff; color: #4361ee;">
                                    <i class="fas fa-user"></i>
                                </div>
                                <small class="text-muted">{{ $new->author->name }}</small>
                            </div>
                            <a href="/blog/{{ $new->slug }}" class="read-more">
                                Baca <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @can('pemilik')
    <!-- Panduan Input Kos -->
    <div class="mb-4">
        <div class="guide-section rounded-3 p-4 mb-4 border-0 shadow-sm">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h5 class="fw-bold mb-2" style="color: #4361ee;">Mulai Tambahkan Kos Anda!</h5>
                    <p class="text-muted mb-0">Ikuti panduan sederhana untuk menambahkan kos baru ke platform kami.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <button class="btn-primary px-4 py-2 fw-bold">
                        <i class="fas fa-plus-circle me-2"></i>Tambah Kos
                    </button>
                </div>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="guide-card bg-white rounded-3 p-4 border-0 shadow-sm">
                    <div class="d-flex align-items-center mb-3">
                        <div class="guide-step me-3">1</div>
                        <h6 class="fw-bold text-dark mb-0">Format WhatsApp</h6>
                    </div>
                    <div class="guide-content">
                        <p class="text-muted small mb-3">Pastikan nomor WhatsApp menggunakan format internasional:</p>
                        
                        <div class="example-box p-3 rounded-2 mb-3 border">
                            <div class="d-flex align-items-center mb-2">
                                <div class="example-badge incorrect me-2">
                                    <i class="fas fa-times"></i>
                                </div>
                                <span class="small fw-medium">Salah: 082251628282</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <div class="example-badge correct me-2">
                                    <i class="fas fa-check"></i>
                                </div>
                                <span class="small fw-medium" style="color: #10B981;">Benar: +6282251628282</span>
                            </div>
                        </div>
                        
                        <div class="tip-box p-3 rounded-2 border" style="background: #eef2ff; border-color: #c7d2fe !important;">
                            <p class="mb-0 small" style="color: #4361ee;">
                                <i class="fas fa-lightbulb me-2"></i>Hilangkan angka 0 di depan, tambahkan +62
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="guide-card bg-white rounded-3 p-4 border-0 shadow-sm">
                    <div class="d-flex align-items-center mb-3">
                        <div class="guide-step me-3">2</div>
                        <h6 class="fw-bold text-dark mb-0">Lokasi Google Maps</h6>
                    </div>
                    
                    <div class="step-list">
                        <div class="step-item d-flex align-items-center mb-3">
                            <div class="step-icon me-3" style="background: #eef2ff; color: #4361ee;">
                                <i class="fas fa-search"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-medium small">Cari lokasi kos di Google Maps</p>
                            </div>
                        </div>
                        
                        <div class="step-item d-flex align-items-center mb-3">
                            <div class="step-icon me-3" style="background: #eef2ff; color: #4361ee;">
                                <i class="fas fa-share-alt"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-medium small">Klik tombol "Share" di menu</p>
                            </div>
                        </div>
                        
                        <div class="step-item d-flex align-items-center mb-3">
                            <div class="step-icon me-3" style="background: #eef2ff; color: #4361ee;">
                                <i class="fas fa-code"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-medium small">Pilih "Embed a map"</p>
                            </div>
                        </div>
                        
                        <div class="step-item d-flex align-items-center">
                            <div class="step-icon me-3" style="background: #eef2ff; color: #4361ee;">
                                <i class="fas fa-copy"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-medium small">Copy kode HTML ke form</p>
                            </div>
                        </div>
                    </div>
                    
                    <button class="btn-outline-primary w-100 mt-3" onclick="showTutorialModal()">
                        <i class="fas fa-play-circle me-2"></i>Lihat Tutorial Lengkap
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endcan
</div>

<!-- Tutorial Modal -->
<div class="modal fade" id="tutorialModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 rounded-3">
            <div class="modal-header border-bottom p-4" style="background: #f8fafc;">
                <h5 class="modal-title fw-bold text-dark">
                    <i class="fas fa-graduation-cap me-2" style="color: #4361ee;"></i>Tutorial Lengkap Input Kos
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row">
                    <div class="col-md-6">
                        <div class="tutorial-step p-3 mb-4">
                            <h6 class="fw-bold text-dark mb-3">Format Kode Maps</h6>
                            <div class="code-example mb-3">
                                <p class="small text-muted mb-2">Ambil hanya URL dari bagian:</p>
                                <div class="p-3 rounded-2" style="background: #eef2ff; border: 1px solid #c7d2fe;">
                                    <code style="color: #4361ee;">src="<span style="color: #4361ee;">https://www.google.com/maps/embed?pb=...</span>"</code>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="tutorial-step p-3 mb-4">
                            <h6 class="fw-bold text-dark mb-3">Tips & Trik</h6>
                            <ul class="small text-muted">
                                <li class="mb-2">Pastikan foto kos jelas dan terang</li>
                                <li class="mb-2">Deskripsi detail akan meningkatkan minat penyewa</li>
                                <li class="mb-2">Update harga dan fasilitas secara berkala</li>
                                <li>Gunakan foto asli kos, bukan gambar ilustrasi</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="rounded-3 p-3" style="background: #eef2ff; border: 1px solid #c7d2fe;">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-info-circle fa-2x me-3" style="color: #4361ee;"></i>
                        <p class="mb-0" style="color: #4361ee;">
                            Kos dengan informasi lengkap memiliki peluang sewa 3x lebih tinggi!
                        </p>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top p-4" style="background: #f8fafc;">
                <button type="button" class="btn-outline-primary" data-bs-dismiss="modal">Tutup</button>
                <button class="btn-primary px-4">
                    <i class="fas fa-rocket me-2"></i>Mulai Sekarang
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    /* ===== VARIABLES & BASE ===== */
    :root {
        --primary: #4361ee;
        --primary-dark: #3a56d4;
        --primary-light: #eef2ff;
        --primary-gradient: linear-gradient(135deg, #4361ee, #3a56d4);
        
        --dark: #1F2937;
        --light: #F8FAFC;
        --gray: #6B7280;
        --border: #E5E7EB;
    }
    
    body {
        background: linear-gradient(135deg, #F8FAFC 0%, #F1F5F9 100%);
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }
    
    /* ===== HEADER STYLES ===== */
    .user-badge {
        background: var(--primary-gradient);
        color: white;
        font-weight: 500;
        box-shadow: 0 4px 15px rgba(67, 97, 238, 0.15);
        transition: all 0.3s ease;
    }
    
    .user-badge:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(67, 97, 238, 0.25);
    }
    
    /* ===== TEXT COLORS ===== */
    .text-primary {
        color: var(--primary) !important;
    }
    
    /* ===== STAT CARDS - SAMA SEMUA ===== */
    .stat-card {
        transition: all 0.3s ease;
        border: 1px solid var(--border);
        position: relative;
        overflow: hidden;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        border-color: var(--primary);
        box-shadow: 0 10px 25px rgba(67, 97, 238, 0.1) !important;
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: var(--primary-gradient);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .stat-card:hover::before {
        opacity: 1;
    }
    
    .icon-circle {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }
    
    /* ===== LINK COLORS ===== */
    .link-primary {
        color: var(--primary) !important;
        transition: all 0.3s ease;
    }
    
    .link-primary:hover {
        color: var(--primary-dark) !important;
        transform: translateX(3px);
    }
    
    /* ===== FEATURE CARDS ===== */
    .feature-tabs {
        background: var(--light);
        padding: 4px;
        border-radius: 50px;
        display: inline-flex;
        gap: 4px;
        border: 1px solid var(--border);
    }
    
    .feature-tabs span {
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.3s ease;
        color: var(--gray);
    }
    
    .feature-tabs span.active {
        background: var(--primary-gradient);
        color: white;
        box-shadow: 0 2px 8px rgba(67, 97, 238, 0.2);
    }
    
    .feature-tabs span:not(.active):hover {
        color: var(--primary);
    }
    
    .feature-card {
        transition: all 0.3s ease;
        border: 1px solid var(--border);
    }
    
    .hover-card:hover {
        transform: translateY(-3px);
        border-color: var(--primary);
        box-shadow: 0 8px 25px rgba(67, 97, 238, 0.1) !important;
    }
    
    .feature-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }
    
    /* ===== NEWS CARDS ===== */
    .news-card {
        transition: all 0.3s ease;
        height: 100%;
        border: 1px solid var(--border);
    }
    
    .news-image {
        height: 200px;
        width: 100%;
        background-size: cover;
        background-position: center;
        transition: transform 0.5s ease;
    }
    
    .news-card:hover .news-image {
        transform: scale(1.05);
    }
    
    .news-category {
        background: var(--primary-gradient);
        color: white;
        padding: 4px 12px;
        font-size: 0.75rem;
        font-weight: 500;
    }
    
    .author-avatar {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
    }
    
    .read-more {
        color: var(--primary);
        text-decoration: none;
        font-weight: 500;
        font-size: 0.875rem;
        transition: all 0.3s ease;
    }
    
    .read-more:hover {
        color: var(--primary-dark);
        transform: translateX(5px);
    }
    
    .hover-primary:hover {
        color: var(--primary) !important;
    }
    
    /* ===== BUTTON STYLES ===== */
    .btn-primary {
        background: var(--primary-gradient);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 12px 24px;
        font-weight: 500;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(67, 97, 238, 0.3);
        color: white;
    }
    
    .btn-outline-primary {
        background: transparent;
        color: var(--primary);
        border: 1px solid var(--primary);
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: 500;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    
    .btn-outline-primary:hover {
        background: var(--primary-light);
        border-color: var(--primary-dark);
        color: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(67, 97, 238, 0.1);
    }
    
    /* ===== GUIDE SECTION ===== */
    .guide-section {
        background: white;
        border: 1px solid var(--border);
    }
    
    .guide-card {
        transition: all 0.3s ease;
    }
    
    .guide-step {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--primary-gradient);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 1.25rem;
    }
    
    .example-box {
        background: white;
        border: 1px solid var(--border);
    }
    
    .example-badge {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
    }
    
    .example-badge.incorrect {
        background: #fee2e2;
        color: #dc2626;
    }
    
    .example-badge.correct {
        background: #d1fae5;
        color: #10b981;
    }
    
    .step-list {
        padding-left: 0;
    }
    
    .step-item {
        padding: 8px 0;
    }
    
    .step-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.875rem;
        flex-shrink: 0;
    }
    
    /* ===== MODAL STYLES ===== */
    .modal-content {
        border: none;
        box-shadow: 0 20px 40px rgba(67, 97, 238, 0.1);
    }
    
    .code-example code {
        font-size: 0.875rem;
        font-family: 'Courier New', monospace;
    }
    
    /* ===== UTILITY CLASSES ===== */
    .rounded-3 {
        border-radius: 16px !important;
    }
    
    .rounded-2 {
        border-radius: 12px !important;
    }
    
    .shadow-sm {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05) !important;
    }
    
    .border {
        border-color: var(--border) !important;
    }
    
    /* ===== ANIMATIONS ===== */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .stat-card, .feature-card, .news-card {
        animation: fadeIn 0.5s ease-out;
    }
    
    /* ===== RESPONSIVE ADJUSTMENTS ===== */
    @media (max-width: 768px) {
        .feature-tabs {
            margin-top: 1rem;
            width: 100%;
            justify-content: center;
        }
        
        .guide-section .row {
            text-align: center;
        }
        
        .guide-section .btn-primary {
            margin-top: 1rem;
        }
        
        .d-flex.justify-content-between {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }
        
        .d-flex.justify-content-between .btn-outline-primary {
            align-self: flex-start;
        }
    }
</style>

<script>
function showTutorialModal() {
    var modal = new bootstrap.Modal(document.getElementById('tutorialModal'));
    modal.show();
}

// Add hover effects dynamically
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.hover-card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-3px)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
    
    // Add click handler for guide button
    const guideBtn = document.querySelector('.guide-section .btn-primary');
    if (guideBtn) {
        guideBtn.addEventListener('click', function(e) {
            e.preventDefault();
            window.location.href = '/dashboard/kos/create';
        });
    }
    
    // Add click handler for modal button
    const modalBtn = document.querySelector('#tutorialModal .btn-primary');
    if (modalBtn) {
        modalBtn.addEventListener('click', function() {
            window.location.href = '/dashboard/kos/create';
        });
    }
});
</script>

<!-- Bootstrap Modal JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Font Awesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<!-- Optional: Inter Font -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
@endsection