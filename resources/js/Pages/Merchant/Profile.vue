<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import StatusBadge from '@/Components/StatusBadge.vue';

const props = defineProps({
    merchant: {
        type: Object,
        required: true,
    },
    salesModels: {
        type: Array,
        default: () => [],
    },
});

const profileForm = useForm({
    business_name: props.merchant.business_name,
    business_category: props.merchant.business_category,
    phone: props.merchant.phone,
    address: props.merchant.address,
    district: props.merchant.district,
    operational_hours: props.merchant.operational_hours,
    description: props.merchant.description || '',
    is_open: props.merchant.is_open,
});

const modelForm = useForm({
    sales_model: props.merchant.pending_sales_model || props.merchant.active_sales_model,
});

const saveProfile = () => {
    profileForm.patch(route('merchant.profile.update'));
};

const submitModelSwitch = () => {
    modelForm.post(route('merchant.profile.sales-model'));
};
</script>

<template>
    <Head title="Profil & Model Mitra" />

    <AppLayout title="Profil Usaha & Model Penjualan">
        <div class="grid gap-6 lg:grid-cols-12 lg:items-start">
            <!-- Form Profil Usaha -->
            <section class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6 sm:p-8 lg:col-span-7">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h1 class="text-xl font-extrabold text-[#1B2E1E]">Informasi Operasional Usaha</h1>
                    <StatusBadge
                        :status="merchant.is_verified ? 'verified' : 'pending_verification'"
                        :label="merchant.is_verified ? 'Mitra Terverifikasi' : 'Belum Terverifikasi'"
                    />
                </div>

                <form class="mt-6 grid gap-4 sm:grid-cols-2" @submit.prevent="saveProfile">
                    <div>
                        <label for="mp-name" class="block text-xs font-bold text-[#1B2E1E]">Nama Usaha</label>
                        <input
                            id="mp-name"
                            v-model="profileForm.business_name"
                            type="text"
                            required
                            class="mt-1.5 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                        />
                        <p v-if="profileForm.errors.business_name" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ profileForm.errors.business_name }}</p>
                    </div>

                    <div>
                        <label for="mp-cat" class="block text-xs font-bold text-[#1B2E1E]">Kategori Usaha</label>
                        <input
                            id="mp-cat"
                            v-model="profileForm.business_category"
                            type="text"
                            required
                            class="mt-1.5 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                        />
                    </div>

                    <div>
                        <label for="mp-phone" class="block text-xs font-bold text-[#1B2E1E]">Telepon Usaha</label>
                        <input
                            id="mp-phone"
                            v-model="profileForm.phone"
                            type="text"
                            required
                            class="mt-1.5 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                        />
                    </div>

                    <div>
                        <label for="mp-district" class="block text-xs font-bold text-[#1B2E1E]">Area / Kecamatan</label>
                        <input
                            id="mp-district"
                            v-model="profileForm.district"
                            type="text"
                            required
                            class="mt-1.5 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                        />
                    </div>

                    <div class="sm:col-span-2">
                        <label for="mp-address" class="block text-xs font-bold text-[#1B2E1E]">Alamat Lokasi Pengambilan</label>
                        <input
                            id="mp-address"
                            v-model="profileForm.address"
                            type="text"
                            required
                            class="mt-1.5 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                        />
                    </div>

                    <div class="sm:col-span-2">
                        <label for="mp-hours" class="block text-xs font-bold text-[#1B2E1E]">Jam Operasional</label>
                        <input
                            id="mp-hours"
                            v-model="profileForm.operational_hours"
                            type="text"
                            required
                            class="mt-1.5 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                        />
                    </div>

                    <div class="sm:col-span-2">
                        <label for="mp-desc" class="block text-xs font-bold text-[#1B2E1E]">Deskripsi Singkat Usaha</label>
                        <textarea
                            id="mp-desc"
                            v-model="profileForm.description"
                            rows="3"
                            class="mt-1.5 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                        ></textarea>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="inline-flex min-h-11 items-center gap-2.5 text-sm font-semibold text-[#1B2E1E]">
                            <input
                                v-model="profileForm.is_open"
                                type="checkbox"
                                class="h-4 w-4 rounded border-[#D6DFCE] accent-[#1E4325]"
                            />
                            <span>Toko sedang buka dan menerima pesanan katalog</span>
                        </label>
                    </div>

                    <div class="sm:col-span-2">
                        <button
                            type="submit"
                            :disabled="profileForm.processing"
                            class="inline-flex min-h-11 items-center rounded-xl bg-[#1E4325] px-6 text-sm font-semibold text-white hover:bg-[#16331C] disabled:opacity-60"
                        >
                            {{ profileForm.processing ? 'Menyimpan...' : 'Simpan Profil Usaha' }}
                        </button>
                    </div>
                </form>
            </section>

            <!-- Panel Pergantian Model Penjualan H+1 -->
            <section class="rounded-3xl border border-[#D6DFCE] bg-[#E5EEDC] p-6 sm:p-8 lg:col-span-5">
                <h2 class="text-xl font-extrabold text-[#1B2E1E]">Model Penjualan Aktif</h2>
                <p class="mt-2 text-sm leading-relaxed text-[#4A5D4D]">
                    Satu mitra hanya dapat mengaktifkan satu model penjualan pada satu waktu. Pengajuan pergantian model baru berlaku mulai <strong>hari berikutnya (H+1, zona waktu Asia/Pontianak)</strong>.
                </p>

                <div class="mt-4 rounded-2xl border border-[#1E4325]/20 bg-[#FFFFFF] p-4">
                    <p class="text-xs font-semibold text-[#4A5D4D]">Model Aktif Hari Ini</p>
                    <p class="mt-1 text-lg font-extrabold text-[#1E4325]">{{ merchant.active_sales_model_label }}</p>
                </div>

                <div
                    v-if="merchant.pending_sales_model_label"
                    class="mt-3 rounded-2xl border border-[#4F7B2C]/35 bg-[#FFFFFF] p-4 text-xs leading-relaxed text-[#1B2E1E]"
                >
                    <strong>Pergantian Terjadwal:</strong> Model akan beralih ke <strong>{{ merchant.pending_sales_model_label }}</strong> mulai <strong>{{ merchant.pending_model_effective_date }}</strong>. Listing dari model lama akan dinonaktifkan otomatis saat pergantian berlaku.
                </div>

                <form class="mt-5 space-y-3" @submit.prevent="submitModelSwitch">
                    <fieldset>
                        <legend class="text-xs font-bold text-[#1B2E1E]">Ajukan / Pilih Model Penjualan (Berlaku H+1)</legend>
                        <div class="mt-2 space-y-2.5">
                            <label
                                v-for="opt in salesModels"
                                :key="opt.value"
                                class="flex items-start gap-3 rounded-2xl border border-[#D6DFCE] bg-[#FFFFFF] p-3.5"
                            >
                                <input
                                    v-model="modelForm.sales_model"
                                    type="radio"
                                    name="sales_model"
                                    :value="opt.value"
                                    class="mt-1 h-4 w-4 accent-[#1E4325]"
                                />
                                <span>
                                    <span class="block text-sm font-bold text-[#1B2E1E]">{{ opt.label }}</span>
                                    <span class="block text-xs leading-relaxed text-[#4A5D4D]">{{ opt.description }}</span>
                                </span>
                            </label>
                        </div>
                    </fieldset>

                    <button
                        type="submit"
                        :disabled="modelForm.processing"
                        class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-[#1E4325] px-5 text-sm font-semibold text-white hover:bg-[#16331C] disabled:opacity-60"
                    >
                        {{ modelForm.processing ? 'Menyimpan...' : 'Simpan Pengaturan Model H+1' }}
                    </button>
                </form>
            </section>
        </div>
    </AppLayout>
</template>
