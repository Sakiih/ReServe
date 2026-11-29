<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import StatusBadge from '@/Components/StatusBadge.vue';

defineProps({
    activeOrders: {
        type: Array,
        default: () => [],
    },
    completedOrdersCount: {
        type: Number,
        default: 0,
    },
    latestApplication: {
        type: Object,
        default: null,
    },
});

const formatPrice = (amount) =>
    new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(amount);
</script>

<template>
    <Head title="Dashboard Konsumen" />

    <AppLayout title="Ringkasan Konsumen">
        <div class="grid gap-6 lg:grid-cols-12">
            <!-- Fokus Utama: Pesanan Aktif -->
            <section class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6 lg:col-span-8">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h1 class="text-xl font-extrabold text-[#1B2E1E]">Pesanan Aktif Anda</h1>
                        <p class="mt-1 text-sm text-[#4A5D4D]">
                            Pantau pembayaran dan siapkan kode pengambilan saat tiba di lokasi mitra.
                        </p>
                    </div>
                    <Link
                        :href="route('catalog.index')"
                        class="inline-flex min-h-11 items-center rounded-xl bg-[#1E4325] px-4 py-2 text-sm font-semibold text-white hover:bg-[#16331C]"
                    >
                        Jelajahi Katalog
                    </Link>
                </div>

                <div v-if="activeOrders.length === 0" class="mt-6 rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-6 text-center">
                    <p class="text-sm font-bold text-[#1B2E1E]">Belum ada pesanan aktif saat ini</p>
                    <p class="mt-1 text-xs text-[#4A5D4D]">
                        Pilih makanan surplus di katalog untuk memulai pemesanan dan pengambilan di lokasi mitra.
                    </p>
                </div>

                <div v-else class="mt-5 space-y-3">
                    <div
                        v-for="order in activeOrders"
                        :key="order.id"
                        class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-4"
                    >
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-sm font-bold text-[#1B2E1E]">{{ order.order_code }}</span>
                                <StatusBadge :status="order.status" :label="order.status_label" />
                            </div>
                            <p class="mt-1 text-xs text-[#4A5D4D]">
                                {{ order.merchant_name }} &middot; {{ order.pickup_window }} &middot; {{ formatPrice(order.total_amount) }}
                            </p>
                        </div>

                        <Link
                            v-if="route().has('customer.orders.show')"
                            :href="route('customer.orders.show', order.id)"
                            class="inline-flex min-h-11 items-center rounded-xl border border-[#1E4325] bg-[#FFFFFF] px-4 text-xs font-semibold text-[#1E4325] hover:bg-[#E5EEDC]"
                        >
                            Lihat Detail & Kode
                        </Link>
                    </div>
                </div>
            </section>

            <!-- Kolom Samping: Kontribusi Food Rescue & Status Mitra -->
            <aside class="space-y-6 lg:col-span-4">
                <div class="rounded-3xl border border-[#D6DFCE] bg-[#E5EEDC] p-6">
                    <h2 class="text-sm font-bold text-[#1E4325]">Catatan Food Rescue Anda</h2>
                    <p class="mt-2 text-3xl font-extrabold text-[#1B2E1E]">{{ completedOrdersCount }}</p>
                    <p class="mt-1 text-xs leading-relaxed text-[#4A5D4D]">
                        Total pesanan selesai yang berhasil diambil (hanya menghitung transaksi berstatus Selesai).
                    </p>
                </div>

                <div class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6">
                    <h2 class="text-base font-bold text-[#1B2E1E]">Ingin Bergabung Jadi Mitra?</h2>
                    <div v-if="latestApplication" class="mt-3 space-y-2">
                        <p class="text-xs text-[#4A5D4D]">Pengajuan terakhir: <strong>{{ latestApplication.business_name }}</strong></p>
                        <StatusBadge :status="latestApplication.status" :label="latestApplication.status_label" />
                    </div>
                    <p v-else class="mt-2 text-xs leading-relaxed text-[#4A5D4D]">
                        Pendaftaran mitra kuliner gratis melalui survei dan verifikasi kelayakan.
                    </p>
                    <Link
                        v-if="route().has('customer.merchant-application.index')"
                        :href="route('customer.merchant-application.index')"
                        class="mt-4 inline-flex min-h-11 w-full items-center justify-center rounded-xl border border-[#1E4325] bg-[#FFFFFF] px-4 text-xs font-semibold text-[#1E4325] hover:bg-[#E5EEDC]"
                    >
                        {{ latestApplication ? 'Pantau Status Pengajuan' : 'Ajukan Pendaftaran Mitra' }}
                    </Link>
                </div>
            </aside>
        </div>
    </AppLayout>
</template>
