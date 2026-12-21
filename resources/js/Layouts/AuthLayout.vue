<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { ShieldCheck, Upload, Zap, ArrowLeft, Award } from 'lucide-vue-next';
import Flash from '../Components/Flash.vue';

const site = computed(() => usePage().props.site);
const perks = [
    { icon: Zap, title: 'Track every step', text: 'Follow your application online from submission to delivery.' },
    { icon: Upload, title: 'Secure document uploads', text: 'Upload once, reuse saved documents on future applications.' },
    { icon: ShieldCheck, title: 'Private by design', text: 'Only you and our team can see your documents.' },
    { icon: Award, title: 'Money back guarantee', text: 'Our services come with a complete money back guarantee.' },
];
</script>

<template>
    <div class="grid min-h-screen lg:grid-cols-2">
        <aside class="relative hidden overflow-hidden bg-gradient-to-br from-brand-950 via-brand-900 to-brand-700 p-12 text-white lg:flex lg:flex-col lg:justify-between">
            <div class="shape-grid absolute inset-0 opacity-30"></div>
            <div class="absolute -bottom-24 -left-24 h-96 w-96 rounded-full bg-accent/25 blur-3xl"></div>
            <a href="/" class="relative inline-flex items-center gap-2 text-sm font-semibold text-brand-100 hover:text-white"><ArrowLeft class="h-4 w-4" /> Back to website</a>
            <div class="relative">
                <img :src="site.logo" :alt="site.name" class="mb-8 h-20 w-auto rounded-2xl bg-white p-2.5 shadow-xl" />
                <h2 class="max-w-md text-4xl font-extrabold leading-tight !text-white">Your documents, handled. Your progress, visible.</h2>
                <ul class="mt-10 space-y-5">
                    <li v-for="p in perks" :key="p.title" class="flex gap-4"><span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-white/10 ring-1 ring-white/20"><component :is="p.icon" class="h-5 w-5 text-accent" /></span><span><span class="block font-display font-bold">{{ p.title }}</span><span class="text-sm text-brand-100">{{ p.text }}</span></span></li>
                </ul>
            </div>
            <p class="relative text-xs text-brand-200">&copy; {{ new Date().getFullYear() }} {{ site.name }}</p>
        </aside>
        <main class="flex items-center justify-center bg-surface px-4 py-12 sm:px-8">
            <div class="w-full max-w-md">
                <a href="/" class="mb-6 block lg:hidden"><img :src="site.logo" :alt="site.name" class="h-14 w-auto" /></a>
                <Flash />
                <div class="card mt-4 p-7 shadow-xl shadow-brand-900/5 sm:p-9"><slot /></div>
            </div>
        </main>
    </div>
</template>
