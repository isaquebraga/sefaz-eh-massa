import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'
import LoginView from '../views/LoginView.vue'
import PainelAdminView from '../views/PainelAdminView.vue'
import ImpostosView from '../views/ImpostosView.vue'
import ErroAdmin from '../views/ErroAdmin.vue'
import { isAuthenticated } from '../auth.js'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'Home',
      component: HomeView,
    },
    {
      path: '/login',
      name: 'Login',
      component: LoginView,
    },
    {
      path: '/admin',
      name: 'PainelAdmin',
      component: PainelAdminView,
      meta: { requiresAuth: true },
    },
    {
      path: '/impostos',
      name: 'Impostos',
      component: ImpostosView,
    },
    {
      path: '/erro-admin',
      name: 'ErroAdmin',
      component: ErroAdmin,
    },
  ],
})

router.beforeEach((to) => {
  if (to.meta.requiresAuth && !isAuthenticated.value) {
    return '/erro-admin'
  }
  if (to.name === 'Login' && isAuthenticated.value) {
    return '/admin'
  }
})

export default router
