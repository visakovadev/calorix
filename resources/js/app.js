import '../css/app.css';

import { createApp } from 'vue';
import App from './App.vue';
import router from './router';
import { initializeTheme } from './composables/useAppearance';
import './lib/axios';

const app = createApp(App);

app.use(router);

app.mount('#app');

initializeTheme();
