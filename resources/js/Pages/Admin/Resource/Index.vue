<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { Plus, Pencil, Trash2, Search, Check, Minus, Download } from 'lucide-vue-next';
import Pagination from '../../../Components/Pagination.vue';
import { resourceIcons } from '../../../data/adminIcons';

const props = defineProps({ resource: Object, rows: Object, filters: Object });
const search = ref(props.filters.search || '');
let timer;
watch(search, (v) => {
    clearTimeout(timer);
    timer = setTimeout(() => router.get(`/admin/${props.resource.slug}`, v ? { search: v } : {}, { preserveState: true, replace: true }), 350);
});
const remove = (id) => window.confirm('Delete this item? This cannot be undone.') && router.delete(`/admin/${props.resource.slug}/${id}`, { preserveScroll: true });
const chip = { published: 'bg-green-100 text-green-800', draft: 'bg-amber-100 text-amber-800', super_admin: 'bg-purple-100 text-purple-800', staff: 'bg-blue-100 text-blue-800', applicant: 'bg-slate-100 text-slate-700' };
</script>

<template>
    <Head :title="resource.label" />
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <span class="grid h-12 w-12 place-items-center rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 text-white shadow-lg shadow-brand-500/25"><component :is="resourceIcons[resource.slug]" class="h-6 w-6" /></span>
            <div><h1 class="text-2xl font-extrabold">{{ resource.label }}</h1><p class="text-sm text-slate-500">{{ rows.total }} {{ rows.total === 1 ? 'item' : 'items' }}</p></div>
        </div>
        <div class="flex gap-2">
            <a v-if="resource.slug === 'subscribers'" href="/admin/subscribers/export" class="btn btn-outline"><Download class="h-4 w-4" /> Export CSV</a>
            <Link v-if="!resource.no_create" :href="`/admin/${resource.slug}/create`" class="btn btn-primary"><Plus class="h-4 w-4" /> Add {{ resource.singular.toLowerCase() }}</Link>
        </div>
    </div>

    <div class="relative mt-5 max-w-md"><Search class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" /><input v-model="search" type="search" class="input pl-10" :placeholder="'Search ' + resource.label.toLowerCase() + '...'" /></div>

    <div class="card mt-4 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr><th v-for="c in resource.columns" :key="c.key" class="px-5 py-3.5">{{ c.label }}</th><th class="px-5 py-3.5 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <tr v-for="r in rows.data" :key="r.id" class="transition hover:bg-brand-50/40">
                    <td v-for="(cell, i) in r.cells" :key="i" class="max-w-xs px-5 py-3.5" :class="i === 0 ? 'font-semibold text-navy' : ''">
                        <template v-if="typeof cell === 'boolean'"><Check v-if="cell" class="h-5 w-5 text-green-600" /><Minus v-else class="h-5 w-5 text-slate-300" /></template>
                        <span v-else-if="chip[cell]" :class="['rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize', chip[cell]]">{{ String(cell).replace('_', ' ') }}</span>
                        <span v-else class="block truncate">{{ cell ?? '—' }}</span>
                    </td>
                    <td class="whitespace-nowrap px-5 py-3.5 text-right">
                        <Link :href="`/admin/${resource.slug}/${r.id}/edit`" class="btn btn-outline btn-sm"><Pencil class="h-3.5 w-3.5" /> Edit</Link>
                        <button v-if="!resource.no_delete" class="btn btn-ghost btn-sm ml-1 text-red-600" aria-label="Delete" @click="remove(r.id)"><Trash2 class="h-4 w-4" /></button>
                    </td>
                </tr>
                <tr v-if="!rows.data.length"><td :colspan="resource.columns.length + 1" class="px-5 py-14 text-center text-slate-500">Nothing here yet.</td></tr>
            </tbody>
        </table>
    </div>
    <Pagination :links="rows.links" />
</template>
