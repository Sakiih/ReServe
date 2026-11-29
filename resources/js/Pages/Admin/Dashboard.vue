<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import StatusBadge from '@/Components/StatusBadge.vue';

defineProps({
    pendingApplications: {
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
    <Head title="Dashboard Admin" />

    <AppLayout title="Operasional Admin ReServe">
        <div class="grid gap-6 lg:grid-cols-12">
            <!-- Antrean Verifikasi Mitra -->
            <section class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6 lg:col-span-8">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h1 class="text-xl font-extrabold text-[#1B2E1E]">Antrean Verifikasi Calon Mitra</h1>
                        <p class="mt-1 text-sm text-[#4A5D4D]">
                            Pengajuan baru, jadwal survei, dan pengajuan yang perlu perbaikan data.
                        </p>
                    </div>
                    <Link
                        v-if="route().has('admin.applications.index')"
                        :href="route('admin.applications.index')"
                        class="inline-flex min-h-11 items-center rounded-xl bg-[#1E4325] px-4 py-2 text-sm font-semibold text-white hover:bg-[#16331C]"
                    >
                        Tinjau Semua Pengajuan
                    </Link>
                </div>

                <div v-if="pendingApplications.length === 0" class="mt-5 rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-6 text-center">
                    <p class="text-sm font-bold text-[#1B2E1E]">Semua pengajuan mitra sudah ditindaklanjuti</p>
                    <p class="mt-1 text-xs text-[#4A5D4D]">Belum ada antrean baru yang menunggu pemeriksaan atau survei.</p>
                </div>

                <div v-else class="mt-5 space-y-3">
                    <div
                        v-for="app in pendingApplications"
                        :key="app.id"
                        class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-4"
                    >
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-sm font-bold text-[#1B2E1E]">{{ app.business_name }}</span>
                                <StatusBadge :status="app.status" :label="app.status_label" />
                            </div>
                            <p class="mt-1 text-xs text-[#4A5D4D]">
                                Pemilik: {{ app.owner_name }} &middot; {{ app.district }} &middot; Masuk: {{ app.created_at }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Ringkasan Data Nyata Operasional -->
            <aside class="rounded-3xl border border-[#D6DFCE] bg-[#E5EEDC] p-6 lg:col-span-4">
                <h2 class="text-base font-extrabold text-[#1E4325]">Ringkasan Operasional (Database Lokal)</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex items-center justify-between border-b border-[#1E4325]/15 pb-2">
                        <dt class="text-[#1B2E1E]">Menunggu Verifikasi</dt>
                        <dd class="font-extrabold text-[#1E4325]">{{ stats.pending_applications }}</dd>
                    </div>
                    <div class="flex items-center justify-between border-b border-[#1E4325]/15 pb-2">
                        <dt class="text-[#1B2E1E]">Dalam Proses Survei</dt>
                        <dd class="font-extrabold text-[#1E4325]">{{ stats.in_survey_applications }}</dd>
                    </div>
                    <div class="flex items-center justify-between border-b border-[#1E4325]/15 pb-2">
                        <dt class="text-[#1B2E1E]">Mitra Terverifikasi</dt>
                        <dd class="font-extrabold text-[#1E4325]">{{ stats.verified_merchants }}</dd>
                    </div>
                    <div class="flex items-center justify-between border-b border-[#1E4325]/15 pb-2">
                        <dt class="text-[#1B2E1E]">Akun Aktif</dt>
                        <dd class="font-extrabold text-[#1E4325]">{{ stats.active_users }}</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-[#1B2E1E]">Pesanan Selesai</dt>
                        <dd class="font-extrabold text-[#1E4325]">{{ stats.completed_orders }}</dd>
                    </div>
                </dl>
            </aside>
        </div>
    </AppLayout>
</template>
