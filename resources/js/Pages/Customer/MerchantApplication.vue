<script setup>
import { computed } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import StatusBadge from '@/Components/StatusBadge.vue';

const props = defineProps({
    applications: {
        type: Array,
        default: () => [],
    },
});

const activeApplication = computed(() => props.applications[0] || null);
const canCreateNew = computed(() => {
    if (!activeApplication.value) return true;
    return activeApplication.value.status === 'rejected';
});
const isRevision = computed(() => activeApplication.value?.status === 'needs_revision');

const form = useForm({
    business_name: isRevision.value ? activeApplication.value.business_name : '',
    business_category: isRevision.value ? activeApplication.value.business_category : '',
    owner_name: isRevision.value ? activeApplication.value.owner_name : '',
    phone: isRevision.value ? activeApplication.value.phone : '',
    address: isRevision.value ? activeApplication.value.address : '',
    district: isRevision.value ? activeApplication.value.district : '',
    operational_hours: isRevision.value ? activeApplication.value.operational_hours : '',
    supporting_notes: isRevision.value ? activeApplication.value.supporting_notes || '' : '',
    supporting_document: null,
});

const submit = () => {
    if (isRevision.value && activeApplication.value) {
        form.post(route('customer.merchant-application.update', activeApplication.value.id), {
            forceFormData: true,
        });
        return;
    }

    form.post(route('customer.merchant-application.store'), {
        forceFormData: true,
    });
};
</script>

