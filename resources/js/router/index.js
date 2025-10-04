import { createRouter, createWebHistory } from 'vue-router';
import { isUserLoggedIn } from '@/auth/utils'

import crud from './crud'

import DashboardView from '@/views/DashboardView.vue';
import LoginView from '@/views/auth/LoginView.vue';    
import RegisterView from '@/views/auth/RegisterView.vue';
import NotFound from '@/views/NotFound.vue';
import Home from '@/views/dashboard/Home.vue';

const routes = [
    {
        name: 'dashboard',
        path: '/dashboard',
        component: DashboardView,
        meta: { requiresAuth: true },
        redirect: '/home',
        children: [
            {
                name: 'home',
                path: '/home',
                component: Home,
            },
            ...crud,
        ],
    },
    {
        name: 'login',
        path: '/login',
        component: LoginView,
    },
    {
        name: 'register',
        path: '/register',
        component: RegisterView,
    },
    {
        path: '/',
        redirect: '/login',
    },
    {
      path: '/:pathMatch(.*)*',
      name: 'NotFound',
      component: NotFound,
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes
});

router.beforeEach(function (to, from, next) {
  setTimeout(() => {
      window.scrollTo(0, 0);
  }, 300);

  if (to.meta.requiresAuth && !isUserLoggedIn()) {
    next({ name: 'login' });
  } else if ((to.name === 'login' || to.name === 'register') && isUserLoggedIn()) {
    next({ name: 'dashboard' });
  } else {
    next();
  }
});

export default router;