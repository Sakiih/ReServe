<script setup>
import { ref, watch, onMounted } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import QRCode from 'qrcode';
import AppLayout from '@/Layouts/AppLayout.vue';
import StatusBadge from '@/Components/StatusBadge.vue';

const props = defineProps({
    order: {
        type: Object,
        required: true,
    },
});

const qrDataUrl = ref('');

const generateQr = async () => {
    if (!props.order.show_pickup_code) {
        qrDataUrl.value = '';
        return;
    }

    try {
        qrDataUrl.value = await QRCode.toDataURL(props.order.pickup_code, {
            width: 176,
            margin: 1,
            color: {
                dark: '#1B2E1E',
                light: '#FFFFFF',
            },
        });
    } catch {
        qrDataUrl.value = '';
    }
};

onMounted(generateQr);
watch(() => props.order.status, generateQr);

const payForm = useForm({
    payment_method: 'sim_qris',
});

const cancelForm = useForm({
    cancellation_reason: '',
});

const confirmPayment = () => {
    payForm.post(route('customer.orders.pay-simulation', props.order.id));
};

const submitCancel = () => {
    cancelForm.post(route('customer.orders.cancel', props.order.id));
};

const formatPrice = (amount) =>
    new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(amount);
</script>

<template>
    <Head :title="`Pesanan ${order.order_code}`" />

    <AppLayout :title="`Rincian Pesanan ${order.order_code}`">
        <div class="mb-4">
            <Link
                :href="route('customer.orders.index')"
                class="inline-flex min-h-11 items-center rounded-xl border border-[#D6DFCE] bg-[#FFFFFF] px-4 text-xs font-semibold text-[#1B2E1E] hover:bg-[#E5EEDC]"
            >
                Kembali ke Daftar Pesanan
            </Link>
        </div>

        <div class="grid gap-6 lg:grid-cols-12 lg:items-start">
            <!-- Snapshot Informasi Pesanan -->
            <section class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6 sm:p-8 lg:col-span-7">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-xl font-extrabold text-[#1B2E1E]">{{ order.order_code }}</h1>
                            <StatusBadge :status="order.status" :label="order.status_label" />
                            <span v-if="order.is_demo" class="rounded-lg border border-[#D6DFCE] bg-[#E5EEDC] px-2.5 py-1 text-xs font-semibold text-[#1E4325]">
                                Data Contoh
                            </span>
                        </div>
                        <p class="mt-1 text-xs text-[#4A5D4D]">Dibuat pada {{ order.created_at }} WIB</p>
                    </div>
                    <p class="text-xl font-extrabold text-[#1E4325]">{{ formatPrice(order.total_amount) }}</p>
                </div>

                <dl class="mt-5 grid gap-3 rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-semibold text-[#4A5D4D]">Mitra (Snapshot Transaksi)</dt>
                        <dd class="mt-0.5 font-bold text-[#1B2E1E]">{{ order.merchant_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold text-[#4A5D4D]">Model Penjualan</dt>
                        <dd class="mt-0.5 font-semibold text-[#1E4325]">{{ order.sales_model_label }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-semibold text-[#4A5D4D]">Lokasi Pengambilan</dt>
                        <dd class="mt-0.5 text-[#1B2E1E]">{{ order.merchant_address }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold text-[#4A5D4D]">Jadwal Pengambilan</dt>
                        <dd class="mt-0.5 font-semibold text-[#1B2E1E]">{{ order.pickup_window }}</dd>
                    </div>
                    <div v-if="order.paid_at">
                        <dt class="text-xs font-semibold text-[#4A5D4D]">Konfirmasi Pembayaran</dt>
                        <dd class="mt-0.5 text-[#1B2E1E]">{{ order.paid_at }} WIB ({{ order.payment_reference }})</dd>
                    </div>
                </dl>

                <div class="mt-6">
                    <h2 class="text-base font-bold text-[#1B2E1E]">Item Pesanan (Snapshot Saat Pembelian)</h2>
                    <div class="mt-3 space-y-2.5">
                        <div
                            v-for="item in order.items"
                            :key="item.id"
                            class="rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-4 text-sm"
                        >
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="font-bold text-[#1B2E1E]">{{ item.title }} &times; {{ item.quantity }}</span>
                                <span class="font-extrabold text-[#1E4325]">{{ formatPrice(item.subtotal) }}</span>
                            </div>
                            <p v-if="item.description" class="mt-1 text-xs text-[#4A5D4D]">{{ item.description }}</p>
                            <p v-if="item.allergy_info" class="mt-1 text-xs text-[#4A5D4D]">Alergi: {{ item.allergy_info }}</p>
                            <p v-if="item.consume_before" class="mt-0.5 text-xs text-[#4A5D4D]">Batas konsumsi: {{ item.consume_before }}</p>
                        </div>
                    </div>
                </div>

                <div
                    v-if="order.cancellation_reason"
                    class="mt-5 rounded-2xl border border-[#991B1B]/25 bg-[#FEE2E2] p-4 text-xs text-[#7F1D1D]"
                >
                    <strong>Catatan Pembatalan ({{ order.cancelled_at }} WIB):</strong> {{ order.cancellation_reason }}
                </div>
            </section>

            <!-- Kolom Aksi: Simulasi Pembayaran / Kode & QR Pengambilan -->
            <aside class="space-y-5 lg:col-span-5">
                <!-- Panel Simulasi Pembayaran -->
                <section v-if="order.can_pay" class="rounded-3xl border border-[#D6DFCE] bg-[#E5EEDC] p-6">
                    <h2 class="text-lg font-extrabold text-[#1B2E1E]">Simulasi Pembayaran Lokal (Demo)</h2>
                    <p class="mt-1.5 text-xs leading-relaxed text-[#4A5D4D]">
                        Integrasi payment gateway eksternal belum digunakan pada pengembangan lokal ini. Pilih metode simulasi untuk menguji alur pembayaran secara lokal.
                    </p>

                    <form class="mt-4 space-y-3" @submit.prevent="confirmPayment">
                        <fieldset class="space-y-2">
                            <legend class="text-xs font-bold text-[#1B2E1E]">Metode Simulasi</legend>
                            <label class="flex min-h-11 items-center gap-2.5 rounded-xl border border-[#D6DFCE] bg-[#FFFFFF] px-3.5 text-xs font-semibold text-[#1B2E1E]">
                                <input v-model="payForm.payment_method" type="radio" value="sim_qris" class="h-4 w-4 accent-[#1E4325]" />
                                <span>Simulasi QRIS Lokal</span>
                            </label>
                            <label class="flex min-h-11 items-center gap-2.5 rounded-xl border border-[#D6DFCE] bg-[#FFFFFF] px-3.5 text-xs font-semibold text-[#1B2E1E]">
                                <input v-model="payForm.payment_method" type="radio" value="sim_transfer" class="h-4 w-4 accent-[#1E4325]" />
                                <span>Simulasi Transfer Bank Lokal</span>
                            </label>
                            <label class="flex min-h-11 items-center gap-2.5 rounded-xl border border-[#D6DFCE] bg-[#FFFFFF] px-3.5 text-xs font-semibold text-[#1B2E1E]">
                                <input v-model="payForm.payment_method" type="radio" value="sim_ewallet" class="h-4 w-4 accent-[#1E4325]" />
                                <span>Simulasi E-Wallet Lokal</span>
                            </label>
                        </fieldset>

                        <button
                            type="submit"
                            :disabled="payForm.processing"
                            class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-[#1E4325] px-5 text-sm font-semibold text-white hover:bg-[#16331C] disabled:opacity-60"
                        >
                            {{ payForm.processing ? 'Memproses...' : 'Konfirmasi Simulasi Pembayaran' }}
                        </button>
                    </form>
                </section>

                <!-- Panel Kode & QR Pengambilan -->
                <section v-if="order.show_pickup_code" class="rounded-3xl border border-[#1E4325]/25 bg-[#FFFFFF] p-6 text-center">
                    <h2 class="text-lg font-extrabold text-[#1B2E1E]">Kode & QR Pengambilan</h2>
                    <p class="mt-1 text-xs text-[#4A5D4D]">
                        Tunjukkan kode atau QR ini kepada petugas mitra saat mengambil pesanan langsung di lokasi.
                    </p>

                    <div class="mt-4 flex justify-center">
                        <img
                            v-if="qrDataUrl"
                            :src="qrDataUrl"
                            alt="QR Code pengambilan pesanan"
                            width="176"
                            height="176"
                            class="rounded-2xl border border-[#D6DFCE] bg-[#FFFFFF] p-2"
                        />
                    </div>

                    <p class="mt-3 rounded-xl bg-[#E5EEDC] px-4 py-2.5 font-mono text-xl font-extrabold tracking-wider text-[#1E4325]">
                        {{ order.pickup_code }}
                    </p>
                    <p class="mt-2 text-xs text-[#4A5D4D]">
                        <template v-if="order.status === 'ready_for_pickup'">
                            Pesanan sudah berstatus <strong>Siap Diambil</strong>.
                        </template>
                        <template v-else>
                            Menunggu mitra menandai pesanan menjadi Siap Diambil sebelum validasi pengambilan.
                        </template>
                    </p>
                </section>

                <section v-if="order.status === 'completed'" class="rounded-3xl border border-[#4F7B2C]/35 bg-[#E5EEDC] p-6">
                    <h2 class="text-base font-extrabold text-[#1E4325]">Pesanan Telah Diambil (Selesai)</h2>
                    <p class="mt-1.5 text-xs leading-relaxed text-[#1B2E1E]">
                        Divalidasi pada {{ order.completed_at }} WIB. Pesanan ini sudah tercatat dalam aktivitas Food Rescue ReServe.
                    </p>
                </section>

                <!-- Pembatalan -->
                <section v-if="order.can_cancel" class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6">
                    <h2 class="text-sm font-bold text-[#1B2E1E]">Batalkan Pesanan</h2>
                    <p class="mt-1 text-xs text-[#4A5D4D]">
                        Pembatalan hanya dapat dilakukan sebelum mitra memproses pesanan. Stok akan otomatis dikembalikan.
                    </p>
                    <form class="mt-3 space-y-3" @submit.prevent="submitCancel">
                        <div>
                            <label for="cancel-reason" class="block text-xs font-bold text-[#1B2E1E]">Alasan Pembatalan</label>
                            <input
                                id="cancel-reason"
                                v-model="cancelForm.cancellation_reason"
                                type="text"
                                required
                                placeholder="Tuliskan alasan pembatalan"
                                class="mt-1 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3 py-2 text-xs text-[#1B2E1E]"
                            />
                            <p v-if="cancelForm.errors.cancellation_reason" class="mt-1 text-xs font-semibold text-[#991B1B]">
                                {{ cancelForm.errors.cancellation_reason }}
                            </p>
                        </div>
                        <button
                            type="submit"
                            :disabled="cancelForm.processing"
                            class="inline-flex min-h-11 w-full items-center justify-center rounded-xl border border-[#991B1B]/30 bg-[#FEE2E2] px-4 text-xs font-semibold text-[#7F1D1D] hover:bg-[#FECACA]"
                        >
                            {{ cancelForm.processing ? 'Membatalkan...' : 'Batalkan Pesanan' }}
                        </button>
                    </form>
                </section>
            </aside>
        </div>
    </AppLayout>
</template>
