<x-guest-layout>
    <div class="text-center mb-4">
        <h4 class="fw-bold text-dark">Lupa Kata Sandi?</h4>
        <p class="text-muted small">Jangan khawatir. Masukkan email Anda dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi.</p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="alert alert-success small py-2 rounded-3 mb-3">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-4">
            <label for="email" class="form-label small fw-semibold text-muted">Alamat Email</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-success"><i class="bi bi-envelope"></i></span>
                <input id="email" class="form-control border-start-0 @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com">
            </div>
            @error('email')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-forest-3d w-100 py-2 fw-semibold">
            <i class="bi bi-send-fill me-1"></i> Kirim Tautan Reset
        </button>

        <div class="text-center mt-4 pt-2 border-top">
            <a href="{{ route('login') }}" class="text-success small text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Halaman Masuk
            </a>
        </div>
    </form>
</x-guest-layout>
