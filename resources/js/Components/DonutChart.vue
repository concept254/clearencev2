<script setup>
import { computed } from 'vue';

// items: [{ label, value, color }]  color is one of sky|amber|blue|green|red or a hex value
const props = defineProps({ items: Array, size: { type: Number, default: 180 }, centerLabel: { type: String, default: 'Total' } });
const palette = { sky: '#0ea5e9', amber: '#f59e0b', blue: '#2563eb', green: '#16a34a', red: '#ef4444' };
const R = 15.915; // circumference = 100
const total = computed(() => props.items.reduce((a, i) => a + i.value, 0));
const segments = computed(() => {
    let offset = 25;
    return props.items.filter((i) => i.value > 0).map((i) => {
        const pct = (i.value / total.value) * 100;
        const seg = { ...i, pct, offset, stroke: palette[i.color] || i.color };
        offset -= pct;
        return seg;
    });
});
</script>

<template>
    <div class="flex flex-wrap items-center gap-6">
        <svg viewBox="0 0 42 42" :width="size" :height="size" role="img" aria-label="Distribution">
            <circle cx="21" cy="21" :r="R" fill="none" stroke="#eef2f6" stroke-width="5" />
            <circle v-for="s in segments" :key="s.label" cx="21" cy="21" :r="R" fill="none" :stroke="s.stroke" stroke-width="5"
                    :stroke-dasharray="`${Math.max(0, s.pct - 0.6)} ${100 - Math.max(0, s.pct - 0.6)}`" :stroke-dashoffset="s.offset"><title>{{ s.label }}: {{ s.value }}</title></circle>
            <text x="21" y="20.5" text-anchor="middle" font-size="7" font-weight="800" fill="#0f2a3d">{{ total }}</text>
            <text x="21" y="26" text-anchor="middle" font-size="2.6" fill="#64748b">{{ centerLabel }}</text>
        </svg>
        <ul class="min-w-[9rem] flex-1 space-y-1.5 text-sm">
            <li v-for="i in items.filter((x) => x.value > 0)" :key="i.label" class="flex items-center justify-between gap-3">
                <span class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full" :style="{ background: palette[i.color] || i.color }"></span>{{ i.label }}</span>
                <span class="font-semibold text-navy">{{ i.value }}</span>
            </li>
            <li v-if="!total" class="text-slate-500">No data yet</li>
        </ul>
    </div>
</template>
