<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Category;
use App\Models\Province;
use App\Models\City;
use App\Models\Destination;
use App\Models\DestinationImage;
use App\Models\TicketPackage;
use App\Models\DailyQuota;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Payment;
use App\Models\Eticket;
use App\Models\Review;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class TourismSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles & Permissions (Modul 5 RBAC)
        $roleAdmin = Role::firstOrCreate(['name' => 'Admin']);
        $rolePengelola = Role::firstOrCreate(['name' => 'Pengelola Wisata']);
        $rolePelanggan = Role::firstOrCreate(['name' => 'Pelanggan']);

        $permissions = [
            'manage-users',
            'manage-categories',
            'manage-all-destinations',
            'manage-own-destinations',
            'manage-tickets',
            'validate-tickets',
            'view-reports',
            'create-booking',
            'review-destination',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        $roleAdmin->syncPermissions([
            'manage-users',
            'manage-categories',
            'manage-all-destinations',
            'manage-tickets',
            'validate-tickets',
            'view-reports',
        ]);

        $rolePengelola->syncPermissions([
            'manage-own-destinations',
            'manage-tickets',
            'validate-tickets',
            'view-reports',
        ]);

        $rolePelanggan->syncPermissions([
            'create-booking',
            'review-destination',
        ]);

        // 2. Users Demo
        $admin = User::firstOrCreate(
            ['email' => 'admin@travelinsa.id'],
            [
                'name' => 'Super Administrator',
                'phone' => '081234567890',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole($roleAdmin);

        $pengelola1 = User::firstOrCreate(
            ['email' => 'pengelola.bromo@travelinsa.id'],
            [
                'name' => 'Budi Santoso (Pengelola Wisata Jawa)',
                'phone' => '081298765432',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );
        $pengelola1->assignRole($rolePengelola);

        $pengelola2 = User::firstOrCreate(
            ['email' => 'pengelola.komodo@travelinsa.id'],
            [
                'name' => 'Gede Wirawan (Pengelola Wisata Bali & NTT)',
                'phone' => '081277889900',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );
        $pengelola2->assignRole($rolePengelola);

        $pelanggan = User::firstOrCreate(
            ['email' => 'user@travelinsa.id'],
            [
                'name' => 'Ahmad Rizky (Wisatawan)',
                'phone' => '081311223344',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );
        $pelanggan->assignRole($rolePelanggan);

        // 3. Categories (6 Kategori Sesuai Rencana)
        $categoriesData = [
            ['name' => 'Wisata Alam & Gunung', 'slug' => 'alam-gunung', 'icon' => 'bi-tree', 'description' => 'Keindahan gunung berapi, lembah hijau, dan panorama puncak Indonesia.'],
            ['name' => 'Pantai & Kepulauan', 'slug' => 'pantai-kepulauan', 'icon' => 'bi-water', 'description' => 'Garis pantai tropis, terumbu karang eksotis, dan surga bawah laut.'],
            ['name' => 'Taman Nasional & Konservasi', 'slug' => 'taman-nasional', 'icon' => 'bi-shield-check', 'description' => 'Habitat flora dan fauna endemik nusantara yang dilindungi.'],
            ['name' => 'Budaya & Sejarah', 'slug' => 'budaya-sejarah', 'icon' => 'bi-bank', 'description' => 'Candi megah, istana keraton, dan kekayaan tradisi masa lalu.'],
            ['name' => 'Rekreasi Keluarga', 'slug' => 'rekreasi-keluarga', 'icon' => 'bi-emoji-smile', 'description' => 'Wahana permainan ceria dan tempat berkumpul bersama keluarga.'],
            ['name' => 'Edukasi & Agrowisata', 'slug' => 'edukasi-agrowisata', 'icon' => 'bi-book', 'description' => 'Belajar langsung di perkebunan teh, sains alam, dan fauna interaktif.'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        // 4. Provinces & Cities
        $provincesData = [
            'Jatim' => ['name' => 'Jawa Timur', 'code' => '35'],
            'Jateng' => ['name' => 'Jawa Tengah', 'code' => '33'],
            'Jabar' => ['name' => 'Jawa Barat', 'code' => '32'],
            'DIY' => ['name' => 'Daerah Istimewa Yogyakarta', 'code' => '34'],
            'Bali' => ['name' => 'Bali', 'code' => '51'],
            'NTB' => ['name' => 'Nusa Tenggara Barat', 'code' => '52'],
            'NTT' => ['name' => 'Nusa Tenggara Timur', 'code' => '53'],
            'Sumut' => ['name' => 'Sumatera Utara', 'code' => '12'],
            'Sumbar' => ['name' => 'Sumatera Barat', 'code' => '13'],
            'Papua' => ['name' => 'Papua Barat', 'code' => '92'],
            'Sulsel' => ['name' => 'Sulawesi Selatan', 'code' => '73'],
            'Sulteng' => ['name' => 'Sulawesi Tengah', 'code' => '72'],
        ];

        $provinces = [];
        foreach ($provincesData as $key => $pData) {
            $provinces[$key] = Province::firstOrCreate(['name' => $pData['name']], $pData);
        }

        // Cities
        $cities = [
            'Probolinggo' => City::firstOrCreate(['province_id' => $provinces['Jatim']->id, 'name' => 'Kabupaten Probolinggo', 'type' => 'Kabupaten']),
            'Banyuwangi' => City::firstOrCreate(['province_id' => $provinces['Jatim']->id, 'name' => 'Kabupaten Banyuwangi', 'type' => 'Kabupaten']),
            'Lumajang' => City::firstOrCreate(['province_id' => $provinces['Jatim']->id, 'name' => 'Kabupaten Lumajang', 'type' => 'Kabupaten']),
            'Malang' => City::firstOrCreate(['province_id' => $provinces['Jatim']->id, 'name' => 'Kabupaten Malang', 'type' => 'Kabupaten']),
            'Batu' => City::firstOrCreate(['province_id' => $provinces['Jatim']->id, 'name' => 'Kota Batu', 'type' => 'Kota']),
            'Situbondo' => City::firstOrCreate(['province_id' => $provinces['Jatim']->id, 'name' => 'Kabupaten Situbondo', 'type' => 'Kabupaten']),
            'Magelang' => City::firstOrCreate(['province_id' => $provinces['Jateng']->id, 'name' => 'Kabupaten Magelang', 'type' => 'Kabupaten']),
            'Wonosobo' => City::firstOrCreate(['province_id' => $provinces['Jateng']->id, 'name' => 'Kabupaten Wonosobo', 'type' => 'Kabupaten']),
            'Karanganyar' => City::firstOrCreate(['province_id' => $provinces['Jateng']->id, 'name' => 'Kabupaten Karanganyar', 'type' => 'Kabupaten']),
            'Semarang' => City::firstOrCreate(['province_id' => $provinces['Jateng']->id, 'name' => 'Kota Semarang', 'type' => 'Kota']),
            'Jepara' => City::firstOrCreate(['province_id' => $provinces['Jateng']->id, 'name' => 'Kabupaten Jepara', 'type' => 'Kabupaten']),
            'Bandung' => City::firstOrCreate(['province_id' => $provinces['Jabar']->id, 'name' => 'Kabupaten Bandung', 'type' => 'Kabupaten']),
            'BandungBarat' => City::firstOrCreate(['province_id' => $provinces['Jabar']->id, 'name' => 'Kabupaten Bandung Barat', 'type' => 'Kabupaten']),
            'Bogor' => City::firstOrCreate(['province_id' => $provinces['Jabar']->id, 'name' => 'Kabupaten Bogor', 'type' => 'Kabupaten']),
            'Pangandaran' => City::firstOrCreate(['province_id' => $provinces['Jabar']->id, 'name' => 'Kabupaten Pangandaran', 'type' => 'Kabupaten']),
            'Sleman' => City::firstOrCreate(['province_id' => $provinces['DIY']->id, 'name' => 'Kabupaten Sleman', 'type' => 'Kabupaten']),
            'Gunungkidul' => City::firstOrCreate(['province_id' => $provinces['DIY']->id, 'name' => 'Kabupaten Gunungkidul', 'type' => 'Kabupaten']),
            'Bantul' => City::firstOrCreate(['province_id' => $provinces['DIY']->id, 'name' => 'Kabupaten Bantul', 'type' => 'Kabupaten']),
            'Yogya' => City::firstOrCreate(['province_id' => $provinces['DIY']->id, 'name' => 'Kota Yogyakarta', 'type' => 'Kota']),
            'Badung' => City::firstOrCreate(['province_id' => $provinces['Bali']->id, 'name' => 'Kabupaten Badung', 'type' => 'Kabupaten']),
            'Klungkung' => City::firstOrCreate(['province_id' => $provinces['Bali']->id, 'name' => 'Kabupaten Klungkung', 'type' => 'Kabupaten']),
            'Tabanan' => City::firstOrCreate(['province_id' => $provinces['Bali']->id, 'name' => 'Kabupaten Tabanan', 'type' => 'Kabupaten']),
            'Gianyar' => City::firstOrCreate(['province_id' => $provinces['Bali']->id, 'name' => 'Kabupaten Gianyar', 'type' => 'Kabupaten']),
            'Bangli' => City::firstOrCreate(['province_id' => $provinces['Bali']->id, 'name' => 'Kabupaten Bangli', 'type' => 'Kabupaten']),
            'LombokUtara' => City::firstOrCreate(['province_id' => $provinces['NTB']->id, 'name' => 'Kabupaten Lombok Utara', 'type' => 'Kabupaten']),
            'LombokTengah' => City::firstOrCreate(['province_id' => $provinces['NTB']->id, 'name' => 'Kabupaten Lombok Tengah', 'type' => 'Kabupaten']),
            'Manggarai' => City::firstOrCreate(['province_id' => $provinces['NTT']->id, 'name' => 'Kabupaten Manggarai Barat', 'type' => 'Kabupaten']),
            'SumbaBarat' => City::firstOrCreate(['province_id' => $provinces['NTT']->id, 'name' => 'Kabupaten Sumba Barat Daya', 'type' => 'Kabupaten']),
            'Samosir' => City::firstOrCreate(['province_id' => $provinces['Sumut']->id, 'name' => 'Kabupaten Samosir', 'type' => 'Kabupaten']),
            'Karo' => City::firstOrCreate(['province_id' => $provinces['Sumut']->id, 'name' => 'Kabupaten Karo', 'type' => 'Kabupaten']),
            'Agam' => City::firstOrCreate(['province_id' => $provinces['Sumbar']->id, 'name' => 'Kabupaten Agam', 'type' => 'Kabupaten']),
            'LimaPuluh' => City::firstOrCreate(['province_id' => $provinces['Sumbar']->id, 'name' => 'Kabupaten Lima Puluh Kota', 'type' => 'Kabupaten']),
            'RajaAmpat' => City::firstOrCreate(['province_id' => $provinces['Papua']->id, 'name' => 'Kabupaten Raja Ampat', 'type' => 'Kabupaten']),
            'Toraja' => City::firstOrCreate(['province_id' => $provinces['Sulsel']->id, 'name' => 'Kabupaten Tana Toraja', 'type' => 'Kabupaten']),
            'Maros' => City::firstOrCreate(['province_id' => $provinces['Sulsel']->id, 'name' => 'Kabupaten Maros', 'type' => 'Kabupaten']),
            'TojoUna' => City::firstOrCreate(['province_id' => $provinces['Sulteng']->id, 'name' => 'Kabupaten Tojo Una-Una', 'type' => 'Kabupaten']),
        ];

        // 5. Destinasi Wisata Indonesia Lengkap (36 Destinasi Premium & Terverifikasi Gambar Realistis 3D)
        $destinationsData = [
            // 1. Gunung Bromo
            [
                'user_id' => $pengelola1->id,
                'category_id' => $categories['alam-gunung']->id,
                'province_id' => $provinces['Jatim']->id,
                'city_id' => $cities['Probolinggo']->id,
                'name' => 'Taman Nasional Bromo Tengger Semeru',
                'slug' => 'taman-nasional-bromo-tengger-semeru',
                'description' => 'Gunung Bromo menyuguhkan panorama fajar magis di atas lautan pasir berbisik dan kawah aktif dengan latar siluet puncak Semeru yang megah.',
                'address' => 'Kawasan Bromo Tengger Semeru, Sukapura, Probolinggo',
                'latitude' => -7.9424936,
                'longitude' => 112.9530122,
                'default_price' => 54000,
                'default_quota' => 300,
                'opening_hours' => '03:00 - 18:00 WIB',
                'is_featured' => true,
                'is_active' => true,
                'image' => '/images/destinations/alam-gunung.jpg',
                'packages' => [
                    ['name' => 'Tiket Masuk Domestik (Weekday)', 'price' => 54000, 'description' => 'Tarif resmi PNBP PP 36/2024 wisatawan nusantara hari kerja (termasuk asuransi).'],
                    ['name' => 'Tiket Masuk Domestik (Weekend & Libur)', 'price' => 79000, 'description' => 'Tarif resmi PNBP PP 36/2024 wisatawan nusantara akhir pekan & hari libur (termasuk asuransi).'],
                    ['name' => 'Tiket Masuk Mancanegara (WNA)', 'price' => 255000, 'description' => 'Tarif resmi PNBP PP 36/2024 wisatawan mancanegara (termasuk asuransi).'],
                ],
            ],
            // 2. Kawah Ijen
            [
                'user_id' => $pengelola1->id,
                'category_id' => $categories['alam-gunung']->id,
                'province_id' => $provinces['Jatim']->id,
                'city_id' => $cities['Banyuwangi']->id,
                'name' => 'Kawah Ijen & Blue Fire Phenomenon',
                'slug' => 'kawah-ijen-blue-fire-phenomenon',
                'description' => 'Danau kawah asam terbesar di dunia dengan fenomena api biru alami (blue fire) langka yang hanya ada dua di dunia serta danau toska berkabut mistis.',
                'address' => 'Paltuding, Tamansari, Licin, Kabupaten Banyuwangi',
                'latitude' => -8.058333,
                'longitude' => 114.242222,
                'default_price' => 20000,
                'default_quota' => 200,
                'opening_hours' => '02:00 - 12:00 WIB',
                'is_featured' => true,
                'is_active' => true,
                'image' => '/images/destinations/kawah-ijen-blue-fire-phenomenon.jpg',
                'packages' => [
                    ['name' => 'Tiket Masuk TWA Kawah Ijen Domestik (Weekday)', 'price' => 20000, 'description' => 'Tarif resmi masuk TWA Kawah Ijen wisatawan nusantara hari kerja.'],
                    ['name' => 'Tiket Masuk TWA Kawah Ijen Domestik (Weekend)', 'price' => 30000, 'description' => 'Tarif resmi masuk TWA Kawah Ijen wisatawan nusantara akhir pekan & libur.'],
                    ['name' => 'Tiket Masuk TWA Kawah Ijen Mancanegara (WNA)', 'price' => 150000, 'description' => 'Tarif resmi masuk TWA Kawah Ijen wisatawan mancanegara.'],
                ],
            ],
            // 3. Air Terjun Tumpak Sewu
            [
                'user_id' => $pengelola1->id,
                'category_id' => $categories['alam-gunung']->id,
                'province_id' => $provinces['Jatim']->id,
                'city_id' => $cities['Lumajang']->id,
                'name' => 'Air Terjun Tumpak Sewu Coban Sewu',
                'slug' => 'air-terjun-tumpak-sewu-coban-sewu',
                'description' => 'Dijuluki sebagai Niagara-nya Indonesia, air terjun setengah lingkaran setinggi 120 meter yang mengalir deras di dinding tebing berlumut hijau nan dramatis.',
                'address' => 'Desa Sidomulyo, Pronojiwo, Kabupaten Lumajang',
                'latitude' => -8.231944,
                'longitude' => 112.919444,
                'default_price' => 20000,
                'default_quota' => 250,
                'opening_hours' => '07:00 - 16:00 WIB',
                'is_featured' => true,
                'is_active' => true,
                'image' => '/images/destinations/air-terjun-tumpak-sewu-coban-sewu.jpg',
                'packages' => [
                    ['name' => 'Tiket Masuk Panorama Tumpak Sewu (Domestik)', 'price' => 20000, 'description' => 'Tiket masuk kawasan panorama Air Terjun Tumpak Sewu untuk wisatawan domestik.'],
                    ['name' => 'Tiket Masuk Panorama Tumpak Sewu (Mancanegara)', 'price' => 100000, 'description' => 'Tiket masuk kawasan panorama Air Terjun Tumpak Sewu untuk wisatawan mancanegara.'],
                ],
            ],
            // 4. Candi Borobudur
            [
                'user_id' => $pengelola1->id,
                'category_id' => $categories['budaya-sejarah']->id,
                'province_id' => $provinces['Jateng']->id,
                'city_id' => $cities['Magelang']->id,
                'name' => 'Candi Borobudur Heritage Sanctuary',
                'slug' => 'candi-borobudur-heritage-sanctuary',
                'description' => 'Monumen Buddha terbesar di dunia peninggalan wangsa Syailendra abad ke-9 dengan ribuan relief filosofis dan stupa megah di pelataran bukit hijau.',
                'address' => 'Jl. Badrawati, Kawasan Candi Borobudur, Magelang',
                'latitude' => -7.6078738,
                'longitude' => 110.2037513,
                'default_price' => 35000,
                'default_quota' => 500,
                'opening_hours' => '06:30 - 17:00 WIB',
                'is_featured' => true,
                'is_active' => true,
                'image' => '/images/destinations/candi-borobudur-heritage-sanctuary.jpg',
                'packages' => [
                    ['name' => 'Pelataran Candi Domestik (Anak-anak)', 'price' => 35000, 'description' => 'Akses halaman pelataran candi untuk anak-anak WNI.'],
                    ['name' => 'Pelataran Candi Domestik (Dewasa)', 'price' => 65000, 'description' => 'Akses halaman pelataran candi untuk dewasa WNI.'],
                    ['name' => 'Naik Struktur Candi Domestik (Anak-anak)', 'price' => 100000, 'description' => 'Akses naik struktur stupa candi dengan pemandu & sandal Upanat (WNI anak).'],
                    ['name' => 'Naik Struktur Candi Domestik (Dewasa)', 'price' => 150000, 'description' => 'Akses naik struktur stupa candi dengan pemandu & sandal Upanat (WNI dewasa).'],
                    ['name' => 'Naik Struktur Candi Mancanegara (Dewasa)', 'price' => 455000, 'description' => 'Akses naik struktur candi untuk wisatawan mancanegara dewasa.'],
                ],
            ],
            // 5. Kawah Putih Ciwidey
            [
                'user_id' => $pengelola1->id,
                'category_id' => $categories['alam-gunung']->id,
                'province_id' => $provinces['Jabar']->id,
                'city_id' => $cities['Bandung']->id,
                'name' => 'Kawah Putih Ciwidey Gunung Patuha',
                'slug' => 'kawah-putih-ciwidey-gunung-patuha',
                'description' => 'Danau kawah vulkanik berselimut kabut dingin dengan air belerang berwarna putih kehijauan toska yang berubah warna tergantung suhu dan cuaca.',
                'address' => 'Jl. Soreang Ciwidey Km 25, Sugihmukti, Pasirjambu, Bandung',
                'latitude' => -7.166111,
                'longitude' => 107.402222,
                'default_price' => 31000,
                'default_quota' => 300,
                'opening_hours' => '07:30 - 17:00 WIB',
                'is_featured' => true,
                'is_active' => true,
                'image' => '/images/destinations/kawah-putih-ciwidey-gunung-patuha.jpg',
                'packages' => [
                    ['name' => 'Tiket Masuk Reguler Kawah Putih (Domestik)', 'price' => 31000, 'description' => 'Tiket masuk kawasan Kawah Putih WNI (belum termasuk angkutan ontang-anting).'],
                    ['name' => 'Paket Terusan + Ontang-Anting PP (Domestik)', 'price' => 63000, 'description' => 'Tiket masuk kawasan beserta shuttle ontang-anting pulang-pergi gerbang ke kawah.'],
                    ['name' => 'Tiket Masuk Kawah Putih (Mancanegara)', 'price' => 90000, 'description' => 'Tiket masuk kawasan Kawah Putih wisatawan mancanegara (tanpa ontang-anting).'],
                ],
            ],
            // 6. Dataran Tinggi Dieng
            [
                'user_id' => $pengelola1->id,
                'category_id' => $categories['alam-gunung']->id,
                'province_id' => $provinces['Jateng']->id,
                'city_id' => $cities['Wonosobo']->id,
                'name' => 'Dataran Tinggi Dieng & Telaga Warna',
                'slug' => 'dataran-tinggi-dieng-telaga-warna',
                'description' => 'Negeri di atas awan bersuhu sejuk dengan danau belerang Telaga Warna, candi-candi tertua di Jawa, dan kawah belerang Sikidang yang meletup-letup.',
                'address' => 'Kawasan Wisata Dieng Kulon, Batur, Banjarnegara & Wonosobo',
                'latitude' => -7.203611,
                'longitude' => 109.907778,
                'default_price' => 15000,
                'default_quota' => 250,
                'opening_hours' => '06:00 - 17:30 WIB',
                'is_featured' => true,
                'is_active' => true,
                'image' => '/images/destinations/dataran-tinggi-dieng-telaga-warna.jpg',
                'packages' => [
                    ['name' => 'Tiket Masuk Telaga Warna Dieng (Domestik)', 'price' => 15000, 'description' => 'Tiket masuk kawasan Telaga Warna Dieng untuk wisatawan domestik.'],
                    ['name' => 'Tiket Terusan Kawasan Dieng (Domestik)', 'price' => 27500, 'description' => 'Tiket terusan Telaga Warna & Telaga Pengilon wisatawan domestik.'],
                    ['name' => 'Tiket Masuk Telaga Warna Dieng (Mancanegara)', 'price' => 163500, 'description' => 'Tiket masuk kawasan Telaga Warna wisatawan mancanegara.'],
                ],
            ],
            // 7. Nusa Penida & Kelingking Beach
            [
                'user_id' => $pengelola2->id,
                'category_id' => $categories['pantai-kepulauan']->id,
                'province_id' => $provinces['Bali']->id,
                'city_id' => $cities['Klungkung']->id,
                'name' => 'Nusa Penida & Tebing Kelingking T-Rex',
                'slug' => 'nusa-penida-tebing-kelingking-t-rex',
                'description' => 'Tebing karang purba berbentuk kepala dinosaurus T-Rex yang menjorok ke perairan laut biru kristal Samudera Hindia dengan pantai tersembunyi.',
                'address' => 'Bunga Mekar, Nusa Penida, Kabupaten Klungkung, Bali',
                'latitude' => -8.751111,
                'longitude' => 115.474444,
                'default_price' => 15000,
                'default_quota' => 350,
                'opening_hours' => '06:00 - 18:30 WITA',
                'is_featured' => true,
                'is_active' => true,
                'image' => '/images/destinations/nusa-penida-tebing-kelingking-t-rex.jpg',
                'packages' => [
                    ['name' => 'Retribusi DTW Nusa Penida (Anak-anak)', 'price' => 15000, 'description' => 'Retribusi Daya Tarik Wisata Perda Klungkung No. 4/2026 per spot (anak).'],
                    ['name' => 'Retribusi DTW Nusa Penida (Dewasa)', 'price' => 25000, 'description' => 'Retribusi Daya Tarik Wisata Perda Klungkung No. 4/2026 per spot (dewasa WNI/WNA).'],
                ],
            ],
            // 8. Pura Tanah Lot
            [
                'user_id' => $pengelola2->id,
                'category_id' => $categories['budaya-sejarah']->id,
                'province_id' => $provinces['Bali']->id,
                'city_id' => $cities['Tabanan']->id,
                'name' => 'Pura Tanah Lot Sunset Sanctuary',
                'slug' => 'pura-tanah-lot-sunset-sanctuary',
                'description' => 'Ikon pura laut Bali legendaris yang bertengger di atas bongkahan batu karang besar di tengah deburan ombak samudra, spektakuler saat matahari terbenam.',
                'address' => 'Beraban, Kediri, Kabupaten Tabanan, Bali',
                'latitude' => -8.621111,
                'longitude' => 115.086389,
                'default_price' => 25000,
                'default_quota' => 450,
                'opening_hours' => '07:00 - 19:00 WITA',
                'is_featured' => true,
                'is_active' => true,
                'image' => '/images/destinations/pura-tanah-lot-sunset-sanctuary.jpg',
                'packages' => [
                    ['name' => 'Tiket Masuk Tanah Lot Domestik (Anak-anak)', 'price' => 25000, 'description' => 'Tiket masuk DTW Tanah Lot anak-anak WNI (5–10 tahun).'],
                    ['name' => 'Tiket Masuk Tanah Lot Domestik (Dewasa)', 'price' => 40000, 'description' => 'Tiket masuk DTW Tanah Lot dewasa WNI.'],
                    ['name' => 'Tiket Masuk Tanah Lot Mancanegara (Anak-anak)', 'price' => 60000, 'description' => 'Tiket masuk DTW Tanah Lot anak-anak wisatawan asing (5–10 tahun).'],
                    ['name' => 'Tiket Masuk Tanah Lot Mancanegara (Dewasa)', 'price' => 100000, 'description' => 'Tiket masuk DTW Tanah Lot dewasa wisatawan asing.'],
                ],
            ],
            // 9. Kepulauan Raja Ampat
            [
                'user_id' => $pengelola2->id,
                'category_id' => $categories['pantai-kepulauan']->id,
                'province_id' => $provinces['Papua']->id,
                'city_id' => $cities['RajaAmpat']->id,
                'name' => 'Kepulauan Karst Raja Ampat Wayag & Pianemo',
                'slug' => 'kepulauan-karst-raja-ampat-wayag-pianemo',
                'description' => 'Pusat segitiga terumbu karang dunia dengan gugusan pulau karang zamrud di atas air laut biru toska jernih, surga snorkeling dan diving nomor satu.',
                'address' => 'Distrik Waigeo Barat Kepulauan, Kabupaten Raja Ampat, Papua Barat Daya',
                'latitude' => -0.566667,
                'longitude' => 130.633333,
                'default_price' => 300000,
                'default_quota' => 100,
                'opening_hours' => '06:00 - 18:00 WIT',
                'is_featured' => true,
                'is_active' => true,
                'image' => '/images/destinations/kepulauan-karst-raja-ampat-wayag-pianemo.jpg',
                'packages' => [
                    ['name' => 'Kartu Jasa Lingkungan SIPARI Raja Ampat (Domestik)', 'price' => 300000, 'description' => 'Tarif resmi Perbup Raja Ampat No. 34/2025 untuk WNI (berlaku 1 tahun kalender).'],
                    ['name' => 'Kartu Jasa Lingkungan SIPARI Raja Ampat (Mancanegara)', 'price' => 1000000, 'description' => 'Tarif resmi Perbup Raja Ampat No. 34/2025 untuk WNA (berlaku 1 tahun kalender).'],
                ],
            ],
            // 10. Danau Toba & Bukit Holbung
            [
                'user_id' => $pengelola1->id,
                'category_id' => $categories['alam-gunung']->id,
                'province_id' => $provinces['Sumut']->id,
                'city_id' => $cities['Samosir']->id,
                'name' => 'Danau Toba & Panorama Bukit Holbung',
                'slug' => 'danau-toba-panorama-bukit-holbung',
                'description' => 'Danau vulkanik kaldera terbesar di dunia dengan pulau Samosir dan hamparan padang rumput perbukitan Holbung yang menghadap luasnya perairan Toba.',
                'address' => 'Janji Marimbun, Sitiotio, Kabupaten Samosir, Sumatera Utara',
                'latitude' => 2.5806652,
                'longitude' => 98.7758368,
                'default_price' => 5000,
                'default_quota' => 200,
                'opening_hours' => '06:00 - 18:00 WIB',
                'is_featured' => true,
                'is_active' => true,
                'image' => '/images/destinations/danau-toba-panorama-bukit-holbung.jpg',
                'packages' => [
                    ['name' => 'Tiket Masuk Panorama Bukit Holbung', 'price' => 5000, 'description' => 'Akses kawasan bukit & gardu pandang Danau Toba (belum termasuk parkir).'],
                ],
            ],
            // 11. Labuan Bajo & TN Komodo
            [
                'user_id' => $pengelola2->id,
                'category_id' => $categories['taman-nasional']->id,
                'province_id' => $provinces['NTT']->id,
                'city_id' => $cities['Manggarai']->id,
                'name' => 'Taman Nasional Komodo & Pulau Padar',
                'slug' => 'taman-nasional-komodo-pulau-padar',
                'description' => 'Habitat kadal purba Komodo Dragon dengan lanskap teluk tiga warna Pulau Padar, pantai pasir merah muda (Pink Beach), dan perairan manta ray.',
                'address' => 'Labuan Bajo, Komodo, Kabupaten Manggarai Barat, NTT',
                'latitude' => -8.5441584,
                'longitude' => 119.4883492,
                'default_price' => 50000,
                'default_quota' => 150,
                'opening_hours' => '06:00 - 17:30 WITA',
                'is_featured' => true,
                'is_active' => true,
                'image' => '/images/destinations/taman-nasional-komodo-pulau-padar.jpg',
                'packages' => [
                    ['name' => 'Tiket Konservasi TN Komodo Domestik (Weekday)', 'price' => 50000, 'description' => 'Tarif masuk kawasan konservasi wisatawan nusantara hari kerja.'],
                    ['name' => 'Tiket Konservasi TN Komodo Domestik (Weekend)', 'price' => 75000, 'description' => 'Tarif masuk kawasan konservasi wisatawan nusantara akhir pekan & libur.'],
                    ['name' => 'Tiket Konservasi TN Komodo Mancanegara (WNA)', 'price' => 250000, 'description' => 'Tarif masuk kawasan konservasi wisatawan mancanegara per hari.'],
                ],
            ],
            // 12. Taman Nasional Baluran
            [
                'user_id' => $pengelola1->id,
                'category_id' => $categories['taman-nasional']->id,
                'province_id' => $provinces['Jatim']->id,
                'city_id' => $cities['Situbondo']->id,
                'name' => 'Taman Nasional Baluran Africa van Java',
                'slug' => 'taman-nasional-baluran-africa-van-java',
                'description' => 'Savana bekol terbentang luas berlatar siluet Gunung Baluran dengan kawanan banteng liar, rusa, burung merak, dan hutan bakau Pantai Bama.',
                'address' => 'Jl. Banyuwangi - Situbondo Km 35, Banyuputih, Situbondo',
                'latitude' => -7.838889,
                'longitude' => 114.372222,
                'default_price' => 21000,
                'default_quota' => 250,
                'opening_hours' => '07:30 - 16:00 WIB',
                'is_featured' => true,
                'is_active' => true,
                'image' => '/images/destinations/taman-nasional-baluran-africa-van-java.jpg',
                'packages' => [
                    ['name' => 'Tiket Masuk TN Baluran Domestik (Weekday)', 'price' => 21000, 'description' => 'Tarif resmi Savana Bekol & Pantai Bama wisatawan domestik hari kerja.'],
                    ['name' => 'Tiket Masuk TN Baluran Domestik (Weekend)', 'price' => 31000, 'description' => 'Tarif resmi Savana Bekol & Pantai Bama wisatawan domestik akhir pekan & libur.'],
                    ['name' => 'Tiket Masuk TN Baluran Mancanegara (WNA)', 'price' => 205000, 'description' => 'Tarif resmi TN Baluran untuk wisatawan mancanegara.'],
                ],
            ],
            // 13. Candi Prambanan
            [
                'user_id' => $pengelola1->id,
                'category_id' => $categories['budaya-sejarah']->id,
                'province_id' => $provinces['DIY']->id,
                'city_id' => $cities['Sleman']->id,
                'name' => 'Candi Prambanan Candi Roro Jonggrang',
                'slug' => 'candi-prambanan-candi-roro-jonggrang',
                'description' => 'Kompleks candi Hindu terindah di Asia Tenggara setinggi 47 meter yang ramping dan megah, dihiasi mahakarya relief sendratari Ramayana.',
                'address' => 'Jl. Raya Solo - Yogyakarta No.16, Kranggan, Bokoharjo, Prambanan, Sleman',
                'latitude' => -7.752021,
                'longitude' => 110.491467,
                'default_price' => 25000,
                'default_quota' => 500,
                'opening_hours' => '06:30 - 17:00 WIB',
                'is_featured' => false,
                'is_active' => true,
                'image' => '/images/destinations/candi-prambanan-candi-roro-jonggrang.jpg',
                'packages' => [
                    ['name' => 'Tiket Masuk Prambanan Domestik (Anak-anak)', 'price' => 25000, 'description' => 'Akses kompleks Candi Prambanan untuk anak-anak WNI (3–10 tahun).'],
                    ['name' => 'Tiket Masuk Prambanan Domestik (Dewasa Weekday)', 'price' => 50000, 'description' => 'Akses kompleks Candi Prambanan dewasa WNI hari kerja.'],
                    ['name' => 'Tiket Masuk Prambanan Domestik (Dewasa Weekend)', 'price' => 65000, 'description' => 'Akses kompleks Candi Prambanan dewasa WNI akhir pekan & libur.'],
                    ['name' => 'Tiket Masuk Prambanan Mancanegara (Dewasa)', 'price' => 400000, 'description' => 'Akses kompleks Candi Prambanan untuk wisatawan mancanegara dewasa.'],
                ],
            ],
            // 14. Gunung Rinjani & Danau Segara Anak
            [
                'user_id' => $pengelola2->id,
                'category_id' => $categories['alam-gunung']->id,
                'province_id' => $provinces['NTB']->id,
                'city_id' => $cities['LombokUtara']->id,
                'name' => 'Taman Nasional Gunung Rinjani & Segara Anak',
                'slug' => 'taman-nasional-gunung-rinjani-segara-anak',
                'description' => 'Gunung berapi tertinggi kedua di Indonesia dengan kaldera megah yang memeluk danau Segara Anak biru toska dan anak gunung Barujari.',
                'address' => 'Sembalun Lawang, Sembalun, Kabupaten Lombok Timur & Utara',
                'latitude' => -8.411389,
                'longitude' => 116.457222,
                'default_price' => 50000,
                'default_quota' => 150,
                'opening_hours' => '06:00 - 18:00 WITA',
                'is_featured' => false,
                'is_active' => true,
                'image' => '/images/destinations/taman-nasional-gunung-rinjani-segara-anak.jpg',
                'packages' => [
                    ['name' => 'Simaksi Pendakian Rinjani Domestik (Weekday / Hari)', 'price' => 50000, 'description' => 'Tarif resmi TNGR jalur Kelas I WNI hari kerja.'],
                    ['name' => 'Simaksi Pendakian Rinjani Domestik (Weekend / Hari)', 'price' => 75000, 'description' => 'Tarif resmi TNGR jalur Kelas I WNI akhir pekan & libur.'],
                    ['name' => 'Simaksi Pendakian Rinjani Mancanegara (Weekday / Hari)', 'price' => 250000, 'description' => 'Tarif resmi TNGR jalur Kelas I wisatawan asing hari kerja.'],
                ],
            ],
            // 15. Gili Trawangan
            [
                'user_id' => $pengelola2->id,
                'category_id' => $categories['pantai-kepulauan']->id,
                'province_id' => $provinces['NTB']->id,
                'city_id' => $cities['LombokUtara']->id,
                'name' => 'Gili Trawangan & Konservasi Penyu Laut',
                'slug' => 'gili-trawangan-konservasi-penyu-laut',
                'description' => 'Pulau bebas polusi kendaraan bermotor dengan pantai pasir putih berair bening, penangkaran tukik penyu, dan ayunan laut ikonik saat sunset.',
                'address' => 'Gili Indah, Pemenang, Kabupaten Lombok Utara, NTB',
                'latitude' => -8.353333,
                'longitude' => 116.038889,
                'default_price' => 0,
                'default_quota' => 400,
                'opening_hours' => '24 Jam',
                'is_featured' => false,
                'is_active' => true,
                'image' => '/images/destinations/gili-trawangan-konservasi-penyu-laut.jpg',
                'packages' => [
                ],
            ],
            // 16. Tebing Keraton Bandung
            [
                'user_id' => $pengelola1->id,
                'category_id' => $categories['alam-gunung']->id,
                'province_id' => $provinces['Jabar']->id,
                'city_id' => $cities['BandungBarat']->id,
                'name' => 'Tebing Keraton Taman Hutan Raya Djuanda',
                'slug' => 'tebing-keraton-taman-hutan-raya-djuanda',
                'description' => 'Tebing batu karst tinggi di atas hamparan lautan kanopi hutan pinus Taman Hutan Raya Ir. H. Djuanda dengan kabut mistis saat matahari terbit.',
                'address' => 'Puncak Kordon, Ciburial, Cimenyan, Kabupaten Bandung',
                'latitude' => -6.834444,
                'longitude' => 107.663611,
                'default_price' => 17000,
                'default_quota' => 250,
                'opening_hours' => '05:00 - 18:00 WIB',
                'is_featured' => false,
                'is_active' => true,
                'image' => '/images/destinations/tebing-keraton-taman-hutan-raya-djuanda.jpg',
                'packages' => [
                    ['name' => 'Tiket Masuk Tebing Keraton / Tahura Djuanda (Domestik)', 'price' => 17000, 'description' => 'Tiket masuk kawasan konservasi Tahura Djuanda & Tebing Keraton (WNI).'],
                    ['name' => 'Tiket Masuk Tebing Keraton / Tahura Djuanda (Mancanegara)', 'price' => 57000, 'description' => 'Tiket masuk kawasan konservasi Tahura Djuanda & Tebing Keraton (WNA).'],
                ],
            ],
            // 17. Green Canyon Pangandaran
            [
                'user_id' => $pengelola1->id,
                'category_id' => $categories['pantai-kepulauan']->id,
                'province_id' => $provinces['Jabar']->id,
                'city_id' => $cities['Pangandaran']->id,
                'name' => 'Green Canyon Cukang Taneuh Pangandaran',
                'slug' => 'green-canyon-cukang-taneuh-pangandaran',
                'description' => 'Aliran sungai hijau zamrud yang diapit tebing lumut ngarai batu kapur purba, gua stalaktit, dan petualangan body rafting yang menyegarkan.',
                'address' => 'Jl. Raya Cijulang - Pangandaran, Kertayasa, Cijulang, Pangandaran',
                'latitude' => -7.733333,
                'longitude' => 108.450000,
                'default_price' => 10000,
                'default_quota' => 200,
                'opening_hours' => '07:30 - 16:00 WIB',
                'is_featured' => false,
                'is_active' => true,
                'image' => '/images/destinations/green-canyon-cukang-taneuh-pangandaran.jpg',
                'packages' => [
                    ['name' => 'Tiket Retribusi Masuk Green Canyon', 'price' => 10000, 'description' => 'Tiket masuk kawasan wisata Cukang Taneuh (belum termasuk sewa perahu).'],
                    ['name' => 'Sewa Perahu Susur Sungai (Kapasitas 5 Orang)', 'price' => 200000, 'description' => 'Sewa perahu reguler dermaga Ciseureuh menuju area Cukang Taneuh.'],
                ],
            ],
            // 18. Pantai Parangtritis & Gumuk Pasir
            [
                'user_id' => $pengelola1->id,
                'category_id' => $categories['pantai-kepulauan']->id,
                'province_id' => $provinces['DIY']->id,
                'city_id' => $cities['Bantul']->id,
                'name' => 'Pantai Parangtritis & Gumuk Pasir Barkhan',
                'slug' => 'pantai-parangtritis-gumuk-pasir-barkhan',
                'description' => 'Garis pantai legenda Samudera Selatan dengan ombak megah serta fenomena gumuk pasir pantai bertipe barkhan langka satu-satunya di Asia Tenggara.',
                'address' => 'Parangtritis, Kretek, Kabupaten Bantul, DI Yogyakarta',
                'latitude' => -8.025556,
                'longitude' => 110.329722,
                'default_price' => 15000,
                'default_quota' => 500,
                'opening_hours' => '24 Jam',
                'is_featured' => false,
                'is_active' => true,
                'image' => '/images/destinations/pantai-parangtritis-gumuk-pasir-barkhan.jpg',
                'packages' => [
                    ['name' => 'Tiket Retribusi Kawasan Pantai Parangtritis', 'price' => 15000, 'description' => 'Retribusi resmi kawasan wisata pantai pesisir selatan Bantul (termasuk asuransi).'],
                ],
            ],
            // 19. Goa Jomblang Semanu
            [
                'user_id' => $pengelola1->id,
                'category_id' => $categories['alam-gunung']->id,
                'province_id' => $provinces['DIY']->id,
                'city_id' => $cities['Gunungkidul']->id,
                'name' => 'Goa Jomblang & Fenomena Cahaya Surga',
                'slug' => 'goa-jomblang-fenomena-cahaya-surga',
                'description' => 'Gua vertikal runtuhan tanah (sinkhole) sedalam 60 meter dengan hutan purba di dasarnya dan sorot pilar sinar matahari "Cahaya Surga" yang magis.',
                'address' => 'Jetis, Pacarejo, Semanu, Kabupaten Gunungkidul, DIY',
                'latitude' => -7.994444,
                'longitude' => 110.638056,
                'default_price' => 500000,
                'default_quota' => 80,
                'opening_hours' => '08:00 - 14:00 WIB',
                'is_featured' => false,
                'is_active' => true,
                'image' => '/images/destinations/goa-jomblang-fenomena-cahaya-surga.jpg',
                'packages' => [
                    ['name' => 'Paket Vertical Caving Resmi Goa Jomblang', 'price' => 500000, 'description' => 'Termasuk peralatan SRT standar keselamatan, pemandu, asuransi, dan makan siang.'],
                ],
            ],
            // 20. Pura Ulun Danu Beratan
            [
                'user_id' => $pengelola2->id,
                'category_id' => $categories['budaya-sejarah']->id,
                'province_id' => $provinces['Bali']->id,
                'city_id' => $cities['Tabanan']->id,
                'name' => 'Pura Ulun Danu Danau Beratan Bedugul',
                'slug' => 'pura-ulun-danu-danau-beratan-bedugul',
                'description' => 'Pura air di tepian danau Beratan pegunungan Bedugul yang sejuk berkabut, tampak terapung magis di atas permukaan air danau yang tenang.',
                'address' => 'Danau Beratan, Candikuning, Baturiti, Tabanan, Bali',
                'latitude' => -8.275000,
                'longitude' => 115.166667,
                'default_price' => 25000,
                'default_quota' => 400,
                'opening_hours' => '07:00 - 19:00 WITA',
                'is_featured' => false,
                'is_active' => true,
                'image' => '/images/destinations/pura-ulun-danu-danau-beratan-bedugul.jpg',
                'packages' => [
                    ['name' => 'Tiket Masuk Pura Ulun Danu Domestik (Anak-anak)', 'price' => 25000, 'description' => 'Tiket masuk DTW Ulun Danu Beratan anak-anak WNI.'],
                    ['name' => 'Tiket Masuk Pura Ulun Danu Domestik (Dewasa)', 'price' => 50000, 'description' => 'Tiket masuk DTW Ulun Danu Beratan dewasa WNI.'],
                    ['name' => 'Tiket Masuk Pura Ulun Danu Mancanegara (Anak-anak)', 'price' => 75000, 'description' => 'Tiket masuk DTW Ulun Danu Beratan anak-anak WNA.'],
                    ['name' => 'Tiket Masuk Pura Ulun Danu Mancanegara (Dewasa)', 'price' => 100000, 'description' => 'Tiket masuk DTW Ulun Danu Beratan dewasa WNA.'],
                ],
            ],
            // 21. Hutan Monyet Ubud (Monkey Forest)
            [
                'user_id' => $pengelola2->id,
                'category_id' => $categories['taman-nasional']->id,
                'province_id' => $provinces['Bali']->id,
                'city_id' => $cities['Gianyar']->id,
                'name' => 'Sacred Monkey Forest Sanctuary Ubud',
                'slug' => 'sacred-monkey-forest-sanctuary-ubud',
                'description' => 'Cagar alam dan kompleks candi sakral peninggalan abad ke-14 yang dinaungi pepohonan beringin raksasa serta habitat ratusan kera ekor panjang.',
                'address' => 'Jl. Monkey Forest, Ubud, Kecamatan Ubud, Gianyar, Bali',
                'latitude' => -8.519444,
                'longitude' => 115.260556,
                'default_price' => 60000,
                'default_quota' => 350,
                'opening_hours' => '09:00 - 18:00 WITA',
                'is_featured' => false,
                'is_active' => true,
                'image' => '/images/destinations/sacred-monkey-forest-sanctuary-ubud.jpg',
                'packages' => [
                    ['name' => 'Tiket Masuk Monkey Forest Ubud Domestik (Anak-anak)', 'price' => 60000, 'description' => 'Tiket masuk anak-anak WNI (3–12 tahun).'],
                    ['name' => 'Tiket Masuk Monkey Forest Ubud Domestik (Dewasa)', 'price' => 90000, 'description' => 'Tiket masuk dewasa WNI.'],
                    ['name' => 'Tiket Masuk Monkey Forest Ubud Mancanegara (Anak-anak)', 'price' => 100000, 'description' => 'Tiket masuk anak-anak WNA (3–12 tahun).'],
                    ['name' => 'Tiket Masuk Monkey Forest Ubud Mancanegara (Dewasa)', 'price' => 130000, 'description' => 'Tiket masuk dewasa WNA.'],
                ],
            ],
            // 22. Gunung Batur & Kaldera Kintamani
            [
                'user_id' => $pengelola2->id,
                'category_id' => $categories['alam-gunung']->id,
                'province_id' => $provinces['Bali']->id,
                'city_id' => $cities['Bangli']->id,
                'name' => 'Geopark Gunung Batur & Danau Kintamani',
                'slug' => 'geopark-gunung-batur-danau-kintamani',
                'description' => 'Geopark global UNESCO dengan panorama kaldera purba raksasa, hamparan lava hitam membeku, dan danau bulan sabit Batur yang tenteram.',
                'address' => 'Penelokan, Kintamani, Kabupaten Bangli, Bali',
                'latitude' => -8.241944,
                'longitude' => 115.375278,
                'default_price' => 25000,
                'default_quota' => 300,
                'opening_hours' => '04:00 - 18:00 WITA',
                'is_featured' => false,
                'is_active' => true,
                'image' => '/images/destinations/geopark-gunung-batur-danau-kintamani.jpg',
                'packages' => [
                    ['name' => 'Retribusi Kawasan Geopark Kintamani (Domestik)', 'price' => 25000, 'description' => 'Retribusi masuk kawasan Penelokan & Kintamani wisatawan domestik.'],
                    ['name' => 'Retribusi Kawasan Geopark Kintamani (Mancanegara)', 'price' => 50000, 'description' => 'Retribusi masuk kawasan Penelokan & Kintamani wisatawan asing.'],
                ],
            ],
            // 23. Ngarai Sianok & Jam Gadang
            [
                'user_id' => $pengelola1->id,
                'category_id' => $categories['alam-gunung']->id,
                'province_id' => $provinces['Sumbar']->id,
                'city_id' => $cities['Agam']->id,
                'name' => 'Ngarai Sianok Lembah Hijau Bukittinggi',
                'slug' => 'ngarai-sianok-lembah-hijau-bukittinggi',
                'description' => 'Lembah ngarai curam sedalam 100 meter di patahan Semangko yang dialiri sungai tenang dengan tebing hijau megah diapit Gunung Singgalang.',
                'address' => 'Kayu Kubu, Mandiangin Koto Selayan, Kota Bukittinggi & Agam',
                'latitude' => -0.308333,
                'longitude' => 100.366667,
                'default_price' => 15000,
                'default_quota' => 200,
                'opening_hours' => '08:00 - 17:30 WIB',
                'is_featured' => false,
                'is_active' => true,
                'image' => '/images/destinations/ngarai-sianok-lembah-hijau-bukittinggi.jpg',
                'packages' => [
                    ['name' => 'Tiket Taman Panorama Ngarai Sianok', 'price' => 15000, 'description' => 'Tiket masuk area Taman Panorama & gardu pandang Ngarai Sianok.'],
                ],
            ],
            // 24. Lembah Harau
            [
                'user_id' => $pengelola1->id,
                'category_id' => $categories['alam-gunung']->id,
                'province_id' => $provinces['Sumbar']->id,
                'city_id' => $cities['LimaPuluh']->id,
                'name' => 'Lembah Harau Tebing Karst & Air Terjun',
                'slug' => 'lembah-harau-tebing-karst-air-terjun',
                'description' => 'Ngarai granit vertikal raksasa setinggi 100 hingga 500 meter yang memagari persawahan hijau asri dan dialiri air terjun Sarasah Bunta.',
                'address' => 'Tarantang, Harau, Kabupaten Lima Puluh Kota, Sumatera Barat',
                'latitude' => -0.100000,
                'longitude' => 100.666667,
                'default_price' => 10000,
                'default_quota' => 250,
                'opening_hours' => '07:00 - 18:00 WIB',
                'is_featured' => false,
                'is_active' => true,
                'image' => '/images/destinations/lembah-harau-tebing-karst-air-terjun.jpg',
                'packages' => [
                    ['name' => 'Retribusi Gerbang Kawasan Lembah Harau', 'price' => 10000, 'description' => 'Retribusi masuk kawasan Lembah Harau.'],
                ],
            ],
            // 25. Desa Adat Kete Kesu Toraja
            [
                'user_id' => $pengelola2->id,
                'category_id' => $categories['budaya-sejarah']->id,
                'province_id' => $provinces['Sulsel']->id,
                'city_id' => $cities['Toraja']->id,
                'name' => 'Desa Adat Kete Kesu Tongkonan & Kubur Batu',
                'slug' => 'desa-adat-kete-kesu-tongkonan-kubur-batu',
                'description' => 'Desa pusaka adat Tana Toraja berumur lebih dari 400 tahun dengan deretan rumah panggung Tongkonan perahu dan makam tebing batu kuno.',
                'address' => 'Kampung Bonoran, Kelurahan Pantanakan Lolo, Kesu, Toraja Utara',
                'latitude' => -2.983333,
                'longitude' => 119.900000,
                'default_price' => 15000,
                'default_quota' => 200,
                'opening_hours' => '08:00 - 17:00 WITA',
                'is_featured' => false,
                'is_active' => true,
                'image' => '/images/destinations/desa-adat-kete-kesu-tongkonan-kubur-batu.jpg',
                'packages' => [
                    ['name' => 'Tiket Masuk Desa Wisata Kete Kesu (Domestik)', 'price' => 15000, 'description' => 'Tiket masuk cagar budaya Tongkonan & makam batu wisatawan domestik.'],
                    ['name' => 'Tiket Masuk Desa Wisata Kete Kesu (Mancanegara)', 'price' => 25000, 'description' => 'Tiket masuk cagar budaya Tongkonan & makam batu wisatawan asing.'],
                ],
            ],
            // 26. Rammang-Rammang Karst Maros
            [
                'user_id' => $pengelola2->id,
                'category_id' => $categories['alam-gunung']->id,
                'province_id' => $provinces['Sulsel']->id,
                'city_id' => $cities['Maros']->id,
                'name' => 'Geopark Karst Rammang-Rammang Maros',
                'slug' => 'geopark-karst-rammang-rammang-maros',
                'description' => 'Gugusan pegunungan karst menara terbesar kedua di dunia, susur sungai jernih menggunakan kano tradisional di antara rimbun pohon nipah.',
                'address' => 'Desa Salenrang, Bontoa, Kabupaten Maros, Sulawesi Selatan',
                'latitude' => -4.933333,
                'longitude' => 119.600000,
                'default_price' => 10000,
                'default_quota' => 200,
                'opening_hours' => '08:00 - 17:00 WITA',
                'is_featured' => false,
                'is_active' => true,
                'image' => '/images/destinations/geopark-karst-rammang-rammang-maros.jpg',
                'packages' => [
                    ['name' => 'Tiket Masuk Dermaga & Kawasan Rammang-Rammang', 'price' => 10000, 'description' => 'Tiket masuk kawasan dermaga Rammang-Rammang.'],
                ],
            ],
            // 27. Kepulauan Togean
            [
                'user_id' => $pengelola2->id,
                'category_id' => $categories['pantai-kepulauan']->id,
                'province_id' => $provinces['Sulteng']->id,
                'city_id' => $cities['TojoUna']->id,
                'name' => 'Taman Nasional Kepulauan Togean',
                'slug' => 'taman-nasional-kepulauan-togean',
                'description' => 'Surga bahari tersembunyi di Teluk Tomini dengan danau ubur-ubur tanpa sengat (jellyfish lake), atol karang cincin, dan pemukiman suku Bajo.',
                'address' => 'Kepulauan Togean, Kabupaten Tojo Una-Una, Sulawesi Tengah',
                'latitude' => -0.416667,
                'longitude' => 121.966667,
                'default_price' => 0,
                'default_quota' => 150,
                'opening_hours' => '24 Jam',
                'is_featured' => false,
                'is_active' => true,
                'image' => '/images/destinations/taman-nasional-kepulauan-togean.jpg',
                'packages' => [
                ],
            ],
            // 28. Desa Ratenggaro Sumba
            [
                'user_id' => $pengelola2->id,
                'category_id' => $categories['budaya-sejarah']->id,
                'province_id' => $provinces['NTT']->id,
                'city_id' => $cities['SumbaBarat']->id,
                'name' => 'Kampung Adat Ratenggaro Menara Jerami Sumba',
                'slug' => 'kampung-adat-ratenggaro-menara-jerami-sumba',
                'description' => 'Desa megalitikum tepi muara samudra dengan rumah adat Uma Kelada beratap jerami menjulang setinggi 25 meter dan kubur batu purba.',
                'address' => 'Umbu Ngedo, Kodi Bangedo, Kabupaten Sumba Barat Daya, NTT',
                'latitude' => -9.616667,
                'longitude' => 119.016667,
                'default_price' => 20000,
                'default_quota' => 150,
                'opening_hours' => '07:00 - 18:00 WITA',
                'is_featured' => false,
                'is_active' => true,
                'image' => '/images/destinations/kampung-adat-ratenggaro-menara-jerami-sumba.jpg',
                'packages' => [
                    ['name' => 'Tiket Masuk Kampung Adat Ratenggaro (Domestik)', 'price' => 20000, 'description' => 'Retribusi resmi desa adat wisatawan lokal.'],
                    ['name' => 'Tiket Masuk Kampung Adat Ratenggaro (Mancanegara)', 'price' => 50000, 'description' => 'Retribusi resmi desa adat wisatawan mancanegara.'],
                ],
            ],
            // 29. Air Terjun Sipiso-piso
            [
                'user_id' => $pengelola1->id,
                'category_id' => $categories['alam-gunung']->id,
                'province_id' => $provinces['Sumut']->id,
                'city_id' => $cities['Karo']->id,
                'name' => 'Air Terjun Sipiso-piso & Danau Kaldera Karo',
                'slug' => 'air-terjun-sipiso-piso-danau-kaldera-karo',
                'description' => 'Pancuran air terjun tunggal setinggi 120 meter yang jatuh menghujam jurang kaldera megah dari sungai bawah tanah dengan latar Danau Toba.',
                'address' => 'Tongging, Merek, Kabupaten Karo, Sumatera Utara',
                'latitude' => 2.916667,
                'longitude' => 98.533333,
                'default_price' => 5000,
                'default_quota' => 300,
                'opening_hours' => '07:00 - 18:00 WIB',
                'is_featured' => false,
                'is_active' => true,
                'image' => '/images/destinations/air-terjun-sipiso-piso-danau-kaldera-karo.jpg',
                'packages' => [
                    ['name' => 'Tiket Masuk Air Terjun Sipiso-piso (Anak-anak)', 'price' => 5000, 'description' => 'Tiket masuk kawasan air terjun anak-anak.'],
                    ['name' => 'Tiket Masuk Air Terjun Sipiso-piso (Dewasa)', 'price' => 7500, 'description' => 'Tiket masuk kawasan air terjun dewasa.'],
                ],
            ],
            // 30. Taman Wisata Alam Gunung Tangkuban Parahu
            [
                'user_id' => $pengelola1->id,
                'category_id' => $categories['alam-gunung']->id,
                'province_id' => $provinces['Jabar']->id,
                'city_id' => $cities['BandungBarat']->id,
                'name' => 'TWA Gunung Tangkuban Parahu Kawah Ratu',
                'slug' => 'twa-gunung-tangkuban-parahu-kawah-ratu',
                'description' => 'Gunung stratovolcano legendaris berbentuk perahu terbalik dengan kawah raksasa Kawah Ratu berselimut asap belerang yang dapat diakses langsung oleh mobil.',
                'address' => 'Cikahuripan, Lembang, Kabupaten Bandung Barat, Jawa Barat',
                'latitude' => -6.759722,
                'longitude' => 107.609722,
                'default_price' => 20000,
                'default_quota' => 450,
                'opening_hours' => '07:00 - 17:00 WIB',
                'is_featured' => false,
                'is_active' => true,
                'image' => '/images/destinations/twa-gunung-tangkuban-parahu-kawah-ratu.jpg',
                'packages' => [
                    ['name' => 'Tiket Masuk Tangkuban Parahu Domestik (Weekday)', 'price' => 20000, 'description' => 'Tarif wisatawan nusantara hari kerja.'],
                    ['name' => 'Tiket Masuk Tangkuban Parahu Domestik (Weekend)', 'price' => 30000, 'description' => 'Tarif wisatawan nusantara akhir pekan & libur.'],
                    ['name' => 'Tiket Masuk Tangkuban Parahu Mancanegara (Weekday)', 'price' => 200000, 'description' => 'Tarif wisatawan asing hari kerja.'],
                    ['name' => 'Tiket Masuk Tangkuban Parahu Mancanegara (Weekend)', 'price' => 300000, 'description' => 'Tarif wisatawan asing akhir pekan & libur.'],
                ],
            ],
            // 31. Kebun Raya Bogor
            [
                'user_id' => $pengelola1->id,
                'category_id' => $categories['edukasi-agrowisata']->id,
                'province_id' => $provinces['Jabar']->id,
                'city_id' => $cities['Bogor']->id,
                'name' => 'Kebun Raya Bogor & Istana Kepresidenan',
                'slug' => 'kebun-raya-bogor-istana-kepresidenan',
                'description' => 'Kebun botani tertua di Asia Tenggara seluas 87 hektar dengan koleksi lebih dari 15.000 jenis tumbuhan langka, pohon kanari tua, dan danau teratai.',
                'address' => 'Jl. Ir. H. Juanda No.13, Paledang, Kota Bogor, Jawa Barat',
                'latitude' => -6.597778,
                'longitude' => 106.799444,
                'default_price' => 15500,
                'default_quota' => 500,
                'opening_hours' => '08:00 - 16:30 WIB',
                'is_featured' => false,
                'is_active' => true,
                'image' => '/images/destinations/kebun-raya-bogor-istana-kepresidenan.jpg',
                'packages' => [
                    ['name' => 'Tiket Masuk Kebun Raya Bogor (Weekday)', 'price' => 15500, 'description' => 'Tiket masuk hari kerja (Senin–Jumat) untuk WNI maupun wisman.'],
                    ['name' => 'Tiket Masuk Kebun Raya Bogor (Weekend & Libur)', 'price' => 25500, 'description' => 'Tiket masuk akhir pekan & libur nasional.'],
                ],
            ],
            // 32. Taman Safari Indonesia Prigen
            [
                'user_id' => $pengelola1->id,
                'category_id' => $categories['rekreasi-keluarga']->id,
                'province_id' => $provinces['Jatim']->id,
                'city_id' => $cities['Malang']->id,
                'name' => 'Taman Safari Prigen Pasuruan Jawa Timur',
                'slug' => 'taman-safari-prigen-pasuruan-jawa-timur',
                'description' => 'Konservasi satwa liar terbuka terbesar di Asia di lereng Gunung Arjuno, berinteraksi langsung dengan singa, harimau, gajah, dan jerapah dari dalam mobil.',
                'address' => 'Desa Jatiarjo, Prigen, Kabupaten Pasuruan & Malang',
                'latitude' => -7.747222,
                'longitude' => 112.658333,
                'default_price' => 95000,
                'default_quota' => 400,
                'opening_hours' => '08:30 - 16:30 WIB',
                'is_featured' => false,
                'is_active' => true,
                'image' => '/images/destinations/taman-safari-prigen-pasuruan-jawa-timur.jpg',
                'packages' => [
                    ['name' => 'Tiket Taman Safari Prigen Weekday (Anak-anak)', 'price' => 95000, 'description' => 'Safari Adventure & wahana edukasi hari kerja (anak-anak).'],
                    ['name' => 'Tiket Taman Safari Prigen Weekday (Dewasa)', 'price' => 145000, 'description' => 'Safari Adventure & wahana edukasi hari kerja (dewasa).'],
                    ['name' => 'Tiket Taman Safari Prigen Weekend & Libur', 'price' => 175000, 'description' => 'Tiket terusan akhir pekan & musim libur.'],
                ],
            ],
            // 33. Jatim Park 2 & Museum Satwa Batu
            [
                'user_id' => $pengelola1->id,
                'category_id' => $categories['rekreasi-keluarga']->id,
                'province_id' => $provinces['Jatim']->id,
                'city_id' => $cities['Batu']->id,
                'name' => 'Jatim Park 2 Batu Secret Zoo & Museum Satwa',
                'slug' => 'jatim-park-2-batu-secret-zoo-museum-satwa',
                'description' => 'Taman rekreasi modern dan kebun binatang bertaraf internasional dengan konsep arsitektur modern di udara pegunungan kota wisata Batu yang sejuk.',
                'address' => 'Jl. Oro-Oro Ombo No.9, Temas, Kota Batu, Jawa Timur',
                'latitude' => -7.888889,
                'longitude' => 112.527778,
                'default_price' => 150000,
                'default_quota' => 450,
                'opening_hours' => '09:30 - 17:30 WIB',
                'is_featured' => false,
                'is_active' => true,
                'image' => '/images/destinations/jatim-park-2-batu-secret-zoo-museum-satwa.jpg',
                'packages' => [
                    ['name' => 'Tiket Reguler Jatim Park 2 (Weekday)', 'price' => 150000, 'description' => 'Akses Batu Secret Zoo & Museum Satwa hari kerja.'],
                    ['name' => 'Tiket Reguler Jatim Park 2 (Weekend & Libur)', 'price' => 170000, 'description' => 'Akses Batu Secret Zoo & Museum Satwa akhir pekan & libur nasional.'],
                ],
            ],
            // 34. Agrowisata Kebun Teh Kemuning
            [
                'user_id' => $pengelola1->id,
                'category_id' => $categories['edukasi-agrowisata']->id,
                'province_id' => $provinces['Jateng']->id,
                'city_id' => $cities['Karanganyar']->id,
                'name' => 'Agrowisata Perkebunan Teh Kemuning Lereng Lawu',
                'slug' => 'agrowisata-perkebunan-teh-kemuning-lereng-lawu',
                'description' => 'Hamparan permadani hijau kebun teh peninggalan kolonial di lereng barat Gunung Lawu dengan jembatan kaca kaca skywalk dan kafe teh seduh segar.',
                'address' => 'Kemuning, Ngargoyoso, Kabupaten Karanganyar, Jawa Tengah',
                'latitude' => -7.608333,
                'longitude' => 111.141667,
                'default_price' => 10000,
                'default_quota' => 300,
                'opening_hours' => '07:00 - 18:00 WIB',
                'is_featured' => false,
                'is_active' => true,
                'image' => '/images/destinations/agrowisata-perkebunan-teh-kemuning-lereng-lawu.jpg',
                'packages' => [
                    ['name' => 'Tiket Masuk Kawasan Kemuning Sky Hills', 'price' => 10000, 'description' => 'Tiket masuk kawasan wisata kebun teh Kemuning Sky Hills.'],
                    ['name' => 'Tiket Wahana Jembatan Kaca Skywalk Kemuning', 'price' => 30000, 'description' => 'Tiket akses jembatan kaca panorama perkebunan teh.'],
                ],
            ],
            // 35. Lawang Sewu Semarang Heritage
            [
                'user_id' => $pengelola1->id,
                'category_id' => $categories['budaya-sejarah']->id,
                'province_id' => $provinces['Jateng']->id,
                'city_id' => $cities['Semarang']->id,
                'name' => 'Museum Lawang Sewu Heritage Semarang',
                'slug' => 'museum-lawang-sewu-heritage-semarang',
                'description' => 'Gedung bersejarah megah bergaya art deco peninggalan kantor NIS perkeretaapian Belanda dengan kaca patri warna-warni dan arsitektur seribu pintu.',
                'address' => 'Jl. Pemuda No.160, Sekayu, Semarang Tengah, Kota Semarang',
                'latitude' => -6.983889,
                'longitude' => 110.410556,
                'default_price' => 10000,
                'default_quota' => 400,
                'opening_hours' => '08:00 - 20:00 WIB',
                'is_featured' => false,
                'is_active' => true,
                'image' => '/images/destinations/museum-lawang-sewu-heritage-semarang.jpg',
                'packages' => [
                    ['name' => 'Tiket Reguler Lawang Sewu (Anak / Pelajar)', 'price' => 10000, 'description' => 'Tarif resmi KAI Wisata untuk anak-anak & pelajar.'],
                    ['name' => 'Tiket Reguler Lawang Sewu (Dewasa Domestik)', 'price' => 20000, 'description' => 'Tarif resmi KAI Wisata untuk dewasa & mahasiswa WNI.'],
                    ['name' => 'Tiket Reguler Lawang Sewu (Mancanegara)', 'price' => 30000, 'description' => 'Tarif resmi KAI Wisata untuk wisatawan asing.'],
                ],
            ],
            // 36. Kepulauan Karimunjawa
            [
                'user_id' => $pengelola1->id,
                'category_id' => $categories['pantai-kepulauan']->id,
                'province_id' => $provinces['Jateng']->id,
                'city_id' => $cities['Jepara']->id,
                'name' => 'Taman Nasional Kepulauan Karimunjawa',
                'slug' => 'taman-nasional-kepulauan-karimunjawa',
                'description' => 'Gugusan 27 pulau tropis di Laut Jawa dengan terumbu karang perawan, kolam hiu ramah, dan spot sunset memikat di Tanjung Gelam.',
                'address' => 'Karimunjawa, Kabupaten Jepara, Jawa Tengah',
                'latitude' => -5.845000,
                'longitude' => 110.428611,
                'default_price' => 25000,
                'default_quota' => 350,
                'opening_hours' => '24 Jam',
                'is_featured' => false,
                'is_active' => true,
                'image' => '/images/destinations/taman-nasional-kepulauan-karimunjawa.jpg',
                'packages' => [
                    ['name' => 'Tiket Zona Konservasi Wisata Bahari Karimunjawa', 'price' => 25000, 'description' => 'Retribusi zona taman nasional wisata bahari.'],
                ],
            ],
        ];

        foreach ($destinationsData as $data) {
            $packages = $data['packages'];
            $image = $data['image'];
            unset($data['packages'], $data['image']);

            $dest = Destination::firstOrCreate(['slug' => $data['slug']], $data);
            if ((float) $dest->default_price !== (float) $data['default_price']) {
                $dest->update(['default_price' => $data['default_price']]);
            }

            DestinationImage::updateOrCreate(
                ['destination_id' => $dest->id, 'is_primary' => true],
                ['image_path' => $image, 'caption' => $dest->name]
            );

            foreach ($packages as $pkg) {
                TicketPackage::updateOrCreate(
                    ['destination_id' => $dest->id, 'name' => $pkg['name']],
                    $pkg
                );
            }

            // Generate Kuota untuk 3 hari ke depan agar proses seeding cepat dan efisien
            for ($i = 0; $i < 3; $i++) {
                $date = now()->addDays($i)->format('Y-m-d');
                DailyQuota::firstOrCreate(
                    ['destination_id' => $dest->id, 'visit_date' => $date],
                    [
                        'total_quota' => $dest->default_quota,
                        'booked_quota' => rand(5, 20),
                    ]
                );
            }
        }

        // 6. Transaksi Dummy Selesai (PAID) + E-Ticket + Review
        $sampleDest = Destination::where('slug', 'taman-nasional-bromo-tengger-semeru')->first();
        if ($sampleDest) {
            $samplePkg = $sampleDest->ticketPackages()->first();
            if ($samplePkg) {
                $booking = Booking::firstOrCreate(
                    ['booking_code' => 'TRVL-'.strtoupper(Str::random(8))],
                    [
                        'user_id' => $pelanggan->id,
                        'destination_id' => $sampleDest->id,
                        'visit_date' => now()->addDays(2)->format('Y-m-d'),
                        'subtotal' => $samplePkg->price * 2,
                        'service_fee' => 3000,
                        'total_amount' => ($samplePkg->price * 2) + 3000,
                        'customer_name' => $pelanggan->name,
                        'customer_email' => $pelanggan->email,
                        'customer_phone' => $pelanggan->phone,
                        'status' => 'PAID',
                        'payment_deadline' => now()->addHours(2),
                    ]
                );

                BookingDetail::firstOrCreate(
                    ['booking_id' => $booking->id, 'ticket_package_id' => $samplePkg->id],
                    [
                        'quantity' => 2,
                        'unit_price' => $samplePkg->price,
                        'subtotal' => $samplePkg->price * 2,
                    ]
                );

                Payment::firstOrCreate(
                    ['booking_id' => $booking->id],
                    [
                        'transaction_id' => 'PAY-INIT-' . Str::random(8),
                        'payment_type' => 'qris',
                        'gross_amount' => $booking->total_amount,
                        'transaction_status' => 'settlement',
                        'settlement_time' => now(),
                    ]
                );

                for ($k = 1; $k <= 2; $k++) {
                    Eticket::firstOrCreate(
                        ['booking_id' => $booking->id, 'visitor_name' => "Pengunjung {$k} ({$pelanggan->name})"],
                        [
                            'ticket_code' => 'TKT-'.strtoupper(Str::random(10)),
                            'status' => 'VALID',
                        ]
                    );
                }

                Review::firstOrCreate(
                    ['booking_id' => $booking->id],
                    [
                        'user_id' => $pelanggan->id,
                        'destination_id' => $sampleDest->id,
                        'rating' => 5,
                        'comment' => 'Pemandangan Bromo luar biasa memesona! Proses pemesanan tiket di Travelinsa sangat cepat dan QR code langsung dapat digunakan.',
                        'is_visible' => true,
                    ]
                );
            }
        }
    }
}
