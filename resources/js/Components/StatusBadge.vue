<script setup>
defineProps({ label: String, color: { type: String, default: 'sky' } });
// Full class strings so Tailwind can see them.
const map = {
    sky: 'bg-sky-100 text-sky-800',
    amber: 'bg-amber-100 text-amber-800',
    blue: 'bg-blue-100 text-blue-800',
    green: 'bg-green-100 text-green-800',
    red: 'bg-red-100 text-red-800',
};
</script>

<template>
    <span :class="['inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold', map[color] || map.sky]">{{ label }}</span>
</template>
