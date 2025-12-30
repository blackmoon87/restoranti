export const mediaRoutes = [
  {
    path: 'media',
    name: 'admin.media',
    meta: {
      title: 'admin::sidebar.media',
      icon: 'tabler-photo-video',
    },
    children: [
      {
        path: '',
        name: 'admin.media.index',
        component: () => import('@/pages/Admin/Media/Index.vue'),
        meta: {
          permission: 'admin.media.index',
        },
      },
    ],
  },
]
