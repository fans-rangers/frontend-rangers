import { reactive } from 'vue';
import { api, ApiError } from '@/services/api';
import { useAuthStore } from '@/stores/auth';

// Dados da tela atual, carregados da API antes de cada navegação (ver router/index.js).
export const pageData = reactive({ props: {}, error: '' });

const OFFLINE = 'Não foi possível falar com o servidor.';

let currentRoute = null;
let latestRequest = 0;

export async function fetchPage(route) {
    const load = route.meta?.load;
    if (!load) return { props: {}, error: '' };
    try {
        return { props: await load(route), error: '' };
    } catch (err) {
        if (err?.status === 404) throw err;
        return { props: {}, error: err instanceof ApiError ? err.message : OFFLINE };
    }
}

export function commitPage(route, result) {
    latestRequest += 1;
    currentRoute = route;
    pageData.props = result.props;
    pageData.error = result.error;
}

export async function reloadPage() {
    if (!currentRoute) return;
    const request = ++latestRequest;
    const result = await fetchPage(currentRoute);
    // descarta a resposta se o usuário já navegou para outra tela
    if (request !== latestRequest) return;
    pageData.props = result.props;
    pageData.error = result.error;
}

export function handleApiError(err) {
    const auth = useAuthStore();
    if (err?.status === 401) auth.clearSession();
    auth.notifyError(err instanceof ApiError ? err.message : OFFLINE);
}

// POST avulso (curtir, marcar livro etc.). Use reload: true quando a tela precisa dos dados novos.
export async function sendAction(path, body = {}, { reload = false } = {}) {
    try {
        const data = await api.post(path, body);
        if (data?.message) useAuthStore().notifySuccess(data.message);
        if (reload) await reloadPage();
        return data;
    } catch (err) {
        handleApiError(err);
        return null;
    }
}
