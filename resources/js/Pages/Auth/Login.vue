<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import PublicLayout from '@/Layouts/PublicLayout.vue';

const page = usePage();
const flashError = computed(() => page.props.flash?.error);

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const demoAccounts = [
    { role: 'Konsumen', email: 'konsumen@reserve.local', note: 'Belanja, checkout, kode pickup, leaderboard' },
    { role: 'Calon Mitra', email: 'calonmitra@reserve.local', note: 'Status pengajuan mitra menunggu verifikasi' },
    { role: 'Mitra (Surprise Bag)', email: 'mitra@reserve.local', note: 'Kelola paket Surprise Bag & validasi pickup' },
    { role: 'Mitra (Individual)', email: 'mitra2@reserve.local', note: 'Kelola menu satuan Individual Listing' },
    { role: 'Admin', email: 'admin@reserve.local', note: 'Survei & verifikasi mitra, kategori, pantau pesanan' },
    { role: 'Super Admin', email: 'superadmin@reserve.local', note: 'Kelola admin, pengaturan sistem, audit log' },
];

const fillDemo = (email) => {
    form.email = email;
    form.password = 'password';
};

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Masuk" />

    <PublicLayout>
        <section class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:py-14">
            <div class="grid gap-8 lg:grid-cols-12 lg:items-start">
                <div class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6 sm:p-8 lg:col-span-6">
                    <h1 class="text-2xl font-extrabold text-[#1B2E1E] sm:text-3xl">
                        Masuk ke Akun ReServe
                    </h1>
                    <p class="mt-2 text-sm text-[#4A5D4D]">
                        Gunakan akun Konsumen, Mitra, Admin, atau Super Admin untuk mengakses dashboard sesuai kewenangan Anda.
                    </p>

                    <div
                        v-if="flashError"
                        role="alert"
                        class="mt-4 rounded-xl border border-[#991B1B]/30 bg-[#FEE2E2] px-4 py-3 text-sm font-medium text-[#7F1D1D]"
                    >
                        {{ flashError }}
                    </div>

                    <form class="mt-6 space-y-4" @submit.prevent="submit">
                        <div>
                            <label for="login-email" class="block text-xs font-bold text-[#1B2E1E]">
                                Alamat Email
                            </label>
                            <input
                                id="login-email"
                                v-model="form.email"
                                type="email"
                                required
                                autocomplete="email"
                                placeholder="nama@email.com"
                                class="mt-1.5 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                            />
                            <p v-if="form.errors.email" class="mt-1 text-xs font-semibold text-[#991B1B]">
                                {{ form.errors.email }}
                            </p>
                        </div>

                        <div>
                            <label for="login-password" class="block text-xs font-bold text-[#1B2E1E]">
                                Kata Sandi
                            </label>
                            <input
                                id="login-password"
                                v-model="form.password"
                                type="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan kata sandi"
                                class="mt-1.5 min-h-11 w-full rounded-lg border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 py-2 text-sm text-[#1B2E1E]"
                            />
                            <p v-if="form.errors.password" class="mt-1 text-xs font-semibold text-[#991B1B]">
                                {{ form.errors.password }}
                            </p>
                        </div>

                        <label class="inline-flex min-h-11 items-center gap-2.5 text-sm text-[#4A5D4D]">
                            <input
                                v-model="form.remember"
                                type="checkbox"
                                class="h-4 w-4 rounded border-[#D6DFCE] accent-[#1E4325]"
                            />
                            <span>Ingat sesi masuk saya di perangkat ini</span>
                        </label>

                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-[#1E4325] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#16331C] disabled:opacity-60"
                        >
                            {{ form.processing ? 'Memproses...' : 'Masuk Sekarang' }}
                        </button>
                    </form>

                    <p class="mt-5 border-t border-[#D6DFCE] pt-4 text-sm text-[#4A5D4D]">
                        Belum memiliki akun konsumen?
                        <Link :href="route('register')" class="font-bold text-[#1E4325] underline underline-offset-4">
                            Daftar Akun Baru
                        </Link>
                    </p>
                </div>

                <!-- Kotak Akun Demo Lokal -->
                <div class="rounded-3xl border border-[#D6DFCE] bg-[#E5EEDC] p-6 sm:p-8 lg:col-span-6">
                    <h2 class="text-lg font-extrabold text-[#1B2E1E]">
                        Akun Demo Pengujian Lokal
                    </h2>
                    <p class="mt-1.5 text-xs leading-relaxed text-[#4A5D4D]">
                        Khusus demonstrasi lokal Laragon. Kata sandi seluruh akun demo di bawah ini adalah <code class="rounded bg-[#FFFFFF] px-1.5 py-0.5 font-bold text-[#1E4325]">password</code>. Klik salah satu untuk mengisi formulir masuk.
                    </p>

                    <div class="mt-4 space-y-2.5">
                        <button
                            v-for="acc in demoAccounts"
                            :key="acc.email"
                            type="button"
                            class="flex min-h-11 w-full items-center justify-between gap-3 rounded-xl border border-[#D6DFCE] bg-[#FFFFFF] px-4 py-2.5 text-left transition-colors hover:border-[#1E4325] hover:bg-[#F7F5EE]"
                            @click="fillDemo(acc.email)"
                        >
                            <span class="min-w-0">
                                <span class="block text-sm font-bold text-[#1B2E1E]">{{ acc.role }}</span>
                                <span class="block truncate text-xs text-[#4A5D4D]">{{ acc.email }}</span>
                                <span class="block text-[11px] text-[#4A5D4D]">{{ acc.note }}</span>
                            </span>
                            <span class="shrink-0 rounded-lg bg-[#E5EEDC] px-2.5 py-1 text-xs font-semibold text-[#1E4325]">
                                Isi Form
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
