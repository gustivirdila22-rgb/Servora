
import '../css/app.css';
import { createApp } from 'vue';

import App from './App.vue';
import Register from './Register.vue';
import Login from './Login.vue';

const currentPath = window.location.pathname;

let component = App;

if (currentPath === '/register') {
    component = Register;
} else if (currentPath === '/login') {
    component = Login;
}

createApp(component).mount('#app');
