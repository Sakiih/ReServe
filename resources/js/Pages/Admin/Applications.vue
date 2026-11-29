<script setup>
import { reactive } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import StatusBadge from '@/Components/StatusBadge.vue';

const props = defineProps({
    applications: {
        type: Array,
        default: () => [],
    },
    statusFilter: {
        type: String,
        default: 'all',
    },
    statusOptions: {
        type: Array,
        default: () => [],
    },
});

const reviewState = reactive({});

const getFormState = (app) => {
    if (!reviewState[app.id]) {
        reviewState[app.id] = {
            status: app.status === 'pending_verification' ? 'in_survey' : app.status,
            survey_scheduled_at: app.survey_scheduled_at || '',
            survey_notes: app.survey_notes || '',
            review_notes: app.review_notes || '',
            processing: false,
            error: '',
        };
    }

    return reviewState[app.id];
};

const filterByStatus = (status) => {
    router.get(
        route('admin.applications.index'),
        status === 'all' ? {} : { status },
        { preserveState: true, replace: true }
    );
};

const submitReview = (app) => {
    const state = getFormState(app);
    state.processing = true;
    state.error = '';

    router.patch(
        route('admin.applications.review', app.id),
        {
            status: state.status,
            survey_scheduled_at: state.survey_scheduled_at || null,
            survey_notes: state.survey_notes || null,
            review_notes: state.review_notes || null,
        },
        {
            preserveScroll: true,
            onError: (errors) => {
                state.error = errors.review_notes || errors.status || 'Gagal menyimpan keputusan verifikasi.';
            },
            onFinish: () => {
                state.processing = false;
            },
        }
    );
};
</script>

