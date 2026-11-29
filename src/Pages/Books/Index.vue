<script setup>
import { computed, onMounted, ref, watch } from 'vue';
import { useAuthStore } from '@/stores/auth';
import { sendAction } from '@/composables/pageData';
import AppLayout from '@/Layouts/AppLayout.vue';
import BookModal from '@/Components/BookModal.vue';
import { booksCatalog as books, erasMeta } from '@/data/booksCatalog';

const props = defineProps({
    initialReadCodes: { type: Array, default: () => [] },
});

const { isAuthenticated } = useAuthStore();

const orderMode = ref('chronological');
const viewMode = ref('eras'); // 'eras' | 'table'
const filterTag = ref('all');
const searchQuery = ref('');
const readSet = ref(new Set(props.initialReadCodes));
const selectedBook = ref(null);

const filteredBooks = computed(() => {
    const q = searchQuery.value.trim().toLowerCase();
    return [...books]
        .filter((b) => {
            if (filterTag.value !== 'all' && b.publisher !== filterTag.value) return false;
            if (q && !(`${b.title} ${b.orig} ${b.fief} ${b.summary}`.toLowerCase().includes(q))) return false;
            return true;
        })
        .sort((a, b) => (orderMode.value === 'chronological' ? a.chronoOrder - b.chronoOrder : a.pubOrder - b.pubOrder));
});

const groupedByEra = computed(() => {
    return erasMeta
        .map((era) => ({
            ...era,
            items: filteredBooks.value.filter((b) => b.era === era.id),
        }))
        .filter((e) => e.items.length > 0);
});

const readCount = computed(() => readSet.value.size);
const progressPct = computed(() => Math.round((readCount.value / books.length) * 100));

const toggleBook = (code) => {
    const next = new Set(readSet.value);
    const isRead = !next.has(code);
    if (isRead) next.add(code);
    else next.delete(code);
    readSet.value = next;
    localStorage.setItem('fansrangers_read_books', JSON.stringify([...next]));

    if (isAuthenticated.value) {
        sendAction('/books/progress', { book_code: code, is_read: isRead });
    }
};

const markAllRead = () => {
    const all = new Set(books.map((b) => b.code));
    readSet.value = all;
    localStorage.setItem('fansrangers_read_books', JSON.stringify([...all]));
};

const resetProgress = () => {
    readSet.value = new Set();
    localStorage.setItem('fansrangers_read_books', JSON.stringify([]));
};

watch(
    () => props.initialReadCodes,
    (codes) => {
        if (isAuthenticated.value) readSet.value = new Set(codes);
    }
);

onMounted(() => {
    if (!isAuthenticated.value) {
        const saved = localStorage.getItem('fansrangers_read_books');
        if (saved) {
            try {
                readSet.value = new Set(JSON.parse(saved));
            } catch {
                // ignore
            }
        }
    }
});
</script>

