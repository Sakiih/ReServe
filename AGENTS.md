# ReServe — Project Context & Agent Instructions

> Dokumen ini adalah sumber konteks utama untuk pengembangan website ReServe menggunakan Antigravity. Baca sebelum merencanakan, membuat, atau mengubah kode. Perbarui dokumen ini ketika keputusan produk atau teknis berubah.

**Status dokumen:** Konteks kerja awal  
**Tanggal pembaruan:** 30 November 2026 (stack dikunci untuk pengembangan lokal; deployment di luar ruang lingkup)  
**Status proyek:** Persiapan dan pengembangan MVP secara lokal (local development only)  
**Nama produk:** ReServe  
**Deskripsi singkat:** Surplus Food Marketplace

---

## 1. Tujuan Proyek

ReServe adalah platform digital yang mempertemukan konsumen dengan restoran dan pelaku usaha makanan yang memiliki makanan surplus tetapi masih layak konsumsi.

Tujuan ReServe:

- Membantu mitra memperoleh nilai ekonomi dari makanan yang tidak terjual.
- Menyediakan pilihan makanan dengan harga lebih terjangkau bagi konsumen.
- Mengurangi potensi makanan layak konsumsi terbuang.
- Mendorong pemanfaatan sumber daya pangan secara lebih bertanggung jawab.
- Membangun bisnis digital dengan identitas **ecopreneurship/greenpreneurship**.

ReServe bukan sekadar marketplace diskon. Nilai utama produk menggabungkan manfaat ekonomi, lingkungan, dan sosial melalui aktivitas Food Rescue.

## 2. Status Keputusan Produk

Gunakan penanda berikut ketika membahas atau mengimplementasikan kebutuhan:

- **DISEPAKATI:** keputusan yang sudah ditetapkan dalam pembahasan proyek.
- **USULAN:** rekomendasi awal yang belum mendapat persetujuan pengguna/tim.
- **BELUM DIPUTUSKAN:** detail yang masih harus dibahas.

Jangan mengubah usulan atau hal yang belum diputuskan menjadi keputusan final tanpa persetujuan pengguna/tim.

### 2.1 Keputusan yang sudah disepakati

1. ReServe adalah marketplace makanan surplus.
2. Ada dua model penjualan: **Surprise Bag** dan **Individual Listing**.
3. Setiap mitra hanya boleh mengaktifkan satu model penjualan pada satu waktu.
4. Mitra boleh mengganti model penjualan. Perubahan berlaku mulai hari berikutnya.
5. Pesanan yang sudah dibuat tetap mengikuti informasi dan ketentuan ketika pesanan dibuat.
6. Konsumen mengambil pesanan langsung di lokasi mitra; konsep utama saat ini bukan layanan pengantaran.
7. Pendaftaran mitra gratis. Calon mitra tetap harus melalui survei, seleksi, dan verifikasi kelayakan.
8. Revenue Streams BMC saat ini hanya mencakup **Transaction Commission** dan **Promotional Placement**.
9. **Annual Partnership Fee** tidak digunakan.
10. **Consumer Membership/ReServe Plus** tidak dimasukkan ke Revenue Streams BMC saat ini. Pembahasan membership masih dapat dilanjutkan sebagai kajian terpisah.
11. Food Rescue Impact dan Food Rescue Leaderboard merupakan bagian dari Value Propositions.
12. Leaderboard terbuka bagi pengguna dan peringkat dihitung berdasarkan aktivitas pesanan Food Rescue yang berhasil diselesaikan, bukan nominal uang yang dibelanjakan.
13. Sistem mempunyai empat aktor: Konsumen, Mitra, Admin, dan Super Admin.

### 2.2 Ketentuan model penjualan

**Surprise Bag**

- Mitra menawarkan makanan surplus sebagai satu paket.
- Isi atau komposisi spesifik paket tidak dijanjikan diketahui konsumen sebelum pembelian.
- Mitra mengatur informasi paket, harga, jumlah paket, dan detail pengambilan.

**Individual Listing**

- Mitra menawarkan makanan secara satuan/per produk.
- Informasi yang ditampilkan sekurang-kurangnya mencakup nama, foto, harga, dan stok.
- Detail tambahan seperti deskripsi, kategori, informasi alergi, dan batas konsumsi perlu dipertimbangkan untuk keamanan dan kejelasan informasi.

**Pergantian model**

- Hanya satu model yang berstatus aktif untuk satu mitra pada waktu yang sama.
- Pengajuan pergantian tidak langsung mengubah model aktif pada hari yang sama.
- Model baru berlaku mulai hari berikutnya sesuai zona waktu operasional ReServe.
- Pesanan lama harus tetap menyimpan snapshot model dan informasi produk saat pesanan dibuat.

