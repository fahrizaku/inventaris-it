<script setup lang="ts">
import { capitalize } from '../format'
import type { DeviceStatus, RepairStatus } from '../types'

defineProps<{ status: DeviceStatus | RepairStatus }>()

const colors: Record<DeviceStatus | RepairStatus, string> = {
  aktif: 'bg-emerald-100 text-emerald-900',
  selesai: 'bg-emerald-100 text-emerald-900',
  rusak: 'bg-red-100 text-red-900',
  dilaporkan: 'bg-red-100 text-red-900',
  diperbaiki: 'bg-amber-100 text-amber-900',
  dikerjakan: 'bg-amber-100 text-amber-900',
  pensiun: 'bg-stone-200 text-stone-700',
}
</script>

<template>
  <span class="inline-block rounded px-2 py-0.5 text-xs font-medium" :class="colors[status]">{{ capitalize(status) }}</span>
</template>
