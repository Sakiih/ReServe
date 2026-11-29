<script setup>
import { ref } from 'vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import StatusBadge from '@/Components/StatusBadge.vue';

defineProps({
    admins: {
        type: Array,
        default: () => [],
    },
});

const editingId = ref(null);

const form = useForm({
    name: '',
    email: '',
    phone: '',
    password: '',
});

const startEdit = (admin) => {
    editingId.value = admin.id;
    form.name = admin.name;
    form.email = admin.email;
    form.phone = admin.phone || '';
    form.password = '';
};

const resetForm = () => {
    editingId.value = null;
    form.reset();
};

const submit = () => {
    if (editingId.value) {
        form.patch(route('super-admin.admin-users.update', editingId.value), {
            onSuccess: () => resetForm(),
        });
        return;
    }

    form.post(route('super-admin.admin-users.store'), {
        onSuccess: () => resetForm(),
    });
};

const toggleStatus = (admin) => {
    router.patch(route('super-admin.admin-users.toggle', admin.id), {}, { preserveScroll: true });
};
</script>

<template>
    <Head title="Kelola Akun Admin" />

    <AppLayout title="Manajemen Akun Admin">
        <div class="grid gap-6 lg:grid-cols-12 lg:items-start">
            <section class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6 lg:col-span-5">
                <div class="flex items-center justify-between gap-2">
                    <h1 class="text-lg font-extrabold text-[#1B2E1E]">
                        {{ editingId ? 'Ubah Akun Admin' : 'Buat Akun Admin Baru' }}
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
                <p class="mt-1 text-xs text-[#4A5D4D]">
                    Akun Admin memiliki kewenangan operasional tanpa akses tata kelola Super Admin.
                </p>

                <form class="mt-4 space-y-3.5" @submit.prevent="submit">
                    <div>
                        <label for="adm-name" class="block text-xs font-bold text-[#1B2E1E]">Nama Lengkap</label>
                        <input
                            id="adm-name"
                            v-model="form.name"
                            type="text"
                            required
                            placeholder="Nama petugas Admin"
                            class="mt-1 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                        />
                        <p v-if="form.errors.name" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ form.errors.name }}</p>
                    </div>

                    <div>
                        <label for="adm-email" class="block text-xs font-bold text-[#1B2E1E]">Email</label>
                        <input
                            id="adm-email"
                            v-model="form.email"
                            type="email"
                            required
                            placeholder="admin.baru@reserve.local"
                            class="mt-1 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                        />
                        <p v-if="form.errors.email" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ form.errors.email }}</p>
                    </div>

                    <div>
                        <label for="adm-phone" class="block text-xs font-bold text-[#1B2E1E]">Nomor Telepon (Opsional)</label>
                        <input
                            id="adm-phone"
                            v-model="form.phone"
                            type="text"
                            placeholder="08xxxxxxxxxx"
                            class="mt-1 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                        />
                    </div>

                    <div>
                        <label for="adm-pass" class="block text-xs font-bold text-[#1B2E1E]">
                            {{ editingId ? 'Kata Sandi Baru (Kosongkan jika tetap)' : 'Kata Sandi (Min. 8 karakter)' }}
                        </label>
                        <input
                            id="adm-pass"
                            v-model="form.password"
                            type="password"
                            :required="!editingId"
                            placeholder="Minimal 8 karakter"
                            class="mt-1 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                        />
                        <p v-if="form.errors.password" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ form.errors.password }}</p>
                    </div>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-[#1E4325] px-5 text-sm font-semibold text-white hover:bg-[#16331C] disabled:opacity-60"
                    >
                        {{ form.processing ? 'Menyimpan...' : (editingId ? 'Simpan Perubahan' : 'Buat Akun Admin') }}
                    </button>
                </form>
            </section>

            <section class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6 lg:col-span-7">
                <h2 class="text-lg font-extrabold text-[#1B2E1E]">Daftar Akun Admin ({{ admins.length }})</h2>

                <div v-if="admins.length === 0" class="mt-5 rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-8 text-center">
                    <p class="text-sm font-bold text-[#1B2E1E]">Belum ada akun Admin terdaftar</p>
                </div>

                <div v-else class="mt-4 space-y-3">
                    <div
                        v-for="adm in admins"
                        :key="adm.id"
                        class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-4"
                    >
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-sm font-bold text-[#1B2E1E]">{{ adm.name }}</span>
                                <StatusBadge :status="adm.is_active ? 'active' : 'inactive'" :label="adm.is_active ? 'Aktif' : 'Nonaktif'" />
                            </div>
                            <p class="mt-1 text-xs text-[#4A5D4D]">
                                {{ adm.email }} &middot; {{ adm.phone || 'Tanpa telepon' }} &middot; Dibuat: {{ adm.created_at }}
                            </p>
                        </div>

                        <div class="flex gap-2">
                            <button
                                type="button"
                                class="inline-flex min-h-11 items-center rounded-xl border border-[#D6DFCE] bg-[#FFFFFF] px-3.5 text-xs font-semibold text-[#1B2E1E] hover:bg-[#E5EEDC]"
                                @click="startEdit(adm)"
                            >
                                Ubah
                            </button>
                            <button
                                type="button"
                                class="inline-flex min-h-11 items-center rounded-xl border border-[#D6DFCE] bg-[#FFFFFF] px-3.5 text-xs font-semibold text-[#1E4325] hover:bg-[#E5EEDC]"
                                @click="toggleStatus(adm)"
                            >
                                {{ adm.is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </AppLayout>
</template>
