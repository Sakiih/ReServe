<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import ListingCard from '@/Components/ListingCard.vue';

const props = defineProps({
    demoListings: {
        type: Array,
        default: () => [],
    },
});

const hasSampleListings = computed(() => props.demoListings.some((item) => item.is_demo));

const quickLinks = [
    {
        title: 'Surprise Bag',
        description: 'Paket kejutan hemat berisi makanan layak konsumsi yang dikemas mitra.',
        href: () => route('catalog.index', { model: 'surprise_bag' }),
        icon: 'bag',
    },
    {
        title: 'Individual Listing',
        description: 'Pilihan menu satuan dengan harga, stok, alergi, dan batas konsumsi jelas.',
        href: () => route('catalog.index', { model: 'individual_listing' }),
        icon: 'plate',
    },
    {
        title: 'Ambil di Lokasi',
        description: 'Pesanan diambil langsung di lokasi mitra sesuai jam pengambilan.',
        href: () => `${route('how-it-works')}#pengambilan`,
        icon: 'pin',
    },
    {
        title: 'Misi Food Rescue',
        description: 'Pantau dampak penyelamatan makanan dari pesanan yang diselesaikan.',
        href: () => route('food-rescue'),
        icon: 'leaf',
    },
];

const iconPath = (icon) => {
    switch (icon) {
        case 'bag':
            return 'M6 8V6a6 6 0 1 1 12 0v2m-14 0h16l-1.2 12a1 1 0 0 1-1 .9H6.2a1 1 0 0 1-1-.9L4 8Z';
        case 'plate':
            return 'M12 20a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm0-4a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z';
        case 'pin':
            return 'M12 21s-6-5.3-6-10a6 6 0 1 1 12 0c0 4.7-6 10-6 10Zm0-8a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z';
        default:
            return 'M6 18C6 10 11 5 19 5c0 8-5 13-13 13Zm0 0l6-6';
    }
};
</script>

