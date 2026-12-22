<script setup lang="ts">
import { api } from '../api'
import ErrorBox from '../components/ErrorBox.vue'
import StatusBadge from '../components/StatusBadge.vue'
import { useLoader } from '../composables/useLoader'
import { capitalize, formatDate } from '../format'
import { deviceStatuses, type Dashboard } from '../types'

const { data, error, load } = useLoader((signal) => api<Dashboard>('/dashboard', { signal }))
load()
</script>

<template>
  <h1 class="text-xl font-semibold">Dashboard</h1>
  <ErrorBox v-if="error" class="mt-4" :message="error" @retry="load" />
  <p v-else-if="!data" class="mt-4 text-stone-600">Memuat…</p>
  <template v-else>
    <dl class="panel mt-4 grid grid-cols-2 sm:grid-cols-5">
      <div class="p-4"><dt class="text-sm text-stone-600">Semua perangkat</dt><dd class="text-2xl font-semibold tabular-nums">{{ data.total }}</dd></div>
      <RouterLink v-for="status in deviceStatuses" :key="status" :to="{ name: 'devices', query: { status } }" class="p-4 hover:bg-stone-50">
        <dt class="text-sm text-stone-600">{{ capitalize(status) }}</dt>
        <dd class="text-2xl font-semibold tabular-nums">{{ data.by_status[status] }}</dd>
      </RouterLink>
    </dl>
    <div class="mt-6 grid gap-6 md:grid-cols-3">
      <section class="md:col-span-2">
        <h2 class="font-semibold">Perbaikan terbaru</h2>
        <p v-if="!data.recent_repairs.length" class="mt-2 text-sm text-stone-600">Belum ada perbaikan yang dicatat.</p>
        <ul v-else class="panel mt-2 divide-y divide-stone-200">
          <li v-for="repair in data.recent_repairs" :key="repair.id">
            <RouterLink :to="{ name: 'device', params: { id: repair.device!.id } }" class="flex items-center justify-between gap-3 p-4 hover:bg-stone-50">
              <span>
                <span class="block font-medium">{{ repair.problem }}</span>
                <span class="text-sm text-stone-600">{{ repair.device!.name }}, {{ formatDate(repair.reported_at) }}</span>
              </span>
              <StatusBadge :status="repair.status" />
            </RouterLink>
          </li>
        </ul>
      </section>
      <section>
        <h2 class="font-semibold">Paling sering rusak</h2>
        <ol class="panel mt-2 divide-y divide-stone-200 empty:hidden">
          <li v-for="device in data.most_repaired" :key="device.id">
            <RouterLink :to="{ name: 'device', params: { id: device.id } }" class="flex justify-between gap-3 p-4 text-sm hover:bg-stone-50">
              <span>{{ device.name }}</span><span class="tabular-nums text-stone-600">{{ device.repairs_count }} kali</span>
            </RouterLink>
          </li>
        </ol>
      </section>
    </div>
  </template>
</template>
