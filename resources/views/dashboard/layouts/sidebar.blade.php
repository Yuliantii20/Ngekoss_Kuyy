<div class="sidebar">
    <div class="logo_content">
        <div class="logo">
            <div class="logo_name">
                <img src="/img/logo.jpg" width="30" height="30" class="img-thumbnail rounded-circle me-3">
               Ngekos Kuyy
            </div>
        </div>
        <i class='bx bx-menu' id="btn"></i>
    </div>

    <div class="src">
        <i class='bx bx-search-alt'></i>
        <input type="text" placeholder="Search..">
    </div>

    <ul class="nav">
        {{-- HOME --}}
        <li>
            <a href="/" class="{{ Request::is('/') ? 'active' : '' }}">
                <i class='bx bxs-home-circle'></i>
                <span class="link_name">Home</span>
            </a>
            <span class="tooltip">Home</span>
        </li>

        {{-- DASHBOARD --}}
        <li>
            <a href="/dashboard" class="{{ Request::is('dashboard') ? 'active' : '' }}">
                <i class='bx bxs-dashboard'></i>
                <span class="link_name">Dashboard</span>
            </a>
            <span class="tooltip">Dashboard</span>
        </li>

        {{-- PEMESANAN --}}
        <li>
            <a href="/dashboard/pembayaran" class="{{ Request::is('dashboard/pembayaran*') ? 'active' : '' }}">
                <i class='bx bx-dollar-circle'></i>
                <span class="link_name">Pemesanan</span>
            </a>
            <span class="tooltip">Pemesanan</span>
        </li>

        {{-- PEMBERITAHUAN --}}
        <li>
            <a href="/dashboard/infosuser" class="{{ Request::is('dashboard/infosuser*') ? 'active' : '' }}">
                <i class='bx bxs-info-square'></i>
                <span class="link_name">Pemberitahuan</span>
            </a>
            <span class="tooltip">Pemberitahuan</span>
        </li>

        {{-- PEMILIK KOS --}}
@can('pemilik')
    <li>
        <a href="/pemilik/kostan" class="{{ Request::is('dashboard/kamar*') ? 'active' : '' }}">
            <i class='bx bx-home'></i>
            <span class="link_name">Kostan Saya</span>
        </a>
        <span class="tooltip">Kostan Saya</span>
    </li>

    <li>
        <a href="/pemilik/pemesanan" class="{{ Request::is('pemilik/pemesanan*') ? 'active' : '' }}">
            <i class='bx bx-calendar-check'></i>
            <span class="link_name">Pemesanan</span>
        </a>
        <span class="tooltip">Pemesanan</span>
    </li>

    <li>
        <a href="/pemilik/pembayaran" class="{{ Request::is('pemilik/pembayaran*') ? 'active' : '' }}">
            <i class='bx bx-wallet'></i>
            <span class="link_name">Pembayaran</span>
        </a>
        <span class="tooltip">Pembayaran</span>
    </li>
@endcan

        {{-- ADMIN --}}
        @can('admin')
            <li>
                <a href="/dashboard/news" class="{{ Request::is('dashboard/news*') ? 'active' : '' }}">
                    <i class='bx bxl-blogger'></i>
                    <span class="link_name">Berita</span>
                </a>
                <span class="tooltip">Berita</span>
            </li>

            <li>
                <a href="/dashboard/infos" class="{{ Request::is('dashboard/infos*') ? 'active' : '' }}">
                    <i class='bx bxs-info-square'></i>
                    <span class="link_name">Semua Info</span>
                </a>
                <span class="tooltip">Semua Info</span>
            </li>
        @endcan

        {{-- SUPER ADMIN --}}
        @can('superadmin')
            <li>
                <a href="/dashboard/semuauser" class="{{ Request::is('dashboard/semuauser*') ? 'active' : '' }}">
                    <i class='bx bx-user'></i>
                    <span class="link_name">Semua User</span>
                </a>
                <span class="tooltip">Semua User</span>
            </li>
        @endcan
    </ul>
</div>
