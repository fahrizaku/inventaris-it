<script setup lang="ts">
import { onMounted, reactive, ref, useTemplateRef } from 'vue'
import { api, ApiError, errorMessage } from '../api'
import { capitalize } from '../format'
import { deviceTypes, type Device } from '../types'
import FormField from './FormField.vue'

const props = defineProps<{ device?: Device }>()
const emit = defineEmits<{ saved: [device: Device]; close: [] }>()

const form = reactive({
  code: props.device?.code ?? '',
  name: props.device?.name ?? '',
  type: props.device?.type ?? 'komputer',
  location: props.device?.location ?? '',
  purchased_at: props.device?.purchased_at ?? '',
  notes: props.device?.notes ?? '',
  retired: props.device?.status === 'pensiun',
})
const errors = ref<Record<string, string>>({})
const message = ref('')
const saving = ref(false)

// <dialog> bawaan browser sudah mengurus fokus keyboard dan tombol Esc.
const dialog = useTemplateRef('dialog')
onMounted(() => dialog.value?.showModal?.())

async function save() {
  saving.value = true
  errors.value = {}
  message.value = ''
  try {
    const result = await api<{ data: Device }>(props.device ? `/devices/${props.device.id}` : '/devices', {
      method: props.device ? 'PUT' : 'POST',
      body: { ...form, purchased_at: form.purchased_at || null, notes: form.notes || null },
    })
    emit('saved', result.data)
  } catch (e) {
    if (e instanceof ApiError && e.status === 422) errors.value = e.fields
    else message.value = errorMessage(e)
  } finally {
    saving.value = false
  }
}
</script>

<template>
  <dialog ref="dialog" class="m-auto w-full max-w-lg rounded-lg p-6 backdrop:bg-stone-900/40" aria-labelledby="judul-form" @close="emit('close')">
    <h2 id="judul-form" class="text-lg font-semibold">{{ device ? 'Ubah perangkat' : 'Tambah perangkat' }}</h2>
    <form class="mt-4 space-y-4" novalidate @submit.prevent="save">
      <p v-if="message" class="text-sm text-red-700" role="alert">{{ message }}</p>
      <div class="grid gap-4 sm:grid-cols-2">
        <FormField label="Kode" :error="errors.code"><input v-model.trim="form.code" name="code" class="input" placeholder="PRN-004" /></FormField>
        <FormField label="Jenis" :error="errors.type">
          <select v-model="form.type" name="type" class="input">
            <option v-for="type in deviceTypes" :key="type" :value="type">{{ capitalize(type) }}</option>
          </select>
        </FormField>
      </div>
      <FormField label="Nama" :error="errors.name"><input v-model.trim="form.name" name="name" class="input" /></FormField>
      <div class="grid gap-4 sm:grid-cols-2">
        <FormField label="Lokasi" :error="errors.location"><input v-model.trim="form.location" name="location" class="input" /></FormField>
        <FormField label="Tanggal beli" :error="errors.purchased_at"><input v-model="form.purchased_at" name="purchased_at" type="date" class="input" /></FormField>
      </div>
      <FormField label="Catatan" :error="errors.notes"><textarea v-model.trim="form.notes" name="notes" rows="2" class="input" /></FormField>
      <label class="flex items-center gap-2 text-sm"><input v-model="form.retired" type="checkbox" class="accent-teal-700" /> Perangkat sudah pensiun</label>
      <div class="flex justify-end gap-2">
        <button type="button" class="btn-plain" @click="emit('close')">Batal</button>
        <button class="btn" :disabled="saving">{{ saving ? 'Menyimpan…' : 'Simpan' }}</button>
      </div>
    </form>
  </dialog>
</template>