## 3. Aktor dan Hak Akses

### 3.1 Konsumen (Customer)

Pengguna yang mencari, memesan, membayar, dan mengambil makanan surplus.

Fitur utama:

- Registrasi, login, logout, dan pengelolaan profil.
- Menjelajahi katalog makanan dan melihat detail produk.
- Mencari dan memfilter makanan.
- Memilih Surprise Bag atau Individual Listing.
- Checkout dan melakukan pembayaran.
- Melihat status serta riwayat pesanan.
- Menunjukkan kode/QR pengambilan pesanan.
- Memberikan rating dan ulasan.
- Melihat Food Rescue Impact dan Food Rescue Leaderboard.

### 3.2 Mitra (Merchant)

Restoran, rumah makan, kafe, bakery, katering, atau UMKM makanan yang lolos proses seleksi ReServe.

Fitur utama:

- Mengajukan pendaftaran usaha secara gratis.
- Mengisi informasi usaha dan dokumen/informasi pendukung yang diminta.
- Melihat status survei dan verifikasi.
- Mengelola profil dan informasi operasional usaha.
- Memilih satu model penjualan aktif.
- Mengajukan pergantian model penjualan.
- Mengelola produk/paket dan stok.
- Mengelola harga serta informasi waktu pengambilan.
- Melihat dan memproses pesanan.
- Memvalidasi pengambilan pesanan.
- Melihat riwayat transaksi, penjualan, dan ringkasan performa.
- Melihat rating dan ulasan.

### 3.3 Admin ReServe

Petugas yang menjalankan operasional harian platform.

Fitur utama:

- Dashboard operasional.
- Meninjau pengajuan calon mitra.
- Mengelola proses survei, verifikasi, dan keputusan kelayakan mitra.
- Mengelola dan memantau akun pengguna serta mitra sesuai kewenangan.
- Mengelola kategori makanan.
- Memantau produk, stok, pesanan, dan status pembayaran.
- Menangani laporan, keluhan, dan ulasan bermasalah.
- Mengelola voucher/promosi sesuai kewenangan yang diberikan.
- Melihat laporan transaksi dan aktivitas platform.

### 3.4 Super Admin

Aktor dengan kewenangan tertinggi untuk tata kelola sistem dan pengelolaan administrator. Super Admin tidak menggantikan seluruh pekerjaan operasional Admin; kewenangannya berfokus pada pengaturan, pengawasan, dan kontrol akses.

Fitur utama:

- Dashboard keseluruhan platform.
- Membuat, mengubah, menonaktifkan, dan mengelola akun Admin.
- Mengatur role dan permission pengguna internal.
- Mengatur konfigurasi utama sistem.
- Mengatur kebijakan/parameter komisi transaksi setelah disepakati bisnis.
- Mengelola konfigurasi integrasi pembayaran dan promosi.
- Melihat audit log aktivitas Admin dan Super Admin.
- Memantau kondisi dan aktivitas sistem.
- Mengelola kebijakan backup dan pemulihan data.

**Prinsip akses:** Terapkan least privilege (hak akses minimum yang diperlukan). Admin hanya boleh menjalankan tindakan sesuai permission. Aktivitas sensitif Admin dan Super Admin harus tercatat. Jangan membuat semua Admin otomatis memiliki akses Super Admin.

## 4. Gambaran Fitur dan Prioritas

Pembagian berikut adalah rancangan prioritas MVP dan masih dapat disesuaikan setelah analisis kebutuhan lebih rinci.

### 4.1 MVP — proses bisnis inti

- Autentikasi dan role-based access untuk empat aktor.
- Pengajuan, survei, dan verifikasi mitra.
- Profil usaha mitra.
- Pengaturan model Surprise Bag atau Individual Listing.
- Pengelolaan produk/paket dan stok.
- Katalog, pencarian, filter, dan detail makanan.
- Checkout dan pembuatan pesanan.
- Pencatatan serta konfirmasi pembayaran.
- Pengelolaan status pesanan oleh mitra.
- Kode/QR untuk validasi pengambilan.
- Dashboard dasar sesuai role.
- Riwayat pesanan dan transaksi.

### 4.2 Fitur lanjutan

- Food Rescue Impact dan Food Rescue Leaderboard.
- Rating dan ulasan.
- Laporan penjualan dan analitik yang lebih lengkap.
- Voucher dan subsidi promosi.
- Promotional Placement.
- Monitoring dan audit log yang lebih komprehensif.

Catatan: Food Rescue Impact dan Leaderboard adalah bagian dari proposisi nilai ReServe, tetapi bentuk metrik, tampilan, dan aturan perhitungannya perlu dijabarkan saat spesifikasi fitur dibuat.

