export default [
  {
    path: '/',
    redirect: '/admin',
  },
  {
    path: '/online-menu/:slug',
    name: 'public.online_menu.index',
    component: () => import('@/pages/Public/OnlineMenu/Index.vue'),
  },
  {
    path: '/:pathMatch(.*)*',
    name: 'not-found',
    component: () => import('@/pages/Errors/404.vue'), // Adjust path
  },
]
