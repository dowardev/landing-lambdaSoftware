import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import './assets/catppuccin-themes.css'

const app = createApp(App)

app.use(router)

app.mount('#app')
