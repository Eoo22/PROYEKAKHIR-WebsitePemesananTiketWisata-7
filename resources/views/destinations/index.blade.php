@extends('layouts.app')

@section('content')

{{-- ===== HERO SECTION JELAJAH WISATA (NUSANTARA HERITAGE & NATURE) ===== --}}
<div class="explore-hero position-relative overflow-hidden">
    {{-- Panorama Candi Prambanan / Warisan Nusantara --}}
    <div class="explore-hero-bg" style="background-image: url('{{ asset('images/destinations/candi-prambanan-candi-roro-jonggrang.jpg') }}');"></div>
    <div class="explore-hero-overlay"></div>

    {{-- Subtle Batik Kawung Geometric Accent (Top Right Only) --}}
    <div class="explore-batik-corner d-none d-md-block" aria-hidden="true">
        <svg viewBox="0 0 240 240" fill="none" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <pattern id="kawung-hero" x="0" y="0" width="48" height="48" patternUnits="userSpaceOnUse">
                    <circle cx="24" cy="12" r="10" stroke="#F59E0B" stroke-width="0.9" stroke-opacity="0.35"/>
                    <circle cx="24" cy="36" r="10" stroke="#F59E0B" stroke-width="0.9" stroke-opacity="0.35"/>
                    <circle cx="12" cy="24" r="10" stroke="#F59E0B" stroke-width="0.9" stroke-opacity="0.35"/>
                    <circle cx="36" cy="24" r="10" stroke="#F59E0B" stroke-width="0.9" stroke-opacity="0.35"/>
                    <circle cx="24" cy="24" r="2.2" fill="#FBBF24" fill-opacity="0.45"/>
                </pattern>
            </defs>
            <rect width="240" height="240" fill="url(#kawung-hero)"/>
        </svg>
    </div>

    <div class="container position-relative z-1 py-4 py-lg-5">
        <div class="row align-items-center">
            <div class="col-lg-9 col-xl-8 text-white">
                {{-- Nusantara Glass Pill Badge --}}
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3 explore-badge">
                    <span class="badge-dot-pulse"></span>
                    <span class="fw-semibold small text-white tracking-wide">
                        PESONA WISATA &amp; BUDAYA INDONESIA
                    </span>
                </div>

                <h1 class="explore-hero-title fw-extrabold text-white mb-3">
                    Jelajah Pesona <span class="text-gradient-gold">Alam &amp; Budaya</span> Nusantara
                </h1>
                <p class="explore-hero-subtitle text-white-75 mb-4">
                    Dari kemegahan candi warisan leluhur, gunung berapi mistis, hingga gugusan pulau tropis eksotis. Temukan destinasi pilihan Anda dan pesan e-ticket resmi secara praktis.
                </p>

                {{-- Integrated Search Bar --}}
                <form action="{{ route('destinations.index') }}" method="GET" class="explore-search-form mb-4">
                    <div class="explore-search-bar">
                        <div class="search-icon-wrap">
                            <i class="bi bi-search text-success"></i>
                        </div>
                        <input type="text" name="search" class="explore-search-input"
                            placeholder="Cari nama destinasi, kota, atau provinsi..."
                            value="{{ request('search') }}">
                        @if(request('category_id'))
                            <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                        @endif
                        @if(request('province_id'))
                            <input type="hidden" name="province_id" value="{{ request('province_id') }}">
                        @endif
                        @if(request('sort'))
                            <input type="hidden" name="sort" value="{{ request('sort') }}">
                        @endif
                        <button type="submit" class="btn btn-search-hero">
                            <i class="bi bi-compass me-1 d-none d-sm-inline"></i>
                            Cari Wisata
                        </button>
                    </div>
                </form>

                {{-- Compact Live Stats --}}
                <div class="d-flex flex-wrap align-items-center gap-3 gap-md-4 pt-1">
                    <div class="explore-stat-item">
                        <span class="explore-stat-num">{{ $totalDestinations ?? $destinations->total() }}</span>
                        <span class="explore-stat-label">Destinasi Aktif</span>
                    </div>
                    <div class="explore-stat-divider"></div>
                    <div class="explore-stat-item">
                        <span class="explore-stat-num">{{ $totalProvinces ?? $provinces->count() }}</span>
                        <span class="explore-stat-label">Provinsi Nusantara</span>
                    </div>
                    <div class="explore-stat-divider"></div>
                    <div class="explore-stat-item">
                        <span class="explore-stat-num">{{ $totalCategories ?? $categories->count() }}</span>
                        <span class="explore-stat-label">Kategori Wisata</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Subtle Gold & Ivory Wave Transition --}}
    <div class="explore-wave-bottom">
        <svg viewBox="0 0 1440 56" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M0,28 C360,56 1080,0 1440,28 L1440,56 L0,56 Z" fill="#FAF7F0"/>
        </svg>
    </div>
