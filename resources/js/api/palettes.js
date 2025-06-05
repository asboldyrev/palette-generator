import request from '@app/api/request'

export function getPalettes(data) {
    return request('api/palettes', data)
}

export function getPalette(uuid) {
    return request(`api/palettes/${uuid}`)
}

export function storePalette(data, files) {
    return request('api/palettes/store', data, files)
}
