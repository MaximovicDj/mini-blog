import { createApp } from 'vue'
import { isAxiosError } from 'axios'
import { pinia } from './stores'
import { useAuthStore } from './stores/auth'
import { http } from './utils/http'
import App from './App.vue'
import router from './router'
import './assets/main.css'

http.interceptors.response.use(undefined, (error: unknown) => {
  if (isAxiosError(error) && [401, 419].includes(error.response?.status ?? 0)) {
    useAuthStore(pinia).invalidateSession()
  }
  return Promise.reject(error)
})

createApp(App).use(pinia).use(router).mount('#app')
