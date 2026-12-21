<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import Field from '../../Components/Field.vue';

const props = defineProps({ token: String, email: String });
const form = useForm({ token: props.token, email: props.email || '', password: '', password_confirmation: '' });
</script>

<template>
    <Head title="Choose a new password" />
    <form class="space-y-5" @submit.prevent="form.post('/reset-password')">
        <div><h1 class="text-3xl font-extrabold">New password</h1><p class="mt-1 text-sm">Choose a strong password you have not used before.</p></div>
        <Field label="Email" :error="form.errors.email" for="email"><input id="email" v-model="form.email" type="email" class="input" required /></Field>
        <Field label="New password" :error="form.errors.password" for="p"><input id="p" v-model="form.password" type="password" class="input" required /></Field>
        <Field label="Confirm password" for="pc"><input id="pc" v-model="form.password_confirmation" type="password" class="input" required /></Field>
        <button class="btn btn-primary w-full py-3" :disabled="form.processing">Update password</button>
    </form>
</template>
