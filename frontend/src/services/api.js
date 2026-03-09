import axios from "axios";

const api = axios.create({
    baseURL: import.meta.env.VITE_API_BASE_URL || 'http://127.0.0.1:8000/api',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
    }
})

export default {
    // fetch
    getUrls(page = 1) {
        return api.get('/urls?page=' + page)
    },

    // create
    createUrl(payload) {
        return api.post('/urls', payload)
    },

    // delete
    deleteUrl(id) {
        return api.delete('/urls/' + id)
    }
}