<template>
    <Head title="Verifikasi Mitra" />

    <AppLayout title="Pengajuan & Survei Mitra">
        <section class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-xl font-extrabold text-[#1B2E1E]">Daftar Pengajuan Calon Mitra</h1>
                    <p class="mt-1 text-sm text-[#4A5D4D]">
                        Periksa kelengkapan usaha, jadwalkan survei, dan tetapkan kelayakan mitra.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <button
                        type="button"
                        :class="[
                            'inline-flex min-h-11 items-center rounded-xl px-3.5 text-xs font-semibold',
                            statusFilter === 'all'
                                ? 'bg-[#1E4325] text-white'
                                : 'border border-[#D6DFCE] bg-[#F7F5EE] text-[#1B2E1E] hover:bg-[#E5EEDC]',
                        ]"
                        @click="filterByStatus('all')"
                    >
                        Semua
                    </button>
                    <button
                        v-for="opt in statusOptions"
                        :key="opt.value"
                        type="button"
                        :class="[
                            'inline-flex min-h-11 items-center rounded-xl px-3.5 text-xs font-semibold',
                            statusFilter === opt.value
                                ? 'bg-[#1E4325] text-white'
                                : 'border border-[#D6DFCE] bg-[#F7F5EE] text-[#1B2E1E] hover:bg-[#E5EEDC]',
                        ]"
                        @click="filterByStatus(opt.value)"
                    >
                        {{ opt.label }}
                    </button>
                </div>
            </div>

            <div v-if="applications.length === 0" class="mt-6 rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-8 text-center">
                <p class="text-sm font-bold text-[#1B2E1E]">Tidak ada pengajuan mitra pada filter status ini</p>
                <button
                    type="button"
                    class="mt-3 inline-flex min-h-11 items-center rounded-xl bg-[#1E4325] px-4 text-xs font-semibold text-white"
                    @click="filterByStatus('all')"
                >
                    Tampilkan Semua Pengajuan
                </button>
            </div>

            <div v-else class="mt-6 space-y-5">
                <article
                    v-for="app in applications"
                    :key="app.id"
                    class="rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-5"
                >
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-lg font-bold text-[#1B2E1E]">{{ app.business_name }}</h2>
                                <StatusBadge :status="app.status" :label="app.status_label" />
                            </div>
                            <p class="mt-1 text-xs text-[#4A5D4D]">
                                {{ app.business_category }} &middot; Pemilik: {{ app.owner_name }} ({{ app.applicant_email }}) &middot; {{ app.phone }}
                            </p>
                            <p class="mt-1 text-xs text-[#1B2E1E]">
                                {{ app.address }}, {{ app.district }} &middot; Jam operasional: {{ app.operational_hours }}
                            </p>
                            <p v-if="app.supporting_notes" class="mt-2 text-xs text-[#4A5D4D]">
                                Catatan pendaftar: {{ app.supporting_notes }}
                            </p>
                        </div>

                        <a
                            v-if="app.has_document"
                            :href="route('merchant-application.document', app.id)"
                            class="inline-flex min-h-11 items-center rounded-xl border border-[#1E4325] bg-[#FFFFFF] px-4 text-xs font-semibold text-[#1E4325] hover:bg-[#E5EEDC]"
                        >
                            Unduh Dokumen
                        </a>
                    </div>

                    <form class="mt-4 grid gap-3 border-t border-[#D6DFCE] pt-4 sm:grid-cols-12" @submit.prevent="submitReview(app)">
                        <div class="sm:col-span-3">
                            <label :for="`status-${app.id}`" class="block text-xs font-bold text-[#1B2E1E]">Keputusan / Status</label>
                            <select
                                :id="`status-${app.id}`"
                                v-model="getFormState(app).status"
                                class="mt-1 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#FFFFFF] px-3 py-2 text-xs font-semibold text-[#1B2E1E]"
                            >
                                <option value="in_survey">Dalam Proses Survei</option>
                                <option value="needs_revision">Perlu Perbaikan</option>
                                <option value="approved">Disetujui (Aktifkan Mitra)</option>
                                <option value="rejected">Ditolak</option>
                            </select>
                        </div>

                        <div class="sm:col-span-3">
                            <label :for="`survey-date-${app.id}`" class="block text-xs font-bold text-[#1B2E1E]">Jadwal Survei (Opsional)</label>
                            <input
                                :id="`survey-date-${app.id}`"
                                v-model="getFormState(app).survey_scheduled_at"
                                type="datetime-local"
                                class="mt-1 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#FFFFFF] px-3 py-2 text-xs text-[#1B2E1E]"
                            />
                        </div>

                        <div class="sm:col-span-3">
                            <label :for="`survey-note-${app.id}`" class="block text-xs font-bold text-[#1B2E1E]">Catatan Survei</label>
                            <input
                                :id="`survey-note-${app.id}`"
                                v-model="getFormState(app).survey_notes"
                                type="text"
                                placeholder="Hasil pemeriksaan lapangan"
                                class="mt-1 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#FFFFFF] px-3 py-2 text-xs text-[#1B2E1E]"
                            />
                        </div>

                        <div class="sm:col-span-3">
                            <label :for="`review-note-${app.id}`" class="block text-xs font-bold text-[#1B2E1E]">Catatan Keputusan</label>
                            <input
                                :id="`review-note-${app.id}`"
                                v-model="getFormState(app).review_notes"
                                type="text"
                                placeholder="Wajib bila perbaikan/ditolak"
                                class="mt-1 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#FFFFFF] px-3 py-2 text-xs text-[#1B2E1E]"
                            />
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2 sm:col-span-12">
                            <p v-if="getFormState(app).error" class="text-xs font-semibold text-[#991B1B]">
                                {{ getFormState(app).error }}
                            </p>
                            <span v-else class="text-xs text-[#4A5D4D]">
                                <template v-if="app.reviewer_name">
                                    Terakhir ditinjau oleh {{ app.reviewer_name }} pada {{ app.reviewed_at }} WIB
                                </template>
                            </span>

                            <button
                                type="submit"
                                :disabled="getFormState(app).processing"
                                class="inline-flex min-h-11 items-center rounded-xl bg-[#1E4325] px-5 text-xs font-semibold text-white hover:bg-[#16331C] disabled:opacity-60"
                            >
                                {{ getFormState(app).processing ? 'Menyimpan...' : 'Simpan Keputusan' }}
                            </button>
                        </div>
                    </form>
                </article>
            </div>
        </section>
    </AppLayout>
</template>
