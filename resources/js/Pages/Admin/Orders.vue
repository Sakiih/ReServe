<script setup>
import { Head, router } from '@inertiajs/vue3';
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
        route('admin.orders.index'),
        status === 'all' ? {} : { status },
        { preserveState: true, replace: true }
    );
};

const formatPrice = (amount) =>
    new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(amount);
</script>

<template>
    <Head title="Pantau Pesanan" />

    <AppLayout title="Pemantauan Pesanan & Pembayaran">
        <section class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6">
            <h1 class="text-xl font-extrabold text-[#1B2E1E]">Pemantauan Pesanan Platform</h1>
            <p class="mt-1 text-sm text-[#4A5D4D]">
                Menampilkan transaksi pesanan dan status konfirmasi pembayaran di seluruh mitra ReServe.
            </p>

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
                <p class="text-sm font-bold text-[#1B2E1E]">Belum ada pesanan tercatat pada filter status ini</p>
            </div>

            <div v-else class="mt-6 overflow-x-auto">
                <table class="w-full min-w-[640px] border-collapse text-left text-sm">
                    <thead>
                        <tr class="border-b border-[#D6DFCE] text-xs font-bold text-[#4A5D4D]">
                            <th class="py-3 pr-4">Kode Pesanan</th>
                            <th class="py-3 pr-4">Konsumen & Mitra</th>
                            <th class="py-3 pr-4">Model</th>
                            <th class="py-3 pr-4">Nominal</th>
                            <th class="py-3 pr-4">Status</th>
                            <th class="py-3">Referensi Bayar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#D6DFCE]">
                        <tr v-for="order in orders" :key="order.id">
                            <td class="py-3 pr-4 font-bold text-[#1B2E1E]">
                                {{ order.order_code }}
                                <span class="block text-xs font-normal text-[#4A5D4D]">{{ order.created_at }} WIB</span>
                            </td>
                            <td class="py-3 pr-4">
                                <span class="font-semibold text-[#1B2E1E]">{{ order.customer_name }}</span>
                                <span class="block text-xs text-[#4A5D4D]">{{ order.merchant_name }}</span>
                            </td>
                            <td class="py-3 pr-4 text-xs font-semibold text-[#1E4325]">{{ order.sales_model_label }}</td>
                            <td class="py-3 pr-4 font-bold text-[#1B2E1E]">{{ formatPrice(order.total_amount) }}</td>
                            <td class="py-3 pr-4">
                                <StatusBadge :status="order.status" :label="order.status_label" />
                            </td>
                            <td class="py-3 text-xs text-[#4A5D4D]">
                                {{ order.payment_reference || 'Menunggu pembayaran' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </AppLayout>
</template>
