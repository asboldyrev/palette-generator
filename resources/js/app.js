import { createApp } from 'vue'
import { createPinia } from 'pinia'
import router from '@app/bootstrap/router'
import yaMetrikaInit from '@app/bootstrap/ya-metrika'

import 'bulma/css/bulma.min.css'
import 'remixicon/fonts/remixicon.css'


import App from '@app/App.vue'

const pinia = createPinia()
const app = createApp(App)

app.use(pinia)
app.use(router)

app.mount('#app')

yaMetrikaInit()
