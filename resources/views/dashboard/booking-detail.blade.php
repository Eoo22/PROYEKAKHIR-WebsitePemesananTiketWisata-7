@extends('layouts.app')

@section('content')
<div class="py-5 bg-light bg-opacity-50">
    <div class="container">
        <div class="mb-4 d-flex justify-content-between align-items-center">
            <div>
                <span class="badge bg-danger text-white rounded-pill px-3 py-1 mb-2">Khusus Super Admin</span>
                <h3 class="fw-bold text-dark mb-0">Detail Pesanan &amp; Data Penumpang</h3>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard Admin
            </a>
        </div>

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="card card-nature-3d border-0 p-4 h-100">
                    <h5 class="fw-bold text-dark mb-3">Ringkasan Transaksi</h5>
                    <div class="small d-flex flex-column gap-2">
                        <div class="d-flex justify-content-between"><span class="text-muted">Kode Booking:</span><strong>{{ $booking->booking_code }}</strong></div>
                        <div class="d-flex justify-content-between"><span class="text-muted">Status:</span><span class="badge bg-dark">{{ $booking->status }}</span></div>
                        <div class="d-flex justify-content-between"><span class="text-muted">Destinasi:</span><strong>{{ $booking->destination->name }}</strong></div>
                        <div class="d-flex justify-content-between"><span class="text-muted">Tanggal Kunjungan:</span><strong>{{ \Carbon\Carbon::parse($booking->visit_date)->format('d/m/Y') }}</strong></div>
                        <div class="d-flex justify-content-between"><span class="text-muted">Pemesan Akun:</span><strong>{{ $booking->customer_name }} ({{ $booking->customer_email }})</strong></div>
                        <div class="d-flex justify-content-between"><span class="text-muted">Metode Bayar:</span><strong>{{ $booking->payment_method ?? '-' }}</strong></div>
                        <div class="d-flex justify-content-between"><span class="text-muted">Total Bayar:</span><strong class="text-success">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</strong></div>
                    </div>

                    @if($booking->rejection_reason || $booking->refund_amount)
                        <div class="alert alert-danger small rounded-3 mt-3 mb-0">
                            @if($booking->rejection_reason)
                                <div><strong>Alasan Penolakan Terakhir:</strong> {{ $booking->rejection_reason }}</div>
                            @endif
                            @if($booking->refund_amount)
                                <div class="text-success fw-semibold mt-1">
                                    Saldo pelanggan dikembalikan otomatis: Rp {{ number_format($booking->refund_amount, 0, ',', '.') }}
                                </div>
                            @endif
                        </div>
                    @endif

                    @if($booking->payment_proof_url)
                        <div class="mt-3 pt-3 border-top">
                            <div class="small fw-semibold text-muted mb-2">Bukti Pembayaran Terunggah:</div>
                            <a href="{{ $booking->payment_proof_url }}" target="_blank">
                                <img src="{{ $booking->payment_proof_url }}" alt="Bukti Bayar" class="img-fluid rounded-3 border" style="max-height: 240px;">
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card card-nature-3d border-0 p-4 mb-4">
                    <h5 class="fw-bold text-dark mb-3">
                        <i class="bi bi-person-vcard-fill text-success me-2"></i>Data Penumpang Per Tiket (Akses Terbatas Admin)
                    </h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Nama Lengkap</th>
                                    <th>No. HP</th>
                                    <th>Email</th>
                                    <th>NIK (16 Digit)</th>
                                    <th>Kode Tiket</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($booking->passengers as $p)
                                    <tr>
                                        <td class="fw-bold">{{ $p->ticket_number }}</td>
                                        <td class="fw-semibold">{{ $p->full_name }}</td>
                                        <td>{{ $p->phone }}</td>
                                        <td>{{ $p->email }}</td>
                                        <td class="font-monospace fw-bold text-dark">{{ $p->nik }}</td>
                                        <td>
                                            @if($p->eticket)
                                                <span class="badge bg-success">{{ $p->eticket->ticket_code }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-3">Belum ada data penumpang terpisah untuk transaksi ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if($booking->etickets->isNotEmpty())
                    <div class="card card-nature-3d border-0 p-4">
                        <h6 class="fw-bold text-dark mb-2">Daftar E-Ticket Terbit</h6>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($booking->etickets as $t)
                                <span class="badge bg-light text-dark border p-2">{{ $t->ticket_code }} — {{ $t->visitor_name }} ({{ $t->status }})</span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
