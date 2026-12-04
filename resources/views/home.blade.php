@extends('layouts.app')

@section('content')
<!-- ==========================================================================
     HERO SECTION - CINEMATIC NATURE TRAVEL EXPERIENCE
     ========================================================================== -->
<section class="hero-travelinsa text-white position-relative">
    <!-- Atmospheric Multi-Layer Background (Cinematic Indonesian Mountain & Jungle Landscape) -->
    <div class="hero-travelinsa-bg" id="heroBg"></div>
    <div class="hero-fog-layer"></div>
    <div class="hero-overlay-cinematic"></div>

    <div class="container position-relative py-lg-4" style="z-index: 3;">
        <div class="row align-items-center g-5 min-vh-hero">
            <div class="col-lg-8 animate-fade-in-up">
                <!-- Aesthetic Glass Pill Badge -->
                <div class="hero-aesthetic-pill mb-4">
                    <span class="pill-sparkle">
                        <i class="bi bi-compass-fill"></i>
                    </span>
                    <span class="pill-title text-uppercase">JELAJAH ALAM NUSANTARA</span>
                    <span class="pill-dot"></span>
                    <span class="pill-sub">Wisata Asli Indonesia</span>
                </div>

                <!-- Main Typography Headline with Atmospheric Hierarchy -->
                <h1 class="display-3 fw-extrabold mb-3 tracking-tight hero-title-cinematic">
                    Jelajahi Keindahan & Pesona <span class="hero-title-accent">Wisata Indonesia</span>
                </h1>
                
                <p class="lead hero-lead-text mb-4 pe-lg-5">
                    Dari megahnya kawah Bromo, eksotisme Pulau Komodo, hingga keagungan Candi Borobudur. Temukan petualangan alam terbaik nusantara dengan kemudahan pemesanan e-ticket instan dan kuota terjamin.
                </p>

                <!-- Micro Feature Badges Under Headline -->
                <div class="d-flex flex-wrap align-items-center gap-3 pt-2">
                    <div class="hero-micro-feature">
                        <i class="bi bi-shield-check text-emerald"></i>
                        <span>100% Kuota Resmi Pengelola</span>
                    </div>
                    <div class="hero-micro-feature">
                        <i class="bi bi-qr-code text-gold"></i>
                        <span>E-Ticket & QR Code Instan</span>
                    </div>
                    <div class="hero-micro-feature">
                        <i class="bi bi-lightning-charge-fill text-warning"></i>
                        <span>Konfirmasi Langsung Aktif</span>
                    </div>
                </div>
            </div>

            <!-- Atmospheric Glassmorphic Card (Right Side) -->
            <div class="col-lg-4 d-none d-lg-block">
                <div class="hero-showcase-glass-card">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="hero-showcase-icon">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <div>
                            <span class="badge-tag-status">POPULER MINGGU INI</span>
                            <h6 class="fw-bold text-white mb-0 mt-1">Bromo Tengger Semeru</h6>
                            <span class="text-white-50 small" style="font-size: 0.75rem;">Jawa Timur, Indonesia</span>
                        </div>
                    </div>
                    <p class="text-white-50 small mb-3" style="font-size: 0.82rem; line-height: 1.5;">
                        "Saksikan magisnya lautan pasir berbisik dan matahari terbit kawah Bromo dalam genggaman reservasi digital."
                    </p>
                    <div class="d-flex align-items-center justify-content-between pt-2 border-top border-white border-opacity-10">
                        <div>
                            <span class="text-white-50 d-block" style="font-size: 0.7rem;">Tiket Domestik</span>
                            <span class="fw-bold text-emerald fs-6">Mulai Rp 54.000</span>
                        </div>
                        <a href="{{ route('destinations.show', 'taman-nasional-bromo-tengger-semeru') }}" class="btn btn-sm btn-hero-explore rounded-pill px-3 py-1 fw-bold">
                            Lihat Tiket <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     FLOATING INTEGRATED SEARCH BAR (OTA STYLE)
     ========================================================================== -->
