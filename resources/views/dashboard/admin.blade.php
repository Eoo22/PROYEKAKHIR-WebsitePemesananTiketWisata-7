@extends('layouts.app')

@section('content')
<div class="py-5 bg-light bg-opacity-50">
    <div class="container">
        <!-- Dashboard Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
            <div>
                <span class="badge bg-danger text-white rounded-pill px-3 py-1 mb-2">Super Administrator</span>
                <h2 class="fw-bold text-dark mb-1">Dashboard Penjualan &amp; Kendali Sistem</h2>
                <p class="text-muted small mb-0">Statistik penjualan PAID, keuntungan, manajemen wisata, akun pengelola tunggal, dan verifikasi pembayaran.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('pengelola.destinations.create') }}" class="btn btn-forest-3d rounded-pill px-4 fw-bold">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Destinasi
                </a>
                <span class="badge bg-white text-muted border p-2 d-inline-flex align-items-center">
                    <i class="bi bi-calendar3 me-1"></i>{{ date('d F Y') }}
                </span>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success rounded-4 border-0 shadow-sm mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4">{{ session('error') }}</div>
        @endif
        @if(session('info'))
            <div class="alert alert-info rounded-4 border-0 shadow-sm mb-4">{{ session('info') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4">
                <ul class="mb-0 small">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Filter Penjualan -->
        <div class="card card-nature-3d border-0 p-4 mb-4">
            <form method="GET" action="{{ route('admin.dashboard') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted">Filter Tanggal</label>
                    <input type="date" name="date" class="form-control form-control-sm" value="{{ $filterDate }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted">Bulan</label>
                    <select name="month" class="form-select form-select-sm">
                        <option value="">Semua Bulan</option>
                        @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $idx => $mName)
                            <option value="{{ $idx + 1 }}" {{ $filterMonth === ($idx + 1) ? 'selected' : '' }}>{{ $mName }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted">Tahun</label>
                    <select name="year" class="form-select form-select-sm">
                        <option value="">Semua Tahun</option>
                        @foreach($availableYears as $yr)
                            <option value="{{ $yr }}" {{ $filterYear === (int)$yr ? 'selected' : '' }}>{{ $yr }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted">Destinasi</label>
                    <select name="destination_id" class="form-select form-select-sm">
                        <option value="">Semua Destinasi</option>
                        @foreach($destinations as $dest)
                            <option value="{{ $dest->id }}" {{ $filterDestinationId === $dest->id ? 'selected' : '' }}>{{ $dest->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-forest-3d flex-fill fw-bold">Terapkan</button>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>

        <!-- KPI Penjualan Khusus Admin -->
        <div class="row g-4 mb-4">
            <div class="col-lg-3 col-md-6">
                <div class="card card-nature-3d border-0 p-4 h-100">
                    <span class="text-muted small d-block">Total Pendapatan (PAID)</span>
                    <h4 class="fw-bold text-success mb-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
                    <span class="text-muted" style="font-size:0.74rem;">Hanya dari transaksi lunas/tervalidasi</span>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card card-nature-3d border-0 p-4 h-100">
                    <span class="text-muted small d-block">Total Keuntungan</span>
                    @if($hasRecordedOperationalCost)
                        <h4 class="fw-bold {{ $totalProfit >= 0 ? 'text-success' : 'text-danger' }} mb-1">
                            Rp {{ number_format($totalProfit, 0, ',', '.') }}
                        </h4>
                        <span class="text-muted" style="font-size:0.74rem;">
                            Biaya operasional tercatat: Rp {{ number_format($recordedOperationalCost, 0, ',', '.') }}
                        </span>
                    @else
                        <h5 class="fw-bold text-warning mb-1">Belum dapat dihitung</h5>
                        <span class="text-muted" style="font-size:0.74rem;">Biaya operasional destinasi belum tercatat</span>
                    @endif
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card card-nature-3d border-0 p-4 h-100">
                    <span class="text-muted small d-block">Tiket Terjual (PAID)</span>
                    <h4 class="fw-bold text-dark mb-1">{{ $ticketsSold }} Tiket</h4>
                    <span class="text-muted" style="font-size:0.74rem;">Dari {{ $paidTransactionsCount }} transaksi berhasil</span>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card card-nature-3d border-0 p-4 h-100">
                    <span class="text-muted small d-block">Status Transaksi</span>
                    <div class="fw-bold text-success">{{ $paidTransactionsCount }} Berhasil (PAID)</div>
                    <div class="fw-bold text-warning small">{{ $pendingPaymentCount }} Menunggu Pembayaran / Verifikasi</div>
                    <span class="text-muted mt-1" style="font-size:0.74rem;">Total User: {{ $totalUsers }} • Destinasi: {{ $totalDestinations }}</span>
                </div>
            </div>
        </div>

        <!-- Highlight Destinasi Terpopuler & Pendapatan Tertinggi -->
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="card card-nature-3d border-0 p-4 h-100">
                    <span class="badge bg-warning text-dark align-self-start rounded-pill mb-2">Destinasi Terpopuler</span>
                    @if($mostPopularDestination)
                        <h5 class="fw-bold text-dark mb-1">{{ $mostPopularDestination['name'] }}</h5>
                        <div class="text-success fw-bold">{{ $mostPopularDestination['tickets_sold'] }} tiket terjual ({{ $mostPopularDestination['paid_count'] }} transaksi lunas)</div>
                    @else
                        <p class="text-muted small mb-0">Belum ada transaksi lunas pada periode/filter ini.</p>
                    @endif
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-nature-3d border-0 p-4 h-100">
                    <span class="badge bg-success text-white align-self-start rounded-pill mb-2">Pendapatan Tertinggi</span>
                    @if($highestRevenueDestination)
                        <h5 class="fw-bold text-dark mb-1">{{ $highestRevenueDestination['name'] }}</h5>
                        <div class="text-success fw-bold">Rp {{ number_format($highestRevenueDestination['revenue'], 0, ',', '.') }}</div>
                    @else
                        <p class="text-muted small mb-0">Belum ada pendapatan lunas pada periode/filter ini.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Grafik Penjualan Harian / Bulanan / Tahunan -->
        <div class="card card-nature-3d border-0 p-4 mb-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
                <div>
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-bar-chart-line-fill text-success me-2"></i>Grafik Pendapatan &amp; Tiket Terjual (PAID)</h5>
                    <span class="text-muted small">Pilih tampilan periode harian, bulanan, atau tahunan</span>
                </div>
                <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-success active chart-tab-btn" data-mode="daily">Harian</button>
                    <button type="button" class="btn btn-outline-success chart-tab-btn" data-mode="monthly">Bulanan</button>
                    <button type="button" class="btn btn-outline-success chart-tab-btn" data-mode="yearly">Tahunan</button>
                </div>
            </div>
            <div style="position:relative; height:260px;">
                <canvas id="adminSalesChart"></canvas>
            </div>
        </div>

        <!-- Rincian & Perbandingan Antar Destinasi -->
        <div class="card card-nature-3d border-0 p-4 mb-4">
            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-table text-success me-2"></i>Rincian &amp; Perbandingan Antar Destinasi (Transaksi PAID)</h5>
            <div class="table-responsive" style="max-height: 320px; overflow-y: auto;">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Destinasi</th>
                            <th>Status</th>
                            <th>Transaksi Lunas</th>
                            <th>Tiket Terjual</th>
                            <th>Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($destinationBreakdown as $row)
                            <tr>
                                <td class="fw-semibold">{{ $row['name'] }}</td>
                                <td>
                                    <span class="badge {{ $row['operational_status'] === 'buka' ? 'bg-success' : 'bg-danger' }} rounded-pill">
                                        {{ $row['operational_status'] === 'buka' ? 'Buka' : 'Tutup Sementara' }}
                                    </span>
                                </td>
                                <td>{{ $row['paid_count'] }}</td>
                                <td class="fw-bold">{{ $row['tickets_sold'] }} tiket</td>
                                <td class="fw-bold text-success">Rp {{ number_format($row['revenue'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Verifikasi Pembayaran Manual -->
        <div class="card card-nature-3d border-0 p-4 mb-4">
            <h5 class="fw-bold text-dark mb-3">
                <i class="bi bi-shield-check me-2 text-warning"></i>Verifikasi Pembayaran Manual ({{ $pendingVerifications->count() }})
            </h5>
            @if($pendingVerifications->isEmpty())
                <p class="text-muted small mb-0">Tidak ada pembayaran yang menunggu verifikasi saat ini.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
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
                                    <td class="fw-bold text-success">
                                        <a href="{{ route('admin.bookings.show', $pv->booking_code) }}" class="text-decoration-none text-success">{{ $pv->booking_code }}</a>
                                    </td>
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
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1 align-items-center">
                                            <form action="{{ route('dashboard.bookings.verify', $pv->booking_code) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 fw-semibold">
                                                    <i class="bi bi-check2-circle me-1"></i>Terima / Setujui
                                                </button>
                                            </form>
                                            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-semibold"
                                                data-bs-toggle="collapse" data-bs-target="#reject-admin-{{ $pv->id }}">
                                                <i class="bi bi-x-circle me-1"></i>Tolak
                                            </button>
                                        </div>
                                        <div class="collapse mt-2" id="reject-admin-{{ $pv->id }}">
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

        <!-- Manajemen Akun Pengelola (Maksimal 1 Aktif) -->
        <div class="card card-nature-3d border-0 p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div>
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-person-badge-fill text-success me-2"></i>Kelola Akun Pengelola Wisata (Maks. 1 Aktif)</h5>
                    <span class="text-muted small">Sistem mengunci database agar hanya 1 akun pengelola aktif pada satu waktu.</span>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="p-3 rounded-4 border bg-light bg-opacity-50 mb-3">
                        <div class="small text-muted mb-1">Akun Pengelola Aktif Saat Ini:</div>
                        @if($activePengelola)
                            <div class="fw-bold text-dark">{{ $activePengelola->name }}</div>
                            <div class="small text-success fw-semibold mb-2">{{ $activePengelola->email }}</div>
                            <form action="{{ route('admin.pengelola.deactivate', $activePengelola->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Nonaktifkan akun pengelola ini?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Nonaktifkan Pengelola</button>
                            </form>
                        @else
                            <div class="text-warning fw-semibold small">Belum ada akun pengelola aktif.</div>
                        @endif
                    </div>

                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0 small">
                            <thead class="table-light">
                                <tr><th>Riwayat Akun Pengelola</th><th>Status</th><th>Aksi</th></tr>
                            </thead>
                            <tbody>
                                @foreach($pengelolaHistory as $ph)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $ph->name }}</div>
                                            <div class="text-muted" style="font-size:0.72rem;">{{ $ph->email }}</div>
                                        </td>
                                        <td>
                                            <span class="badge {{ $ph->is_pengelola_active ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $ph->is_pengelola_active ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </td>
                                        <td>
                                            @if(!$ph->is_pengelola_active)
                                                <form action="{{ route('admin.pengelola.activate', $ph->id) }}" method="POST" onsubmit="return confirm('Aktifkan akun ini dan nonaktifkan pengelola aktif sebelumnya?')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-xs btn-outline-success rounded-pill px-2 py-0" style="font-size:0.74rem;">Jadikan Aktif</button>
                                                </form>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 rounded-4 border h-100">
                                <h6 class="fw-bold text-dark mb-2">Buat Akun Pengelola Baru</h6>
                                @if($activePengelola)
                                    <div class="alert alert-warning small py-2 mb-2">
                                        Diblokir: sudah ada 1 akun pengelola aktif. Gunakan formulir <strong>Ganti Pengelola</strong> di samping.
                                    </div>
                                @endif
                                <form action="{{ route('admin.pengelola.store') }}" method="POST">
                                    @csrf
                                    <input type="text" name="name" class="form-control form-control-sm mb-2" placeholder="Nama Pengelola" {{ $activePengelola ? 'disabled' : 'required' }}>
                                    <input type="email" name="email" class="form-control form-control-sm mb-2" placeholder="Email valid" {{ $activePengelola ? 'disabled' : 'required' }}>
                                    <input type="password" name="password" class="form-control form-control-sm mb-2" placeholder="Password (min.8, A-Z, simbol)" {{ $activePengelola ? 'disabled' : 'required' }}>
                                    <button type="submit" class="btn btn-sm btn-forest-3d w-100" {{ $activePengelola ? 'disabled' : '' }}>Buat Pengelola</button>
                                </form>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 rounded-4 border h-100">
                                <h6 class="fw-bold text-dark mb-2">Ganti Akun Pengelola Aktif</h6>
                                <p class="text-muted mb-2" style="font-size:0.75rem;">Menonaktifkan pengelola lama &amp; mengalihkan destinasi ke akun pengelola baru.</p>
                                <form action="{{ route('admin.pengelola.replace') }}" method="POST">
                                    @csrf
                                    <input type="text" name="name" class="form-control form-control-sm mb-2" placeholder="Nama Pengelola Baru" required>
                                    <input type="email" name="email" class="form-control form-control-sm mb-2" placeholder="Email valid baru" required>
                                    <input type="password" name="password" class="form-control form-control-sm mb-2" placeholder="Password (min.8, A-Z, simbol)" required>
                                    <button type="submit" class="btn btn-sm btn-warning fw-bold w-100">Ganti Pengelola Aktif</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Manajemen Semua Destinasi (Akses Penuh Admin) -->
        <div class="card card-nature-3d border-0 p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-map-fill text-success me-2"></i>Kelola Destinasi Wisata ({{ $destinations->count() }})</h5>
                <a href="{{ route('pengelola.destinations.create') }}" class="btn btn-sm btn-forest-3d rounded-pill px-3">+ Tambah Destinasi</a>
            </div>
            <div class="table-responsive" style="max-height: 360px; overflow-y: auto;">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Destinasi</th>
                            <th>Harga Mulai</th>
                            <th>Kuota</th>
                            <th>Status Wisata</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($destinations as $dest)
                            <tr>
                                <td class="fw-semibold">{{ $dest->name }}</td>
                                <td>Rp {{ number_format($dest->default_price, 0, ',', '.') }}</td>
                                <td>{{ $dest->default_quota }}</td>
                                <td>
                                    <span class="badge {{ $dest->isOpen() ? 'bg-success' : 'bg-danger' }} rounded-pill">
                                        {{ $dest->isOpen() ? 'Buka' : 'Tutup Sementara' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        <form action="{{ route('pengelola.destinations.toggle-status', $dest->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $dest->isOpen() ? 'btn-outline-warning text-dark' : 'btn-outline-success' }} rounded-pill px-2 py-0">
                                                {{ $dest->isOpen() ? 'Tutup' : 'Buka' }}
                                            </button>
                                        </form>
                                        <a href="{{ route('pengelola.destinations.edit', $dest->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-2 py-0">Edit</a>
                                        <form action="{{ route('pengelola.destinations.destroy', $dest->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus destinasi {{ $dest->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-0">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Transactions Table (Link ke Detail & Data Penumpang Admin) -->
        <div class="card card-nature-3d border-0 p-4 mb-4">
            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-receipt me-2 text-success"></i>Transaksi Terbaru &amp; Detail Penumpang</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Booking</th>
                            <th>Pelanggan</th>
                            <th>Destinasi</th>
                            <th>Tgl Kunjungan</th>
                            <th>Penumpang</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentBookings as $b)
                            <tr>
                                <td class="fw-bold text-success">{{ $b->booking_code }}</td>
                                <td>{{ $b->customer_name }}</td>
                                <td>{{ $b->destination->name }}</td>
                                <td>{{ \Carbon\Carbon::parse($b->visit_date)->format('d/m/Y') }}</td>
                                <td>{{ $b->passengers->count() }} orang</td>
                                <td class="fw-bold">Rp {{ number_format($b->total_amount, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge {{ $b->status === 'PAID' ? 'bg-success' : (in_array($b->status, ['EXPIRED','REJECTED','CANCELLED']) ? 'bg-danger' : 'bg-warning text-dark') }} rounded-pill px-2 py-1">
                                        {{ $b->status }}
                                    </span>
                                    @if($b->status === 'REJECTED' && $b->refund_amount)
                                        <div class="text-success fw-semibold mt-1" style="font-size:0.7rem;">
                                            Saldo dikembalikan: Rp {{ number_format($b->refund_amount, 0, ',', '.') }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.bookings.show', $b->booking_code) }}" class="btn btn-sm btn-outline-success rounded-pill px-3 py-0">
                                        Lihat NIK &amp; Tiket
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Semua Ulasan Pengunjung (Read-Only) -->
        <div class="card card-nature-3d border-0 p-4">
            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-chat-quote-fill text-warning me-2"></i>Semua Ulasan Pengunjung</h5>
            @if($allReviews->isEmpty())
                <p class="text-muted small mb-0">Belum ada ulasan pengunjung.</p>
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
                            @foreach($allReviews as $rev)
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
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const chartData = @json($chartData);
    const canvas = document.getElementById('adminSalesChart');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    let currentMode = 'daily';

    function drawChart(mode) {
        const rows = chartData[mode] || [];
        const dpr = window.devicePixelRatio || 1;
        const rect = canvas.parentElement.getBoundingClientRect();
        canvas.width = rect.width * dpr;
        canvas.height = rect.height * dpr;
        canvas.style.width = rect.width + 'px';
        canvas.style.height = rect.height + 'px';
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        const w = rect.width;
        const h = rect.height;
        const pad = { top: 20, right: 20, bottom: 38, left: 72 };
        const plotW = Math.max(40, w - pad.left - pad.right);
        const plotH = Math.max(40, h - pad.top - pad.bottom);

        ctx.clearRect(0, 0, w, h);

        const maxRev = Math.max(10000, ...rows.map(r => r.revenue));
        ctx.strokeStyle = '#E2E8F0';
        ctx.fillStyle = '#64748B';
        ctx.font = '11px Plus Jakarta Sans, sans-serif';

        for (let i = 0; i <= 4; i++) {
            const y = pad.top + (plotH * i) / 4;
            ctx.beginPath();
            ctx.moveTo(pad.left, y);
            ctx.lineTo(w - pad.right, y);
            ctx.stroke();

            const val = Math.round(maxRev * (1 - i / 4));
            ctx.textAlign = 'right';
            ctx.fillText('Rp ' + val.toLocaleString('id-ID'), pad.left - 8, y + 4);
        }

        if (!rows.length) return;
        const step = plotW / rows.length;
        const barW = Math.max(6, Math.min(34, step * 0.6));

        rows.forEach((r, idx) => {
            const x = pad.left + idx * step + (step - barW) / 2;
            const barH = (r.revenue / maxRev) * plotH;
            const y = pad.top + plotH - barH;

            ctx.fillStyle = r.revenue > 0 ? '#166534' : '#CBD5E1';
            ctx.fillRect(x, y, barW, Math.max(2, barH));

            if (rows.length <= 16 || idx % 2 === 0) {
                ctx.fillStyle = '#475569';
                ctx.textAlign = 'center';
                ctx.fillText(r.label, x + barW / 2, h - 14);
            }
        });
    }

    document.querySelectorAll('.chart-tab-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.chart-tab-btn').forEach(b => {
                b.classList.remove('btn-success', 'active');
                b.classList.add('btn-outline-success');
            });
            this.classList.remove('btn-outline-success');
            this.classList.add('btn-success', 'active');
            currentMode = this.getAttribute('data-mode');
            drawChart(currentMode);
        });
    });

    window.addEventListener('resize', () => drawChart(currentMode));
    drawChart(currentMode);
});
</script>
@endpush
@endsection
