import request from '@app/api/request'

export function getPalettes(data) {
    return request('/api/palettes', data)
}

export function getPalette(id) {
    return request(`/api/palettes/${id}`)
}

export function storePalette(data, files) {
    return request('/api/palettes/store', data, files)
}
