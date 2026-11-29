<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';

defineProps({
    impact: {
        type: Object,
        required: true,
    },
    leaderboard: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <Head title="Food Rescue & Leaderboard" />

    <PublicLayout>
        <section class="mx-auto max-w-6xl px-4 pt-10 pb-8 sm:px-6">
            <div class="max-w-3xl">
                <h1 class="text-3xl font-extrabold tracking-tight text-[#1B2E1E] sm:text-4xl">
                    Food Rescue Impact dan Leaderboard
                </h1>
                <p class="mt-3 text-base leading-relaxed text-[#4A5D4D]">
                    Seluruh angka di halaman ini dihitung langsung dari pesanan berstatus <strong>Selesai</strong> (berhasil diambil di lokasi mitra). ReServe tidak mencantumkan estimasi berat kilogram atau emisi karbon sebelum ada metode pengukuran yang tervalidasi.
                </p>
            </div>

            <!-- Angka Nyata Database -->
            <div class="mt-8 grid gap-4 sm:grid-cols-3">
                <div class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6">
                    <p class="text-xs font-bold text-[#4A5D4D]">Pesanan Food Rescue Selesai</p>
                    <p class="mt-2 text-4xl font-extrabold text-[#1E4325]">{{ impact.completed_orders }}</p>
                    <p class="mt-1.5 text-xs text-[#4A5D4D]">Total transaksi pengambilan yang telah divalidasi selesai.</p>
                </div>

                <div class="rounded-3xl border border-[#D6DFCE] bg-[#E5EEDC] p-6">
                    <p class="text-xs font-bold text-[#1E4325]">Unit / Paket Terselamatkan</p>
                    <p class="mt-2 text-4xl font-extrabold text-[#1B2E1E]">{{ impact.rescued_units }}</p>
                    <p class="mt-1.5 text-xs text-[#4A5D4D]">Akumulasi kuantitas paket atau porsi dari pesanan berstatus Selesai.</p>
                </div>

                <div class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6">
                    <p class="text-xs font-bold text-[#4A5D4D]">Mitra Terlibat (Pesanan Selesai)</p>
                    <p class="mt-2 text-4xl font-extrabold text-[#1E4325]">{{ impact.participating_merchants }}</p>
                    <p class="mt-1.5 text-xs text-[#4A5D4D]">Mitra kuliner yang minimal telah menyelesaikan satu pesanan Food Rescue.</p>
                </div>
            </div>
        </section>

        <!-- Leaderboard -->
        <section class="mx-auto max-w-6xl px-4 pb-8 sm:px-6">
            <div class="rounded-3xl border border-[#D6DFCE] bg-[#FFFFFF] p-6 sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-extrabold text-[#1B2E1E]">
                            Food Rescue Leaderboard
                        </h2>
                        <p class="mt-1 text-sm text-[#4A5D4D]">
                            Peringkat disusun berdasarkan <strong>jumlah pesanan selesai terbanyak</strong>, bukan nominal uang yang dibelanjakan.
                        </p>
                    </div>
                    <Link
                        :href="route('catalog.index')"
                        class="inline-flex min-h-11 items-center rounded-xl bg-[#1E4325] px-5 text-sm font-semibold text-white hover:bg-[#16331C]"
                    >
                        Ikut Selamatkan Makanan
                    </Link>
                </div>

                <div v-if="leaderboard.length === 0" class="mt-6 rounded-2xl border border-[#D6DFCE] bg-[#F7F5EE] p-8 text-center">
                    <h3 class="text-base font-bold text-[#1B2E1E]">Belum ada pesanan selesai yang tercatat</h3>
                    <p class="mx-auto mt-1.5 max-w-md text-xs leading-relaxed text-[#4A5D4D]">
                        Peringkat Food Rescue akan muncul secara otomatis setelah ada pesanan yang dibayar, diproses mitra, dan divalidasi selesai saat pengambilan.
                    </p>
                </div>

                <div v-else class="mt-6 overflow-x-auto">
                    <table class="w-full min-w-[480px] border-collapse text-left text-sm">
                        <thead>
                            <tr class="border-b border-[#D6DFCE] text-xs font-bold text-[#4A5D4D]">
                                <th class="py-3 pr-4">Peringkat</th>
                                <th class="py-3 pr-4">Nama Pengguna</th>
                                <th class="py-3 pr-4">Pesanan Selesai</th>
                                <th class="py-3">Total Paket / Porsi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#D6DFCE]">
                            <tr v-for="entry in leaderboard" :key="entry.rank">
                                <td class="py-3.5 pr-4 font-extrabold text-[#1E4325]">#{{ entry.rank }}</td>
                                <td class="py-3.5 pr-4 font-bold text-[#1B2E1E]">{{ entry.name }}</td>
                                <td class="py-3.5 pr-4 font-bold text-[#1E4325]">{{ entry.completed_orders }} pesanan</td>
                                <td class="py-3.5 text-[#4A5D4D]">{{ entry.rescued_units }} unit</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
