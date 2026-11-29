<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';

const form = useForm({
    name: '',
    email: '',
    phone: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <Head title="Daftar Akun" />

    <PublicLayout>
        <section class="mx-auto max-w-xl px-4 py-10 sm:px-6 lg:py-14">
            <div class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6 sm:p-8">
                <h1 class="text-2xl font-extrabold text-[#1B2E1E] sm:text-3xl">
                    Daftar Akun Konsumen ReServe
                </h1>
                <p class="mt-2 text-sm leading-relaxed text-[#4A5D4D]">
                    Buat akun konsumen untuk memesan makanan surplus. Setelah masuk, Anda juga dapat mengajukan pendaftaran usaha kuliner sebagai Mitra secara gratis.
                </p>

                <form class="mt-6 space-y-4" @submit.prevent="submit">
                    <div>
                        <label for="reg-name" class="block text-xs font-bold text-[#1B2E1E]">Nama Lengkap</label>
                        <input
                            id="reg-name"
                            v-model="form.name"
                            type="text"
                            required
                            placeholder="Nama Anda"
                            class="mt-1.5 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                        />
                        <p v-if="form.errors.name" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ form.errors.name }}</p>
                    </div>

                    <div>
                        <label for="reg-email" class="block text-xs font-bold text-[#1B2E1E]">Alamat Email</label>
                        <input
                            id="reg-email"
                            v-model="form.email"
                            type="email"
                            required
                            placeholder="email@contoh.com"
                            class="mt-1.5 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                        />
                        <p v-if="form.errors.email" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ form.errors.email }}</p>
                    </div>

                    <div>
                        <label for="reg-phone" class="block text-xs font-bold text-[#1B2E1E]">Nomor Telepon / WhatsApp (Opsional)</label>
                        <input
                            id="reg-phone"
                            v-model="form.phone"
                            type="text"
                            placeholder="08xxxxxxxxxx"
                            class="mt-1.5 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                        />
                        <p v-if="form.errors.phone" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ form.errors.phone }}</p>
                    </div>

                    <div>
                        <label for="reg-password" class="block text-xs font-bold text-[#1B2E1E]">Kata Sandi (Minimal 8 karakter)</label>
                        <input
                            id="reg-password"
                            v-model="form.password"
                            type="password"
                            required
                            placeholder="Minimal 8 karakter"
                            class="mt-1.5 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                        />
                        <p v-if="form.errors.password" class="mt-1 text-xs font-semibold text-[#991B1B]">{{ form.errors.password }}</p>
                    </div>

                    <div>
                        <label for="reg-password-confirmation" class="block text-xs font-bold text-[#1B2E1E]">Ulangi Kata Sandi</label>
                        <input
                            id="reg-password-confirmation"
                            v-model="form.password_confirmation"
                            type="password"
                            required
                            placeholder="Ketik ulang kata sandi"
                            class="mt-1.5 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                        />
                    </div>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-[#1E4325] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#16331C] disabled:opacity-60"
                    >
                        {{ form.processing ? 'Mendaftarkan...' : 'Buat Akun Konsumen' }}
                    </button>
                </form>

                <p class="mt-5 border-t border-[#D6DFCE] pt-4 text-sm text-[#4A5D4D]">
                    Sudah punya akun?
                    <Link :href="route('login')" class="font-bold text-[#1E4325] underline underline-offset-4">
                        Masuk di sini
                    </Link>
                </p>
            </div>
        </section>
    </PublicLayout>
</template>