<div class="container position-relative" style="z-index: 15;">
    <div class="search-box-floating">
        <form action="{{ route('destinations.index') }}" method="GET" class="row g-3 align-items-center">
            <!-- Keyword Destination -->
            <div class="col-lg-5 col-md-12">
                <label class="small text-muted fw-bold text-uppercase mb-1" style="font-size: 0.72rem; letter-spacing: 0.5px;">
                    <i class="bi bi-search text-success me-1"></i> Destinasi atau Objek Wisata
                </label>
                <div class="search-input-group d-flex align-items-center">
                    <input type="text" name="search" class="w-100" placeholder="Mau liburan ke mana? (Bromo, Borobudur, Komodo...)" value="{{ request('search') }}">
                </div>
            </div>

            <!-- Province Select -->
            <div class="col-lg-4 col-md-6">
                <label class="small text-muted fw-bold text-uppercase mb-1" style="font-size: 0.72rem; letter-spacing: 0.5px;">
                    <i class="bi bi-geo-alt-fill text-danger me-1"></i> Provinsi Tujuan
                </label>
                <div class="search-input-group">
                    <select name="province_id" class="w-100">
                        <option value="">Semua Wilayah Indonesia</option>
                        @foreach($provinces as $prov)
                            <option value="{{ $prov->id }}">{{ $prov->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="col-lg-3 col-md-6 d-flex align-items-end">
                <button type="submit" class="btn btn-sunset w-100 py-3 fw-bold d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-compass-fill"></i>
                    <span>Cari Tiket Wisata</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ==========================================================================
     KATEGORI WISATA NUSANTARA
     ========================================================================== -->
<section id="kategori" class="py-5 mt-4">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-success bg-opacity-10 text-success fw-bold px-3 py-2 rounded-pill mb-2">
                EKSPLORASI TEMA
            </span>
            <h2 class="fw-bold tracking-tight" style="color: #0F3822;">Pilih Kategori Wisata Favorit Anda</h2>
            <p class="text-muted small">Temukan berbagai ragam pesona alam, sejarah luhur, dan rekreasi keluarga di seluruh nusantara</p>
        </div>

        <div class="row g-3 g-md-4">
            @foreach($categories as $category)
                <div class="col-lg-2 col-md-4 col-6">
                    <a href="{{ route('destinations.index', ['category_id' => $category->id]) }}" class="category-card-pill">
                        <div class="icon-wrapper">
                            <i class="bi {{ $category->icon ?? 'bi-tree' }}"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1 small">{{ $category->name }}</h6>
                        <span class="text-muted small" style="font-size: 0.75rem;">{{ $category->destinations_count }} Destinasi</span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ==========================================================================
     PROMO & PENAWARAN MENARIK
     ========================================================================== -->
<section id="promo" class="py-4">
    <div class="container">
        <div class="promo-banner-card p-4 p-lg-5 shadow-lg">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="badge bg-warning text-dark fw-bold px-3 py-1 rounded-pill mb-3">
                        PENAWARAN SPESIAL AKHIR PEKAN
                    </span>
                    <h3 class="display-6 fw-bold mb-3 text-white">Diskon Tiket Masuk Destinasi Favorit Indonesia</h3>
                    <p class="text-white-50 mb-4 pe-lg-4">
                        Nikmati kemudahan pesan tiket online dengan potongan harga langsung untuk pembelian tiket grup dan keluarga. Tanpa biaya admin tambahan.
                    </p>
                    <a href="{{ route('destinations.index') }}" class="btn btn-sunset rounded-pill px-4 py-3 fw-bold">
                        <i class="bi bi-ticket-perforated-fill me-1"></i> Klaim Tiket Promo Sekarang
                    </a>
                </div>
                <div class="col-lg-5 text-center d-none d-lg-block">
                    <img src="{{ asset('images/destinations/candi-borobudur-heritage-sanctuary.jpg') }}"
                         class="img-fluid rounded-4 shadow-lg border border-3 border-white border-opacity-25"
                         style="max-height: 280px; width: 100%; object-fit: cover; transform: rotate(1deg);"
                         alt="Promo Candi Borobudur"
                         onerror="this.src='{{ asset('images/fallback.svg') }}'">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     DESTINASI WISATA TERPOPULER
     ========================================================================== -->
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
            <div>
                <span class="badge bg-success bg-opacity-10 text-success fw-bold px-3 py-2 rounded-pill mb-2">
                    DESTINASI UNGGULAN
                </span>
                <h2 class="fw-bold tracking-tight mb-1" style="color: #0F3822;">Wisata Paling Populer di Indonesia</h2>
                <p class="text-muted small mb-0">Rekomendasi destinasi pilihan dengan rating tertinggi dari ribuan wisatawan</p>
            </div>
            <div class="mt-3 mt-md-0">
                <a href="{{ route('destinations.index') }}" class="btn btn-outline-success rounded-pill px-4 py-2 small fw-bold">
                    Lihat Semua Destinasi <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <!-- Destination Cards Grid (Dynamic from Supabase) -->
        <div class="row g-4">
            @forelse($featuredDestinations as $destination)
                <x-destination-card :destination="$destination" />
            @empty
                <div class="col-12 py-5 text-center">
                    <p class="text-muted">Belum ada destinasi unggulan yang dapat ditampilkan.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- ==========================================================================
     KENAPA MEMILIH TRAVELINSA (VALUE PROPOSITION)
     ========================================================================== -->
<section class="py-5 bg-white border-top border-bottom">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-success bg-opacity-10 text-success fw-bold px-3 py-2 rounded-pill mb-2">
                KEUNGGULAN KAMI
            </span>
            <h2 class="fw-bold tracking-tight" style="color: #0F3822;">Mengapa Memesan Tiket di Travelinsa?</h2>
            <p class="text-muted small">Kemudahan dan kepastian berwisata dalam satu genggaman</p>
        </div>

        <div class="row g-4">
            <!-- Benefit 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="feature-pill-box h-100">
                    <div class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-circle p-3 mb-3" style="width: 58px; height: 58px;">
                        <i class="bi bi-qr-code fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2">E-Ticket Digital Tanpa Antre</h5>
                    <p class="text-muted small mb-0">
                        Tiket langsung terbit sesaat setelah pembayaran selesai. Cukup tunjukkan QR Code dari ponsel Anda kepada petugas loket gerbang masuk.
                    </p>
                </div>
            </div>

            <!-- Benefit 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="feature-pill-box h-100">
                    <div class="d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning rounded-circle p-3 mb-3" style="width: 58px; height: 58px;">
                        <i class="bi bi-calendar2-check-fill fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Kuota Kunjungan Terjamin</h5>
                    <p class="text-muted small mb-0">
                        Sistem terhubung langsung dengan kuota harian pengelola destinasi wisata untuk menjaga kelestarian alam dan kenyamanan kunjungan Anda.
                    </p>
                </div>
            </div>

            <!-- Benefit 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="feature-pill-box h-100">
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-circle p-3 mb-3" style="width: 58px; height: 58px;">
                        <i class="bi bi-shield-lock-fill fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Pembayaran Resmi & Aman</h5>
                    <p class="text-muted small mb-0">
                        Didukung pembayaran instan QRIS, Virtual Account bank nasional, dan dompet digital dengan verifikasi transaksi otomatis real-time.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================================
     TESTIMONI WISATAWAN
     ========================================================================== -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-success bg-opacity-10 text-success fw-bold px-3 py-2 rounded-pill mb-2">
                ULASAN PENGUNJUNG
            </span>
            <h2 class="fw-bold tracking-tight" style="color: #0F3822;">Pengalaman Nyata Berlibur Bersama Kami</h2>
            <p class="text-muted small">Apa kata mereka yang telah menjelajahi pesona nusantara bersama Travelinsa</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 rounded-4 p-4 shadow-sm h-100 bg-white">
                    <div class="text-warning mb-3">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <p class="text-secondary small mb-4 flex-grow-1">
                        "Pesan tiket sunrise Bromo jadi gampang banget! Tidak perlu antre subuh-subuh di loket, tinggal tunjukkan QR Code dari Travelinsa langsung bisa masuk."
                    </p>
                    <div class="d-flex align-items-center gap-3 border-top pt-3">
                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">
                            A
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0 small">Ahmad Rizky</h6>
                            <span class="text-muted" style="font-size: 0.75rem;">Wisatawan ke TN Bromo</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card border-0 rounded-4 p-4 shadow-sm h-100 bg-white">
                    <div class="text-warning mb-3">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <p class="text-secondary small mb-4 flex-grow-1">
                        "Tampilan website-nya sangat elegan dan modern, mirip sekali aplikasi travel ternama. Informasi harga tiket sangat transparan tanpa biaya tersembunyi."
                    </p>
                    <div class="d-flex align-items-center gap-3 border-top pt-3">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">
                            S
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0 small">Siti Nurhaliza</h6>
                            <span class="text-muted" style="font-size: 0.75rem;">Wisatawan ke Borobudur</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card border-0 rounded-4 p-4 shadow-sm h-100 bg-white">
                    <div class="text-warning mb-3">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <p class="text-secondary small mb-4 flex-grow-1">
                        "Liburan keluarga ke Bali jadi sangat tenang karena kuota tiket di Uluwatu sudah kami pegang sebelumnya. Sangat recommended untuk traveler!"
                    </p>
                    <div class="d-flex align-items-center gap-3 border-top pt-3">
                        <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">
                            B
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0 small">Bambang Wijaya</h6>
                            <span class="text-muted" style="font-size: 0.75rem;">Wisatawan ke Uluwatu</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
