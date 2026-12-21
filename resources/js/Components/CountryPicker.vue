<script setup>
import { ref, computed } from 'vue';
import { countries, iso } from '../data/countries';
import Flag from './Flag.vue';

const props = defineProps({ modelValue: String, placeholder: { type: String, default: 'Select your country' }, error: Boolean });
const emit = defineEmits(['update:modelValue']);

const open = ref(false);
const q = ref('');
const list = computed(() => {
    const t = q.value.trim().toLowerCase();
    return t ? countries.filter((c) => c[1].toLowerCase().includes(t)) : countries;
});
function pick(c) {
    emit('update:modelValue', c[1]);
    open.value = false;
    q.value = '';
}
</script>

<template>
    <div class="relative">
        <button type="button" :class="['input flex items-center justify-between gap-2 text-left', error ? 'input-error' : '']" @click="open = !open">
            <span v-if="modelValue" class="flex items-center gap-2"><Flag :iso="iso(modelValue)" :size="20" />{{ modelValue }}</span>
            <span v-else class="text-slate-400">{{ placeholder }}</span>
            <svg viewBox="0 0 24 24" class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6" /></svg>
        </button>
        <div v-if="open" class="absolute z-20 mt-1 w-full rounded-xl border border-slate-200 bg-white p-2 shadow-lg">
            <input v-model="q" class="input mb-2" placeholder="Search..." autofocus />
            <ul class="max-h-60 overflow-y-auto">
                <li v-for="c in list" :key="c[0]">
                    <button type="button" class="flex w-full items-center gap-2 rounded-lg px-2 py-1.5 text-left text-sm text-navy hover:bg-brand-50" @click="pick(c)">
                        <Flag :iso="c[0]" :size="20" /> {{ c[1] }}
                    </button>
                </li>
                <li v-if="!list.length" class="px-2 py-2 text-sm text-slate-500">No match</li>
            </ul>
        </div>
    </div>
</template>
