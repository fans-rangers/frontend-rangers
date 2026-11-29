<script setup>
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';
import { sendAction } from '@/composables/pageData';
import AppLayout from '@/Layouts/AppLayout.vue';
import AuthSidebarCard from '@/Components/AuthSidebarCard.vue';
import RankBadge from '@/Components/RankBadge.vue';
import BookModal from '@/Components/BookModal.vue';
import { booksCatalog as allBooks, erasMeta } from '@/data/booksCatalog';

const props = defineProps({
    categories: { type: Array, default: () => [] },
    pinnedTopic: Object,
    topics: Object,
    trendingTopics: { type: Array, default: () => [] },
    recentReplies: { type: Array, default: () => [] },
    activeRangers: { type: Array, default: () => [] },
    allMembers: { type: Array, default: () => [] },
    downloads: { type: Array, default: () => [] },
    userReadCodes: { type: Array, default: () => [] },
    userWantCodes: { type: Array, default: () => [] },
    myTopics: { type: Array, default: () => [] },
    memberStats: { type: Object, default: () => ({ topics_count: 0, replies_count: 0 }) },
    initialTab: { type: String, default: 'forum' },
    filters: Object,
    forumStats: Object,
    rankCounts: Object,
});

const router = useRouter();
const { user } = useAuthStore();

const validTabs = ['forum', 'estante', 'meus-despachos', 'membros', 'bazar'];
const activeTab = ref(validTabs.includes(props.initialTab) ? props.initialTab : 'forum');

const forumTabs = [
    { id: 'forum', label: 'Fórum' },
    { id: 'estante', label: 'Minha Estante' },
    { id: 'meus-despachos', label: 'Meus Despachos' },
    { id: 'membros', label: 'Membros & Sentinelas' },
    { id: 'bazar', label: 'Bazar & Downloads' },
];

const switchTab = (tabId) => {
    activeTab.value = tabId;
};

// Minha Estante (controle individual: Já Li / Quero Ler)
const readSet = ref(new Set(props.userReadCodes));
const wantSet = ref(new Set(props.userWantCodes));
const shelfStatusFilter = ref(props.userReadCodes.length + props.userWantCodes.length > 0 ? 'shelf' : 'all');
const shelfEraFilter = ref('all');
const shelfSearch = ref('');
const selectedBook = ref(null);

const readCount = computed(() => readSet.value.size);
const wantCount = computed(() => wantSet.value.size);
const shelfCount = computed(() => readCount.value + wantCount.value);
const progressPct = computed(() => Math.round((readCount.value / allBooks.length) * 100));

const shelfEraProgress = computed(() => {
    return erasMeta.map((era) => {
        const eraBooks = allBooks.filter((b) => b.era === era.id);
        const done = eraBooks.filter((b) => readSet.value.has(b.code)).length;
        return { ...era, total: eraBooks.length, done };
    });
});

const shelfGroupedBooks = computed(() => {
    const q = shelfSearch.value.trim().toLowerCase();
    const list = [...allBooks]
        .filter((b) => {
            const isRead = readSet.value.has(b.code);
            const isWant = wantSet.value.has(b.code);
            if (shelfStatusFilter.value === 'shelf' && !isRead && !isWant) return false;
            if (shelfStatusFilter.value === 'read' && !isRead) return false;
            if (shelfStatusFilter.value === 'want' && !isWant) return false;
            if (shelfEraFilter.value !== 'all' && b.era !== Number(shelfEraFilter.value)) return false;
            if (q && !(`${b.title} ${b.orig} ${b.fief} ${b.summary}`.toLowerCase().includes(q))) return false;
            return true;
        })
        .sort((a, b) => a.chronoOrder - b.chronoOrder);

    return erasMeta
        .map((era) => ({ ...era, items: list.filter((b) => b.era === era.id) }))
        .filter((e) => e.items.length > 0);
});

const setBookStatus = (code, targetStatus) => {
    const nextRead = new Set(readSet.value);
    const nextWant = new Set(wantSet.value);
    const current = nextRead.has(code) ? 'read' : nextWant.has(code) ? 'want' : 'none';
    const finalStatus = current === targetStatus ? 'none' : targetStatus;

    nextRead.delete(code);
    nextWant.delete(code);
    if (finalStatus === 'read') nextRead.add(code);
    if (finalStatus === 'want') nextWant.add(code);

    readSet.value = nextRead;
    wantSet.value = nextWant;
    sendAction('/books/progress', { book_code: code, status: finalStatus });
};

const toggleBookRead = (code) => {
    setBookStatus(code, 'read');
};

const markAllShelfRead = () => {
    const allCodes = allBooks.map((b) => b.code);
    readSet.value = new Set(allCodes);
    wantSet.value = new Set();
    sendAction('/shelf/bulk', { action: 'mark_all', book_codes: allCodes });
};

const clearAllShelfRead = () => {
    readSet.value = new Set();
    wantSet.value = new Set();
    sendAction('/shelf/bulk', { action: 'clear_all', book_codes: [] });
};

const search = ref(props.filters?.busca ?? '');
const searchInputRef = ref(null);
const kingdomTime = ref('');
let clockInterval = null;

const focusSearch = () => {
    searchInputRef.value?.focus();
    searchInputRef.value?.scrollIntoView({ behavior: 'smooth', block: 'center' });
};

const updateClock = () => {
    const now = new Date();
    kingdomTime.value = now.toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit' }) + ' (GMT-3)';
};

onMounted(() => {
    updateClock();
    clockInterval = setInterval(updateClock, 30000);
});

onUnmounted(() => {
    if (clockInterval) clearInterval(clockInterval);
});

const groupedCategories = computed(() => {
    const groups = [];
    const map = new Map();
    for (const cat of props.categories) {
        const key = cat.group_name || 'Discussões Gerais';
        if (!map.has(key)) {
            const entry = { name: key, subtitle: cat.badge_label || 'Araluen', items: [] };
            map.set(key, entry);
            groups.push(entry);
        }
        map.get(key).items.push(cat);
    }
    return groups;
});

const subForumsBySlug = {
    'livros-canone': ['Ruínas de Gorlan', 'Ponte em Chamas', 'Terra do Gelo', 'Folha de Carvalho'],
    'teorias-debates': ['Linhagem de Halt', 'Os 50 Feudos', 'Kalkaras & Wargals'],
    'rpg-fanfics': ['D&D 5e', 'Tormenta20', 'Fichas Editáveis'],
};

const isFiltered = computed(() => Boolean(props.filters?.categoria || props.filters?.busca || props.filters?.filtro));

const applyFilter = (params) => {
    router.push({
        path: '/forum',
        query: {
            categoria: props.filters?.categoria || undefined,
            busca: search.value || undefined,
            filtro: props.filters?.filtro || undefined,
            ...params,
        },
    });
};

const clearFilters = () => {
    search.value = '';
    router.push('/forum');
};

// A tela é reaproveitada quando só a query muda (aba, filtro) ou ao entrar/sair da conta.
watch(() => props.initialTab, (tab) => {
    activeTab.value = validTabs.includes(tab) ? tab : 'forum';
});
watch(() => props.filters?.busca, (busca) => {
    search.value = busca ?? '';
});
watch(() => [props.userReadCodes, props.userWantCodes], ([read, want]) => {
    readSet.value = new Set(read);
    wantSet.value = new Set(want);
});