<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col gap-10">
            <!-- Cabeçalho Organizado & Barra de Controles (Clean UI) -->
            <section class="rounded-2xl bg-surface-container-low border border-outline-variant/25 p-6 sm:p-8 flex flex-col gap-6">
                <!-- Linha Superior: Título + Resumo + Ação Única -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                    <div class="lg:col-span-7 flex flex-col gap-2">
                        <div class="flex flex-wrap items-center gap-2.5 text-xs">
                            <span class="px-2.5 py-0.5 rounded bg-secondary-container text-secondary font-bold uppercase tracking-wider">
                                Códice Redmont • Tomo Real
                            </span>
                            <span class="text-outline">•</span>
                            <span class="text-on-surface-variant">Guia Cartográfico &amp; Cronologia Completa</span>
                        </div>
                        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-primary leading-tight">
                            Arquivo Real de Araluen
                        </h1>
                        <p class="text-xs sm:text-sm text-on-surface-variant max-w-2xl leading-relaxed">
                            Da juventude de Halt e Crowley aos feitos de Will Treaty, a ascensão de Maddie e as navegações dos Irmãos de Armas. Clique em qualquer livro para abrir a sinopse completa e os personagens.
                        </p>
                    </div>

                    <div class="lg:col-span-5 flex flex-col gap-3">
                        <div class="grid grid-cols-3 gap-2.5 text-center">
                            <div class="p-3 rounded-xl bg-surface-container border border-outline-variant/20">
                                <span class="font-serif text-xl font-bold text-primary block leading-none">{{ books.length }}</span>
                                <span class="text-[11px] text-on-surface-variant mt-1 block">Volumes</span>
                            </div>
                            <div class="p-3 rounded-xl bg-surface-container border border-outline-variant/20">
                                <span class="font-serif text-xl font-bold text-secondary block leading-none">16</span>
                                <span class="text-[11px] text-on-surface-variant mt-1 block">No Brasil</span>
                            </div>
                            <div class="p-3 rounded-xl bg-surface-container border border-outline-variant/20">
                                <span class="font-serif text-xl font-bold text-on-surface block leading-none">5</span>
                                <span class="text-[11px] text-on-surface-variant mt-1 block">Grandes Eras</span>
                            </div>
                        </div>
                        <RouterLink
                            :to="isAuthenticated ? '/forum?aba=estante' : '/forum'"
                            class="w-full py-2.5 px-4 rounded-xl bg-primary text-on-primary hover:bg-primary-fixed-dim text-xs font-bold inline-flex items-center justify-center gap-2 transition-colors"
                        >
                            <span class="material-symbols-outlined text-base">auto_stories</span>
                            <span>{{ isAuthenticated ? `Abrir Minha Estante (${readCount}/${books.length} lidos)` : 'Entrar no Fórum para Montar Minha Estante' }}</span>
                        </RouterLink>
                    </div>
                </div>

                <!-- Barra de Controles Organizada em 2 Linhas Alinhadas -->
                <div class="pt-5 border-t border-outline-variant/20 flex flex-col gap-3.5">
                    <!-- Linha 1: Busca + Ordem + Visualização -->
                    <div class="flex flex-col lg:flex-row items-stretch lg:items-center gap-3">
                        <div class="relative flex-1">
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-outline text-lg">search</span>
                            <input
                                v-model="searchQuery"
                                type="text"
                                placeholder="Filtrar por livro, título original ou feudo..."
                                class="w-full h-11 pl-10 pr-4 rounded-xl bg-surface-container-lowest border border-outline-variant/30 text-on-surface placeholder:text-outline text-sm focus:outline-none focus:ring-1 focus:ring-primary"
                            />
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                            <div class="inline-flex h-11 p-1 rounded-xl bg-surface-container border border-outline-variant/25">
                                <button
                                    type="button"
                                    @click="orderMode = 'chronological'"
                                    :class="['px-3.5 rounded-lg text-xs font-bold transition-colors', orderMode === 'chronological' ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:text-on-surface']"
                                >
                                    Cronológica
                                </button>
                                <button
                                    type="button"
                                    @click="orderMode = 'publication'"
                                    :class="['px-3.5 rounded-lg text-xs font-bold transition-colors', orderMode === 'publication' ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:text-on-surface']"
                                >
                                    Publicação
                                </button>
                            </div>

                            <div class="inline-flex h-11 p-1 rounded-xl bg-surface-container border border-outline-variant/25">
                                <button
                                    type="button"
                                    @click="viewMode = 'eras'"
                                    :class="['px-3.5 rounded-lg text-xs font-bold inline-flex items-center gap-1.5 transition-colors', viewMode === 'eras' ? 'bg-secondary-container text-primary' : 'text-on-surface-variant hover:text-on-surface']"
                                >
                                    <span class="material-symbols-outlined text-sm">grid_view</span>
                                    Catálogo 5 Eras
                                </button>
                                <button
                                    type="button"
                                    @click="viewMode = 'table'"
                                    :class="['px-3.5 rounded-lg text-xs font-bold inline-flex items-center gap-1.5 transition-colors', viewMode === 'table' ? 'bg-secondary-container text-primary' : 'text-on-surface-variant hover:text-on-surface']"
                                >
                                    <span class="material-symbols-outlined text-sm">table_rows</span>
                                    Tabela
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Linha 2: Filtros por Editora / Série -->
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <button
                                type="button"
                                @click="filterTag = 'all'"
                                :class="['px-4 py-2 rounded-lg text-sm font-semibold inline-flex items-center gap-1.5 border transition-colors focus:outline-none', filterTag === 'all' ? 'bg-secondary-container text-primary border-primary/40' : 'bg-surface-container text-on-surface-variant border-outline-variant/20 hover:text-on-surface']"
                            >
                                <span class="material-symbols-outlined text-base">auto_stories</span>
                                <span>Todos</span>
                            </button>
                            <button
                                type="button"
                                @click="filterTag = 'fundamento'"
                                :class="['px-4 py-2 rounded-lg text-sm font-semibold inline-flex items-center gap-2 border transition-colors focus:outline-none', filterTag === 'fundamento' ? 'bg-secondary-container text-primary border-primary/40' : 'bg-surface-container text-on-surface-variant border-outline-variant/20 hover:text-on-surface']"
                            >
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="2" y="3" width="20" height="18" rx="3.5" fill="#1b5e3a" stroke="#e9c176" stroke-width="1.3" />
                                    <path d="M12 5.5L19 12L12 18.5L5 12L12 5.5Z" fill="#e9c176" />
                                    <circle cx="12" cy="12" r="3.4" fill="#14325c" />
                                    <text x="12" y="13.6" text-anchor="middle" fill="#fff8ea" font-size="4.8" font-weight="800" font-family="serif">F</text>
                                </svg>
                                <span>Fundamento (BR)</span>
                            </button>
                            <button
                                type="button"
                                @click="filterTag = 'international'"
                                :class="['px-4 py-2 rounded-lg text-sm font-semibold inline-flex items-center gap-2 border transition-colors focus:outline-none', filterTag === 'international' ? 'bg-secondary-container text-primary border-primary/40' : 'bg-surface-container text-on-surface-variant border-outline-variant/20 hover:text-on-surface']"
                            >
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <ellipse cx="12" cy="12" rx="8.5" ry="10.2" fill="#e86c1f" stroke="#fff8ea" stroke-width="1.2" />
                                    <ellipse cx="12" cy="13.2" rx="4.2" ry="5.6" fill="#16130b" />
                                    <ellipse cx="12.2" cy="14" rx="2.3" ry="3.8" fill="#fff8ea" />
                                    <circle cx="12" cy="7.6" r="2.3" fill="#16130b" />
                                    <path d="M14 7.3L16.4 8L14 8.7Z" fill="#f5b942" />
                                    <circle cx="12.7" cy="7.2" r="0.45" fill="#fff8ea" />
                                </svg>
                                <span>Penguin AU</span>
                            </button>
                            <button
                                type="button"
                                @click="filterTag = 'brotherband'"
                                :class="['px-4 py-2 rounded-lg text-sm font-semibold inline-flex items-center gap-1.5 border transition-colors focus:outline-none', filterTag === 'brotherband' ? 'bg-secondary-container text-primary border-primary/40' : 'bg-surface-container text-on-surface-variant border-outline-variant/20 hover:text-on-surface']"
                            >
                                <span class="material-symbols-outlined text-base">sailing</span>
                                <span>Irmãos de Armas</span>
                            </button>
                        </div>
                        <span class="text-xs text-outline">
                            Mostrando <strong class="text-primary">{{ filteredBooks.length }}</strong> de {{ books.length }} tomos
                        </span>
                    </div>
                </div>
            </section>

            <!-- Nota Canônica -->
            <section class="rounded-xl bg-surface-container border-l-4 border-primary p-5 flex items-start gap-4">
                <span class="material-symbols-outlined text-primary text-2xl shrink-0">swap_calls</span>
                <div>
                    <h2 class="font-serif text-lg font-bold text-primary">Nota Canônica: O Salto do Livro 7 (O Resgate de Erak)</h2>
                    <p class="text-xs sm:text-sm text-on-surface-variant mt-1 leading-relaxed">
                        Na cronologia real dos acontecimentos, o <strong>Livro 7: O Resgate de Erak</strong> ocorre <em>antes</em> dos Livros 5 e 6 — é nessa missão em Arrida que Will conclui seu aprendizado e recebe a Folha de Prata.
                    </p>
                </div>
            </section>

            <!-- MODO 1: CATÁLOGO POR 5 ERAS (Layout Editorial Variado igual à referência) -->
            <template v-if="viewMode === 'eras'">
                <section v-for="era in groupedByEra" :key="era.id" class="flex flex-col gap-5">
                    <div class="flex items-center gap-4 pb-3 border-b border-outline-variant/25">
                        <div class="w-10 h-10 rounded-lg bg-secondary-container text-primary font-serif font-bold text-lg flex items-center justify-center shrink-0">
                            {{ era.roman }}
                        </div>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <h2 class="font-serif text-2xl sm:text-3xl font-bold text-on-surface">{{ era.title }}</h2>
                                <span class="px-2.5 py-0.5 rounded bg-surface-container-highest text-secondary text-[11px] font-bold">{{ era.badge }}</span>
                            </div>
                            <p class="text-xs text-on-surface-variant mt-0.5">{{ era.desc }}</p>
                        </div>
                    </div>

                    <!-- ERA I: 2 Cards Horizontais Largos -->
                    <div v-if="era.id === 1" class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                        <article
                            v-for="book in era.items"
                            :key="book.code"
                            @click="selectedBook = book"
                            class="rounded-xl bg-surface-container border border-outline-variant/25 hover:border-primary/60 p-5 flex flex-col justify-between gap-4 cursor-pointer transition-colors"
                        >
                            <div class="flex flex-col sm:flex-row gap-5">
                                <div class="relative w-28 sm:w-32 shrink-0 rounded-lg overflow-hidden aspect-[2/3] bg-surface-container-highest border border-outline-variant/20">
                                    <img :src="book.cover" :alt="book.title" class="w-full h-full object-cover" />
                                    <span class="absolute top-1.5 left-1.5 px-1.5 py-0.5 rounded bg-surface-container-lowest text-primary text-[10px] font-bold">
                                        {{ book.badge }}
                                    </span>
                                </div>
                                <div class="flex flex-col gap-1.5 min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2 text-[11px]">
                                        <span class="text-primary font-bold uppercase">{{ book.fief }} • {{ book.timeline }}</span>
                                        <span class="px-2 py-0.5 rounded bg-secondary-container text-secondary text-[10px] font-bold">{{ book.publisherLabel }}</span>
                                    </div>
                                    <h3 class="font-serif text-xl font-bold text-on-surface leading-snug">{{ book.title }}</h3>
                                    <span class="text-xs italic text-outline">{{ book.orig }} ({{ book.year }})</span>
                                    <p class="text-xs text-on-surface-variant leading-relaxed mt-1">{{ book.summary }}</p>
                                </div>
                            </div>
                            <div class="pt-3 border-t border-outline-variant/20 flex items-center justify-between text-xs">
                                <span class="text-outline">Publicação: <strong class="text-on-surface">{{ book.year }}</strong></span>
                                <span class="text-primary font-semibold inline-flex items-center gap-1">
                                    Ver sinopse e personagens <span class="material-symbols-outlined text-sm">open_in_new</span>
                                </span>
                            </div>
                        </article>
                    </div>

                    <!-- ERA II: 4 Cards Verticais Destaque (Capas Grandes) -->
                    <div v-else-if="era.id === 2" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                        <article
                            v-for="book in era.items"
                            :key="book.code"
                            @click="selectedBook = book"
                            class="rounded-xl bg-surface-container border border-outline-variant/25 hover:border-primary/60 overflow-hidden flex flex-col justify-between cursor-pointer transition-colors"
                        >
                            <div>
                                <div class="relative w-full aspect-[2/3] overflow-hidden bg-surface-container-highest border-b border-outline-variant/20">
                                    <img :src="book.cover" :alt="book.title" class="w-full h-full object-cover" />
                                    <span class="absolute top-2.5 left-2.5 px-2 py-0.5 rounded bg-surface-container-lowest text-primary text-[10px] font-bold uppercase border border-outline-variant/30">
                                        {{ book.badge }}
                                    </span>
                                    <span class="absolute bottom-2.5 right-2.5 px-2 py-0.5 rounded bg-secondary-container text-secondary text-[10px] font-bold">
                                        {{ book.publisherLabel }}
                                    </span>
                                </div>
                                <div class="p-4 flex flex-col gap-1.5">
                                    <div class="flex items-center justify-between text-[11px]">
                                        <span class="text-primary font-bold uppercase">{{ book.fief }}</span>
                                        <span class="text-outline">{{ book.timeline }}</span>
                                    </div>
                                    <h3 class="font-serif text-lg font-bold text-on-surface leading-snug">{{ book.title }}</h3>
                                    <span class="text-[11px] italic text-outline">{{ book.orig }} ({{ book.year }})</span>
                                    <p class="text-xs text-on-surface-variant leading-relaxed mt-1 line-clamp-3">{{ book.summary }}</p>
                                </div>
                            </div>
                            <div class="px-4 py-3 border-t border-outline-variant/20 flex items-center justify-between text-[11px]">
                                <span class="text-secondary font-semibold">{{ book.fief }}</span>
                                <span class="text-primary font-semibold inline-flex items-center gap-1">
                                    Sinopse <span class="material-symbols-outlined text-xs">open_in_new</span>
                                </span>
                            </div>
                        </article>
                    </div>

                    <!-- ERAS III, IV e V: Grid de 3 Colunas (com destaque full-width para Histórias Perdidas) -->
                    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                        <article
                            v-for="book in era.items"
                            :key="book.code"
                            @click="selectedBook = book"
                            :class="[
                                'rounded-xl bg-surface-container border p-5 flex flex-col justify-between gap-4 cursor-pointer transition-colors hover:border-primary/60',
                                book.wide ? 'md:col-span-2 lg:col-span-3' : '',
                                book.highlightChrono
                                    ? 'border-l-4 border-l-primary border-t-outline-variant/25 border-r-outline-variant/25 border-b-outline-variant/25'
                                    : book.crossover
                                        ? 'border-l-4 border-l-secondary border-t-outline-variant/25 border-r-outline-variant/25 border-b-outline-variant/25'
                                        : 'border-outline-variant/25'
                            ]"
                        >
                            <div :class="['flex gap-4', book.wide ? 'flex-col sm:flex-row items-center' : '']">
                                <div class="relative w-24 sm:w-28 shrink-0 rounded-lg overflow-hidden aspect-[2/3] bg-surface-container-highest border border-outline-variant/20">
                                    <img :src="book.cover" :alt="book.title" class="w-full h-full object-cover" />
                                    <span
                                        :class="[
                                            'absolute top-1.5 left-1.5 px-1.5 py-0.5 rounded text-[10px] font-bold',
                                            book.crossover ? 'bg-secondary text-on-secondary' : book.highlightChrono ? 'bg-primary text-on-primary' : 'bg-surface-container-lowest text-primary'
                                        ]"
                                    >
                                        {{ book.badge }}
                                    </span>
                                </div>
                                <div class="flex flex-col gap-1 min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2 text-[11px]">
                                        <span class="text-primary font-bold uppercase">{{ book.fief }}</span>
                                        <span class="text-outline">{{ book.timeline }}</span>
                                    </div>
                                    <h3 class="font-serif text-lg font-bold text-on-surface leading-snug">{{ book.title }}</h3>
                                    <span class="text-xs italic text-outline">{{ book.orig }} ({{ book.year }})</span>
                                    <p class="text-xs text-on-surface-variant leading-relaxed mt-1 line-clamp-3">{{ book.summary }}</p>
                                </div>
                            </div>

                            <div class="pt-3 border-t border-outline-variant/20 flex items-center justify-between text-[11px]">
                                <span class="text-secondary font-semibold">{{ book.publisherLabel }} • {{ book.fief }}</span>
                                <span class="text-primary font-semibold inline-flex items-center gap-1">
                                    Ver sinopse <span class="material-symbols-outlined text-xs">open_in_new</span>
                                </span>
                            </div>
                        </article>
                    </div>
                </section>
            </template>

            <!-- MODO 2: TABELA CRONOLÓGICA COMPACTA -->
            <section v-else class="rounded-2xl bg-surface-container border border-outline-variant/25 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-high border-b border-outline-variant/25 text-[11px] uppercase tracking-wider text-outline">
                                <th class="py-3.5 px-4 font-bold">Ordem</th>
                                <th class="py-3.5 px-4 font-bold">Livro</th>
                                <th class="py-3.5 px-4 font-bold hidden md:table-cell">Linha do Tempo</th>
                                <th class="py-3.5 px-4 font-bold hidden lg:table-cell">Feudo / Cenário</th>
                                <th class="py-3.5 px-4 font-bold hidden sm:table-cell">Editora</th>
                                <th class="py-3.5 px-4 font-bold text-right">Ano</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/15 text-sm">
                            <tr
                                v-for="(book, idx) in filteredBooks"
                                :key="book.code"
                                @click="selectedBook = book"
                                class="hover:bg-surface-container-high/60 cursor-pointer transition-colors"
                            >
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="font-serif font-bold text-primary">{{ String(idx + 1).padStart(2, '0') }}</span>
                                    <span class="ml-2 text-[11px] text-outline">{{ book.badge }}</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-3">
                                        <img :src="book.cover" :alt="book.title" class="w-9 h-12 rounded object-cover shrink-0 bg-surface-container-highest" />
                                        <div class="min-w-0">
                                            <span class="font-serif font-bold text-on-surface block leading-snug">{{ book.title }}</span>
                                            <span class="text-xs italic text-outline block truncate">{{ book.orig }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-xs text-secondary font-semibold hidden md:table-cell whitespace-nowrap">{{ book.timeline }}</td>
                                <td class="py-3.5 px-4 text-xs text-on-surface-variant hidden lg:table-cell">{{ book.fief }}</td>
                                <td class="py-3.5 px-4 hidden sm:table-cell whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded bg-surface-container-low border border-outline-variant/25 text-[11px] font-semibold text-on-surface">
                                        {{ book.publisherLabel }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-xs font-bold text-on-surface text-right whitespace-nowrap">{{ book.year }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <BookModal
            :book="selectedBook"
            :show-read-toggle="isAuthenticated"
            :is-read="selectedBook ? readSet.has(selectedBook.code) : false"
            @close="selectedBook = null"
            @toggle-read="toggleBook"
        />
    </AppLayout>
</template>
