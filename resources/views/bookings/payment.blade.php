@extends('layouts.app')

@section('content')
<div class="py-5 bg-light bg-opacity-50">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card card-nature-3d border-0 p-4 p-md-5">
                    @php
                        $deadlineTs = $booking->payment_deadline ? $booking->payment_deadline->timestamp : 0;
                        $isExpired = $booking->isExpired();
                    @endphp

                    <div class="text-center mb-4">
                        @if($isExpired)
                            <span class="badge bg-danger text-white fw-bold px-3 py-2 rounded-pill mb-2">
                                <i class="bi bi-x-circle me-1"></i> Kedaluwarsa (EXPIRED)
                            </span>
                            <h3 class="fw-bold text-dark">Batas Waktu Pembayaran Habis</h3>
                        @elseif($booking->status === 'WAITING_VERIFICATION')
                            <span class="badge bg-info text-dark fw-bold px-3 py-2 rounded-pill mb-2">
                                <i class="bi bi-hourglass-split me-1"></i> Menunggu Verifikasi Admin / Pengelola
                            </span>
                            <h3 class="fw-bold text-dark">Bukti Pembayaran Sedang Diverifikasi</h3>
                        @elseif($booking->status === 'REJECTED')
                            <span class="badge bg-danger text-white fw-bold px-3 py-2 rounded-pill mb-2">
                                <i class="bi bi-exclamation-octagon me-1"></i> Bukti Pembayaran Ditolak
                            </span>
                            <h3 class="fw-bold text-dark">Perbaiki &amp; Unggah Ulang Bukti Pembayaran</h3>
                        @elseif($booking->status === 'PAID')
                            <span class="badge bg-success text-white fw-bold px-3 py-2 rounded-pill mb-2">
                                <i class="bi bi-check-circle me-1"></i> Pembayaran Lunas
                            </span>
                            <h3 class="fw-bold text-dark">Pembayaran Terverifikasi</h3>
                        @else
                            <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill mb-2">
                                <i class="bi bi-clock-history me-1"></i> Menunggu Pembayaran
                            </span>
                            <h3 class="fw-bold text-dark">Selesaikan Pembayaran Tiket</h3>
                        @endif

                        <p class="text-muted small mb-2">
                            Nomor Pemesanan: <span class="fw-bold text-success">{{ $booking->booking_code }}</span>
                        </p>

                        @if(!$isExpired && in_array($booking->status, ['PENDING', 'REJECTED'], true) && $deadlineTs > 0)
                            <div class="d-inline-flex align-items-center gap-2 bg-warning bg-opacity-10 border border-warning rounded-pill px-3 py-1 small fw-bold text-dark">
                                <i class="bi bi-stopwatch text-danger"></i>
                                <span>Sisa Waktu Bayar: <span id="payment-countdown" class="text-danger">--:--</span></span>
                            </div>
                        @elseif($booking->status === 'WAITING_VERIFICATION')
                            <div class="d-inline-flex align-items-center gap-2 bg-info bg-opacity-10 border border-info rounded-pill px-3 py-1 small fw-semibold text-dark">
                                <i class="bi bi-pause-circle-fill text-info"></i>
                                <span>Timer pembatalan otomatis dihentikan selama proses verifikasi</span>
                            </div>
                        @endif
                    </div>

                    @if($booking->status === 'REJECTED')
                        <div class="alert alert-danger rounded-4 small mb-4">
                            @if($booking->rejection_reason)
                                <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Alasan Penolakan dari Admin/Pengelola:</div>
                                <p class="mb-1">{{ $booking->rejection_reason }}</p>
                            @endif
                            @if($booking->refund_amount)
                                <div class="fw-semibold text-success mt-1">
                                    <i class="bi bi-wallet2 me-1"></i> Dana sebesar Rp {{ number_format($booking->refund_amount, 0, ',', '.') }} otomatis dikembalikan ke Saldo Travelinsa Anda (Saldo saat ini: Rp {{ number_format(auth()->user()->balance ?? 0, 0, ',', '.') }}).
                                </div>
                            @endif
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success small rounded-3">{{ session('success') }}</div>
                    @endif
                    @if(session('warning'))
                        <div class="alert alert-warning small rounded-3">{{ session('warning') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger small rounded-3">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="bg-light rounded-4 p-4 mb-4">
                        <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Ringkasan Pemesanan</h6>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Destinasi:</span>
                            <span class="fw-semibold text-dark">{{ $booking->destination->name }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Tanggal Kunjungan:</span>
                            <span class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($booking->visit_date)->translatedFormat('d F Y') }}</span>
                        </div>
                        @foreach($booking->details as $item)
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted small">{{ $item->ticketPackage->name }} ({{ $item->quantity }}x):</span>
                                <span class="fw-semibold text-dark">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Biaya Layanan:</span>
                            <span class="fw-semibold text-dark">Rp {{ number_format($booking->service_fee, 0, ',', '.') }}</span>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between align-items-center fw-bold">
                            <span class="text-dark">Total Pembayaran:</span>
                            <span class="text-success fs-4">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</span>
                        </div>
                        @if($booking->passengers->isNotEmpty())
                            <div class="mt-3 pt-2 border-top">
                                <div class="small fw-semibold text-muted mb-1">Penumpang Terdaftar ({{ $booking->passengers->count() }} orang):</div>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($booking->passengers as $p)
                                        <span class="badge bg-white text-dark border fw-normal">
                                            #{{ $p->ticket_number }} {{ $p->full_name }} ({{ $p->masked_nik }})
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    @if($isExpired)
                        <div class="alert alert-danger rounded-4 small mb-3">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>
                            Waktu pembayaran 3 menit telah habis sehingga pesanan dibatalkan/expired dan unggah bukti maupun verifikasi ditutup.
                        </div>
                        <a href="{{ route('destinations.show', $booking->destination->slug) }}" class="btn btn-forest w-100 py-2 rounded-pill fw-bold">
                            Buat Pemesanan Baru
                        </a>
                    @elseif($booking->status === 'PAID')
                        <a href="{{ route('bookings.eticket', $booking->booking_code) }}" class="btn btn-forest w-100 py-3 rounded-pill fw-bold">
                            <i class="bi bi-ticket-perforated-fill me-1"></i> Lihat Daftar Tiket ({{ $booking->details->sum('quantity') }} Tiket)
                        </a>
                    @elseif($booking->status === 'WAITING_VERIFICATION')
                        <div class="border rounded-4 p-4 mb-4 bg-white">
                            <h6 class="fw-bold text-dark mb-2">Bukti Pembayaran Terunggah ({{ $booking->payment_method }})</h6>
                            @if($booking->payment_proof_url)
                                <img src="{{ $booking->payment_proof_url }}" alt="Bukti Pembayaran" class="img-fluid rounded-3 border mb-2" style="max-height: 280px;">
                            @endif
                            <p class="text-muted small mb-0">
                                Pembayaran Anda sedang diperiksa oleh Admin atau Pengelola Wisata. Tiket akan aktif otomatis di halaman <strong>Tiket Saya</strong> setelah disetujui.
                            </p>
                        </div>
                        <a href="{{ route('customer.bookings') }}" class="btn btn-outline-secondary rounded-pill py-2 w-100">
                            Kembali ke Tiket Saya
                        </a>
                    @else
                        <form action="{{ route('bookings.submit-proof', $booking->booking_code) }}" method="POST" enctype="multipart/form-data" id="manual-payment-form">
                            @csrf
                            @php
                                $userBalance = (float) (auth()->user()->balance ?? 0);
                                $canUseSaldo = $userBalance >= (float) $booking->total_amount;
                            @endphp

                            <div class="mb-3">
                                <label class="form-label fw-bold text-dark small">1. Pilih Metode Pembayaran</label>
                                <div class="row g-2">
                                    @foreach(['BCA', 'Mandiri', 'BRI', 'BNI', 'QRIS'] as $method)
                                        <div class="col-6 col-md-4">
                                            <input type="radio" class="btn-check" name="payment_method" id="pay-{{ $method }}" value="{{ $method }}"
                                                {{ old('payment_method', 'BCA') === $method ? 'checked' : '' }} required>
                                            <label class="btn btn-outline-success w-100 py-2 fw-semibold rounded-3" for="pay-{{ $method }}">
                                                {{ $method }}
                                            </label>
                                        </div>
                                    @endforeach
                                    <div class="col-6 col-md-4">
                                        <input type="radio" class="btn-check" name="payment_method" id="pay-SALDO" value="SALDO"
                                            {{ old('payment_method') === 'SALDO' ? 'checked' : '' }} {{ $canUseSaldo ? '' : 'disabled' }}>
                                        <label class="btn btn-outline-warning text-dark w-100 py-2 fw-semibold rounded-3 {{ $canUseSaldo ? '' : 'opacity-50' }}" for="pay-SALDO">
                                            Saldo (Rp {{ number_format($userBalance, 0, ',', '.') }})
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="p-3 rounded-4 border bg-white mb-3" id="payment-instruction-box">
                                <div class="small text-muted mb-1">Informasi Tujuan Pembayaran (<strong id="selected-method-label" class="text-success">BCA</strong>):</div>
                                <div class="fw-bold text-dark" id="selected-method-account">Bank BCA — No. Rek 1234-5678-90 a.n. Travelinsa Wisata Nusantara</div>
                                <div class="small text-muted mt-1" id="selected-method-note">Transfer tepat sesuai nominal total pembayaran lalu unggah foto/screenshot bukti bayar di bawah ini.</div>
                            </div>

                            <div class="mb-4" id="payment-proof-group">
                                <label for="payment_proof" class="form-label fw-bold text-dark small">2. Unggah Bukti Pembayaran (Hanya Gambar JPG / PNG / WEBP)</label>
                                <input type="file" class="form-control" name="payment_proof" id="payment_proof"
                                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
                                <small class="text-muted">Hanya file gambar (JPG, JPEG, PNG, WEBP, maks. 4 MB). File PDF/DOC/ZIP akan ditolak.</small>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" id="btn-submit-proof" class="btn btn-sunset w-100 py-3 fw-bold">
                                    <i class="bi bi-cloud-upload-fill me-1"></i> Kirim Pembayaran
                                </button>
                                <a href="{{ route('customer.bookings') }}" class="btn btn-outline-secondary rounded-pill py-2 text-center">
                                    Lihat Riwayat di Tiket Saya
                                </a>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const accounts = {
        BCA: { title: 'Bank BCA — No. Rek 1234-5678-90 a.n. Travelinsa Wisata Nusantara', note: 'Transfer sesuai total tagihan dan unggah screenshot/foto bukti transfer.' },
        Mandiri: { title: 'Bank Mandiri — No. Rek 1400-0098-7654-3 a.n. Travelinsa Wisata Nusantara', note: 'Transfer sesuai total tagihan dan unggah screenshot/foto bukti transfer.' },
        BRI: { title: 'Bank BRI — No. Rek 0021-0100-5544-301 a.n. Travelinsa Wisata Nusantara', note: 'Transfer sesuai total tagihan dan unggah screenshot/foto bukti transfer.' },
        BNI: { title: 'Bank BNI — No. Rek 0987-6543-21 a.n. Travelinsa Wisata Nusantara', note: 'Transfer sesuai total tagihan dan unggah screenshot/foto bukti transfer.' },
        QRIS: { title: 'QRIS Travelinsa Merchant — NMID ID1026000012345 (a.n. Travelinsa)', note: 'Lakukan pembayaran via e-wallet/m-banking QRIS lalu unggah screenshot struk pembayaran.' },
        SALDO: { title: 'Saldo Travelinsa (Rp {{ number_format(auth()->user()->balance ?? 0, 0, ',', '.') }})', note: 'Saldo Anda akan dipotong otomatis sesuai total tagihan tanpa perlu mengunggah bukti transfer.' }
    };

    const radios = document.querySelectorAll('input[name="payment_method"]');
    const labelEl = document.getElementById('selected-method-label');
    const accEl = document.getElementById('selected-method-account');
    const noteEl = document.getElementById('selected-method-note');
    const proofGroup = document.getElementById('payment-proof-group');
    const proofInput = document.getElementById('payment_proof');

    function syncMethod() {
        const checked = document.querySelector('input[name="payment_method"]:checked');
        if (!checked || !accounts[checked.value]) return;
        labelEl.innerText = checked.value;
        accEl.innerText = accounts[checked.value].title;
        noteEl.innerText = accounts[checked.value].note;
        if (proofGroup && proofInput) {
            const isSaldo = checked.value === 'SALDO';
            proofGroup.style.display = isSaldo ? 'none' : '';
            proofInput.required = !isSaldo;
        }
    }
    radios.forEach(r => r.addEventListener('change', syncMethod));
    syncMethod();

    if (proofInput) {
        proofInput.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;
            const allowed = ['image/jpeg', 'image/png', 'image/webp'];
            if (!allowed.includes(file.type)) {
                alert('Format file ditolak! Unggah hanya file gambar (JPG, JPEG, PNG, atau WEBP).');
                this.value = '';
            }
        });
    }

    const countdownEl = document.getElementById('payment-countdown');
    const deadlineTs = {{ $deadlineTs }};
    if (countdownEl && deadlineTs > 0) {
        function tick() {
            const diff = deadlineTs - Math.floor(Date.now() / 1000);
            if (diff <= 0) {
                countdownEl.innerText = '00:00 (Habis)';
                const btn = document.getElementById('btn-submit-proof');
                if (btn) btn.disabled = true;
                return;
            }
            const m = String(Math.floor(diff / 60)).padStart(2, '0');
            const s = String(diff % 60).padStart(2, '0');
            countdownEl.innerText = m + ':' + s;
        }
        tick();
        setInterval(tick, 1000);
    }
});
</script>
@endpush
@endsection