</div>

{{-- ===== SUBTLE NUSANTARA BATIK GOLD DIVIDER ===== --}}
<div class="explore-catalog-section py-4 py-md-5">
    <div class="container">

        {{-- ---- FILTER PANEL (WARM IVORY CARD WITH GOLD ACCENT) ---- --}}
        <div class="explore-filter-card mb-4 mb-md-5">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <span class="text-forest small fw-bold me-1">
                    <i class="bi bi-grid-fill text-gold-accent me-1"></i>Kategori:
                </span>

                {{-- Category Filter Pills --}}
                <a href="{{ route('destinations.index', request()->except(['category_id', 'page'])) }}"
                   class="filter-pill {{ !request('category_id') ? 'active' : '' }}">
                    <i class="bi bi-compass me-1"></i>Semua Kategori
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('destinations.index', array_merge(request()->except('page'), ['category_id' => $category->id])) }}"
                       class="filter-pill {{ request('category_id') == $category->id ? 'active' : '' }}">
                        <i class="bi {{ $category->icon ?? 'bi-geo-alt' }} me-1"></i>{{ $category->name }}
                    </a>
                @endforeach
            </div>

            {{-- Subtle Batik Motif Hairline Divider --}}
            <div class="batik-hairline-divider my-3" aria-hidden="true">
                <span class="batik-ornament-center">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M12 2L14.8 9.2L22 12L14.8 14.8L12 22L9.2 14.8L2 12L9.2 9.2L12 2Z" stroke="#C89B3C" stroke-width="1.3" fill="#FAF7F0"/>
                        <circle cx="12" cy="12" r="2.2" fill="#166534"/>
                    </svg>
                </span>
            </div>

            {{-- Province + Sort Row --}}
            <form action="{{ route('destinations.index') }}" method="GET" class="d-flex flex-wrap gap-3 align-items-center">
                @if(request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif
                @if(request('category_id'))
                    <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                @endif

                <div class="filter-select-wrap">
                    <i class="bi bi-geo-alt-fill filter-select-icon text-success"></i>
                    <select name="province_id" id="province-select" class="filter-select" onchange="this.form.submit()">
                        <option value="">Semua Provinsi</option>
                        @foreach($provinces as $prov)
                            <option value="{{ $prov->id }}" {{ request('province_id') == $prov->id ? 'selected' : '' }}>
                                {{ $prov->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-select-wrap">
                    <i class="bi bi-sort-down-alt filter-select-icon text-success"></i>
                    <select name="sort" class="filter-select" onchange="this.form.submit()">
                        <option value="latest" {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="featured" {{ request('sort') == 'featured' ? 'selected' : '' }}>Unggulan</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                    </select>
                </div>

                @if(request()->hasAny(['search','category_id','province_id','sort']))
                    <a href="{{ route('destinations.index') }}" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Filter
                    </a>
                @endif

                <span class="text-muted small ms-md-auto">
                    Menampilkan <strong class="text-forest">{{ $destinations->total() }}</strong> destinasi wisata
                </span>
            </form>
        </div>

        {{-- ---- DESTINATION CATALOG GRID ---- --}}
        @if($destinations->isNotEmpty())

            {{-- Featured Spotlight Card (Halaman 1 tanpa filter aktif) --}}
            @php $featured = $destinations->first(); @endphp
            @if($featured && $featured->is_featured && !request()->hasAny(['search','category_id','province_id','sort']) && $destinations->currentPage() == 1)
                <div class="featured-destination-banner mb-5">
                    <div class="featured-banner-grid">
                        <div class="featured-banner-img-wrap">
                            <img src="{{ $featured->primaryImage->image_path ?? asset('images/fallback.svg') }}"
                                 alt="{{ $featured->name }}"
                                 loading="eager"
                                 onerror="this.src='{{ asset('images/fallback.svg') }}'">
                            <div class="featured-banner-overlay"></div>
                            <div class="featured-banner-badge">
                                <i class="bi bi-award-fill me-1"></i>Pilihan Unggulan Nusantara
                            </div>
                        </div>
                        <div class="featured-banner-content">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                <span class="badge-category-mini">
                                    <i class="bi {{ $featured->category->icon ?? 'bi-geo-alt' }} me-1"></i>
                                    {{ $featured->category->name ?? 'Wisata' }}
                                </span>
                                <span class="text-muted small">
                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                                    {{ $featured->city->name ?? '' }}, {{ $featured->province->name ?? '' }}
                                </span>
                            </div>
                            <h3 class="fw-bold text-forest mb-2">{{ $featured->name }}</h3>
                            <p class="text-secondary small mb-4" style="display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;line-height:1.65;">
                                {{ $featured->description }}
                            </p>
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 pt-3 border-top border-gold-subtle">
                                <div>
                                    <span class="text-muted d-block" style="font-size:0.72rem;">Tiket Masuk Mulai Dari</span>
                                    @if($featured->default_price > 0)
                                        <span class="fw-bold fs-4 text-forest">Rp {{ number_format($featured->default_price, 0, ',', '.') }}</span>
                                        <span class="text-muted small">/orang</span>
                                    @else
                                        <span class="text-muted small fst-italic">Harga dapat berubah, silakan konfirmasi kepada pengelola</span>
                                    @endif
                                </div>
                                <a href="{{ route('destinations.show', $featured->slug) }}" class="btn btn-sunset-sm text-decoration-none">
                                    Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Destination Cards Grid --}}
            <div class="row g-4">
                @foreach($destinations as $destination)
                    <div class="col-lg-4 col-md-6">
                        <article class="dest-card">
                            <a href="{{ route('destinations.show', $destination->slug) }}" class="dest-card-img-wrap d-block text-decoration-none">
                                <img src="{{ $destination->primaryImage->image_path ?? asset('images/fallback.svg') }}"
                                     alt="{{ $destination->name }}"
                                     loading="lazy"
                                     onerror="this.src='{{ asset('images/fallback.svg') }}'">

                                <div class="dest-card-img-gradient"></div>

                                {{-- Category Badge --}}
                                <div class="dest-card-category-badge">
                                    <i class="bi {{ $destination->category->icon ?? 'bi-geo-alt' }} me-1"></i>
                                    {{ $destination->category->name ?? 'Wisata' }}
                                </div>

                                {{-- Rating Badge --}}
                                <div class="dest-card-rating-badge">
                                    <i class="bi bi-star-fill text-warning me-1"></i>
                                    {{ number_format($destination->average_rating ?? 5.0, 1) }}
                                </div>

                                @if($destination->is_featured)
                                    <div class="dest-card-featured" title="Destinasi Unggulan">
                                        <i class="bi bi-patch-check-fill"></i>
                                    </div>
                                @endif
                            </a>

                            <div class="dest-card-body">
                                <div class="d-flex align-items-center text-muted small mb-2">
                                    <i class="bi bi-geo-alt-fill text-danger me-1 flex-shrink-0"></i>
                                    <span class="text-truncate">
                                        {{ $destination->city->name ?? '' }}, {{ $destination->province->name ?? '' }}
                                    </span>
                                </div>

                                <h5 class="dest-card-title">
                                    <a href="{{ route('destinations.show', $destination->slug) }}" class="text-decoration-none text-forest-dark">
                                        {{ $destination->name }}
                                    </a>
                                </h5>

                                <p class="dest-card-desc text-muted small">
                                    {{ $destination->description }}
                                </p>

                                <div class="dest-card-footer">
                                    <div class="flex-grow-1">
                                        <span class="dest-price-label">Mulai dari</span>
                                        @if($destination->default_price > 0)
                                            <div class="d-flex align-items-baseline gap-1">
                                                <span class="dest-price fw-bold">Rp {{ number_format($destination->default_price, 0, ',', '.') }}</span>
                                                <span class="text-muted" style="font-size:0.73rem;">/orang</span>
                                            </div>
                                        @else
                                            <div class="dest-price-unverified">Harga dapat berubah, silakan konfirmasi kepada pengelola</div>
                                        @endif
                                    </div>
                                    <a href="{{ route('destinations.show', $destination->slug) }}" class="btn btn-sunset-card">
                                        Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-center mt-5">
                {{ $destinations->appends(request()->all())->links('pagination::bootstrap-5') }}
            </div>

        @else
            {{-- ---- EMPTY STATE ---- --}}
            <div class="explore-empty-state text-center py-5 my-4 px-4">
                <div class="empty-state-illustration mb-4">
                    <svg viewBox="0 0 200 160" fill="none" xmlns="http://www.w3.org/2000/svg" width="170">
                        <ellipse cx="100" cy="142" rx="75" ry="10" fill="#E7E2D4"/>
                        <circle cx="100" cy="76" r="46" fill="#F0FDF4" stroke="#C89B3C" stroke-width="1.5" stroke-dasharray="4 4"/>
                        <path d="M74 92L96 64L114 82L124 72L134 92H74Z" fill="#166534" fill-opacity="0.18" stroke="#166534" stroke-width="2" stroke-linejoin="round"/>
                        <circle cx="122" cy="54" r="9" fill="#F59E0B" fill-opacity="0.3" stroke="#D97706" stroke-width="1.5"/>
                    </svg>
                </div>
                <h4 class="fw-bold text-forest mb-2">Destinasi Tidak Ditemukan</h4>
                <p class="text-muted mb-4 mx-auto" style="max-width: 440px;">
                    Kami belum menemukan destinasi yang sesuai dengan pencarian
                    @if(request('search'))"<strong>{{ request('search') }}</strong>"@endif.
                    Coba ubah kata kunci pencarian atau atur ulang filter provinsi dan kategori.
                </p>
                <div class="d-flex flex-wrap gap-3 justify-content-center">
                    <a href="{{ route('destinations.index') }}" class="btn btn-forest rounded-pill px-4">
                        <i class="bi bi-arrow-counterclockwise me-2"></i>Reset Semua Filter
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-outline-success rounded-pill px-4">
                        <i class="bi bi-house me-2"></i>Kembali ke Beranda
                    </a>
                </div>
            </div>
        @endif

    </div>
</div>

@push('styles')
<style>
/* ======= NUSANTARA PALETTE TOKENS FOR JELAJAH WISATA ======= */
.explore-catalog-section {
    background-color: #F6F4EC;
    background-image: radial-gradient(circle at 90% 10%, rgba(217, 155, 56, 0.06) 0%, transparent 45%),
                      radial-gradient(circle at 10% 80%, rgba(31, 110, 67, 0.05) 0%, transparent 45%);
}
.text-forest { color: #0B2918 !important; }
.text-forest-dark { color: #0F291A !important; }
.text-gold-accent { color: #C89B3C !important; }
.border-gold-subtle { border-color: rgba(200, 155, 60, 0.25) !important; }

/* ======= HERO SECTION (COMPACT & LEGIBLE) ======= */
.explore-hero {
    background-color: #051A0E;
    min-height: 360px;
    padding: 1.5rem 0 3.25rem;
    display: flex;
    align-items: center;
}
.explore-hero-bg {
    position: absolute;
    inset: 0;
    background-size: cover;
    background-position: center 42%;
    opacity: 0.48;
    filter: saturate(1.1) contrast(1.04);
}
.explore-hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(120deg, rgba(5, 26, 14, 0.94) 0%, rgba(11, 41, 24, 0.82) 55%, rgba(22, 101, 52, 0.58) 100%);
}
.explore-batik-corner {
    position: absolute;
    top: 0;
    right: 0;
    width: 240px;
    height: 240px;
    pointer-events: none;
    opacity: 0.65;
    mask-image: radial-gradient(circle at 100% 0%, black 20%, transparent 78%);
    -webkit-mask-image: radial-gradient(circle at 100% 0%, black 20%, transparent 78%);
}
.explore-wave-bottom {
    position: absolute;
    bottom: -1px; left: 0; right: 0;
    height: 56px;
    pointer-events: none;
}
.explore-wave-bottom svg { width: 100%; height: 100%; }

.explore-badge {
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(245, 158, 11, 0.45);
    backdrop-filter: blur(8px);
}
.badge-dot-pulse {
    width: 8px; height: 8px;
    border-radius: 50%;
    background: #FBBF24;
    box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.25);
    animation: pulse-gold 1.8s infinite;
    display: inline-block;
}
@keyframes pulse-gold {
    0%, 100% { box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.25); }
    50% { box-shadow: 0 0 0 6px rgba(251, 191, 36, 0.08); }
}
.explore-hero-title {
    font-size: clamp(1.85rem, 3.6vw, 2.85rem);
    line-height: 1.18;
    letter-spacing: -0.02em;
}
.explore-hero-subtitle {
    font-size: 0.98rem;
    line-height: 1.65;
    max-width: 640px;
}
.text-gradient-gold {
    background: linear-gradient(90deg, #FBBF24, #F59E0B, #FDE68A);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.text-white-75 { color: rgba(255, 255, 255, 0.84) !important; }

/* Search Bar */
.explore-search-form { max-width: 640px; }
.explore-search-bar {
    display: flex;
    align-items: center;
    background: #FFFFFF;
    border-radius: 999px;
    border: 1.5px solid rgba(200, 155, 60, 0.35);
    box-shadow: 0 12px 32px rgba(5, 26, 14, 0.28);
    padding: 5px 5px 5px 18px;
    gap: 10px;
}
.search-icon-wrap { flex-shrink: 0; font-size: 1rem; }
.explore-search-input {
    flex: 1;
    border: none;
    outline: none;
    font-size: 0.93rem;
    background: transparent;
    padding: 7px 0;
    color: #0F172A;
    min-width: 0;
}
.explore-search-input::placeholder { color: #94A3B8; }
.btn-search-hero {
    background: linear-gradient(135deg, #0B2918, #166534);
    color: #FFFFFF;
    border: none;
    border-radius: 999px;
    padding: 10px 22px;
    font-weight: 700;
    font-size: 0.88rem;
    white-space: nowrap;
    transition: all 0.25s ease;
}
.btn-search-hero:hover {
    background: linear-gradient(135deg, #166534, #15803D);
    color: #FFFFFF;
    transform: translateY(-1px);
}

/* Stats */
.explore-stat-item { display: flex; flex-direction: column; }
.explore-stat-num { font-size: 1.35rem; font-weight: 800; color: #FDE68A; line-height: 1.05; }
.explore-stat-label { font-size: 0.72rem; color: rgba(255, 255, 255, 0.72); letter-spacing: 0.4px; margin-top: 2px; }
.explore-stat-divider { width: 1px; background: rgba(255, 255, 255, 0.22); height: 30px; }

/* ======= FILTER CARD & BATIK HAIRLINE ======= */
.explore-filter-card {
    background: linear-gradient(180deg, #FFFFFF 0%, #FCFBF8 100%);
    border: 1.5px solid #D6E0D3;
    border-radius: 1.35rem;
    padding: 1.25rem 1.5rem;
    box-shadow: 0 8px 26px rgba(18, 56, 36, 0.06);
}
.batik-hairline-divider {
    position: relative;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(200, 155, 60, 0.35), transparent);
    display: flex;
    align-items: center;
    justify-content: center;
}
.batik-ornament-center {
    background: #FFFFFF;
    padding: 0 10px;
    line-height: 1;
}

.filter-pill {
    display: inline-flex;
    align-items: center;
    padding: 6px 15px;
    border-radius: 999px;
    font-size: 0.82rem;
    font-weight: 600;
    color: #334155;
    background: #FAF7F0;
    border: 1px solid #E5DEC9;
    text-decoration: none;
    transition: all 0.2s ease;
    white-space: nowrap;
}
.filter-pill:hover {
    border-color: #166534;
    color: #0B2918;
    background: #DCFCE7;
}
.filter-pill.active {
    background: linear-gradient(135deg, #0B2918, #166534);
    color: #FFFFFF;
    border-color: #0B2918;
    box-shadow: 0 4px 12px rgba(11, 41, 24, 0.2);
}

.filter-select-wrap { position: relative; display: inline-flex; align-items: center; }
.filter-select-icon { position: absolute; left: 13px; pointer-events: none; font-size: 0.85rem; }
.filter-select {
    appearance: none;
    padding: 8px 34px 8px 34px;
    border: 1px solid #E5DEC9;
    border-radius: 999px;
    font-size: 0.83rem;
    font-weight: 600;
    color: #0F291A;
    background: #FAF7F0 url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23166534' d='M6 8L1 3h10z'/%3E%3C/svg%3E") no-repeat right 12px center;
    cursor: pointer;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.filter-select:focus { outline: none; border-color: #166534; box-shadow: 0 0 0 3px rgba(22, 101, 52, 0.12); }

/* ======= FEATURED SPOTLIGHT BANNER ======= */
.featured-destination-banner {
    border-radius: 1.5rem;
    overflow: hidden;
    border: 1.5px solid rgba(200, 155, 60, 0.45);
    box-shadow: 0 12px 36px rgba(11, 41, 24, 0.1);
    background: #FFFFFF;
}
.featured-banner-grid {
    display: grid;
    grid-template-columns: 1.15fr 1fr;
    min-height: 290px;
}
@media (max-width: 768px) { .featured-banner-grid { grid-template-columns: 1fr; } }
.featured-banner-img-wrap { position: relative; overflow: hidden; min-height: 230px; background: #E2E8F0; }
.featured-banner-img-wrap img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
.featured-destination-banner:hover .featured-banner-img-wrap img { transform: scale(1.04); }
.featured-banner-overlay { position: absolute; inset: 0; background: linear-gradient(90deg, transparent 55%, rgba(5, 26, 14, 0.22)); }
.featured-banner-badge {
    position: absolute; top: 16px; left: 16px;
    background: linear-gradient(135deg, #D97706, #FBBF24);
    color: #051A0E;
    font-weight: 800;
    font-size: 0.74rem;
    padding: 5px 13px;
    border-radius: 999px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}
.featured-banner-content { padding: 1.85rem 2rem; display: flex; flex-direction: column; justify-content: center; }
.badge-category-mini {
    background: #DCFCE7; color: #166534; font-size: 0.74rem; font-weight: 700;
    padding: 4px 11px; border-radius: 999px;
}

/* ======= DESTINATION CARDS ======= */
.dest-card {
    background: linear-gradient(180deg, #FFFFFF 0%, #FCFBF8 100%);
    border: 1.5px solid #D6E0D3;
    border-radius: 1.35rem;
    overflow: hidden;
    box-shadow: 0 8px 24px rgba(18, 56, 36, 0.06);
    transition: transform 0.3s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.3s ease, border-color 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
}
.dest-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 18px 38px rgba(18, 56, 36, 0.12);
    border-color: #88B899;
}
.dest-card-img-wrap {
    position: relative;
    aspect-ratio: 4 / 3;
    overflow: hidden;
    background: #EDE8DC;
}
.dest-card-img-wrap img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}
.dest-card:hover .dest-card-img-wrap img { transform: scale(1.06); }
.dest-card-img-gradient {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(5, 26, 14, 0.12) 0%, transparent 45%, rgba(5, 26, 14, 0.35) 100%);
    pointer-events: none;
}
.dest-card-category-badge {
    position: absolute; bottom: 12px; left: 12px;
    background: rgba(255, 255, 255, 0.94);
    backdrop-filter: blur(6px);
    font-size: 0.72rem; font-weight: 700;
    color: #0B2918;
    padding: 4px 11px; border-radius: 999px;
    display: flex; align-items: center;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
}
.dest-card-rating-badge {
    position: absolute; top: 12px; right: 12px;
    background: rgba(5, 26, 14, 0.78);
    backdrop-filter: blur(4px);
    color: #FFFFFF; font-size: 0.75rem; font-weight: 700;
    padding: 4px 10px; border-radius: 999px;
    display: flex; align-items: center;
}
.dest-card-featured {
    position: absolute; top: 12px; left: 12px;
    width: 28px; height: 28px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.92);
    color: #D97706;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.95rem;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
}
.dest-card-body {
    padding: 1.25rem;
    display: flex;
    flex-direction: column;
    flex: 1;
}
.dest-card-title {
    font-size: 1.02rem;
    font-weight: 700;
    margin-bottom: 0.45rem;
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.dest-card-title a:hover { color: #166534 !important; }
.dest-card-desc {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    line-height: 1.55;
    flex: 1;
    margin-bottom: 1rem;
}
.dest-card-footer {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    padding-top: 0.8rem;
    border-top: 1px solid #F1EDE4;
    gap: 10px;
}
.dest-price-label { font-size: 0.7rem; color: #64748B; display: block; }
.dest-price { font-size: 1.12rem; color: #0B2918; }
.dest-price-unverified { font-size: 0.72rem; color: #64748B; font-style: italic; line-height: 1.35; }
.btn-sunset-card {
    background: linear-gradient(135deg, #F97316, #EA580C);
    color: #FFFFFF;
    border: none;
    border-radius: 999px;
    padding: 7px 15px;
    font-weight: 700;
    font-size: 0.8rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    white-space: nowrap;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(249, 115, 22, 0.28);
    transition: all 0.25s ease;
}
.btn-sunset-card:hover {
    background: linear-gradient(135deg, #EA580C, #C2410C);
    color: #FFFFFF;
    transform: translateY(-1px);
}
.btn-sunset-sm {
    background: linear-gradient(135deg, #F97316, #EA580C);
    color: #FFFFFF;
    border: none;
    border-radius: 999px;
    padding: 9px 22px;
    font-weight: 700;
    font-size: 0.88rem;
    display: inline-flex;
    align-items: center;
    box-shadow: 0 6px 18px rgba(249, 115, 22, 0.3);
    transition: all 0.25s ease;
}
.btn-sunset-sm:hover { color: #FFFFFF; background: linear-gradient(135deg, #EA580C, #C2410C); transform: translateY(-1px); }

.explore-empty-state {
    max-width: 560px;
    margin: 0 auto;
    background: #FFFFFF;
    border-radius: 1.5rem;
    border: 1px solid rgba(200, 155, 60, 0.25);
    box-shadow: 0 8px 28px rgba(11, 41, 24, 0.06);
}
</style>
@endpush

@endsection
