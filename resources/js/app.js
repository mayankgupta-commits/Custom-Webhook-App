import './bootstrap';
import { createApp } from 'vue';

import OrderNotification from './components/OrderNotification.vue';

const app = createApp({});

// Register global components
app.component('order-notification', OrderNotification);

// Mount Vue
app.mount('#app');
