<script setup lang="ts">
import { useRouter } from 'vue-router'
import { useAuthStore } from './stores/auth'

const auth = useAuthStore()
const router = useRouter()

async function logout() {
  await auth.logout().catch(() => {})
  router.push({ name: 'login' })
}
</script>

<template>
  <div class="min-h-screen bg-stone-50 text-stone-900">
    <header v-if="auth.user" class="border-b border-stone-200 bg-white">
      <div class="mx-auto flex max-w-5xl flex-wrap items-center gap-x-6 gap-y-2 px-4 py-3">
        <span class="font-semibold text-teal-800">Inventaris IT</span>
        <nav class="flex gap-4 text-sm">
          <RouterLink to="/" class="py-1 text-stone-600 hover:text-stone-900" exact-active-class="font-medium text-teal-800!">Dashboard</RouterLink>
          <RouterLink to="/perangkat" class="py-1 text-stone-600 hover:text-stone-900" active-class="font-medium text-teal-800!">Perangkat</RouterLink>
        </nav>
        <div class="ml-auto flex items-center gap-3 text-sm">
          <span class="text-stone-600">{{ auth.user.name }}</span>
          <button class="btn-plain py-1!" @click="logout">Keluar</button>
        </div>
      </div>
    </header>
    <main class="mx-auto max-w-5xl px-4 py-6"><RouterView /></main>
  </div>
</template>
