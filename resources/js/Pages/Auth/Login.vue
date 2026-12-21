<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Mail, Lock, LogIn } from 'lucide-vue-next';
import Field from '../../Components/Field.vue';

const form = useForm({ email: '', password: '', remember: false });
const submit = () => form.post('/login', { onFinish: () => form.reset('password') });
</script>

<template>
    <Head title="Sign in" />
    <form class="space-y-5" @submit.prevent="submit">
        <div><h1 class="text-3xl font-extrabold">Welcome back</h1><p class="mt-1 text-sm">Sign in to track your applications and upload documents.</p></div>
        <Field label="Email" :error="form.errors.email" for="email">
            <div class="relative"><Mail class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" /><input id="email" v-model="form.email" type="email" class="input pl-10" autocomplete="email" required autofocus /></div>
        </Field>
        <Field label="Password" :error="form.errors.password" for="password">
            <div class="relative"><Lock class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" /><input id="password" v-model="form.password" type="password" class="input pl-10" autocomplete="current-password" required /></div>
        </Field>
        <div class="flex items-center justify-between text-sm">
            <label class="flex items-center gap-2"><input v-model="form.remember" type="checkbox" class="rounded border-slate-300" /> Remember me</label>
            <Link href="/forgot-password" class="font-semibold text-brand-700 hover:underline">Forgot password?</Link>
        </div>
        <button class="btn btn-primary w-full py-3 text-base" :disabled="form.processing"><LogIn class="h-4 w-4" /> Sign in</button>
        <p class="text-center text-sm">New here? <Link href="/register" class="font-semibold text-brand-700 hover:underline">Create an account</Link></p>
    </form>
</template>
