import { useUserStore } from '@/stores/userSession'
import axios from 'axios'

const backend_url = import.meta.env.VITE_BACKEND_URL

export const api = axios.create({
    baseURL: 'http://localhost:8000',
    headers: {
        "Access-Control-Allow-Origin": "x",
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json',
        'Access-Control-Allow-Methods': 'GET, POST, PATCH, PUT, DELETE, OPTIONS',
    }
})

api.interceptors.request.use((config) => {
    const userSession = useUserStore();
    if(userSession.token) {
        config.headers = {
            ...config.headers,
            Authorization: `Bearer ${userSession.token}`,
        };
    } else {
        console.warn("No Bearer token found in userSession");
    }
    console.debug("Request: ", { url: config.url, headers: config.headers});
    return config;
});


export async function get(path, form) {
    return await api.get(path, form);
}

export async function post(path, data, header) {
    console.log(data);
    return await api.post(path, data, header);
}

export async function patch(path, data) {
    return await api.patch(path, data);
}

export async function destroy(path) {
    return await api.delete(path);
}