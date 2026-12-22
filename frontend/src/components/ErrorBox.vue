<script setup lang="ts">
defineProps<{ message: string }>()
defineEmits<{ retry: [] }>()
</script>

<template>
  <div class="panel flex flex-wrap items-center justify-between gap-3 border-red-200 bg-red-50 p-4 text-sm text-red-900" role="alert">
    <span>{{ message }}</span>
    <button class="btn-plain" @click="$emit('retry')">Coba lagi</button>
  </div>
</template>
