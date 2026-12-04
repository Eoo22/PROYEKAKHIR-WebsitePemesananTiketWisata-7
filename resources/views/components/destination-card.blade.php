@props(['destination'])

<div class="col-lg-4 col-md-6 mb-4">
    <div class="destination-card-pro">
        <!-- Photo Container with 4:3 Proportion -->
        <a href="{{ route('destinations.show', $destination->slug) }}" class="destination-card-img-wrapper d-block text-decoration-none">
            <img src="{{ $destination->primaryImage->image_path ?? asset('images/fallback.svg') }}"
                 alt="{{ $destination->name }}"
                 loading="lazy"
                 onerror="this.src='{{ asset('images/fallback.svg') }}'">

            <!-- Category Badge Floating -->
            <div class="badge-tag-category">
                <i class="bi {{ $destination->category->icon ?? 'bi-geo-alt' }} me-1 text-success"></i>
                {{ $destination->category->name ?? 'Wisata' }}
            </div>

            <!-- Rating & Status Badge Floating -->
            <div class="badge-tag-rating d-flex align-items-center gap-1">
                @if(!$destination->isOpen())
                    <span class="badge bg-danger text-white rounded-pill me-1" style="font-size:0.68rem;">Tutup Sementara</span>
                @endif
                <i class="bi bi-star-fill text-warning"></i>
                <span>{{ number_format($destination->average_rating, 1) }}</span>
            </div>
        </a>

        <!-- Card Content Body -->
        <div class="card-body p-4 d-flex flex-column flex-grow-1">
            <!-- Location Pin -->
            <div class="d-flex align-items-center text-muted small mb-2">
                <i class="bi bi-geo-alt-fill text-danger me-1 flex-shrink-0"></i>
                <span class="text-truncate">{{ $destination->city->name ?? '' }}, {{ $destination->province->name ?? '' }}</span>
            </div>

            <!-- Destination Title -->
            <h5 class="fw-bold mb-2">
                <a href="{{ route('destinations.show', $destination->slug) }}" class="text-decoration-none text-dark hover-emerald" style="display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;">
                    {{ $destination->name }}
                </a>
            </h5>

            <!-- Short Description -->
            <p class="text-muted small mb-4 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.55;">
                {{ $destination->description }}
            </p>

            <!-- Bottom Price & CTA Area -->
            <div class="pt-3 border-top mt-auto d-flex align-items-end justify-content-between gap-2">
                <div class="flex-grow-1">
                    <span class="text-muted d-block small" style="font-size: 0.72rem; letter-spacing: 0.3px;">Mulai dari</span>
                    @if($destination->default_price > 0)
                        <div class="d-flex align-items-baseline gap-1">
                            <span class="fw-bold fs-5" style="color: #0F3822;">Rp {{ number_format($destination->default_price, 0, ',', '.') }}</span>
                            <span class="text-muted small" style="font-size: 0.75rem;">/orang</span>
                        </div>
                    @else
                        <span class="text-muted small fst-italic" style="font-size: 0.74rem; line-height: 1.35; display: block;">
                            Harga dapat berubah, silakan konfirmasi kepada pengelola
                        </span>
                    @endif
                </div>
                <a href="{{ route('destinations.show', $destination->slug) }}" class="btn btn-sunset rounded-pill px-3 py-2 small fw-bold flex-shrink-0">
                    Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>
