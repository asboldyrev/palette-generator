import simpleFetch from '@app/api/simple-fetch'
import { useTokenStore } from '@app/stores/token'

export default async function (uri, body = {}, token) {
    const tokenStore = useTokenStore()

    let tryPermissions = 0

    if (!token) {
        await new Promise(resolve => {
            const checkInterval = setInterval(async () => {
                if (token || tryPermissions >= 20) {
                    clearInterval(checkInterval)
                    resolve()
                }
                token = await tokenStore.getToken()
                tryPermissions++
            }, 100)
        })
    }

    const headers = {
        Accept: 'application/json',
        'Content-Type': 'application/json;charset=utf-8',
    }

    const data = {
        method: 'post',
        headers,
        body: '',
    }

    if (body) {
        data.body = JSON.stringify(body)
    }

    if (token) {
        data.headers.Authorization = `Bearer ${token}`
    }

    return await simpleFetch(uri, data)
}
