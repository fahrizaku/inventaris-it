<script setup lang="ts">
defineProps<{ label: string; error?: string }>()
</script>

<template>
  <label class="block">
    <span class="mb-1 block text-sm font-medium text-stone-700">{{ label }}</span>
    <slot />
    <span v-if="error" class="mt-1 block text-sm text-red-700" role="alert">{{ error }}</span>
  </label>
</template>
