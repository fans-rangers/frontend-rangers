// Em produção o site e a API ficam no mesmo domínio (o nginx do container repassa /api), então a base é vazia.
// No `npm run dev` a API roda à parte, em localhost:2801. VITE_API_URL sobrescreve os dois casos.
const API_BASE = (import.meta.env.VITE_API_URL ?? (import.meta.env.DEV ? 'http://localhost:2801' : '')).replace(/\/+$/, '');
const TOKEN_KEY = 'fansrangers_api_token';

export function getStoredToken() {
    return localStorage.getItem(TOKEN_KEY) || '';
}

export function setStoredToken(token) {
    if (token) {
        localStorage.setItem(TOKEN_KEY, token);
    } else {
        localStorage.removeItem(TOKEN_KEY);
    }
}

export class ApiError extends Error {
    constructor(message, status, errors = {}) {
        super(message);
        this.name = 'ApiError';
        this.status = status;
        this.errors = errors;
    }
}

export function flattenErrors(errors = {}) {
    const out = {};
    for (const [field, value] of Object.entries(errors || {})) {
        out[field] = Array.isArray(value) ? value[0] : value;
    }
    return out;
}

export async function apiRequest(path, options = {}) {
    const { method = 'GET', body = null, query = null, isFormData = false } = options;

    let url = `${API_BASE}/api${path.startsWith('/') ? path : `/${path}`}`;
    if (query) {
        const params = new URLSearchParams();
        for (const [k, v] of Object.entries(query)) {
            if (v !== undefined && v !== null && v !== '') {
                params.set(k, String(v));
            }
        }
        const qs = params.toString();
        if (qs) url += `?${qs}`;
    }

    const headers = {
        Accept: 'application/json',
    };

    const token = getStoredToken();
    if (token) {
        headers.Authorization = `Bearer ${token}`;
    }

    let requestBody = undefined;
    if (body !== null && body !== undefined) {
        if (isFormData) {
            requestBody = body;
        } else {
            headers['Content-Type'] = 'application/json';
            requestBody = JSON.stringify(body);
        }
    }

    const response = await fetch(url, {
        method,
        headers,
        body: requestBody,
    });

    const contentType = response.headers.get('content-type') || '';
    const data = contentType.includes('application/json') ? await response.json() : null;

    if (!response.ok) {
        const message = data?.message || `Erro na comunicação com o servidor (${response.status}).`;
        throw new ApiError(message, response.status, flattenErrors(data?.errors));
    }

    return data;
}

export const api = {
    get: (path, query) => apiRequest(path, { method: 'GET', query }),
    post: (path, body) => apiRequest(path, { method: 'POST', body }),
    postForm: (path, formData) => apiRequest(path, { method: 'POST', body: formData, isFormData: true }),
};
