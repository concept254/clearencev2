<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Send } from 'lucide-vue-next';
import Field from '../../Components/Field.vue';

const form = useForm({ email: '' });
</script>

<template>
    <Head title="Reset password" />
    <form class="space-y-5" @submit.prevent="form.post('/forgot-password')">
        <div><h1 class="text-3xl font-extrabold">Forgot password?</h1><p class="mt-1 text-sm">Enter your email and we will send you a reset link.</p></div>
        <Field label="Email" :error="form.errors.email" for="email"><input id="email" v-model="form.email" type="email" class="input" required autofocus /></Field>
        <button class="btn btn-primary w-full py-3" :disabled="form.processing"><Send class="h-4 w-4" /> Send reset link</button>
        <p class="text-center text-sm"><Link href="/login" class="font-semibold text-brand-700 hover:underline">Back to sign in</Link></p>
    </form>
</template>
