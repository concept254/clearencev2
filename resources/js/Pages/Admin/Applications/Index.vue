<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { reactive, watch } from 'vue';
import Flag from '../../../Components/Flag.vue';
import StatusBadge from '../../../Components/StatusBadge.vue';
import Pagination from '../../../Components/Pagination.vue';

const props = defineProps({ rows: Object, filters: Object, statuses: Array, services: Array, staff: Array });
const f = reactive({ search: props.filters.search || '', status: props.filters.status || '', service: props.filters.service || '', assigned: props.filters.assigned || '' });

let timer;
const go = () => router.get('/admin/applications', Object.fromEntries(Object.entries(f).filter(([, v]) => v)), { preserveState: true, replace: true });
watch(() => f.search, () => { clearTimeout(timer); timer = setTimeout(go, 350); });
watch(() => [f.status, f.service, f.assigned], go);
const exportUrl = () => '/admin/applications/export?' + new URLSearchParams(Object.fromEntries(Object.entries(f).filter(([, v]) => v))).toString();
</script>

<template>
    <Head title="Applications" />
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold">Applications &amp; enquiries</h1>
        <a :href="exportUrl()" class="btn btn-outline btn-sm">Export CSV</a>
    </div>

    <div class="card mt-4 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-4">
        <input v-model="f.search" type="search" class="input" placeholder="Search reference, name, email, phone..." />
        <select v-model="f.status" class="input"><option value="">All statuses</option><option v-for="s in statuses" :key="s.value" :value="s.value">{{ s.label }}</option></select>
        <select v-model="f.service" class="input"><option value="">All services</option><option value="none">General enquiries (no service)</option><option v-for="s in services" :key="s.id" :value="s.id">{{ s.title }}</option></select>
        <select v-model="f.assigned" class="input"><option value="">Anyone</option><option value="me">Assigned to me</option><option value="none">Unassigned</option><option v-for="u in staff" :key="u.id" :value="u.id">{{ u.name }}</option></select>
    </div>

    <div class="card mt-4 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-surface text-xs uppercase text-slate-500"><tr><th class="px-4 py-3">Reference</th><th class="px-4 py-3">Applicant</th><th class="px-4 py-3">Service</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Assigned</th><th class="px-4 py-3">Date</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                <tr v-for="a in rows.data" :key="a.id" class="hover:bg-surface">
                    <td class="px-4 py-3"><Link :href="'/admin/applications/' + a.id" class="font-semibold text-brand-700 hover:underline">{{ a.reference }}</Link></td>
                    <td class="px-4 py-3"><span class="block text-navy">{{ a.name }}</span><span class="text-xs">{{ a.email }}</span></td>
                    <td class="px-4 py-3"><span class="flex items-center gap-2"><Flag v-if="a.iso" :iso="a.iso" :size="20" />{{ a.service }}</span></td>
                    <td class="px-4 py-3"><StatusBadge :label="a.status_label" :color="a.status_color" /></td>
                    <td class="px-4 py-3 text-xs">{{ a.assignee || '—' }}</td>
                    <td class="px-4 py-3 text-xs">{{ a.at }}</td>
                </tr>
                <tr v-if="!rows.data.length"><td colspan="6" class="px-4 py-10 text-center">Nothing found.</td></tr>
            </tbody>
        </table>
    </div>
    <Pagination :links="rows.links" />
</template>