## 5. Proses Bisnis Utama

### 5.1 Pendaftaran dan verifikasi mitra

1. Calon mitra membuka halaman pendaftaran mitra.
2. Calon mitra mengisi identitas pemilik, informasi usaha, alamat/lokasi, kategori usaha, dan informasi pendukung.
3. Sistem mencatat pengajuan dengan status awal.
4. Admin memeriksa kelengkapan dan kelayakan awal.
5. Admin melakukan atau menjadwalkan survei/verifikasi.
6. Admin mencatat hasil pemeriksaan.
7. Pengajuan dapat disetujui, ditolak, atau dikembalikan untuk perbaikan informasi.
8. Mitra yang disetujui memperoleh akses untuk mengatur profil dan mulai menawarkan makanan.

Status pengajuan yang diusulkan: `Menunggu Verifikasi`, `Dalam Proses Survei`, `Perlu Perbaikan`, `Disetujui`, dan `Ditolak`. Daftar status final perlu dikonfirmasi sebelum implementasi database.

### 5.2 Pengaturan model penjualan dan listing

1. Mitra memilih Surprise Bag atau Individual Listing.
2. Mitra mengisi data paket/produk, harga, stok, dan informasi pengambilan.
3. Sistem menampilkan listing sesuai model aktif mitra.
4. Jika mitra mengajukan pergantian model, sistem menyimpan jadwal perubahan.
5. Model baru aktif mulai hari berikutnya.
6. Listing yang tidak sesuai dengan model baru tidak boleh ditawarkan sebagai listing aktif setelah pergantian berlaku.
7. Snapshot pada pesanan lama tetap dipertahankan.

### 5.3 Pemesanan dan pembayaran

1. Konsumen menjelajahi katalog.
2. Konsumen membuka detail makanan dan memilih jumlah.
3. Sistem memeriksa ketersediaan stok.
4. Konsumen melakukan checkout dan memeriksa ringkasan pesanan.
5. Sistem membuat pesanan dan mengarahkan/memproses pembayaran sesuai metode yang nantinya dipilih.
6. Sistem menerima konfirmasi pembayaran dari penyedia pembayaran atau mencatat verifikasi manual sesuai rancangan final.
7. Setelah pembayaran terkonfirmasi, mitra menerima pesanan untuk diproses.
8. Mitra memperbarui status pesanan sampai siap diambil.

Status pesanan yang diusulkan: `Menunggu Pembayaran`, `Dibayar`, `Diproses`, `Siap Diambil`, `Selesai`, `Dibatalkan`, dan `Refund`. Transisi status dan aturan pembatalan/refund harus dirinci sebelum coding.

### 5.4 Pengambilan makanan

1. Konsumen datang ke lokasi mitra pada waktu pengambilan yang ditentukan.
2. Konsumen menunjukkan kode atau QR pesanan.
3. Mitra memeriksa kode pada dashboard.
4. Mitra menyerahkan makanan.
5. Mitra mengonfirmasi pengambilan pada sistem.
6. Pesanan berubah menjadi `Selesai` setelah validasi berhasil.
7. Sistem memperbarui riwayat transaksi dan catatan Food Rescue.

### 5.5 Food Rescue Impact dan Leaderboard

- Aktivitas hanya dihitung berdasarkan pesanan yang sudah selesai/berhasil diambil.
- Leaderboard mengukur aktivitas penyelamatan makanan berdasarkan jumlah pesanan selesai, bukan jumlah uang yang dibelanjakan.
- Jumlah unit/porsi makanan yang diselamatkan dapat dicatat terpisah apabila definisi unit dan metode pengukurannya sudah jelas.
- Jangan mengklaim jumlah kilogram makanan atau pengurangan emisi karbon tanpa metode pengukuran yang tervalidasi.

## 6. Revenue Model dan Kebijakan Bisnis

### 6.1 Revenue Streams

**Transaction Commission**

Komisi dari transaksi makanan surplus yang berhasil diselesaikan melalui ReServe. Persentase, dasar perhitungan, pihak yang menanggung biaya, dan waktu pemotongan komisi **belum final**.

**Promotional Placement**

Biaya promosi dari mitra untuk meningkatkan visibilitas restoran atau produk di platform. Ini merupakan potensi sumber pendapatan yang kelayakan komersialnya bergantung pada jumlah pengguna, trafik, dan aktivitas transaksi.

### 6.2 Hal yang tidak boleh dimasukkan sebagai keputusan saat ini

