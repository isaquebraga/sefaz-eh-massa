import './assets/main.css'

import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import { acordarServidor } from '../services/http.js'

acordarServidor()

const app = createApp(App)

app.use(router)

app.mount('#app')
