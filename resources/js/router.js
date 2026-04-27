import { createRouter, createWebHistory } from 'vue-router';
import Dashboard from './pages/Dashboard.vue';
import Login from './pages/Login.vue';
import Profile from './pages/Profile.vue';
import LicitatiiIndex from './pages/Licitatii/Index.vue';
import LicitatiiCreate from './pages/Licitatii/Create.vue';
import LicitatiiEdit from './pages/Licitatii/Edit.vue';
import LicitatiiShow from './pages/Licitatii/Show.vue';

const routes = [
    {
        path: '/login',
        name: 'login',
        component: Login,
        meta: { requiresAuth: false }
    },
    {
        path: '/',
        name: 'dashboard',
        component: Dashboard,
        meta: { requiresAuth: true }
    },
    {
        path: '/profile',
        name: 'profile',
        component: Profile,
        meta: { requiresAuth: true }
    },
    {
        path: '/licitatii',
        name: 'licitatii.index',
        component: LicitatiiIndex,
        meta: { requiresAuth: true }
    },
    {
        path: '/licitatii/create',
        name: 'licitatii.create',
        component: LicitatiiCreate,
        meta: { requiresAuth: true }
    },
    {
        path: '/licitatii/:id',
        name: 'licitatii.show',
        component: LicitatiiShow,
        meta: { requiresAuth: true }
    },
    {
        path: '/licitatii/:id/edit',
        name: 'licitatii.edit',
        component: LicitatiiEdit,
        meta: { requiresAuth: true }
    }
];

const router = createRouter({
    history: createWebHistory(),
    routes
});

router.beforeEach((to, from, next) => {
    const isAuthenticated = localStorage.getItem('isAuthenticated') === 'true';

    if (to.meta.requiresAuth && !isAuthenticated) {
        next({ name: 'login' });
    } else if (to.name === 'login' && isAuthenticated) {
        next({ name: 'dashboard' });
    } else {
        next();
    }
});

export default router;