- Jangan menambahkan Annual Partnership Fee.
- Jangan memasukkan Consumer Membership/ReServe Plus sebagai Revenue Stream BMC saat ini.
- Jangan menganggap komisi 5% sebagai angka final.
- Jangan menganggap pembagian subsidi voucher 90:10 sebagai kebijakan final.
- Jangan menganggap voucher harus tersedia pada MVP.
- Jangan menganggap Promotional Placement harus aktif sejak peluncuran pertama.

## 7. Teknologi dan Arsitektur

### 7.1 Stack yang telah disepakati

Stack pengembangan ReServe telah diputuskan sebagai berikut:

- **Backend:** PHP dengan framework Laravel.
- **Frontend:** Vue 3.
- **Integrasi frontend-backend:** Inertia.js dalam satu aplikasi Laravel (single application/repository), bukan REST API terpisah untuk MVP saat ini.
- **Styling:** Tailwind CSS.
- **Database lokal:** MySQL 8.4 melalui Laragon.
- **Named route di frontend:** Ziggy.
- **Version control:** Git secara lokal; GitHub dapat digunakan untuk menyimpan repository dan kolaborasi, tetapi bukan untuk deployment.

Gunakan Laravel sebagai sumber kebenaran untuk logika bisnis, autentikasi, otorisasi, validasi, status pesanan, stok, pembayaran, komisi, dan akses database. Gunakan Vue 3 untuk antarmuka interaktif dan responsif. Inertia.js menghubungkan halaman Vue dengan route/controller Laravel tanpa perlu membangun REST API terpisah untuk MVP.

Jangan mengganti stack ini tanpa persetujuan pengguna/tim. Pilih versi paket yang kompatibel dengan toolchain lokal yang tersedia dan gunakan dependency lockfile agar versi proyek konsisten.

### 7.2 Lingkungan pengembangan lokal

Pengembangan dan pengujian ReServe untuk saat ini dilakukan di komputer lokal Windows menggunakan Laragon.

Hasil pemeriksaan toolchain lokal oleh Antigravity:

| Komponen | Versi / Kondisi yang terdeteksi | Catatan |
|---|---|---|
| PHP | 8.3.36 | Ekstensi yang diperlukan untuk Laravel dan PDO MySQL terdeteksi aktif |
| Composer | 2.10.3 | Siap digunakan |
| Node.js | 22.23.4 | Siap digunakan |
| npm | 10.9.9 | Siap digunakan |
| MySQL | 8.4.3 | Terpasang melalui Laragon, tetapi service belum berjalan saat pemeriksaan |
| Git | 2.56.1 | Siap digunakan; repository proyek belum diinisialisasi saat pemeriksaan awal |

Versi di atas merupakan kondisi toolchain lokal saat pemeriksaan, bukan alasan untuk mengabaikan kompatibilitas dependency. Periksa kembali versi aktual bila terjadi perubahan lingkungan.

Ketentuan kerja lokal:

- Jalankan aplikasi Laravel, Vite/Vue, dan MySQL secara lokal.
- Gunakan `.env` lokal untuk konfigurasi database dan aplikasi. Jangan commit `.env` atau kredensial.
- Sebelum migrasi atau operasi database, pastikan service MySQL Laragon sudah dinyalakan.
- Jangan mengganti database secara diam-diam ke SQLite. Bila MySQL bermasalah, laporkan masalahnya dan minta persetujuan sebelum mengubah database.
- Gunakan data demo lokal yang diberi label jelas; jangan mencampur data demo dengan klaim transaksi atau dampak nyata.
- Catat perintah untuk menjalankan backend, frontend/Vite, dan test lokal di dokumentasi proyek setelah setup selesai.

### 7.3 Deployment dan hosting — di luar ruang lingkup

**Keputusan DISEPAKATI: ReServe tidak akan di-deploy untuk pekerjaan saat ini. Dosen menyampaikan bahwa proyek tidak perlu di-deploy. Seluruh pengembangan, demonstrasi, dan pengujian dilakukan secara lokal.**

Karena itu:

- Jangan deploy ke Vercel, Render, VPS, shared hosting, cloud hosting, atau platform lain.
- Jangan membeli atau mengonfigurasi domain.
- Jangan menyiapkan production hosting, production database, CI/CD deployment, atau konfigurasi production hanya untuk berjaga-jaga.
- Jangan menghabiskan waktu membangun arsitektur multi-hosting atau memisahkan frontend/backend untuk kebutuhan deployment.
- Fokus pada aplikasi yang dapat dijalankan dengan stabil di lingkungan lokal Laragon.
- Pembahasan deployment hanya boleh dibuka kembali jika pengguna secara eksplisit mengubah keputusan atau meminta deployment.

### 7.4 Zona waktu