<template>
    <Head title="Beranda" />

    <PublicLayout>
        <!-- Hero Asimetris -->
        <section class="mx-auto max-w-6xl px-4 pt-10 pb-12 sm:px-6 lg:pt-14 lg:pb-16">
            <div class="grid items-center gap-10 lg:grid-cols-12">
                <div class="lg:col-span-6">
                    <h1 class="text-3xl font-extrabold leading-tight tracking-tight text-[#1B2E1E] sm:text-5xl sm:leading-[1.12]">
                        Selamatkan Makanan Surplus yang Masih
                        <span class="font-serif italic font-bold text-[#4F7B2C]">Layak Konsumsi</span>
                    </h1>
                    <p class="mt-5 max-w-xl text-base leading-relaxed text-[#4A5D4D] sm:text-lg">
                        ReServe mempertemukan Anda dengan restoran, kafe, bakery, dan pelaku usaha kuliner yang memiliki makanan surplus berkualitas dengan harga lebih terjangkau.
                    </p>
                    <p class="mt-3 max-w-xl text-sm leading-relaxed text-[#4A5D4D]">
                        Pesan secara daring dan ambil langsung di lokasi mitra sebagai bagian dari aksi nyata Food Rescue.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3.5">
                        <Link
                            :href="route('catalog.index')"
                            class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#1E4325] px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#16331C] active:bg-[#122916]"
                        >
                            Jelajahi Katalog Makanan
                        </Link>
                        <Link
                            :href="route('partner.info')"
                            class="inline-flex min-h-11 items-center justify-center rounded-xl border border-[#1E4325] bg-[#FFFFFF] px-6 py-3 text-sm font-semibold text-[#1E4325] transition-colors hover:bg-[#E5EEDC]"
                        >
                            Bergabung Jadi Mitra
                        </Link>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div class="relative rounded-tl-[72px] rounded-tr-3xl rounded-br-[72px] rounded-bl-3xl border-4 border-[#E5EEDC] bg-[#E5EEDC] p-2 shadow-sm">
                        <img
                            src="/images/food/hero-fresh-assortment.webp"
                            alt="Beragam roti, croissant, buah segar, dan hidangan siap santap mitra ReServe"
                            width="1000"
                            height="812"
                            fetchpriority="high"
                            class="aspect-[1000/812] w-full rounded-tl-[64px] rounded-tr-2xl rounded-br-[64px] rounded-bl-2xl object-cover"
                        />
                    </div>
                </div>
            </div>
        </section>

        <!-- Bar Akses Cepat Hijau Hutan -->
        <section aria-label="Akses cepat layanan ReServe" class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="grid gap-4 rounded-3xl bg-[#1E4325] p-6 text-white sm:grid-cols-2 sm:p-8 lg:grid-cols-4">
                <Link
                    v-for="item in quickLinks"
                    :key="item.title"
                    :href="item.href()"
                    class="group flex min-h-11 flex-col justify-between rounded-2xl border border-[#FFFFFF]/15 bg-[#FFFFFF]/5 p-4 transition-colors hover:bg-[#FFFFFF]/12"
                >
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#4F7B2C]/35 text-[#E5EEDC]">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" :d="iconPath(item.icon)" />
                            </svg>
                        </span>
                        <div>
                            <h2 class="text-base font-bold text-white group-hover:underline">
                                {{ item.title }}
                            </h2>
                            <p class="mt-1 text-xs leading-relaxed text-[#E5EEDC]">
                                {{ item.description }}
                            </p>
                        </div>
                    </div>
                </Link>
            </div>
        </section>

        <!-- Misi Food Rescue & Dua Model Penjualan (Asimetris dengan Visual Editorial) -->
        <section class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:py-20">
            <div class="grid items-start gap-10 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <p class="text-sm font-bold text-[#1E4325]">Nilai Utama ReServe</p>
                    <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-[#1B2E1E] sm:text-3xl">
                        Lebih dari Sekadar Diskon, Fokus pada Food Rescue
                    </h2>
                    <p class="mt-4 text-base leading-relaxed text-[#4A5D4D]">
                        Pelaku usaha makanan tetap dapat memperoleh nilai ekonomi dari stok berlebih yang belum terjual, sementara konsumen menikmati makanan layak konsumsi dengan harga lebih terjangkau.
                    </p>

                    <ul class="mt-6 space-y-3 text-sm leading-relaxed text-[#1B2E1E]">
                        <li class="flex items-start gap-3">
                            <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-[#4F7B2C]" aria-hidden="true"></span>
                            <span>Pendaftaran mitra gratis melalui proses survei dan verifikasi kelayakan usaha.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-[#4F7B2C]" aria-hidden="true"></span>
                            <span>Pengambilan dilakukan langsung di lokasi mitra agar makanan tetap terjaga kualitasnya.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-[#4F7B2C]" aria-hidden="true"></span>
                            <span>Peringkat Food Rescue Leaderboard dihitung dari pesanan yang berhasil diselesaikan.</span>
                        </li>
                    </ul>

                    <div class="mt-7 flex flex-wrap gap-3">
                        <Link
                            :href="route('how-it-works')"
                            class="inline-flex min-h-11 items-center rounded-xl border border-[#D6DFCE] bg-[#FFFFFF] px-5 py-2.5 text-sm font-semibold text-[#1E4325] transition-colors hover:bg-[#E5EEDC]"
                        >
                            Pelajari Cara Kerja
                        </Link>
                        <Link
                            :href="route('food-rescue')"
                            class="inline-flex min-h-11 items-center rounded-xl border border-[#D6DFCE] bg-[#FFFFFF] px-5 py-2.5 text-sm font-semibold text-[#1B2E1E] transition-colors hover:bg-[#E5EEDC]"
                        >
                            Lihat Food Rescue
                        </Link>
                    </div>
                </div>

                <div class="rounded-3xl border border-[#D6DFCE] bg-[#E5EEDC] p-5 sm:p-7 lg:col-span-7">
                    <img
                        src="/images/food/mission-food-rescue.webp"
                        alt="Aneka roti artisan dan pastry segar siap diselamatkan dari limbah pangan"
                        width="900"
                        height="600"
                        loading="lazy"
                        class="mb-6 aspect-[3/2] w-full rounded-2xl border border-[#D6DFCE] object-cover"
                    />

                    <h2 class="text-xl font-extrabold text-[#1B2E1E]">
                        Dua Pilihan Model Penawaran Mitra
                    </h2>
                    <p class="mt-1.5 text-sm leading-relaxed text-[#4A5D4D]">
                        Setiap mitra mengaktifkan satu model penjualan pada satu waktu. Jika mengajukan pergantian model, perubahan berlaku mulai hari berikutnya (WIB).
                    </p>

                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-[#D6DFCE] bg-[#FFFFFF] p-5">
                            <span class="inline-block rounded-lg bg-[#1E4325] px-2.5 py-1 text-xs font-semibold text-white">
                                Surprise Bag
                            </span>
                            <h3 class="mt-3 text-base font-bold text-[#1B2E1E]">Paket Kejutan Hemat</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-[#4A5D4D]">
                                Mitra menawarkan makanan surplus dalam satu paket. Isi spesifik ditentukan saat pengemasan dengan harga dan jam ambil tercantum jelas.
                            </p>
                        </div>

                        <div class="rounded-2xl border border-[#D6DFCE] bg-[#FFFFFF] p-5">
                            <span class="inline-block rounded-lg border border-[#1E4325]/25 bg-[#E5EEDC] px-2.5 py-1 text-xs font-semibold text-[#1E4325]">
                                Individual Listing
                            </span>
                            <h3 class="mt-3 text-base font-bold text-[#1B2E1E]">Menu Satuan Spesifik</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-[#4A5D4D]">
                                Mitra menawarkan makanan per produk lengkap dengan foto menu, harga, stok tersedia, informasi alergi, dan batas konsumsi.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Pilihan Makanan Surplus -->
        <section class="border-y border-[#D6DFCE] bg-[#FFFFFF]/75 py-14 lg:py-18">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <h2 class="text-2xl font-extrabold tracking-tight text-[#1B2E1E] sm:text-3xl">
                            Pilihan Makanan Surplus Hari Ini
                        </h2>
                        <p class="mt-2 max-w-2xl text-sm leading-relaxed text-[#4A5D4D]">
                            Temukan paket Surprise Bag maupun menu satuan Individual Listing dari mitra kuliner sesuai jam pengambilan di lokasi.
                        </p>
                    </div>

                    <Link
                        :href="route('catalog.index')"
                        class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#1E4325] px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#16331C]"
                    >
                        Lihat Semua Katalog
                    </Link>
                </div>

                <div v-if="demoListings.length === 0" class="mt-8 rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-8 text-center">
                    <p class="text-sm font-bold text-[#1B2E1E]">Belum ada penawaran aktif saat ini</p>
                    <p class="mt-1 text-xs text-[#4A5D4D]">Silakan periksa kembali katalog menjelang jam operasional mitra.</p>
                </div>

                <div v-else class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <ListingCard
                        v-for="item in demoListings"
                        :key="item.id"
                        :listing="item"
                    />
                </div>

                <p v-if="hasSampleListings" class="mt-5 text-xs text-[#4A5D4D]">
                    Catatan: Penawaran bertanda <strong>Sampel</strong> merupakan katalog percontohan untuk memperlihatkan format listing ReServe.
                </p>
            </div>
        </section>

        <!-- Pita Ajakan Mitra -->
        <section class="mx-auto max-w-6xl px-4 pt-14 sm:px-6">
            <div class="flex flex-col justify-between gap-6 rounded-3xl bg-[#1E4325] px-6 py-8 text-white sm:px-10 sm:py-10 lg:flex-row lg:items-center">
                <div class="max-w-2xl">
                    <h2 class="text-2xl font-extrabold tracking-tight sm:text-3xl">
                        Punya Usaha Kuliner dengan Makanan Surplus?
                    </h2>
                    <p class="mt-2.5 text-sm leading-relaxed text-[#E5EEDC] sm:text-base">
                        Bergabung sebagai mitra ReServe gratis tanpa biaya pendaftaran maupun iuran tahunan. Tim kami akan melakukan survei dan verifikasi kelayakan agar usaha Anda siap melayani konsumen.
                    </p>
                </div>

                <div class="shrink-0">
                    <Link
                        :href="route('partner.info')"
                        class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#FFFFFF] px-6 py-3 text-sm font-bold text-[#1E4325] transition-colors hover:bg-[#E5EEDC]"
                    >
                        Daftar Jadi Mitra Gratis
                    </Link>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
