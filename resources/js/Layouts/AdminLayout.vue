<script setup>
import { Link, usePage, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { LayoutDashboard, Inbox, Archive, FolderOpen, Settings, ExternalLink, Bell, LogOut, Menu as MenuIcon, X, ChevronDown, ShieldCheck, UserRound } from 'lucide-vue-next';
import Flash from '../Components/Flash.vue';
import { resourceIcons } from '../data/adminIcons';

const page = usePage();
const user = computed(() => page.props.auth.user);
const nav = computed(() => page.props.adminNav || []);
const badges = computed(() => page.props.adminBadges || {});
const open = ref(false);
const menu = ref(false);
const url = computed(() => page.url.split('?')[0]);
const active = (href, exact = false) => (exact ? url.value === href : url.value === href || url.value.startsWith(href + '/'));
const cls = (href, exact) => [
    'group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition',
    active(href, exact) ? 'bg-white text-navy shadow-lg shadow-black/10' : 'text-slate-300 hover:bg-white/10 hover:text-white',
];
const iconCls = (href, exact) => ['h-[18px] w-[18px] shrink-0 transition', active(href, exact) ? 'text-brand-600' : 'text-slate-400 group-hover:text-accent'];
const initials = computed(() => user.value.name.split(' ').map((p) => p[0]).slice(0, 2).join('').toUpperCase());
</script>

<template>
    <div class="min-h-screen bg-slate-100/70 lg:flex">
        <aside :class="['fixed inset-y-0 left-0 z-40 flex w-72 flex-col overflow-y-auto bg-gradient-to-b from-brand-950 via-navy to-brand-900 p-4 transition-transform lg:sticky lg:top-0 lg:h-screen lg:translate-x-0', open ? 'translate-x-0' : '-translate-x-full']">
            <div class="mb-6 flex items-center justify-between px-1">
                <a href="/admin" class="flex items-center gap-3"><img :src="$page.props.site.logo" class="h-11 w-auto rounded-lg bg-white p-1" alt="" /><span><span class="block font-display text-sm font-extrabold leading-tight text-white">Clearance Central</span><span class="text-[11px] font-semibold uppercase tracking-widest text-accent">Admin</span></span></a>
                <button class="rounded-lg p-1.5 text-slate-300 hover:bg-white/10 lg:hidden" @click="open = false"><X class="h-5 w-5" /></button>
            </div>

            <nav class="flex-1 space-y-1" @click="open = false">
                <Link href="/admin" :class="cls('/admin', true)"><LayoutDashboard :class="iconCls('/admin', true)" /> Dashboard</Link>
                <Link href="/admin/applications" :class="cls('/admin/applications')">
                    <Inbox :class="iconCls('/admin/applications')" /> Applications
                    <span v-if="badges.new" class="ml-auto rounded-full bg-accent px-2 py-0.5 text-[11px] font-extrabold text-navy">{{ badges.new }}</span>
                </Link>
                <Link href="/admin/legacy" :class="cls('/admin/legacy')"><Archive :class="iconCls('/admin/legacy')" /> Legacy archive</Link>

                <div v-for="group in nav" :key="group.name" class="pt-5">
                    <p class="px-3 pb-1.5 text-[11px] font-bold uppercase tracking-[.16em] text-slate-500">{{ group.name }}</p>
                    <Link v-for="item in group.items" :key="item.slug" :href="'/admin/' + item.slug" :class="cls('/admin/' + item.slug)">
                        <component :is="resourceIcons[item.slug]" :class="iconCls('/admin/' + item.slug)" /> {{ item.label }}
                    </Link>
                </div>
                <div class="pt-5">
                    <p class="px-3 pb-1.5 text-[11px] font-bold uppercase tracking-[.16em] text-slate-500">Tools</p>
                    <Link href="/admin/media" :class="cls('/admin/media')"><FolderOpen :class="iconCls('/admin/media')" /> Media library</Link>
                    <Link v-if="user.is_super" href="/admin/settings" :class="cls('/admin/settings')"><Settings :class="iconCls('/admin/settings')" /> Settings &amp; contacts</Link>
                </div>
            </nav>

            <a href="/" target="_blank" class="mt-6 flex items-center justify-center gap-2 rounded-xl border border-white/15 px-3 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10"><ExternalLink class="h-4 w-4" /> View website</a>
        </aside>
        <div v-if="open" class="fixed inset-0 z-30 bg-black/50 lg:hidden" @click="open = false"></div>

        <div class="min-w-0 flex-1">
            <header class="sticky top-0 z-20 flex items-center justify-between gap-3 border-b border-slate-200 bg-white/90 px-4 py-3 backdrop-blur sm:px-6">
                <button class="rounded-lg p-2 text-navy hover:bg-brand-50 lg:hidden" aria-label="Menu" @click="open = true"><MenuIcon class="h-6 w-6" /></button>
                <p class="hidden text-sm text-slate-500 lg:block">Welcome back, <span class="font-semibold text-navy">{{ user.name.split(' ')[0] }}</span></p>
                <div class="flex items-center gap-2">
                    <Link href="/admin/applications?status=received" class="relative grid h-10 w-10 place-items-center rounded-xl text-slate-600 hover:bg-brand-50" title="New applications">
                        <Bell class="h-5 w-5" /><span v-if="badges.new" class="absolute right-1.5 top-1.5 h-2.5 w-2.5 rounded-full bg-accent ring-2 ring-white"></span>
                    </Link>
                    <div class="relative">
                        <button class="flex items-center gap-2 rounded-xl py-1.5 pl-1.5 pr-3 hover:bg-brand-50" @click="menu = !menu">
                            <span class="grid h-9 w-9 place-items-center rounded-full bg-gradient-to-br from-brand-500 to-brand-700 text-sm font-bold text-white">{{ initials }}</span>
                            <span class="hidden text-left sm:block"><span class="block text-sm font-semibold leading-tight text-navy">{{ user.name }}</span><span class="text-[11px] capitalize text-slate-500">{{ user.role.replace('_', ' ') }}</span></span>
                            <ChevronDown class="h-4 w-4 text-slate-400" />
                        </button>
                        <div v-if="menu" class="absolute right-0 mt-2 w-56 overflow-hidden rounded-xl border border-slate-200 bg-white py-1 shadow-xl" @click="menu = false">
                            <Link href="/portal/profile" class="flex items-center gap-2 px-4 py-2.5 text-sm text-navy hover:bg-brand-50"><UserRound class="h-4 w-4" /> My profile</Link>
                            <Link href="/portal" class="flex items-center gap-2 px-4 py-2.5 text-sm text-navy hover:bg-brand-50"><ShieldCheck class="h-4 w-4" /> My applications</Link>
                            <button class="flex w-full items-center gap-2 border-t border-slate-100 px-4 py-2.5 text-left text-sm text-red-600 hover:bg-red-50" @click="router.post('/logout')"><LogOut class="h-4 w-4" /> Sign out</button>
                        </div>
                    </div>
                </div>
            </header>
            <main class="p-4 sm:p-6 lg:p-8"><Flash /><slot /></main>
        </div>
    </div>
</template>