// Os links da paginação apontam para a API; aproveita só a query na rota do site.
const pageLink = (url) => ({ path: '/forum', query: Object.fromEntries(new URL(url).searchParams) });

const rankColorClass = (rank) => {
    if (rank === 'gold') return 'text-primary font-bold';
    if (rank === 'silver') return 'text-secondary font-semibold';
    return 'text-tertiary';
};

const downloadCovers = {
    'cartografia-50-feudos-4k': 'https://lh3.googleusercontent.com/aida-public/AB6AXuCbzRD5vIaoj7J66vWiq_ImGusTJy-r9ImayAKAhBX_6AicWoMKWUNt6W0ZSW9-FAHUebwwW7OjzJSzEIHZm6DVJjOPaU3KBFy-GQqxgf5iE7WQ0xth_WaPGBFeLnSA-p9hcZhK9WdNe8m6CVtrjIyVZ1-Sg80CoGfvbYJlwS4P0JtuRIRTKjXUJdfYNvZDRjjhvMkaEBrPbqWLxlT1jHuBY2t_TbeyM6AXvnetbSc',
    'sistema-rpg-d20-rangers': 'https://lh3.googleusercontent.com/aida-public/AB6AXuBAEeI1Dn75E0dDFjlT4cgZ7WOE-MwROQoLUkCc9kyHLuqai3C9r01nBfm5Ftow4sgjlXn1NXxelCkw6yvRlFs3uA6VmW3_tSInIHMGewqUafMjPsLPgF8I4r0TvWjFj6k3AUf6XuAhy_2f-KL-5mF_MacBTEsx_VaWHraZT8Ulq7-QpPc7yW-mwsys9r2LYDo8-y0kr1otzPpBWpR90uf-zfJimJZ7iybgyvy1ezw',
    'wallpapers-ultrawide-4k': 'https://lh3.googleusercontent.com/aida-public/AB6AXuBaiWcUZQjyqWQHuxajaiXVOjXkFeC1OvbT1W9d8CiDj4ebUpWHQwDZqEt3We-OsKTZPhP94T_h8j6JXEqQMBeXoiehCdqvmYjKOUCzDxXml9Vlv4vpPIquY8QKv3V0pAXJcRkRYqLFRCIOuZfiC3IlE_r0CgHtKYZ8l9Wjldm8mwURWQBXUFcgQCKWpaEORWG2gCiIcNSQiueQ7KU2r2LoR29EyGPBrZIBiN1F1BY',
    'guia-sonoro-pronuncia': 'https://lh3.googleusercontent.com/aida-public/AB6AXuDgee2un5ib2TlSlLkZ3dSW-Xj0y4CAYKFaQpKu8ehDFqOC1BbnqhAMBW28lXcNd5fefcc0jc6yRlDDXFZ8crmTvH_qHJiCM78oaVNqJgm5iVtAAtyvg0eN_w6uqqWuBOYtoXwU0S5zVRRwq33KZ_nybjFjFAa8zVnZD6ZGpgqHLq7TA4Qi89PnwryY3ONdMtU-bhxGR6ToCZvu3tM6wjxwDFAI0MSDd_LvGff3jA8',
};
</script>

