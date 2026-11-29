# ReServe Design Direction

> Dokumen arah visual resmi ReServe (Surplus Food Marketplace). Palet warna, tipografi, dan tata letak terinspirasi dari [reserve-landing-visual-reference.png](docs/references/reserve-landing-visual-reference.png) dan disesuaikan dengan kebutuhan marketplace makanan surplus.

## Design Read & Dials

Reading this as: Surplus Food Marketplace (halaman publik dan aplikasi multi-role) untuk konsumen pencari makanan layak konsumsi terjangkau dan mitra kuliner di Indonesia, dalam gaya editorial-organik hangat, dial `ENERGY 2 / RHYTHM 2 / MOTION 1`.

- **ENERGY 2 (Balanced):** Tegas dan ramah tanpa teriakan visual atau animasi berlebihan.
- **RHYTHM 2 (Consistent with breaks):** Komposisi antar bagian berubah jelas (hero asimetris dengan foto, bar akses cepat horizontal, dua kolom misi + visual editorial + perbandingan model, grid kartu katalog, pita ajakan mitra).
- **MOTION 1 (Hover & transitions only):** Transisi mikro saat hover/fokus dan buka-tutup dialog, menghormati `prefers-reduced-motion: reduce`.

## Palet Warna (Maksimal 3 Core + 1 Accent)

- **Neutral Base:** Warm Cream `#F7F5EE` (latar halaman), Warm White `#FFFFFF` (permukaan kartu dan form), Dark Forest Ink `#1B2E1E` (teks utama), Muted Moss `#4A5D4D` (teks pendukung), Soft Border `#D6DFCE` (garis batas lembut).
- **Core 1 (Deep Forest Green):** `#1E4325` (hover `#16331C`) untuk navigasi utama, bar akses cepat, tombol aksi utama, badge `Surprise Bag`, dan footer.
- **Core 2 (Soft Sage):** `#E5EEDC` untuk panel penjelasan dua model penjualan, badge `Individual Listing`, dan aksen bingkai organik hero.
- **Accent Tunggal (Leaf Olive):** `#4F7B2C` untuk penekanan kata kunci editorial dan penanda status penting di momen kunci, bukan disebar ke seluruh elemen.
- **Tema:** Fixed warm light theme agar selaras dengan fotografi makanan natural dan keterbacaan siang hari.

## Tipografi

- **UI & Heading:** `Plus Jakarta Sans` (bobot 400 hingga 800) dipilih karena bersih, mudah dipindai untuk salinan Bahasa Indonesia serta angka harga Rupiah.
- **Aksen Editorial:** `Fraunces` italic (bobot 600 hingga 700) dipakai hemat pada penekanan kata kunci di headline hero untuk memberi karakter hangat yang tajam di layar kecil.

## Fotografi & Aset Visual

- Seluruh foto makanan publik disimpan secara lokal dalam format **WebP** teroptimasi (kualitas 80, tanpa hotlink eksternal) di `public/images/food/`:
  - Hero homepage: `hero-fresh-assortment.webp` (`1000x812`)
  - Section misi Food Rescue: `mission-food-rescue.webp` (`900x600`)
  - Katalog & fallback listing (`720x480`, rasio `3:2`, `object-cover`): `bakery-surprise-bag.webp`, `pastry-surprise-bag.webp`, `grilled-chicken-rice.webp`, `almond-croissant.webp`, `sandwich-salad-meal.webp`
- Sumber, fotografer, dan lisensi komersial (Unsplash License) seluruh gambar didokumentasikan lengkap di [IMAGE_CREDITS.md](docs/IMAGE_CREDITS.md).

## Radius, Elevasi, dan Motif Identitas

- **Radius terukur:** `8px` untuk input dan badge label fungsional, `12px` untuk tombol, `16px` untuk kartu listing, `24px` untuk blok sorotan.
- **Elevasi:** Permukaan mayoritas datar dengan garis batas lembut `#D6DFCE`; bayangan tipis hanya dipakai pada modal dan hover kartu interaktif.
- **Motif identitas:** Bingkai lengkungan organik lembut pada panel foto hero dan kontras antara latar Warm Cream `#F7F5EE` dengan blok Deep Forest Green `#1E4325`.

## Alasan Satu Baris Keputusan Visual (R-31)

- **Warna hijau hutan dan krem hangat:** Mencerminkan misi Food Rescue dan ecopreneurship yang dekat dengan bahan pangan segar sekaligus menjaga kontras teks WCAG AA.
- **Tata letak asimetris bervariasi:** Menghindari ritme template seragam agar perhatian pengguna bergerak alami dari nilai utama ke makanan surplus lalu ke informasi mitra.
- **Tipografi Plus Jakarta Sans + Fraunces:** Memberi keterbacaan tinggi untuk informasi harga dan jam ambil tanpa kehilangan aksen manusiawi pada judul utama.
- **Spasi lega antar blok:** Memisahkan informasi konsumen, aturan model penjualan, dan ajakan mitra agar tidak terasa padat.
- **Kartu listing ringkas ber-crop 3:2:** Memudahkan konsumen membandingkan foto makanan, model penjualan (`Surprise Bag` vs `Individual Listing`), harga, stok, dan jam pengambilan dengan cepat.
- **Fotografi makanan WebP lokal:** Menghadirkan visual hidangan realistis berkecepatan muat tinggi tanpa ketergantungan hotlink eksternal.
