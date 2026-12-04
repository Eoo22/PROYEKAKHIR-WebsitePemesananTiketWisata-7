@extends('layouts.app')

@section('content')
<div class="py-4" style="background-color: #FAF7F0;">
    <div class="container">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('destinations.index') }}" class="text-success text-decoration-none">Jelajah Wisata</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $destination->name }}</li>
            </ol>
        </nav>

        <div class="row g-4">
            <!-- Left Column: Media & Information -->
            <div class="col-lg-8">
                <!-- Main Cover Image -->
                <div class="position-relative mb-4 rounded-4 overflow-hidden shadow-lg" style="background: #EDE8DC;">
                    <img src="{{ $destination->primaryImage->image_path ?? asset('images/fallback.svg') }}"
                         class="w-100 object-fit-cover"
                         style="max-height: 480px; min-height: 280px;"
                         alt="{{ $destination->name }}"
                         onerror="this.src='{{ asset('images/fallback.svg') }}'">

                    <div class="position-absolute top-0 start-0 m-3 d-flex flex-wrap gap-2">
                        <span class="badge bg-white text-success rounded-pill px-3 py-2 fw-semibold shadow-sm">
                            <i class="bi {{ $destination->category->icon ?? 'bi-tree' }} me-1"></i>
                            {{ $destination->category->name }}
                        </span>
                        @if(!$destination->isOpen())
                            <span class="badge bg-danger text-white rounded-pill px-3 py-2 fw-bold shadow-sm">
                                <i class="bi bi-door-closed-fill me-1"></i> Tutup Sementara
                            </span>
                        @else
                            <span class="badge bg-success text-white rounded-pill px-3 py-2 fw-semibold shadow-sm">
                                <i class="bi bi-door-open-fill me-1"></i> Buka
                            </span>
                        @endif
                    </div>

                    <div class="position-absolute bottom-0 end-0 m-3">
                        <span class="badge bg-dark bg-opacity-75 text-warning rounded-pill px-3 py-2 fw-bold shadow-sm">
                            <i class="bi bi-star-fill text-warning me-1"></i>{{ $destination->average_rating }} Rating
                        </span>
                    </div>
                </div>

                <!-- Title & Meta -->
                <div class="card card-nature-3d border-0 p-4 mb-4">
                    <h1 class="h2 fw-bold text-dark mb-2">{{ $destination->name }}</h1>
                    <div class="d-flex flex-wrap align-items-center gap-3 text-muted small mb-4">
                        <div><i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $destination->address }}</div>
                        <div><i class="bi bi-clock-fill text-primary me-1"></i>{{ $destination->opening_hours }}</div>
                        <div><i class="bi bi-ticket-detailed-fill text-success me-1"></i>Kuota Harian: {{ $destination->default_quota }} orang</div>
                    </div>

                    <h5 class="fw-bold text-dark mb-3">Deskripsi Destinasi</h5>
                    <p class="text-secondary leading-relaxed mb-0" style="white-space: pre-line;">
                        {{ $destination->description }}
                    </p>
                </div>

                <!-- Ticket Packages Selection -->
                <div class="card card-nature-3d border-0 p-4 mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <h5 class="fw-bold text-dark mb-0">
                            <i class="bi bi-tags-fill text-success me-2"></i>Pilihan Paket Tiket Masuk
                        </h5>
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1 small">
                            Tarif Terverifikasi
                        </span>
                    </div>

                    <div class="d-flex flex-column gap-3">
                        @forelse($destination->ticketPackages as $package)
                            <div class="p-3 rounded-4 border bg-light bg-opacity-50 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                                <div>
                                    <h6 class="fw-bold text-dark mb-1">{{ $package->name }}</h6>
                                    <p class="text-muted small mb-0">{{ $package->description }}</p>
                                </div>
                                <div class="text-md-end flex-shrink-0">
                                    <span class="text-muted d-block small">Harga Satuan</span>
                                    <span class="fw-bold text-success fs-5">Rp {{ number_format($package->price, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        @empty
                            <div class="p-3 rounded-4 border bg-warning bg-opacity-10 text-dark small">
                                <i class="bi bi-info-circle-fill text-warning me-2"></i>
                                Harga dapat berubah, silakan konfirmasi kepada pengelola. Pemesanan tiket daring untuk destinasi ini belum tersedia secara langsung atau akses masuk kawasan bersifat gratis.
                            </div>
                        @endforelse
                    </div>

                    <p class="text-muted small mt-3 mb-0">
                        <i class="bi bi-info-circle me-1"></i>
                        Harga dapat berubah sewaktu-waktu sesuai kebijakan pengelola resmi destinasi setempat.
                    </p>
                </div>

                <!-- Reviews Section -->
                <div class="card card-nature-3d border-0 p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h5 class="fw-bold text-dark mb-0"><i class="bi bi-chat-quote-fill text-warning me-2"></i>Ulasan Pengunjung</h5>
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1">{{ $destination->reviews->count() }} Ulasan</span>
                    </div>

                    @if(session('review_success'))
                        <div class="alert alert-success small rounded-3 py-2">{{ session('review_success') }}</div>
                    @endif
                    @error('review')
                        <div class="alert alert-danger small rounded-3 py-2">{{ $message }}</div>
                    @enderror

                    @auth
                        @if(auth()->user()->hasRole('Pelanggan') && !auth()->user()->hasAnyRole(['Admin', 'Pengelola Wisata']))
                            @if($eligibleReviewBookings->isNotEmpty())
                                <form action="{{ route('reviews.store', $destination->id) }}" method="POST" class="p-3 rounded-4 border bg-light bg-opacity-50 mb-4">
                                    @csrf
                                    <h6 class="fw-bold text-dark mb-2">Tulis Ulasan &amp; Rating Anda</h6>
                                    <div class="row g-2 mb-2">
                                        <div class="col-md-7">
                                            <label class="form-label small fw-semibold text-muted mb-1">Pilih Pesanan Lunas</label>
                                            <select name="booking_id" class="form-select form-select-sm" required>
                                                @foreach($eligibleReviewBookings as $eb)
                                                    <option value="{{ $eb->id }}" {{ old('booking_id') == $eb->id ? 'selected' : '' }}>
                                                        {{ $eb->booking_code }} ({{ \Carbon\Carbon::parse($eb->visit_date)->format('d/m/Y') }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label small fw-semibold text-muted mb-1">Rating Bintang</label>
                                            <select name="rating" class="form-select form-select-sm" required>
                                                @for($r = 5; $r >= 1; $r--)
                                                    <option value="{{ $r }}" {{ (int) old('rating', 5) === $r ? 'selected' : '' }}>{{ $r }} Bintang</option>
                                                @endfor
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-2">
                                        <textarea name="comment" rows="2" class="form-control form-control-sm" placeholder="Bagikan pengalaman wisata Anda (min. 5 karakter)..." required>{{ old('comment') }}</textarea>
                                    </div>
                                    <button type="submit" class="btn btn-sm btn-forest rounded-pill px-3 fw-semibold">
                                        <i class="bi bi-send me-1"></i> Kirim Ulasan
                                    </button>
                                </form>
                            @else
                                <div class="alert alert-light border small rounded-3 py-2 mb-3 text-muted">
                                    <i class="bi bi-info-circle me-1"></i> Ulasan hanya dapat diberikan oleh pelanggan yang memiliki pemesanan lunas/tervalidasi pada destinasi ini (1 ulasan per pesanan).
                                </div>
                            @endif
                        @else
                            <div class="alert alert-light border small rounded-3 py-2 mb-3 text-muted">
                                <i class="bi bi-eye me-1"></i> Mode pantau ulasan (hanya Pelanggan tervalidasi yang dapat mengirim ulasan).
                            </div>
                        @endif
                    @endauth

                    <div class="d-flex flex-column gap-3">
                        @forelse($destination->reviews as $review)
                            <div class="p-3 border-bottom">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center fw-bold small" style="width: 34px; height: 34px;">
                                            {{ strtoupper(substr($review->user->name ?? 'U', 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark small">{{ $review->user->name ?? 'Wisatawan' }}</div>
                                            <div class="text-muted" style="font-size: 0.7rem;">{{ $review->created_at->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                    <div class="text-warning small">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}"></i>
                                        @endfor
                                    </div>
                                </div>
                                <p class="text-secondary small mb-0">{{ $review->comment }}</p>
                            </div>
                        @empty
                            <p class="text-muted small mb-0">Belum ada ulasan untuk destinasi ini. Jadilah yang pertama memberikan ulasan setelah berkunjung!</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Right Column: Booking Widget Floating Form -->
            <div class="col-lg-4">
                <div class="card card-nature-3d border-0 p-4 sticky-top shadow-lg" style="top: 100px;">
                    @if($destination->default_price > 0 && $destination->ticketPackages->isNotEmpty())
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="text-muted small">Mulai dari</span>
                            <span class="h4 fw-bold text-success mb-0">Rp {{ number_format($destination->default_price, 0, ',', '.') }}</span>
                        </div>
                        <hr class="my-2">

                        @if($errors->any())
                            <div class="alert alert-danger small rounded-3 py-2 mt-2">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        @if(!$destination->isOpen())
                            <div class="alert alert-danger small rounded-3 py-3 mt-3 mb-0">
                                <div class="fw-bold mb-1"><i class="bi bi-door-closed-fill me-1"></i> Destinasi Sedang Tutup Sementara</div>
                                <p class="mb-0">{{ $destination->closed_note ?: 'Pemesanan tiket dinonaktifkan sementara oleh pengelola hingga destinasi dibuka kembali.' }}</p>
                            </div>
                        @else
                            @auth
                                @if(!auth()->user()->hasRole('Pelanggan') || auth()->user()->hasAnyRole(['Admin', 'Pengelola Wisata']))
                                    <div class="alert alert-warning small rounded-3 py-3 mt-3 mb-0 text-center">
                                        <i class="bi bi-shield-lock me-1"></i> Hanya akun <strong>Pelanggan</strong> yang diperbolehkan melakukan pemesanan tiket.
                                    </div>
                                @else
                                    <!-- Booking Form -->
                                    <form action="{{ route('bookings.store') }}" method="POST" id="booking-form">
                                        @csrf
                                        <input type="hidden" name="destination_id" value="{{ $destination->id }}">

                                        <div class="mb-3 mt-3">
                                            <label class="form-label small fw-semibold text-muted">Tanggal Kunjungan</label>
                                            <input type="date" name="visit_date" class="form-control" min="{{ date('Y-m-d') }}" value="{{ old('visit_date', date('Y-m-d', strtotime('+1 day'))) }}" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-muted">Pilih Paket Tiket</label>
                                            <select name="ticket_package_id" id="ticket-package-select" class="form-select" required>
                                                @foreach($destination->ticketPackages as $pkg)
                                                    <option value="{{ $pkg->id }}" data-price="{{ $pkg->price }}" {{ old('ticket_package_id') == $pkg->id ? 'selected' : '' }}>
                                                        {{ $pkg->name }} - Rp {{ number_format($pkg->price, 0, ',', '.') }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold text-muted">Jumlah Tiket (Maks. 5 tiket/transaksi)</label>
                                            <input type="number" name="quantity" id="quantity-input" class="form-control" min="1" max="5" value="{{ old('quantity', 1) }}" required>
                                        </div>

                                        <!-- Data Wajib Setiap Penumpang -->
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold text-dark d-flex justify-content-between align-items-center">
                                                <span>Data Wajib Penumpang</span>
                                                <span class="badge bg-success bg-opacity-10 text-success">Per Lembar Tiket</span>
                                            </label>
                                            <div id="passengers-container" class="d-flex flex-column gap-2"></div>
                                        </div>

                                        <div class="bg-light p-3 rounded-3 mb-4">
                                            <div class="d-flex justify-content-between small text-muted mb-1">
                                                <span>Subtotal Tiket:</span>
                                                <span id="summary-subtotal" class="fw-semibold text-dark">Rp 0</span>
                                            </div>
                                            <div class="d-flex justify-content-between small text-muted mb-2">
                                                <span>Biaya Layanan Sistem:</span>
                                                <span class="fw-semibold text-dark">Rp 3.000</span>
                                            </div>
                                            <hr class="my-2">
                                            <div class="d-flex justify-content-between fw-bold text-dark">
                                                <span>Total Tagihan:</span>
                                                <span id="summary-total" class="text-success fs-5">Rp 0</span>
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-sunset w-100 py-3 fw-bold">
                                            <i class="bi bi-ticket-perforated-fill me-1"></i> Pesan Tiket Sekarang
                                        </button>
                                    </form>
                                @endif
                            @else
                                <div class="mt-3">
                                    <p class="text-muted small mb-3">Masuk dengan akun Pelanggan untuk memilih jadwal kunjungan dan memesan tiket.</p>
                                    <a href="{{ route('login') }}" class="btn btn-forest w-100 py-3 fw-bold">
                                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk untuk Memesan
                                    </a>
                                </div>
                            @endauth
                        @endif
                    @else
                        <div class="text-center py-2">
                            <div class="d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning rounded-circle mb-3" style="width: 56px; height: 56px;">
                                <i class="bi bi-info-circle-fill fs-3"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-2">Informasi Harga Tiket</h6>
                            <p class="text-muted small mb-4">
                                Harga dapat berubah, silakan konfirmasi kepada pengelola destinasi atau operator setempat sebelum berkunjung.
                            </p>
                            <a href="{{ route('help.index') }}" class="btn btn-forest w-100 py-2 fw-semibold rounded-pill">
                                <i class="bi bi-headset me-1"></i> Hubungi Pusat Bantuan
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Related Destinations --}}
        @if($relatedDestinations->isNotEmpty())
            <div class="mt-5 pt-4 border-top">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold text-dark mb-1">Destinasi Serupa Lainnya</h4>
                        <p class="text-muted small mb-0">Rekomendasi wisata Nusantara dalam kategori yang sama</p>
                    </div>
                    <a href="{{ route('destinations.index', ['category_id' => $destination->category_id]) }}" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold">
                        Lihat Semua
                    </a>
                </div>
                <div class="row g-4">
                    @foreach($relatedDestinations as $relDest)
                        <x-destination-card :destination="$relDest" />
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const pkgSelect = document.getElementById('ticket-package-select');
    const qtyInput = document.getElementById('quantity-input');
    const subtotalEl = document.getElementById('summary-subtotal');
    const totalEl = document.getElementById('summary-total');
    const passengersContainer = document.getElementById('passengers-container');

    const oldPassengers = @json(old('passengers', []));
    const defaultUser = {
        full_name: @json(auth()->user()?->name ?? ''),
        email: @json(auth()->user()?->email ?? ''),
        phone: @json(auth()->user()?->phone ?? ''),
    };

    function escapeHtml(str) {
        return String(str ?? '').replace(/[&<>"']/g, function (m) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[m];
        });
    }

    function renderPassengers(qty) {
        if (!passengersContainer) return;
        const currentValues = {};
        passengersContainer.querySelectorAll('[data-p-idx]').forEach(card => {
            const i = card.getAttribute('data-p-idx');
            currentValues[i] = {
                full_name: card.querySelector(`[name="passengers[${i}][full_name]"]`)?.value || '',
                phone: card.querySelector(`[name="passengers[${i}][phone]"]`)?.value || '',
                email: card.querySelector(`[name="passengers[${i}][email]"]`)?.value || '',
                nik: card.querySelector(`[name="passengers[${i}][nik]"]`)?.value || '',
            };
        });

        let html = '';
        for (let i = 0; i < qty; i++) {
            const prev = currentValues[i] || oldPassengers[i] || (i === 0 ? defaultUser : {});
            html += `
                <div class="p-3 rounded-3 border bg-light bg-opacity-50" data-p-idx="${i}">
                    <div class="fw-bold small text-success mb-2">Penumpang Tiket #${i + 1}</div>
                    <div class="mb-2">
                        <input type="text" name="passengers[${i}][full_name]" class="form-control form-control-sm"
                            placeholder="Nama Lengkap sesuai KTP" value="${escapeHtml(prev.full_name)}" required>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <input type="text" name="passengers[${i}][phone]" class="form-control form-control-sm"
                                placeholder="No. HP (08...)" value="${escapeHtml(prev.phone)}" required>
                        </div>
                        <div class="col-6">
                            <input type="email" name="passengers[${i}][email]" class="form-control form-control-sm"
                                placeholder="Email" value="${escapeHtml(prev.email)}" required>
                        </div>
                    </div>
                    <div>
                        <input type="text" name="passengers[${i}][nik]" class="form-control form-control-sm"
                            placeholder="NIK (16 digit angka)" value="${escapeHtml(prev.nik)}"
                            maxlength="16" minlength="16" pattern="\\d{16}" inputmode="numeric" required>
                    </div>
                </div>
            `;
        }
        passengersContainer.innerHTML = html;
    }

    function calculate() {
        if (!pkgSelect) return;
        const selectedOption = pkgSelect.options[pkgSelect.selectedIndex];
        const price = parseFloat(selectedOption?.getAttribute('data-price') || 0);
        const qty = Math.min(5, Math.max(1, parseInt(qtyInput?.value || 1)));
        if (qtyInput && parseInt(qtyInput.value || 1) !== qty) {
            qtyInput.value = qty;
        }
        const subtotal = price * qty;
        const fee = 3000;
        const total = subtotal + fee;

        subtotalEl.innerText = 'Rp ' + subtotal.toLocaleString('id-ID');
        totalEl.innerText = 'Rp ' + total.toLocaleString('id-ID');
        renderPassengers(qty);
    }

    if (pkgSelect && qtyInput) {
        pkgSelect.addEventListener('change', calculate);
        qtyInput.addEventListener('input', calculate);
        calculate();
    }
});
</script>
@endpush
@endsection
