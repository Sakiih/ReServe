<script setup>
import { computed } from 'vue';

const props = defineProps({
    status: {
        type: String,
        required: true,
    },
    label: {
        type: String,
        required: true,
    },
});

const styleClass = computed(() => {
    switch (props.status) {
        case 'approved':
        case 'completed':
        case 'active':
        case 'verified':
            return 'border-[#1E4325]/25 bg-[#E5EEDC] text-[#1E4325]';
        case 'paid':
        case 'processing':
        case 'ready_for_pickup':
        case 'in_survey':
            return 'border-[#4F7B2C]/35 bg-[#F2F7EB] text-[#1B2E1E]';
        case 'pending_payment':
        case 'pending_verification':
        case 'needs_revision':
            return 'border-[#B45309]/30 bg-[#FEF3C7] text-[#78350F]';
        case 'rejected':
        case 'cancelled':
        case 'refunded':
        case 'inactive':
            return 'border-[#991B1B]/25 bg-[#FEE2E2] text-[#7F1D1D]';
        default:
            return 'border-[#D6DFCE] bg-[#F7F5EE] text-[#4A5D4D]';
    }
});
</script>

<template>
    <span
        :class="[
            'inline-flex items-center rounded-lg border px-2.5 py-1 text-xs font-semibold whitespace-nowrap',
            styleClass,
        ]"
    >
        {{ label }}
    </span>
</template>
