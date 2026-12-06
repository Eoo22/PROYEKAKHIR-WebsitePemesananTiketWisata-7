@extends('layouts.app')

@section('content')

{{-- ===== HERO BANTUAN ===== --}}
<div class="help-hero position-relative overflow-hidden text-white">
    <div class="help-hero-bg" style="background-image: url('{{ asset('images/destinations/candi-borobudur-heritage-sanctuary.jpg') }}');"></div>
    <div class="help-hero-overlay"></div>
    <div class="container position-relative z-1 py-4 py-lg-5 text-center">
        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3"
             style="background:rgba(255,255,255,0.12);border:1px solid rgba(245,158,11,0.45);backdrop-filter:blur(8px);">
            <i class="bi bi-headset text-warning"></i>
            <span class="small fw-semibold">Pusat Bantuan Travelinsa</span>
        </div>
        <h1 class="fw-extrabold mb-3" style="font-size:clamp(1.85rem,3.6vw,2.75rem);letter-spacing:-0.02em;">
            Panduan &amp; Layanan <span style="background:linear-gradient(90deg,#FBBF24,#F59E0B);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">Bantuan Wisatawan</span>
        </h1>
        <p class="text-white-50 mb-4 mx-auto" style="max-width:560px;font-size:0.98rem;">
            Temukan panduan lengkap mencari destinasi, memesan tiket, melakukan pembayaran, memantau status pesanan, hingga penanganan kendala perjalanan Anda.
        </p>

        {{-- Search FAQ --}}
        <div class="mx-auto" style="max-width:520px;">
            <div class="d-flex align-items-center bg-white rounded-pill px-4 py-2 shadow-lg gap-3" style="border:1.5px solid rgba(200,155,60,0.35);">
                <i class="bi bi-search text-success"></i>
                <input type="text" id="faq-search" class="border-0 w-100 bg-transparent text-dark"
                    placeholder="Cari pertanyaan atau topik bantuan..." style="outline:none;font-size:0.9rem;">
            </div>
        </div>
    </div>
    <div style="position:absolute;bottom:-1px;left:0;right:0;height:50px;pointer-events:none;">
        <svg viewBox="0 0 1440 50" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" style="width:100%;height:100%;">
            <path d="M0,25 C480,50 960,0 1440,25 L1440,50 L0,50 Z" fill="#FAF7F0"/>
        </svg>
    </div>
</div>

