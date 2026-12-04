<x-guest-layout>
    <div class="auth-form-header">
        <h2>Daftar Akun Baru 🌿</h2>
        <p>Mulai petualangan Anda menjelajahi keindahan Indonesia bersama Travelinsa. Gratis selamanya.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Nama Lengkap --}}
        <div class="auth-input-group">
            <label for="name" class="auth-input-label">Nama Lengkap</label>
            <div class="auth-input-wrap">
                <i class="bi bi-person auth-input-icon"></i>
                <input id="name" type="text" name="name"
                    value="{{ old('name') }}" required autofocus autocomplete="name"
                    placeholder="Nama lengkap Anda"
                    class="auth-input {{ $errors->has('name') ? 'is-invalid' : '' }}">
            </div>
            @error('name')
                <span class="auth-error-text"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</span>
            @enderror
        </div>

        {{-- Email --}}
        <div class="auth-input-group">
            <label for="email" class="auth-input-label">Alamat Email</label>
            <div class="auth-input-wrap">
                <i class="bi bi-envelope auth-input-icon"></i>
                <input id="email" type="email" name="email"
                    value="{{ old('email') }}" required autocomplete="username"
                    placeholder="nama@email.com"
                    class="auth-input {{ $errors->has('email') ? 'is-invalid' : '' }}">
            </div>
            @error('email')
                <span class="auth-error-text"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</span>
            @enderror
        </div>

        {{-- Password --}}
        <div class="auth-input-group">
            <label for="password" class="auth-input-label">Kata Sandi</label>
            <div class="auth-input-wrap">
                <i class="bi bi-lock auth-input-icon"></i>
                <input id="password" type="password" name="password"
                    required autocomplete="new-password" minlength="8"
                    placeholder="Min. 8 karakter, 1 huruf kapital &amp; 1 simbol"
                    class="auth-input {{ $errors->has('password') ? 'is-invalid' : '' }}">
            </div>
            <small class="text-muted d-block mt-1" style="font-size: 0.74rem;">Minimal 8 karakter, mengandung huruf kapital (A-Z) dan simbol unik (!@#$%^&amp;*).</small>
            @error('password')
                <span class="auth-error-text"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</span>
            @enderror
        </div>

        {{-- Konfirmasi Password --}}
        <div class="auth-input-group" style="margin-bottom: 1.75rem;">
            <label for="password_confirmation" class="auth-input-label">Konfirmasi Kata Sandi</label>
            <div class="auth-input-wrap">
                <i class="bi bi-shield-check auth-input-icon"></i>
                <input id="password_confirmation" type="password" name="password_confirmation"
                    required autocomplete="new-password"
                    placeholder="Ulangi kata sandi"
                    class="auth-input {{ $errors->has('password_confirmation') ? 'is-invalid' : '' }}">
            </div>
            @error('password_confirmation')
                <span class="auth-error-text"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</span>
            @enderror
        </div>

        {{-- Submit --}}
        <button type="submit" class="auth-submit-btn">
            <i class="bi bi-person-plus-fill"></i>
            Daftar Sekarang
        </button>
    </form>

    <div class="auth-switch-text">
        Sudah memiliki akun?
        <a href="{{ route('login') }}" class="auth-switch-link">Masuk di Sini</a>
    </div>
</x-guest-layout>
