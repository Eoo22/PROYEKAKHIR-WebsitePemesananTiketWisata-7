@extends('layouts.app')

@section('content')
<div class="py-5 bg-light bg-opacity-50">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h2 class="fw-bold text-dark mb-1">Riwayat Tiket &amp; Pesanan Saya</h2>
                <p class="text-muted mb-0">Kelola pemesanan wisata Anda, cek status pembayaran, dan lihat seluruh kode tiket unik Anda.</p>
            </div>
            <div class="card card-nature-3d px-4 py-3 flex-shrink-0">
                <span class="text-muted d-block" style="font-size: 0.74rem;">Saldo Pengembalian Anda</span>
                <span class="fs-5 fw-bold text-success">Rp {{ number_format(auth()->user()->balance ?? 0, 0, ',', '.') }}</span>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 rounded-4 shadow-sm mb-4">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            </div>
        @endif

        <div class="d-flex flex-column gap-3">
            @forelse($bookings as $booking)
                @php
                    $badgeClass = match($booking->status) {
                        'PAID' => 'bg-success text-white',
                        'WAITING_VERIFICATION' => 'bg-info text-dark',
                        'REJECTED', 'EXPIRED', 'CANCELLED' => 'bg-danger text-white',
                        default => 'bg-warning text-dark',
                    };
                @endphp
                <div class="card card-nature-3d border-0 p-4">
                    <div class="row align-items-center g-3">
                        <div class="col-md-2">
                            <img src="{{ $booking->destination->primaryImage->image_path ?? asset('images/fallback.svg') }}"
                                 class="rounded-3 w-100 object-fit-cover"
                                 style="height: 90px;"
                                 alt="{{ $booking->destination->name }}"
                                 onerror="this.src='{{ asset('images/fallback.svg') }}'">
                        </div>
                        <div class="col-md-5">
                            <span class="badge {{ $badgeClass }} rounded-pill px-3 py-1 mb-2 fw-semibold">
                                {{ $booking->status }}
                            </span>
                            @if($booking->payment_method)
                                <span class="badge bg-light text-dark border rounded-pill px-2 py-1 mb-2">{{ $booking->payment_method }}</span>
                            @endif
                            <h5 class="fw-bold text-dark mb-1">{{ $booking->destination->name }}</h5>
                            <span class="text-muted small d-block">Tanggal: {{ \Carbon\Carbon::parse($booking->visit_date)->translatedFormat('d F Y') }}</span>
                            <span class="text-muted small">Kode Booking: <strong class="text-dark">{{ $booking->booking_code }}</strong></span>
                        </div>
                        <div class="col-md-2 text-md-center">
                            <span class="text-muted d-block small">Total Tagihan:</span>
                            <span class="fw-bold text-success fs-5">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="col-md-3 text-md-end">
                            @if($booking->status === 'PAID')
                                <a href="{{ route('bookings.eticket', $booking->booking_code) }}" class="btn btn-forest rounded-pill px-3 py-2 w-100 mb-1">
                                    <i class="bi bi-ticket-perforated me-1"></i> Detail Tiket ({{ $booking->etickets->count() }})
                                </a>
                            @elseif(in_array($booking->status, ['EXPIRED', 'CANCELLED']))
                                <span class="btn btn-outline-danger rounded-pill px-3 py-2 w-100 disabled">
                                    Batas Waktu Habis
                                </span>
                            @elseif($booking->status === 'REJECTED')
                                <a href="{{ route('bookings.payment', $booking->booking_code) }}" class="btn btn-danger rounded-pill px-3 py-2 w-100 mb-1">
                                    <i class="bi bi-arrow-repeat me-1"></i> Unggah Ulang Bukti
                                </a>
                            @elseif($booking->status === 'WAITING_VERIFICATION')
                                <a href="{{ route('bookings.payment', $booking->booking_code) }}" class="btn btn-outline-info rounded-pill px-3 py-2 w-100">
                                    <i class="bi bi-hourglass-split me-1"></i> Cek Status Bayar
                                </a>
                            @else
                                <a href="{{ route('bookings.payment', $booking->booking_code) }}" class="btn btn-sunset rounded-pill px-3 py-2 w-100 mb-1">
                                    <i class="bi bi-credit-card me-1"></i> Bayar Sekarang
                                </a>
                            @endif
                        </div>
                    </div>

                    @if($booking->status === 'REJECTED')
                        <div class="alert alert-danger small rounded-3 mt-3 mb-0 py-2">
                            @if($booking->rejection_reason)
                                <div><strong>Alasan Penolakan:</strong> {{ $booking->rejection_reason }}</div>
                            @endif
                            @if($booking->refund_amount)
                                <div class="mt-1 fw-semibold text-success">
                                    <i class="bi bi-wallet2 me-1"></i>Saldo sebesar Rp {{ number_format($booking->refund_amount, 0, ',', '.') }} telah dikembalikan otomatis ke akun Anda.
                                </div>
                            @endif
                        </div>
                    @endif

                    @if($booking->status === 'PAID' && $booking->etickets->isNotEmpty())
                        <div class="mt-3 pt-3 border-top">
                            <div class="small fw-bold text-dark mb-2">
                                <i class="bi bi-ticket-detailed text-success me-1"></i>
                                Daftar Kode Tiket Unik ({{ $booking->etickets->count() }} lembar — validasi satu per satu di loket):
                            </div>
                            <div class="row g-2">
                                @foreach($booking->etickets as $idx => $ticket)
                                    <div class="col-md-4 col-sm-6">
                                        <div class="p-2 px-3 rounded-3 border bg-light d-flex justify-content-between align-items-center small">
                                            <div>
                                                <div class="fw-bold text-success">{{ $ticket->ticket_code }}</div>
                                                <div class="text-muted" style="font-size: 0.72rem;">Tiket #{{ $idx + 1 }}</div>
                                            </div>
                                            <span class="badge {{ $ticket->status === 'VALID' ? 'bg-success' : 'bg-secondary' }} rounded-pill">
                                                {{ $ticket->status }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @empty
                <div class="card card-nature-3d border-0 p-5 text-center">
                    <i class="bi bi-ticket-perforated text-muted fs-1 d-block mb-3"></i>
                    <h5 class="fw-bold text-dark">Belum Ada Pemesanan</h5>
                    <p class="text-muted small mb-4">Anda belum pernah melakukan pemesanan tiket wisata di Travelinsa.</p>
                    <a href="{{ route('destinations.index') }}" class="btn btn-forest rounded-pill px-4 align-self-center">
                        Mulai Jelajahi Destinasi
                    </a>
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $bookings->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
