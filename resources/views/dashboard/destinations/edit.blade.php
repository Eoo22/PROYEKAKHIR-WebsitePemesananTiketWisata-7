@extends('layouts.app')

@section('content')
<div class="py-5 bg-light bg-opacity-50">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb small">
                        <li class="breadcrumb-item">
                            <a href="{{ auth()->user()->hasRole('Admin') ? route('admin.dashboard') : route('pengelola.dashboard') }}" class="text-success text-decoration-none">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Destinasi</li>
                    </ol>
                </nav>

                <div class="card card-nature-3d border-0 p-4 p-md-5">
                    <h3 class="fw-bold text-dark mb-1">Edit Destinasi: {{ $destination->name }}</h3>
                    <p class="text-muted small mb-4">Perbarui detail informasi wisata, kuota, biaya operasional, atau status buka/tutup.</p>

                    @if ($errors->any())
                        <div class="alert alert-danger border-0 rounded-4 mb-4">
                            <ul class="mb-0 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('pengelola.destinations.update', $destination->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3 mb-4">
                            <div class="col-md-8">
                                <label class="form-label small fw-semibold text-muted">Nama Destinasi Wisata</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $destination->name) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold text-muted">Kategori Wisata</label>
                                <select name="category_id" class="form-select" required>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ old('category_id', $destination->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted">Provinsi</label>
                                <select name="province_id" class="form-select" required>
                                    @foreach($provinces as $prov)
                                        <option value="{{ $prov->id }}" {{ old('province_id', $destination->province_id) == $prov->id ? 'selected' : '' }}>{{ $prov->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted">Kabupaten / Kota</label>
                                <select name="city_id" class="form-select" required>
                                    @foreach($cities as $city)
                                        <option value="{{ $city->id }}" {{ old('city_id', $destination->city_id) == $city->id ? 'selected' : '' }}>{{ $city->name }} ({{ $city->type }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold text-muted">Alamat Lengkap</label>
                                <input type="text" name="address" class="form-control" value="{{ old('address', $destination->address) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold text-muted">Jam Operasional</label>
                                <input type="text" name="opening_hours" class="form-control" value="{{ old('opening_hours', $destination->opening_hours) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold text-muted">Kuota Harian</label>
                                <input type="number" name="default_quota" class="form-control" min="1" value="{{ old('default_quota', $destination->default_quota) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold text-muted">Harga Mulai Display (Rp)</label>
                                <input type="number" name="default_price" class="form-control" min="0" value="{{ old('default_price', (int) $destination->default_price) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold text-muted">Status Wisata</label>
                                <select name="operational_status" class="form-select" required>
                                    <option value="buka" {{ old('operational_status', $destination->operational_status ?? 'buka') === 'buka' ? 'selected' : '' }}>Buka</option>
                                    <option value="tutup_sementara" {{ old('operational_status', $destination->operational_status) === 'tutup_sementara' ? 'selected' : '' }}>Tutup Sementara</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold text-muted">Biaya Operasional Tercatat (Opsional)</label>
                                <input type="number" name="operational_cost" class="form-control" min="0" placeholder="Kosongkan jika belum ada" value="{{ old('operational_cost', $destination->operational_cost !== null ? (int) $destination->operational_cost : '') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold text-muted">Catatan Penutupan</label>
                                <input type="text" name="closed_note" class="form-control" placeholder="Opsional" value="{{ old('closed_note', $destination->closed_note) }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold text-muted">URL Gambar Utama</label>
                                <input type="text" name="image_url" class="form-control" value="{{ old('image_url', $destination->primaryImage->image_path ?? '') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold text-muted">Deskripsi Lengkap</label>
                                <textarea name="description" class="form-control" rows="4" required>{{ old('description', $destination->description) }}</textarea>
                            </div>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured', $destination->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label small text-muted" for="is_featured">
                                Tampilkan sebagai Destinasi Unggulan
                            </label>
                        </div>

                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-forest-3d px-4 py-2 fw-bold">Simpan Perubahan</button>
                            <a href="{{ auth()->user()->hasRole('Admin') ? route('admin.dashboard') : route('pengelola.dashboard') }}" class="btn btn-outline-secondary px-4 py-2 rounded-pill">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
