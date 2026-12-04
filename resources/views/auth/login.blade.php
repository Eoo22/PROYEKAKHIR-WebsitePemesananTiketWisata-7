<x-guest-layout>
    <div class="auth-form-header">
        <h2>Selamat Datang Kembali</h2>
        <p>Masuk ke akun Travelinsa Anda untuk mengelola tiket, pemesanan, dan perjalanan wisata Anda.</p>
    </div>

    {{-- Session Status --}}
    @if (session('status'))
        <div class="auth-alert-success">
            <i class="bi bi-check-circle me-1"></i>{{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Email --}}
        <div class="auth-input-group">
            <label for="email" class="auth-input-label">Alamat Email</label>
            <div class="auth-input-wrap">
                <i class="bi bi-envelope auth-input-icon"></i>
                <input id="email" type="email" name="email"
                    value="{{ old('email') }}" required autofocus autocomplete="username"
                    placeholder="nama@email.com"
                    class="auth-input {{ $errors->has('email') ? 'is-invalid' : '' }}">
            </div>
            @error('email')
                <span class="auth-error-text"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</span>
            @enderror
        </div>

        {{-- Password --}}
        <div class="auth-input-group">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label for="password" class="auth-input-label mb-0">Kata Sandi</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="auth-forgot-link">Lupa kata sandi?</a>
                @endif
            </div>
            <div class="auth-input-wrap">
                <i class="bi bi-lock auth-input-icon"></i>
                <input id="password" type="password" name="password"
                    required autocomplete="current-password"
                    placeholder="••••••••"
                    class="auth-input {{ $errors->has('password') ? 'is-invalid' : '' }}">
            </div>
            @error('password')
                <span class="auth-error-text"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</span>
            @enderror
        </div>

        {{-- Remember Me --}}
        <div class="auth-remember-row">
            <label class="auth-remember-label">
                <input type="checkbox" name="remember" id="remember_me">
                Ingat saya di perangkat ini
            </label>
        </div>

        {{-- Submit --}}
        <button type="submit" class="auth-submit-btn">
            <i class="bi bi-box-arrow-in-right"></i>
            Masuk Sekarang
        </button>
    </form>

    <div class="auth-switch-text">
        Belum punya akun?
        <a href="{{ route('register') }}" class="auth-switch-link">Daftar Akun Baru</a>
    </div>
</x-guest-layout>
