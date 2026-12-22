import { createRouter, createWebHistory } from 'vue-router'
import { token } from './api'
import { useAuthStore } from './stores/auth'

export const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/login', name: 'login', component: () => import('./views/LoginView.vue'), meta: { public: true } },
    { path: '/', name: 'dashboard', component: () => import('./views/DashboardView.vue') },
    { path: '/perangkat', name: 'devices', component: () => import('./views/DevicesView.vue') },
    { path: '/perangkat/:id(\\d+)', name: 'device', component: () => import('./views/DeviceView.vue'), props: (r) => ({ id: Number(r.params.id) }) },
    { path: '/:rest(.*)*', redirect: '/' },
  ],
})

// Penjaga ini hanya untuk kenyamanan tampilan. Keamanan yang sebenarnya ada di Laravel.
router.beforeEach(async (to) => {
  const auth = useAuthStore()
  // Gagal karena jaringan tidak menghapus token; halaman akan menampilkan pesannya sendiri.
  await auth.restore().catch(() => {})
  if (!to.meta.public && !token.get()) return { name: 'login', query: to.fullPath === '/' ? {} : { lanjut: to.fullPath } }
  if (to.name === 'login' && auth.user) return { name: 'dashboard' }
})
