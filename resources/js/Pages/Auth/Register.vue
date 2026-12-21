<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { UserPlus } from 'lucide-vue-next';
import Field from '../../Components/Field.vue';
import PhoneInput from '../../Components/PhoneInput.vue';

const form = useForm({ name: '', email: '', phone: '', password: '', password_confirmation: '' });
const submit = () => form.post('/register', { onFinish: () => form.reset('password', 'password_confirmation') });
</script>

<template>
    <Head title="Create your account" />
    <form class="space-y-4" @submit.prevent="submit">
        <div><h1 class="text-3xl font-extrabold">Create your account</h1><p class="mt-1 text-sm">One account for all your applications.</p></div>
        <Field label="Full name" :error="form.errors.name" for="name" required><input id="name" v-model="form.name" class="input" autocomplete="name" required /></Field>
        <Field label="Email" :error="form.errors.email" for="email" required><input id="email" v-model="form.email" type="email" class="input" autocomplete="email" required /></Field>
        <Field label="Phone" :error="form.errors.phone"><PhoneInput v-model="form.phone" :error="!!form.errors.phone" /></Field>
        <div class="grid gap-4 sm:grid-cols-2">
            <Field label="Password" :error="form.errors.password" for="password" required><input id="password" v-model="form.password" type="password" class="input" autocomplete="new-password" required /></Field>
            <Field label="Confirm" for="pc" required><input id="pc" v-model="form.password_confirmation" type="password" class="input" autocomplete="new-password" required /></Field>
        </div>
        <button class="btn btn-primary w-full py-3 text-base" :disabled="form.processing"><UserPlus class="h-4 w-4" /> Create account</button>
        <p class="text-center text-sm">Already registered? <Link href="/login" class="font-semibold text-brand-700 hover:underline">Sign in</Link></p>
    </form>
</template>
