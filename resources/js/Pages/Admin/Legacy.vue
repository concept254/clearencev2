<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import Pagination from '../../Components/Pagination.vue';

const props = defineProps({ tab: String, rows: Object, filters: Object, counts: Object });
const search = ref(props.filters.search || '');
const open = ref(null);
let timer;
watch(search, (v) => {
    clearTimeout(timer);
    timer = setTimeout(() => router.get('/admin/legacy', { tab: props.tab, ...(v ? { search: v } : {}) }, { preserveState: true, replace: true }), 350);
});
const tabClass = (t) => ['rounded-full border px-4 py-1.5 text-sm font-medium', props.tab === t ? 'border-brand-700 bg-brand-700 text-white' : 'border-slate-300 bg-white text-navy'];
</script>

<template>
    <Head title="Legacy archive" />
    <h1 class="text-2xl font-bold">Legacy archive</h1>
    <p class="mt-1 text-sm">Read-only records from the old WordPress site. They contain personal information: handle them under your POPIA policy.</p>

    <div class="mt-4 flex flex-wrap items-center gap-2">
        <Link href="/admin/legacy" :class="tabClass('enquiries')">Enquiries ({{ counts.enquiries.toLocaleString() }})</Link>
        <Link href="/admin/legacy?tab=orders" :class="tabClass('orders')">Orders ({{ counts.orders }})</Link>
    </div>
    <input v-model="search" type="search" class="input mt-4 max-w-md" placeholder="Search name, email, subject, message..." />

    <div class="card mt-4 overflow-x-auto">
        <table v-if="tab === 'enquiries'" class="w-full text-left text-sm">
            <thead class="bg-surface text-xs uppercase text-slate-500"><tr><th class="px-4 py-3">Received</th><th class="px-4 py-3">From</th><th class="px-4 py-3">Location</th><th class="px-4 py-3">Subject</th><th class="px-4 py-3">Message</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                <tr v-for="r in rows.data" :key="r.id" class="cursor-pointer align-top hover:bg-surface" @click="open = open === r.id ? null : r.id">
                    <td class="whitespace-nowrap px-4 py-3 text-xs">{{ r.received_at }}</td>
                    <td class="px-4 py-3"><span class="block text-navy">{{ r.name }}</span><span class="text-xs">{{ r.email }}</span></td>
                    <td class="px-4 py-3">{{ r.location }}</td>
                    <td class="px-4 py-3">{{ r.subject }}</td>
                    <td class="max-w-md px-4 py-3"><p :class="open === r.id ? 'whitespace-pre-line' : 'truncate'">{{ r.message }}</p></td>
                </tr>
                <tr v-if="!rows.data.length"><td colspan="5" class="px-4 py-10 text-center">Nothing found.</td></tr>
            </tbody>
        </table>
        <table v-else class="w-full text-left text-sm">
            <thead class="bg-surface text-xs uppercase text-slate-500"><tr><th class="px-4 py-3">Order</th><th class="px-4 py-3">Placed</th><th class="px-4 py-3">Customer</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Total</th><th class="px-4 py-3">Paid</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                <tr v-for="r in rows.data" :key="r.id" class="hover:bg-surface">
                    <td class="px-4 py-3 font-medium text-navy">#{{ r.wp_id }}</td>
                    <td class="px-4 py-3 text-xs">{{ r.placed_at }}</td>
                    <td class="px-4 py-3"><span class="block text-navy">{{ r.name }}</span><span class="text-xs">{{ r.email }} {{ r.phone }}</span></td>
                    <td class="px-4 py-3 capitalize">{{ r.status }}</td>
                    <td class="px-4 py-3">{{ r.total }}</td>
                    <td class="px-4 py-3 text-xs">{{ r.paid_at || '—' }}</td>
                </tr>
                <tr v-if="!rows.data.length"><td colspan="6" class="px-4 py-10 text-center">Nothing found.</td></tr>
            </tbody>
        </table>
    </div>
    <Pagination :links="rows.links" />
</template>
