<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Travelinsa - Platform Resmi Pemesanan Tiket Wisata Indonesia' }}</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    <!-- Top Announcement Bar -->
    <div class="bg-dark text-white-50 py-1 d-none d-md-block" style="font-size: 0.8rem; background-color: #081F13 !important;">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <span><i class="bi bi-shield-check text-warning me-1"></i> E-Ticket Resmi Terverifikasi QR Code</span>
                <span><i class="bi bi-patch-check-fill text-success me-1"></i> Terhubung dengan Pengelola Destinasi Lokal</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('destinations.index') }}" class="text-white-50 text-decoration-none hover-white">Jelajah Wisata</a>
                <span>|</span>
                <a href="{{ route('help.index') }}" class="text-white text-decoration-none"><i class="bi bi-headset me-1 text-warning"></i> Pusat Bantuan</a>
            </div>
        </div>
    </div>

    <!-- Main Navbar Travelinsa -->
    <nav class="navbar navbar-expand-lg navbar-travelinsa sticky-top py-2 py-lg-3">
        <div class="container">
            <!-- Brand Logo with Minimalist Emerald & White Compass -->
            <a class="navbar-brand d-flex align-items-center gap-3 text-decoration-none m-0 py-1" href="{{ url('/') }}">
                <div class="brand-compass-wrapper">
                    <svg class="compass-svg" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="22" cy="22" r="20" stroke="url(#compass-border-grad)" stroke-width="2" stroke-dasharray="2 3"/>
                        <circle cx="22" cy="22" r="16.5" fill="url(#compass-bg-grad)"/>
                        <circle cx="22" cy="22" r="16" stroke="rgba(255,255,255,0.25)" stroke-width="1"/>
                        <!-- Compass Needle North (White) -->
                        <polygon points="22,8 25.5,22 22,19.5 18.5,22" fill="#FFFFFF" filter="drop-shadow(0 2px 4px rgba(0,0,0,0.3))"/>
                        <!-- Compass Needle South (Emerald Mint) -->
                        <polygon points="22,36 25.5,22 22,24.5 18.5,22" fill="#4ADE80" opacity="0.95"/>
                        <!-- Center Core Pivot -->
                        <circle cx="22" cy="22" r="2.8" fill="#FBBF24"/>
                        <circle cx="22" cy="22" r="1.4" fill="#0F3822"/>
                        <defs>
                            <linearGradient id="compass-bg-grad" x1="6" y1="6" x2="38" y2="38" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#14532D"/>
                                <stop offset="1" stop-color="#052E16"/>
                            </linearGradient>
                            <linearGradient id="compass-border-grad" x1="2" y1="2" x2="42" y2="42" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#22C55E"/>
                                <stop offset="1" stop-color="#15803D"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
                <div class="d-flex flex-column lh-1">
                    <span class="brand-title fw-extrabold tracking-tight">TRAVELINSA</span>
                    <span class="brand-subtitle text-uppercase">Traveling Alam Indonesia</span>
                </div>
            </a>
            
            <button class="navbar-toggler border-0 shadow-none p-1" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="mainNavbar">
                <!-- Navigation Links -->
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-1 gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link nav-link-travelinsa {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                            <i class="bi bi-house-door me-1"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-travelinsa {{ request()->is('destinasi*') ? 'active' : '' }}" href="{{ route('destinations.index') }}">
                            <i class="bi bi-compass me-1"></i> Jelajah Wisata
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-travelinsa" href="{{ url('/#kategori') }}">
                            <i class="bi bi-grid me-1"></i> Kategori
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-travelinsa" href="{{ url('/#promo') }}">
                            <i class="bi bi-tag me-1"></i> Penawaran
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-travelinsa {{ request()->is('bantuan*') ? 'active' : '' }}" href="{{ route('help.index') }}">
                            <i class="bi bi-headset me-1"></i> Bantuan
                        </a>
                    </li>
                </ul>
                
                <!-- Auth Actions -->
                <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                    @auth
                        <div class="dropdown">
                            <button class="btn btn-outline-success rounded-pill px-3 py-2 dropdown-toggle d-flex align-items-center gap-2 shadow-sm border" type="button" data-bs-toggle="dropdown" style="border-color: rgba(15, 56, 34, 0.2) !important;">
                                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center fw-bold small" style="width: 28px; height: 28px;">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <span class="fw-semibold text-dark small">{{ Auth::user()->name }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 mt-2 p-2" style="min-width: 220px;">
                                <li class="px-3 py-2 border-bottom mb-1">
                                    <span class="text-muted d-block" style="font-size: 0.7rem;">MASUK SEBAGAI:</span>
                                    <span class="badge bg-success bg-opacity-10 text-success fw-bold">{{ Auth::user()->getRoleNames()->first() ?? 'Wisatawan' }}</span>
                                    @hasrole('Pelanggan')
                                        <div class="mt-1 small fw-bold text-success">
                                            Saldo: Rp {{ number_format(Auth::user()->balance ?? 0, 0, ',', '.') }}
                                        </div>
                                    @endhasrole
                                </li>
                                @hasrole('Admin')
                                    <li><a class="dropdown-item py-2 rounded-3" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2 text-success"></i>Dashboard Admin</a></li>
                                @endhasrole
                                @hasrole('Pengelola Wisata')
                                    <li><a class="dropdown-item py-2 rounded-3" href="{{ route('pengelola.dashboard') }}"><i class="bi bi-kanban me-2 text-success"></i>Dashboard Pengelola</a></li>
                                @endhasrole
                                @hasrole('Pelanggan')
                                    <li><a class="dropdown-item py-2 rounded-3" href="{{ route('customer.bookings') }}"><i class="bi bi-ticket-perforated me-2 text-success"></i>Tiket Saya</a></li>
                                @endhasrole
                                <li><a class="dropdown-item py-2 rounded-3" href="{{ route('profile.edit') }}"><i class="bi bi-gear me-2 text-secondary"></i>Pengaturan Profil</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 rounded-3 text-danger fw-semibold">
                                            <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 small fw-semibold border">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-sunset rounded-pill px-4 py-2 small fw-semibold shadow-sm">Daftar Akun</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <!-- Professional Footer (OTA Style) -->
    <footer class="text-white pt-5 pb-4 mt-5" style="background-color: #081F13;">
        <div class="container">
            <div class="row g-4 mb-5">
                <!-- Col 1: Brand & Tagline -->
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center gap-2 fw-bold text-white fs-4 mb-3">
                        <span class="brand-badge-logo">
                            <i class="bi bi-compass-fill fs-5"></i>
                        </span>
                        <span class="text-white">Travel<span style="color: #F97316;">insa</span></span>
                    </div>
                    <p class="text-white-50 pe-lg-4 small leading-relaxed">
                        Platform resmi pemesanan tiket wisata Indonesia. Membantu jutaan wisatawan menemukan keindahan alam, budaya, dan pesona kepulauan nusantara dengan reservasi e-ticket terverifikasi secara instan.
                    </p>
                    <div class="d-flex gap-3 text-white-50 fs-5 mt-3">
                        <a href="#" class="text-white-50 hover-white"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-white-50 hover-white"><i class="bi bi-youtube"></i></a>
                        <a href="#" class="text-white-50 hover-white"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-white-50 hover-white"><i class="bi bi-tiktok"></i></a>
                    </div>
                </div>

                <!-- Col 2: Kategori Wisata Populer -->
                <div class="col-lg-2 col-md-6 col-6">
                    <h6 class="fw-bold mb-3 text-warning small tracking-wide">KATEGORI WISATA</h6>
                    <ul class="list-unstyled text-white-50 d-flex flex-column gap-2 small">
                        <li><a href="{{ route('destinations.index', ['kategori' => 'alam-gunung']) }}" class="text-white-50 text-decoration-none">Gunung & Dataran Tinggi</a></li>
                        <li><a href="{{ route('destinations.index', ['kategori' => 'pantai-kepulauan']) }}" class="text-white-50 text-decoration-none">Pantai & Laut Tropis</a></li>
                        <li><a href="{{ route('destinations.index', ['kategori' => 'budaya-sejarah']) }}" class="text-white-50 text-decoration-none">Candi & Warisan Budaya</a></li>
                        <li><a href="{{ route('destinations.index', ['kategori' => 'taman-nasional']) }}" class="text-white-50 text-decoration-none">Taman Nasional & Satwa</a></li>
                        <li><a href="{{ route('destinations.index', ['kategori' => 'rekreasi-keluarga']) }}" class="text-white-50 text-decoration-none">Wahana Rekreasi Keluarga</a></li>
                    </ul>
                </div>

                <!-- Col 3: Layanan Pelanggan -->
                <div class="col-lg-2 col-md-6 col-6">
                    <h6 class="fw-bold mb-3 text-warning small tracking-wide">BANTUAN & PANDUAN</h6>
                    <ul class="list-unstyled text-white-50 d-flex flex-column gap-2 small">
                        <li><a href="{{ route('help.index') }}" class="text-white-50 text-decoration-none">Pusat Bantuan</a></li>
                        <li><a href="{{ route('help.index') }}#pemesanan" class="text-white-50 text-decoration-none">Cara Pemesanan</a></li>
                        <li><a href="{{ route('help.index') }}#pembatalan" class="text-white-50 text-decoration-none">Kebijakan Reschedule</a></li>
                        <li><a href="{{ route('help.index') }}#eticket" class="text-white-50 text-decoration-none">Validasi E-Ticket</a></li>
                        <li><a href="{{ route('help.index') }}#kontak" class="text-white-50 text-decoration-none">Hubungi Kami</a></li>
                        <li class="pt-1 text-white-50"><i class="bi bi-envelope text-warning me-1"></i> <a href="mailto:{{ config('travelinsa.contact_email') }}" class="text-white-50 text-decoration-none">{{ config('travelinsa.contact_email') }}</a></li>
                        <li class="text-white-50"><i class="bi bi-whatsapp text-success me-1"></i> <a href="https://wa.me/{{ config('travelinsa.whatsapp') }}" target="_blank" rel="noopener" class="text-white-50 text-decoration-none">{{ config('travelinsa.contact_phone') }}</a></li>
                        <li class="text-white-50"><i class="bi bi-clock text-warning me-1"></i> {{ config('travelinsa.support_hours') }}</li>
                    </ul>
                </div>

                <!-- Col 4: Keamanan Pembayaran & Mitra -->
                <div class="col-lg-4 col-md-6">
                    <h6 class="fw-bold mb-3 text-warning small tracking-wide">JAMINAN TRANSAKSI AMAN</h6>
                    <p class="text-white-50 small mb-3">Mendukung pembayaran digital langsung melalui gerbang pembayaran resmi dan terenkripsi.</p>
                    <div class="p-3 rounded-4 bg-white bg-opacity-10 mb-3">
                        <div class="d-flex align-items-center justify-content-between text-white fs-4 px-2">
                            <span class="small fw-bold text-white"><i class="bi bi-qr-code text-warning me-1"></i> QRIS</span>
                            <span class="small fw-bold text-white"><i class="bi bi-credit-card text-info me-1"></i> Virtual Account</span>
                            <span class="small fw-bold text-white"><i class="bi bi-wallet2 text-success me-1"></i> E-Wallet</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2 text-white-50 small">
                        <i class="bi bi-shield-lock-fill text-success fs-5"></i>
                        <span>256-bit SSL Security Encryption Standard</span>
                    </div>
                </div>
            </div>

            <hr class="border-secondary border-opacity-25 my-4">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center text-white-50 small gap-2">
                <div>
                    &copy; {{ date('Y') }} <strong>Travelinsa</strong>. Proyek Akhir Pemrograman Berbasis Web Lanjut. All Rights Reserved.
                </div>
                <div>
                    Didukung oleh Kementerian Pariwisata & Ekonomi Kreatif Republik Indonesia
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
