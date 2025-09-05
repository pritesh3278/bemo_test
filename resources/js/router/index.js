import { createRouter, createWebHistory } from 'vue-router'
import Tickets from '../components/Tickets.vue'
import Dashboard from '../components/Dashboard.vue'

const routes = [
    { path: '/', redirect: '/tickets' },
    { path: '/tickets', component: Tickets },
    { path: '/tickets/:id', component: Tickets, props: true },
    { path: '/dashboard', component: Dashboard },
]

const router = createRouter({
    history: createWebHistory(),
    routes,
})

export default router