<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { Plus, FolderOpen, Clock, CircleCheck, FileText, UserRound, ArrowRight, Sparkles, Headphones } from 'lucide-vue-next';
import Flag from '../../Components/Flag.vue';
import StatusBadge from '../../Components/StatusBadge.vue';

const props = defineProps({ applications: Array, stats: Object, completion: Number, avatar: String, first_name: String });
const done = (a) => a.progress.filter((s) => s.state === 'done').length;
const cards = [
    { label: 'Applications', value: props.stats.total, icon: FolderOpen, tint: 'bg-brand-50 text-brand-700' },
    { label: 'In progress', value: props.stats.active, icon: Clock, tint: 'bg-amber-50 text-amber-700' },
    { label: 'Completed', value: props.stats.completed, icon: CircleCheck, tint: 'bg-green-50 text-green-700' },
    { label: 'Saved documents', value: props.stats.docs, icon: FileText, tint: 'bg-sky-50 text-sky-700' },
];
const circ = 2 * Math.PI * 28;
</script>

<template>
    <Head title="My applications" />
    <div class="container-cc max-w-6xl py-8 sm:py-10">
        <!-- welcome banner -->
        <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-950 via-brand-900 to-brand-600 p-6 text-white shadow-xl sm:p-9">
            <div class="shape-grid absolute inset-0 opacity-30"></div>
            <div class="absolute -right-10 -top-10 h-52 w-52 rounded-full bg-accent/30 blur-3xl"></div>
            <div class="relative flex flex-wrap items-center justify-between gap-6">
                <div class="flex items-center gap-4">
                    <img v-if="avatar" :src="avatar" alt="" class="h-16 w-16 rounded-2xl object-cover ring-4 ring-white/20" />
                    <span v-else class="grid h-16 w-16 place-items-center rounded-2xl bg-white/15 ring-4 ring-white/10"><Sparkles class="h-8 w-8 text-accent" /></span>
                    <div><p class="text-sm text-brand-100">Welcome back</p><h1 class="text-2xl font-extrabold !text-white sm:text-3xl">Hi {{ first_name }}</h1></div>
                </div>
                <div class="flex flex-wrap items-center gap-5">
                    <Link href="/portal/profile" class="flex items-center gap-3 rounded-2xl bg-white/10 px-4 py-3 ring-1 ring-white/15 transition hover:bg-white/20">
                        <svg viewBox="0 0 64 64" class="h-14 w-14 -rotate-90"><circle cx="32" cy="32" r="28" fill="none" stroke="rgba(255,255,255,.2)" stroke-width="6" /><circle cx="32" cy="32" r="28" fill="none" stroke="#f59e0b" stroke-width="6" stroke-linecap="round" :stroke-dasharray="circ" :stroke-dashoffset="circ * (1 - completion / 100)" /></svg>
                        <span><span class="block font-display text-lg font-extrabold">{{ completion }}%</span><span class="text-xs text-brand-100">Profile complete</span></span>
                    </Link>
                    <Link href="/apply" class="btn btn-accent px-6 py-3 text-base"><Plus class="h-5 w-5" /> New application</Link>
                </div>
            </div>
        </section>

        <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div v-for="c in cards" :key="c.label" class="card flex items-center gap-4 p-4">
                <span :class="['grid h-12 w-12 shrink-0 place-items-center rounded-xl', c.tint]"><component :is="c.icon" class="h-6 w-6" /></span>
                <div><p class="font-display text-2xl font-extrabold text-navy">{{ c.value }}</p><p class="text-xs text-slate-500">{{ c.label }}</p></div>
            </div>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-3">
            <section class="lg:col-span-2">
                <h2 class="mb-4 font-display text-xl font-bold">Your applications</h2>
                <div v-if="!applications.length" class="card p-10 text-center">
                    <span class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-brand-50 text-brand-700"><FolderOpen class="h-8 w-8" /></span>
                    <p class="mt-4 font-display text-lg font-bold text-navy">No applications yet</p>
                    <p class="mt-1 text-sm">Start your first application and follow every step here.</p>
                    <Link href="/apply" class="btn btn-primary mt-5">Start an application</Link>
                </div>
                <div v-else class="grid gap-4">
                    <Link v-for="a in applications" :key="a.id" :href="'/portal/applications/' + a.id" class="card group block p-5 transition hover:border-brand-300 hover:shadow-lg">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <Flag v-if="a.iso" :iso="a.iso" :size="42" />
                                <span v-else class="grid h-[42px] w-[42px] place-items-center rounded-full bg-brand-50 text-brand-700"><FileText class="h-5 w-5" /></span>
                                <div><p class="font-display font-bold text-navy group-hover:text-brand-700">{{ a.title }}</p><p class="text-xs text-slate-500">{{ a.reference }} · submitted {{ a.submitted_at }}</p></div>
                            </div>
                            <StatusBadge :label="a.status_label" :color="a.status_color" />
                        </div>
                        <div class="mt-4 flex gap-1.5">
                            <div v-for="s in a.progress" :key="s.key" :title="s.label" :class="['h-2 flex-1 rounded-full', s.state === 'todo' ? 'bg-slate-200' : s.state === 'current' ? 'bg-accent' : 'bg-brand-600']"></div>
                        </div>
                        <p class="mt-2 flex items-center justify-between text-xs text-slate-500"><span>Step {{ Math.min(done(a) + 1, a.progress.length) }} of {{ a.progress.length }} · updated {{ a.updated_at }}</span><span class="inline-flex items-center gap-1 font-semibold text-brand-700">View <ArrowRight class="h-3.5 w-3.5 transition group-hover:translate-x-1" /></span></p>
                    </Link>
                </div>
            </section>

            <aside class="space-y-5">
                <Link href="/portal/profile" class="card block p-5 transition hover:shadow-lg">
                    <p class="flex items-center gap-2 font-display font-bold text-navy"><UserRound class="h-5 w-5 text-brand-600" /> Complete your profile</p>
                    <p class="mt-1 text-sm">Save your address, profession and documents once and reuse them on every application.</p>
                    <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-gradient-to-r from-brand-500 to-accent" :style="{ width: completion + '%' }"></div></div>
                </Link>
                <div class="card p-5">
                    <p class="flex items-center gap-2 font-display font-bold text-navy"><Headphones class="h-5 w-5 text-brand-600" /> Need help?</p>
                    <p class="mt-1 text-sm">Quote your reference number when you contact us.</p>
                    <a :href="$page.props.site.whatsapp" target="_blank" class="btn btn-outline btn-sm mt-3">WhatsApp us</a>
                    <a :href="$page.props.site.phone_link" class="btn btn-ghost btn-sm mt-3">{{ $page.props.site.phone }}</a>
                </div>
            </aside>
        </div>
    </div>
</template>
