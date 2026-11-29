<script setup>
import { ref, computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';

const props = defineProps({
    listing: {
        type: Object,
        required: true,
    },
});

const page = usePage();
const authUser = computed(() => page.props.auth?.user);
const quantity = ref(1);

const formatPrice = (amount) =>
    new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(amount);

const subtotal = computed(() => props.listing.price * quantity.value);
const canCheckout = computed(() => authUser.value?.role === 'customer' && route().has('customer.checkout.show'));
</script>

<template>
    <Head :title="listing.title" />

    <PublicLayout>
        <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
            <nav aria-label="Breadcrumb" class="mb-6 text-xs font-semibold text-[#4A5D4D]">
                <Link :href="route('home')" class="hover:text-[#1E4325] hover:underline">Beranda</Link>
                <span class="mx-2">/</span>
                <Link :href="route('catalog.index')" class="hover:text-[#1E4325] hover:underline">Katalog</Link>
                <span class="mx-2">/</span>
                <span class="text-[#1B2E1E]">{{ listing.title }}</span>
            </nav>

            <div class="grid gap-8 lg:grid-cols-12 lg:items-start">
                <div class="overflow-hidden rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] lg:col-span-6">
                    <img
                        :src="listing.image"
                        :alt="`${listing.title} dari ${listing.merchant_name}`"
                        width="720"
                        height="480"
                        fetchpriority="high"
                        class="aspect-[3/2] w-full object-cover"
                    />
                </div>

                <div class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6 sm:p-8 lg:col-span-6">
                    <div class="flex flex-wrap items-center gap-2">
                        <span
                            :class="[
                                'rounded-lg px-2.5 py-1 text-xs font-semibold',
                                listing.sales_model === 'surprise_bag'
                                    ? 'bg-[#1E4325] text-white'
                                    : 'border border-[#1E4325]/25 bg-[#E5EEDC] text-[#1E4325]',
                            ]"
                        >
                            {{ listing.sales_model_label }}
                        </span>
                        <span class="rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-2.5 py-1 text-xs font-semibold text-[#4A5D4D]">
                            {{ listing.category }}
                        </span>
                        <span
                            v-if="listing.is_demo"
                            class="rounded-lg border border-[#D6DFCE] bg-[#FFFFFF] px-2.5 py-1 text-xs font-semibold text-[#4A5D4D]"
                        >
                            Sampel
                        </span>
                    </div>

                    <h1 class="mt-3 text-2xl font-extrabold text-[#1B2E1E] sm:text-3xl">
                        {{ listing.title }}
                    </h1>
                    <p class="mt-1 text-sm font-semibold text-[#4A5D4D]">
                        {{ listing.merchant_name }} &middot; {{ listing.district }}
                    </p>

                    <div class="mt-5 flex flex-wrap items-baseline justify-between gap-2 border-y border-[#D6DFCE] py-4">
                        <span class="text-3xl font-extrabold text-[#1E4325]">
                            {{ formatPrice(listing.price) }}
                        </span>
                        <span class="text-sm font-bold text-[#1B2E1E]">
                            Tersisa {{ listing.stock }}
                        </span>
                    </div>

                    <p class="mt-4 text-sm leading-relaxed text-[#4A5D4D]">
                        {{ listing.description }}
                    </p>

                    <!-- Penjelasan Model Penjualan -->
                    <div class="mt-4 rounded-2xl border border-[#D6DFCE] bg-[#E5EEDC] px-4 py-3 text-xs leading-relaxed text-[#1B2E1E]">
                        <template v-if="listing.sales_model === 'surprise_bag'">
                            <strong>Ketentuan Surprise Bag:</strong> Isi spesifik paket tidak ditentukan di awal dan dikemas langsung oleh mitra berdasarkan stok surplus layak konsumsi yang tersedia.
                        </template>
                        <template v-else>
                            <strong>Ketentuan Individual Listing:</strong> Anda memesan menu satuan sesuai nama produk, harga, batas konsumsi, dan catatan alergi di bawah ini.
                        </template>
                    </div>

                    <dl class="mt-4 grid gap-3 rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-4 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="text-xs font-semibold text-[#4A5D4D]">Waktu Pengambilan</dt>
                            <dd class="mt-0.5 font-bold text-[#1B2E1E]">{{ listing.pickup_window }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-[#4A5D4D]">Batas Konsumsi</dt>
                            <dd class="mt-0.5 font-medium text-[#1B2E1E]">{{ listing.consume_before }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-xs font-semibold text-[#4A5D4D]">Lokasi Pengambilan Langsung</dt>
                            <dd class="mt-0.5 font-medium text-[#1B2E1E]">{{ listing.merchant_address }}, {{ listing.district }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-xs font-semibold text-[#4A5D4D]">Catatan Bahan & Alergi</dt>
                            <dd class="mt-0.5 text-[#1B2E1E]">{{ listing.allergy_note }}</dd>
                        </div>
                    </dl>

                    <!-- Aksi Pemesanan -->
                    <div class="mt-6 space-y-4">
                        <div v-if="listing.stock > 0" class="flex flex-wrap items-end gap-4">
                            <div>
                                <label for="detail-qty" class="block text-xs font-bold text-[#1B2E1E]">Jumlah Pesan</label>
                                <input
                                    id="detail-qty"
                                    v-model.number="quantity"
                                    type="number"
                                    min="1"
                                    :max="listing.stock"
                                    class="mt-1 min-h-11 w-24 rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3 py-2 text-sm font-bold text-[#1B2E1E]"
                                />
                            </div>
                            <div class="text-sm">
                                <span class="block text-xs text-[#4A5D4D]">Subtotal</span>
                                <span class="text-lg font-extrabold text-[#1E4325]">{{ formatPrice(subtotal) }}</span>
                            </div>
                        </div>

                        <div v-if="canCheckout">
                            <Link
                                :href="route('customer.checkout.show', { listing: listing.id, qty: quantity })"
                                class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-[#1E4325] px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#16331C]"
                            >
                                Lanjut ke Checkout
                            </Link>
                        </div>
                        <div v-else-if="!authUser">
                            <Link
                                :href="route('login')"
                                class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-[#1E4325] px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#16331C]"
                            >
                                Masuk sebagai Konsumen untuk Memesan
                            </Link>
                        </div>
                        <div
                            v-else
                            class="rounded-xl border border-[#D6DFCE] bg-[#E5EEDC] px-4 py-3 text-xs font-medium text-[#1B2E1E]"
                        >
                            Anda masuk sebagai <strong>{{ authUser.role_label }}</strong>. Pemesanan makanan surplus dilakukan melalui akun Konsumen.
                        </div>

                        <p v-if="listing.is_demo" class="text-xs text-[#4A5D4D]">
                            Penawaran bertanda Sampel merupakan katalog percontohan pada sistem ReServe.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
