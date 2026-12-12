import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'

import LoginView from '../views/LoginView.vue'
import PricesView from '../views/PricesView.vue'
import ReportsView from '../views/ReportsView.vue'
import IssuePolicyView from '../views/IssuePolicyView.vue'
import PaymentView from '../views/PaymentView.vue'
import AfterPaymentView from '../views/AfterPaymentView.vue'
const router = createRouter({
  history: createWebHistory(),

  routes: [
    {
      path: '/',
      redirect: '/login'
    },
    {
      path: '/login',
      name: 'login',
      component: LoginView
    },
    {
      path: '/prices',
      name: 'prices',
      component: PricesView,
      meta: {
        requiresAuth: true
      }
    },
    {
      path: '/reports',
      name: 'reports',
      component: ReportsView,
      meta: {
        requiresAuth: true,
        role: 'manager'
      }
    },
    {
  path: '/policies/create',
  name: 'issue-policy',
  component: IssuePolicyView,
  meta: {
    requiresAuth: true
  }
},{
  path: '/policies/:id/payment',
  name: 'payment-summary',
  component: PaymentView,
  meta: {
    requiresAuth: true
  }
},{
  path: '/payment/result',
  name: 'payment-result',
  component: AfterPaymentView,
  meta: {
    requiresAuth: true
  }
},
    
  ]
})

router.beforeEach((to) => {
  const auth = useAuthStore()

  if (to.meta.requiresAuth && !auth.isAuthenticated) {
    return '/login'
  }

  if (to.meta.role && auth.user?.role !== to.meta.role) {
    return '/prices'
  }

  if (to.name === 'login' && auth.isAuthenticated) {
    if (auth.user?.role === 'manager') {
      return '/reports'
    }

    return '/prices'
  }

  return true
})

export default router