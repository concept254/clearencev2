<script setup>
defineProps({ label: String, error: String, hint: String, required: Boolean, for: String });
</script>

<template>
    <div>
        <label v-if="label" class="label" :for="$props.for">{{ label }} <span v-if="required" class="text-red-600">*</span></label>
        <slot />
        <p v-if="hint && !error" class="mt-1 text-xs text-slate-500">{{ hint }}</p>
        <p v-if="error" class="mt-1 text-xs text-red-600" role="alert">{{ error }}</p>
    </div>
</template>
