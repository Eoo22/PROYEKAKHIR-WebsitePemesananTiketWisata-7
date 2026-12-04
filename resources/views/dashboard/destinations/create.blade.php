@extends('layouts.app')

@section('content')
<div class="py-5 bg-light bg-opacity-50">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb small">
                        <li class="breadcrumb-item">
                            <a href="{{ auth()->user()->hasRole('Admin') ? route('admin.dashboard') : route('pengelola.dashboard') }}" class="text-success text-decoration-none">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Tambah Destinasi Baru</li>
                    </ol>
                </nav>

                <div class="card card-nature-3d border-0 p-4 p-md-5">
                    <div class="d-flex align-items-center gap-3 mb-4 border-bottom pb-3">
                        <div class="bg-success text-white rounded-circle p-3">
                            <i class="bi bi-geo-alt-fill fs-4"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold text-dark mb-1">Tambah Destinasi Wisata Baru</h3>
                            <p class="text-muted small mb-0">Lengkapi informasi destinasi, foto lanskap, dan paket tiket masuk.</p>
                        </div>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger border-0 rounded-4 mb-4">
                            <ul class="mb-0 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('pengelola.destinations.store') }}" method="POST">
                        @csrf

                        <!-- Informasi Dasar -->
                        <h5 class="fw-bold text-dark mb-3"><i class="bi bi-info-circle text-success me-2"></i>Informasi Umum</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-8">
                                <label class="form-label small fw-semibold text-muted">Nama Destinasi Wisata</label>
                                <input type="text" name="name" class="form-control" placeholder="Contoh: Kawah Putih Ciwidey" value="{{ old('name') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold text-muted">Kategori Wisata</label>
                                <select name="category_id" class="form-select" required>
                                    <option value="">Pilih Kategori</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted">Provinsi</label>
                                <select name="province_id" id="province-select" class="form-select" required>
                                    <option value="">Pilih Provinsi</option>
                                    @foreach($provinces as $prov)
                                        <option value="{{ $prov->id }}" {{ old('province_id') == $prov->id ? 'selected' : '' }}>{{ $prov->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted">Kabupaten / Kota</label>
                                <select name="city_id" id="city-select" class="form-select" required>
                                    <option value="">Pilih Kota/Kabupaten</option>
                                    @foreach($cities as $city)
                                        <option value="{{ $city->id }}" data-province="{{ $city->province_id }}" {{ old('city_id') == $city->id ? 'selected' : '' }}>{{ $city->name }} ({{ $city->type }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold text-muted">Alamat Lengkap</label>
                                <input type="text" name="address" class="form-control" placeholder="Nama jalan, desa, kecamatan" value="{{ old('address') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold text-muted">Jam Operasional</label>
                                <input type="text" name="opening_hours" class="form-control" placeholder="Contoh: 07:00 - 17:00 WIB" value="{{ old('opening_hours', '08:00 - 17:00 WIB') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold text-muted">Kuota Harian Pengunjung</label>
                                <input type="number" name="default_quota" class="form-control" min="10" value="{{ old('default_quota', 150) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold text-muted">Status Operasional</label>
                                <select name="operational_status" class="form-select">
                                    <option value="buka" {{ old('operational_status', 'buka') === 'buka' ? 'selected' : '' }}>Buka</option>
                                    <option value="tutup_sementara" {{ old('operational_status') === 'tutup_sementara' ? 'selected' : '' }}>Tutup Sementara</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted">Biaya Operasional Tercatat (Opsional, Rp)</label>
                                <input type="number" name="operational_cost" class="form-control" min="0" placeholder="Kosongkan jika belum ada data" value="{{ old('operational_cost') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted">Catatan Penutupan (Jika Tutup Sementara)</label>
                                <input type="text" name="closed_note" class="form-control" placeholder="Opsional" value="{{ old('closed_note') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold text-muted">Deskripsi Lengkap Wisata</label>
                                <textarea name="description" class="form-control" rows="4" placeholder="Ceritakan keindahan, daya tarik, fasilitas, dan keunikan destinasi ini..." required>{{ old('description') }}</textarea>
                            </div>
                        </div>

                        <!-- Foto & Visual (Sinkronisasi Gambar) -->
                        <h5 class="fw-bold text-dark mb-3"><i class="bi bi-image text-success me-2"></i>Foto Utama Destinasi (Sinkronisasi URL)</h5>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold text-muted">URL Gambar (Unsplash / Cloud Storage / CDN)</label>
                            <input type="url" name="image_url" id="image-url-input" class="form-control mb-3" placeholder="https://images.unsplash.com/..." value="{{ old('image_url') }}" required>
                            
                            <!-- Live Image Preview -->
                            <div class="p-3 bg-light rounded-4 text-center border">
                                <span class="small text-muted d-block mb-2">Pratinjau Foto Langsung:</span>
                                <img id="image-preview" src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=600&q=80" 
                                     class="rounded-3 shadow-sm object-fit-cover img-fluid" 
                                     style="max-height: 220px; width: 100%;" 
                                     alt="Preview Destinasi">
                            </div>
                        </div>

                        <!-- Paket Tiket Awal -->
                        <h5 class="fw-bold text-dark mb-3"><i class="bi bi-ticket-perforated-fill text-success me-2"></i>Paket Tiket Masuk</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted">Nama Paket Tiket</label>
                                <input type="text" name="package_name" class="form-control" placeholder="Contoh: Tiket Masuk Reguler Domestik" value="{{ old('package_name', 'Tiket Masuk Reguler') }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold text-muted">Harga Satuan (Rp)</label>
                                <input type="number" name="package_price" id="pkg-price-input" class="form-control" min="0" placeholder="Contoh: 35000" value="{{ old('package_price', 35000) }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold text-muted">Harga Mulai Display (Rp)</label>
                                <input type="number" name="default_price" id="def-price-input" class="form-control" min="0" value="{{ old('default_price', 35000) }}" required>
                            </div>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}>
                            <label class="form-check-label small text-muted" for="is_featured">
                                Tampilkan sebagai Destinasi Unggulan di Halaman Utama (Hero Banner)
                            </label>
                        </div>

                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-forest-3d px-4 py-3 fw-bold">
                                <i class="bi bi-cloud-arrow-up-fill me-1"></i> Simpan & Publikasikan ke Supabase
                            </button>
                            <a href="{{ auth()->user()->hasRole('Admin') ? route('admin.dashboard') : route('pengelola.dashboard') }}" class="btn btn-outline-secondary px-4 py-3 rounded-pill">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const imgInput = document.getElementById('image-url-input');
    const imgPreview = document.getElementById('image-preview');
    const pkgPrice = document.getElementById('pkg-price-input');
    const defPrice = document.getElementById('def-price-input');

    // Live sync image preview
    imgInput.addEventListener('input', function () {
        if (imgInput.value.trim().length > 10) {
            imgPreview.src = imgInput.value.trim();
        }
    });

    // Auto sync price display
    pkgPrice.addEventListener('input', function () {
        defPrice.value = pkgPrice.value;
    });
});
</script>
@endpush
@endsection
