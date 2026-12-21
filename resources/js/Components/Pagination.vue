<script setup>
import { Link } from '@inertiajs/vue3';
defineProps({ links: { type: Array, default: () => [] } });
</script>

<template>
    <nav v-if="links.length > 3" class="mt-4 flex flex-wrap items-center gap-1" aria-label="Pagination">
        <template v-for="(l, i) in links" :key="i">
            <Link
                v-if="l.url"
                :href="l.url"
                preserve-scroll
                :class="['rounded-lg border px-3 py-1.5 text-sm', l.active ? 'border-brand-700 bg-brand-700 text-white' : 'border-slate-300 bg-white text-navy hover:bg-brand-50']"
                v-html="l.label"
            />
            <span v-else class="rounded-lg border border-slate-200 px-3 py-1.5 text-sm text-slate-400" v-html="l.label" />
        </template>
    </nav>
</template>
