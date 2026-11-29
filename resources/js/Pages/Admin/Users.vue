<script setup>
import { reactive } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import StatusBadge from '@/Components/StatusBadge.vue';

const props = defineProps({
    users: {
        type: Array,
        default: () => [],
    },
    filters: {
        type: Object,
        default: () => ({ role: 'all', q: '' }),
    },
});

const form = reactive({
    role: props.filters.role || 'all',
    q: props.filters.q || '',
});

const applyFilter = () => {
    router.get(
        route('admin.users.index'),
        {
            role: form.role !== 'all' ? form.role : undefined,
            q: form.q || undefined,
        },
        { preserveState: true, replace: true }
    );
};

const toggleUserStatus = (user) => {
    router.patch(route('admin.users.toggle', user.id), {}, { preserveScroll: true });
};
</script>

<template>
    <Head title="Pengguna & Mitra" />

    <AppLayout title="Kelola Pengguna & Mitra">
        <section class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6">
            <h1 class="text-xl font-extrabold text-[#1B2E1E]">Akun Konsumen dan Mitra</h1>
            <p class="mt-1 text-sm text-[#4A5D4D]">
                Admin dapat memantau serta mengaktifkan/menonaktifkan akun Konsumen dan Mitra. Akun internal Admin/Super Admin dikelola khusus oleh Super Admin.
            </p>

            <form class="mt-5 grid gap-3 sm:grid-cols-12 sm:items-end" @submit.prevent="applyFilter">
                <div class="sm:col-span-6">
                    <label for="user-q" class="block text-xs font-bold text-[#1B2E1E]">Cari nama atau email</label>
                    <input
                        id="user-q"
                        v-model="form.q"
                        type="search"
                        placeholder="Ketik nama atau alamat email"
                        class="mt-1 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                    />
                </div>
                <div class="sm:col-span-4">
                    <label for="user-role" class="block text-xs font-bold text-[#1B2E1E]">Peran Akun</label>
                    <select
                        id="user-role"
                        v-model="form.role"
                        class="mt-1 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                        @change="applyFilter"
                    >
                        <option value="all">Semua (Konsumen & Mitra)</option>
                        <option value="customer">Konsumen</option>
                        <option value="merchant">Mitra</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <button
                        type="submit"
                        class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-[#1E4325] px-4 text-sm font-semibold text-white hover:bg-[#16331C]"
                    >
                        Cari
                    </button>
                </div>
            </form>

            <div v-if="users.length === 0" class="mt-6 rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-8 text-center">
                <p class="text-sm font-bold text-[#1B2E1E]">Tidak ada akun yang cocok dengan filter ini</p>
            </div>

            <div v-else class="mt-6 space-y-3">
                <div
                    v-for="u in users"
                    :key="u.id"
                    class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-4"
                >
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-sm font-bold text-[#1B2E1E]">{{ u.name }}</span>
                            <span class="rounded-lg bg-[#FFFFFF] px-2 py-0.5 text-xs font-semibold text-[#1E4325]">{{ u.role_label }}</span>
                            <StatusBadge :status="u.is_active ? 'active' : 'inactive'" :label="u.is_active ? 'Aktif' : 'Nonaktif'" />
                        </div>
                        <p class="mt-1 text-xs text-[#4A5D4D]">
                            {{ u.email }} &middot; {{ u.phone || 'Tanpa nomor telepon' }} &middot; Bergabung: {{ u.created_at }}
                        </p>
                        <p v-if="u.merchant_business" class="mt-1 text-xs font-semibold text-[#1E4325]">
                            Usaha: {{ u.merchant_business }} (Model: {{ u.merchant_model }})
                        </p>
                    </div>

                    <button
                        type="button"
                        class="inline-flex min-h-11 items-center rounded-xl border border-[#D6DFCE] bg-[#FFFFFF] px-4 text-xs font-semibold text-[#1B2E1E] hover:bg-[#E5EEDC]"
                        @click="toggleUserStatus(u)"
                    >
                        {{ u.is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
                    </button>
                </div>
            </div>
        </section>
    </AppLayout>
</template>
