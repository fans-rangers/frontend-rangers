import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '@/stores/auth';
import { api } from '@/services/api';
import { fetchPage, commitPage } from '@/composables/pageData';

const loadForum = async ({ query }) => {
    const { categoria, busca, filtro, page, aba } = query;
    const data = await api.get('/forum', { categoria, busca, filtro, page });
    return { ...data, initialTab: aba || 'forum' };
};

const routes = [
    {
        path: '/',
        name: 'home',
        component: () => import('@/Pages/Home.vue'),
        meta: { load: () => api.get('/home'), title: 'Início — Portal Oficial da Comunidade' },
    },
    {
        path: '/livros',
        name: 'books.index',
        component: () => import('@/Pages/Books/Index.vue'),
        meta: { load: () => api.get('/books'), title: 'Livros & Guia Cronológico — 5 Eras' },
    },
    {
        path: '/autor',
        name: 'author.index',
        component: () => import('@/Pages/Author/Index.vue'),
        meta: { load: () => api.get('/author'), title: 'O Autor — Memorial John Flanagan' },
    },
    {
        path: '/personagens',
        name: 'characters.index',
        component: () => import('@/Pages/Characters/Index.vue'),
        meta: { title: 'Personagens & Linhagens' },
    },
    {
        path: '/downloads',
        name: 'downloads.index',
        component: () => import('@/Pages/Downloads/Index.vue'),
        meta: { load: () => api.get('/downloads'), title: 'Arsenal Digital de Downloads' },
    },
    {
        path: '/forum',
        name: 'forum.index',
        component: () => import('@/Pages/Forum/Index.vue'),
        meta: { load: loadForum, title: 'Fórum FansRangers — Índice Geral de Discussões' },
    },
    {
        path: '/forum/minha-estante',
        redirect: '/forum?aba=estante',
    },
    {
        path: '/forum/novo',
        name: 'forum.create',
        component: () => import('@/Pages/Forum/Create.vue'),
        meta: { load: () => api.get('/forum/categories'), title: 'Redigir Novo Despacho — Fórum', requiresAuth: true },
    },
    {
        path: '/forum/topicos/:slug',
        name: 'forum.show',
        component: () => import('@/Pages/Forum/Show.vue'),
        meta: { load: ({ params }) => api.get(`/forum/topics/${encodeURIComponent(params.slug)}`), title: 'Despacho — Fórum FansRangers' },
    },
    {
        path: '/alistamento',
        name: 'register',
        component: () => import('@/Pages/Auth/Register.vue'),
        meta: { title: 'Alistamento — Dia da Escolha' },
    },
    {
        path: '/esqueci-senha',
        name: 'password.request',
        component: () => import('@/Pages/Auth/ForgotPassword.vue'),
        meta: { title: 'Recuperar Palavra de Passe' },
    },
    {
        path: '/redefinir-senha/:token',
        name: 'password.reset',
        component: () => import('@/Pages/Auth/ResetPassword.vue'),
        meta: { load: ({ params, query }) => ({ token: params.token, email: query.email || '' }), title: 'Redefinir Palavra de Passe' },
    },
    {
        path: '/login',
        redirect: '/forum',
    },
    {
        path: '/:pathMatch(.*)*',
        redirect: '/',
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior(to, from, savedPosition) {
        if (savedPosition) return savedPosition;
        if (to.hash) {
            return { el: to.hash, behavior: 'smooth' };
        }
        return { top: 0 };
    },
});

router.beforeEach(async (to) => {
    const auth = useAuthStore();

    if (to.meta?.title) {
        document.title = `${to.meta.title} — FansRangers`;
    } else {
        document.title = 'FansRangers — Ordem dos Arqueiros';
    }

    if (to.meta?.requiresAuth && !auth.isAuthenticated.value) {
        auth.notifyError('Faça login na Cabana de Acesso para continuar.');
        return { name: 'forum.index' };
    }

    return true;
});

let pending = null;

router.beforeResolve(async (to) => {
    try {
        pending = { path: to.fullPath, result: await fetchPage(to) };
    } catch {
        useAuthStore().notifyError('Esse pergaminho não foi encontrado.');
        return { name: 'forum.index' };
    }
    return true;
});

router.afterEach((to, from, failure) => {
    if (failure || pending?.path !== to.fullPath) return;
    commitPage(to, pending.result);
    const topicTitle = pending.result.props.topic?.title;
    if (topicTitle) document.title = `${topicTitle} — FansRangers`;
});

export default router;
