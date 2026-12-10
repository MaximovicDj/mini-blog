import { createRouter, createWebHistory } from 'vue-router'
import MainLayout from '@/components/layout/frontend/MainLayout.vue'
import HomePage from '@/pages/HomePage.vue'
import LoginPage from '@/pages/Auth/views/LoginPage.vue'
import RegisterPage from '@/pages/Auth/views/RegisterPage.vue'
import { pinia } from '@/stores'
import { useAuthStore } from '@/stores/auth'
import BackofficeLayout from '@/components/layout/backend/BackofficeLayout.vue'
import DashboardPage from '@/pages/DashboardPage.vue'
import CategoryIndex from '@/pages/Category/Index.vue'
import CategoryCreate from '@/pages/Category/Create.vue'
import ForgotPasswordPage from '@/pages/Auth/views/ForgotPasswordPage.vue'
import ResetPasswordPage from '@/pages/Auth/views/ResetPasswordPage.vue'
import VerifyEmailPage from '@/pages/Auth/views/VerifyEmailPage.vue'
import { isAxiosError } from 'axios'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      component: MainLayout,
      children: [
        {
          path: '',
          name: 'home',
          component: HomePage,
          meta: { title: 'MyBlog' },
        },
      ],
    },
    {
      path: '/login',
      name: 'login',
      component: LoginPage,
      meta: {
        title: 'Login | MyBlog',
        guestOnly: true,
      },
    },
    {
      path: '/register',
      name: 'register',
      component: RegisterPage,
      meta: {
        title: 'Register | MyBlog',
        guestOnly: true,
      },
    },
    {
      path: '/forgot-password',
      name: 'forgot-password',
      component: ForgotPasswordPage,
      meta: {
        title: 'Forgot password | MyBlog',
        guestOnly: true,
      },
    },
    {
      path: '/reset-password',
      name: 'reset-password',
      component: ResetPasswordPage,
      meta: {
        title: 'Reset password | MyBlog',
        guestOnly: true,
      },
    },
    {
      path: '/verify-email/:id?/:hash?',
      name: 'verify-email',
      component: VerifyEmailPage,
      meta: {
        title: 'Verify email | MyBlog',
        requiresAuth: true,
      },
    },
    {
      path: '/dashboard',
      alias: '/backoffice',
      component: BackofficeLayout,
      meta: {
        requiresAuth: true,
        requiresVerifiedEmail: true,
      },
      children: [
        {
          path: '',
          name: 'dashboard',
          component: DashboardPage,
          meta: { title: 'Dashboard | MyBlog' },
        },
        {
          path: 'categories',
          name: 'categories.index',
          component: CategoryIndex,
          meta: { title: 'Categories | MyBlog' },
        },
        {
          path: 'categories/create',
          name: 'categories.create',
          component: CategoryCreate,
          meta: { title: 'Create category | MyBlog' },
        },
      ],
    },
    {
      path: '/:pathMatch(.*)*',
      redirect: { name: 'home' },
    },
  ],
  scrollBehavior(to, _from, savedPosition) {
    if (savedPosition) {
      return savedPosition
    }

    if (to.hash === '#categories') {
      return { el: to.hash }
    }

    return { top: 0 }
  },
})

router.beforeEach(async (to) => {
  const auth = useAuthStore(pinia)

  try {
    await auth.initialize()
  } catch {
    if (to.meta.requiresAuth) {
      return {
        name: 'login',
        query: { redirect: to.fullPath },
      }
    }

    return true
  }

  if (to.meta.requiresAuth && !auth.isAuthenticated) {
    return {
      name: 'login',
      query: { redirect: to.fullPath },
    }
  }

  if (to.meta.requiresVerifiedEmail) {
    if (!auth.isEmailVerified) {
      return { name: 'verify-email' }
    }

    try {
      await auth.fetchBackofficeUser()
    } catch (error) {
      if (isAxiosError(error) && error.response?.status === 403) {
        return { name: 'verify-email' }
      }

      if (isAxiosError(error) && error.response?.status === 401) {
        return { name: 'login' }
      }

      return { name: 'home' }
    }
  }

  if (to.name === 'verify-email' && auth.isEmailVerified) {
    return { name: 'dashboard' }
  }

  if (to.meta.guestOnly && auth.isAuthenticated) {
    return { name: auth.isEmailVerified ? 'dashboard' : 'verify-email' }
  }
})

router.afterEach((to) => {
  document.title = typeof to.meta.title === 'string' ? to.meta.title : 'MyBlog'
})

export default router
