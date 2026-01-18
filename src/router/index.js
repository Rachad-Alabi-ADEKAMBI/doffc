import { createRouter, createWebHistory } from 'vue-router';
import Register from '../components/Register.vue';
import Login from '../components/Login.vue';
import Dashboard from '../components/Dashboard.vue';
import Sales from '../components/Sales.vue';
import Claims from '../components/Claims.vue';
import Expenses from '../components/Expenses.vue';

const routes = [
  { path: '/', redirect: '/login' },
  { path: '/register', component: Register },
  { path: '/login', component: Login },
  { path: '/dashboard', component: Dashboard },
  { path: '/sales', component: Sales },
  { path: '/claims', component: Claims },
  { path: '/expenses', component: Expenses },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

export default router;