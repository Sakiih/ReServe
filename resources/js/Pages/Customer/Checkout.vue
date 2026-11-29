<script setup>
import { computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    listing: {
        type: Object,
        required: true,
    },
    initialQuantity: {
        type: Number,
        default: 1,
    },
});

const form = useForm({
    listing_id: props.listing.id,
    quantity: props.initialQuantity,
    notes: '',
});

const totalAmount = computed(() => props.listing.price * (form.quantity || 0));

const formatPrice = (amount) =>
    new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(amount);

const submit = () => {
    form.post(route('customer.checkout.store'));
};
</script>

<template>
    <Head title="Checkout Pesanan" />

    <AppLayout title="Checkout Makanan Surplus">
        <div class="grid gap-6 lg:grid-cols-12 lg:items-start">
            <section class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6 sm:p-8 lg:col-span-7">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-lg bg-[#1E4325] px-2.5 py-1 text-xs font-semibold text-white">
                        {{ listing.sales_model_label }}
                    </span>
                    <span
                        v-if="listing.is_demo"
                        class="rounded-lg border border-[#D6DFCE] bg-[#E5EEDC] px-2.5 py-1 text-xs font-semibold text-[#1E4325]"
                    >
                        Data Contoh
                    </span>
                </div>

                <h1 class="mt-3 text-2xl font-extrabold text-[#1B2E1E]">{{ listing.title }}</h1>
                <p class="mt-1 text-sm font-semibold text-[#4A5D4D]">{{ listing.merchant_name }}</p>

                <dl class="mt-5 space-y-2.5 rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-4 text-sm">
                    <div>
                        <dt class="text-xs font-semibold text-[#4A5D4D]">Lokasi Pengambilan Langsung (Self-Pickup)</dt>
                        <dd class="mt-0.5 font-semibold text-[#1B2E1E]">{{ listing.merchant_address }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold text-[#4A5D4D]">Jadwal Pengambilan</dt>
                        <dd class="mt-0.5 font-semibold text-[#1B2E1E]">{{ listing.pickup_window }}</dd>
                    </div>
                    <div v-if="listing.allergy_info">
                        <dt class="text-xs font-semibold text-[#4A5D4D]">Catatan Alergi</dt>
                        <dd class="mt-0.5 text-[#1B2E1E]">{{ listing.allergy_info }}</dd>
                    </div>
                </dl>

                <form class="mt-6 space-y-4" @submit.prevent="submit">
                    <div>
                        <label for="chk-qty" class="block text-xs font-bold text-[#1B2E1E]">
                            Jumlah Pesanan (Maksimal {{ listing.stock }})
                        </label>
                        <input
                            id="chk-qty"
                            v-model.number="form.quantity"
                            type="number"
                            min="1"
                            :max="listing.stock"
                            required
                            class="mt-1.5 min-h-11 w-32 rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm font-bold text-[#1B2E1E]"
                        />
                        <p v-if="form.errors.quantity" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ form.errors.quantity }}</p>
                        <p v-if="form.errors.listing_id" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ form.errors.listing_id }}</p>
                    </div>

                    <div>
                        <label for="chk-notes" class="block text-xs font-bold text-[#1B2E1E]">Catatan untuk Mitra (Opsional)</label>
                        <textarea
                            id="chk-notes"
                            v-model="form.notes"
                            rows="2"
                            placeholder="Contoh: Akan diambil sekitar pukul 18.30 WIB"
                            class="mt-1.5 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                        ></textarea>
                    </div>

                    <div class="flex flex-wrap gap-3 pt-2">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#1E4325] px-6 text-sm font-semibold text-white hover:bg-[#16331C] disabled:opacity-60"
                        >
                            {{ form.processing ? 'Membuat Pesanan...' : 'Buat Pesanan Sekarang' }}
                        </button>
                        <Link
                            :href="route('catalog.show', listing.id)"
                            class="inline-flex min-h-11 items-center justify-center rounded-xl border border-[#D6DFCE] bg-[#FFFFFF] px-5 text-sm font-semibold text-[#1B2E1E] hover:bg-[#E5EEDC]"
                        >
                            Kembali ke Detail
                        </Link>
                    </div>
                </form>
            </section>

            <aside class="rounded-3xl border border-[#D6DFCE] bg-[#E5EEDC] p-6 lg:col-span-5">
                <h2 class="text-lg font-extrabold text-[#1B2E1E]">Ringkasan Pembayaran</h2>
                <dl class="mt-4 space-y-2.5 text-sm">
                    <div class="flex items-center justify-between">
                        <dt class="text-[#4A5D4D]">Harga Satuan</dt>
                        <dd class="font-semibold text-[#1B2E1E]">{{ formatPrice(listing.price) }}</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-[#4A5D4D]">Jumlah</dt>
                        <dd class="font-semibold text-[#1B2E1E]">{{ form.quantity }}</dd>
                    </div>
                    <div class="flex items-center justify-between border-t border-[#1E4325]/20 pt-3 text-base">
                        <dt class="font-bold text-[#1B2E1E]">Total Tagihan</dt>
                        <dd class="font-extrabold text-[#1E4325]">{{ formatPrice(totalAmount) }}</dd>
                    </div>
                </dl>

                <p class="mt-4 rounded-xl bg-[#FFFFFF] p-3.5 text-xs leading-relaxed text-[#4A5D4D]">
                    <strong>Mode Pembayaran Lokal:</strong> Setelah membuat pesanan, Anda akan diarahkan ke halaman rincian pesanan untuk konfirmasi menggunakan <strong>Simulasi Pembayaran Lokal (Demo)</strong>. Stok direservasi saat pesanan dibuat dan dikembalikan jika pesanan dibatalkan sebelum diproses.
                </p>
            </aside>
        </div>
    </AppLayout>
</template>
