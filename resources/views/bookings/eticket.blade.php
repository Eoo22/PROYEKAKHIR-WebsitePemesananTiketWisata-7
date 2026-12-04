@extends('layouts.app')

@section('content')
<div class="py-5 bg-light bg-opacity-50">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Header Banner -->
                <div class="card card-nature-3d border-0 p-4 mb-4 text-center">
                    <div class="d-inline-flex align-items-center justify-content-center bg-success text-white rounded-circle mx-auto mb-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-check-lg fs-2"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">E-Ticket Digital Resmi</h3>
                    <p class="text-muted small mb-0">
                        Tunjukkan kode tiket unik di bawah ini kepada petugas gerbang masuk untuk divalidasi satu per satu.
                    </p>
                </div>

                @if(session('success'))
                    <div class="alert alert-success border-0 rounded-4 shadow-sm mb-4">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    </div>
                @endif

                <!-- Ticket Cards (Tanpa QR Code) -->
                @foreach($booking->etickets as $idx => $ticket)
                    <div class="card card-nature-3d border-0 p-4 mb-4 position-relative overflow-hidden">
                        <div class="row align-items-center g-4">
                            <!-- Left: Details -->
                            <div class="col-md-7 border-md-end pe-md-4">
                                <span class="badge {{ $ticket->status === 'VALID' ? 'bg-success bg-opacity-10 text-success' : 'bg-secondary bg-opacity-10 text-secondary' }} fw-bold px-3 py-1 rounded-pill mb-2">
                                    TIKET #{{ $idx + 1 }} • STATUS: {{ $ticket->status }}
                                </span>
                                <h4 class="fw-bold text-dark mb-1">{{ $booking->destination->name }}</h4>
                                <p class="text-muted small mb-3"><i class="bi bi-geo-alt me-1 text-danger"></i>{{ $booking->destination->address }}</p>

                                <div class="row g-2 small mb-2">
                                    <div class="col-6">
                                        <span class="text-muted d-block">Pemegang Tiket:</span>
                                        <span class="fw-bold text-dark">{{ $ticket->visitor_name }}</span>
                                        @if($ticket->visitor_identity)
                                            <span class="text-muted d-block" style="font-size:0.72rem;">NIK: {{ $ticket->visitor_identity }}</span>
                                        @endif
                                    </div>
                                    <div class="col-6">
                                        <span class="text-muted d-block">Tanggal Kunjungan:</span>
                                        <span class="fw-bold text-dark">{{ \Carbon\Carbon::parse($booking->visit_date)->translatedFormat('d F Y') }}</span>
                                    </div>
                                    <div class="col-6">
                                        <span class="text-muted d-block">Kode Booking:</span>
                                        <span class="fw-bold text-dark">{{ $booking->booking_code }}</span>
                                    </div>
                                    <div class="col-6">
                                        <span class="text-muted d-block">Metode Bayar:</span>
                                        <span class="fw-bold text-dark">{{ $booking->payment_method ?? strtoupper($booking->payment->payment_type ?? '-') }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Right: Unique Ticket Code Box (Tanpa QR Code) -->
                            <div class="col-md-5 text-center">
                                <div class="p-4 bg-success bg-opacity-10 rounded-4 border border-success border-opacity-25">
                                    <span class="text-muted d-block small text-uppercase fw-semibold mb-1">Kode Tiket Unik</span>
                                    <div class="fs-4 fw-extrabold text-success font-monospace tracking-wide">{{ $ticket->ticket_code }}</div>
                                    <span class="badge bg-white text-dark border mt-2">Validasi di Loket Masuk</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="text-center mt-4">
                    <button onclick="window.print()" class="btn btn-outline-success rounded-pill px-4 me-2">
                        <i class="bi bi-printer me-1"></i> Cetak / Simpan PDF
                    </button>
                    <a href="{{ route('customer.bookings') }}" class="btn btn-forest rounded-pill px-4">
                        Kembali ke Tiket Saya
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
