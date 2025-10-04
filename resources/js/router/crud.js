import TasksIndex from '@/views/tasks/TasksIndex.vue'
import TasksCreate from '@/views/tasks/TasksCreate.vue'
import TasksEdit from '@/views/tasks/TasksEdit.vue'
import TasksView from '@/views/tasks/TasksView.vue'

export default [
    {
        path: '/tasks',
        name: 'tasks.index',
        component: TasksIndex,
        meta: { requiresAuth: true },
    },
    {
        path: '/tasks/create',
        name: 'tasks.create',
        component: TasksCreate,
        meta: { requiresAuth: true },
    },
    {
        path: '/tasks/:id/edit',
        name: 'tasks.edit',
        component: TasksEdit,
        meta: { requiresAuth: true },
        props: true,
    },
    {
        path: '/tasks/:id',
        name: 'tasks.view',
        component: TasksView,
        meta: { requiresAuth: true },
        props: true,
    },
];