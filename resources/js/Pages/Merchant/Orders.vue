<script setup>
import { Head, useForm, router } from '@inertiajs/vue3';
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

const pickupForm = useForm({
    pickup_code: '',
});

const submitPickupValidation = () => {
    pickupForm.post(route('merchant.orders.validate-pickup'), {
        preserveScroll: true,
        onSuccess: () => pickupForm.reset(),
    });
};

const advanceStatus = (order) => {
    if (!order.next_status) return;
    router.patch(
        route('merchant.orders.status', order.id),
        { status: order.next_status },
        { preserveScroll: true }
    );
};

const filterByStatus = (status) => {
    router.get(
        route('merchant.orders.index'),
        status === 'all' ? {} : { status },
        { preserveState: true, replace: true }
    );
};

const formatPrice = (amount) =>
    new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(amount);
</script>

<template>
    <Head title="Pesanan & Pickup Mitra" />

    <AppLayout title="Pesanan & Validasi Pengambilan">
        <div class="space-y-6">
            <!-- Validasi Kode Pengambilan -->
            <section class="rounded-3xl border border-[#D6DFCE] bg-[#E5EEDC] p-6">
                <h1 class="text-lg font-extrabold text-[#1B2E1E]">Validasi Kode Pengambilan Konsumen</h1>
                <p class="mt-1 text-xs leading-relaxed text-[#4A5D4D]">
                    Masukkan kode pengambilan yang ditunjukkan konsumen (pastikan status pesanan sudah <strong>Siap Diambil</strong>). Validasi berhasil mengubah status menjadi <strong>Selesai</strong>.
                </p>

                <form class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end" @submit.prevent="submitPickupValidation">
                    <div class="flex-1">
                        <label for="pickup-code-input" class="block text-xs font-bold text-[#1B2E1E]">Kode Pengambilan</label>
                        <input
                            id="pickup-code-input"
                            v-model="pickupForm.pickup_code"
                            type="text"
                            required
                            placeholder="Contoh: PKP-AB12CD"
                            class="mt-1 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#FFFFFF] px-3.5 py-2 font-mono text-sm font-bold uppercase text-[#1B2E1E]"
                        />
                        <p v-if="pickupForm.errors.pickup_code" class="mt-1 text-xs font-semibold text-[#991B1B]">
                            {{ pickupForm.errors.pickup_code }}
                        </p>
                    </div>
                    <button
                        type="submit"
                        :disabled="pickupForm.processing"
                        class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#1E4325] px-6 text-sm font-semibold text-white hover:bg-[#16331C] disabled:opacity-60"
                    >
                        {{ pickupForm.processing ? 'Memvalidasi...' : 'Konfirmasi Pengambilan' }}
                    </button>
                </form>
            </section>

            <!-- Daftar Pesanan Masuk -->
            <section class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <h2 class="text-lg font-extrabold text-[#1B2E1E]">Daftar Pesanan Toko</h2>
                    <div class="flex flex-wrap gap-2">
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
                </div>

                <div v-if="orders.length === 0" class="mt-6 rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-8 text-center">
                    <p class="text-sm font-bold text-[#1B2E1E]">Belum ada pesanan pada filter status ini</p>
                </div>

                <div v-else class="mt-5 space-y-3">
                    <article
                        v-for="order in orders"
                        :key="order.id"
                        class="flex flex-col justify-between gap-4 rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-4 sm:flex-row sm:items-center"
                    >
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-sm font-extrabold text-[#1B2E1E]">{{ order.order_code }}</span>
                                <StatusBadge :status="order.status" :label="order.status_label" />
                                <span class="rounded-lg bg-[#FFFFFF] px-2 py-0.5 text-xs font-semibold text-[#1E4325]">
                                    {{ order.sales_model_label }}
                                </span>
                            </div>
                            <p class="mt-1.5 text-sm font-semibold text-[#1B2E1E]">
                                <span v-for="(item, idx) in order.items" :key="item.id">
                                    {{ item.title }} (x{{ item.quantity }})<span v-if="idx < order.items.length - 1">, </span>
                                </span>
                            </p>
                            <p class="mt-0.5 text-xs text-[#4A5D4D]">
                                Konsumen: {{ order.customer_name }} ({{ order.customer_phone }}) &middot; Jam ambil: {{ order.pickup_window }} &middot; Total: <strong>{{ formatPrice(order.total_amount) }}</strong>
                            </p>
                            <p v-if="order.notes" class="mt-1 text-xs text-[#4A5D4D]">Catatan: {{ order.notes }}</p>
                        </div>

                        <div v-if="order.next_status" class="shrink-0">
                            <button
                                type="button"
                                class="inline-flex min-h-11 items-center rounded-xl bg-[#1E4325] px-4 text-xs font-semibold text-white hover:bg-[#16331C]"
                                @click="advanceStatus(order)"
                            >
                                {{ order.next_status_label }}
                            </button>
                        </div>
                    </article>
                </div>
            </section>
        </div>
    </AppLayout>
</template>
