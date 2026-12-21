<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { Inbox, TrendingUp, Clock, FileWarning, CircleCheck, UserX, Users, Send, Plus, Images, FileText, FolderOpen, Settings, Activity, ArrowRight } from 'lucide-vue-next';
import Flag from '../../Components/Flag.vue';
import StatusBadge from '../../Components/StatusBadge.vue';
import AreaChart from '../../Components/AreaChart.vue';
import DonutChart from '../../Components/DonutChart.vue';
import BarList from '../../Components/BarList.vue';
import Sparkline from '../../Components/Sparkline.vue';

const props = defineProps({ kpis: Object, sparkline: Array, by_status: Array, monthly: Array, by_country: Array, by_service: Array, latest: Array, activity: Array, legacy: Object });

const cards = [
    { label: 'Total applications', value: props.kpis.total, icon: Inbox, tint: 'bg-brand-50 text-brand-700', spark: true, href: '/admin/applications' },
    { label: 'New this week', value: props.kpis.new_week, icon: TrendingUp, tint: 'bg-sky-50 text-sky-700', href: '/admin/applications' },
    { label: 'Open', value: props.kpis.open, icon: Clock, tint: 'bg-blue-50 text-blue-700', href: '/admin/applications' },
    { label: 'Awaiting documents', value: props.kpis.awaiting_docs, icon: FileWarning, tint: 'bg-amber-50 text-amber-700', href: '/admin/applications?status=documents_requested' },
    { label: 'Completed', value: props.kpis.completed, icon: CircleCheck, tint: 'bg-green-50 text-green-700', sub: props.kpis.avg_days ? `avg ${props.kpis.avg_days} days` : null, href: '/admin/applications?status=completed' },
    { label: 'Unassigned', value: props.kpis.unassigned, icon: UserX, tint: 'bg-rose-50 text-rose-700', href: '/admin/applications?assigned=none' },
];
const actions = [
    { label: 'Edit home slides', href: '/admin/slides', icon: Images },
    { label: 'Add a service', href: '/admin/services/create', icon: Plus },
    { label: 'Edit pages', href: '/admin/pages', icon: FileText },
    { label: 'Media library', href: '/admin/media', icon: FolderOpen },
    { label: 'Contact details', href: '/admin/settings', icon: Settings },
];
</script>

