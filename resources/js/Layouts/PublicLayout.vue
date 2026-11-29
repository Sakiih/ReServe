<script setup>
import { ref, computed, onMounted, onBeforeUnmount, nextTick } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';

const page = usePage();
const authUser = computed(() => page.props.auth?.user);
const mobileMenuOpen = ref(false);
const mobileToggleRef = ref(null);
const mobileCloseRef = ref(null);

const navItems = computed(() => {
    const items = [
        { label: 'Beranda', routeName: 'home', href: () => route('home') },
        { label: 'Katalog Makanan', routeName: 'catalog.index', href: () => route('catalog.index') },
    ];

    if (route().has('food-rescue')) {
        items.push({ label: 'Food Rescue', routeName: 'food-rescue', href: () => route('food-rescue') });
    }

    items.push(
        { label: 'Cara Kerja', routeName: 'how-it-works', href: () => route('how-it-works') },
        { label: 'Untuk Mitra', routeName: 'partner.info', href: () => route('partner.info') },
    );

    return items;
});

const logout = () => {
    mobileMenuOpen.value = false;
    router.post(route('logout'));
};

const isCurrentRoute = (routeName) => {
    try {
        return route().current(routeName);
    } catch {
        return page.url === '/';
    }
};

const openMobileMenu = async () => {
    mobileMenuOpen.value = true;
    await nextTick();
    mobileCloseRef.value?.focus();
};

const closeMobileMenu = async () => {
    if (!mobileMenuOpen.value) return;
    mobileMenuOpen.value = false;
    await nextTick();
    mobileToggleRef.value?.focus();
};

const handleKeydown = (event) => {
    if (event.key === 'Escape' && mobileMenuOpen.value) {
        closeMobileMenu();
    }
};

onMounted(() => {
    window.addEventListener('keydown', handleKeydown);
});

onBeforeUnmount(() => {
    window.removeEventListener('keydown', handleKeydown);
});
</script>

