@extends('layouts.app')

@section('content')
<div class="py-5 bg-light bg-opacity-50">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Header -->
                <div class="mb-4">
                    <h3 class="fw-bold text-dark mb-1">Pengaturan Akun & Profil</h3>
                    <p class="text-muted small">Kelola informasi pribadi, kontak, dan keamanan kata sandi Anda.</p>
                </div>

                @if (session('status') === 'profile-updated')
                    <div class="alert alert-success border-0 rounded-4 shadow-sm mb-4">
                        <i class="bi bi-check-circle-fill me-2"></i>Informasi profil berhasil diperbarui.
                    </div>
                @endif

                @if (session('status') === 'password-updated')
                    <div class="alert alert-success border-0 rounded-4 shadow-sm mb-4">
                        <i class="bi bi-check-circle-fill me-2"></i>Kata sandi berhasil diperbarui.
                    </div>
                @endif

                <!-- Update Profile Info Card -->
                <div class="card card-nature-3d border-0 p-4 p-md-5 mb-4">
                    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-person-circle text-success me-2"></i>Informasi Pribadi</h5>
                    <p class="text-muted small mb-4">Perbarui nama lengkap dan alamat email akun Anda.</p>

                    <form method="post" action="{{ route('profile.update') }}">
                        @csrf
                        @method('patch')

                        <div class="mb-3">
                            <label for="name" class="form-label small fw-semibold text-muted">Nama Lengkap</label>
                            <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
                            @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label small fw-semibold text-muted">Alamat Email</label>
                            <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required autocomplete="username">
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-forest-3d px-4 py-2">
                            Simpan Perubahan Profil
                        </button>
                    </form>
                </div>

                <!-- Update Password Card -->
                <div class="card card-nature-3d border-0 p-4 p-md-5 mb-4">
                    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-shield-lock-fill text-warning me-2"></i>Perbarui Kata Sandi</h5>
                    <p class="text-muted small mb-4">Pastikan akun Anda menggunakan kata sandi yang aman dan tidak mudah ditebak.</p>

                    <form method="post" action="{{ route('password.update') }}">
                        @csrf
                        @method('put')

                        <div class="mb-3">
                            <label for="update_password_current_password" class="form-label small fw-semibold text-muted">Kata Sandi Saat Ini</label>
                            <input id="update_password_current_password" name="current_password" type="password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" autocomplete="current-password">
                            @error('current_password', 'updatePassword')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="update_password_password" class="form-label small fw-semibold text-muted">Kata Sandi Baru</label>
                            <input id="update_password_password" name="password" type="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" autocomplete="new-password">
                            @error('password', 'updatePassword')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="update_password_password_confirmation" class="form-label small fw-semibold text-muted">Konfirmasi Kata Sandi Baru</label>
                            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror" autocomplete="new-password">
                            @error('password_confirmation', 'updatePassword')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-forest-3d px-4 py-2">
                            Perbarui Kata Sandi
                        </button>
                    </form>
                </div>

                <!-- Delete Account Card -->
                <div class="card card-nature-3d border-0 p-4 p-md-5 border-start border-danger border-4">
                    <h5 class="fw-bold text-danger mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Hapus Akun</h5>
                    <p class="text-muted small mb-4">Setelah akun dihapus, seluruh data dan riwayat pemesanan Anda akan terhapus secara permanen.</p>

                    <form method="post" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun ini secara permanen?')">
                        @csrf
                        @method('delete')

                        <div class="mb-3">
                            <label for="password_delete" class="form-label small fw-semibold text-muted">Masukkan Kata Sandi untuk Konfirmasi</label>
                            <input id="password_delete" name="password" type="password" class="form-control @error('password', 'userDeletion') is-invalid @enderror" placeholder="••••••••" style="max-width: 320px;">
                            @error('password', 'userDeletion')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-outline-danger px-4 py-2">
                            Hapus Akun Secara Permanen
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
