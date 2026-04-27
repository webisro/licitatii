import './bootstrap';
import { createApp } from 'vue';
import axios from 'axios';

let token = document.head.querySelector('meta[name="csrf-token"]');
if (token) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
}

axios.interceptors.response.use(
    response => response,
    error => {
        if (error.response && (error.response.status === 401 || error.response.status === 419)) {
            localStorage.removeItem('isAuthenticated');
            window.location.href = '/login';
        }
        return Promise.reject(error);
    }
);

import App from './components/Layout/AppLayout.vue';
import router from './router';

const app = createApp(App);

app.use(router);
app.mount('#app');