<template>
    <Head title="Pendaftaran Mitra" />

    <AppLayout title="Pengajuan Mitra Kuliner">
        <div class="space-y-6">
            <!-- Status Pengajuan Terakhir -->
            <section v-if="activeApplication" class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6 sm:p-8">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold text-[#4A5D4D]">Status Pengajuan Terakhir</p>
                        <h1 class="mt-1 text-2xl font-extrabold text-[#1B2E1E]">
                            {{ activeApplication.business_name }}
                        </h1>
                        <p class="mt-1 text-xs text-[#4A5D4D]">
                            Dikirim pada {{ activeApplication.created_at }} WIB
                        </p>
                    </div>
                    <StatusBadge :status="activeApplication.status" :label="activeApplication.status_label" />
                </div>

                <dl class="mt-5 grid gap-3 rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-semibold text-[#4A5D4D]">Kategori & Pemilik</dt>
                        <dd class="mt-0.5 font-semibold text-[#1B2E1E]">
                            {{ activeApplication.business_category }} &middot; {{ activeApplication.owner_name }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold text-[#4A5D4D]">Area & Jam Operasional</dt>
                        <dd class="mt-0.5 font-semibold text-[#1B2E1E]">
                            {{ activeApplication.district }} &middot; {{ activeApplication.operational_hours }}
                        </dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-semibold text-[#4A5D4D]">Alamat Pengambilan</dt>
                        <dd class="mt-0.5 text-[#1B2E1E]">{{ activeApplication.address }}</dd>
                    </div>
                    <div v-if="activeApplication.survey_scheduled_at" class="sm:col-span-2">
                        <dt class="text-xs font-semibold text-[#4A5D4D]">Jadwal Survei Admin</dt>
                        <dd class="mt-0.5 font-semibold text-[#1E4325]">{{ activeApplication.survey_scheduled_at }} WIB</dd>
                    </div>
                    <div v-if="activeApplication.survey_notes" class="sm:col-span-2">
                        <dt class="text-xs font-semibold text-[#4A5D4D]">Catatan Survei</dt>
                        <dd class="mt-0.5 text-[#1B2E1E]">{{ activeApplication.survey_notes }}</dd>
                    </div>
                    <div v-if="activeApplication.review_notes" class="sm:col-span-2">
                        <dt class="text-xs font-semibold text-[#4A5D4D]">Catatan Pemeriksaan Admin</dt>
                        <dd class="mt-0.5 font-medium text-[#1B2E1E]">{{ activeApplication.review_notes }}</dd>
                    </div>
                </dl>

                <div v-if="activeApplication.has_document" class="mt-4">
                    <a
                        :href="route('merchant-application.document', activeApplication.id)"
                        class="inline-flex min-h-11 items-center rounded-xl border border-[#D6DFCE] bg-[#F7F5EE] px-4 text-xs font-semibold text-[#1E4325] hover:bg-[#E5EEDC]"
                    >
                        Unduh Dokumen Pendukung yang Diunggah
                    </a>
                </div>
            </section>

            <!-- Formulir Pengajuan / Perbaikan -->
            <section v-if="canCreateNew || isRevision" class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6 sm:p-8">
                <h2 class="text-xl font-extrabold text-[#1B2E1E]">
                    {{ isRevision ? 'Perbarui Data Pengajuan Mitra' : 'Ajukan Pendaftaran Mitra Gratis' }}
                </h2>
                <p class="mt-1.5 text-sm leading-relaxed text-[#4A5D4D]">
                    Pendaftaran tidak dipungut biaya. Tim Admin akan memeriksa kelengkapan dan melakukan survei kelayakan sebelum toko diaktifkan.
                </p>

                <form class="mt-6 grid gap-4 sm:grid-cols-2" @submit.prevent="submit">
                    <div>
                        <label for="app-business-name" class="block text-xs font-bold text-[#1B2E1E]">Nama Usaha Kuliner</label>
                        <input
                            id="app-business-name"
                            v-model="form.business_name"
                            type="text"
                            required
                            placeholder="Nama toko, restoran, atau bakery"
                            class="mt-1.5 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                        />
                        <p v-if="form.errors.business_name" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ form.errors.business_name }}</p>
                    </div>

                    <div>
                        <label for="app-category" class="block text-xs font-bold text-[#1B2E1E]">Kategori Usaha</label>
                        <input
                            id="app-category"
                            v-model="form.business_category"
                            type="text"
                            required
                            placeholder="Contoh: Bakery, Rumah Makan, Kafe"
                            class="mt-1.5 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                        />
                        <p v-if="form.errors.business_category" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ form.errors.business_category }}</p>
                    </div>

                    <div>
                        <label for="app-owner" class="block text-xs font-bold text-[#1B2E1E]">Nama Pemilik / Penanggung Jawab</label>
                        <input
                            id="app-owner"
                            v-model="form.owner_name"
                            type="text"
                            required
                            placeholder="Nama lengkap penanggung jawab"
                            class="mt-1.5 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                        />
                        <p v-if="form.errors.owner_name" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ form.errors.owner_name }}</p>
                    </div>

                    <div>
                        <label for="app-phone" class="block text-xs font-bold text-[#1B2E1E]">Telepon / WhatsApp Usaha</label>
                        <input
                            id="app-phone"
                            v-model="form.phone"
                            type="text"
                            required
                            placeholder="08xxxxxxxxxx"
                            class="mt-1.5 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                        />
                        <p v-if="form.errors.phone" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ form.errors.phone }}</p>
                    </div>

                    <div>
                        <label for="app-district" class="block text-xs font-bold text-[#1B2E1E]">Kecamatan / Area</label>
                        <input
                            id="app-district"
                            v-model="form.district"
                            type="text"
                            required
                            placeholder="Contoh: Pontianak Selatan"
                            class="mt-1.5 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                        />
                        <p v-if="form.errors.district" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ form.errors.district }}</p>
                    </div>

                    <div>
                        <label for="app-hours" class="block text-xs font-bold text-[#1B2E1E]">Jam Operasional</label>
                        <input
                            id="app-hours"
                            v-model="form.operational_hours"
                            type="text"
                            required
                            placeholder="Contoh: 09.00 - 21.00 WIB"
                            class="mt-1.5 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                        />
                        <p v-if="form.errors.operational_hours" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ form.errors.operational_hours }}</p>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="app-address" class="block text-xs font-bold text-[#1B2E1E]">Alamat Lengkap Lokasi Pengambilan</label>
                        <input
                            id="app-address"
                            v-model="form.address"
                            type="text"
                            required
                            placeholder="Jalan, nomor bangunan, dan patokan lokasi"
                            class="mt-1.5 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                        />
                        <p v-if="form.errors.address" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ form.errors.address }}</p>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="app-notes" class="block text-xs font-bold text-[#1B2E1E]">Catatan Pendukung (Opsional)</label>
                        <textarea
                            id="app-notes"
                            v-model="form.supporting_notes"
                            rows="3"
                            placeholder="Jelaskan jenis makanan surplus yang biasa tersedia dan catatan survei"
                            class="mt-1.5 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                        ></textarea>
                        <p v-if="form.errors.supporting_notes" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ form.errors.supporting_notes }}</p>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="app-doc" class="block text-xs font-bold text-[#1B2E1E]">Dokumen / Foto Usaha Pendukung (Opsional, PDF/JPG/PNG maks 2 MB)</label>
                        <input
                            id="app-doc"
                            type="file"
                            accept=".pdf,.jpg,.jpeg,.png"
                            class="mt-1.5 block min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3 py-2 text-sm text-[#1B2E1E]"
                            @change="form.supporting_document = $event.target.files[0]"
                        />
                        <p v-if="form.errors.supporting_document" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ form.errors.supporting_document }}</p>
                    </div>

                    <div class="sm:col-span-2">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#1E4325] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#16331C] disabled:opacity-60"
                        >
                            {{ form.processing ? 'Mengirim...' : (isRevision ? 'Kirim Ulang Perbaikan' : 'Kirim Pengajuan Mitra') }}
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </AppLayout>
</template>
