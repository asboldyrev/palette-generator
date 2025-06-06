import HubPalette from '@app/pages/HubPalette.vue'
import CreatePalette from '@app/pages/CreatePalette.vue'
import Help from '@app/pages/Help.vue'
import Palette from '@app/pages/Palette.vue'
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
                path: 'palette/:palette',
                component: Palette,
                name: 'palette'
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
