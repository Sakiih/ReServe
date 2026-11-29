<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({
    recentLogs: {
        type: Array,
        default: () => [],
    },
    stats: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Head title="Dashboard Super Admin" />

    <AppLayout title="Tata Kelola Super Admin">
        <div class="grid gap-6 lg:grid-cols-12">
            <!-- Fokus Super Admin: Audit Log Sensitif -->
            <section class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6 lg:col-span-8">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h1 class="text-xl font-extrabold text-[#1B2E1E]">Catatan Audit Aktivitas Terbaru</h1>
                        <p class="mt-1 text-sm text-[#4A5D4D]">
                            Pengawasan tindakan sensitif Admin dan Super Admin pada sistem ReServe.
                        </p>
                    </div>
                    <Link
                        v-if="route().has('super-admin.audit-logs.index')"
                        :href="route('super-admin.audit-logs.index')"
                        class="inline-flex min-h-11 items-center rounded-xl bg-[#1E4325] px-4 py-2 text-sm font-semibold text-white hover:bg-[#16331C]"
                    >
                        Buka Semua Audit Log
                    </Link>
                </div>

                <div v-if="recentLogs.length === 0" class="mt-5 rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-6 text-center">
                    <p class="text-sm font-bold text-[#1B2E1E]">Belum ada catatan audit tercatat</p>
                    <p class="mt-1 text-xs text-[#4A5D4D]">Setiap perubahan status mitra, pengelolaan Admin, atau pengaturan sistem akan tercatat otomatis di sini.</p>
                </div>

                <div v-else class="mt-5 space-y-2.5">
                    <div
                        v-for="log in recentLogs"
                        :key="log.id"
                        class="rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-4"
                    >
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="rounded-lg bg-[#FFFFFF] px-2 py-0.5 text-xs font-bold text-[#1E4325]">{{ log.action }}</span>
                            <span class="text-xs text-[#4A5D4D]">{{ log.created_at }} WIB</span>
                        </div>
                        <p class="mt-2 text-sm font-semibold text-[#1B2E1E]">{{ log.summary }}</p>
                        <p class="mt-1 text-xs text-[#4A5D4D]">Pelaku: {{ log.actor_name }} ({{ log.actor_role }})</p>
                    </div>
                </div>
            </section>

            <!-- Ringkasan Tata Kelola -->
            <aside class="space-y-4 lg:col-span-4">
                <div class="rounded-3xl border border-[#D6DFCE] bg-[#E5EEDC] p-6">
                    <h2 class="text-base font-extrabold text-[#1E4325]">Ringkasan Sistem</h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div class="flex items-center justify-between border-b border-[#1E4325]/15 pb-2">
                            <dt class="text-[#1B2E1E]">Total Akun Terdaftar</dt>
                            <dd class="font-extrabold text-[#1E4325]">{{ stats.total_users }}</dd>
                        </div>
                        <div class="flex items-center justify-between border-b border-[#1E4325]/15 pb-2">
                            <dt class="text-[#1B2E1E]">Akun Admin</dt>
                            <dd class="font-extrabold text-[#1E4325]">{{ stats.admin_count }}</dd>
                        </div>
                        <div class="flex items-center justify-between border-b border-[#1E4325]/15 pb-2">
                            <dt class="text-[#1B2E1E]">Mitra Terverifikasi</dt>
                            <dd class="font-extrabold text-[#1E4325]">{{ stats.verified_merchants }}</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-[#1B2E1E]">Pesanan Selesai</dt>
                            <dd class="font-extrabold text-[#1E4325]">{{ stats.completed_orders }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6">
                    <h2 class="text-sm font-bold text-[#1B2E1E]">Prinsip Least Privilege</h2>
                    <p class="mt-2 text-xs leading-relaxed text-[#4A5D4D]">
                        Super Admin mengelola akun Admin, konfigurasi kebijakan sistem, dan meninjau audit log tanpa mencampuri tugas harian kecuali diperlukan.
                    </p>
                </div>
            </aside>
        </div>
    </AppLayout>
</template>