{{-- ===== QUICK LINKS & KONTEN BANTUAN ===== --}}
<div class="py-5" style="background:#FAF7F0;">
    <div class="container">

        {{-- Topic Cards --}}
        <div class="row g-3 g-md-4 mb-5">
            @php
            $topics = [
                ['icon'=>'bi-compass','title'=>'Cari Destinasi','desc'=>'Cara mencari wisata, filter kategori, provinsi, dan urutkan harga.','anchor'=>'#cari-destinasi','color'=>'#166534','bg'=>'#F0FDF4'],
                ['icon'=>'bi-ticket-perforated','title'=>'Pemesanan Tiket','desc'=>'Langkah memilih paket tiket, tanggal kunjungan, dan konfirmasi booking.','anchor'=>'#pemesanan','color'=>'#0B2918','bg'=>'#DCFCE7'],
                ['icon'=>'bi-credit-card-2-front','title'=>'Pembayaran','desc'=>'Metode pembayaran yang didukung dan batas waktu pelunasan.','anchor'=>'#pembayaran','color'=>'#1D4ED8','bg'=>'#EFF6FF'],
                ['icon'=>'bi-clipboard-check','title'=>'Status & E-Ticket','desc'=>'Cek status pesanan di Tiket Saya dan gunakan kode tiket unik TKT-...','anchor'=>'#eticket','color'=>'#0F766E','bg'=>'#F0FDFA'],
                ['icon'=>'bi-arrow-counterclockwise','title'=>'Pembatalan & Kendala','desc'=>'Ketentuan pembatalan, pesanan kedaluwarsa, dan bantuan kendala.','anchor'=>'#pembatalan','color'=>'#B45309','bg'=>'#FFFBEB'],
                ['icon'=>'bi-headset','title'=>'Kontak & Pengaduan','desc'=>'Informasi kontak layanan resmi dan formulir kirim pesan bantuan.','anchor'=>'#kontak','color'=>'#9A3412','bg'=>'#FFF7ED'],
            ];
            @endphp

            @foreach($topics as $topic)
            <div class="col-lg-4 col-md-6">
                <a href="{{ $topic['anchor'] }}" class="help-topic-card text-decoration-none" style="--topic-color:{{ $topic['color'] }};--topic-bg:{{ $topic['bg'] }};">
                    <div class="help-topic-icon-wrap">
                        <i class="bi {{ $topic['icon'] }}"></i>
                    </div>
                    <div>
                        <div class="fw-bold text-dark mb-1">{{ $topic['title'] }}</div>
                        <div class="text-muted small" style="line-height:1.5;">{{ $topic['desc'] }}</div>
                    </div>
                    <i class="bi bi-arrow-right text-muted ms-auto flex-shrink-0 help-topic-arrow"></i>
                </a>
            </div>
            @endforeach
        </div>

        <div class="row g-5">
            {{-- LEFT: PANDUAN & FAQ --}}
            <div class="col-lg-8">

                {{-- ---- 1. CARA MENCARI DESTINASI WISATA ---- --}}
                <div class="help-section" id="cari-destinasi">
                    <div class="help-section-header">
                        <div class="help-section-icon" style="background:#F0FDF4;color:#166534;">
                            <i class="bi bi-compass"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-1 text-dark">Cara Mencari Destinasi Wisata</h3>
                            <p class="text-muted small mb-0">Panduan menemukan destinasi sesuai preferensi Anda</p>
                        </div>
                    </div>
                    <div class="accordion help-accordion" id="accordionCari">
                        @php $faqCari = [
                            ['q'=>'Bagaimana cara mencari destinasi wisata tertentu?','a'=>'Buka menu "Jelajah Wisata" di navbar atau gunakan kolom pencarian di halaman Beranda. Ketik nama destinasi, deskripsi, nama kota, atau provinsi tujuan lalu tekan tombol "Cari Wisata".'],
                            ['q'=>'Bagaimana cara memfilter wisata berdasarkan kategori atau provinsi?','a'=>'Di halaman Jelajah Wisata, klik salah satu pill kategori (seperti Wisata Alam & Gunung, Pantai & Kepulauan, atau Budaya & Sejarah) dan pilih Provinsi di dropdown filter. Anda juga dapat mengurutkan hasil berdasarkan Terbaru, Unggulan, Harga Terendah, atau Harga Tertinggi.'],
                            ['q'=>'Mengapa beberapa destinasi menampilkan keterangan "Harga dapat berubah, silakan konfirmasi kepada pengelola"?','a'=>'Keterangan tersebut ditampilkan apabila destinasi tidak memiliki tarif tiket masuk tunggal yang terverifikasi (misalnya kawasan pulau bebas biaya masuk atau tarif aktivitas mengikuti operator setempat).'],
                        ]; @endphp
                        @foreach($faqCari as $i => $faq)
                        <div class="accordion-item help-accordion-item" data-faq="{{ strtolower($faq['q']) }}">
                            <h2 class="accordion-header">
                                <button class="accordion-button help-accordion-btn {{ $i > 0 ? 'collapsed' : '' }}"
                                    type="button" data-bs-toggle="collapse"
                                    data-bs-target="#cari{{ $i }}">
                                    {{ $faq['q'] }}
                                </button>
                            </h2>
                            <div id="cari{{ $i }}" class="accordion-collapse collapse {{ $i == 0 ? 'show' : '' }}"
                                 data-bs-parent="#accordionCari">
                                <div class="accordion-body help-accordion-body">{{ $faq['a'] }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- ---- 2. CARA MELAKUKAN PEMESANAN TIKET ---- --}}
                <div class="help-section" id="pemesanan">
                    <div class="help-section-header">
                        <div class="help-section-icon" style="background:#DCFCE7;color:#0B2918;">
                            <i class="bi bi-ticket-perforated"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-1 text-dark">Cara Melakukan Pemesanan Tiket</h3>
                            <p class="text-muted small mb-0">Langkah pemesanan dari pemilihan paket hingga checkout</p>
                        </div>
                    </div>
                    <div class="accordion help-accordion" id="accordionPemesanan">
                        @php $faqPemesanan = [
                            ['q'=>'Bagaimana langkah-langkah memesan tiket di Travelinsa?','a'=>'1) Masuk ke akun Pelanggan Travelinsa Anda (atau daftar terlebih dahulu di halaman Daftar Akun). 2) Buka halaman detail destinasi yang berstatus Buka. 3) Pilih Tanggal Kunjungan (mulai hari ini ke depan), Paket Tiket, dan Jumlah Tiket (1–5 tiket per transaksi). 4) Lengkapi data wajib tiap penumpang (Nama Lengkap, No. HP, Email, dan NIK 16 digit), lalu klik "Pesan Tiket Sekarang".'],
                            ['q'=>'Apakah saya perlu memiliki akun Pelanggan untuk memesan tiket?','a'=>'Ya, pemesanan tiket hanya dapat dilakukan oleh akun Pelanggan yang aktif agar riwayat transaksi, verifikasi pembayaran, dan daftar kode tiket unik Anda tersimpan aman di menu "Tiket Saya".'],
                            ['q'=>'Apakah harga yang tampil di halaman detail sama dengan total tagihan?','a'=>'Ya. Harga satuan di kartu katalog dan halaman detail mengacu pada paket tiket resmi di database. Pada proses checkout, total tagihan dihitung dari (Harga Paket × Jumlah Tiket) + Biaya Layanan Sistem Rp 3.000.'],
                        ]; @endphp
                        @foreach($faqPemesanan as $i => $faq)
                        <div class="accordion-item help-accordion-item" data-faq="{{ strtolower($faq['q']) }}">
                            <h2 class="accordion-header">
                                <button class="accordion-button help-accordion-btn {{ $i > 0 ? 'collapsed' : '' }}"
                                    type="button" data-bs-toggle="collapse"
                                    data-bs-target="#pemesanan{{ $i }}">
                                    {{ $faq['q'] }}
                                </button>
                            </h2>
                            <div id="pemesanan{{ $i }}" class="accordion-collapse collapse {{ $i == 0 ? 'show' : '' }}"
                                 data-bs-parent="#accordionPemesanan">
                                <div class="accordion-body help-accordion-body">{{ $faq['a'] }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- ---- 3. CARA MELAKUKAN PEMBAYARAN ---- --}}
                <div class="help-section" id="pembayaran">
                    <div class="help-section-header">
                        <div class="help-section-icon" style="background:#EFF6FF;color:#1D4ED8;">
                            <i class="bi bi-credit-card-2-front"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-1 text-dark">Cara Melakukan Pembayaran</h3>
                            <p class="text-muted small mb-0">Panduan pelunasan dan tenggat waktu transaksi</p>
                        </div>
                    </div>
                    <div class="accordion help-accordion" id="accordionPembayaran">
                        @php $faqPembayaran = [
                            ['q'=>'Bagaimana cara menyelesaikan pembayaran setelah checkout?','a'=>'Setelah menekan "Pesan Tiket Sekarang", pilih metode pembayaran manual (BCA, Mandiri, BRI, BNI, atau QRIS), transfer sesuai total tagihan, lalu unggah bukti pembayaran (JPG/JPEG/PNG/WEBP) agar diverifikasi oleh Admin atau Pengelola Wisata.'],
                            ['q'=>'Berapa lama batas waktu pembayaran pesanan?','a'=>'Pesanan berstatus PENDING memiliki batas waktu 3 menit sebelum bukti bayar diunggah. Setelah bukti pembayaran berhasil diunggah, timer otomatis dihentikan dan status berubah menjadi WAITING_VERIFICATION hingga Admin/Pengelola memverifikasi.'],
                            ['q'=>'Apa yang terjadi jika bukti pembayaran ditolak?','a'=>'Jika bukti pembayaran ditolak, alasan penolakan akan ditampilkan pada halaman Pembayaran dan Tiket Saya, lalu Anda diberi waktu untuk mengunggah ulang bukti pembayaran yang benar.'],
                        ]; @endphp
                        @foreach($faqPembayaran as $i => $faq)
                        <div class="accordion-item help-accordion-item" data-faq="{{ strtolower($faq['q']) }}">
                            <h2 class="accordion-header">
                                <button class="accordion-button help-accordion-btn collapsed"
                                    type="button" data-bs-toggle="collapse"
                                    data-bs-target="#pembayaran{{ $i }}">
                                    {{ $faq['q'] }}
                                </button>
                            </h2>
                            <div id="pembayaran{{ $i }}" class="accordion-collapse collapse"
                                 data-bs-parent="#accordionPembayaran">
                                <div class="accordion-body help-accordion-body">{{ $faq['a'] }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- ---- 4. MELIHAT STATUS PEMESANAN & E-TICKET ---- --}}
                <div class="help-section" id="eticket">
                    <div class="help-section-header">
                        <div class="help-section-icon" style="background:#F0FDFA;color:#0F766E;">
                            <i class="bi bi-clipboard-check"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-1 text-dark">Status Pemesanan &amp; E-Ticket</h3>
                            <p class="text-muted small mb-0">Memantau status pesanan dan menggunakan QR Code</p>
                        </div>
                    </div>
                    <div class="accordion help-accordion" id="accordionEticket">
                        @php $faqEticket = [
                            ['q'=>'Bagaimana cara melihat status pemesanan saya?','a'=>'Masuk ke akun Pelanggan Anda, klik menu nama akun di pojok kanan atas navbar, lalu pilih "Tiket Saya". Di halaman tersebut Anda dapat melihat seluruh riwayat pesanan beserta statusnya (PENDING, WAITING_VERIFICATION, REJECTED, PAID, atau EXPIRED).'],
                            ['q'=>'Bagaimana cara mengakses dan menggunakan E-Ticket?','a'=>'Untuk pesanan yang berstatus PAID, klik tombol "Detail Tiket" pada daftar pesanan Anda. Tunjukkan kode tiket unik (TKT-...) kepada petugas loket destinasi saat hari kunjungan untuk divalidasi satu per satu.'],
                            ['q'=>'Apakah satu pemesanan dengan banyak tiket mendapat kode tiket masing-masing?','a'=>'Ya. Sistem menerbitkan 1 kode tiket unik (TKT-...) terpisah untuk setiap lembar tiket beserta data masing-masing penumpang.'],
                        ]; @endphp
                        @foreach($faqEticket as $i => $faq)
                        <div class="accordion-item help-accordion-item" data-faq="{{ strtolower($faq['q']) }}">
                            <h2 class="accordion-header">
                                <button class="accordion-button help-accordion-btn collapsed"
                                    type="button" data-bs-toggle="collapse"
                                    data-bs-target="#eticket{{ $i }}">
                                    {{ $faq['q'] }}
                                </button>
                            </h2>
                            <div id="eticket{{ $i }}" class="accordion-collapse collapse"
                                 data-bs-parent="#accordionEticket">
                                <div class="accordion-body help-accordion-body">{{ $faq['a'] }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- ---- 5. PEMBATALAN, KENDALA & AKUN ---- --}}
                <div class="help-section" id="pembatalan">
                    <div class="help-section-header">
                        <div class="help-section-icon" style="background:#FFFBEB;color:#B45309;">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-1 text-dark">Pembatalan, Kendala &amp; Akun</h3>
                            <p class="text-muted small mb-0">Penanganan kendala pemesanan dan pengaturan akun</p>
                        </div>
                    </div>
                    <div class="accordion help-accordion" id="accordionPembatalan">
                        @php $faqPembatalan = [
                            ['q'=>'Apakah tersedia fitur pembatalan mandiri untuk pesanan yang sudah dibayar?','a'=>'Saat ini pembatalan mandiri otomatis belum tersedia di sistem untuk tiket berstatus PAID. Untuk pesanan yang masih berstatus PENDING dan belum dibayar, pesanan tidak akan memotong kuota final jika dibiarkan hingga batas waktu berakhir. Untuk pengajuan pembatalan atau kendala jadwal pada tiket PAID, silakan hubungi pengelola destinasi atau admin dengan menyertakan kode booking Anda.'],
                            ['q'=>'Bagaimana cara mengubah profil atau kata sandi akun saya?','a'=>'Klik nama Anda di pojok kanan atas navbar lalu pilih "Pengaturan Profil". Anda dapat memperbarui nama, alamat email, atau kata sandi akun pada halaman tersebut.'],
                            ['q'=>'Bagaimana jika saya lupa kata sandi saat ingin masuk?','a'=>'Pada halaman Masuk, klik tautan "Lupa kata sandi?", lalu masukkan alamat email terdaftar Anda untuk menerima tautan pengaturan ulang kata sandi.'],
                        ]; @endphp
                        @foreach($faqPembatalan as $i => $faq)
                        <div class="accordion-item help-accordion-item" data-faq="{{ strtolower($faq['q']) }}">
                            <h2 class="accordion-header">
                                <button class="accordion-button help-accordion-btn collapsed"
                                    type="button" data-bs-toggle="collapse"
                                    data-bs-target="#pembatalan{{ $i }}">
                                    {{ $faq['q'] }}
                                </button>
                            </h2>
                            <div id="pembatalan{{ $i }}" class="accordion-collapse collapse"
                                 data-bs-parent="#accordionPembatalan">
                                <div class="accordion-body help-accordion-body">{{ $faq['a'] }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

            </div>{{-- end col-lg-8 --}}

            {{-- RIGHT: KONTAK & FORMULIR PENGADUAN --}}
            <div class="col-lg-4">
                <div class="position-sticky" style="top: 96px;">

                    {{-- Contact Info (Honest Config-Driven) --}}
                    <div class="help-contact-card mb-4" id="kontak">
                        <div class="help-contact-header">
                            <i class="bi bi-headset fs-4 text-warning"></i>
                            <div>
                                <div class="fw-bold text-white">Kontak Layanan Bantuan</div>
                                <div class="text-white-50 small">Layanan resmi Travelinsa</div>
                            </div>
                        </div>

                        @php
                            $contactEmail = config('travelinsa.contact_email', 'travelinsa@gmail.com');
                            $contactPhone = config('travelinsa.contact_phone', '08883114099');
                            $whatsapp     = config('travelinsa.whatsapp', '628883114099');
                            $officeAddress= config('travelinsa.office_address');
                            $supportHours = config('travelinsa.support_hours', '08.00–16.00 WIB');
                        @endphp

                        <div class="help-contact-info-list">
                            <div class="help-contact-info-item">
                                <div class="help-contact-info-icon" style="background:#F0FDF4;color:#166534;">
                                    <i class="bi bi-envelope-fill"></i>
                                </div>
                                <div>
                                    <div class="text-white-50" style="font-size:0.72rem;">Email Layanan</div>
                                    <a href="mailto:{{ $contactEmail }}" class="fw-semibold small text-white text-decoration-none">{{ $contactEmail }}</a>
                                </div>
                            </div>

                            <div class="help-contact-info-item">
                                <div class="help-contact-info-icon" style="background:#EFF6FF;color:#1D4ED8;">
                                    <i class="bi bi-telephone-fill"></i>
                                </div>
                                <div>
                                    <div class="text-white-50" style="font-size:0.72rem;">Telepon / WhatsApp</div>
                                    <div class="fw-semibold small text-white">{{ $contactPhone }}</div>
                                </div>
                            </div>

                            <div class="help-contact-info-item">
                                <div class="help-contact-info-icon" style="background:#FFFBEB;color:#B45309;">
                                    <i class="bi bi-clock-fill"></i>
                                </div>
                                <div>
                                    <div class="text-white-50" style="font-size:0.72rem;">Jam Operasional</div>
                                    <div class="fw-semibold small text-white">{{ $supportHours }}</div>
                                </div>
                            </div>

                            @if($officeAddress)
                            <div class="help-contact-info-item">
                                <div class="help-contact-info-icon" style="background:#FFF7ED;color:#C2410C;">
                                    <i class="bi bi-geo-alt-fill"></i>
                                </div>
                                <div>
                                    <div class="text-white-50" style="font-size:0.72rem;">Alamat Sekretariat</div>
                                    <div class="fw-semibold small text-white">{{ $officeAddress }}</div>
                                </div>
                            </div>
                            @endif
                        </div>

                        <div class="d-grid gap-2 mt-3 pt-3 border-top border-white border-opacity-15">
                            <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Halo Admin Travelinsa, saya membutuhkan bantuan terkait pemesanan tiket.') }}"
                               target="_blank" rel="noopener"
                               class="btn btn-success btn-sm fw-bold rounded-3 py-2">
                                <i class="bi bi-whatsapp me-1"></i> Hubungi via WhatsApp ({{ $contactPhone }})
                            </a>
                            <div class="d-flex gap-2">
                                <a href="mailto:{{ $contactEmail }}" class="btn btn-light btn-sm fw-semibold rounded-3 flex-fill py-2 text-dark">
                                    <i class="bi bi-envelope me-1"></i> Email
                                </a>
                                <a href="tel:{{ $contactPhone }}" class="btn btn-outline-light btn-sm fw-semibold rounded-3 flex-fill py-2">
                                    <i class="bi bi-telephone me-1"></i> Telepon
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Contact Form --}}
                    <div class="help-form-card">
                        <h5 class="fw-bold text-dark mb-1">Formulir Pesan Bantuan</h5>
                        <p class="text-muted small mb-4">Kirimkan pertanyaan atau laporan kendala Anda (sertakan kode booking jika ada).</p>

                        @if(session('help_success'))
                            <div class="alert alert-success rounded-3 small py-2">
                                <i class="bi bi-check-circle me-1"></i>{{ session('help_success') }}
                            </div>
                        @endif

                        <form action="{{ route('help.contact') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-muted">Nama Anda</label>
                                <input type="text" name="contact_name" class="form-control rounded-3 @error('contact_name') is-invalid @enderror"
                                    placeholder="Masukkan nama lengkap"
                                    value="{{ old('contact_name', auth()->user()?->name) }}" required>
                                @error('contact_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-muted">Alamat Email</label>
                                <input type="email" name="contact_email" class="form-control rounded-3 @error('contact_email') is-invalid @enderror"
                                    placeholder="email@contoh.com"
                                    value="{{ old('contact_email', auth()->user()?->email) }}" required>
                                @error('contact_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-muted">Topik Bantuan</label>
                                <select name="contact_topic" class="form-select rounded-3 @error('contact_topic') is-invalid @enderror" required>
                                    <option value="">Pilih topik...</option>
                                    <option value="pemesanan" {{ old('contact_topic')=='pemesanan'?'selected':'' }}>Pemesanan Tiket</option>
                                    <option value="pembayaran" {{ old('contact_topic')=='pembayaran'?'selected':'' }}>Masalah Pembayaran</option>
                                    <option value="pembatalan" {{ old('contact_topic')=='pembatalan'?'selected':'' }}>Pembatalan &amp; Jadwal</option>
                                    <option value="eticket" {{ old('contact_topic')=='eticket'?'selected':'' }}>E-Ticket &amp; QR Code</option>
                                    <option value="akun" {{ old('contact_topic')=='akun'?'selected':'' }}>Masalah Akun</option>
                                    <option value="lainnya" {{ old('contact_topic')=='lainnya'?'selected':'' }}>Lainnya</option>
                                </select>
                                @error('contact_topic')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-semibold text-muted">Pesan / Keluhan</label>
                                <textarea name="contact_message" rows="4" class="form-control rounded-3 @error('contact_message') is-invalid @enderror"
                                    placeholder="Deskripsikan masalah atau pertanyaan Anda secara detail..." required>{{ old('contact_message') }}</textarea>
                                @error('contact_message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <button type="submit" class="btn w-100 fw-bold py-2 rounded-3"
                                style="background:linear-gradient(135deg,#0B2918,#166534);color:white;border:none;">
                                <i class="bi bi-send me-2"></i>Kirim Pesan Bantuan
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>{{-- end row --}}

    </div>
</div>

@push('styles')
<style>
.help-hero {
    background: #051A0E;
    padding: 3.5rem 0 4.5rem;
}
.help-hero-bg {
    position: absolute;
    inset: 0;
    background-size: cover;
    background-position: center 35%;
    opacity: 0.35;
}
.help-hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(160deg, rgba(5,26,14,0.92) 0%, rgba(11,41,24,0.78) 100%);
}

/* Topic Cards */
.help-topic-card {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.2rem;
    background: white;
    border-radius: 1.1rem;
    border: 1.5px solid #E5DEC9;
    transition: all 0.25s ease;
    color: #334155;
    height: 100%;
}
.help-topic-card:hover {
    border-color: var(--topic-color);
    box-shadow: 0 8px 24px rgba(11,41,24,0.08);
    transform: translateY(-2px);
    color: #334155;
}
.help-topic-icon-wrap {
    width: 48px; height: 48px; flex-shrink: 0;
    border-radius: 12px;
    background: var(--topic-bg);
    color: var(--topic-color);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.3rem;
    transition: transform 0.2s;
}
.help-topic-card:hover .help-topic-icon-wrap { transform: scale(1.08); }
.help-topic-arrow { transition: transform 0.2s; }
.help-topic-card:hover .help-topic-arrow { transform: translateX(4px); }

/* FAQ Sections */
.help-section {
    background: linear-gradient(180deg, #FFFFFF 0%, #FCFBF8 100%);
    border-radius: 1.25rem;
    padding: 1.75rem;
    margin-bottom: 1.5rem;
    border: 1.5px solid #D6E0D3;
    box-shadow: 0 4px 16px rgba(18, 56, 36, 0.05);
}
.help-section-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.35rem;
}
.help-section-icon {
    width: 50px; height: 50px; flex-shrink: 0;
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.35rem;
}
.help-accordion { display: flex; flex-direction: column; gap: 8px; }
.help-accordion-item {
    border: 1px solid #EDE8DC !important;
    border-radius: 10px !important;
    overflow: hidden;
}
.help-accordion-btn {
    font-size: 0.9rem;
    font-weight: 600;
    color: #1E293B !important;
    background: white !important;
    padding: 1rem 1.25rem;
    border: none;
    box-shadow: none !important;
}
.help-accordion-btn:not(.collapsed) {
    color: #0B2918 !important;
    background: #F0FDF4 !important;
}
.help-accordion-body {
    font-size: 0.88rem;
    line-height: 1.7;
    color: #475569;
    padding: 0.75rem 1.25rem 1.25rem;
    background: #FAFFFE;
}

/* Contact Card */
.help-contact-card {
    background: linear-gradient(145deg, #123824, #1F6E43);
    border-radius: 1.25rem;
    padding: 1.5rem;
    color: white;
    border: 1.5px solid rgba(223, 204, 162, 0.45);
    box-shadow: 0 12px 28px rgba(18, 56, 36, 0.16);
}
.help-contact-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid rgba(255,255,255,0.15);
    margin-bottom: 1rem;
}
.help-contact-info-list { display: flex; flex-direction: column; gap: 0.85rem; }
.help-contact-info-item { display: flex; align-items: center; gap: 0.75rem; }
.help-contact-info-icon {
    width: 36px; height: 36px; flex-shrink: 0;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.95rem;
}

/* Contact Form */
.help-form-card {
    background: linear-gradient(180deg, #FFFFFF 0%, #FCFBF8 100%);
    border-radius: 1.25rem;
    padding: 1.75rem;
    border: 1.5px solid #D6E0D3;
    box-shadow: 0 4px 16px rgba(18, 56, 36, 0.05);
}
.help-form-card .form-control, .help-form-card .form-select {
    border: 1.5px solid #E2E8F0;
    font-size: 0.88rem;
    padding: 10px 14px;
    transition: border-color 0.2s;
}
.help-form-card .form-control:focus, .help-form-card .form-select:focus {
    border-color: #166534;
    box-shadow: 0 0 0 3px rgba(22,101,52,0.12);
}
</style>
@endpush

@push('scripts')
<script>
const searchInput = document.getElementById('faq-search');
if (searchInput) {
    searchInput.addEventListener('input', function () {
        const q = this.value.toLowerCase().trim();
        document.querySelectorAll('.help-accordion-item').forEach(item => {
            const text = (item.dataset.faq || '') + item.innerText.toLowerCase();
            item.style.display = !q || text.includes(q) ? '' : 'none';
        });
    });
}
</script>
@endpush

@endsection
