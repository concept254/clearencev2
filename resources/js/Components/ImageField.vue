<script setup>
import { computed, onBeforeUnmount, ref, watch } from 'vue';
import { ImagePlus, X } from 'lucide-vue-next';

const props = defineProps({ modelValue: { default: null }, current: String, accept: { type: String, default: 'image/*' }, isImage: { type: Boolean, default: true } });
const emit = defineEmits(['update:modelValue']);
const input = ref(null);
const over = ref(false);
const preview = ref(null);

watch(() => props.modelValue, (f) => {
    if (preview.value) URL.revokeObjectURL(preview.value);
    preview.value = f && props.isImage ? URL.createObjectURL(f) : null;
});
onBeforeUnmount(() => preview.value && URL.revokeObjectURL(preview.value));

const shown = computed(() => preview.value || (props.isImage ? props.current : null));
const pick = (list) => { if (list && list[0]) emit('update:modelValue', list[0]); };
</script>

<template>
    <div>
        <div
            :class="['group relative flex min-h-[9rem] cursor-pointer items-center justify-center overflow-hidden rounded-xl border-2 border-dashed p-3 text-center transition', over ? 'border-brand-500 bg-brand-50' : 'border-slate-300 bg-slate-50 hover:border-brand-400']"
            @click="input.click()" @dragover.prevent="over = true" @dragleave.prevent="over = false" @drop.prevent="over = false; pick($event.dataTransfer.files)"
        >
            <img v-if="shown" :src="shown" alt="" class="max-h-48 rounded-lg object-contain" />
            <div v-else class="text-sm text-slate-500">
                <ImagePlus class="mx-auto mb-1 h-8 w-8 text-slate-400" />
                <p><span class="font-semibold text-brand-700">Click to upload</span> or drag a file here</p>
                <a v-if="current && !isImage" :href="current" target="_blank" class="mt-1 inline-block font-semibold text-brand-700 underline" @click.stop>Current file</a>
            </div>
            <input ref="input" type="file" :accept="accept" class="hidden" @change="pick($event.target.files)" />
        </div>
        <div class="mt-2 flex items-center gap-3 text-xs">
            <span v-if="modelValue" class="truncate font-medium text-green-700">New: {{ modelValue.name }}</span>
            <span v-else-if="current" class="text-slate-500">Current {{ isImage ? 'image' : 'file' }} shown. Upload to replace.</span>
            <button v-if="modelValue" type="button" class="ml-auto inline-flex items-center gap-1 font-semibold text-red-600 hover:underline" @click="emit('update:modelValue', null)"><X class="h-3.5 w-3.5" /> Cancel</button>
        </div>
    </div>
</template>