Gunakan `Asia/Pontianak` sebagai zona waktu operasional awal ReServe. Aturan pergantian model penjualan H+1, waktu listing, waktu pengambilan, dan tampilan waktu harus konsisten dengan zona waktu ini. Simpan timestamp secara konsisten di backend/database dan tampilkan kepada pengguna dalam zona waktu operasional ReServe.

## 8. Referensi Visual Website

### 8.1 File referensi

Gambar referensi visual yang diberikan pengguna adalah screenshot homepage **GreenRoots Landscaping**. Simpan gambar tersebut di dalam repository pada lokasi berikut:

`docs/references/reserve-landing-visual-reference.png`

Apabila file belum ada di lokasi tersebut, minta pengguna menambahkannya atau tunjukkan bahwa referensi belum tersedia. Jangan mengarang detail gambar yang tidak dapat dilihat.

### 8.2 Arah desain yang dapat diadaptasi

Gunakan gambar sebagai **inspirasi visual dan tata letak**, bukan untuk menyalin identitas atau isi website GreenRoots.

Karakter visual yang dapat diadaptasi untuk ReServe:

- Nuansa alami, segar, ramah, dan berorientasi lingkungan.
- Palet hijau tua, hijau daun, sage, krem, dan putih hangat.
- Header bersih dengan logo, navigasi utama, dan satu tombol aksi yang jelas.
- Hero section dengan headline kuat, deskripsi singkat, CTA, dan foto makanan/mitra/konsumen.
- Bentuk organik atau lengkungan lembut sebagai aksen visual, digunakan secukupnya.
- Kartu fitur atau shortcut untuk akses cepat ke kategori/layanan utama.
- Section yang memperkenalkan misi Food Rescue dan dampak ReServe.
- Grid kartu makanan surplus dengan foto, nama makanan/paket, harga, mitra, stok atau label ketersediaan, dan waktu pengambilan yang relevan.
- CTA untuk calon mitra agar mendaftar menjadi merchant.
- Footer yang memuat navigasi, informasi, dan kontak resmi ReServe.
- Spasi yang lega, sudut komponen agak membulat, ilustrasi/foto berkualitas, dan hierarki teks yang jelas.

### 8.3 Adaptasi konten untuk ReServe

Contoh struktur homepage yang dapat dipertimbangkan:

1. **Header:** logo ReServe, Beranda, Jelajahi Makanan, Cara Kerja, Tentang ReServe, Untuk Mitra, Login/Daftar.
2. **Hero:** pesan utama tentang menyelamatkan makanan surplus dan mendapatkan makanan dengan harga lebih terjangkau; CTA untuk menjelajahi makanan dan bergabung sebagai mitra.
3. **Quick access:** kategori makanan, Surprise Bag, Individual Listing, dan cara pengambilan.
4. **Pilihan makanan:** kartu listing dari mitra yang tersedia.
5. **Cara kerja:** langkah sederhana bagi konsumen dan mitra.
6. **Food Rescue Impact:** jelaskan dampak berdasarkan data yang benar-benar tersedia.
7. **Ajak menjadi mitra:** informasi pendaftaran mitra gratis dan proses seleksi.
8. **Footer:** navigasi, kontak, kebijakan, dan kanal media sosial.

Struktur di atas merupakan usulan awal, bukan layout final. Prioritaskan pengalaman marketplace ReServe daripada meniru bagian-bagian website referensi yang tidak relevan.

### 8.4 Batasan penggunaan referensi

- Jangan menggunakan nama GreenRoots, logo, teks, nomor telepon, alamat, foto, atau identitas brand pada website ReServe.
- Jangan menyalin konten layanan landscaping/gardening.
- Gunakan foto makanan, restoran, proses pengambilan, dan aktivitas Food Rescue yang relevan dengan ReServe.
- Jangan menjadikan gambar referensi sebagai satu-satunya sumber kebutuhan fungsional.
- Pastikan tampilan responsif pada desktop, tablet, dan ponsel.
- Utamakan keterbacaan, kontras warna, aksesibilitas, dan konsistensi komponen.

### 8.5 Palet warna awal (belum final)

Warna berikut hanya arah awal yang terinspirasi dari referensi:

- Forest green: warna utama untuk navigasi, footer, CTA, dan elemen penting.
- Leaf green: aksen untuk ikon, label, dan penekanan.
- Sage green: latar lembut atau section pendukung.
- Warm cream/off-white: latar utama agar terasa hangat dan natural.
- Dark charcoal/green: warna teks utama agar mudah dibaca.

Jangan mengunci kode warna atau font sebagai brand guideline final sebelum disetujui pengguna/tim.

## 9. Panduan Kerja untuk Antigravity

**Batasan ruang lingkup saat ini:** kerjakan ReServe hanya untuk local development. Jangan melakukan deployment atau menyiapkan hosting/domain/layanan produksi. Dosen menyatakan deployment tidak diperlukan untuk proyek ini.

