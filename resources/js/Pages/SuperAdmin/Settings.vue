<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    settings: {
        type: Array,
        default: () => [],
    },
});

const form = useForm({
    settings: props.settings.map((s) => ({
        key: s.key,
        label: s.label,
        group: s.group,
        value: s.value || '',
        updated_by: s.updated_by,
        updated_at: s.updated_at,
    })),
});

const submit = () => {
    form.patch(route('super-admin.settings.update'));
};
</script>

<template>
    <Head title="Pengaturan Sistem" />

    <AppLayout title="Konfigurasi Utama Sistem">
        <section class="max-w-3xl rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6 sm:p-8">
            <h1 class="text-xl font-extrabold text-[#1B2E1E]">Pengaturan Operasional & Kebijakan Sistem</h1>
            <p class="mt-1 text-sm text-[#4A5D4D]">
                Setiap perubahan konfigurasi oleh Super Admin dicatat otomatis ke dalam Audit Log.
            </p>

            <form class="mt-6 space-y-5" @submit.prevent="submit">
                <div
                    v-for="(setting, idx) in form.settings"
                    :key="setting.key"
                    class="rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-4"
                >
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <label :for="`set-${setting.key}`" class="text-sm font-bold text-[#1B2E1E]">
                            {{ setting.label }}
                        </label>
                        <span class="rounded-lg bg-[#FFFFFF] px-2 py-0.5 text-[11px] font-semibold text-[#4A5D4D]">
                            {{ setting.group }}
                        </span>
                    </div>
                    <input
                        :id="`set-${setting.key}`"
                        v-model="form.settings[idx].value"
                        type="text"
                        class="mt-2 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#FFFFFF] px-3.5 py-2 text-sm text-[#1B2E1E]"
                    />
                    <p v-if="setting.updated_by" class="mt-1.5 text-[11px] text-[#4A5D4D]">
                        Terakhir diperbarui oleh {{ setting.updated_by }} pada {{ setting.updated_at }} WIB
                    </p>
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="inline-flex min-h-11 items-center rounded-xl bg-[#1E4325] px-6 text-sm font-semibold text-white hover:bg-[#16331C] disabled:opacity-60"
                >
                    {{ form.processing ? 'Menyimpan...' : 'Simpan Pengaturan Sistem' }}
                </button>
            </form>
        </section>
    </AppLayout>
</template>
