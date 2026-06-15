import { createRouter, createWebHistory } from 'vue-router'
import ContactFormView from '@/views/ContactFormView.vue'
import ContactEditView from '@/views/ContactEditView.vue'
import AdminLoginView from '@/views/admin/LoginView.vue'
import AdminDashboardView from '@/views/admin/DashboardView.vue'

const routes = [
    {
        path: '/',
        name: 'contact-form',
        component: ContactFormView,
    },
    {
        path: '/contact/edit/:id',
        name: 'contact-edit',
        component: ContactEditView,
    },
    {
        path: '/admin/login',
        name: 'admin-login',
        component: AdminLoginView,
        meta: { guestOnly: true },
    },
    {
        path: '/admin',
        name: 'admin-dashboard',
        component: AdminDashboardView,
        meta: { requiresAuth: true },
    },
]

const router = createRouter({
    history: createWebHistory(),
    routes,
})

router.beforeEach((to, _from, next) => {
    const token = localStorage.getItem('admin_token')

    if (to.meta.requiresAuth && !token) {
        return next({ name: 'admin-login' })
    }
    if (to.meta.guestOnly && token) {
        return next({ name: 'admin-dashboard' })
    }
    next()
})

export default router