<template>
    <AppLayout>
        <!-- HEADER ORGANIZADO DO FÓRUM (Exibido apenas para usuários logados • Alterna apenas o conteúdo abaixo) -->
        <div v-if="user" class="w-full border-b border-outline-variant/25 bg-surface-container-lowest">
            <!-- Linha 1: Abas Internas do Fórum (não muda navbar nem header, só troca a tela abaixo) -->
            <div class="w-full max-w-[1680px] mx-auto px-6 sm:px-10 lg:px-14 pt-4 flex items-end gap-1.5 overflow-x-auto no-scrollbar">
                <button
                    v-for="tab in forumTabs"
                    :key="tab.id"
                    type="button"
                    @click="switchTab(tab.id)"
                    :class="[
                        'px-5 py-2.5 rounded-t-lg text-sm transition-colors whitespace-nowrap focus:outline-none',
                        activeTab === tab.id
                            ? 'font-bold bg-[#6e5526] text-[#fff8ea]'
                            : 'font-semibold text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low'
                    ]"
                >
                    {{ tab.label }}
                    <span
                        v-if="tab.id === 'estante'"
                        class="ml-1.5 px-1.5 py-0.5 rounded bg-black/25 text-[11px] font-bold"
                    >
                        {{ readCount }}/{{ allBooks.length }}
                    </span>
                </button>
            </div>

            <!-- Linha 2: Sub-barra Bronze conectada à aba ativa -->
            <div class="w-full bg-[#6e5526] text-[#fdf4e3]">
                <div class="w-full max-w-[1680px] mx-auto px-6 sm:px-10 lg:px-14 py-2.5 flex flex-wrap items-center justify-between gap-3 text-[13px]">
                    <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                        <button
                            @click="switchTab('forum'); clearFilters()"
                            :class="[
                                'inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded font-semibold transition-colors',
                                activeTab === 'forum' && !isFiltered ? 'bg-black/25 text-[#fff8ea]' : 'text-[#f3e3c3] hover:bg-black/15 hover:text-white'
                            ]"
                        >
                            <span class="material-symbols-outlined text-base">schedule</span>
                            Tópicos Recentes
                        </button>
                        <button
                            @click="switchTab('forum'); focusSearch()"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded font-semibold text-[#f3e3c3] hover:bg-black/15 hover:text-white transition-colors"
                        >
                            Buscar no Fórum
                        </button>
                        <button
                            @click="switchTab('forum'); applyFilter({ filtro: 'sem-resposta', categoria: undefined })"
                            :class="[
                                'inline-flex items-center gap-1.5 px-3 py-1.5 rounded font-semibold transition-colors',
                                activeTab === 'forum' && filters?.filtro === 'sem-resposta' ? 'bg-black/25 text-[#fff8ea]' : 'text-[#f3e3c3] hover:bg-black/15 hover:text-white'
                            ]"
                        >
                            Pergaminhos Sem Resposta
                        </button>
                        <button
                            @click="switchTab('forum'); applyFilter({ filtro: 'destaque', categoria: undefined })"
                            :class="[
                                'inline-flex items-center gap-1.5 px-3 py-1.5 rounded font-semibold transition-colors',
                                activeTab === 'forum' && filters?.filtro === 'destaque' ? 'bg-black/25 text-[#fff8ea]' : 'text-[#f3e3c3] hover:bg-black/15 hover:text-white'
                            ]"
                        >
                            Em Destaque
                        </button>
                        <button
                            type="button"
                            @click="switchTab('membros')"
                            :class="[
                                'inline-flex items-center gap-1.5 px-3 py-1.5 rounded font-semibold transition-colors',
                                activeTab === 'membros' ? 'bg-black/25 text-[#fff8ea]' : 'text-[#f3e3c3] hover:bg-black/15 hover:text-white'
                            ]"
                        >
                            Quem Está Online
                        </button>
                    </div>
                    <span class="text-xs text-[#f3e3c3]">
                        Horário do Reino: <strong class="text-white">{{ kingdomTime }}</strong>
                    </span>
                </div>
            </div>

            <!-- Linha 3: Barra de Busca Full-Width -->
            <div class="w-full bg-surface-container-low border-b border-outline-variant/20">
                <form
                    @submit.prevent="applyFilter({ busca: search })"
                    class="w-full max-w-[1680px] mx-auto px-6 sm:px-10 lg:px-14 py-3 flex items-center gap-3"
                >
                    <div class="relative flex-1">
                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-outline text-lg">search</span>
                        <input
                            ref="searchInputRef"
                            v-model="search"
                            type="text"
                            placeholder="Pesquise aqui o que você deseja: Livros, Personagens, Teorias, Mapas..."
                            class="w-full pl-11 pr-4 py-2 rounded-lg bg-surface-container-lowest border border-outline-variant/30 text-on-surface placeholder:text-outline text-sm focus:outline-none focus:ring-1 focus:ring-primary"
                        />
                    </div>
                    <button
                        type="submit"
                        class="px-6 py-2 rounded-lg bg-secondary-container text-secondary hover:bg-primary hover:text-on-primary text-xs font-bold uppercase tracking-wider transition-colors shrink-0"
                    >
                        Buscar
                    </button>
                </form>
            </div>

            <!-- Linha 4: Canais em Tempo Real (Taverna & Pombo Correio) -->
            <div class="w-full bg-surface-container/60">
                <div class="w-full max-w-[1680px] mx-auto px-6 sm:px-10 lg:px-14 py-3 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-secondary-container/70 text-secondary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-lg">chat</span>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-on-surface">Procurando um chat em tempo real para conversar com outros arqueiros, sentinelas e staff?</p>
                            <p class="text-[11px] text-on-surface-variant">Junte-se aos nossos canais oficiais de comunicação rápida, clube de leitura e eventos ao vivo.</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-3 shrink-0">
                        <div class="flex items-center gap-3 px-3.5 py-2 rounded-lg bg-surface-container-low border border-outline-variant/25">
                            <div>
                                <span class="text-xs font-bold text-on-surface block leading-tight">Taverna dos Arqueiros</span>
                                <span class="text-[10px] text-secondary flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                                    {{ Math.max(activeRangers.length, 42) }} sentinelas online
                                </span>
                            </div>
                            <RouterLink to="/forum/novo" class="px-3 py-1 rounded bg-secondary-container text-secondary hover:bg-secondary hover:text-on-secondary text-[10px] font-bold uppercase transition-colors">
                                Acessar
                            </RouterLink>
                        </div>
                        <div class="flex items-center gap-3 px-3.5 py-2 rounded-lg bg-surface-container-low border border-outline-variant/25">
                            <div>
                                <span class="text-xs font-bold text-on-surface block leading-tight">Pombo Correio Real</span>
                                <span class="text-[10px] text-primary flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                                    {{ Math.max(forumStats?.members_total ?? 0, 4) }} membros
                                </span>
                            </div>
                            <RouterLink to="/alistamento" class="px-3 py-1 rounded bg-primary text-on-primary hover:bg-primary-fixed-dim text-[10px] font-bold uppercase transition-colors">
                                Entrar
                            </RouterLink>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ABA 1: ÍNDICE DO FÓRUM (ou visitante não logado) -->
        <div v-if="!user || activeTab === 'forum'" class="w-full max-w-[1680px] mx-auto px-6 sm:px-10 lg:px-14 py-6 flex flex-col gap-6">
            <!-- Título Principal do Fórum + Botão Criar Novo Tópico -->
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <div class="text-[11px] text-outline flex items-center gap-1.5 mb-1">
                        <RouterLink to="/" class="hover:text-primary">Início</RouterLink>
                        <span>/</span>
                        <span class="text-secondary">Fórum FansRangers</span>
                        <span>/</span>
                        <span class="text-on-surface-variant">Índice Geral de Discussões</span>
                    </div>
                    <h1 class="font-serif text-2xl sm:text-3xl font-bold text-primary tracking-tight">
                        FÓRUM FANSRANGERS — A MAIOR COMUNIDADE DE ARQUEIROS E GUARDIÕES DE ARALUEN
                    </h1>
                </div>
                <div class="flex items-center gap-2.5 shrink-0">
                    <RouterLink
                        to="/forum/novo"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-primary text-on-primary text-xs font-bold uppercase tracking-wider shadow-md hover:bg-primary-fixed-dim transition-all"
                    >
                        <span class="material-symbols-outlined text-base">add_circle</span>
                        <span>Criar Novo Tópico</span>
                    </RouterLink>
                    <RouterLink
                        to="/downloads"
                        class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-lg bg-secondary-container text-secondary border border-secondary/30 text-xs font-bold hover:bg-secondary hover:text-on-secondary transition-all"
                    >
                        <span class="material-symbols-outlined text-base">upload_file</span>
                        <span>Anexar Tomo</span>
                    </RouterLink>
                </div>
            </div>

            <!-- MAIN GRID: Conteúdo fluido + Sidebar larga 420px -->
            <div class="grid grid-cols-1 xl:grid-cols-[minmax(0,1fr)_420px] gap-7 items-start">
                <!-- COLUNA PRINCIPAL -->
                <div class="min-w-0 flex flex-col gap-6">
                    <!-- MODO ÍNDICE DE CATEGORIAS (quando não está filtrado) -->
                    <template v-if="!isFiltered">
                        <section
                            v-for="group in groupedCategories"
                            :key="group.name"
                            class="rounded-xl bg-surface-container border border-outline-variant/25 overflow-hidden shadow-lg"
                        >
                            <!-- Cabeçalho do Bloco de Categoria -->
                            <div class="px-5 py-3 bg-surface-container-high border-b border-outline-variant/25 flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-sm bg-primary"></span>
                                    <h2 class="text-xs font-bold text-primary uppercase tracking-widest">{{ group.name }}</h2>
                                </div>
                                <span class="text-[11px] text-outline hidden sm:inline">{{ group.subtitle }}</span>
                            </div>

                            <!-- Linhas das Categorias -->
                            <div class="divide-y divide-outline-variant/15">
                                <div
                                    v-for="cat in group.items"
                                    :key="cat.id"
                                    class="px-5 py-4 hover:bg-surface-container-high/60 transition-colors grid grid-cols-1 md:grid-cols-12 gap-4 items-center"
                                >
                                    <!-- Ícone + Título + Descrição + Sub-fóruns (6 cols) -->
                                    <div class="md:col-span-6 flex items-start gap-3.5 min-w-0">
                                        <button
                                            @click="applyFilter({ categoria: cat.slug, filtro: undefined })"
                                            class="w-10 h-10 rounded-lg bg-secondary-container/70 text-secondary flex items-center justify-center shrink-0 mt-0.5 hover:bg-primary hover:text-on-primary transition-colors"
                                        >
                                            <span class="material-symbols-outlined text-xl">{{ cat.icon || 'forum' }}</span>
                                        </button>
                                        <div class="min-w-0">
                                            <button
                                                @click="applyFilter({ categoria: cat.slug, filtro: undefined })"
                                                class="text-left text-sm font-bold text-on-surface hover:text-primary transition-colors block"
                                            >
                                                {{ cat.name }}
                                            </button>
                                            <p class="text-xs text-on-surface-variant mt-0.5 line-clamp-2 leading-relaxed">
                                                {{ cat.description }}
                                            </p>
                                            <div v-if="subForumsBySlug[cat.slug]" class="flex flex-wrap items-center gap-2 mt-1.5 text-[10px]">
                                                <span class="text-outline font-semibold">Sub-fóruns:</span>
                                                <button
                                                    v-for="sub in subForumsBySlug[cat.slug]"
                                                    :key="sub"
                                                    @click="applyFilter({ busca: sub, categoria: undefined })"
                                                    class="text-secondary hover:text-primary hover:underline"
                                                >
                                                    {{ sub }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Contadores Tópicos / Mensagens (2 cols) -->
                                    <div class="md:col-span-2 flex md:flex-col items-center md:items-end justify-start gap-3 md:gap-0.5 text-xs shrink-0">
                                        <span class="font-bold text-on-surface">{{ cat.topics_count }} <span class="font-normal text-outline text-[11px]">Tópicos</span></span>
                                        <span class="text-on-surface-variant text-[11px]">{{ cat.replies_count }} Mensagens</span>
                                    </div>

                                    <!-- Último Tópico da Categoria (4 cols) -->
                                    <div class="md:col-span-4 min-w-0">
                                        <RouterLink
                                            v-if="cat.latest_topic"
                                            :to="`/forum/topicos/${cat.latest_topic.slug}`"
                                            class="flex items-center gap-2.5 p-2 rounded-lg bg-surface-container-low/70 hover:bg-surface-container-highest transition-colors"
                                        >
                                            <div class="w-8 h-8 rounded-full bg-primary-container text-primary font-bold text-xs flex items-center justify-center shrink-0">
                                                {{ cat.latest_topic.author_name?.charAt(0).toUpperCase() }}
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <span class="text-xs font-semibold text-on-surface block truncate">{{ cat.latest_topic.title }}</span>
                                                <span class="text-[10px] text-outline block truncate">
                                                    {{ cat.latest_topic.updated_human }} • <strong class="text-secondary">{{ cat.latest_topic.author_name }}</strong>
                                                </span>
                                            </div>
                                        </RouterLink>
                                        <div v-else class="text-[11px] text-outline italic px-2">
                                            Nenhum despacho ainda — seja o primeiro!
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </template>

                    <!-- FILTRO ATIVO BANNER -->
                    <div v-if="isFiltered" class="px-4 py-3 rounded-lg bg-secondary-container/40 border border-secondary/30 flex items-center justify-between text-xs">
                        <span class="text-on-surface">
                            Exibindo tópicos filtrados
                            <strong v-if="filters?.categoria" class="text-primary"> • Categoria: {{ filters.categoria }}</strong>
                            <strong v-if="filters?.busca" class="text-primary"> • Busca: "{{ filters.busca }}"</strong>
                            <strong v-if="filters?.filtro" class="text-primary"> • {{ filters.filtro }}</strong>
                        </span>
                        <button @click="clearFilters" class="text-primary font-bold hover:underline">Voltar ao Índice Geral</button>
                    </div>

                    <!-- LISTA DE DISCUSSÕES RECENTES & TÓPICO FIXADO -->
                    <section class="rounded-xl bg-surface-container border border-outline-variant/25 overflow-hidden shadow-lg">
                        <div class="px-5 py-3 bg-surface-container-high border-b border-outline-variant/25 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-base">history</span>
                                <h2 class="text-xs font-bold text-primary uppercase tracking-widest">
                                    {{ isFiltered ? 'Resultados da Busca / Categoria' : 'Discussões Recentes na Távola' }}
                                </h2>
                            </div>
                            <span class="text-[11px] text-outline">{{ topics.total }} tópicos registrados</span>
                        </div>

                        <div class="divide-y divide-outline-variant/15">
                            <!-- Tópico Fixado -->
                            <RouterLink
                                v-if="pinnedTopic && !isFiltered"
                                :to="`/forum/topicos/${pinnedTopic.slug}`"
                                class="block px-5 py-4 bg-primary/5 hover:bg-primary/10 transition-colors"
                            >
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="flex items-start gap-3 min-w-0">
                                        <span class="material-symbols-outlined text-primary text-xl mt-0.5">push_pin</span>
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-2 flex-wrap mb-0.5">
                                                <span class="px-2 py-0.5 rounded bg-primary/20 text-primary text-[10px] font-bold uppercase">Fixado pelo Conselho</span>
                                                <span class="text-[11px] text-secondary">{{ pinnedTopic.category?.name }}</span>
                                            </div>
                                            <h3 class="font-serif text-lg font-bold text-on-surface hover:text-primary">{{ pinnedTopic.title }}</h3>
                                            <span class="text-[11px] text-outline">Por {{ pinnedTopic.author?.name }} • {{ pinnedTopic.views_count }} leituras</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-4 text-xs shrink-0">
                                        <span class="text-on-surface-variant">{{ pinnedTopic.replies_count }} respostas</span>
                                        <span class="text-primary font-bold flex items-center gap-1">
                                            <span class="material-symbols-outlined text-sm material-symbols-filled">favorite</span>
                                            {{ pinnedTopic.likes_count }}
                                        </span>
                                    </div>
                                </div>
                            </RouterLink>

                            <!-- Tópicos -->
                            <RouterLink
                                v-for="topic in topics.data"
                                :key="topic.id"
                                :to="`/forum/topicos/${topic.slug}`"
                                class="block px-5 py-4 hover:bg-surface-container-high/60 transition-colors"
                            >
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="flex items-start gap-3.5 min-w-0">
                                        <div class="w-10 h-10 rounded-full bg-secondary-container text-primary font-serif font-bold text-base flex items-center justify-center shrink-0">
                                            {{ topic.author?.name?.charAt(0).toUpperCase() }}
                                        </div>
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-2 flex-wrap mb-0.5">
                                                <span class="px-2 py-0.5 rounded bg-surface-container-highest text-secondary text-[10px] font-semibold">
                                                    {{ topic.category?.name }}
                                                </span>
                                                <span class="text-[11px] text-outline">{{ topic.fief_origin }}</span>
                                                <span v-if="topic.has_spoiler" class="px-1.5 py-0.5 rounded bg-error-container text-error text-[10px] font-bold uppercase">Spoiler</span>
                                                <RankBadge :rank="topic.author?.rank" />
                                            </div>
                                            <h3 class="font-serif text-base font-bold text-on-surface hover:text-primary truncate">{{ topic.title }}</h3>
                                            <span class="text-[11px] text-on-surface-variant">
                                                Por <strong class="text-on-surface">{{ topic.author?.name }}</strong>
                                                <span v-if="topic.book_ref"> • {{ topic.book_ref }}</span>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-4 text-xs text-on-surface-variant shrink-0">
                                        <span class="flex items-center gap-1">
                                            <span class="material-symbols-outlined text-sm text-outline">mode_comment</span>
                                            {{ topic.replies_count }}
                                        </span>
                                        <span class="flex items-center gap-1 text-primary font-semibold">
                                            <span class="material-symbols-outlined text-sm">favorite</span>
                                            {{ topic.likes_count }}
                                        </span>
                                    </div>
                                </div>
                            </RouterLink>

                            <div v-if="topics.data.length === 0" class="p-8 text-center text-xs text-on-surface-variant">
                                Nenhum despacho encontrado para este filtro.
                            </div>
                        </div>

                        <!-- Paginação -->
                        <div v-if="topics.links?.length > 3" class="px-5 py-3 bg-surface-container-low border-t border-outline-variant/20 flex flex-wrap justify-center gap-1.5">
                            <template v-for="(link, idx) in topics.links" :key="idx">
                                <RouterLink
                                    v-if="link.url"
                                    :to="pageLink(link.url)"
                                    v-html="link.label"
                                    :class="['px-3 py-1 rounded text-xs font-semibold', link.active ? 'bg-primary text-on-primary' : 'bg-surface-container-high text-on-surface-variant hover:text-on-surface']"
                                />
                            </template>
                        </div>
                    </section>

                    <!-- ARSENAL DE DOWNLOADS & BIBLIOTECA + UPLOAD DE TOMO -->
                    <section class="rounded-xl bg-surface-container border border-outline-variant/25 p-6 shadow-lg flex flex-col gap-5">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <h2 class="font-serif text-xl font-bold text-on-surface flex items-center gap-2">
                                    <span class="material-symbols-outlined text-primary">local_library</span>
                                    Arsenal de Downloads &amp; Biblioteca
                                </h2>
                                <p class="text-xs text-on-surface-variant">Tomos, mapas de reconhecimento e manuais autorizados pelos Arqueiros Seniores.</p>
                            </div>
                            <RouterLink to="/downloads" class="px-3 py-1 rounded bg-secondary-container text-secondary text-[11px] font-bold uppercase tracking-wider self-start sm:self-auto">
                                Ver Biblioteca Completa
                            </RouterLink>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div
                                v-for="dl in downloads"
                                :key="dl.id"
                                class="p-4 rounded-xl bg-surface-container-low border border-outline-variant/20 flex flex-col justify-between gap-3"
                            >
                                <div class="flex gap-3.5">
                                    <div class="w-20 h-20 rounded-lg bg-surface-container-highest overflow-hidden shrink-0">
                                        <img
                                            :src="dl.cover_url || downloadCovers[dl.slug]"
                                            :alt="dl.title"
                                            class="w-full h-full object-cover"
                                        />
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <span class="text-[10px] font-bold text-primary uppercase">{{ dl.format_meta }} • {{ dl.file_size }}</span>
                                        <h3 class="text-sm font-bold text-on-surface truncate mt-0.5">{{ dl.title }}</h3>
                                        <p class="text-xs text-on-surface-variant line-clamp-2 mt-1">{{ dl.description }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between pt-2 border-t border-outline-variant/15">
                                    <span class="text-[11px] text-primary font-semibold">★ 4.9 ({{ dl.downloads_count }} dls)</span>
                                    <RouterLink
                                        to="/downloads"
                                        class="px-3.5 py-1.5 rounded bg-primary text-on-primary text-[11px] font-bold hover:bg-primary-fixed-dim inline-flex items-center gap-1 transition-colors"
                                    >
                                        <span class="material-symbols-outlined text-sm">download</span>
                                        Baixar Pergaminho
                                    </RouterLink>
                                </div>
                            </div>
                        </div>

                        <!-- Dropzone Compartilhar Pergaminho -->
                        <RouterLink
                            to="/forum/novo"
                            class="p-6 rounded-xl bg-surface-container-lowest border border-dashed border-outline-variant/40 hover:border-primary/60 text-center flex flex-col items-center gap-2 transition-colors"
                        >
                            <div class="w-10 h-10 rounded-lg bg-primary-container/60 text-primary flex items-center justify-center">
                                <span class="material-symbols-outlined">cloud_upload</span>
                            </div>
                            <span class="text-sm font-bold text-on-surface">Anexar e Compartilhar seu Próprio Pergaminho ou Tomo</span>
                            <span class="text-xs text-on-surface-variant">Envie PDFs de fanfics, fichas de RPG, análises de capítulos ou mapas táticos (até 15MB • Moderação Ativa)</span>
                        </RouterLink>
                    </section>
                </div>

                <!-- SIDEBAR DIREITA (350px fixa em telas largas) -->
                <aside class="w-full flex flex-col gap-5">
                    <!-- 1. Cabana de Acesso (Login / Perfil) -->
                    <AuthSidebarCard />

                    <!-- 2. Sentinelas Online Agora -->
                    <div id="sentinelas-online" class="p-5 rounded-xl bg-surface-container border border-outline-variant/25 shadow-lg flex flex-col gap-3">
                        <div class="flex items-center justify-between pb-2 border-b border-outline-variant/20">
                            <span class="text-xs font-bold uppercase tracking-wider text-secondary flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-secondary"></span>
                                Sentinelas Online Agora
                            </span>
                            <span class="px-2 py-0.5 rounded bg-secondary-container text-secondary text-[10px] font-bold">
                                {{ activeRangers.length }} ativos
                            </span>
                        </div>
                        <div class="flex flex-wrap gap-x-2 gap-y-1 text-xs leading-relaxed">
                            <span
                                v-for="(ranger, i) in activeRangers"
                                :key="ranger.id"
                                :class="rankColorClass(ranger.rank)"
                            >
                                {{ ranger.name }}<span v-if="i < activeRangers.length - 1" class="text-outline">,</span>
                            </span>
                        </div>
                        <div class="pt-2 border-t border-outline-variant/15 flex items-center justify-between text-[11px] text-outline">
                            <span>Total no reino: <strong class="text-on-surface">{{ forumStats?.members_total ?? 0 }}</strong></span>
                            <span>Ouro: {{ rankCounts?.gold ?? 0 }} • Prata: {{ rankCounts?.silver ?? 0 }}</span>
                        </div>
                    </div>

                    <!-- 3. Tópicos em Alta (Trending 24h) -->
                    <div class="p-5 rounded-xl bg-surface-container border border-outline-variant/25 shadow-lg flex flex-col gap-3">
                        <div class="flex items-center justify-between pb-2 border-b border-outline-variant/20">
                            <span class="text-xs font-bold uppercase tracking-wider text-primary flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-sm">bolt</span>
                                Tópicos em Alta
                            </span>
                            <span class="text-[10px] text-outline">24 horas</span>
                        </div>
                        <div class="flex flex-col gap-3">
                            <RouterLink
                                v-for="t in trendingTopics"
                                :key="t.id"
                                :to="`/forum/topicos/${t.slug}`"
                                class="flex flex-col gap-1 p-2.5 rounded-lg bg-surface-container-low hover:bg-surface-container-high transition-colors"
                            >
                                <span class="text-xs font-semibold text-on-surface line-clamp-2 leading-snug hover:text-primary">{{ t.title }}</span>
                                <div class="flex items-center justify-between text-[10px] text-outline">
                                    <span>{{ t.author?.name }}</span>
                                    <span class="text-primary font-bold">{{ t.likes_count }} apoios • {{ t.replies_count }} resp.</span>
                                </div>
                            </RouterLink>
                        </div>
                    </div>

                    <!-- 4. Estatísticas do Reino (Grid 2x2) -->
                    <div class="p-5 rounded-xl bg-surface-container border border-outline-variant/25 shadow-lg flex flex-col gap-3">
                        <span class="text-xs font-bold uppercase tracking-wider text-on-surface pb-2 border-b border-outline-variant/20">
                            Estatísticas do Reino
                        </span>
                        <div class="grid grid-cols-2 gap-2.5">
                            <div class="p-3 rounded-lg bg-surface-container-low">
                                <span class="text-[10px] text-outline block">Tópicos Criados</span>
                                <span class="font-serif text-lg font-bold text-primary">{{ forumStats?.topics_total ?? 0 }}</span>
                            </div>
                            <div class="p-3 rounded-lg bg-surface-container-low">
                                <span class="text-[10px] text-outline block">Total de Mensagens</span>
                                <span class="font-serif text-lg font-bold text-on-surface">{{ forumStats?.replies_total ?? 0 }}</span>
                            </div>
                            <div class="p-3 rounded-lg bg-surface-container-low">
                                <span class="text-[10px] text-outline block">Arqueiros &amp; Aliados</span>
                                <span class="font-serif text-lg font-bold text-secondary">{{ forumStats?.members_total ?? 0 }}</span>
                            </div>
                            <div class="p-3 rounded-lg bg-surface-container-low">
                                <span class="text-[10px] text-outline block">Novo Aprendiz</span>
                                <span class="text-xs font-bold text-primary truncate block mt-1">{{ forumStats?.newest_member }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- 5. Fogueira da Comunidade (Feed ao vivo) -->
                    <div class="p-5 rounded-xl bg-surface-container border border-outline-variant/25 shadow-lg flex flex-col gap-3">
                        <div class="flex items-center justify-between pb-2 border-b border-outline-variant/20">
                            <span class="text-xs font-bold uppercase tracking-wider text-primary flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-sm">local_fire_department</span>
                                Fogueira da Comunidade
                            </span>
                            <span class="text-[10px] text-secondary font-semibold">Ao vivo</span>
                        </div>
                        <div class="flex flex-col gap-3">
                            <RouterLink
                                v-for="reply in recentReplies"
                                :key="reply.id"
                                :to="`/forum/topicos/${reply.topic_slug}`"
                                class="p-3 rounded-lg bg-surface-container-low hover:bg-surface-container-high transition-colors flex flex-col gap-1"
                            >
                                <div class="flex items-center justify-between text-[11px]">
                                    <span :class="rankColorClass(reply.author_rank)">{{ reply.author_name }}</span>
                                    <span class="text-[10px] text-outline">{{ reply.created_human }}</span>
                                </div>
                                <p class="text-[11px] text-on-surface-variant italic line-clamp-2">“{{ reply.body }}”</p>
                            </RouterLink>
                        </div>
                    </div>

                    <!-- 6. Top Contribuidores -->
                    <div class="p-5 rounded-xl bg-surface-container border border-outline-variant/25 shadow-lg flex flex-col gap-3">
                        <div class="flex items-center justify-between pb-2 border-b border-outline-variant/20">
                            <span class="text-xs font-bold uppercase tracking-wider text-primary flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-sm">workspace_premium</span>
                                Top Contribuidores
                            </span>
                            <span class="text-[10px] text-outline uppercase">Biblioteca</span>
                        </div>
                        <div class="flex flex-col gap-2.5">
                            <div
                                v-for="(ranger, index) in activeRangers.slice(0, 3)"
                                :key="ranger.id"
                                class="flex items-center justify-between gap-2 p-2.5 rounded-lg bg-surface-container-low"
                            >
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-6 h-6 rounded-full bg-primary-container text-primary text-[11px] font-bold flex items-center justify-center shrink-0">
                                        {{ index + 1 }}º
                                    </span>
                                    <div class="min-w-0">
                                        <span class="text-xs font-bold text-on-surface block truncate">{{ ranger.name }}</span>
                                        <span class="text-[10px] text-outline block truncate">{{ ranger.fief }}</span>
                                    </div>
                                </div>
                                <RankBadge :rank="ranger.rank" />
                            </div>
                        </div>
                    </div>

                    <!-- 7. Regras da Fogueira -->
                    <div class="p-5 rounded-xl bg-surface-container border border-outline-variant/25 shadow-lg flex flex-col gap-3">
                        <span class="text-xs font-bold uppercase tracking-wider text-primary flex items-center gap-1.5 pb-2 border-b border-outline-variant/20">
                            <span class="material-symbols-outlined text-sm">gavel</span>
                            Regras da Fogueira
                        </span>
                        <ul class="flex flex-col gap-2.5 text-[11px] text-on-surface-variant leading-relaxed">
                            <li class="flex items-start gap-2">
                                <span class="material-symbols-outlined text-primary text-sm shrink-0">check_circle</span>
                                <span><strong class="text-on-surface">Respeito à Obra:</strong> homenageamos o legado de John Flanagan em todas as discussões.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="material-symbols-outlined text-primary text-sm shrink-0">check_circle</span>
                                <span><strong class="text-on-surface">Tags Obrigatórias:</strong> marque a insígnia [Spoiler] ao citar eventos pós-Livro 4.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="material-symbols-outlined text-primary text-sm shrink-0">check_circle</span>
                                <span><strong class="text-on-surface">Acervo Permitido:</strong> fanfics, fichas de RPG e materiais livres da comunidade.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="material-symbols-outlined text-primary text-sm shrink-0">check_circle</span>
                                <span><strong class="text-on-surface">Tratado de Paz:</strong> respeito mútuo entre todos os feudos e aprendizes.</span>
                            </li>
                        </ul>
                    </div>

                    <!-- 8. O Princípio dos Arqueiros -->
                    <div class="p-5 rounded-xl bg-surface-container-low border border-outline-variant/20 flex flex-col gap-2">
                        <div class="flex items-center gap-1.5 text-primary">
                            <span class="material-symbols-outlined text-base">format_quote</span>
                            <span class="text-[10px] uppercase font-bold tracking-wider">O Princípio dos Arqueiros</span>
                        </div>
                        <p class="text-xs text-on-surface italic leading-relaxed">
                            “Um arqueiro não se torna invisível por magia, mas por quietude, atenção e paciência com a terra sob suas botas.”
                        </p>
                        <span class="text-[11px] text-outline text-right">— John Flanagan</span>
                    </div>
                </aside>
            </div>
        </div>

        <!-- ABA 2: MINHA ESTANTE DE LIVROS (somente logado, dentro do Fórum) -->
        <div v-else-if="activeTab === 'estante'" class="w-full max-w-[1680px] mx-auto px-6 sm:px-10 lg:px-14 py-6 flex flex-col gap-6">
            <section class="rounded-2xl bg-surface-container-low border border-outline-variant/25 p-6 sm:p-8 flex flex-col gap-6">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-6 flex items-center gap-5">
                        <div class="w-16 h-16 rounded-full bg-secondary-container text-primary font-serif font-bold text-3xl flex items-center justify-center border border-primary/40 shrink-0">
                            {{ user?.name?.charAt(0).toUpperCase() }}
                        </div>
                        <div class="min-w-0 flex flex-col gap-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-[11px] font-bold uppercase tracking-widest text-secondary">Estante Particular do Arqueiro</span>
                                <RankBadge v-if="user?.rank" :rank="user.rank" />
                            </div>
                            <h2 class="font-serif text-2xl sm:text-3xl font-bold text-primary truncate">{{ user?.name }}</h2>
                            <p class="text-xs text-on-surface-variant">
                                {{ user?.fief }} • <strong class="text-on-surface">{{ memberStats.topics_count }}</strong> tópicos • <strong class="text-on-surface">{{ memberStats.replies_count }}</strong> respostas
                            </p>
                        </div>
                    </div>

                    <div class="lg:col-span-6 bg-surface-container p-5 rounded-xl border border-outline-variant/20 flex flex-col gap-4">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <span class="text-[10px] uppercase tracking-wider text-outline font-bold block">Progresso na Ordem</span>
                                <span class="font-serif text-xl font-bold text-on-surface">{{ readCount }} de {{ allBooks.length }} Livros Lidos</span>
                            </div>
                            <div class="w-14 h-14 rounded-full bg-secondary-container text-primary font-bold text-base flex items-center justify-center shrink-0 border border-primary/30">
                                {{ progressPct }}%
                            </div>
                        </div>
                        <div class="w-full bg-surface-container-highest rounded-full h-2.5 overflow-hidden">
                            <div class="bg-primary h-full transition-all duration-300" :style="{ width: `${progressPct}%` }"></div>
                        </div>
                        <div class="grid grid-cols-3 gap-3 text-center">
                            <div class="p-2 rounded-lg bg-surface-container-low"><span class="font-serif text-lg font-bold text-secondary block leading-none">{{ readCount }}</span><span class="text-[11px] text-on-surface-variant">Já Li</span></div>
                            <div class="p-2 rounded-lg bg-surface-container-low"><span class="font-serif text-lg font-bold text-primary block leading-none">{{ wantCount }}</span><span class="text-[11px] text-on-surface-variant">Quero Ler</span></div>
                            <div class="p-2 rounded-lg bg-surface-container-low"><span class="font-serif text-lg font-bold text-on-surface block leading-none">{{ shelfCount }}/{{ allBooks.length }}</span><span class="text-[11px] text-on-surface-variant">Na Estante</span></div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 pt-2 border-t border-outline-variant/15">
                    <button
                        v-for="era in shelfEraProgress"
                        :key="era.id"
                        type="button"
                        @click="shelfEraFilter = shelfEraFilter === String(era.id) ? 'all' : String(era.id)"
                        :class="['p-3 rounded-xl border text-left transition-colors', shelfEraFilter === String(era.id) ? 'bg-secondary-container/60 border-primary/60' : 'bg-surface-container border-outline-variant/20 hover:border-primary/40']"
                    >
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-serif font-bold text-primary">Era {{ era.roman }}</span>
                            <span class="text-[11px] font-bold text-secondary">{{ era.done }}/{{ era.total }}</span>
                        </div>
                        <span class="text-[11px] text-on-surface-variant line-clamp-1 block">{{ era.title.replace(/^Era [IVX]+:\s*/, '') }}</span>
                    </button>
                </div>

                <div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">
                    <div class="inline-flex flex-wrap p-1 rounded-xl bg-surface-container-highest self-start gap-1">
                        <button type="button" @click="shelfStatusFilter = 'shelf'" :class="['px-3.5 py-2 rounded-lg text-xs font-bold', shelfStatusFilter === 'shelf' ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:text-on-surface']">Minha Estante ({{ shelfCount }})</button>
                        <button type="button" @click="shelfStatusFilter = 'read'" :class="['px-3.5 py-2 rounded-lg text-xs font-bold', shelfStatusFilter === 'read' ? 'bg-secondary text-on-secondary' : 'text-on-surface-variant hover:text-on-surface']">Já Li ({{ readCount }})</button>
                        <button type="button" @click="shelfStatusFilter = 'want'" :class="['px-3.5 py-2 rounded-lg text-xs font-bold', shelfStatusFilter === 'want' ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:text-on-surface']">Quero Ler ({{ wantCount }})</button>
                        <button type="button" @click="shelfStatusFilter = 'all'" :class="['px-3.5 py-2 rounded-lg text-xs font-bold', shelfStatusFilter === 'all' ? 'bg-surface-container text-primary border border-primary/40' : 'text-on-surface-variant hover:text-on-surface']">Todos os Livros ({{ allBooks.length }})</button>
                    </div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <input v-model="shelfSearch" type="text" placeholder="Buscar livro na sua estante..." class="px-4 py-2 rounded-xl bg-surface-container border border-outline-variant/30 text-on-surface text-xs focus:outline-none focus:ring-1 focus:ring-primary min-w-[220px]" />
                        <button type="button" @click="markAllShelfRead" class="px-3.5 py-2 rounded-xl bg-secondary-container text-secondary hover:bg-secondary hover:text-on-secondary text-xs font-bold inline-flex items-center gap-1.5 transition-colors">
                            <span class="material-symbols-outlined text-base">done_all</span>
                            Marcar Todos Lidos
                        </button>
                        <button type="button" @click="clearAllShelfRead" class="px-3.5 py-2 rounded-xl bg-surface-container text-outline hover:text-error text-xs font-semibold inline-flex items-center gap-1 transition-colors">
                            <span class="material-symbols-outlined text-base">restart_alt</span>
                            Limpar
                        </button>
                    </div>
                </div>
            </section>

            <div v-if="shelfGroupedBooks.length === 0" class="p-10 rounded-2xl bg-surface-container border border-outline-variant/25 text-center flex flex-col items-center gap-3">
                <span class="material-symbols-outlined text-4xl text-outline">auto_stories</span>
                <p class="text-sm text-on-surface-variant">Nenhum livro marcado nesta lista ainda.</p>
                <button type="button" @click="shelfStatusFilter = 'all'" class="px-4 py-2 rounded-lg bg-primary text-on-primary text-xs font-bold">
                    Explorar todos os {{ allBooks.length }} livros para adicionar
                </button>
            </div>

            <section v-for="era in shelfGroupedBooks" :key="era.id" class="flex flex-col gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-secondary-container text-primary font-serif font-bold text-base flex items-center justify-center shrink-0">{{ era.roman }}</div>
                    <h3 class="font-serif text-xl font-bold text-on-surface">{{ era.title }}</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                    <article
                        v-for="book in era.items"
                        :key="book.code"
                        @click="selectedBook = book"
                        :class="[
                            'rounded-xl bg-surface-container border p-4 flex flex-col justify-between gap-3.5 cursor-pointer transition-colors',
                            readSet.has(book.code)
                                ? 'border-secondary/60 bg-secondary-container/15'
                                : wantSet.has(book.code)
                                    ? 'border-primary/60 bg-primary/5'
                                    : 'border-outline-variant/20 hover:border-primary/40'
                        ]"
                    >
                        <div class="flex items-center gap-3.5 min-w-0">
                            <div class="w-14 shrink-0 rounded-lg overflow-hidden aspect-[2/3] bg-surface-container-highest">
                                <img :src="book.cover" :alt="book.title" class="w-full h-full object-cover" />
                            </div>
                            <div class="min-w-0 flex-1">
                                <span class="text-[10px] font-bold text-primary uppercase block">{{ book.vol }} • {{ book.year }}</span>
                                <h4 class="font-serif text-base font-bold text-on-surface truncate">{{ book.title }}</h4>
                                <span class="text-[11px] italic text-outline block truncate">{{ book.orig }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 pt-2.5 border-t border-outline-variant/15">
                            <button
                                type="button"
                                @click.stop="setBookStatus(book.code, 'read')"
                                :class="['flex-1 py-1.5 px-2.5 rounded-lg text-xs font-bold inline-flex items-center justify-center gap-1.5 transition-colors', readSet.has(book.code) ? 'bg-secondary-container text-secondary border border-secondary/50' : 'bg-surface-container-high text-on-surface-variant border border-outline-variant/25 hover:border-secondary hover:text-secondary']"
                            >
                                <span class="material-symbols-outlined text-sm">{{ readSet.has(book.code) ? 'check_circle' : 'radio_button_unchecked' }}</span>
                                <span>Já Li</span>
                            </button>
                            <button
                                type="button"
                                @click.stop="setBookStatus(book.code, 'want')"
                                :class="['flex-1 py-1.5 px-2.5 rounded-lg text-xs font-bold inline-flex items-center justify-center gap-1.5 transition-colors', wantSet.has(book.code) ? 'bg-primary text-on-primary border border-primary' : 'bg-surface-container-high text-on-surface-variant border border-outline-variant/25 hover:border-primary hover:text-primary']"
                            >
                                <span class="material-symbols-outlined text-sm">{{ wantSet.has(book.code) ? 'bookmark' : 'bookmark_add' }}</span>
                                <span>Quero Ler</span>
                            </button>
                        </div>
                    </article>
                </div>
            </section>
        </div>

        <!-- ABA 3: MEUS DESPACHOS -->
        <div v-else-if="activeTab === 'meus-despachos'" class="w-full max-w-[1680px] mx-auto px-6 sm:px-10 lg:px-14 py-6 flex flex-col gap-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-primary">Meus Despachos Publicados</h2>
                    <p class="text-xs text-on-surface-variant mt-0.5">Tópicos que você abriu na comunidade FansRangers ({{ myTopics.length }} registrados).</p>
                </div>
                <RouterLink to="/forum/novo" class="px-5 py-2.5 rounded-lg bg-primary text-on-primary text-xs font-bold uppercase tracking-wider inline-flex items-center gap-2 self-start sm:self-auto hover:bg-primary-fixed-dim transition-colors">
                    <span class="material-symbols-outlined text-base">add_circle</span>
                    Criar Novo Tópico
                </RouterLink>
            </div>

            <div class="rounded-xl bg-surface-container border border-outline-variant/25 divide-y divide-outline-variant/15">
                <RouterLink
                    v-for="topic in myTopics"
                    :key="topic.id"
                    :to="`/forum/topicos/${topic.slug}`"
                    class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-5 py-4 hover:bg-surface-container-high transition-colors"
                >
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 text-[11px] mb-1">
                            <span class="px-2 py-0.5 rounded bg-secondary-container text-secondary font-semibold">{{ topic.category?.name }}</span>
                            <span class="text-outline">{{ topic.fief_origin }}</span>
                        </div>
                        <h3 class="font-serif text-base font-bold text-on-surface">{{ topic.title }}</h3>
                    </div>
                    <div class="flex items-center gap-4 text-xs text-on-surface-variant shrink-0">
                        <span>{{ topic.replies_count }} respostas</span>
                        <span class="text-primary font-bold">{{ topic.likes_count }} apoios</span>
                    </div>
                </RouterLink>
                <div v-if="myTopics.length === 0" class="p-10 text-center flex flex-col items-center gap-3">
                    <span class="material-symbols-outlined text-4xl text-outline">edit_note</span>
                    <p class="text-sm text-on-surface-variant">Você ainda não publicou nenhum despacho no fórum.</p>
                    <RouterLink to="/forum/novo" class="px-4 py-2 rounded-lg bg-primary text-on-primary text-xs font-bold">Escrever meu primeiro tópico</RouterLink>
                </div>
            </div>
        </div>

        <!-- ABA 4: MEMBROS & SENTINELAS -->
        <div v-else-if="activeTab === 'membros'" class="w-full max-w-[1680px] mx-auto px-6 sm:px-10 lg:px-14 py-6 flex flex-col gap-6">
            <div>
                <h2 class="font-serif text-2xl sm:text-3xl font-bold text-primary">Membros &amp; Sentinelas dos 50 Feudos</h2>
                <p class="text-xs text-on-surface-variant mt-0.5">Arqueiros cadastrados na ordem, suas patentes (Folha de Ouro, Prata e Bronze) e contribuições.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                <div
                    v-for="member in allMembers"
                    :key="member.id"
                    class="p-5 rounded-xl bg-surface-container border border-outline-variant/25 flex flex-col gap-3"
                >
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-11 h-11 rounded-full bg-secondary-container text-primary font-serif font-bold text-lg flex items-center justify-center shrink-0">
                                {{ member.name.charAt(0).toUpperCase() }}
                            </div>
                            <div class="min-w-0">
                                <span class="text-sm font-bold text-on-surface block truncate">{{ member.name }}</span>
                                <span class="text-[11px] text-outline block truncate">{{ member.fief }}</span>
                            </div>
                        </div>
                        <RankBadge :rank="member.rank" />
                    </div>
                    <div class="pt-3 border-t border-outline-variant/15 flex items-center justify-between text-xs text-on-surface-variant">
                        <span><strong class="text-on-surface">{{ member.topics_count }}</strong> tópicos</span>
                        <span><strong class="text-on-surface">{{ member.replies_count }}</strong> respostas</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ABA 5: BAZAR & DOWNLOADS -->
        <div v-else-if="activeTab === 'bazar'" class="w-full max-w-[1680px] mx-auto px-6 sm:px-10 lg:px-14 py-6 flex flex-col gap-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-primary">Bazar de Redmont &amp; Arsenal de Downloads</h2>
                    <p class="text-xs text-on-surface-variant mt-0.5">Mapas táticos, manuais de RPG, wallpapers 4K e guias oficiais da comunidade.</p>
                </div>
                <RouterLink to="/forum/novo" class="px-4 py-2 rounded-lg bg-secondary-container text-secondary text-xs font-bold inline-flex items-center gap-1.5 self-start sm:self-auto">
                    <span class="material-symbols-outlined text-base">cloud_upload</span>
                    Compartilhar Tomo
                </RouterLink>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div
                    v-for="dl in downloads"
                    :key="dl.id"
                    class="p-5 rounded-xl bg-surface-container border border-outline-variant/25 flex flex-col justify-between gap-4"
                >
                    <div class="flex gap-4">
                        <div class="w-24 h-24 rounded-lg bg-surface-container-highest overflow-hidden shrink-0">
                            <img :src="dl.cover_url || downloadCovers[dl.slug]" :alt="dl.title" class="w-full h-full object-cover" />
                        </div>
                        <div class="min-w-0 flex-1">
                            <span class="text-[10px] font-bold text-primary uppercase">{{ dl.format_meta }} • {{ dl.file_size }}</span>
                            <h3 class="font-serif text-lg font-bold text-on-surface mt-0.5">{{ dl.title }}</h3>
                            <p class="text-xs text-on-surface-variant mt-1 leading-relaxed">{{ dl.description }}</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between pt-3 border-t border-outline-variant/15">
                        <span class="text-xs text-primary font-semibold">★ 4.9 • {{ dl.downloads_count }} downloads</span>
                        <RouterLink to="/downloads" class="px-4 py-2 rounded-lg bg-primary text-on-primary text-xs font-bold hover:bg-primary-fixed-dim inline-flex items-center gap-1.5 transition-colors">
                            <span class="material-symbols-outlined text-base">download</span>
                            Baixar Pergaminho
                        </RouterLink>
                    </div>
                </div>
            </div>
        </div>

        <BookModal
            :book="selectedBook"
            :show-read-toggle="Boolean(user)"
            :is-read="selectedBook ? readSet.has(selectedBook.code) : false"
            @close="selectedBook = null"
            @toggle-read="toggleBookRead"
        />
    </AppLayout>
</template>
