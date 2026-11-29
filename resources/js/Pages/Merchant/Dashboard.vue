<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import StatusBadge from '@/Components/StatusBadge.vue';

defineProps({
    merchant: {
        type: Object,
        default: null,
    },
    pendingOrders: {
        type: Array,
        default: () => [],
    },
    stats: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Head title="Dashboard Mitra" />

    <AppLayout title="Ringkasan Mitra">
        <div v-if="!merchant" class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6">
            <h1 class="text-xl font-extrabold text-[#1B2E1E]">Profil Mitra Belum Terpasang</h1>
            <p class="mt-2 text-sm text-[#4A5D4D]">Akun Mitra ini belum terhubung ke profil usaha terverifikasi.</p>
        </div>

        <div v-else class="grid gap-6 lg:grid-cols-12">
            <!-- Kolom Utama: Pesanan yang Butuh Tindakan -->
            <section class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6 lg:col-span-8">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h1 class="text-xl font-extrabold text-[#1B2E1E]">{{ merchant.business_name }}</h1>
                        <p class="mt-1 text-sm text-[#4A5D4D]">
                            Model aktif saat ini: <strong>{{ merchant.active_sales_model_label }}</strong>
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <Link
                            v-if="route().has('merchant.orders.index')"
                            :href="route('merchant.orders.index')"
                            class="inline-flex min-h-11 items-center rounded-xl bg-[#1E4325] px-4 py-2 text-sm font-semibold text-white hover:bg-[#16331C]"
                        >
                            Kelola Pesanan & Validasi Pickup
                        </Link>
                        <Link
                            v-if="route().has('merchant.listings.index')"
                            :href="route('merchant.listings.index')"
                            class="inline-flex min-h-11 items-center rounded-xl border border-[#D6DFCE] bg-[#F7F5EE] px-4 py-2 text-sm font-semibold text-[#1B2E1E] hover:bg-[#E5EEDC]"
                        >
                            Kelola Listing
                        </Link>
                    </div>
                </div>

                <div
                    v-if="merchant.pending_sales_model_label"
                    class="mt-4 rounded-2xl border border-[#4F7B2C]/30 bg-[#E5EEDC] px-4 py-3 text-xs leading-relaxed text-[#1B2E1E]"
                >
                    <strong>Jadwal Pergantian Model:</strong> Model akan beralih ke <strong>{{ merchant.pending_sales_model_label }}</strong> mulai <strong>{{ merchant.pending_model_effective_date }}</strong> (Asia/Pontianak).
                </div>

                <div class="mt-6">
                    <h2 class="text-base font-bold text-[#1B2E1E]">Pesanan Aktif yang Perlu Diproses / Diambil</h2>
                    <div v-if="pendingOrders.length === 0" class="mt-3 rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-6 text-center">
                        <p class="text-sm font-bold text-[#1B2E1E]">Tidak ada antrean pesanan aktif</p>
                        <p class="mt-1 text-xs text-[#4A5D4D]">Pesanan yang sudah dibayar konsumen akan muncul di sini untuk diproses dan divalidasi pengambilannya.</p>
                    </div>

                    <div v-else class="mt-3 space-y-2.5">
                        <div
                            v-for="order in pendingOrders"
                            :key="order.id"
                            class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-4"
                        >
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-bold text-[#1B2E1E]">{{ order.order_code }}</span>
                                    <StatusBadge :status="order.status" :label="order.status_label" />
                                </div>
                                <p class="mt-1 text-xs text-[#4A5D4D]">
                                    Pemesan: {{ order.customer_name }} &middot; {{ order.pickup_window }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Ringkasan Nyata Usaha -->
            <aside class="space-y-4 lg:col-span-4">
                <div class="rounded-3xl border border-[#D6DFCE] bg-[#E5EEDC] p-6">
                    <p class="text-xs font-bold text-[#1E4325]">Status Operasional Toko</p>
                    <div class="mt-2 flex flex-wrap gap-2">
                        <StatusBadge
                            :status="merchant.is_verified ? 'verified' : 'pending_verification'"
                            :label="merchant.is_verified ? 'Terverifikasi' : 'Belum Terverifikasi'"
                        />
                        <StatusBadge
                            :status="merchant.is_open ? 'active' : 'inactive'"
                            :label="merchant.is_open ? 'Toko Buka' : 'Toko Tutup'"
                        />
                    </div>
                </div>

                <div class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6">
                    <dl class="space-y-3 text-sm">
                        <div class="flex items-center justify-between border-b border-[#D6DFCE] pb-2">
                            <dt class="text-[#4A5D4D]">Listing Aktif (Model Saat Ini)</dt>
                            <dd class="font-extrabold text-[#1E4325]">{{ stats.active_listings_count }}</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-[#4A5D4D]">Pesanan Selesai</dt>
                            <dd class="font-extrabold text-[#1E4325]">{{ stats.completed_orders_count }}</dd>
                        </div>
                    </dl>
                </div>
            </aside>
        </div>
    </AppLayout>
</template>
