<script setup>
import { ref, watch } from 'vue';
import { countries } from '../data/countries';

const props = defineProps({ modelValue: String, error: Boolean, defaultIso: { type: String, default: 'ZA' } });
const emit = defineEmits(['update:modelValue']);

// Split an existing "+27 63 179 2418" back into dial + number when editing.
const sorted = [...countries].sort((a, b) => b[2].length - a[2].length);
function parse(v) {
    const m = (v || '').match(/^\+(\d+)\s*(.*)$/);
    if (!m) return { iso: props.defaultIso, number: v || '' };
    const hit = sorted.find((c) => m[1].startsWith(c[2]));
    return hit ? { iso: hit[0], number: (m[1].slice(hit[2].length) + ' ' + m[2]).trim() } : { iso: props.defaultIso, number: v };
}
const start = parse(props.modelValue);
const code = ref(start.iso);
const number = ref(start.number);

const dial = () => countries.find((c) => c[0] === code.value)?.[2] ?? '27';
function update() {
    const n = number.value.replace(/^0+/, '').trim();
    emit('update:modelValue', n ? `+${dial()} ${n}` : '');
}
watch([code, number], update);
</script>

<template>
    <div class="flex gap-2">
        <select v-model="code" class="input w-36 shrink-0" aria-label="Country dial code">
            <option v-for="c in countries" :key="c[0]" :value="c[0]">{{ c[0] }} +{{ c[2] }}</option>
        </select>
        <input v-model="number" type="tel" inputmode="tel" :class="['input', error ? 'input-error' : '']" placeholder="63 179 2418" autocomplete="tel-national" />
    </div>
</template>
