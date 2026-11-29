<script setup>
import { ref } from 'vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import StatusBadge from '@/Components/StatusBadge.vue';

const props = defineProps({
    merchant: {
        type: Object,
        required: true,
    },
    listings: {
        type: Array,
        default: () => [],
    },
    categories: {
        type: Array,
        default: () => [],
    },
});

const editingId = ref(null);
const confirmingDeleteId = ref(null);

const form = useForm({
    food_category_id: props.categories[0]?.id || '',
    title: '',
    description: '',
    price: 20000,
    stock: 5,
    pickup_start: '18:00',
    pickup_end: '20:30',
    allergy_info: '',
    consume_before: '',
    image: null,
    is_active: true,
});

const startEdit = (item) => {
    editingId.value = item.id;
    form.food_category_id = item.food_category_id || (props.categories[0]?.id || '');
    form.title = item.title;
    form.description = item.description;
    form.price = item.price;
    form.stock = item.stock;
    form.pickup_start = item.pickup_start;
    form.pickup_end = item.pickup_end;
    form.allergy_info = item.allergy_info || '';
    form.consume_before = item.consume_before || '';
    form.image = null;
    form.is_active = item.is_active;
};

const resetForm = () => {
    editingId.value = null;
    form.reset();
    form.food_category_id = props.categories[0]?.id || '';
    form.price = 20000;
    form.stock = 5;
    form.pickup_start = '18:00';
    form.pickup_end = '20:30';
    form.is_active = true;
};

const submit = () => {
    if (editingId.value) {
        form.post(route('merchant.listings.update', editingId.value), {
            forceFormData: true,
            onSuccess: () => resetForm(),
        });
        return;
    }

    form.post(route('merchant.listings.store'), {
        forceFormData: true,
        onSuccess: () => resetForm(),
    });
};

const toggleStatus = (item) => {
    router.patch(route('merchant.listings.toggle', item.id), {}, { preserveScroll: true });
};

const deleteListing = (item) => {
    router.delete(route('merchant.listings.destroy', item.id), {
        preserveScroll: true,
        onFinish: () => {
            confirmingDeleteId.value = null;
        },
    });
};

const formatPrice = (amount) =>
    new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(amount);
</script>

