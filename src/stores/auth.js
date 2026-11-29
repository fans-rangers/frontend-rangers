import { reactive, computed } from 'vue';
import { api, getStoredToken, setStoredToken } from '@/services/api';

const USER_KEY = 'fansrangers_user_cache';

function loadCachedUser() {
    try {
        const raw = localStorage.getItem(USER_KEY);
        return raw ? JSON.parse(raw) : null;
    } catch {
        return null;
    }
}

const state = reactive({
    user: getStoredToken() ? loadCachedUser() : null,
    token: getStoredToken(),
    initialized: false,
    flashSuccess: '',
    flashError: '',
});

let flashTimer = null;

function setFlash(type, message) {
    if (flashTimer) clearTimeout(flashTimer);
    state.flashSuccess = type === 'success' ? message : '';
    state.flashError = type === 'error' ? message : '';
    if (message) {
        flashTimer = setTimeout(() => {
            state.flashSuccess = '';
            state.flashError = '';
        }, 5000);
    }
}

export function useAuthStore() {
    const user = computed(() => state.user);
    const isAuthenticated = computed(() => Boolean(state.user && state.token));
    const flashSuccess = computed(() => state.flashSuccess);
    const flashError = computed(() => state.flashError);

    const setSession = (token, userData) => {
        state.token = token;
        state.user = userData;
        setStoredToken(token);
        if (userData) {
            localStorage.setItem(USER_KEY, JSON.stringify(userData));
        } else {
            localStorage.removeItem(USER_KEY);
        }
    };

    const clearSession = () => {
        state.token = '';
        state.user = null;
        setStoredToken('');
        localStorage.removeItem(USER_KEY);
    };

    const fetchMe = async () => {
        if (!state.token) {
            state.user = null;
            state.initialized = true;
            return null;
        }
        try {
            const data = await api.get('/me');
            state.user = data.user;
            localStorage.setItem(USER_KEY, JSON.stringify(data.user));
            state.initialized = true;
            return data.user;
        } catch {
            clearSession();
            state.initialized = true;
            return null;
        }
    };

    const logout = async () => {
        try {
            if (state.token) {
                const res = await api.post('/logout');
                clearSession();
                setFlash('success', res?.message || 'Você deixou a patrulha.');
                return;
            }
        } catch {
            // ignore network error on logout
        }
        clearSession();
        setFlash('success', 'Você deixou a patrulha. Até breve nas florestas de Araluen.');
    };

    return {
        user,
        isAuthenticated,
        flashSuccess,
        flashError,
        setSession,
        clearSession,
        fetchMe,
        logout,
        notifySuccess: (msg) => setFlash('success', msg),
        notifyError: (msg) => setFlash('error', msg),
    };
}