<template>
    <Head title="Dashboard" />
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div><h1 class="text-2xl font-extrabold sm:text-3xl">Dashboard</h1><p class="mt-1 text-sm text-slate-500">Everything happening across your applications, at a glance.</p></div>
        <Link href="/admin/applications" class="btn btn-primary">Open applications <ArrowRight class="h-4 w-4" /></Link>
    </div>

    <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-3 xl:grid-cols-6">
        <Link v-for="c in cards" :key="c.label" :href="c.href" class="card group relative overflow-hidden p-4 transition hover:-translate-y-0.5 hover:shadow-lg">
            <span :class="['grid h-10 w-10 place-items-center rounded-xl', c.tint]"><component :is="c.icon" class="h-5 w-5" /></span>
            <p class="mt-3 text-xs font-semibold text-slate-500">{{ c.label }}</p>
            <p class="font-display text-3xl font-extrabold text-navy">{{ c.value }}</p>
            <p v-if="c.sub" class="text-xs text-slate-500">{{ c.sub }}</p>
            <Sparkline v-if="c.spark" :values="sparkline" :width="90" :height="28" class="absolute bottom-3 right-3 opacity-80" />
        </Link>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <section class="card p-5 xl:col-span-2">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-display text-lg font-bold">Applications, last 12 months</h2>
                <div class="flex items-center gap-4 text-xs font-medium text-slate-600">
                    <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-[#1a7fb0]"></span> Received</span>
                    <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-[#16a34a]"></span> Completed</span>
                </div>
            </div>
            <div class="mt-3"><AreaChart :labels="monthly.map((m) => m.label)" :series="[{ name: 'Received', color: '#1a7fb0', values: monthly.map((m) => m.received) }, { name: 'Completed', color: '#16a34a', values: monthly.map((m) => m.completed) }]" /></div>
        </section>

        <section class="card p-5">
            <h2 class="font-display text-lg font-bold">By status</h2>
            <div class="mt-4"><DonutChart :items="by_status.map((s) => ({ label: s.label, value: s.count, color: s.color }))" center-label="applications" /></div>
        </section>

        <section class="card p-5">
            <h2 class="font-display text-lg font-bold">Top countries</h2>
            <div class="mt-4"><BarList :items="by_country" /></div>
        </section>

        <section class="card p-5">
            <h2 class="font-display text-lg font-bold">Top services</h2>
            <div class="mt-4"><BarList :items="by_service" color="#f59e0b" /></div>
        </section>

        <section class="card p-5">
            <h2 class="font-display text-lg font-bold">Quick actions</h2>
            <div class="mt-3 grid gap-2">
                <Link v-for="a in actions" :key="a.label" :href="a.href" class="flex items-center gap-3 rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-semibold text-navy transition hover:border-brand-300 hover:bg-brand-50">
                    <span class="grid h-8 w-8 place-items-center rounded-lg bg-brand-50 text-brand-700"><component :is="a.icon" class="h-4 w-4" /></span>{{ a.label }}<ArrowRight class="ml-auto h-4 w-4 text-slate-400" />
                </Link>
            </div>
        </section>

        <section class="card p-5 xl:col-span-2">
            <div class="flex items-center justify-between"><h2 class="font-display text-lg font-bold">Latest applications</h2><Link href="/admin/applications" class="text-sm font-semibold text-brand-700 hover:underline">View all</Link></div>
            <div class="mt-3 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs uppercase text-slate-500"><tr><th class="py-2 pr-3">Reference</th><th class="py-2 pr-3">Applicant</th><th class="py-2 pr-3">Service</th><th class="py-2 pr-3">Status</th><th class="py-2">When</th></tr></thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="a in latest" :key="a.id" class="hover:bg-slate-50">
                            <td class="py-2.5 pr-3"><Link :href="'/admin/applications/' + a.id" class="font-semibold text-brand-700 hover:underline">{{ a.reference }}</Link></td>
                            <td class="py-2.5 pr-3 text-navy">{{ a.name }}</td>
                            <td class="max-w-[14rem] py-2.5 pr-3"><span class="flex items-center gap-2 truncate"><Flag v-if="a.iso" :iso="a.iso" :size="18" />{{ a.service }}</span></td>
                            <td class="py-2.5 pr-3"><StatusBadge :label="a.status_label" :color="a.status_color" /></td>
                            <td class="py-2.5 text-xs text-slate-500">{{ a.at }}</td>
                        </tr>
                        <tr v-if="!latest.length"><td colspan="5" class="py-8 text-center text-slate-500">No applications yet.</td></tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card p-5">
            <h2 class="flex items-center gap-2 font-display text-lg font-bold"><Activity class="h-5 w-5 text-brand-600" /> Recent activity</h2>
            <ol class="mt-4 space-y-4 border-l-2 border-brand-100 pl-4">
                <li v-for="e in activity" :key="e.id" class="relative text-sm">
                    <span class="absolute -left-[22px] top-1.5 h-3 w-3 rounded-full bg-brand-600 ring-4 ring-white"></span>
                    <Link :href="'/admin/applications/' + e.application_id" class="font-semibold text-navy hover:text-brand-700">{{ e.label }}</Link>
                    <span class="text-slate-500"> · {{ e.reference }}</span>
                    <p v-if="e.note" class="line-clamp-2 text-slate-600">{{ e.note }}</p>
                    <p class="text-xs text-slate-400">{{ e.at }}<span v-if="e.by"> · {{ e.by }}</span></p>
                </li>
                <li v-if="!activity.length" class="text-sm text-slate-500">Nothing yet.</li>
            </ol>
        </section>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <div class="card flex items-center gap-4 p-5"><span class="grid h-12 w-12 place-items-center rounded-xl bg-brand-50 text-brand-700"><Users class="h-6 w-6" /></span><div><p class="font-display text-2xl font-extrabold text-navy">{{ kpis.applicants }}</p><p class="text-xs text-slate-500">Registered applicants</p></div></div>
        <Link href="/admin/subscribers" class="card flex items-center gap-4 p-5 hover:shadow-lg"><span class="grid h-12 w-12 place-items-center rounded-xl bg-amber-50 text-amber-700"><Send class="h-6 w-6" /></span><div><p class="font-display text-2xl font-extrabold text-navy">{{ kpis.subscribers }}</p><p class="text-xs text-slate-500">Newsletter subscribers</p></div></Link>
        <Link href="/admin/legacy" class="card flex items-center gap-4 p-5 hover:shadow-lg"><span class="grid h-12 w-12 place-items-center rounded-xl bg-slate-100 text-slate-600"><FileText class="h-6 w-6" /></span><div><p class="font-display text-2xl font-extrabold text-navy">{{ legacy.enquiries.toLocaleString() }}</p><p class="text-xs text-slate-500">Legacy enquiries &amp; {{ legacy.orders }} orders</p></div></Link>
    </div>
</template>
