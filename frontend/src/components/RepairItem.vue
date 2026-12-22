<script setup lang="ts">
import { ref } from 'vue'
import { api, errorMessage } from '../api'
import { formatDate } from '../format'
import type { Repair, RepairStatus } from '../types'
import StatusBadge from './StatusBadge.vue'

const props = defineProps<{ repair: Repair }>()
const emit = defineEmits<{ updated: [] }>()

const action = ref(props.repair.action ?? '')
const error = ref('')
const saving = ref(false)

async function setStatus(status: RepairStatus) {
  saving.value = true
  error.value = ''
  try {
    await api(`/repairs/${props.repair.id}`, { method: 'PATCH', body: { status, action: action.value.trim() || null } })
    emit('updated')
  } catch (e) {
    error.value = errorMessage(e)
  } finally {
    saving.value = false
  }
}
</script>

<template>
  <li class="p-4">
    <div class="flex flex-wrap items-start justify-between gap-2">
      <p class="font-medium">{{ repair.problem }}</p>
      <StatusBadge :status="repair.status" />
    </div>
    <p class="mt-1 text-sm text-stone-600">
      Dilaporkan {{ formatDate(repair.reported_at) }} oleh {{ repair.technician }}<template v-if="repair.finished_at">, selesai {{ formatDate(repair.finished_at) }}</template>
    </p>
    <p v-if="repair.status === 'selesai'" class="mt-2 text-sm">Tindakan: {{ repair.action }}</p>
    <form v-else class="mt-3 flex flex-wrap gap-2" @submit.prevent="setStatus('selesai')">
      <input v-model="action" class="input min-w-48 flex-1" :aria-label="`Tindakan untuk ${repair.problem}`" placeholder="Tindakan yang dilakukan" />
      <button v-if="repair.status === 'dilaporkan'" type="button" class="btn-plain" :disabled="saving" @click="setStatus('dikerjakan')">Mulai kerjakan</button>
      <button class="btn" :disabled="saving">Tandai selesai</button>
    </form>
    <p v-if="error" class="mt-2 text-sm text-red-700" role="alert">{{ error }}</p>
  </li>
</template>
