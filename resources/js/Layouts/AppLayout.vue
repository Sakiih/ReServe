<script setup>
import { ref, computed, onMounted, onBeforeUnmount, nextTick } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';

defineProps({
    title: {
        type: String,
        default: 'Dashboard',
    },
});

const page = usePage();
const user = computed(() => page.props.auth?.user);
const flash = computed(() => page.props.flash || {});

const sidebarCollapsed = ref(false);
const mobileDrawerOpen = ref(false);
const mobileTriggerRef = ref(null);
const mobileCloseRef = ref(null);

const navGroups = computed(() => {
    const role = user.value?.role;
    const primary = [];

    const pushIfRouteExists = (item) => {
        if (route().has(item.routeName)) {
            primary.push(item);
        }
    };

    if (role === 'customer') {
        pushIfRouteExists({ label: 'Ringkasan', routeName: 'customer.dashboard', icon: 'home' });
        pushIfRouteExists({ label: 'Pesanan Saya', routeName: 'customer.orders.index', icon: 'bag' });
        pushIfRouteExists({ label: 'Daftar Mitra', routeName: 'customer.merchant-application.index', icon: 'store' });
    } else if (role === 'merchant') {
        pushIfRouteExists({ label: 'Ringkasan Mitra', routeName: 'merchant.dashboard', icon: 'home' });
        pushIfRouteExists({ label: 'Pesanan & Ambil', routeName: 'merchant.orders.index', icon: 'bag' });
        pushIfRouteExists({ label: 'Listing Makanan', routeName: 'merchant.listings.index', icon: 'box' });
        pushIfRouteExists({ label: 'Profil & Model', routeName: 'merchant.profile.edit', icon: 'store' });
    } else if (role === 'admin') {
        pushIfRouteExists({ label: 'Operasional', routeName: 'admin.dashboard', icon: 'home' });
        pushIfRouteExists({ label: 'Pengajuan Mitra', routeName: 'admin.applications.index', icon: 'store' });
        pushIfRouteExists({ label: 'Kategori Makanan', routeName: 'admin.categories.index', icon: 'box' });
        pushIfRouteExists({ label: 'Pengguna & Mitra', routeName: 'admin.users.index', icon: 'users' });
        pushIfRouteExists({ label: 'Pantau Pesanan', routeName: 'admin.orders.index', icon: 'bag' });
    } else if (role === 'super_admin') {
        pushIfRouteExists({ label: 'Tata Kelola', routeName: 'super-admin.dashboard', icon: 'home' });
        pushIfRouteExists({ label: 'Kelola Admin', routeName: 'super-admin.admin-users.index', icon: 'users' });
        pushIfRouteExists({ label: 'Pengaturan Sistem', routeName: 'super-admin.settings.index', icon: 'settings' });
        pushIfRouteExists({ label: 'Audit Log', routeName: 'super-admin.audit-logs.index', icon: 'log' });
        pushIfRouteExists({ label: 'Panel Operasional', routeName: 'admin.dashboard', icon: 'store' });
    }

    const secondary = [
        { label: 'Katalog Publik', routeName: 'catalog.index', icon: 'catalog' },
    ];

    if (route().has('food-rescue')) {
        secondary.push({ label: 'Food Rescue', routeName: 'food-rescue', icon: 'leaf' });
    }

    secondary.push({ label: 'Profil Akun', routeName: 'profile.edit', icon: 'user' });

    return [
        { heading: 'Area Kerja', items: primary },
        { heading: 'Umum & Akun', items: secondary },
    ];
});

const isActive = (routeName) => {
    try {
        return route().current(routeName) || route().current(`${routeName}.*`);
    } catch {
        return false;
    }
};

