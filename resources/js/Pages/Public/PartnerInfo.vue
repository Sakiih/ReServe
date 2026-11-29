<script setup>
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';

const page = usePage();
const authUser = computed(() => page.props.auth?.user);

const verificationStages = [
    {
        label: '1. Pengajuan Gratis',
        detail: 'Calon mitra mengisi identitas pemilik, profil usaha kuliner, alamat pengambilan, dan informasi pendukung tanpa biaya pendaftaran.',
    },
    {
        label: '2. Pemeriksaan & Survei',
        detail: 'Admin ReServe memeriksa kelengkapan data serta menjadwalkan proses survei dan verifikasi kelayakan usaha.',
    },
    {
        label: '3. Keputusan Kelayakan',
        detail: 'Status pengajuan dicatat jelas (Menunggu Verifikasi, Dalam Proses Survei, Perlu Perbaikan, Disetujui, atau Ditolak).',
    },
    {
        label: '4. Aktivasi Listing',
        detail: 'Mitra yang disetujui dapat melengkapi profil operasional, memilih satu model penjualan aktif, dan mulai menawarkan makanan surplus.',
    },
];
</script>

<template>
    <Head title="Untuk Mitra" />

    <PublicLayout>
        <section class="mx-auto max-w-6xl px-4 pt-10 pb-8 sm:px-6">
            <div class="grid gap-8 lg:grid-cols-12 lg:items-start">
                <div class="lg:col-span-7">
                    <h1 class="text-3xl font-extrabold tracking-tight text-[#1B2E1E] sm:text-4xl">
                        Bergabung sebagai Mitra Kuliner ReServe
                    </h1>
                    <p class="mt-3 text-base leading-relaxed text-[#4A5D4D]">
                        Restoran, rumah makan, kafe, bakery, katering, dan UMKM makanan dapat menyalurkan stok makanan surplus layak konsumsi sekaligus memperoleh nilai ekonomi tambahan.
                    </p>
                </div>

                <div class="rounded-2xl border border-[#D6DFCE] bg-[#E5EEDC] p-5 text-sm leading-relaxed text-[#1B2E1E] lg:col-span-5">
                    <strong>Pendaftaran Gratis:</strong> Buat akun atau masuk sebagai Konsumen, lalu ajukan pendaftaran usaha melalui halaman Pengajuan Mitra.
                    <div class="mt-4">
                        <Link
                            v-if="authUser?.role === 'customer'"
                            :href="route('customer.merchant-application.index')"
                            class="inline-flex min-h-11 items-center rounded-xl bg-[#1E4325] px-5 text-xs font-semibold text-white hover:bg-[#16331C]"
                        >
                            Buka Formulir Pengajuan Mitra
                        </Link>
                        <Link
                            v-else-if="authUser?.role === 'merchant'"
                            :href="route('merchant.dashboard')"
                            class="inline-flex min-h-11 items-center rounded-xl bg-[#1E4325] px-5 text-xs font-semibold text-white hover:bg-[#16331C]"
                        >
                            Masuk ke Dashboard Mitra
                        </Link>
                        <Link
                            v-else
                            :href="route('register')"
                            class="inline-flex min-h-11 items-center rounded-xl bg-[#1E4325] px-5 text-xs font-semibold text-white hover:bg-[#16331C]"
                        >
                            Daftar Akun untuk Mengajukan Mitra
                        </Link>
                    </div>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-6xl px-4 py-4 sm:px-6">
            <div class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6 sm:p-8">
                <h2 class="text-2xl font-extrabold text-[#1B2E1E]">
                    Tahapan Pendaftaran dan Seleksi Mitra
                </h2>
                <p class="mt-2 text-sm text-[#4A5D4D]">
                    Pendaftaran mitra gratis, namun seluruh calon mitra wajib melalui survei dan verifikasi kelayakan demi keamanan pangan konsumen.
                </p>

                <div class="mt-6 grid gap-4 md:grid-cols-2">
                    <div
                        v-for="stage in verificationStages"
                        :key="stage.label"
                        class="rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-5"
                    >
                        <h3 class="text-base font-bold text-[#1E4325]">{{ stage.label }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#4A5D4D]">{{ stage.detail }}</p>
                    </div>
                </div>

                <div class="mt-8 flex flex-wrap gap-3 border-t border-[#D6DFCE] pt-6">
                    <Link
                        :href="route('catalog.index')"
                        class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#1E4325] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#16331C]"
                    >
                        Lihat Katalog Makanan
                    </Link>
                    <Link
                        :href="route('how-it-works')"
                        class="inline-flex min-h-11 items-center justify-center rounded-xl border border-[#D6DFCE] bg-[#FFFFFF] px-5 py-2.5 text-sm font-semibold text-[#1B2E1E] hover:bg-[#E5EEDC]"
                    >
                        Baca Cara Kerja
                    </Link>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
