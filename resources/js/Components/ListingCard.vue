<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    listing: {
        type: Object,
        required: true,
    },
});

const formatPrice = (amount) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(amount);
};
</script>

<template>
    <article class="flex h-full flex-col overflow-hidden rounded-2xl border border-[#D6DFCE] bg-[#FFFFFF] transition-shadow hover:shadow-md">
        <div class="relative bg-[#F7F5EE]">
            <img
                :src="listing.image"
                :alt="`${listing.title} dari ${listing.merchant_name}`"
                width="720"
                height="480"
                loading="lazy"
                class="aspect-[3/2] w-full object-cover"
            />
            <div class="absolute top-3 left-3 right-3 flex items-start justify-between gap-2">
                <span
                    :class="[
                        'rounded-lg px-2.5 py-1 text-xs font-semibold shadow-xs',
                        listing.sales_model === 'surprise_bag'
                            ? 'bg-[#1E4325] text-white'
                            : 'border border-[#1E4325]/25 bg-[#E5EEDC] text-[#1E4325]',
                    ]"
                >
                    {{ listing.sales_model_label }}
                </span>
                <span
                    v-if="listing.is_demo"
                    class="rounded-lg border border-[#D6DFCE] bg-[#FFFFFF] px-2 py-0.5 text-[11px] font-semibold text-[#4A5D4D]"
                >
                    Sampel
                </span>
            </div>
        </div>

        <div class="flex flex-1 flex-col justify-between p-5">
            <div>
                <p class="text-xs font-semibold text-[#4A5D4D]">
                    {{ listing.merchant_name }} &middot; {{ listing.district }}
                </p>
                <h3 class="mt-1.5 text-lg font-bold leading-snug text-[#1B2E1E]">
                    {{ listing.title }}
                </h3>
                <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-[#4A5D4D]">
                    {{ listing.description }}
                </p>
            </div>

            <div class="mt-5 border-t border-[#D6DFCE] pt-4">
                <div class="flex items-baseline justify-between gap-2">
                    <span class="text-xl font-extrabold text-[#1E4325]">
                        {{ formatPrice(listing.price) }}
                    </span>
                    <span class="text-xs font-semibold text-[#4A5D4D]">
                        Tersisa {{ listing.stock }}
                    </span>
                </div>
                <p class="mt-1.5 text-xs text-[#4A5D4D]">
                    Jam ambil: {{ listing.pickup_window }}
                </p>

                <Link
                    :href="route('catalog.show', listing.id)"
                    class="mt-4 inline-flex min-h-11 w-full items-center justify-center rounded-xl border border-[#1E4325] bg-[#FFFFFF] px-4 py-2.5 text-sm font-semibold text-[#1E4325] transition-colors hover:bg-[#E5EEDC] active:bg-[#D5E4C6]"
                >
                    Lihat Rincian
                </Link>
            </div>
        </div>
    </article>
</template>
