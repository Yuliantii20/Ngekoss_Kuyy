{{-- @dd($posts) --}}
@extends('layouts.main')

@section('container')

{{-- ================= HERO + SEARCH ================= --}}
<section class="hero">
    <h1 class="hero-title">Temukan Kos Impianmu</h1>
    <p class="hero-subtitle">
        Cari kos terbaik di sekitarmu dengan mudah dan cepat
    </p>

    <form action="/posts" class="hero-search">
        <input 
            type="search"
            name="search"
            placeholder="Cari lokasi kos..."
            value="{{ request('search') }}"
        >
        <button type="submit">Cari</button>
    </form>
</section>

<section class="section">
    <h2 class="section-title">Promo Menarik 🔥</h2>

<div class="voucher-wrapper">
    <button class="nav-btn left" onclick="scrollVoucher(-1)">‹</button>

    <div class="voucher-track" id="voucherTrack">
        <div class="voucher-card"><img src="/img/voucher1.jpg"></div>
        <div class="voucher-card"><img src="/img/voucher2.jpg"></div>
        <div class="voucher-card"><img src="/img/voucher3.jpg"></div>
        <div class="voucher-card"><img src="/img/voucher4.jpg"></div>
    </div>

    <button class="nav-btn right" onclick="scrollVoucher(1)">›</button>
</div>

</section>

{{-- ================= REKOMENDASI KOS ================= --}}
<section class="section">
    <h2 class="section-title">Rekomendasi Kos Untukmu</h2>

    <div class="kos-scroll">

        {{-- KOTAK 1 --}}
        <div class="kos-item">
            <img src="/img/kos1.png" alt="Kos 1">
            <span class="badge">Campur</span>
            <h4>Kos Urang Kayo Residence</h4>
            <p>Kecamatan Grogol Petamburan</p>
            <p>K. Mandi Dalam - AC - Kasur - Lemari</p>
            <strong>Rp2.500.000 / bulan</strong>
        </div>

        {{-- KOTAK 2 --}}
        <div class="kos-item">
            <img src="/img/kos2.png" alt="Kos 2">
            <span class="badge">Putri</span>
            <h4>Kost Kangaroom Premium</h4>
            <p>Kecamatan Grogol Petamburan</p>
            <p>WiFi - AC - Kasur - Lemari</p>
            <strong>Rp2.200.000 / bulan</strong>
        </div>

        {{-- KOTAK 3 --}}
        <div class="kos-item">
            <img src="/img/kos3.png" alt="Kos 3">
            <span class="badge">Campur</span>
            <h4>Kost Hayam Wuruk Suites</h4>
            <p>Kecamatan Taman Sari</p>
            <p>WiFi - Kasur - Kipas Angin</p>
            <strong>Rp1.050.000 / bulan</strong>
        </div>

        {{-- KOTAK 4 --}}
        <div class="kos-item">
            <img src="/img/kos4.jpg" alt="Kos 4">
            <span class="badge">Campur</span>
            <h4>Kost Kangaroom Benhil</h4>
            <p>Kecamatan Tanah Abang</p>
            <p>AC - K. Mandi Dalam - Kasur - Lemari</p>
            <strong>Rp3.500.000 / bulan</strong>
        </div>

        {{-- KOTAK 5 --}}
        <div class="kos-item">
            <img src="/img/kos5.jpg" alt="Kos 5">
            <span class="badge">Putra</span>
            <h4>Kos Tebet Residence</h4>
            <p>Kecamatan Tebet</p>
            <p>WiFi - Kloset Duduk - Kasur</p>
            <strong>Rp2.800.000 / bulan</strong>
        </div>

        {{-- KOTAK 6 --}}
        <div class="kos-item">
            <img src="/img/kos6.jpg" alt="Kos 6">
            <span class="badge">Putri</span>
            <h4>Kos Cikini Exclusive</h4>
            <p>Kecamatan Menteng</p>
            <p>WiFi - AC - K. Mandi Dalam - Kasur - Lemari</p>
            <strong>Rp4.200.000 / bulan</strong>
        </div>

    </div>
</section>

{{-- ================= AREA POPULER ================= --}}
<section class="section">
    <h2 class="section-title">Area Kos Terpopuler</h2>

    <div class="horizontal-list">

        <div class="area-item">
            <img src="/img/jakarta.jpeg" alt="Jakarta">
            <h4>DKI Jakarta</h4>
            <p>1200+ kos tersedia</p>
        </div>

        <div class="area-item">
            <img src="/img/bandung.jpg" alt="Bandung">
            <h4>Bandung</h4>
            <p>850+ kos tersedia</p>
        </div>

        <div class="area-item">
            <img src="/img/jogja.jpg" alt="Yogyakarta">
            <h4>Yogyakarta</h4>
            <p>640+ kos tersedia</p>
        </div>

        <div class="area-item">
            <img src="/img/surabaya.jpg" alt="Surabaya">
            <h4>Surabaya</h4>
            <p>720+ kos tersedia</p>
        </div>

        <div class="area-item">
            <img src="/img/malang.jpg" alt="Malang">
            <h4>Malang</h4>
            <p>410+ kos tersedia</p>
        </div>

    </div>

</section>

@endsection

<script>
    function scrollVoucher(direction) {
        const track = document.getElementById('voucherTrack');
        const scrollAmount = 300;

        track.scrollBy({
            left: direction * scrollAmount,
            behavior: 'smooth'
        });
    }
</script