<template>
    <Head title="Kelola Listing" />

    <AppLayout title="Manajemen Produk & Paket Surplus">
        <div class="space-y-6">
            <!-- Info Model Aktif -->
            <div class="rounded-2xl border border-[#D6DFCE] bg-[#E5EEDC] px-5 py-4 text-sm text-[#1B2E1E]">
                <p>
                    <strong>Model Penjualan Aktif: {{ merchant.active_sales_model_label }}.</strong>
                    Penambahan listing baru otomatis menggunakan model aktif ini.
                    <span v-if="merchant.pending_sales_model_label">
                        Pergantian ke <strong>{{ merchant.pending_sales_model_label }}</strong> dijadwalkan berlaku pada <strong>{{ merchant.pending_model_effective_date }}</strong>.
                    </span>
                </p>
            </div>

            <div class="grid gap-6 lg:grid-cols-12 lg:items-start">
                <!-- Form Tambah / Ubah Listing -->
                <section class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6 lg:col-span-5">
                    <div class="flex items-center justify-between gap-2">
                        <h1 class="text-lg font-extrabold text-[#1B2E1E]">
                            {{ editingId ? 'Ubah Listing' : `Tambah ${merchant.active_sales_model_label}` }}
                        </h1>
                        <button
                            v-if="editingId"
                            type="button"
                            class="inline-flex min-h-11 items-center rounded-xl border border-[#D6DFCE] px-3 text-xs font-semibold text-[#1B2E1E]"
                            @click="resetForm"
                        >
                            Batal Ubah
                        </button>
                    </div>

                    <form class="mt-4 space-y-3.5" @submit.prevent="submit">
                        <div>
                            <label for="ml-title" class="block text-xs font-bold text-[#1B2E1E]">Nama Paket / Produk</label>
                            <input
                                id="ml-title"
                                v-model="form.title"
                                type="text"
                                required
                                placeholder="Contoh: Paket Roti Sore atau Nasi Bakar"
                                class="mt-1 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3 py-2 text-sm text-[#1B2E1E]"
                            />
                            <p v-if="form.errors.title" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ form.errors.title }}</p>
                        </div>

                        <div>
                            <label for="ml-cat" class="block text-xs font-bold text-[#1B2E1E]">Kategori Makanan</label>
                            <select
                                id="ml-cat"
                                v-model="form.food_category_id"
                                required
                                class="mt-1 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3 py-2 text-sm text-[#1B2E1E]"
                            >
                                <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                            </select>
                            <p v-if="form.errors.food_category_id" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ form.errors.food_category_id }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="ml-price" class="block text-xs font-bold text-[#1B2E1E]">Harga (Rp)</label>
                                <input
                                    id="ml-price"
                                    v-model.number="form.price"
                                    type="number"
                                    min="1000"
                                    step="500"
                                    required
                                    class="mt-1 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3 py-2 text-sm text-[#1B2E1E]"
                                />
                                <p v-if="form.errors.price" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ form.errors.price }}</p>
                            </div>
                            <div>
                                <label for="ml-stock" class="block text-xs font-bold text-[#1B2E1E]">Stok Tersedia</label>
                                <input
                                    id="ml-stock"
                                    v-model.number="form.stock"
                                    type="number"
                                    min="0"
                                    required
                                    class="mt-1 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3 py-2 text-sm text-[#1B2E1E]"
                                />
                                <p v-if="form.errors.stock" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ form.errors.stock }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="ml-start" class="block text-xs font-bold text-[#1B2E1E]">Mulai Ambil (WIB)</label>
                                <input
                                    id="ml-start"
                                    v-model="form.pickup_start"
                                    type="time"
                                    required
                                    class="mt-1 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3 py-2 text-sm text-[#1B2E1E]"
                                />
                            </div>
                            <div>
                                <label for="ml-end" class="block text-xs font-bold text-[#1B2E1E]">Batas Ambil (WIB)</label>
                                <input
                                    id="ml-end"
                                    v-model="form.pickup_end"
                                    type="time"
                                    required
                                    class="mt-1 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3 py-2 text-sm text-[#1B2E1E]"
                                />
                                <p v-if="form.errors.pickup_end" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ form.errors.pickup_end }}</p>
                            </div>
                        </div>

                        <div>
                            <label for="ml-desc" class="block text-xs font-bold text-[#1B2E1E]">Deskripsi</label>
                            <textarea
                                id="ml-desc"
                                v-model="form.description"
                                rows="3"
                                required
                                placeholder="Informasi singkat mengenai paket atau makanan satuan"
                                class="mt-1 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3 py-2 text-sm text-[#1B2E1E]"
                            ></textarea>
                            <p v-if="form.errors.description" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ form.errors.description }}</p>
                        </div>

                        <div>
                            <label for="ml-allergy" class="block text-xs font-bold text-[#1B2E1E]">Informasi Alergi (Opsional)</label>
                            <input
                                id="ml-allergy"
                                v-model="form.allergy_info"
                                type="text"
                                placeholder="Contoh: Mengandung gluten, kacang, atau produk susu"
                                class="mt-1 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3 py-2 text-sm text-[#1B2E1E]"
                            />
                        </div>

                        <div>
                            <label for="ml-consume" class="block text-xs font-bold text-[#1B2E1E]">Batas Konsumsi Disarankan (Opsional)</label>
                            <input
                                id="ml-consume"
                                v-model="form.consume_before"
                                type="text"
                                placeholder="Contoh: Hari yang sama, pukul 22.00 WIB"
                                class="mt-1 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3 py-2 text-sm text-[#1B2E1E]"
                            />
                        </div>

                        <div>
                            <label for="ml-image" class="block text-xs font-bold text-[#1B2E1E]">Foto Makanan (Opsional, JPG/PNG/WEBP maks 2 MB)</label>
                            <input
                                id="ml-image"
                                type="file"
                                accept="image/*"
                                class="mt-1 block min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3 py-2 text-xs text-[#1B2E1E]"
                                @change="form.image = $event.target.files[0]"
                            />
                            <p v-if="form.errors.image" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ form.errors.image }}</p>
                        </div>

                        <label class="inline-flex min-h-11 items-center gap-2.5 text-sm font-semibold text-[#1B2E1E]">
                            <input v-model="form.is_active" type="checkbox" class="h-4 w-4 accent-[#1E4325]" />
                            <span>Tampilkan di katalog (aktif)</span>
                        </label>
                        <p v-if="form.errors.is_active" class="text-xs font-semibold text-[#991B1B]">{{ form.errors.is_active }}</p>

                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-[#1E4325] px-5 text-sm font-semibold text-white hover:bg-[#16331C] disabled:opacity-60"
                        >
                            {{ form.processing ? 'Menyimpan...' : (editingId ? 'Simpan Perubahan' : 'Tambahkan Listing') }}
                        </button>
                    </form>
                </section>

                <!-- Daftar Listing Mitra -->
                <section class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6 lg:col-span-7">
                    <h2 class="text-lg font-extrabold text-[#1B2E1E]">Daftar Penawaran Anda ({{ listings.length }})</h2>

                    <div v-if="listings.length === 0" class="mt-5 rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-8 text-center">
                        <p class="text-sm font-bold text-[#1B2E1E]">Belum ada listing makanan</p>
                        <p class="mt-1 text-xs text-[#4A5D4D]">Tambahkan paket Surprise Bag atau Individual Listing pertama Anda melalui formulir di samping.</p>
                    </div>

                    <div v-else class="mt-4 space-y-4">
                        <article
                            v-for="item in listings"
                            :key="item.id"
                            class="flex flex-col gap-4 rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-4 sm:flex-row"
                        >
                            <img
                                :src="item.image_url"
                                :alt="item.title"
                                width="120"
                                height="80"
                                class="aspect-[3/2] w-full shrink-0 rounded-xl border border-[#D6DFCE] object-cover sm:w-32"
                            />
                            <div class="flex min-w-0 flex-1 flex-col justify-between">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="rounded-lg bg-[#FFFFFF] px-2 py-0.5 text-xs font-bold text-[#1E4325]">
                                            {{ item.sales_model_label }}
                                        </span>
                                        <StatusBadge
                                            :status="item.is_active ? 'active' : 'inactive'"
                                            :label="item.is_active ? 'Aktif' : 'Nonaktif'"
                                        />
                                        <span
                                            v-if="!item.matches_active_model"
                                            class="rounded-lg bg-[#FEF3C7] px-2 py-0.5 text-[11px] font-semibold text-[#78350F]"
                                        >
                                            Model Lama (Terkunci)
                                        </span>
                                    </div>
                                    <h3 class="mt-1.5 text-base font-bold text-[#1B2E1E]">{{ item.title }}</h3>
                                    <p class="mt-0.5 text-xs text-[#4A5D4D]">
                                        {{ item.category_name }} &middot; {{ formatPrice(item.price) }} &middot; Stok: {{ item.stock }} &middot; {{ item.pickup_start }} - {{ item.pickup_end }} WIB
                                    </p>
                                </div>

                                <div class="mt-3 flex flex-wrap gap-2">
                                    <button
                                        type="button"
                                        class="inline-flex min-h-11 items-center rounded-xl border border-[#D6DFCE] bg-[#FFFFFF] px-3.5 text-xs font-semibold text-[#1B2E1E] hover:bg-[#E5EEDC]"
                                        @click="startEdit(item)"
                                    >
                                        Ubah
                                    </button>
                                    <button
                                        type="button"
                                        class="inline-flex min-h-11 items-center rounded-xl border border-[#D6DFCE] bg-[#FFFFFF] px-3.5 text-xs font-semibold text-[#1E4325] hover:bg-[#E5EEDC]"
                                        @click="toggleStatus(item)"
                                    >
                                        {{ item.is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                    <template v-if="confirmingDeleteId === item.id">
                                        <button
                                            type="button"
                                            class="inline-flex min-h-11 items-center rounded-xl bg-[#991B1B] px-3.5 text-xs font-semibold text-white"
                                            @click="deleteListing(item)"
                                        >
                                            Konfirmasi Hapus
                                        </button>
                                        <button
                                            type="button"
                                            class="inline-flex min-h-11 items-center rounded-xl border border-[#D6DFCE] bg-[#FFFFFF] px-3 text-xs font-semibold text-[#1B2E1E]"
                                            @click="confirmingDeleteId = null"
                                        >
                                            Batal
                                        </button>
                                    </template>
                                    <button
                                        v-else
                                        type="button"
                                        class="inline-flex min-h-11 items-center rounded-xl border border-[#991B1B]/30 bg-[#FFFFFF] px-3.5 text-xs font-semibold text-[#7F1D1D] hover:bg-[#FEE2E2]"
                                        @click="confirmingDeleteId = item.id"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        </article>
                    </div>
                </section>
            </div>
        </div>
    </AppLayout>
</template>
