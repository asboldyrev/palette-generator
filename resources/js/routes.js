import HubPalette from '@app/pages/HubPalette.vue'
import CreatePalette from '@app/pages/CreatePalette.vue'
import Help from '@app/pages/Help.vue'

export default [
    {
        path: '/',
        children: [
            {
                path: '',
                component: HubPalette,
                name: 'index'
            },
            {
                path: 'create',
                component: CreatePalette,
                name: 'create'
            },
            {
                path: 'help',
                component: Help,
                name: 'help'
            },
        ],
    },

]
