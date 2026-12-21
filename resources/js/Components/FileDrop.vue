<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
    modelValue: { default: null },          // File | File[] | null
    multiple: Boolean,
    label: String,
    help: String,
    required: Boolean,
    error: String,
    accept: { type: String, default: '.pdf,.jpg,.jpeg,.png,.webp' },
});
const emit = defineEmits(['update:modelValue']);

const over = ref(false);
const input = ref(null);

const files = computed(() => (props.multiple ? props.modelValue || [] : props.modelValue ? [props.modelValue] : []));

function add(list) {
    const picked = [...list];
    if (!picked.length) return;
    emit('update:modelValue', props.multiple ? [...files.value, ...picked] : picked[0]);
}
function remove(i) {
    if (props.multiple) emit('update:modelValue', files.value.filter((_, idx) => idx !== i));
    else emit('update:modelValue', null);
}
const size = (f) => (f.size > 1048576 ? (f.size / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(f.size / 1024)) + ' KB');
</script>

<template>
    <div>
        <p v-if="label" class="label">
            {{ label }} <span v-if="required" class="text-red-600">*</span>
        </p>
        <p v-if="help" class="-mt-1 mb-2 text-xs text-slate-500">{{ help }}</p>

        <div
            :class="['cursor-pointer rounded-xl border-2 border-dashed p-4 text-center text-sm transition', over ? 'border-brand-500 bg-brand-50' : error ? 'border-red-300 bg-red-50/40' : 'border-slate-300 bg-white hover:border-brand-400']"
            @click="input.click()"
            @dragover.prevent="over = true"
            @dragleave.prevent="over = false"
            @drop.prevent="over = false; add($event.dataTransfer.files)"
        >
            <p class="font-medium text-navy">Drop {{ multiple ? 'files' : 'a file' }} here or <span class="text-brand-700 underline">browse</span></p>
            <p class="mt-0.5 text-xs text-slate-500">PDF, JPG, PNG up to 8 MB</p>
            <input ref="input" type="file" class="hidden" :multiple="multiple" :accept="accept" @change="add($event.target.files); $event.target.value = ''" />
        </div>

        <ul v-if="files.length" class="mt-2 space-y-1.5">
            <li v-for="(f, i) in files" :key="i" class="flex items-center justify-between gap-3 rounded-lg bg-surface px-3 py-2 text-sm">
                <span class="min-w-0 truncate text-navy">{{ f.name }} <span class="text-xs text-slate-500">({{ size(f) }})</span></span>
                <button type="button" class="text-xs font-semibold text-red-600 hover:underline" @click="remove(i)">Remove</button>
            </li>
        </ul>
        <p v-if="error" class="mt-1 text-xs text-red-600" role="alert">{{ error }}</p>
    </div>
</template>
