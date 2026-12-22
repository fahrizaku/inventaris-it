<script setup lang="ts">
import { computed, onScopeDispose, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { api, download, errorMessage } from '../api'
import DeviceForm from '../components/DeviceForm.vue'
import ErrorBox from '../components/ErrorBox.vue'
import StatusBadge from '../components/StatusBadge.vue'
import { useLoader } from '../composables/useLoader'
import { capitalize } from '../format'
import { useAuthStore } from '../stores/auth'
import { deviceStatuses, deviceTypes, type Device, type Page } from '../types'

const auth = useAuthStore()
const route = useRoute()
const router = useRouter()

// Filter disimpan di URL, jadi hasil pencarian bisa dibagikan dan tombol Kembali tetap berfungsi.
const param = (name: string) => (typeof route.query[name] === 'string' ? route.query[name] : '')
const filters = computed(() => ({ q: param('q'), type: param('type'), status: param('status'), page: param('page') }))

function setFilter(change: Partial<typeof filters.value>) {
  const next = { ...filters.value, page: '', ...change }
  router.replace({ query: Object.fromEntries(Object.entries(next).filter(([, value]) => value)) })
}

// Tunggu pengguna berhenti mengetik supaya API tidak dipanggil untuk setiap huruf.
const search = ref(filters.value.q)
let timer: ReturnType<typeof setTimeout> | undefined
watch(search, (q) => {
  clearTimeout(timer)
  if (q.trim() !== filters.value.q) timer = setTimeout(() => setFilter({ q: q.trim() }), 300)
})
watch(() => filters.value.q, (q) => { if (q !== search.value.trim()) search.value = q })
onScopeDispose(() => clearTimeout(timer))

const { data, error, loading, load } = useLoader((signal) => {
  const query = new URLSearchParams(Object.entries(filters.value).filter(([, value]) => value))
  return api<Page<Device>>(`/devices?${query}`, { signal })
})
watch(filters, (next, old) => {
  if (route.name === 'devices' && JSON.stringify(next) !== JSON.stringify(old)) load()
}, { immediate: true })

const exporting = ref(false)
const exportError = ref('')
async function exportCsv() {
  exporting.value = true
  exportError.value = ''
  try {
    // Filter yang sedang aktif ikut dikirim, jadi isi file sama dengan yang terlihat di layar.
    const { q, type, status } = filters.value
    await download(`/devices/export?${new URLSearchParams({ q, type, status })}`, 'perangkat.csv')
  } catch (e) {
    exportError.value = errorMessage(e)
  } finally {
    exporting.value = false
  }
}

const adding = ref(false)
function saved(device: Device) {
  adding.value = false
  router.push({ name: 'device', params: { id: device.id } })
}
</script>

<template>
  <div class="flex items-center justify-between gap-3">
    <h1 class="text-xl font-semibold">Perangkat</h1>
    <div class="flex flex-wrap justify-end gap-2">
      <button class="btn-plain" :disabled="exporting" @click="exportCsv">{{ exporting ? 'Menyiapkan…' : 'Ekspor CSV' }}</button>
      <button v-if="auth.isAdmin" class="btn" @click="adding = true">Tambah perangkat</button>
    </div>
  </div>
  <p v-if="exportError" class="mt-2 text-sm text-red-700" role="alert">{{ exportError }}</p>
  <div class="mt-4 grid gap-3 sm:grid-cols-[1fr_auto_auto]">
    <input v-model="search" type="search" class="input" aria-label="Cari perangkat" placeholder="Cari kode, nama, atau lokasi" />
    <select class="input" aria-label="Jenis" :value="filters.type" @change="setFilter({ type: ($event.target as HTMLSelectElement).value })">
      <option value="">Semua jenis</option>
      <option v-for="type in deviceTypes" :key="type" :value="type">{{ capitalize(type) }}</option>
    </select>
    <select class="input" aria-label="Status" :value="filters.status" @change="setFilter({ status: ($event.target as HTMLSelectElement).value })">
      <option value="">Semua status</option>
      <option v-for="status in deviceStatuses" :key="status" :value="status">{{ capitalize(status) }}</option>
    </select>
  </div>

  <ErrorBox v-if="error" class="mt-4" :message="error" @retry="load" />
  <p v-else-if="!data" class="mt-4 text-stone-600">Memuat…</p>
  <p v-else-if="!data.data.length" class="panel mt-4 p-8 text-center text-stone-600">Tidak ada perangkat yang cocok.</p>
  <div v-else class="mt-4" :class="{ 'opacity-60': loading }">
    <div class="panel overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="border-b border-stone-200 text-stone-600">
          <tr><th class="px-4 py-3 font-medium">Kode</th><th class="px-4 py-3 font-medium">Nama</th><th class="px-4 py-3 font-medium">Lokasi</th><th class="px-4 py-3 text-right font-medium">Perbaikan</th><th class="px-4 py-3 font-medium">Status</th></tr>
        </thead>
        <tbody class="divide-y divide-stone-200">
          <tr v-for="device in data.data" :key="device.id" class="hover:bg-stone-50">
            <td class="px-4 py-3 whitespace-nowrap tabular-nums">{{ device.code }}</td>
            <td class="px-4 py-3"><RouterLink :to="{ name: 'device', params: { id: device.id } }" class="font-medium text-teal-800 hover:underline">{{ device.name }}</RouterLink></td>
            <td class="px-4 py-3">{{ device.location }}</td>
            <td class="px-4 py-3 text-right tabular-nums">{{ device.repairs_count }}</td>
            <td class="px-4 py-3"><StatusBadge :status="device.status" /></td>
          </tr>
        </tbody>
      </table>
    </div>
    <div class="mt-3 flex items-center justify-between text-sm text-stone-600">
      <span>{{ data.meta.total }} perangkat</span>
      <div v-if="data.meta.last_page > 1" class="flex items-center gap-2">
        <button class="btn-plain" :disabled="data.meta.current_page <= 1" @click="setFilter({ page: String(data.meta.current_page - 1) })">Sebelumnya</button>
        <span>{{ data.meta.current_page }} dari {{ data.meta.last_page }}</span>
        <button class="btn-plain" :disabled="data.meta.current_page >= data.meta.last_page" @click="setFilter({ page: String(data.meta.current_page + 1) })">Berikutnya</button>
      </div>
    </div>
  </div>
  <DeviceForm v-if="adding" @saved="saved" @close="adding = false" />
</template>
