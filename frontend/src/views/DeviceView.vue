<script setup lang="ts">
import { ref, watch } from 'vue'
import { api, errorMessage } from '../api'
import DeviceForm from '../components/DeviceForm.vue'
import ErrorBox from '../components/ErrorBox.vue'
import RepairItem from '../components/RepairItem.vue'
import StatusBadge from '../components/StatusBadge.vue'
import { useLoader } from '../composables/useLoader'
import { capitalize, formatDate } from '../format'
import { useAuthStore } from '../stores/auth'
import type { Device } from '../types'

const props = defineProps<{ id: number }>()
const auth = useAuthStore()

const { data: device, error, load } = useLoader(async (signal) => (await api<{ data: Device }>(`/devices/${props.id}`, { signal })).data)
watch(() => props.id, () => { device.value = null; load() }, { immediate: true })

const editing = ref(false)
const problem = ref('')
const reportError = ref('')
const reporting = ref(false)

async function report() {
  reporting.value = true
  reportError.value = ''
  try {
    await api(`/devices/${props.id}/repairs`, { method: 'POST', body: { problem: problem.value.trim() } })
    problem.value = ''
    await load()
  } catch (e) {
    reportError.value = errorMessage(e)
  } finally {
    reporting.value = false
  }
}
</script>

<template>
  <RouterLink to="/perangkat" class="text-sm text-teal-800 hover:underline">Kembali ke daftar</RouterLink>
  <ErrorBox v-if="error" class="mt-4" :message="error" @retry="load" />
  <p v-else-if="!device" class="mt-4 text-stone-600">Memuat…</p>
  <template v-else>
    <div class="mt-2 flex flex-wrap items-start justify-between gap-3">
      <div>
        <h1 class="flex flex-wrap items-center gap-2 text-xl font-semibold">{{ device.name }} <StatusBadge :status="device.status" /></h1>
        <p class="mt-1 text-sm text-stone-600">{{ device.code }}, {{ capitalize(device.type) }}, {{ device.location }}<template v-if="device.purchased_at">, dibeli {{ formatDate(device.purchased_at) }}</template></p>
        <p v-if="device.notes" class="mt-2 text-sm">{{ device.notes }}</p>
      </div>
      <button v-if="auth.isAdmin" class="btn-plain" @click="editing = true">Ubah</button>
    </div>

    <form v-if="device.status !== 'pensiun'" class="panel mt-6 p-4" @submit.prevent="report">
      <label for="masalah" class="text-sm font-medium">Laporkan masalah</label>
      <div class="mt-2 flex flex-wrap gap-2">
        <input id="masalah" v-model="problem" required maxlength="500" class="input min-w-48 flex-1" placeholder="Contoh: kertas macet" />
        <button class="btn" :disabled="reporting">Laporkan</button>
      </div>
      <p v-if="reportError" class="mt-2 text-sm text-red-700" role="alert">{{ reportError }}</p>
    </form>

    <h2 class="mt-6 font-semibold">Riwayat perbaikan</h2>
    <p v-if="!device.repairs?.length" class="mt-2 text-sm text-stone-600">Belum pernah diperbaiki.</p>
    <ul v-else class="panel mt-2 divide-y divide-stone-200">
      <RepairItem v-for="repair in device.repairs" :key="repair.id" :repair="repair" @updated="load" />
    </ul>
    <DeviceForm v-if="editing" :device="device" @saved="editing = false; load()" @close="editing = false" />
  </template>
</template>
