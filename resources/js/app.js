import '../css/app.css';

import { createApp } from 'vue';
import App from './App.vue';
import { initializeTheme } from './composables/useAppearance';

const appName = import.meta.env.VITE_APP_NAME || 'Calorix';

createApp(App, { appName }).mount('#app');


initializeTheme();
