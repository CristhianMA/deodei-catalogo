import './bootstrap';
import '../css/app.css';
import { createApp } from 'vue';
import DeodeiCatalogApp from './components/DeodeiCatalogApp.vue';
import DeodeiAdminApp from './components/DeodeiAdminApp.vue';

const catalogTarget = document.getElementById('app');
if (catalogTarget) {
    createApp(DeodeiCatalogApp).mount(catalogTarget);
}

const adminTarget = document.getElementById('admin-app');
if (adminTarget) {
    createApp(DeodeiAdminApp).mount(adminTarget);
}
