<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    user: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    name: props.user.name,
    phone: props.user.phone || '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.patch(route('profile.update'), {
        onSuccess: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <Head title="Profil Akun" />

    <AppLayout title="Profil Akun">
        <div class="max-w-2xl rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6 sm:p-8">
            <h1 class="text-2xl font-extrabold text-[#1B2E1E]">Pengaturan Profil Akun</h1>
            <p class="mt-1 text-sm text-[#4A5D4D]">
                Peran aktif Anda: <strong>{{ user.role_label }}</strong> ({{ user.email }}).
            </p>

            <form class="mt-6 space-y-4" @submit.prevent="submit">
                <div>
                    <label for="prof-name" class="block text-xs font-bold text-[#1B2E1E]">Nama Lengkap</label>
                    <input
                        id="prof-name"
                        v-model="form.name"
                        type="text"
                        required
                        class="mt-1.5 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                    />
                    <p v-if="form.errors.name" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ form.errors.name }}</p>
                </div>

                <div>
                    <label for="prof-phone" class="block text-xs font-bold text-[#1B2E1E]">Nomor Telepon</label>
                    <input
                        id="prof-phone"
                        v-model="form.phone"
                        type="text"
                        placeholder="08xxxxxxxxxx"
                        class="mt-1.5 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                    />
                    <p v-if="form.errors.phone" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ form.errors.phone }}</p>
                </div>

                <div class="border-t border-[#D6DFCE] pt-4">
                    <p class="text-xs font-bold text-[#4A5D4D]">Ganti Kata Sandi (Kosongkan jika tidak ingin mengubah)</p>
                    <div class="mt-3 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="prof-password" class="block text-xs font-bold text-[#1B2E1E]">Kata Sandi Baru</label>
                            <input
                                id="prof-password"
                                v-model="form.password"
                                type="password"
                                placeholder="Minimal 8 karakter"
                                class="mt-1.5 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                            />
                            <p v-if="form.errors.password" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ form.errors.password }}</p>
                        </div>

                        <div>
                            <label for="prof-password-conf" class="block text-xs font-bold text-[#1B2E1E]">Konfirmasi Kata Sandi</label>
                            <input
                                id="prof-password-conf"
                                v-model="form.password_confirmation"
                                type="password"
                                placeholder="Ulangi kata sandi baru"
                                class="mt-1.5 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                            />
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#1E4325] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#16331C] disabled:opacity-60"
                    >
                        {{ form.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
