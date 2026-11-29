<script setup>
import { reactive } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    logs: {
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
        route('super-admin.audit-logs.index'),
        {
            role: form.role !== 'all' ? form.role : undefined,
            q: form.q || undefined,
        },
        { preserveState: true, replace: true }
    );
};
</script>

<template>
    <Head title="Audit Log" />

    <AppLayout title="Audit Log Aktivitas Internal">
        <section class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6">
            <h1 class="text-xl font-extrabold text-[#1B2E1E]">Jejak Audit Admin & Super Admin</h1>
            <p class="mt-1 text-sm text-[#4A5D4D]">
                Menampilkan catatan aktivitas sensitif beserta pelaku, waktu (WIB), dan ringkasan perubahan.
            </p>

            <form class="mt-5 grid gap-3 sm:grid-cols-12 sm:items-end" @submit.prevent="applyFilter">
                <div class="sm:col-span-6">
                    <label for="audit-q" class="block text-xs font-bold text-[#1B2E1E]">Cari aksi atau ringkasan</label>
                    <input
                        id="audit-q"
                        v-model="form.q"
                        type="search"
                        placeholder="Contoh: merchant_application atau admin"
                        class="mt-1 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                    />
                </div>
                <div class="sm:col-span-4">
                    <label for="audit-role" class="block text-xs font-bold text-[#1B2E1E]">Peran Pelaku</label>
                    <select
                        id="audit-role"
                        v-model="form.role"
                        class="mt-1 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                        @change="applyFilter"
                    >
                        <option value="all">Semua Peran</option>
                        <option value="admin">Admin</option>
                        <option value="super_admin">Super Admin</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <button
                        type="submit"
                        class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-[#1E4325] px-4 text-sm font-semibold text-white hover:bg-[#16331C]"
                    >
                        Filter
                    </button>
                </div>
            </form>

            <div v-if="logs.length === 0" class="mt-6 rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-8 text-center">
                <p class="text-sm font-bold text-[#1B2E1E]">Belum ada catatan audit pada filter ini</p>
            </div>

            <div v-else class="mt-6 space-y-2.5">
                <article
                    v-for="log in logs"
                    :key="log.id"
                    class="rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-4"
                >
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="rounded-lg bg-[#FFFFFF] px-2.5 py-1 text-xs font-bold text-[#1E4325]">{{ log.action }}</span>
                        <span class="text-xs text-[#4A5D4D]">{{ log.created_at }} WIB</span>
                    </div>
                    <p class="mt-2 text-sm font-semibold text-[#1B2E1E]">{{ log.summary }}</p>
                    <p class="mt-1 text-xs text-[#4A5D4D]">
                        Pelaku: {{ log.actor_name }} ({{ log.actor_email }}) &middot; Peran: {{ log.actor_role }} &middot; IP: {{ log.ip_address || '-' }}
                    </p>
                </article>
            </div>
        </section>
    </AppLayout>
</template>