const iconPath = (name) => {
    switch (name) {
        case 'home':
            return 'M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5Z';
        case 'bag':
            return 'M6 8V6a6 6 0 1 1 12 0v2m-14 0h16l-1.2 12a1 1 0 0 1-1 .9H6.2a1 1 0 0 1-1-.9L4 8Z';
        case 'store':
            return 'M4 10V7l2-3h12l2 3v3a3 3 0 0 1-4 2.8A3 3 0 0 1 12 10a3 3 0 0 1-4 2.8A3 3 0 0 1 4 10Zm1 3v7h14v-7';
        case 'box':
            return 'M4 7l8-4 8 4v10l-8 4-8-4V7Zm0 0l8 4m0 0l8-4m-8 4v10';
        case 'users':
            return 'M16 19v-1a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v1m18 0v-1a4 4 0 0 0-3-3.87M13 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Zm4 3a3 3 0 1 0 0-6';
        case 'settings':
            return 'M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm7.4-2.5a7.5 7.5 0 0 0 0-1l1.8-1.4-1.8-3-2.1.8a7.4 7.4 0 0 0-.9-.5L16 5h-4l-.4 2.4a7.4 7.4 0 0 0-.9.5l-2.1-.8-1.8 3 1.8 1.4a7.5 7.5 0 0 0 0 1l-1.8 1.4 1.8 3 2.1-.8c.3.2.6.4.9.5L12 19h4l.4-2.4c.3-.1.6-.3.9-.5l2.1.8 1.8-3-1.8-1.4Z';
        case 'log':
            return 'M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2m-6 7h6m-6 4h4';
        case 'catalog':
            return 'M4 6h16M4 12h16M4 18h10';
        case 'leaf':
            return 'M6 18C6 10 11 5 19 5c0 8-5 13-13 13Zm0 0l6-6';
        default:
            return 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-7 8a7 7 0 0 1 14 0';
    }
};

const openMobileDrawer = async () => {
    mobileDrawerOpen.value = true;
    await nextTick();
    mobileCloseRef.value?.focus();
};

const closeMobileDrawer = async () => {
    if (!mobileDrawerOpen.value) return;
    mobileDrawerOpen.value = false;
    await nextTick();
    mobileTriggerRef.value?.focus();
};

const handleEscape = (event) => {
    if (event.key === 'Escape' && mobileDrawerOpen.value) {
        closeMobileDrawer();
    }
};

const logout = () => {
    router.post(route('logout'));
};

onMounted(() => {
    window.addEventListener('keydown', handleEscape);
});

onBeforeUnmount(() => {
    window.removeEventListener('keydown', handleEscape);
});
</script>

