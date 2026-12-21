<script setup>
import { usePage } from '@inertiajs/vue3';
const page = usePage();
</script>

<template>
    <div v-if="page.props.flash.success" class="container-cc mt-4">
        <div class="rounded-lg bg-green-50 px-4 py-3 text-sm font-medium text-green-800" role="status">{{ page.props.flash.success }}</div>
    </div>
    <div v-if="page.props.flash.error" class="container-cc mt-4">
        <div class="rounded-lg bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">{{ page.props.flash.error }}</div>
    </div>
</template>
