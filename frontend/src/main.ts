import { createPinia } from 'pinia'
import { createApp } from 'vue'
import { setUnauthorizedHandler } from './api'
import App from './App.vue'
import { router } from './router'
import { useAuthStore } from './stores/auth'
import './style.css'

const app = createApp(App).use(createPinia())

setUnauthorizedHandler(() => {
  useAuthStore().clear()
  router.push({ name: 'login' })
})

app.use(router).mount('#app')
