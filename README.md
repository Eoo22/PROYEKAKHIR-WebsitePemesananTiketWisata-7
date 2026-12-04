# Travelinsa - Platform Pemesanan Tiket Wisata Indonesia

> Proyek Akhir Mata Kuliah Pemrograman Berbasis Web Lanjut  
> Tema: **Website Pemesanan Tiket Wisata Indonesia (Domestic Eco & Heritage Tourism)**  
> Gaya Desain: **Nature & Adventure dengan Nuansa 3D Depth**

---

## 1. Deskripsi Aplikasi
**Travelinsa** adalah platform digital berbasis web yang menghubungkan wisatawan nusantara dengan pengelola destinasi wisata di seluruh Indonesia. Pengguna dapat mengeksplorasi destinasi alam, budaya, dan edukasi, mengecek kuota kunjungan secara real-time, memesan tiket, melakukan pembayaran terverifikasi, dan mendapatkan **E-Ticket digital berbasis QR Code**.

---

## 2. Pemenuhan Materi Silabus (Modul 1 – 7)

- **Modul 1 (MVC & Blade Templating):** Master layout [app.blade.php](file:///c:/laragon/www/PROYEKAKHIR-WebsitePemesananTiketWisata-7/resources/views/layouts/app.blade.php), reusable component `<x-destination-card>` di [destination-card.blade.php](file:///c:/laragon/www/PROYEKAKHIR-WebsitePemesananTiketWisata-7/resources/views/components/destination-card.blade.php), asset Vite bundling.
- **Modul 2 (Database & Eloquent ORM):** Relasi One-to-Many & Many-to-Many antar entitas, Eager Loading (`with()`) untuk mengatasi *N+1 problem*, query scopes `scopeActive()`, `scopeFeatured()`, dan `scopeFilter()`.
- **Modul 3 (CRUD & Validasi):** Form Request validation, mass assignment protection `$fillable`, multi-criteria search & filtering (berdasarkan nama, kategori, dan provinsi), pagination Bootstrap 5.
- **Modul 4 (RESTful API & Sanctum):** Endpoint RESTful API `/api/v1/destinations` dan `/api/v1/tickets/validate` di [TourismApiController.php](file:///c:/laragon/www/PROYEKAKHIR-WebsitePemesananTiketWisata-7/app/Http/Controllers/Api/TourismApiController.php), terproteksi Laravel Sanctum.
- **Modul 5 (Autentikasi & RBAC):** Laravel Breeze + Spatie Permission dengan 3 role: **Admin**, **Pengelola Wisata**, dan **Pelanggan**.
- **Modul 6 (Keamanan Web):** Escaping Blade anti-XSS, CSRF token protection, pencegahan IDOR pada e-ticket dan transaksi, DB transaction atomic lock untuk pencegahan over-booking.
- **Modul 7 (Client-Side Interactions & Deployment):** Fetch API asynchronous validation QR Code scanner di dashboard pengelola, siap di-deploy ke Vercel dengan Supabase PostgreSQL.

---

## 3. Akun Pengujian Demo (Seeded)

Semua password akun: `password123`

| Role | Email | Akses & Hak Istimewa |
|:---|:---|:---|
| **Super Admin** | `admin@travelinsa.id` | Dashboard eksekutif, memantau seluruh transaksi nasional, master data |
| **Pengelola Wisata** | `pengelola.bromo@travelinsa.id` | Mengelola Bromo & Borobudur, kuota harian, scan validasi QR Code tiket |
| **Pengelola Wisata** | `pengelola.komodo@travelinsa.id` | Mengelola TN Komodo & Uluwatu Bali, laporan pendapatan |
| **Pelanggan / Wisatawan** | `user@travelinsa.id` | Katalog wisata, pemesanan tiket, pembayaran, akses e-ticket QR Code |

---

## 4. Cara Menjalankan Proyek Secara Lokal

1. **Jalankan Migration & Seeder Data:**
   ```bash
   php artisan migrate:fresh --seed
   ```
2. **Kompilasi Aset Frontend (Vite):**
   ```bash
   npm run build
   ```
3. **Jalankan Local Development Server:**
   ```bash
   php artisan serve
   ```
4. Buka di browser: `http://127.0.0.1:8000`

---

## 5. Alur Pemesanan & Pembayaran (Sandbox Demo)
1. Buka halaman Beranda atau [Katalog Destinasi](http://127.0.0.1:8000/destinasi).
2. Pilih salah satu destinasi (misal: *Taman Nasional Bromo Tengger Semeru*).
3. Tentukan tanggal kunjungan, pilih paket tiket, dan klik **Pesan Tiket Sekarang**.
4. Di halaman pembayaran, klik tombol **Bayar Sekarang (Simulasi Midtrans Sandbox)**.
5. Sistem secara otomatis mencatat pembayaran berhasil, mengurangi kuota kunjungan, dan menerbitkan **E-Ticket resmi dengan QR Code**.
6. Pengelola wisata dapat membuka dashboard dan mencoba tombol **Validasi / Scan Tiket** menggunakan kode tiket yang baru diterbitkan.