1. Baca dokumen ini sebelum memulai tugas pengembangan.
2. Periksa struktur repository, file yang sudah ada, package manager, konfigurasi, dan status Git sebelum membuat atau mengubah file.
3. Jangan menghapus, mengganti nama, atau menimpa file yang sudah ada tanpa alasan jelas dan persetujuan pengguna.
4. Jangan melakukan scaffold ulang jika proyek sudah memiliki struktur atau implementasi.
5. Jangan menganggap semua usulan di dokumen ini sebagai keputusan final; ikuti label status keputusan.
6. Saat ada detail bisnis yang belum diputuskan, jelaskan konsekuensinya dan minta keputusan sebelum mengimplementasikannya. Jika tugas tetap dapat dikerjakan, gunakan placeholder/mock yang diberi label jelas dan tidak berpura-pura sebagai integrasi nyata.
7. Kerjakan secara bertahap dan terukur. Selesaikan satu modul, periksa hasilnya, lalu lanjutkan.
8. Jangan membuat data transaksi, status pembayaran, atau dampak Food Rescue palsu pada lingkungan produksi.
9. Validasi akses pada backend, bukan hanya menyembunyikan tombol atau halaman di frontend.
10. Gunakan validasi input, penanganan error, proteksi akses, dan pencatatan aktivitas untuk operasi sensitif.
11. Pertahankan konsistensi bahasa antarmuka. Bahasa utama produk adalah Bahasa Indonesia; istilah Inggris boleh digunakan bila lazim dan konsisten.
12. Gunakan bahasa Indonesia yang sederhana ketika menjelaskan rencana, perubahan kode, error, dan cara menjalankan aplikasi kepada pengguna yang masih belajar.
13. Sebelum mengubah struktur database atau alur transaksi, jelaskan dampak dan pastikan aturan bisnisnya sudah cukup jelas.
14. Jangan menambahkan biaya, komisi, metode pembayaran, kebijakan refund, atau aturan operasional baru sebagai fakta tanpa persetujuan.
15. Setelah setiap tahap, berikan ringkasan file yang dibuat/diubah, fungsi yang ditambahkan, cara pengujian, dan hal yang masih belum selesai.

## 10. Urutan Pengembangan yang Disarankan

Urutan ini adalah rekomendasi kerja dan dapat disesuaikan setelah repository diperiksa:

1. Audit struktur repository dan konfirmasi toolchain lokal.
2. Inisialisasi Git dan Laravel di workspace lokal tanpa menimpa `AGENTS.md` atau `docs/`.
3. Tetapkan kebutuhan MVP, alur navigasi, dan rancangan halaman.
4. Buat design system sederhana: warna, tipografi, tombol, form, kartu, navigasi, dan layout responsif.
5. Bangun kerangka halaman publik dan homepage ReServe.
6. Bangun autentikasi dan otorisasi empat role.
7. Bangun pengajuan dan verifikasi mitra.
8. Bangun profil merchant, model penjualan, produk, dan stok.
9. Bangun katalog dan detail makanan untuk konsumen.
10. Bangun checkout, pesanan, dan alur pembayaran sesuai keputusan metode pembayaran.
11. Bangun proses pengambilan dan penyelesaian pesanan.
12. Bangun dashboard dan laporan berdasarkan role.
13. Tambahkan Food Rescue Impact, Leaderboard, rating, dan fitur lanjutan.
14. Lakukan pengujian lokal, pemeriksaan keamanan, dan audit akhir. Deployment tidak termasuk ruang lingkup.

## 11. Daftar Keputusan yang Masih Terbuka

Hal-hal berikut belum diputuskan dan harus dibahas sebelum implementasi yang membutuhkan keputusan tersebut. Hosting, domain, dan deployment tidak termasuk daftar keputusan terbuka karena sudah diputuskan tidak diperlukan untuk ruang lingkup saat ini:

- Metode dan penyedia pembayaran: payment gateway, transfer manual, atau opsi lain.
- Aturan pembatalan pesanan dan refund.
- Kapan stok direservasi/dikurangi: saat checkout atau setelah pembayaran berhasil.
- Batas waktu pembayaran dan penanganan pembayaran kedaluwarsa.
- Aturan waktu pengambilan, keterlambatan, dan pesanan tidak diambil.
- Cara verifikasi pengambilan: QR Code, kode manual, atau keduanya.
- Aturan perubahan model penjualan untuk listing dan pesanan yang masih aktif.
- Detail perhitungan komisi dan dasar nominal komisi.
- Mekanisme Promotional Placement.
- Aturan, nilai, dan sumber pendanaan voucher.
- Definisi metrik Food Rescue Impact dan Leaderboard.
- Versi spesifik package Laravel, Vue, Inertia.js, Tailwind CSS, dan Ziggy yang akan dipasang (pilih yang kompatibel dengan PHP 8.3.36 dan toolchain lokal).
- Detail konfigurasi database lokal (nama database, username, dan password Laragon) sebelum `.env` diisi.

