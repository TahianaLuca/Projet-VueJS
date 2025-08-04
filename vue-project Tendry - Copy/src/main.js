import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import './main.css'
import {createPinia} from 'pinia'
createApp(App).use(router).mount('#app')
App.use(createPinia);
