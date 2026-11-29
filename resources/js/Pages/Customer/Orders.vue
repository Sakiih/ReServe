<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import StatusBadge from '@/Components/StatusBadge.vue';

defineProps({
    orders: {
        type: Array,
        default: () => [],
    },
    statusFilter: {
        type: String,
        default: 'all',
    },
    statusOptions: {
        type: Array,
        default: () => [],
    },
});

const filterByStatus = (status) => {
    router.get(
        route('customer.orders.index'),
        status === 'all' ? {} : { status },
        { preserveState: true, replace: true }
    );
};

const formatPrice = (amount) =>
    new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(amount);
</script>

<template>
    <Head title="Pesanan Saya" />

    <AppLayout title="Riwayat & Status Pesanan">
        <section class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-xl font-extrabold text-[#1B2E1E]">Pesanan Makanan Surplus Anda</h1>
                    <p class="mt-1 text-sm text-[#4A5D4D]">
                        Buka rincian pesanan untuk melakukan simulasi pembayaran atau melihat kode/QR pengambilan.
                    </p>
                </div>
                <Link
                    :href="route('catalog.index')"
                    class="inline-flex min-h-11 items-center rounded-xl bg-[#1E4325] px-4 text-xs font-semibold text-white hover:bg-[#16331C]"
                >
                    Pesan Lagi di Katalog
                </Link>
            </div>

            <div class="mt-5 flex flex-wrap gap-2">
                <button
                    type="button"
                    :class="[
                        'inline-flex min-h-11 items-center rounded-xl px-3.5 text-xs font-semibold',
                        statusFilter === 'all'
                            ? 'bg-[#1E4325] text-white'
                            : 'border border-[#D6DFCE] bg-[#F7F5EE] text-[#1B2E1E] hover:bg-[#E5EEDC]',
                    ]"
                    @click="filterByStatus('all')"
                >
                    Semua
                </button>
                <button
                    v-for="opt in statusOptions"
                    :key="opt.value"
                    type="button"
                    :class="[
                        'inline-flex min-h-11 items-center rounded-xl px-3.5 text-xs font-semibold',
                        statusFilter === opt.value
                            ? 'bg-[#1E4325] text-white'
                            : 'border border-[#D6DFCE] bg-[#F7F5EE] text-[#1B2E1E] hover:bg-[#E5EEDC]',
                    ]"
                    @click="filterByStatus(opt.value)"
                >
                    {{ opt.label }}
                </button>
            </div>

            <div v-if="orders.length === 0" class="mt-6 rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-8 text-center">
                <p class="text-sm font-bold text-[#1B2E1E]">Belum ada pesanan pada filter ini</p>
                <p class="mt-1 text-xs text-[#4A5D4D]">Cari paket Surprise Bag atau Individual Listing di katalog untuk mulai memesan.</p>
            </div>

            <div v-else class="mt-6 space-y-3">
                <article
                    v-for="order in orders"
                    :key="order.id"
                    class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-4"
                >
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-sm font-extrabold text-[#1B2E1E]">{{ order.order_code }}</span>
                            <StatusBadge :status="order.status" :label="order.status_label" />
                            <span class="rounded-lg bg-[#FFFFFF] px-2 py-0.5 text-xs font-semibold text-[#1E4325]">
                                {{ order.sales_model_label }}
                            </span>
                            <span v-if="order.is_demo" class="rounded-lg border border-[#D6DFCE] bg-[#FFFFFF] px-2 py-0.5 text-[11px] font-semibold text-[#4A5D4D]">
                                Data Contoh
                            </span>
                        </div>
                        <p class="mt-1.5 text-sm font-semibold text-[#1B2E1E]">{{ order.items_summary }}</p>
                        <p class="mt-0.5 text-xs text-[#4A5D4D]">
                            {{ order.merchant_name }} &middot; Jam ambil: {{ order.pickup_window }} &middot; Total: <strong>{{ formatPrice(order.total_amount) }}</strong>
                        </p>
                    </div>

                    <Link
                        :href="route('customer.orders.show', order.id)"
                        class="inline-flex min-h-11 shrink-0 items-center rounded-xl border border-[#1E4325] bg-[#FFFFFF] px-4 text-xs font-semibold text-[#1E4325] hover:bg-[#E5EEDC]"
                    >
                        Lihat Rincian
                    </Link>
                </article>
            </div>
        </section>
    </AppLayout>
</template>
