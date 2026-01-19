<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NgeKos Kuy - Cari Kos Impianmu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        :root {
            --blue: #2196F3;
            --light-blue: #E3F2FD;
            --green: #00AA5B;
            --text: #2c3e50;
        }
        body { font-family: 'Poppins', sans-serif; background: var(--light-blue); color: var(--text); }
        .navbar { background: var(--blue) !important; padding: 1rem 0; }
        .nav-link, .navbar-brand { color: white !important; font-weight: 600; }

        /* Hero */
        #hero {
            background: linear-gradient(135deg, #E3F2FD 0%, #ffffff 90%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .hero-title {
            font-size: 3.2rem;
            font-weight: 700;
            color: #1565C0;
            line-height: 1.2;
        }
        .search-box {
            background: white;
            border-radius: 50px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .search-input {
            height: 70px;
            border: none;
            font-size: 1.2rem;
            padding-left: 30px;
        }
        .btn-cari {
            background: var(--blue);
            color: white;
            border-radius: 50px;
            padding: 0 50px;
            font-weight: 600;
            height: 70px;
        }

        .service-card { background: white; border-radius: 20px; padding: 2rem; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.08); transition: 0.3s; }
        .service-card:hover { transform: translateY(-10px); }

        .promo-scroll { display: flex; overflow-x: auto; gap: 20px; padding: 20px 0; scrollbar-width: none; }
        .promo-scroll::-webkit-scrollbar { display: none; }

        /* Area Populer */
        .area-card {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            height: 220px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }
        .area-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(0deg, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.3) 50%, transparent 100%);
            display: flex;
            align-items: end;
            padding: 20px;
            color: white;
            font-weight: 700;
            font-size: 1.4rem;
        }
        .area-card img { transition: transform 0.5s ease; }
        .area-card:hover img { transform: scale(1.12); }

        /* Footer */
        footer {
            background: #0d47a1;
            color: white;
            padding: 60px 0 30px;
        }
        footer a { color: rgba(255,255,255,0.8); text-decoration: none; }
        footer a:hover { color: white; text-decoration: underline; }
        footer h5 { font-weight: 700; margin-bottom: 20px; }
        footer .social-icons a {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            transition: 0.3s;
        }
        footer .social-icons a:hover { background: var(--green); }

        #notifPopup {
            position: fixed;
            top: 100px;
            left: 50%;
            transform: translateX(-50%);
            width: 380px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.25);
            padding: 25px;
            z-index: 9999;
            display: none;
        }
        .notif-btn { background: var(--green); color: white; border-radius: 30px; padding: 12px 30px; border: none; font-weight: 600; }
        .notif-later { background: #f0f0f0; color: #666; border-radius: 30px; padding: 10px 25px; border: none; }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="/">NgeKos Kuy</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item mx-3"><a class="nav-link" href="#hero">Beranda</a></li>
                <li class="nav-item mx-3"><a class="nav-link" href="#layanan">Layanan</a></li>
                <li class="nav-item mx-3"><a class="nav-link" href="#promo">Promo</a></li>
                <li class="nav-item mx-3"><a class="nav-link" href="/posts">Cari Kos</a></li>
            </ul>
            @auth
                <div class="dropdown">
                    <a class="text-white fw-bold dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        Hi, {{ auth()->user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="/dashboard">Dashboard</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="/logout" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <div class="d-flex gap-3 align-items-center">
                    <a href="/login" class="btn btn-outline-light fw-bold px-4 rounded-pill">Masuk</a>
                    <a href="/register" class="btn btn-success fw-bold px-4 rounded-pill">Daftar</a>
                </div>
            @endauth
        </div>
    </div>
</nav>

    <!-- HERO -->
    <section id="hero" class="pt-5">
        <div class="container">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-6">
                    <h1 class="hero-title mb-4">Membantu Temukan Kos Impian.</h1>
                    <p class="lead text-muted mb-5">
                        Hadir untuk temukan kos terbaik untukmu, untuk disewa dengan sumber terpercaya.
                    </p>
                    <div class="search-box d-flex">
                        <input type="text" class="form-control search-input" placeholder="Temukan Kos">
                        <button class="btn btn-cari">Cari</button>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="https://assets.promediateknologi.id/crop/0x0:0x0/0x0/webp/photo/p3/144/2024/10/07/Bisnis-Kos-kosan-3568971675.png" 
                         class="img-fluid rounded-4 shadow-lg" alt="Cari Kos Impian" style="max-height: 550px;">
                </div>
            </div>
        </div>
    </section>

    <!-- LAYANAN KAMI -->
    <section id="layanan" class="py-5 bg-white">
        <div class="container">
            <h2 class="text-center fw-bold mb-5">Layanan Kami</h2>
            <div class="row g-4 justify-content-center">
                <div class="col-md-4">
                    <div class="service-card">
                        <div class="service-icon mx-auto mb-3">
                            <img src="https://img.icons8.com/color/80/add-property.png" alt="">
                        </div>
                        <h5>Daftarkan Kos Anda</h5>
                        <p>Pasang iklan kos Anda dengan mudah dan cepat</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="service-card">
                        <div class="service-icon mx-auto mb-3">
                            <img src="https://img.icons8.com/color/80/search-property.png" alt="">
                        </div>
                        <h5>Kos Terbaru</h5>
                        <p>Temukan kos terbaru dengan fasilitas lengkap</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="service-card">
                        <div class="service-icon mx-auto mb-3">
                            <img src="https://img.icons8.com/color/80/key.png" alt="">
                        </div>
                        <h5>Sewa Kos</h5>
                        <p>Proses sewa aman, cepat dan terpercaya</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- DATA KOS -->
    @php
        $rekomKos = [
            [
                'tipe' => 'Putri',
                'sisa' => 2,
                'nama' => 'Kost Kangaroom Premium',
                'kec' => 'Kecamatan Grogol Petamburan',
                'fas' => 'K. Mandi Dalam • WiFi • AC • Kloset Duduk • Kasur',
                'harga' => 3150000,
                'rating' => null,
                'image' => 'https://i.ytimg.com/vi/pCXdnypLd08/maxresdefault.jpg'
            ],
            [
                'tipe' => 'Campur',
                'sisa' => 2,
                'nama' => 'Kost Hayam Wuruk Suites Co Living Tipe A',
                'kec' => 'Kecamatan Taman Sari',
                'fas' => 'K. Mandi Dalam • WiFi • AC • Kloset Duduk • Kasur',
                'harga' => 3050000,
                'rating' => null,
                'image' => 'https://cms.semenmerahputih.com/storage/4946/conversions/desain-kamar-kos-converted.jpg'
            ],
            [
                'tipe' => 'Campur',
                'sisa' => 1,
                'nama' => 'Kost Tomang Amber Residence Royal',
                'kec' => 'Kecamatan Grogol Petamburan',
                'fas' => 'K. Mandi Dalam • WiFi • AC • Kloset Duduk • Kasur',
                'harga' => 2100000,
                'rating' => null,
                'image' => 'https://media.coveliving.io/74574/conversions/Cove-Urban-Loft_Suite-Mezzanine-Terrace-(1)-small.jpg'
            ],
            [
                'tipe' => 'Campur',
                'sisa' => 3,
                'nama' => 'Kost Wimala Suites Co Living Tipe Royal Premium',
                'kec' => 'Kecamatan Taman Sari',
                'fas' => 'K. Mandi Dalam • WiFi • AC • Kloset Duduk • Kasur',
                'harga' => 3100000,
                'rating' => 4.9,
                'image' => 'https://images.squarespace-cdn.com/content/v1/5af1298bfcf7fd60f31f66bd/1724920417777-M30O8Z2TGKFY4EPTS15P/Foto+1.2+-+Desain+interior+yang+stylish+dan+aesthetic+dengan+konsep+modern+kontemporer+menjadi+salah+salah+satu+daya+tarik+hunian+Cove..jpg'
            ],
            [
                'tipe' => 'Putra',
                'sisa' => 4,
                'nama' => 'Kost Elite near UI Depok',
                'kec' => 'Kecamatan Beji',
                'fas' => 'WiFi 100Mbps • AC • K. Mandi Dalam • Laundry',
                'harga' => 2500000,
                'rating' => 4.8,
                'image' => 'https://collegelifemadeeasy.com/wp-content/uploads/2021/12/dorm-room-ideas-for-boys-1.jpg'
            ],
            [
                'tipe' => 'Campur',
                'sisa' => 1,
                'nama' => 'Green Kos Exclusive Sudirman',
                'kec' => 'Kecamatan Tanah Abang',
                'fas' => 'Full Furnished • CCTV • Rooftop',
                'harga' => 4200000,
                'rating' => 5.0,
                'image' => 'https://d2xjmi1k71iy2m.cloudfront.net/dairyfarm/id/pageImages/page__en_us_1740637301923__0.jpeg'
            ],
        ];

        $badgeClasses = [
            'Putri'  => 'bg-pink text-white',
            'Putra'  => 'bg-primary text-white',
            'Campur' => 'bg-warning text-dark',
        ];
    @endphp

   <!-- SECTION PROMO – SUPER MENARIK DENGAN CAROUSEL GAMBAR BACKGROUND + SLIDE CARD -->
<section id="promo" class="py-5">
    <!-- BAGIAN BANNER PROMO DENGAN CAROUSEL BACKGROUND GAMBAR -->
    <div id="promoBannerCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
        <!-- Indikator Dot Bawah -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#promoBannerCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#promoBannerCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#promoBannerCarousel" data-bs-slide-to="2"></button>
            <button type="button" data-bs-target="#promoBannerCarousel" data-bs-slide-to="3"></button>
            <button type="button" data-bs-target="#promoBannerCarousel" data-bs-slide-to="4"></button>
            <button type="button" data-bs-target="#promoBannerCarousel" data-bs-slide-to="5"></button>
        </div>

        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active position-relative text-white text-center" style="min-height: 70vh;">
                <img src="https://enjoythewood.com/cdn/shop/articles/main_1.png?v=1676303873&width=2048" class="d-block w-100 h-100" style="object-fit: cover; filter: brightness(0.6); position: absolute; top: 0; left: 0; z-index: -2;">
                <div class="position-absolute top-0 start-0 w-100 h-100 bg-black opacity-50" style="z-index: -1;"></div>
                <div class="carousel-caption d-flex flex-column justify-content-center h-100">
                    <h2 class="display-3 fw-bold mb-4">Diskon hingga 500rb untuk sewa bulan pertama</h2>
                    <div class="bg-white text-dark d-inline-block px-5 py-4 rounded-pill shadow-lg fs-3 fw-bold mb-5" id="countdown-timer">
                        Berakhir dalam: 23 Hari 05 : 30 : 56
                    </div>
                    <a href="/posts?promo=1" class="btn btn-warning btn-lg px-5 py-4 rounded-pill fw-bold fs-4 shadow-lg mx-auto">
                        Ambil Promo Sekarang!
                    </a>
                </div>
            </div>

            <!-- Slide 2-6 (gambar berbeda & menarik) -->
            <div class="carousel-item position-relative text-white text-center" style="min-height: 70vh;">
                <img src="https://www.oppeinhome.com/upload/images/ueditor/20230922/exceptional-bedroom-concepts-create-your-ultimate-sanctuary-6-1.webp" class="d-block w-100 h-100" style="object-fit: cover; filter: brightness(0.6); position: absolute; top: 0; left: 0; z-index: -2;">
                <div class="position-absolute top-0 start-0 w-100 h-100 bg-black opacity-50" style="z-index: -1;"></div>
                <div class="carousel-caption d-flex flex-column justify-content-center h-100">
                    <h2 class="display-3 fw-bold mb-4">Kos Premium Diskon Gila-Gilaan!</h2>
                    <p class="fs-3 mb-5">Fasilitas lengkap + interior aesthetic</p>
                    <a href="/posts?promo=1" class="btn btn-warning btn-lg px-5 py-4 rounded-pill fw-bold fs-4 shadow-lg mx-auto">
                        Ambil Promo Sekarang!
                    </a>
                </div>
            </div>

            <div class="carousel-item position-relative text-white text-center" style="min-height: 70vh;">
                <img src="https://media.istockphoto.com/id/1224168010/photo/elegant-bedroom-interior-at-cozy-house-with-ethnic-decor.jpg?s=612x612&w=0&k=20&c=zPccBsMhU_UOIgjHUTXmhxPnAdJRME6rgQ0OUjRuHlk=" class="d-block w-100 h-100" style="object-fit: cover; filter: brightness(0.6); position: absolute; top: 0; left: 0; z-index: -2;">
                <div class="position-absolute top-0 start-0 w-100 h-100 bg-black opacity-50" style="z-index: -1;"></div>
                <div class="carousel-caption d-flex flex-column justify-content-center h-100">
                    <h2 class="display-3 fw-bold mb-4">Kos Aesthetic & Nyaman</h2>
                    <p class="fs-3 mb-5">Natural light + tanaman hijau</p>
                    <a href="/posts?promo=1" class="btn btn-warning btn-lg px-5 py-4 rounded-pill fw-bold fs-4 shadow-lg mx-auto">
                        Ambil Promo Sekarang!
                    </a>
                </div>
            </div>

            <div class="carousel-item position-relative text-white text-center" style="min-height: 70vh;">
                <img src="https://www.shutterstock.com/image-photo/cozy-light-bedroom-scandinavian-style-260nw-2565976273.jpg" class="d-block w-100 h-100" style="object-fit: cover; filter: brightness(0.6); position: absolute; top: 0; left: 0; z-index: -2;">
                <div class="position-absolute top-0 start-0 w-100 h-100 bg-black opacity-50" style="z-index: -1;"></div>
                <div class="carousel-caption d-flex flex-column justify-content-center h-100">
                    <h2 class="display-3 fw-bold mb-4">Scandinavian Style Kos</h2>
                    <p class="fs-3 mb-5">Clean, bright, & cozy</p>
                    <a href="/posts?promo=1" class="btn btn-warning btn-lg px-5 py-4 rounded-pill fw-bold fs-4 shadow-lg mx-auto">
                        Ambil Promo Sekarang!
                    </a>
                </div>
            </div>

            <div class="carousel-item position-relative text-white text-center" style="min-height: 70vh;">
                <img src="https://lookaside.instagram.com/seo/google_widget/crawler/?media_id=3651885797319443925" class="d-block w-100 h-100" style="object-fit: cover; filter: brightness(0.6); position: absolute; top: 0; left: 0; z-index: -2;">
                <div class="position-absolute top-0 start-0 w-100 h-100 bg-black opacity-50" style="z-index: -1;"></div>
                <div class="carousel-caption d-flex flex-column justify-content-center h-100">
                    <h2 class="display-3 fw-bold mb-4">Japandi Minimalist Room</h2>
                    <p class="fs-3 mb-5">Calm & warm vibes</p>
                    <a href="/posts?promo=1" class="btn btn-warning btn-lg px-5 py-4 rounded-pill fw-bold fs-4 shadow-lg mx-auto">
                        Ambil Promo Sekarang!
                    </a>
                </div>
            </div>

            <div class="carousel-item position-relative text-white text-center" style="min-height: 70vh;">
                <img src="https://jumanji.livspace-cdn.com/magazine/wp-content/uploads/sites/2/2024/06/19114305/boho-room-ideas-with-symmetric-design.jpg" class="d-block w-100 h-100" style="object-fit: cover; filter: brightness(0.6); position: absolute; top: 0; left: 0; z-index: -2;">
                <div class="position-absolute top-0 start-0 w-100 h-100 bg-black opacity-50" style="z-index: -1;"></div>
                <div class="carousel-caption d-flex flex-column justify-content-center h-100">
                    <h2 class="display-3 fw-bold mb-4">Boho Chic Kos</h2>
                    <p class="fs-3 mb-5">Unique & artistic</p>
                    <a href="/posts?promo=1" class="btn btn-warning btn-lg px-5 py-4 rounded-pill fw-bold fs-4 shadow-lg mx-auto">
                        Ambil Promo Sekarang!
                    </a>
                </div>
            </div>
        </div>

        <!-- Panah Kiri Kanan BESAR -->
        <button class="carousel-control-prev" type="button" data-bs-target="#promoBannerCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" style="width: 70px; height: 70px; background-color: rgba(255,255,255,0.7); border-radius: 50%;"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#promoBannerCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" style="width: 70px; height: 70px; background-color: rgba(255,255,255,0.7); border-radius: 50%;"></span>
        </button>
    </div>

    <!-- BAGIAN CARD KOS PROMO (BACKGROUND PUTIH + CAROUSEL SLIDE) -->
    <div class="container py-5 bg-white">
        <h3 class="text-center mb-5 fw-bold fs-2 text-dark">Kos yang Lagi Promo</h3>

        <div id="kosPromoCarousel" class="carousel slide" data-bs-ride="false">
            <div class="carousel-inner">
                @php $chunks = array_chunk($rekomKos, 3); @endphp
                @foreach($chunks as $index => $chunk)
                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                        <div class="row g-4 justify-content-center">
                            @foreach($chunk as $kos)
                                <div class="col-12 col-md-6 col-lg-4">
                                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden h-100">
                                        <div class="position-relative">
                                            <img src="{{ $kos['image'] }}" class="card-img-top" style="height: 250px; object-fit: cover;">
                                            <span class="position-absolute top-0 start-0 m-3 badge bg-danger fs-6 px-3 py-2 rounded-pill">PROMO!</span>
                                        </div>
                                        <div class="card-body p-4">
                                            <h5 class="card-title fw-bold">{{ $kos['nama'] }}</h5>
                                            <p class="card-text small text-muted">{{ $kos['kec'] }}</p>
                                            <del class="text-muted">Rp{{ number_format($kos['harga'] + 500000, 0, ',', '.') }}</del>
                                            <h4 class="text-danger fw-bold">Rp{{ number_format($kos['harga'], 0, ',', '.') }}/bulan</h4>
                                            <small class="text-success fw-bold d-block mt-2">Diskon hanya bulan pertama!</small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#kosPromoCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" style="background-color: rgba(0,0,0,0.6); width:50px; height:50px; border-radius:50%;"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#kosPromoCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" style="background-color: rgba(0,0,0,0.6); width:50px; height:50px; border-radius:50%;"></span>
            </button>

            <div class="carousel-indicators mt-4">
                @foreach($chunks as $index => $chunk)
                    <button type="button" data-bs-target="#kosPromoCarousel" data-bs-slide-to="{{ $index }}" class="{{ $index === 0 ? 'active' : '' }}" style="width:12px; height:12px; border-radius:50%; background:#00AA5B;"></button>
                @endforeach
            </div>
        </div>
    </div>
</section>

        <!-- BAGIAN CARD KOS PROMO (BACKGROUND PUTIH TERPISAH) -->
        <div class="container py-5 bg-white">
            <h3 class="text-center mb-5 fw-bold fs-2 text-dark">Kos yang Lagi Promo</h3>

            <div class="d-flex overflow-x-auto gap-4 pb-4 promo-scroll">
                @foreach($rekomKos as $kos)
                    <div class="flex-shrink-0" style="width: 320px;">
                        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                            <div class="position-relative">
                                <img src="{{ $kos['image'] }}" class="w-100" style="height: 220px; object-fit: cover;">
                                <span class="position-absolute top-0 start-0 m-3 badge bg-danger fs-6 px-3 py-2 rounded-pill">PROMO!</span>
                            </div>
                            <div class="p-4">
                                <h5 class="fw-bold">{{ $kos['nama'] }}</h5>
                                <p class="small text-muted">{{ $kos['kec'] }}</p>
                                <del class="text-muted">Rp{{ number_format($kos['harga'] + 500000, 0, ',', '.') }}</del>
                                <h4 class="text-danger fw-bold">Rp{{ number_format($kos['harga'], 0, ',', '.') }}/bulan</h4>
                                <small class="text-success fw-bold">Diskon hanya bulan pertama!</small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- REKOMENDASI KOS DI JAKARTA -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row align-items-center mb-4">
                <div class="col-lg-6">
                    <h2 class="fw-bold fs-3 mb-0">
                        Rekomendasi kos di
                        <select class="border-0 fw-bold text-success bg-transparent" style="font-size: inherit;">
                            <option>Jakarta</option>
                            <option>Bandung</option>
                            <option>Yogyakarta</option>
                            <option>Surabaya</option>
                            <option>Malang</option>
                        </select>
                    </h2>
                </div>
                <div class="col-lg-6 text-lg-end">
                    <button class="btn btn-outline-secondary rounded-pill px-4 me-3">Lihat semua</button>
                    <button class="btn btn-light rounded-circle shadow-sm me-2" onclick="scrollRekom(-400)"><i class="bi bi-chevron-left"></i></button>
                    <button class="btn btn-light rounded-circle shadow-sm" onclick="scrollRekom(400)"><i class="bi bi-chevron-right"></i></button>
                </div>
            </div>

            <div class="position-relative">
                <div class="d-flex overflow-x-auto gap-4 pb-3" id="rekomContainer" style="scrollbar-width:none; scroll-behavior:smooth;">
                    @foreach($rekomKos as $kos)
                        <div class="flex-shrink-0" style="width: 320px;">
                            <div class="card border-0 shadow-sm rounded-4 overflow-hidden position-relative">
                                <img src="{{ $kos['image'] }}" class="w-100" style="height: 220px; object-fit: cover;">

                                <div class="position-absolute top-0 end-0 p-2">
                                    <img src="https://mamikos.com/assets/logo/svg/logo_mamikos.svg" width="50" class="opacity-75">
                                </div>

                                <div class="position-absolute top-0 start-0 p-3">
                                    <span class="badge rounded-pill px-3 py-2 fw-bold {{ $badgeClasses[$kos['tipe']] ?? 'bg-secondary text-white' }}">
                                        {{ $kos['tipe'] }}
                                    </span>
                                    @if($kos['sisa'] <= 3)
                                        <span class="badge bg-danger rounded-pill px-3 py-2 d-block mt-2">
                                            Sisa {{ $kos['sisa'] }} kamar
                                        </span>
                                    @endif
                                </div>

                                @if($kos['rating'])
                                    <div class="position-absolute bottom-0 end-0 p-3">
                                        <span class="bg-white rounded-pill shadow px-3 py-2 fw-bold text-success">
                                            {{ $kos['rating'] }} <i class="bi bi-star-fill text-warning"></i>
                                        </span>
                                    </div>
                                @endif

                                <div class="p-3 pt-4">
                                    <h6 class="fw-bold mb-1">{{ $kos['nama'] }}</h6>
                                    <p class="small text-muted mb-2">{{ $kos['kec'] }}</p>
                                    <p class="small text-secondary mb-2">{{ $kos['fas'] }}</p>
                                    <h5 class="text-danger fw-bold mb-0">
                                        Rp{{ number_format($kos['harga'], 0, ',', '.') }}<small class="text-muted fw-normal">/bulan</small>
                                    </h5>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- AREA KOS TERPOPULER -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row align-items-center mb-4">
                <div class="col-lg-8">
                    <h2 class="fw-bold fs-3 text-dark">Area Kos Terpopuler</h2>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="/posts" class="btn btn-outline-dark rounded-pill px-4 fw-semibold">
                        Lihat semua <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <div class="row g-4">
                @php
                    $areas = [
                        ['name' => 'Kos Yogyakarta', 'img' => 'https://upload.wikimedia.org/wikipedia/commons/b/b8/Jogja_-_Tugu_Monument_%282025%29_-_img_06.jpg'],
                        ['name' => 'Kos Jakarta',     'img' => 'https://dynamic-media-cdn.tripadvisor.com/media/photo-o/15/c3/d2/54/jakarta-amazing-tour.jpg?w=1200&h=-1&s=1'],
                        ['name' => 'Kos Bandung',     'img' => 'https://dynamic-media-cdn.tripadvisor.com/media/photo-o/17/ca/76/1e/frontage.jpg?w=1200&h=-1&s=1'],
                        ['name' => 'Kos Surabaya',    'img' => 'https://dynamic-media-cdn.tripadvisor.com/media/photo-o/06/ee/e0/5a/suramadu-national-bridge.jpg?w=1200&h=-1&s=1'],
                        ['name' => 'Kos Malang',      'img' => 'https://dynamic-media-cdn.tripadvisor.com/media/photo-o/0a/4d/09/27/alun-alun-malang.jpg?w=1200&h=-1&s=1'],
                        ['name' => 'Kos Semarang',    'img' => 'https://visitjawatengah.jatengprov.go.id/assets/images/f496a13e-7684-4399-bd8a-0da160aa054b.jpg'],
                        ['name' => 'Kos Medan',       'img' => 'https://upload.wikimedia.org/wikipedia/commons/2/2d/Great_mosque_in_Medan_cropped.jpg'],
                        ['name' => 'Kos Bali',        'img' => 'https://upload.wikimedia.org/wikipedia/commons/8/8d/TanahLot_2014.JPG'],
                    ];
                @endphp

                @foreach($areas as $area)
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="/posts?kota={{ Str::slug(explode(' ', $area['name'])[1] ?? '') }}" class="text-decoration-none d-block">
                            <div class="area-card">
                                <img src="{{ $area['img'] }}" class="w-100 h-100" style="object-fit: cover;">
                                <div class="area-overlay">{{ $area['name'] }}</div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5>NgeKos Kuy</h5>
                    <p>Platform pencarian kos terlengkap dan terpercaya di Indonesia. Temukan kos impianmu dengan mudah, aman, dan cepat.</p>
                    <div class="social-icons mt-3">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-twitter"></i></a>
                        <a href="#"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>Menu</h5>
                    <ul class="list-unstyled">
                        <li><a href="#hero">Beranda</a></li>
                        <li><a href="#layanan">Layanan Kami</a></li>
                        <li><a href="/posts">Cari Kos</a></li>
                        <li><a href="#promo">Promo</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>Bantuan</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">Pusat Bantuan</a></li>
                        <li><a href="#">Syarat & Ketentuan</a></li>
                        <li><a href="#">Kebijakan Privasi</a></li>
                        <li><a href="#">Hubungi Kami</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 mb-4">
                    <h5>Kontak Kami</h5>
                    <p>
                        <i class="bi bi-envelope me-2"></i> support@ngekoskuy.com<br>
                        <i class="bi bi-phone me-2"></i> 021-1234-5678<br>
                        <i class="bi bi-whatsapp me-2"></i> 0812-3456-7890
                    </p>
                </div>
            </div>
            <hr class="my-4 opacity-25">
            <div class="text-center">
                <p class="mb-0">&copy; 2025 NgeKos Kuy. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- POP-UP NOTIFIKASI -->
    <div id="notifPopup">
        <div class="d-flex align-items-center mb-3">
            <img src="{{ asset('assets/img/logoo.png') }}" 
                 class="rounded-circle me-3" 
                 width="60" 
                 alt="Logo NgeKos Kuy">
            <div>
                <strong>Mau dapat notifikasi promo & info terbaru dari NgeKos Kuy?</strong><br>
                <small class="text-muted">Notifikasi bisa dimatikan kapan saja</small>
            </div>
        </div>
        <div class="text-end mt-3">
            <button class="notif-later me-2">Nanti Saja</button>
            <button class="notif-btn">Mau</button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Countdown Promo
        function startCountdown() {
            let days = 23;
            let hours = 5;
            let minutes = 30;
            let seconds = 56;

            setInterval(() => {
                if (seconds === 0) {
                    seconds = 59;
                    if (minutes === 0) {
                        minutes = 59;
                        if (hours === 0) {
                            hours = 23;
                            if (days > 0) days--;
                        } else hours--;
                    } else minutes--;
                } else seconds--;

                document.getElementById('countdown-timer').innerHTML = 
                    Berakhir dalam: ${days} Hari ${hours.toString().padStart(2,'0')} : ${minutes.toString().padStart(2,'0')} : ${seconds.toString().padStart(2,'0')};
            }, 1000);
        }

        // Popup & Scroll
        window.addEventListener('load', () => {
            startCountdown();
            setTimeout(() => document.getElementById('notifPopup').style.display = 'block', 3000);
        });

        document.querySelectorAll('.notif-later, .notif-btn').forEach(btn => {
            btn.onclick = () => document.getElementById('notifPopup').style.display = 'none';
        });

        function scrollRekom(value) {
            document.getElementById('rekomContainer').scrollBy({ left: value, behavior: 'smooth' });
        }
    </script>
</body>
</html>