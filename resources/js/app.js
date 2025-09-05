import { createApp } from 'vue';
import axios from 'axios';
import App from './App.vue';
import router from './router';

// Configure axios globally
axios.defaults.baseURL = '/api';
axios.defaults.headers.common = {
    'X-Requested-With': 'XMLHttpRequest',
    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
};

// Make axios available globally on the app instance
const app = createApp(App);
app.config.globalProperties.$axios = axios;

app.use(router).mount('#app');