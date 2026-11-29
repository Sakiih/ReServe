# ReServe: Surplus Food Marketplace

ReServe adalah platform marketplace berbasis web yang mempertemukan konsumen dengan restoran, kafe, bakery, katering, dan UMKM kuliner yang memiliki makanan surplus namun masih aman serta layak konsumsi.

---

## A. Tentang ReServe

### Latar Belakang Permasalahan
Pelaku usaha makanan kerap menghadapi sisa makanan layak konsumsi pada akhir jam operasional harian akibat fluktuasi permintaan dan produksi per batch. Di sisi lain, konsumen membutuhkan pilihan makanan berkualitas dengan harga yang lebih terjangkau. Tanpa saluran distribusi yang terstruktur, makanan surplus tersebut berisiko terbuang menjadi limbah pangan (food waste).

### Solusi & Konsep Surplus Food Marketplace
ReServe menghadirkan marketplace digital tempat mitra kuliner terverifikasi menawarkan makanan surplus harian melalui dua model penjualan (**Surprise Bag** atau **Individual Listing**), sementara konsumen dapat memesan, melakukan simulasi pembayaran lokal, dan mengambil pesanan langsung di lokasi mitra.

### Identitas Ecopreneurship / Greenpreneurship & Proposisi Nilai
ReServe bukan sekadar marketplace diskon, melainkan bisnis digital beridentitas **ecopreneurship/greenpreneurship** yang menggabungkan manfaat ekonomi, lingkungan, dan sosial melalui aktivitas **Food Rescue**:
- **Nilai ekonomi bagi mitra:** Membantu mitra memperoleh nilai ekonomi dari stok makanan harian yang tidak terjual daripada menanggung kerugian penuh.
- **Nilai manfaat bagi konsumen:** Menyediakan pilihan makanan terjangkau dengan jadwal pengambilan, catatan alergi, dan batas konsumsi yang transparan.
- **Nilai lingkungan & sosial:** Mendorong pemanfaatan sumber daya pangan secara bertanggung jawab serta partisipasi komunitas melalui **Food Rescue Impact** dan **Food Rescue Leaderboard**.

---

## B. Fitur Aplikasi

### 1. Konsumen (Customer)
- Registrasi akun publik, login, logout, dan pengelolaan profil akun.
- Menjelajahi katalog makanan aktif, mencari dengan kata kunci, serta memfilter berdasarkan kategori makanan dan model penjualan (`Surprise Bag` / `Individual Listing`).
- Melihat rincian penawaran: foto, harga, sisa stok, jam pengambilan (`WIB`), informasi alergi, dan batas konsumsi.
- Melakukan checkout dengan validasi serta reservasi stok secara atomik.
- Melakukan simulasi pembayaran lokal (`Simulasi Pembayaran Lokal`) serta membatalkan pesanan sebelum diproses oleh mitra (stok otomatis dikembalikan).
- Melihat riwayat pesanan, snapshot data pesanan saat transaksi dibuat, kode pengambilan (`PKP-...`), dan QR Code pengambilan yang dibuat secara lokal.
- Melihat catatan Food Rescue pribadi serta halaman publik Food Rescue Impact & Leaderboard.

### 2. Mitra (Merchant)
- Pengajuan pendaftaran mitra gratis melalui akun konsumen, termasuk unggah dokumen pendukung opsional.
- Memantau status survei dan verifikasi (`Menunggu Verifikasi`, `Dalam Proses Survei`, `Perlu Perbaikan`, `Disetujui`, `Ditolak`).
- Mengelola profil operasional usaha serta status buka/tutup toko.
- Mengajukan pergantian model penjualan aktif (`Surprise Bag` atau `Individual Listing`) yang berlaku pada **hari berikutnya (H+1)** sesuai zona waktu `Asia/Pontianak`.
- Mengelola listing dan stok (tambah, ubah, aktif/nonaktif, hapus, serta unggah foto makanan lokal).
- Memproses status pesanan (`Dibayar` -> `Diproses` -> `Siap Diambil`) dan memvalidasi kode pengambilan konsumen di lokasi hingga status menjadi `Selesai`.