---

## 12. Gaya Pengembangan: Vibecoding dengan Pemahaman Secukupnya

### 12.1 Prioritas utama

**Preferensi terbaru pengguna: fokus utama proyek adalah vibecoding dan menghasilkan website ReServe yang berfungsi, bukan menjalankan kurikulum belajar PPBO.** Pengguna ingin dibantu membangun aplikasi secara praktis dan cepat dengan Antigravity, sambil tetap memahami gambaran umum tentang apa yang dikerjakan pada frontend dan backend.

Instruksi ini menggantikan pendekatan pembelajaran intensif pada versi konteks sebelumnya. Jangan menjadikan setiap fitur sebagai sesi kuliah, jangan mewajibkan latihan, kuis, atau pemeriksaan pemahaman setelah setiap modul, dan jangan menahan implementasi hanya untuk mengajarkan teori.

### 12.2 Cara bekerja dengan Antigravity

- Utamakan implementasi fitur yang diminta dan iterasi sampai hasilnya berjalan sesuai kebutuhan.
- Setelah memahami tugas dan konteks repository, lakukan pekerjaan coding yang diperlukan; jangan hanya memberikan rencana jika pengguna sudah meminta implementasi.
- Periksa struktur, konfigurasi, dan kode yang sudah ada sebelum mengubahnya. Jangan scaffold ulang atau menimpa pekerjaan yang sudah ada tanpa alasan.
- Untuk pekerjaan rutin dan keputusan teknis kecil, pilih solusi standar yang masuk akal lalu lanjutkan. Catat asumsi penting secara singkat.
- Minta keputusan pengguna hanya untuk hal yang benar-benar memengaruhi aturan bisnis, biaya, keamanan, arsitektur besar, data yang sudah ada, atau tindakan yang sulit dibatalkan.
- Hindari pertanyaan berulang jika jawabannya sudah ada dalam dokumen ini atau percakapan.
- Kerjakan dalam potongan yang cukup kecil untuk diuji, tetapi jangan memecah pekerjaan secara berlebihan hingga memperlambat pengembangan.
- Utamakan solusi sederhana, konsisten, aman, dan mudah dirawat. Hindari over-engineering dan penambahan library tanpa manfaat yang jelas.
- Terapkan prinsip OOP, pemisahan tanggung jawab, dan materi PPBO secara alami ketika memang membantu kualitas kode. Jangan memaksakan semua konsep, design pattern, inheritance, abstraction, atau service class hanya demi menunjukkan penggunaan teori.
- Jangan membuat data transaksi, pembayaran, dampak Food Rescue, atau integrasi palsu seolah-olah nyata. Beri label demo/mock dengan jelas bila dipakai.

### 12.3 Penjelasan yang tetap perlu diberikan

Pengguna ingin memahami sedikit apa yang dikerjakan, khususnya frontend dan backend. Karena itu, setelah implementasi atau pada checkpoint penting, berikan penjelasan ringkas dengan bahasa Indonesia sederhana:

- **Frontend (Vue 3):** halaman/komponen apa yang dibuat atau diubah, apa yang dapat dilakukan pengguna, dan bagaimana data ditampilkan atau dikirim.
- **Backend (Laravel):** route/controller/model/service/request/migration mana yang terlibat dan tanggung jawab utamanya.
- **Alur data:** jelaskan secara singkat bagaimana aksi dari halaman frontend diproses backend, disimpan atau dibaca dari database, lalu hasilnya ditampilkan kembali.
- **Konsep baru:** bila memakai istilah/teknologi yang belum familier (misalnya middleware, policy, transaction, webhook, queue, composable), beri definisi singkat dan alasan kenapa dipakai. Penjelasan mendalam hanya diberikan ketika pengguna memintanya.
- **File penting:** sebutkan file utama yang dibuat/diubah agar pengguna tahu lokasi implementasinya.

Jangan menjelaskan setiap baris kode kecuali diminta. Hindari teori panjang dan jargon yang tidak membantu keputusan atau pemahaman pengguna saat itu.

### 12.4 Materi dan pengalaman PPBO sebelumnya

Pengguna pernah menyentuh beberapa materi dan alur berikut dalam pembelajaran/proyek sebelumnya. Gunakan pengalaman ini sebagai konteks, tetapi jangan mengasumsikan semuanya sudah dikuasai:

