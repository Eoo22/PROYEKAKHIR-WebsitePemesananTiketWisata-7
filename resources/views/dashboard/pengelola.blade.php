@extends('layouts.app')

@section('content')
<div class="py-5 bg-light bg-opacity-50">
    <div class="container">
        <!-- Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
            <div>
                <span class="badge bg-success text-white rounded-pill px-3 py-1 mb-2">Panel Pengelola Wisata</span>
                <h2 class="fw-bold text-dark mb-1">Manajemen Wisata Milik Saya</h2>
                <p class="text-muted small mb-0">Kelola destinasi, status buka/tutup, verifikasi pembayaran, dan validasi kode tiket masuk.</p>
            </div>
            <div class="mt-3 mt-md-0 d-flex gap-2">
                <a href="{{ route('pengelola.destinations.create') }}" class="btn btn-forest-3d fw-bold rounded-pill px-4">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Destinasi Baru
                </a>
                <button class="btn btn-warning fw-bold rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#scanModal">
                    <i class="bi bi-ticket-perforated me-1"></i> Validasi Kode Tiket
                </button>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success rounded-4 border-0 shadow-sm mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4">{{ $errors->first() }}</div>
        @endif

        <!-- Metric Stat Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="card card-nature-3d border-0 p-4">
                    <span class="text-muted small d-block">Tiket Terjual Lunas / PAID (Destinasi Anda)</span>
                    <h3 class="fw-bold text-dark mb-0">{{ $ticketsSold }} Tiket ({{ $totalBookings }} Transaksi)</h3>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-nature-3d border-0 p-4">
                    <span class="text-muted small d-block">Pendapatan Lunas (Destinasi Anda)</span>
                    <h3 class="fw-bold text-success mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <!-- Payment Verification Queue -->
        <div class="card card-nature-3d border-0 p-4 mb-4">
            <h5 class="fw-bold text-dark mb-3">
                <i class="bi bi-shield-check me-2 text-warning"></i>Verifikasi Pembayaran Manual ({{ $pendingVerifications->count() }})
            </h5>
            @if($pendingVerifications->isEmpty())
                <p class="text-muted small mb-0">Tidak ada pembayaran yang menunggu verifikasi saat ini.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode Booking</th>
                                <th>Pelanggan</th>
                                <th>Destinasi</th>
                                <th>Metode</th>
                                <th>Total</th>
                                <th>Bukti Bayar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendingVerifications as $pv)
                                <tr>
                                    <td class="fw-bold text-success">{{ $pv->booking_code }}</td>
                                    <td>{{ $pv->customer_name }}</td>
                                    <td>{{ $pv->destination->name }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $pv->payment_method ?? '-' }}</span></td>
                                    <td class="fw-bold">Rp {{ number_format($pv->total_amount, 0, ',', '.') }}</td>
                                    <td>
                                        @if($pv->payment_proof_url)
                                            <a href="{{ $pv->payment_proof_url }}" target="_blank" class="d-inline-block">
                                                <img src="{{ $pv->payment_proof_url }}" alt="Bukti {{ $pv->booking_code }}" class="rounded-2 border object-fit-cover" style="width: 60px; height: 42px;">
                                            </a>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1 align-items-center">
                                            <form action="{{ route('dashboard.bookings.verify', $pv->booking_code) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 fw-semibold">
                                                    <i class="bi bi-check2-circle me-1"></i>Setujui
                                                </button>
                                            </form>
                                            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-semibold"
                                                data-bs-toggle="collapse" data-bs-target="#reject-pengelola-{{ $pv->id }}">
                                                <i class="bi bi-x-circle me-1"></i>Tolak
                                            </button>
                                        </div>
                                        <div class="collapse mt-2" id="reject-pengelola-{{ $pv->id }}">
                                            <form action="{{ route('dashboard.bookings.reject', $pv->booking_code) }}" method="POST" class="d-flex gap-1">
                                                @csrf
                                                <input type="text" name="rejection_reason" class="form-control form-control-sm" placeholder="Alasan penolakan (min. 5 karakter)..." required minlength="5">
                                                <button type="submit" class="btn btn-sm btn-danger">Kirim</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- Managed Destinations (CRUD + Buka / Tutup) -->
        <div class="card card-nature-3d border-0 p-4 mb-4">
            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-geo-alt-fill text-success me-2"></i>Daftar Destinasi Kewenangan Anda ({{ $destinations->count() }})</h5>
            <div class="row g-3">
                @foreach($destinations as $dest)
                    <div class="col-md-6">
                        <div class="border rounded-4 p-3 d-flex flex-column gap-3 h-100 bg-white">
                            <div class="d-flex gap-3 align-items-center">
                                <img src="{{ $dest->primaryImage->image_path ?? asset('images/fallback.svg') }}"
                                     class="rounded-3 object-fit-cover flex-shrink-0"
                                     style="width: 78px; height: 78px;"
                                     alt="{{ $dest->name }}"
                                     onerror="this.src='{{ asset('images/fallback.svg') }}'">
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <h6 class="fw-bold text-dark mb-1">{{ $dest->name }}</h6>
                                        <span class="badge {{ $dest->isOpen() ? 'bg-success' : 'bg-danger' }} rounded-pill">
                                            {{ $dest->isOpen() ? 'Buka' : 'Tutup Sementara' }}
                                        </span>
                                    </div>
                                    <span class="badge bg-light text-muted border mb-1">Kuota: {{ $dest->default_quota }} orang</span>
                                    <div class="text-success fw-bold small">Harga: Rp {{ number_format($dest->default_price, 0, ',', '.') }}</div>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap gap-2 pt-2 border-top mt-auto">
                                <form action="{{ route('pengelola.destinations.toggle-status', $dest->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $dest->isOpen() ? 'btn-outline-warning text-dark' : 'btn-outline-success' }} rounded-pill px-3">
                                        {{ $dest->isOpen() ? 'Tutup Sementara' : 'Buka Kembali' }}
                                    </button>
                                </form>
                                <a href="{{ route('pengelola.destinations.edit', $dest->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                    <i class="bi bi-pencil me-1"></i>Edit
                                </a>
                                <form action="{{ route('pengelola.destinations.destroy', $dest->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus destinasi {{ $dest->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                        <i class="bi bi-trash me-1"></i>Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Reviews (Read-Only) -->
        <div class="card card-nature-3d border-0 p-4 mb-4">
            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-chat-quote-fill text-warning me-2"></i>Ulasan Pengunjung (Mode Pantau)</h5>
            @if($destinationReviews->isEmpty())
                <p class="text-muted small mb-0">Belum ada ulasan pengunjung pada destinasi Anda.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>Destinasi</th>
                                <th>Pelanggan</th>
                                <th>Rating</th>
                                <th>Ulasan</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($destinationReviews as $rev)
                                <tr>
                                    <td class="fw-semibold">{{ $rev->destination->name ?? '-' }}</td>
                                    <td>{{ $rev->user->name ?? 'Wisatawan' }}</td>
                                    <td class="text-warning fw-bold">{{ $rev->rating }} ★</td>
                                    <td>{{ $rev->comment }}</td>
                                    <td class="text-muted">{{ $rev->created_at->format('d/m/Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- Modal Ticket Validation -->
        <div class="modal fade" id="scanModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow-lg p-3">
                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-bold text-dark"><i class="bi bi-ticket-perforated-fill text-success me-2"></i>Validasi Tiket Masuk</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center">
                        <p class="text-muted small">Masukkan kode tiket unik (TKT-...) pengunjung untuk verifikasi izin masuk.</p>
                        <div class="input-group mb-3">
                            <input type="text" id="manual-ticket-code" class="form-control" placeholder="Contoh: TKT-261125-XYZ123">
                            <button class="btn btn-forest-3d" type="button" id="btn-validate-ticket">Verifikasi</button>
                        </div>
                        <div id="validation-result" class="d-none alert text-start rounded-3 mt-3"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('btn-validate-ticket')?.addEventListener('click', async function () {
    const code = document.getElementById('manual-ticket-code').value.trim();
    const resultBox = document.getElementById('validation-result');
    if (!code) return;

    resultBox.className = 'alert alert-info';
    resultBox.classList.remove('d-none');
    resultBox.innerText = 'Memverifikasi ke server...';

    try {
        const res = await fetch('/api/v1/tickets/validate', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ ticket_code: code })
        });
        const data = await res.json();
        if (res.ok) {
            resultBox.className = 'alert alert-success';
            resultBox.innerHTML = `<strong>${data.message}</strong><br>Pengunjung: ${data.data.visitor_name}<br>Destinasi: ${data.data.destination}`;
        } else {
            resultBox.className = 'alert alert-danger';
            resultBox.innerText = data.message || 'Tiket tidak valid!';
        }
    } catch (e) {
        resultBox.className = 'alert alert-danger';
        resultBox.innerText = 'Terjadi kesalahan jaringan.';
    }
});
</script>
@endpush
@endsection
