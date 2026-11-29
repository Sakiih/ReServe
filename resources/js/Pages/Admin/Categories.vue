<script setup>
import { ref } from 'vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import StatusBadge from '@/Components/StatusBadge.vue';

defineProps({
    categories: {
        type: Array,
        default: () => [],
    },
});

const editingId = ref(null);

const form = useForm({
    name: '',
    description: '',
});

const startEdit = (cat) => {
    editingId.value = cat.id;
    form.name = cat.name;
    form.description = cat.description || '';
};

const resetForm = () => {
    editingId.value = null;
    form.reset();
};

const submit = () => {
    if (editingId.value) {
        form.patch(route('admin.categories.update', editingId.value), {
            onSuccess: () => resetForm(),
        });
        return;
    }

    form.post(route('admin.categories.store'), {
        onSuccess: () => resetForm(),
    });
};

const toggleStatus = (cat) => {
    router.patch(route('admin.categories.toggle', cat.id), {}, { preserveScroll: true });
};
</script>

<template>
    <Head title="Kategori Makanan" />

    <AppLayout title="Kelola Kategori Makanan">
        <div class="grid gap-6 lg:grid-cols-12 lg:items-start">
            <section class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6 lg:col-span-5">
                <div class="flex items-center justify-between gap-2">
                    <h1 class="text-lg font-extrabold text-[#1B2E1E]">
                        {{ editingId ? 'Ubah Kategori' : 'Tambah Kategori Baru' }}
                    </h1>
                    <button
                        v-if="editingId"
                        type="button"
                        class="inline-flex min-h-11 items-center rounded-xl border border-[#D6DFCE] px-3 text-xs font-semibold text-[#1B2E1E]"
                        @click="resetForm"
                    >
                        Batal
                    </button>
                </div>

                <form class="mt-4 space-y-4" @submit.prevent="submit">
                    <div>
                        <label for="cat-name" class="block text-xs font-bold text-[#1B2E1E]">Nama Kategori</label>
                        <input
                            id="cat-name"
                            v-model="form.name"
                            type="text"
                            required
                            placeholder="Contoh: Camilan Tradisional"
                            class="mt-1.5 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                        />
                        <p v-if="form.errors.name" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ form.errors.name }}</p>
                    </div>

                    <div>
                        <label for="cat-desc" class="block text-xs font-bold text-[#1B2E1E]">Keterangan Singkat (Opsional)</label>
                        <textarea
                            id="cat-desc"
                            v-model="form.description"
                            rows="3"
                            placeholder="Penjelasan jenis makanan dalam kategori ini"
                            class="mt-1.5 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                        ></textarea>
                    </div>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-[#1E4325] px-5 text-sm font-semibold text-white hover:bg-[#16331C] disabled:opacity-60"
                    >
                        {{ form.processing ? 'Menyimpan...' : (editingId ? 'Simpan Perubahan' : 'Tambahkan Kategori') }}
                    </button>
                </form>
            </section>

            <section class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6 lg:col-span-7">
                <h2 class="text-lg font-extrabold text-[#1B2E1E]">Daftar Kategori ({{ categories.length }})</h2>

                <div v-if="categories.length === 0" class="mt-5 rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-8 text-center">
                    <p class="text-sm font-bold text-[#1B2E1E]">Belum ada kategori makanan</p>
                </div>

                <div v-else class="mt-4 space-y-3">
                    <div
                        v-for="cat in categories"
                        :key="cat.id"
                        class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-4"
                    >
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-sm font-bold text-[#1B2E1E]">{{ cat.name }}</span>
                                <StatusBadge
                                    :status="cat.is_active ? 'active' : 'inactive'"
                                    :label="cat.is_active ? 'Aktif' : 'Nonaktif'"
                                />
                            </div>
                            <p v-if="cat.description" class="mt-1 text-xs text-[#4A5D4D]">{{ cat.description }}</p>
                            <p class="mt-1 text-xs font-semibold text-[#1E4325]">Dipakai oleh {{ cat.listings_count }} listing</p>
                        </div>

                        <div class="flex shrink-0 gap-2">
                            <button
                                type="button"
                                class="inline-flex min-h-11 items-center rounded-xl border border-[#D6DFCE] bg-[#FFFFFF] px-3.5 text-xs font-semibold text-[#1B2E1E] hover:bg-[#E5EEDC]"
                                @click="startEdit(cat)"
                            >
                                Ubah
                            </button>
                            <button
                                type="button"
                                class="inline-flex min-h-11 items-center rounded-xl border border-[#D6DFCE] bg-[#FFFFFF] px-3.5 text-xs font-semibold text-[#1E4325] hover:bg-[#E5EEDC]"
                                @click="toggleStatus(cat)"
                            >
                                {{ cat.is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </AppLayout>
</template>