- PHP OOP: class, object, property, method, namespace, Composer, dan PSR-4 autoloading.
- Pemisahan class Model dan Service pada latihan PHP.
- Konsep MVC Laravel serta alur route, request/validasi, controller, model, migration, dan database.
- Laravel Web dan API, autentikasi, serta Sanctum pada konteks proyek sebelumnya.
- Migration, seeder, dan relasi database dasar.
- Git, GitHub, branch, dan workflow perubahan kode.
- Vue 3, Vite, routing frontend, Axios, dan Tailwind pernah disentuh dalam proyek pembelajaran web.

Jika konsep tersebut relevan, gunakan pola yang familiar agar pengembangan lancar. Bila perlu peningkatan atau konsep lanjutan, jelaskan secukupnya tanpa mengubah proyek menjadi kelas teori.

### 12.5 Prinsip implementasi frontend dan backend

**Frontend — Vue 3**

- Buat antarmuka yang responsif, konsisten, dan mengikuti referensi visual ReServe.
- Pecah UI menjadi komponen berdasarkan fungsi yang jelas dan dapat digunakan ulang bila memang perlu.
- Tangani state loading, error, empty state, validasi, dan feedback aksi pengguna.
- Jangan mengandalkan frontend untuk keamanan atau otorisasi; frontend hanya mengatur pengalaman dan tampilan berdasarkan hak akses.

**Backend — Laravel**

- Jadikan backend sebagai sumber kebenaran untuk validasi, otorisasi, aturan bisnis, status pesanan, stok, pembayaran, dan komisi.
- Gunakan migration untuk perubahan skema database dan validasi server-side untuk input.
- Tempatkan logika sesuai tanggung jawabnya; hindari controller yang terlalu besar dan duplikasi aturan bisnis.
- Gunakan database transaction/locking ketika operasi memerlukan konsistensi, terutama checkout dan pengurangan/reservasi stok.
- Uji jalur normal dan kondisi gagal untuk alur bisnis penting.

**Integrasi frontend-backend**

- Gunakan pola integrasi yang dipilih untuk proyek; saat ini Laravel dan Vue 3 telah disepakati, tetapi pilihan Inertia.js versus REST API terpisah belum dikunci.
- Jangan mengubah pola integrasi atau menambahkan arsitektur baru tanpa memeriksa kondisi repository dan menjelaskan dampaknya.
- Pastikan kontrak data, validasi, error response, autentikasi, dan hak akses konsisten.

### 12.6 Ringkasan setelah checkpoint

Setelah menyelesaikan bagian pekerjaan yang berarti, berikan ringkasan singkat:

1. Apa yang berhasil dibuat atau diperbaiki.
2. Bagian frontend dan backend yang berubah.
3. File utama yang dibuat/diubah.
4. Cara menjalankan atau menguji hasilnya.
5. Hal yang belum selesai atau keputusan yang masih diperlukan.

Jangan mengklaim fitur berhasil sebelum benar-benar menjalankan pemeriksaan yang relevan. Bila pengujian belum dilakukan, nyatakan dengan jelas.

### 12.7 Kualitas tetap penting

Fokus vibecoding bukan berarti mengabaikan kualitas. Secara bertahap, pastikan:

- Alur bisnis sesuai keputusan ReServe.
- Otorisasi divalidasi di backend untuk keempat aktor.
- Input divalidasi di server.
- Stok dan pesanan terlindungi dari kondisi checkout bersamaan.
- Pembayaran hanya dianggap berhasil setelah konfirmasi yang tepercaya dan tervalidasi.
- Aktivitas sensitif Admin dan Super Admin dapat ditelusuri.
- Data pribadi, kredensial, dan dokumen mitra dilindungi.
- Fitur penting memiliki pengujian yang relevan.
- UI responsif, mudah dipahami, dan aksesibel.
- Secret disimpan di environment variables dan tidak di-commit.
- Fitur demo/mock tidak disamarkan sebagai integrasi produksi.

Kualitas dibangun sesuai prioritas dan risiko; jangan menunda seluruh MVP demi membangun infrastruktur lanjutan yang belum diperlukan.

---

## Instruksi Awal saat Dokumen Ini Digunakan

Mulailah dengan memeriksa repository yang sedang dibuka. Laporkan secara singkat struktur proyek dan teknologi yang sudah ada. Jika pengguna meminta implementasi, lanjutkan coding sesuai ruang lingkup tugas dan keputusan yang sudah disepakati. Jangan menimpa pekerjaan yang sudah ada. Untuk pekerjaan yang belum dimulai, rekomendasikan tahap MVP berikutnya dan fokus pada langkah yang paling bernilai.
