<script setup>
import Flag from './Flag.vue';

// items: [{ name, count, iso? }]
const props = defineProps({ items: Array, color: { type: String, default: '#1a7fb0' } });
const max = Math.max(1, ...props.items.map((i) => i.count));
</script>

<template>
    <ul class="space-y-3">
        <li v-for="i in items" :key="i.name" class="text-sm">
            <div class="mb-1 flex items-center justify-between gap-3">
                <span class="flex min-w-0 items-center gap-2 text-navy"><Flag v-if="i.iso" :iso="i.iso" :size="18" /><span class="truncate">{{ i.name }}</span></span>
                <span class="font-semibold text-navy">{{ i.count }}</span>
            </div>
            <div class="h-2 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full transition-all duration-700" :style="{ width: (i.count / max) * 100 + '%', background: color }"></div></div>
        </li>
        <li v-if="!items.length" class="text-sm text-slate-500">No data yet.</li>
    </ul>
</template>
