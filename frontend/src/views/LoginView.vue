<script setup lang="ts">
import { ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { errorMessage } from '../api'
import FormField from '../components/FormField.vue'
import { useAuthStore } from '../stores/auth'

const auth = useAuthStore()
const route = useRoute()
const router = useRouter()

const email = ref('')
const password = ref('')
const error = ref('')
const loading = ref(false)

async function submit() {
  loading.value = true
  error.value = ''
  try {
    await auth.login(email.value, password.value)
    // Hanya menerima alamat di dalam aplikasi ini, bukan situs lain.
    const next = route.query.lanjut
    router.push(typeof next === 'string' && /^\/(?!\/)/.test(next) ? next : '/')
  } catch (e) {
    error.value = errorMessage(e)
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="mx-auto mt-16 max-w-sm">
    <h1 class="text-2xl font-semibold text-teal-800">Inventaris IT</h1>
    <p class="mt-1 text-sm text-stone-600">Masuk untuk mencatat perangkat dan perbaikannya.</p>
    <form class="panel mt-6 space-y-4 p-6" @submit.prevent="submit">
      <FormField label="Email"><input v-model="email" type="email" autocomplete="username" required class="input" /></FormField>
      <FormField label="Password" :error="error"><input v-model="password" type="password" autocomplete="current-password" required class="input" /></FormField>
      <button class="btn w-full" :disabled="loading">{{ loading ? 'Memeriksa…' : 'Masuk' }}</button>
    </form>
  </div>
</template>
