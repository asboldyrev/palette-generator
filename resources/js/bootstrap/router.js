import routes from '@app/routes'
import { createRouter, createWebHistory } from 'vue-router'
// import { useValidateErrors } from '@app/stores/validate-errors'

const router = createRouter({
    history: createWebHistory(),
    routes,
})

const firstPageRouteName = 'hub'

// router.beforeEach(async (to, from, next) => {
//     const validateErrorsStore = useValidateErrors();

//     validateErrorsStore.clearErrors();
// });

router.afterEach(async (to, from, next) => {
    if (process.env.NODE_ENV === 'production' && document?.ym) {
        document?.ym(document.ymCounter, 'hit', document.URL)
    }
})

export default router