### 3. Admin
- Dashboard operasional dengan antrean pengajuan mitra yang menunggu verifikasi/survei dan ringkasan data nyata dari database.
- Meninjau pengajuan calon mitra, menjadwalkan survei, meminta perbaikan, menolak, atau menyetujui (otomatis membuat `MerchantProfile` dan mengubah role pendaftar menjadi `merchant`).
- Mengelola kategori makanan (tambah, ubah, aktif/nonaktif).
- Memantau dan mengaktifkan/menonaktifkan akun `Konsumen` dan `Mitra` (akun internal `Admin`/`Super Admin` tidak dapat diubah oleh Admin).
- Memantau seluruh pesanan dan referensi pembayaran di platform.

### 4. Super Admin
- Dashboard tata kelola platform yang menampilkan ringkasan sistem dan jejak audit aktivitas sensitif terbaru.
- Membuat, mengubah, serta mengaktifkan/menonaktifkan akun `Admin` sesuai prinsip pemisahan kewenangan (least privilege).
- Mengelola konfigurasi utama sistem pada tabel `system_settings`.
- Menelusuri dan memfilter catatan `audit_logs` atas aktivitas sensitif Admin dan Super Admin.

### 5. Kapabilitas Inti Marketplace
- **Surprise Bag:** Makanan surplus ditawarkan sebagai satu paket; isi spesifik tidak dijanjikan di awal dan dikemas mitra dari stok layak konsumsi yang tersedia.
- **Individual Listing:** Makanan surplus ditawarkan per produk/satuan lengkap dengan nama menu, foto, harga, stok, informasi alergi, dan batas konsumsi.
- **Keamanan Stok & Snapshot:** Pengurangan stok memakai transaksi database dan penguncian baris (`lockForUpdate`), serta seluruh rincian pesanan dan item disimpan sebagai snapshot pada `orders` dan `order_items`.
- **Validasi Pickup:** Pengambilan langsung di lokasi mitra divalidasi menggunakan kode pengambilan dan QR Code lokal (`qrcode`).
- **Food Rescue Impact & Leaderboard:** Angka dampak dan peringkat Leaderboard hanya menghitung pesanan berstatus `Selesai` (`completed`), diurutkan berdasarkan jumlah pesanan selesai (bukan nominal uang yang dibelanjakan).

---

## C. Technology Stack

Versi di bawah ini sesuai dengan [composer.json](composer.json) dan [package.json](package.json) pada repository ini:

| Lapisan | Teknologi | Versi / Constraint |
|---|---|---|
| **Backend Framework** | Laravel Framework | `^13.17` |
| **Bahasa Runtime** | PHP | `^8.3` (diuji lokal pada PHP `8.3.36`) |
| **Frontend Framework** | Vue 3 | `^3.5.46` (`@vitejs/plugin-vue ^6.0.11`) |
| **Penghubung Full-Stack** | Inertia.js | `inertiajs/inertia-laravel ^3.8`, `@inertiajs/vue3 ^3.11.0` |
| **Styling** | Tailwind CSS | `^4.0.0` (`@tailwindcss/vite ^4.0.0`) |
| **Database Lokal** | MySQL (Laragon) | `8.4` (`8.4.3` pada Laragon) |
| **Build Tool** | Vite | `^8.0.0` (`laravel-vite-plugin ^3.1`) |
| **Named Routing** | Tightenco Ziggy | `^2.7` |
| **Pembuatan QR Code** | `qrcode` (npm) | `^1.5.4` |
| **Pengujian** | PHPUnit | `^12.5.12` |

---

## D. Panduan Instalasi (Windows + Laragon)

Proyek ini disiapkan untuk **pengembangan lokal** di Windows menggunakan Laragon.

### 1. Prasyarat Instalasi
Pastikan komponen berikut tersedia di komputer lokal (sudah tercakup di Laragon atau tersedia di PATH):
- **Laragon** dengan **MySQL 8.4**
- **PHP 8.3+** (dengan ekstensi `pdo_mysql`, `gd`, `mbstring`, `openssl`, `fileinfo`, `intl`, `zip`)
- **Composer 2.x**
- **Node.js 22+ & npm 10+**
- **Git**

### 2. Clone Repository
```powershell
git clone https://github.com/Sakiih/ReServe.git
cd ReServe
```

### 3. Install Dependensi Composer
```powershell
composer install
```

