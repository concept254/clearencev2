<script setup>
defineProps({ iso: String, size: { type: Number, default: 28 } });
</script>

<template>
    <span
        v-if="iso"
        :class="['fi fis inline-block shrink-0 rounded-full ring-1 ring-black/10', 'fi-' + iso.toLowerCase()]"
        :style="{ fontSize: size + 'px', width: '1em', height: '1em', lineHeight: '1em', backgroundSize: 'cover' }"
        role="img"
        :aria-label="iso + ' flag'"
    ></span>
</template>
