<script setup>
import { Link, usePage, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { LayoutGrid, UserRound, LogOut, ShieldCheck, Plus, Phone, ChevronDown } from 'lucide-vue-next';
import Flash from '../Components/Flash.vue';

const page = usePage();
const user = computed(() => page.props.auth.user);
const site = computed(() => page.props.site);
const menu = ref(false);
const initials = computed(() => (user.value?.name || '').split(' ').map((p) => p[0]).slice(0, 2).join('').toUpperCase());
</script>

<template>
    <div class="flex min-h-screen flex-col bg-surface">
        <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur">
            <div class="container-cc flex items-center justify-between gap-4 py-2.5">
                <a href="/"><img :src="site.logo" :alt="site.name" class="h-12 w-auto" /></a>
                <nav class="flex items-center gap-1 text-sm font-semibold">
                    <a href="/services/" class="hidden rounded-lg px-3 py-2 text-navy hover:bg-brand-50 md:block">Services</a>
                    <a href="/contact-us/" class="hidden rounded-lg px-3 py-2 text-navy hover:bg-brand-50 md:block">Contact</a>
                    <a :href="site.phone_link" class="hidden items-center gap-1.5 rounded-lg px-3 py-2 text-navy hover:bg-brand-50 lg:flex"><Phone class="h-4 w-4 text-brand-600" /> {{ site.phone }}</a>
                    <template v-if="user">
                        <a v-if="user.is_admin" href="/admin" class="inline-flex items-center gap-1.5 rounded-lg bg-accent px-3 py-2 font-bold text-navy hover:bg-accent-600"><ShieldCheck class="h-4 w-4" /> Admin</a>
                        <Link href="/apply" class="btn btn-primary btn-sm ml-1 hidden sm:inline-flex"><Plus class="h-4 w-4" /> New application</Link>
                        <div class="relative ml-1">
                            <button class="flex items-center gap-2 rounded-xl py-1 pl-1 pr-2 hover:bg-brand-50" @click="menu = !menu">
                                <img v-if="user.avatar" :src="user.avatar" alt="" class="h-9 w-9 rounded-full object-cover" />
                                <span v-else class="grid h-9 w-9 place-items-center rounded-full bg-gradient-to-br from-brand-500 to-brand-700 text-sm font-bold text-white">{{ initials }}</span>
                                <ChevronDown class="h-4 w-4 text-slate-400" />
                            </button>
                            <div v-if="menu" class="absolute right-0 mt-2 w-60 overflow-hidden rounded-xl border border-slate-200 bg-white py-1 shadow-xl" @click="menu = false">
                                <div class="border-b border-slate-100 px-4 py-3"><p class="truncate font-display text-sm font-bold text-navy">{{ user.name }}</p><p class="truncate text-xs text-slate-500">{{ user.email }}</p></div>
                                <Link href="/portal" class="flex items-center gap-2 px-4 py-2.5 text-sm text-navy hover:bg-brand-50"><LayoutGrid class="h-4 w-4" /> My applications</Link>
                                <Link href="/portal/profile" class="flex items-center gap-2 px-4 py-2.5 text-sm text-navy hover:bg-brand-50"><UserRound class="h-4 w-4" /> My profile</Link>
                                <button class="flex w-full items-center gap-2 border-t border-slate-100 px-4 py-2.5 text-left text-sm text-red-600 hover:bg-red-50" @click="router.post('/logout')"><LogOut class="h-4 w-4" /> Sign out</button>
                            </div>
                        </div>
                    </template>
                    <template v-else>
                        <Link href="/login" class="rounded-lg px-3 py-2 text-navy hover:bg-brand-50">Sign in</Link>
                        <Link href="/register" class="btn btn-primary btn-sm">Register</Link>
                    </template>
                </nav>
            </div>
        </header>
        <main class="flex-1"><Flash /><slot /></main>
        <footer class="border-t border-slate-200 bg-white py-5 text-center text-xs">
            &copy; {{ new Date().getFullYear() }} {{ site.name }} &middot; <a :href="'mailto:' + site.email" class="hover:underline">{{ site.email }}</a> &middot; <a href="/" class="hover:underline">Back to website</a>
        </footer>
    </div>
</template>