### 4. Konfigurasi `.env`
Salin `.env.example` menjadi `.env`:
```powershell
copy .env.example .env
```
Pastikan konfigurasi database lokal dan zona waktu di `.env` sudah sesuai:
```env
APP_NAME="ReServe"
APP_LOCALE=id
APP_FALLBACK_LOCALE=id
APP_TIMEZONE=Asia/Pontianak

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=reserve
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Generate Application Key
```powershell
php artisan key:generate
```

### 6. Membuat Database MySQL `reserve`
Nyalakan service **MySQL** melalui Laragon, lalu buat database lokal:
```powershell
mysql -u root -e "CREATE DATABASE IF NOT EXISTS reserve CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 7. Menjalankan Migrations dan Seeders
```powershell
php artisan migrate --seed
```
Perintah ini membuat seluruh 12 tabel migrasi dan mengisi akun demo, kategori makanan, profil mitra sampel, listing sampel, serta pengaturan sistem awal melalui `DemoSeeder`.

### 8. Install Dependensi npm
```powershell
npm install
```

### 9. Menyiapkan Storage Link
```powershell
php artisan storage:link
```

### 10. Menjalankan Laravel Server
```powershell
php artisan serve
```

### 11. Menjalankan Vite
Untuk mode pengembangan dengan hot reload pada terminal terpisah:
```powershell
npm run dev
```
Atau untuk membangun aset produksi sekali jalan:
```powershell
npm run build
```

