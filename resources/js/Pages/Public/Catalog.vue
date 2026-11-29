<script setup>
import { ref, reactive, computed } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import ListingCard from '@/Components/ListingCard.vue';

const props = defineProps({
    listings: {
        type: Array,
        default: () => [],
    },
    categories: {
        type: Array,
        default: () => [],
    },
    filters: {
        type: Object,
        default: () => ({
            q: '',
            model: 'all',
            category: 'all',
        }),
    },
});

const form = reactive({
    q: props.filters.q || '',
    model: props.filters.model || 'all',
    category: props.filters.category || 'all',
});

const isFiltering = ref(false);
const filterError = ref('');
const hasSampleListings = computed(() => props.listings.some((item) => item.is_demo));

const modelOptions = [
    { value: 'all', label: 'Semua Model' },
    { value: 'surprise_bag', label: 'Surprise Bag' },
    { value: 'individual_listing', label: 'Individual Listing' },
];

const applyFilters = () => {
    filterError.value = '';
    isFiltering.value = true;

    router.get(
        route('catalog.index'),
        {
            q: form.q || undefined,
            model: form.model !== 'all' ? form.model : undefined,
            category: form.category !== 'all' ? form.category : undefined,
        },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
            onFinish: () => {
                isFiltering.value = false;
            },
            onError: () => {
                filterError.value = 'Gagal memuat filter katalog. Silakan muat ulang halaman dan coba lagi.';
            },
        }
    );
};

const selectModel = (modelValue) => {
    form.model = modelValue;
    applyFilters();
};

const resetFilters = () => {
    form.q = '';
    form.model = 'all';
    form.category = 'all';
    applyFilters();
};
</script>

<template>
    <Head title="Katalog Makanan" />

    <PublicLayout>
        <section class="mx-auto max-w-6xl px-4 pt-10 pb-8 sm:px-6">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight text-[#1B2E1E] sm:text-4xl">
                    Katalog Makanan Surplus
                </h1>
                <p class="mt-2 max-w-2xl text-base text-[#4A5D4D]">
                    Jelajahi penawaran Surprise Bag dan Individual Listing yang masih tersedia hari ini untuk diambil langsung di lokasi mitra.
                </p>
            </div>

            <!-- Filter Bar -->
            <form
                class="mt-6 rounded-2xl border border-[#D6DFCE] bg-[#FFFFFF] p-5"
                @submit.prevent="applyFilters"
            >
                <div class="grid gap-4 md:grid-cols-12 md:items-end">
                    <div class="md:col-span-5">
                        <label for="catalog-search" class="block text-xs font-bold text-[#1B2E1E]">
                            Cari makanan atau nama mitra
                        </label>
                        <input
                            id="catalog-search"
                            v-model="form.q"
                            type="search"
                            placeholder="Cari roti, nasi ayam, croissant, atau area..."
                            class="mt-1.5 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E] placeholder:text-[#4A5D4D]"
                        />
                    </div>

                    <div class="md:col-span-4">
                        <label for="catalog-category" class="block text-xs font-bold text-[#1B2E1E]">
                            Kategori makanan
                        </label>
                        <select
                            id="catalog-category"
                            v-model="form.category"
                            class="mt-1.5 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                            @change="applyFilters"
                        >
                            <option value="all">Semua Kategori</option>
                            <option v-for="cat in categories" :key="cat.slug" :value="cat.slug">
                                {{ cat.name }}
                            </option>
                        </select>
                    </div>

                    <div class="flex flex-wrap gap-2.5 md:col-span-3 md:justify-end">
                        <button
                            type="submit"
                            :disabled="isFiltering"
                            class="inline-flex min-h-11 flex-1 items-center justify-center rounded-xl bg-[#1E4325] px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#16331C] disabled:opacity-60 md:flex-none"
                        >
                            {{ isFiltering ? 'Memfilter...' : 'Terapkan' }}
                        </button>
                        <button
                            type="button"
                            :disabled="isFiltering"
                            class="inline-flex min-h-11 items-center justify-center rounded-xl border border-[#D6DFCE] bg-[#F7F5EE] px-4 py-2.5 text-sm font-semibold text-[#1B2E1E] transition-colors hover:bg-[#E5EEDC] disabled:opacity-60"
                            @click="resetFilters"
                        >
                            Reset Filter
                        </button>
                    </div>
                </div>

                <!-- Model Penjualan Filter Tabs -->
                <div class="mt-4 border-t border-[#D6DFCE] pt-4">
                    <span class="block text-xs font-bold text-[#4A5D4D]">Model Penjualan</span>
                    <div class="mt-2 flex flex-wrap gap-2" role="group" aria-label="Filter model penjualan">
                        <button
                            v-for="opt in modelOptions"
                            :key="opt.value"
                            type="button"
                            :aria-pressed="form.model === opt.value ? 'true' : 'false'"
                            :class="[
                                'inline-flex min-h-11 items-center rounded-xl px-4 py-2 text-sm font-semibold transition-colors',
                                form.model === opt.value
                                    ? 'bg-[#1E4325] text-white'
                                    : 'border border-[#D6DFCE] bg-[#F7F5EE] text-[#1B2E1E] hover:bg-[#E5EEDC]',
                            ]"
                            @click="selectModel(opt.value)"
                        >
                            {{ opt.label }}
                        </button>
                    </div>
                </div>
            </form>

            <!-- Error state -->
            <div
                v-if="filterError"
                role="alert"
                class="mt-6 rounded-2xl border border-[#8A2E2E]/30 bg-[#FFF5F5] p-4 text-sm text-[#7A1F1F]"
            >
                {{ filterError }}
            </div>

            <!-- Loading state -->
            <div
                v-if="isFiltering"
                aria-live="polite"
                class="mt-8 rounded-2xl border border-[#D6DFCE] bg-[#FFFFFF] p-8 text-center text-sm font-medium text-[#4A5D4D]"
            >
                Memuat daftar makanan surplus sesuai filter yang dipilih...
            </div>

            <!-- Empty state -->
            <div
                v-else-if="listings.length === 0"
                class="mt-8 rounded-2xl border border-[#D6DFCE] bg-[#FFFFFF] p-10 text-center"
            >
                <h2 class="text-lg font-bold text-[#1B2E1E]">
                    Belum ada penawaran yang cocok dengan filter ini
                </h2>
                <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-[#4A5D4D]">
                    Kata kunci atau kombinasi kategori dan model penjualan yang dipilih belum memiliki stok tersedia saat ini. Ubah kata kunci atau kembalikan semua filter.
                </p>
                <button
                    type="button"
                    class="mt-5 inline-flex min-h-11 items-center justify-center rounded-xl bg-[#1E4325] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#16331C]"
                    @click="resetFilters"
                >
                    Reset Filter
                </button>
            </div>

            <!-- Results Grid -->
            <div v-else class="mt-8">
                <p class="mb-4 text-sm font-medium text-[#4A5D4D]">
                    Menampilkan {{ listings.length }} penawaran tersedia
                </p>
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <ListingCard
                        v-for="item in listings"
                        :key="item.id"
                        :listing="item"
                    />
                </div>
                <p v-if="hasSampleListings" class="mt-5 text-xs text-[#4A5D4D]">
                    Catatan: Penawaran bertanda <strong>Sampel</strong> merupakan katalog percontohan.
                </p>
            </div>
        </section>
    </PublicLayout>
</template>