<template>
    <div class="min-h-screen bg-[#F7F5EE] text-[#1B2E1E]">
        <a
            href="#app-main-content"
            class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-xl focus:bg-[#1E4325] focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white"
        >
            Lewati ke isi utama
        </a>

        <div class="flex min-h-screen">
            <!-- Desktop Sidebar -->
            <aside
                :class="[
                    'hidden shrink-0 flex-col justify-between border-r border-[#D6DFCE] bg-[#FFFFFF] transition-[width] duration-150 lg:flex',
                    sidebarCollapsed ? 'w-20' : 'w-64',
                ]"
            >
                <div>
                    <div class="flex items-center justify-between border-b border-[#D6DFCE] px-4 py-4">
                        <Link
                            :href="route('home')"
                            :aria-label="sidebarCollapsed ? 'Beranda ReServe' : undefined"
                            class="inline-flex min-h-11 items-center gap-2.5 rounded-lg px-1"
                        >
                            <svg class="h-7 w-7 shrink-0 text-[#1E4325]" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                                <rect x="2" y="2" width="24" height="24" rx="7" fill="#E5EEDC" stroke="#1E4325" stroke-width="1.75" />
                                <path d="M9 17.5C9 12.8 12.6 9.5 18.5 9.5C18.5 15.2 15.2 18.5 10.5 18.5" stroke="#1E4325" stroke-width="2" stroke-linecap="round" />
                                <path d="M9.5 18.5L14.5 13.5" stroke="#4F7B2C" stroke-width="2" stroke-linecap="round" />
                            </svg>
                            <span v-if="!sidebarCollapsed" class="text-lg font-extrabold tracking-tight text-[#1E4325]">
                                ReServe
                            </span>
                        </Link>

                        <button
                            type="button"
                            class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-xl border border-[#D6DFCE] bg-[#F7F5EE] text-[#1B2E1E] hover:bg-[#E5EEDC]"
                            :aria-expanded="sidebarCollapsed ? 'false' : 'true'"
                            :aria-label="sidebarCollapsed ? 'Lebarkan menu samping' : 'Perkecil menu samping'"
                            @click="sidebarCollapsed = !sidebarCollapsed"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path v-if="sidebarCollapsed" stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                <path v-else stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                    </div>

                    <nav aria-label="Navigasi ruang kerja" class="space-y-5 p-3">
                        <div v-for="group in navGroups" :key="group.heading">
                            <p
                                v-if="!sidebarCollapsed"
                                class="px-3 pb-1.5 text-[11px] font-bold tracking-wide text-[#4A5D4D]"
                            >
                                {{ group.heading }}
                            </p>
                            <ul class="space-y-1">
                                <li v-for="item in group.items" :key="item.routeName">
                                    <Link
                                        :href="route(item.routeName)"
                                        :aria-label="sidebarCollapsed ? item.label : undefined"
                                        :title="sidebarCollapsed ? item.label : undefined"
                                        :class="[
                                            'flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm transition-colors',
                                            sidebarCollapsed ? 'justify-center' : '',
                                            isActive(item.routeName)
                                                ? 'border border-[#1E4325] bg-[#1E4325] font-bold text-white'
                                                : 'font-medium text-[#1B2E1E] hover:bg-[#E5EEDC]/70 active:bg-[#E5EEDC]',
                                        ]"
                                    >
                                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" :d="iconPath(item.icon)" />
                                        </svg>
                                        <span v-if="!sidebarCollapsed" class="truncate">{{ item.label }}</span>
                                    </Link>
                                </li>
                            </ul>
                        </div>
                    </nav>
                </div>

                <div class="border-t border-[#D6DFCE] p-3">
                    <div v-if="!sidebarCollapsed && user" class="mb-2.5 rounded-xl bg-[#F7F5EE] px-3 py-2.5">
                        <p class="truncate text-sm font-bold text-[#1B2E1E]">{{ user.name }}</p>
                        <p class="truncate text-xs text-[#4A5D4D]">{{ user.role_label }}</p>
                    </div>
                    <button
                        type="button"
                        :aria-label="sidebarCollapsed ? 'Keluar akun' : undefined"
                        :class="[
                            'flex min-h-11 w-full items-center gap-2.5 rounded-xl border border-[#D6DFCE] bg-[#FFFFFF] px-3 text-sm font-semibold text-[#1B2E1E] hover:bg-[#FEE2E2] hover:text-[#7F1D1D]',
                            sidebarCollapsed ? 'justify-center' : '',
                        ]"
                        @click="logout"
                    >
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3" />
                        </svg>
                        <span v-if="!sidebarCollapsed">Keluar</span>
                    </button>
                </div>
            </aside>

            <!-- Content Shell -->
            <div class="flex min-w-0 flex-1 flex-col">
                <header class="sticky top-0 z-20 border-b border-[#D6DFCE] bg-[#FFFFFF]">
                    <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3 sm:px-6">
                        <div class="flex min-w-0 items-center gap-3">
                            <button
                                ref="mobileTriggerRef"
                                type="button"
                                class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-xl border border-[#D6DFCE] bg-[#F7F5EE] text-[#1B2E1E] hover:bg-[#E5EEDC] lg:hidden"
                                :aria-expanded="mobileDrawerOpen ? 'true' : 'false'"
                                aria-controls="app-mobile-drawer"
                                aria-label="Buka menu ruang kerja"
                                @click="openMobileDrawer"
                            >
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
                                </svg>
                            </button>

                            <div class="min-w-0">
                                <p class="truncate text-base font-extrabold text-[#1B2E1E] sm:text-lg">{{ title }}</p>
                                <p v-if="user" class="truncate text-xs text-[#4A5D4D]">
                                    Masuk sebagai {{ user.name }} ({{ user.role_label }})
                                </p>
                            </div>
                        </div>

                        <div class="flex shrink-0 items-center gap-2">
                            <Link
                                :href="route('home')"
                                class="inline-flex min-h-11 items-center rounded-xl border border-[#D6DFCE] bg-[#F7F5EE] px-3.5 text-xs font-semibold text-[#1B2E1E] hover:bg-[#E5EEDC] sm:text-sm"
                            >
                                Halaman Publik
                            </Link>
                        </div>
                    </div>
                </header>

                <!-- Mobile Drawer -->
                <div
                    v-if="mobileDrawerOpen"
                    id="app-mobile-drawer"
                    role="dialog"
                    aria-modal="true"
                    aria-label="Menu navigasi ruang kerja"
                    class="fixed inset-0 z-50 flex bg-[#1B2E1E]/40 lg:hidden"
                    @click.self="closeMobileDrawer"
                >
                    <div class="flex h-full w-full max-w-xs flex-col justify-between bg-[#FFFFFF] p-5 shadow-xl">
                        <div class="overflow-y-auto">
                            <div class="flex items-center justify-between border-b border-[#D6DFCE] pb-4">
                                <span class="text-lg font-extrabold text-[#1E4325]">ReServe</span>
                                <button
                                    ref="mobileCloseRef"
                                    type="button"
                                    class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-xl border border-[#D6DFCE] text-[#1B2E1E] hover:bg-[#F7F5EE]"
                                    aria-label="Tutup menu ruang kerja"
                                    @click="closeMobileDrawer"
                                >
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" d="M6 6l12 12M18 6l-12 12" />
                                    </svg>
                                </button>
                            </div>

                            <nav aria-label="Navigasi seluler ruang kerja" class="mt-4 space-y-5">
                                <div v-for="group in navGroups" :key="group.heading">
                                    <p class="px-3 pb-1 text-xs font-bold text-[#4A5D4D]">{{ group.heading }}</p>
                                    <ul class="space-y-1">
                                        <li v-for="item in group.items" :key="item.routeName">
                                            <Link
                                                :href="route(item.routeName)"
                                                :class="[
                                                    'flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm',
                                                    isActive(item.routeName)
                                                        ? 'bg-[#1E4325] font-bold text-white'
                                                        : 'font-medium text-[#1B2E1E] hover:bg-[#F7F5EE]',
                                                ]"
                                                @click="mobileDrawerOpen = false"
                                            >
                                                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" :d="iconPath(item.icon)" />
                                                </svg>
                                                <span>{{ item.label }}</span>
                                            </Link>
                                        </li>
                                    </ul>
                                </div>
                            </nav>
                        </div>

                        <div class="border-t border-[#D6DFCE] pt-4">
                            <button
                                type="button"
                                class="flex min-h-11 w-full items-center justify-center rounded-xl border border-[#D6DFCE] bg-[#F7F5EE] px-4 text-sm font-semibold text-[#1B2E1E] hover:bg-[#FEE2E2] hover:text-[#7F1D1D]"
                                @click="logout"
                            >
                                Keluar Akun
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Main Area -->
                <main id="app-main-content" class="mx-auto w-full max-w-6xl flex-1 px-4 py-6 sm:px-6 sm:py-8">
                    <div
                        v-if="flash.success"
                        role="status"
                        class="mb-6 rounded-2xl border border-[#4F7B2C]/35 bg-[#E5EEDC] px-4 py-3 text-sm font-semibold text-[#1E4325]"
                    >
                        {{ flash.success }}
                    </div>
                    <div
                        v-if="flash.error"
                        role="alert"
                        class="mb-6 rounded-2xl border border-[#991B1B]/30 bg-[#FEE2E2] px-4 py-3 text-sm font-semibold text-[#7F1D1D]"
                    >
                        {{ flash.error }}
                    </div>

                    <slot />
                </main>
            </div>
        </div>
    </div>
</template>