<template>
    <div class="min-h-screen flex flex-col bg-[#F7F5EE] text-[#1B2E1E]">
        <a
            href="#main-content"
            class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-xl focus:bg-[#1E4325] focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white"
        >
            Lewati ke konten utama
        </a>

        <!-- Top info strip -->
        <div class="border-b border-[#D6DFCE] bg-[#FFFFFF]/80 text-xs text-[#4A5D4D]">
            <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-2 px-4 py-2 sm:px-6">
                <span>ReServe: Marketplace Makanan Surplus Layak Konsumsi</span>
                <span>Pengambilan langsung di lokasi mitra (WIB)</span>
            </div>
        </div>

        <!-- Primary header -->
        <header class="sticky top-0 z-30 border-b border-[#D6DFCE] bg-[#FFFFFF]">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6">
                <Link
                    :href="route('home')"
                    class="inline-flex min-h-11 shrink-0 items-center gap-2.5 rounded-lg px-1 text-[#1B2E1E]"
                >
                    <svg
                        class="h-7 w-7 shrink-0 text-[#1E4325]"
                        viewBox="0 0 28 28"
                        fill="none"
                        aria-hidden="true"
                    >
                        <rect x="2" y="2" width="24" height="24" rx="7" fill="#E5EEDC" stroke="#1E4325" stroke-width="1.75" />
                        <path
                            d="M9 17.5C9 12.8 12.6 9.5 18.5 9.5C18.5 15.2 15.2 18.5 10.5 18.5"
                            stroke="#1E4325"
                            stroke-width="2"
                            stroke-linecap="round"
                        />
                        <path d="M9.5 18.5L14.5 13.5" stroke="#4F7B2C" stroke-width="2" stroke-linecap="round" />
                    </svg>
                    <span class="flex flex-col leading-none whitespace-nowrap">
                        <span class="text-lg font-extrabold tracking-tight text-[#1E4325]">ReServe</span>
                        <span class="text-[11px] font-medium text-[#4A5D4D]">Surplus Food Marketplace</span>
                    </span>
                </Link>

                <!-- Desktop Navigation -->
                <nav aria-label="Navigasi utama" class="hidden lg:flex lg:items-center lg:gap-1">
                    <Link
                        v-for="item in navItems"
                        :key="item.routeName"
                        :href="item.href()"
                        :class="[
                            'inline-flex min-h-11 items-center whitespace-nowrap rounded-lg px-3 text-sm transition-colors',
                            isCurrentRoute(item.routeName)
                                ? 'font-bold text-[#1E4325] underline decoration-[#4F7B2C] decoration-2 underline-offset-8'
                                : 'font-medium text-[#4A5D4D] hover:bg-[#F7F5EE] hover:text-[#1B2E1E]',
                        ]"
                    >
                        {{ item.label }}
                    </Link>
                </nav>

                <div class="hidden shrink-0 items-center gap-2 lg:flex">
                    <template v-if="authUser">
                        <Link
                            :href="route('dashboard')"
                            class="inline-flex min-h-11 items-center justify-center whitespace-nowrap rounded-xl bg-[#1E4325] px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-[#16331C]"
                        >
                            Dashboard
                        </Link>
                        <button
                            type="button"
                            class="inline-flex min-h-11 items-center justify-center whitespace-nowrap rounded-xl border border-[#D6DFCE] bg-[#F7F5EE] px-4 py-2 text-sm font-semibold text-[#1B2E1E] transition-colors hover:bg-[#E5EEDC]"
                            @click="logout"
                        >
                            Keluar
                        </button>
                    </template>
                    <template v-else>
                        <Link
                            :href="route('login')"
                            class="inline-flex min-h-11 items-center justify-center whitespace-nowrap rounded-xl border border-[#D6DFCE] bg-[#FFFFFF] px-4 py-2 text-sm font-semibold text-[#1B2E1E] transition-colors hover:bg-[#E5EEDC]"
                        >
                            Masuk
                        </Link>
                        <Link
                            :href="route('register')"
                            class="inline-flex min-h-11 items-center justify-center whitespace-nowrap rounded-xl bg-[#1E4325] px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-[#16331C]"
                        >
                            Daftar
                        </Link>
                    </template>
                </div>

                <!-- Mobile Menu Toggle -->
                <button
                    ref="mobileToggleRef"
                    type="button"
                    class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-xl border border-[#D6DFCE] bg-[#F7F5EE] text-[#1B2E1E] transition-colors hover:bg-[#E5EEDC] lg:hidden"
                    :aria-expanded="mobileMenuOpen ? 'true' : 'false'"
                    aria-controls="mobile-navigation-drawer"
                    aria-label="Buka menu navigasi"
                    @click="openMobileMenu"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>
            </div>
        </header>

        <!-- Mobile Drawer -->
        <div
            v-if="mobileMenuOpen"
            id="mobile-navigation-drawer"
            role="dialog"
            aria-modal="true"
            aria-label="Menu navigasi ReServe"
            class="fixed inset-0 z-50 flex justify-end bg-[#1B2E1E]/40 lg:hidden"
            @click.self="closeMobileMenu"
        >
            <div class="flex h-full w-full max-w-xs flex-col justify-between bg-[#FFFFFF] p-5 shadow-xl">
                <div>
                    <div class="flex items-center justify-between border-b border-[#D6DFCE] pb-4">
                        <span class="text-lg font-extrabold text-[#1E4325]">ReServe</span>
                        <button
                            ref="mobileCloseRef"
                            type="button"
                            class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-xl border border-[#D6DFCE] text-[#1B2E1E] hover:bg-[#F7F5EE]"
                            aria-label="Tutup menu navigasi"
                            @click="closeMobileMenu"
                        >
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" d="M6 6l12 12M18 6l-12 12" />
                            </svg>
                        </button>
                    </div>

                    <nav aria-label="Navigasi seluler" class="mt-4 flex flex-col gap-1">
                        <Link
                            v-for="item in navItems"
                            :key="item.routeName"
                            :href="item.href()"
                            :class="[
                                'flex min-h-11 items-center rounded-xl px-3.5 text-base transition-colors',
                                isCurrentRoute(item.routeName)
                                    ? 'bg-[#E5EEDC] font-bold text-[#1E4325]'
                                    : 'font-medium text-[#1B2E1E] hover:bg-[#F7F5EE]',
                            ]"
                            @click="mobileMenuOpen = false"
                        >
                            {{ item.label }}
                        </Link>
                    </nav>
                </div>

                <div class="space-y-2 border-t border-[#D6DFCE] pt-4">
                    <template v-if="authUser">
                        <Link
                            :href="route('dashboard')"
                            class="flex min-h-11 w-full items-center justify-center rounded-xl bg-[#1E4325] px-4 py-3 text-sm font-semibold text-white hover:bg-[#16331C]"
                            @click="mobileMenuOpen = false"
                        >
                            Dashboard ({{ authUser.role_label }})
                        </Link>
                        <button
                            type="button"
                            class="flex min-h-11 w-full items-center justify-center rounded-xl border border-[#D6DFCE] bg-[#F7F5EE] px-4 py-3 text-sm font-semibold text-[#1B2E1E]"
                            @click="logout"
                        >
                            Keluar
                        </button>
                    </template>
                    <template v-else>
                        <Link
                            :href="route('login')"
                            class="flex min-h-11 w-full items-center justify-center rounded-xl border border-[#D6DFCE] bg-[#FFFFFF] px-4 py-3 text-sm font-semibold text-[#1B2E1E] hover:bg-[#E5EEDC]"
                            @click="mobileMenuOpen = false"
                        >
                            Masuk
                        </Link>
                        <Link
                            :href="route('register')"
                            class="flex min-h-11 w-full items-center justify-center rounded-xl bg-[#1E4325] px-4 py-3 text-sm font-semibold text-white hover:bg-[#16331C]"
                            @click="mobileMenuOpen = false"
                        >
                            Daftar Akun
                        </Link>
                    </template>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <main id="main-content" class="flex-1">
            <slot />
        </main>

        <!-- Footer -->
        <footer class="mt-16 bg-[#1E4325] text-[#F7F5EE]">
            <div class="mx-auto grid max-w-6xl gap-10 px-4 py-12 sm:px-6 md:grid-cols-12">
                <div class="md:col-span-5">
                    <p class="text-xl font-extrabold tracking-tight text-white">ReServe</p>
                    <p class="mt-3 max-w-sm text-sm leading-relaxed text-[#E5EEDC]">
                        Platform marketplace makanan surplus yang mempertemukan pelaku usaha kuliner dengan konsumen untuk mengurangi makanan layak konsumsi yang terbuang.
                    </p>
                </div>

                <div class="md:col-span-3">
                    <h2 class="text-sm font-bold text-white">Jelajah Halaman</h2>
                    <ul class="mt-3 space-y-1.5 text-sm">
                        <li v-for="item in navItems" :key="item.routeName">
                            <Link
                                :href="item.href()"
                                class="inline-flex min-h-11 items-center text-[#E5EEDC] underline-offset-4 hover:text-white hover:underline"
                            >
                                {{ item.label }}
                            </Link>
                        </li>
                    </ul>
                </div>

                <div class="md:col-span-4">
                    <h2 class="text-sm font-bold text-white">Informasi Operasional</h2>
                    <ul class="mt-3 space-y-2.5 text-sm leading-relaxed text-[#E5EEDC]">
                        <li>Pengambilan pesanan dilakukan langsung di lokasi mitra (bukan layanan antar).</li>
                        <li>Pendaftaran calon mitra gratis melalui proses survei dan verifikasi kelayakan.</li>
                        <li>Zona waktu operasional: Asia/Pontianak (WIB).</li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-[#FFFFFF]/15">
                <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-2 px-4 py-4 text-xs text-[#E5EEDC] sm:px-6">
                    <span>ReServe (Surplus Food Marketplace)</span>
                    <span>Mengurangi limbah pangan layak konsumsi melalui Food Rescue.</span>
                </div>
            </div>
        </footer>
    </div>
</template>
