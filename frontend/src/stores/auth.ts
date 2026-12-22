import { defineStore } from 'pinia'
import { computed, ref } from 'vue'
import { api, token } from '../api'
import type { User } from '../types'

export const useAuthStore = defineStore('auth', () => {
  const user = ref<User | null>(null)
  const isAdmin = computed(() => user.value?.role === 'admin')

  async function login(email: string, password: string) {
    const result = await api<{ token: string; user: User }>('/login', { method: 'POST', body: { email, password } })
    token.set(result.token)
    user.value = result.user
  }

  /** Memulihkan sesi setelah halaman dimuat ulang. */
  async function restore() {
    if (user.value || !token.get()) return
    user.value = (await api<{ user: User }>('/me')).user
  }

  function clear() {
    token.clear()
    user.value = null
  }

  async function logout() {
    try {
      await api('/logout', { method: 'POST' })
    } finally {
      clear()
    }
  }

  return { user, isAdmin, login, restore, clear, logout }
})
