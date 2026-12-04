<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Autentikasi - Travelinsa' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
    /* ============================================================
       TRAVELINSA AUTH LAYOUT — Split Visual
       ============================================================ */
    * { box-sizing: border-box; }

    body.auth-body {
        margin: 0;
        padding: 0;
        min-height: 100vh;
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        background: #FDFDFB;
    }

    .auth-wrapper {
        display: grid;
        grid-template-columns: 1fr 1fr;
        min-height: 100vh;
    }
    @media (max-width: 991px) {
        .auth-wrapper { grid-template-columns: 1fr; }
        .auth-visual-panel { display: none; }
    }

    /* ---- LEFT VISUAL PANEL ---- */
    .auth-visual-panel {
        position: relative;
        overflow: hidden;
        background: #051A0E;
    }
    .auth-visual-bg {
        position: absolute;
        inset: 0;
        background-image: url('https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1200&q=85');
        background-size: cover;
        background-position: center;
        opacity: 0.55;
        transition: opacity 0.5s ease;
    }
    .auth-visual-panel:hover .auth-visual-bg { opacity: 0.65; }
    .auth-visual-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(
            160deg,
            rgba(5,26,14,0.75) 0%,
            rgba(11,41,24,0.6) 50%,
            rgba(5,26,14,0.9) 100%
        );
    }
    /* Batik-inspired ornament */
    .auth-batik-ornament {
        position: absolute;
        inset: 0;
        pointer-events: none;
        overflow: hidden;
    }
    .auth-batik-ornament::before {
        content: '';
        position: absolute;
        top: -60px; right: -60px;
        width: 300px; height: 300px;
        border: 2px solid rgba(255,255,255,0.08);
        border-radius: 50%;
    }
    .auth-batik-ornament::after {
        content: '';
        position: absolute;
        bottom: -80px; left: -80px;
        width: 400px; height: 400px;
        border: 2px solid rgba(74,222,128,0.1);
        border-radius: 50%;
    }
    .batik-ring-1 {
        position: absolute;
        top: 60px; right: 40px;
        width: 160px; height: 160px;
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 50%;
    }
    .batik-ring-2 {
        position: absolute;
        bottom: 100px; left: 40px;
        width: 100px; height: 100px;
        border: 1px solid rgba(74,222,128,0.12);
        border-radius: 50%;
    }
    .batik-dots {
        position: absolute;
        top: 50%; right: 30px;
        transform: translateY(-50%);
        display: grid;
        grid-template-columns: repeat(4, 6px);
        gap: 10px;
    }
    .batik-dots span {
        width: 6px; height: 6px;
        border-radius: 50%;
        background: rgba(255,255,255,0.15);
        display: block;
    }

    .auth-visual-content {
        position: relative;
        z-index: 2;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 2.5rem;
    }
    .auth-brand-logo {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        text-decoration: none;
    }
    .auth-brand-icon {
        width: 48px; height: 48px;
        background: linear-gradient(135deg, #166534, #22C55E);
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        box-shadow: 0 4px 16px rgba(22,101,52,0.4);
    }
    .auth-brand-icon i { color: white; font-size: 1.3rem; }
    .auth-brand-text { display: flex; flex-direction: column; }
    .auth-brand-name { font-size: 1.4rem; font-weight: 800; color: white; letter-spacing: -0.5px; }
    .auth-brand-tagline { font-size: 0.65rem; font-weight: 600; color: rgba(255,255,255,0.6); letter-spacing: 1.5px; text-transform: uppercase; }

    .auth-visual-quote { max-width: 360px; }
    .auth-visual-quote-text {
        font-size: 1.75rem;
        font-weight: 800;
        color: white;
        line-height: 1.25;
        letter-spacing: -0.02em;
        margin-bottom: 1rem;
    }
    .auth-visual-quote-text span {
        background: linear-gradient(90deg, #F59E0B, #FBBF24);
        -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .auth-visual-quote-sub {
        color: rgba(255,255,255,0.65);
        font-size: 0.9rem;
        line-height: 1.6;
    }
    .auth-visual-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-top: 1.5rem;
    }
    .auth-visual-badge {
        display: flex;
        align-items: center;
        gap: 6px;
        background: rgba(255,255,255,0.1);
        border: 1px solid rgba(255,255,255,0.18);
        backdrop-filter: blur(6px);
        border-radius: 999px;
        padding: 6px 14px;
        font-size: 0.75rem;
        font-weight: 600;
        color: rgba(255,255,255,0.9);
    }
    .auth-visual-footer {
        color: rgba(255,255,255,0.35);
        font-size: 0.72rem;
    }

    /* ---- RIGHT FORM PANEL ---- */
    .auth-form-panel {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 3rem 2rem;
        background: #FDFDFB;
        overflow-y: auto;
    }
    .auth-form-inner {
        width: 100%;
        max-width: 420px;
    }

    /* Mobile brand (shown only on mobile) */
    .auth-mobile-brand {
        display: none;
        text-align: center;
        margin-bottom: 2rem;
    }
    @media (max-width: 991px) {
        .auth-mobile-brand { display: block; }
        .auth-form-panel { padding: 2rem 1.25rem; min-height: 100vh; }
    }
    .auth-mobile-brand a {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
    }
    .auth-mobile-brand-icon {
        width: 44px; height: 44px;
        background: linear-gradient(135deg, #166534, #22C55E);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
    }
    .auth-mobile-brand-icon i { color: white; font-size: 1.2rem; }
    .auth-mobile-brand-name { font-size: 1.3rem; font-weight: 800; color: #0B2918; }

    .auth-form-header { margin-bottom: 2rem; }
    .auth-form-header h2 { font-size: 1.75rem; font-weight: 800; color: #0B2918; margin-bottom: 0.5rem; }
    .auth-form-header p { color: #64748B; font-size: 0.9rem; line-height: 1.6; }

    /* Form Inputs */
    .auth-input-group {
        position: relative;
        margin-bottom: 1.1rem;
    }
    .auth-input-label {
        display: block;
        font-size: 0.82rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 0.4rem;
    }
    .auth-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .auth-input-icon {
        position: absolute;
        left: 14px;
        color: #94A3B8;
        font-size: 1rem;
        pointer-events: none;
        z-index: 2;
    }
    .auth-input {
        width: 100%;
        padding: 11px 14px 11px 42px;
        border: 1.5px solid #E2E8F0;
        border-radius: 12px;
        font-size: 0.9rem;
        color: #0F172A;
        background: white;
        transition: border-color 0.2s, box-shadow 0.2s;
        font-family: inherit;
    }
    .auth-input::placeholder { color: #CBD5E1; }
    .auth-input:focus {
        outline: none;
        border-color: #22C55E;
        box-shadow: 0 0 0 3px rgba(34,197,94,0.12);
    }
    .auth-input.is-invalid { border-color: #EF4444; }
    .auth-input.is-invalid:focus { box-shadow: 0 0 0 3px rgba(239,68,68,0.12); }
    .auth-error-text { color: #EF4444; font-size: 0.78rem; margin-top: 4px; display: block; }

    /* Remember + Forgot row */
    .auth-remember-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        margin-top: -0.25rem;
    }
    .auth-remember-label {
        display: flex; align-items: center; gap: 8px;
        font-size: 0.83rem; color: #64748B; cursor: pointer;
    }
    .auth-remember-label input[type="checkbox"] {
        width: 16px; height: 16px;
        accent-color: #166534;
        cursor: pointer;
    }
    .auth-forgot-link {
        font-size: 0.83rem; color: #166534; text-decoration: none; font-weight: 600;
    }
    .auth-forgot-link:hover { text-decoration: underline; }

    /* Submit Button */
    .auth-submit-btn {
        width: 100%;
        padding: 13px;
        background: linear-gradient(135deg, #166534, #22C55E);
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 0.95rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.25s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-family: inherit;
        box-shadow: 0 4px 16px rgba(22,101,52,0.25);
    }
    .auth-submit-btn:hover {
        background: linear-gradient(135deg, #14532D, #16A34A);
        box-shadow: 0 6px 24px rgba(22,101,52,0.35);
        transform: translateY(-1px);
    }
    .auth-submit-btn:active { transform: translateY(0); }

    /* Divider */
    .auth-divider {
        display: flex; align-items: center; gap: 12px;
        margin: 1.5rem 0;
        color: #94A3B8; font-size: 0.8rem;
    }
    .auth-divider::before, .auth-divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #E2E8F0;
    }

    /* Switch Link */
    .auth-switch-text {
        text-align: center;
        font-size: 0.87rem;
        color: #64748B;
        margin-top: 1.5rem;
    }
    .auth-switch-link {
        color: #166534; font-weight: 700; text-decoration: none;
    }
    .auth-switch-link:hover { text-decoration: underline; }

    /* Alert */
    .auth-alert-success {
        background: #F0FDF4;
        border: 1px solid #BBF7D0;
        color: #15803D;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 0.85rem;
        margin-bottom: 1.25rem;
    }
    </style>
</head>
<body class="auth-body">
<div class="auth-wrapper">

    {{-- LEFT: Visual Panel --}}
    <div class="auth-visual-panel">
        <div class="auth-visual-bg"></div>
        <div class="auth-visual-overlay"></div>
        <div class="auth-batik-ornament">
            <div class="batik-ring-1"></div>
            <div class="batik-ring-2"></div>
            <div class="batik-dots">
                @for($i = 0; $i < 20; $i++)
                    <span></span>
                @endfor
            </div>
        </div>

        <div class="auth-visual-content">
            {{-- Brand --}}
            <a href="{{ url('/') }}" class="auth-brand-logo">
                <div class="auth-brand-icon">
                    <i class="bi bi-compass-fill"></i>
                </div>
                <div class="auth-brand-text">
                    <span class="auth-brand-name">TRAVELINSA</span>
                    <span class="auth-brand-tagline">Traveling Alam Indonesia</span>
                </div>
            </a>

            {{-- Quote --}}
            <div class="auth-visual-quote">
                <div class="auth-visual-quote-text">
                    Jelajahi <span>Keajaiban</span><br>
                    Nusantara Bersama Kami
                </div>
                <p class="auth-visual-quote-sub">
                    Ribuan wisatawan telah memesan tiket melalui Travelinsa
                    dan menemukan keindahan alam Indonesia yang sesungguhnya.
                </p>
                <div class="auth-visual-badges">
                    <div class="auth-visual-badge">
                        <i class="bi bi-shield-check text-success"></i>
                        E-Ticket Terverifikasi
                    </div>
                    <div class="auth-visual-badge">
                        <i class="bi bi-qr-code text-warning"></i>
                        QR Code Resmi
                    </div>
                    <div class="auth-visual-badge">
                        <i class="bi bi-geo-alt-fill text-danger"></i>
                        36 Destinasi Premium
                    </div>
                </div>
            </div>

            <div class="auth-visual-footer">
                &copy; {{ date('Y') }} Travelinsa — Proyek Akhir Pemrograman Berbasis Web Lanjut
            </div>
        </div>
    </div>

    {{-- RIGHT: Form Panel --}}
    <div class="auth-form-panel">
        <div class="auth-form-inner">

            {{-- Mobile Brand --}}
            <div class="auth-mobile-brand">
                <a href="{{ url('/') }}">
                    <div class="auth-mobile-brand-icon"><i class="bi bi-compass-fill"></i></div>
                    <span class="auth-mobile-brand-name ms-2">TRAVELINSA</span>
                </a>
            </div>

            {{ $slot }}
        </div>
    </div>

</div>
</body>
</html>
