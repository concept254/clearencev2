<script setup>
import { computed } from 'vue';

// series: [{ name, color, values: number[] }]
const props = defineProps({ labels: Array, series: Array, height: { type: Number, default: 220 } });
const W = 640;
const H = props.height;
const pad = { l: 34, r: 12, t: 14, b: 26 };

const max = computed(() => {
    const m = Math.max(1, ...props.series.flatMap((s) => s.values));
    const step = Math.pow(10, Math.floor(Math.log10(m)));
    return Math.ceil(m / step) * step;
});
const x = (i) => pad.l + (i * (W - pad.l - pad.r)) / Math.max(1, props.labels.length - 1);
const y = (v) => pad.t + (1 - v / max.value) * (H - pad.t - pad.b);
const line = (s) => s.values.map((v, i) => `${i ? 'L' : 'M'}${x(i).toFixed(1)},${y(v).toFixed(1)}`).join(' ');
const area = (s) => `${line(s)} L${x(s.values.length - 1).toFixed(1)},${H - pad.b} L${x(0).toFixed(1)},${H - pad.b} Z`;
const ticks = computed(() => [0, 0.25, 0.5, 0.75, 1].map((f) => ({ v: Math.round(max.value * f), y: y(max.value * f) })));
</script>

<template>
    <svg :viewBox="`0 0 ${W} ${H}`" class="h-auto w-full" role="img" aria-label="Chart">
        <defs>
            <linearGradient v-for="(s, i) in series" :id="'grad' + i" :key="i" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" :stop-color="s.color" stop-opacity="0.28" />
                <stop offset="100%" :stop-color="s.color" stop-opacity="0" />
            </linearGradient>
        </defs>
        <g>
            <line v-for="t in ticks" :key="t.v" :x1="pad.l" :x2="W - pad.r" :y1="t.y" :y2="t.y" stroke="#e2e8f0" stroke-dasharray="3 4" />
            <text v-for="t in ticks" :key="'t' + t.v" :x="pad.l - 8" :y="t.y + 4" text-anchor="end" font-size="11" fill="#94a3b8">{{ t.v }}</text>
        </g>
        <g v-for="(s, i) in series" :key="s.name">
            <path :d="area(s)" :fill="`url(#grad${i})`" />
            <path :d="line(s)" fill="none" :stroke="s.color" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
            <circle v-for="(v, k) in s.values" :key="k" :cx="x(k)" :cy="y(v)" r="3.5" fill="#fff" :stroke="s.color" stroke-width="2"><title>{{ s.name }} · {{ labels[k] }}: {{ v }}</title></circle>
        </g>
        <text v-for="(l, i) in labels" :key="l + i" :x="x(i)" :y="H - 6" text-anchor="middle" font-size="11" fill="#64748b">{{ l }}</text>
    </svg>
</template>