### 12. Membuka Aplikasi di Browser
Buka [http://127.0.0.1:8000](http://127.0.0.1:8000) melalui browser.

---

## E. Akun Demo Lokal

Seluruh akun demo berikut dibuat oleh [DemoSeeder.php](database/seeders/DemoSeeder.php) dan menggunakan kata sandi **`password`**:

| Peran | Email | Kata Sandi | Keterangan |
|---|---|---|---|
| **Super Admin** | `superadmin@reserve.local` | `password` | Mengelola akun Admin, pengaturan sistem, dan audit log |
| **Admin** | `admin@reserve.local` | `password` | Verifikasi pengajuan mitra, kategori, pengguna, pantau pesanan |
| **Mitra (Surprise Bag)** | `mitra@reserve.local` | `password` | Toko Roti Kapuas (model aktif `Surprise Bag`) |
| **Mitra (Individual Listing)** | `mitra2@reserve.local` | `password` | Dapur Khatulistiwa (model aktif `Individual Listing`) |
| **Konsumen** | `konsumen@reserve.local` | `password` | Checkout katalog, simulasi pembayaran, kode & QR pickup |
| **Calon Mitra (Konsumen)** | `calonmitra@reserve.local` | `password` | Akun konsumen dengan 1 pengajuan berstatus `Menunggu Verifikasi` |

*(Anda juga dapat mengklik tombol isi cepat akun demo yang tersedia langsung di halaman `/login`.)*

---

## F. Pengujian & Build

Jalankan seluruh pengujian otomatis PHPUnit (menggunakan SQLite `:memory:` sesuai [phpunit.xml](phpunit.xml) tanpa mengganggu data MySQL lokal):
```powershell
php artisan test
```

Kompilasi dan verifikasi bundle produksi Vite + Vue 3:
```powershell
npm run build
```

---

## G. Struktur Proyek

```text
ReServe/
├── app/
│   ├── Enums/                  # UserRole, SalesModel, MerchantApplicationStatus, OrderStatus
│   ├── Http/
│   │   ├── Controllers/        # Public, Auth, Profile, Customer, Merchant, Admin, SuperAdmin
│   │   └── Middleware/         # EnsureUserRole, HandleInertiaRequests
│   ├── Models/                 # User, MerchantApplication, MerchantProfile, FoodCategory, Listing, Order, OrderItem, AuditLog, SystemSetting
│   └── Services/               # OrderCheckoutService, SalesModelSwitchService, AuditLogger
├── database/
│   ├── factories/              # UserFactory
│   ├── migrations/             # 12 skema migrasi untuk MySQL
│   └── seeders/                # DatabaseSeeder, DemoSeeder
├── docs/
│   ├── IMAGE_CREDITS.md        # Kredit fotografer, tautan sumber, dan lisensi Unsplash
│   └── references/             # Gambar referensi visual (reserve-landing-visual-reference.png)
├── public/
│   └── images/food/            # 7 foto makanan WebP lokal yang telah dioptimasi
├── resources/
│   ├── css/app.css             # Token tema Tailwind v4 & aturan aksesibilitas
│   ├── js/
│   │   ├── Components/         # ListingCard.vue, StatusBadge.vue
│   │   ├── Layouts/            # PublicLayout.vue, AppLayout.vue
│   │   └── Pages/              # Halaman Vue Public, Auth, Profile, Customer, Merchant, Admin, SuperAdmin
│   └── views/app.blade.php     # Root Blade template untuk Inertia
├── routes/web.php              # Definisi route web & proteksi middleware role
├── tests/Feature/              # 6 berkas feature test (16 tes, 168 assertions)
├── AGENTS.md                   # Konteks produk & panduan pengembangan proyek
└── DESIGN.md                   # Arah visual, palet warna, tipografi, dan aturan aset
```

---

## H. Aturan Bisnis

1. **Dua Model Penjualan:** Mitra menawarkan makanan surplus sebagai **Surprise Bag** (isi paket ditentukan mitra saat pengemasan) atau **Individual Listing** (penawaran satuan lengkap dengan nama, foto, harga, stok, info alergi, dan batas konsumsi).
2. **Satu Model Aktif & Pergantian H+1 (`Asia/Pontianak`):** Setiap mitra hanya boleh mengaktifkan satu model penjualan pada satu waktu. Pengajuan pergantian model baru berlaku mulai **hari berikutnya (H+1)** sesuai zona waktu `Asia/Pontianak`, dan otomatis menonaktifkan listing dari model sebelumnya.
3. **Snapshot Pesanan Tetap Utuh:** Pesanan yang sudah dibuat menyimpan snapshot model penjualan, identitas mitra, jadwal ambil, nama produk, harga, dan catatan keamanan pangan saat transaksi terjadi.
4. **Pendaftaran Mitra Gratis & Verifikasi:** Pendaftaran calon mitra tidak dipungut biaya (tanpa Annual Partnership Fee), namun harus melalui survei, seleksi, dan verifikasi kelayakan oleh Admin sebelum dapat berjualan.
5. **Pengambilan Langsung (Self-Pickup):** Konsumen mengambil pesanan langsung di lokasi mitra dengan menunjukkan kode atau QR Code pengambilan; platform saat ini tidak menyediakan layanan pengantaran.
6. **Food Rescue Impact & Leaderboard:** Hanya menghitung pesanan berstatus `Selesai` (`completed`). Peringkat Leaderboard dihitung berdasarkan jumlah pesanan selesai terbanyak, bukan nominal uang yang dibelanjakan, serta tidak menampilkan estimasi kilogram makanan atau pengurangan emisi karbon tanpa metode pengukuran yang tervalidasi.
7. **Prinsip Least Privilege:** Otorisasi divalidasi di backend untuk `Konsumen`, `Mitra`, `Admin`, dan `Super Admin`. Aktivitas sensitif Admin dan Super Admin dicatat dalam `audit_logs`.

---

## I. Batasan Proyek & Dokumentasi Pendukung

- **Simulasi Pembayaran Lokal:** Pembayaran saat ini menggunakan alur **Simulasi Pembayaran Lokal (Demo)** (`sim_qris`, `sim_transfer`, `sim_ewallet`) tanpa integrasi payment gateway eksternal.
- **Khusus Pengembangan Lokal:** Deployment, hosting cloud, domain, dan konfigurasi server produksi berada di luar ruang lingkup proyek; aplikasi dijalankan secara lokal melalui Laragon.
- **Transparansi Data Sampel:** Listing awal hasil seeder ditandai secara internal dengan `is_demo = true` dan berlabel `Sampel` di antarmuka agar tidak disamarkan sebagai stok mitra nyata.
- **Keputusan Bisnis Terbuka:** Persentase serta mekanisme komisi transaksi, batas waktu pembayaran kedaluwarsa, aturan pesanan tidak diambil, dan fitur lanjutan (rating/ulasan, voucher, promotional placement) masih terbuka untuk pembahasan lanjutan sebagaimana tercatat dalam [AGENTS.md](AGENTS.md).
- **Dokumentasi Visual & Sumber Gambar:** Lihat [DESIGN.md](DESIGN.md) dan [docs/IMAGE_CREDITS.md](docs/IMAGE_CREDITS.md).
