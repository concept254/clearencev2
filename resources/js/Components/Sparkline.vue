<script setup>
import { computed } from 'vue';

const props = defineProps({ values: Array, color: { type: String, default: '#1a7fb0' }, width: { type: Number, default: 120 }, height: { type: Number, default: 36 } });
const points = computed(() => {
    const max = Math.max(1, ...props.values);
    const step = props.width / Math.max(1, props.values.length - 1);
    return props.values.map((v, i) => `${(i * step).toFixed(1)},${(props.height - 3 - (v / max) * (props.height - 6)).toFixed(1)}`).join(' ');
});
</script>

<template>
    <svg :viewBox="`0 0 ${width} ${height}`" :width="width" :height="height" aria-hidden="true">
        <polyline :points="points" fill="none" :stroke="color" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
    </svg>
</template>
