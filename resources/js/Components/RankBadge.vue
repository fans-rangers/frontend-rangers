<script setup>
import { computed } from 'vue';

const props = defineProps({
    rank: {
        type: String,
        default: 'bronze',
    },
});

const config = computed(() => {
    if (props.rank === 'gold') {
        return {
            label: 'Folha de Ouro',
            icon: 'workspace_premium',
            classes: 'bg-primary/15 text-primary border border-primary/30',
        };
    }
    if (props.rank === 'silver') {
        return {
            label: 'Folha de Prata',
            icon: 'shield',
            classes: 'bg-secondary-container/70 text-secondary border border-secondary/30',
        };
    }
    return {
        label: 'Folha de Bronze',
        icon: 'eco',
        classes: 'bg-tertiary-container/60 text-on-tertiary-container border border-on-tertiary-container/30',
    };
});
</script>

<template>
    <span :class="['inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-semibold', config.classes]">
        <span class="material-symbols-outlined text-[13px] material-symbols-filled">{{ config.icon }}</span>
        <span>{{ config.label }}</span>
    </span>
</template>
