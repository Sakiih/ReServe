<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';

const customerSteps = [
    {
        step: '1',
        title: 'Jelajahi Katalog Makanan',
        detail: 'Konsumen memilih Surprise Bag atau Individual Listing yang tersedia sesuai kategori dan jam pengambilan (WIB).',
    },
    {
        step: '2',
        title: 'Checkout dan Pembayaran',
        detail: 'Sistem memeriksa ketersediaan stok lalu menyimpan snapshot informasi produk dan model penjualan pada pesanan.',
    },
    {
        step: '3',
        title: 'Ambil Langsung di Lokasi Mitra',
        detail: 'Konsumen datang ke lokasi mitra pada jam pengambilan dan menunjukkan kode atau QR pesanan untuk divalidasi.',
    },
    {
        step: '4',
        title: 'Pesanan Selesai dan Tercatat',
        detail: 'Setelah serah terima dikonfirmasi mitra, status pesanan berubah menjadi Selesai dan masuk ke catatan Food Rescue.',
    },
];
</script>

<template>
    <Head title="Cara Kerja" />

    <PublicLayout>
        <section class="mx-auto max-w-6xl px-4 pt-10 pb-8 sm:px-6">
            <div class="max-w-3xl">
                <h1 class="text-3xl font-extrabold tracking-tight text-[#1B2E1E] sm:text-4xl">
                    Cara Kerja ReServe
                </h1>
                <p class="mt-3 text-base leading-relaxed text-[#4A5D4D]">
                    Alur kerja ReServe dirancang agar konsumen mudah menemukan makanan layak konsumsi dan pelaku usaha dapat mengelola makanan surplus tanpa prosedur rumit.
                </p>
            </div>
        </section>

        <!-- Pengambilan di Lokasi -->
        <section id="pengambilan" class="mx-auto max-w-6xl px-4 py-6 sm:px-6">
            <div class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6 sm:p-8">
                <h2 class="text-2xl font-extrabold text-[#1B2E1E]">
                    Alur Pemesanan dan Pengambilan di Lokasi
                </h2>
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-[#4A5D4D]">
                    Konsep utama ReServe adalah pengambilan langsung (self-pickup) di lokasi mitra, bukan layanan pengantaran.
                </p>

                <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div
                        v-for="item in customerSteps"
                        :key="item.step"
                        class="rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-5"
                    >
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#1E4325] text-sm font-bold text-white">
                            {{ item.step }}
                        </span>
                        <h3 class="mt-3 text-base font-bold text-[#1B2E1E]">{{ item.title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#4A5D4D]">{{ item.detail }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Aturan Model Penjualan -->
        <section class="mx-auto max-w-6xl px-4 py-6 sm:px-6">
            <div class="grid gap-6 lg:grid-cols-2">
                <div class="rounded-3xl border border-[#D6DFCE] bg-[#E5EEDC] p-6 sm:p-8">
                    <h2 class="text-xl font-extrabold text-[#1B2E1E]">
                        Aturan Satu Model Aktif dan Pergantian H+1
                    </h2>
                    <ul class="mt-4 space-y-3 text-sm leading-relaxed text-[#1B2E1E]">
                        <li>Setiap mitra memilih satu model penjualan aktif: Surprise Bag atau Individual Listing.</li>
                        <li>Mitra boleh mengajukan pergantian model penjualan melalui dashboard mitra.</li>
                        <li>Pergantian model tidak langsung berlaku pada hari yang sama, melainkan mulai hari berikutnya mengikuti zona waktu operasional Asia/Pontianak.</li>
                        <li>Pesanan yang sudah dibuat sebelum pergantian tetap memakai snapshot informasi ketika transaksi dilakukan.</li>
                    </ul>
                </div>

                <div id="food-rescue" class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6 sm:p-8">
                    <h2 class="text-xl font-extrabold text-[#1B2E1E]">
                        Food Rescue Impact dan Leaderboard
                    </h2>
                    <ul class="mt-4 space-y-3 text-sm leading-relaxed text-[#4A5D4D]">
                        <li>Aktivitas penyelamatan makanan hanya dihitung dari pesanan yang sudah berstatus Selesai atau berhasil diambil.</li>
                        <li>Peringkat Leaderboard dihitung berdasarkan jumlah pesanan selesai yang dilakukan konsumen, bukan nominal uang yang dibelanjakan.</li>
                        <li>ReServe tidak menampilkan klaim berat kilogram makanan atau pengurangan emisi karbon tanpa metode pengukuran yang tervalidasi.</li>
                    </ul>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <Link
                            :href="route('catalog.index')"
                            class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#1E4325] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#16331C]"
                        >
                            Lihat Katalog Makanan
                        </Link>
                        <Link
                            :href="route('partner.info')"
                            class="inline-flex min-h-11 items-center justify-center rounded-xl border border-[#D6DFCE] bg-[#F7F5EE] px-5 py-2.5 text-sm font-semibold text-[#1B2E1E] hover:bg-[#E5EEDC]"
                        >
                            Informasi Untuk Mitra
                        </Link>
                    </div>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
