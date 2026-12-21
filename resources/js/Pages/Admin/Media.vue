<script setup>
import { Head, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import Pagination from '../../Components/Pagination.vue';
import FileDrop from '../../Components/FileDrop.vue';

defineProps({ items: Object });
const form = useForm({ files: [] });
const copied = ref(null);

const upload = () => form.post('/admin/media', { forceFormData: true, preserveScroll: true, onSuccess: () => form.reset() });
function copy(item) {
    navigator.clipboard?.writeText(item.url);
    copied.value = item.id;
    setTimeout(() => (copied.value = null), 1500);
}
const remove = (item) => window.confirm('Delete this file?') && router.delete(`/admin/media/${item.id}`, { preserveScroll: true });
</script>

<template>
    <Head title="Media library" />
    <h1 class="text-2xl font-bold">Media library</h1>
    <p class="mt-1 text-sm">Upload images and documents, then copy the link into page content.</p>

    <form class="card mt-4 max-w-2xl space-y-3 p-5" @submit.prevent="upload">
        <FileDrop v-model="form.files" multiple accept=".jpg,.jpeg,.png,.webp,.gif,.svg,.pdf,.doc,.docx" :error="form.errors.files || form.errors['files.0']" />
        <button class="btn btn-primary btn-sm" :disabled="form.processing || !form.files.length">Upload</button>
    </form>

    <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
        <div v-for="m in items.data" :key="m.id" class="card overflow-hidden">
            <img v-if="m.is_image" :src="m.url" :alt="m.name" class="aspect-square w-full object-cover" loading="lazy" />
            <div v-else class="grid aspect-square place-items-center bg-surface text-xs font-semibold text-slate-500">FILE</div>
            <div class="space-y-2 p-3">
                <p class="truncate text-xs font-medium text-navy" :title="m.name">{{ m.name }}</p>
                <p class="text-[11px]">{{ m.size }}</p>
                <div class="flex gap-1.5">
                    <button class="btn btn-outline btn-sm flex-1" @click="copy(m)">{{ copied === m.id ? 'Copied' : 'Copy link' }}</button>
                    <button class="btn btn-ghost btn-sm text-red-600" @click="remove(m)">✕</button>
                </div>
            </div>
        </div>
    </div>
    <Pagination :links="items.links" />
</template>
