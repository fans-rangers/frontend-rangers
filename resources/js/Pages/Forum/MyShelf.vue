<script setup>
import { computed, ref } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import RankBadge from '@/Components/RankBadge.vue';
import BookModal from '@/Components/BookModal.vue';
import { booksCatalog as books, erasMeta } from '@/data/booksCatalog';

const props = defineProps({
    initialReadCodes: { type: Array, default: () => [] },
    memberStats: { type: Object, default: () => ({ topics_count: 0, replies_count: 0 }) },
});

const page = usePage();
const user = computed(() => page.props.auth?.user);

const readSet = ref(new Set(props.initialReadCodes));
const statusFilter = ref('all'); // 'all' | 'read' | 'unread'
const eraFilter = ref('all');
const searchQuery = ref('');
const selectedBook = ref(null);

const readCount = computed(() => readSet.value.size);
const unreadCount = computed(() => Math.max(0, books.length - readCount.value));
const progressPct = computed(() => Math.round((readCount.value / books.length) * 100));

const eraProgress = computed(() => {
    return erasMeta.map((era) => {
        const eraBooks = books.filter((b) => b.era === era.id);
        const done = eraBooks.filter((b) => readSet.value.has(b.code)).length;
        return {
            ...era,
            total: eraBooks.length,
            done,
        };
    });
});

const filteredBooks = computed(() => {
    const q = searchQuery.value.trim().toLowerCase();
    return [...books]
        .filter((b) => {
            const isRead = readSet.value.has(b.code);
            if (statusFilter.value === 'read' && !isRead) return false;
            if (statusFilter.value === 'unread' && isRead) return false;
            if (eraFilter.value !== 'all' && b.era !== Number(eraFilter.value)) return false;
            if (q && !(`${b.title} ${b.orig} ${b.fief} ${b.summary}`.toLowerCase().includes(q))) return false;
            return true;
        })
        .sort((a, b) => a.chronoOrder - b.chronoOrder);
});

const groupedByEra = computed(() => {
    return erasMeta
        .map((era) => ({
            ...era,
            items: filteredBooks.value.filter((b) => b.era === era.id),
        }))
        .filter((e) => e.items.length > 0);
});

const toggleBook = (code) => {
    const next = new Set(readSet.value);
    const isRead = !next.has(code);
    if (isRead) next.add(code);
    else next.delete(code);
    readSet.value = next;

    router.post('/livros/progresso', { book_code: code, is_read: isRead }, {
        preserveScroll: true,
        preserveState: true,
    });
};

const markAllRead = () => {
    const allCodes = books.map((b) => b.code);
    readSet.value = new Set(allCodes);
    router.post('/forum/minha-estante/lote', {
        action: 'mark_all',
        book_codes: allCodes,
    }, { preserveScroll: true, preserveState: true });
};

const clearAllRead = () => {
    readSet.value = new Set();
    router.post('/forum/minha-estante/lote', {
        action: 'clear_all',
        book_codes: [],
    }, { preserveScroll: true, preserveState: true });
};
</script>

<template>
    <Head title="Minha Estante de Livros — Fórum FansRangers" />
    <AppLayout>
        <!-- Header Integrado do Fórum (com aba Minha Estante ativa) -->
        <div class="w-full border-b border-outline-variant/25 bg-surface-container-lowest">
            <div class="w-full max-w-[1680px] mx-auto px-6 sm:px-10 lg:px-14 pt-4 flex items-end gap-1.5 overflow-x-auto no-scrollbar">
                <Link href="/" class="px-5 py-2.5 rounded-t-lg text-sm font-semibold text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low transition-colors whitespace-nowrap">
                    Portal
                </Link>
                <Link href="/forum" class="px-5 py-2.5 rounded-t-lg text-sm font-semibold text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low transition-colors whitespace-nowrap">
                    Fórum
                </Link>
                <Link href="/forum/minha-estante" class="px-5 py-2.5 rounded-t-lg text-sm font-bold bg-[#6e5526] text-[#fff8ea] shadow-sm whitespace-nowrap">
                    Minha Estante
                </Link>
                <Link href="/autor" class="px-5 py-2.5 rounded-t-lg text-sm font-semibold text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low transition-colors whitespace-nowrap">
                    O Autor
                </Link>
                <Link href="/personagens" class="px-5 py-2.5 rounded-t-lg text-sm font-semibold text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low transition-colors whitespace-nowrap">
                    Os 50 Feudos
                </Link>
                <Link href="/livros" class="px-5 py-2.5 rounded-t-lg text-sm font-semibold text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low transition-colors whitespace-nowrap">
                    Livros &amp; Cronologia
                </Link>
                <Link href="/downloads" class="px-5 py-2.5 rounded-t-lg text-sm font-semibold text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low transition-colors whitespace-nowrap">
                    Bazar de Redmont
                </Link>
            </div>

            <div class="w-full bg-[#6e5526] text-[#fdf4e3]">
                <div class="w-full max-w-[1680px] mx-auto px-6 sm:px-10 lg:px-14 py-2.5 flex flex-wrap items-center justify-between gap-3 text-[13px]">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-base">auto_stories</span>
                        <span class="font-semibold">Diário Pessoal de Leitura • Salvo automaticamente na sua conta</span>
                    </div>
                    <Link href="/forum" class="text-xs font-bold text-[#fff8ea] hover:underline inline-flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm">arrow_back</span>
                        Voltar ao Índice do Fórum
                    </Link>
                </div>
            </div>
        </div>

        <div class="w-full max-w-[1680px] mx-auto px-6 sm:px-10 lg:px-14 py-8 flex flex-col gap-8">
            <!-- Painel do Arqueiro Logado + Contabilizador de Leitura -->
            <section class="rounded-2xl bg-surface-container-low border border-outline-variant/25 p-6 sm:p-8 shadow-xl flex flex-col gap-6">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <!-- Identidade do Usuário -->
                    <div class="lg:col-span-6 flex items-center gap-5">
                        <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-secondary-container text-primary font-serif font-bold text-3xl flex items-center justify-center ring-2 ring-primary/40 shrink-0 shadow-lg">
                            {{ user?.name?.charAt(0).toUpperCase() }}
                        </div>
                        <div class="min-w-0 flex flex-col gap-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-[11px] font-bold uppercase tracking-widest text-secondary">Estante Particular do Arqueiro</span>
                                <RankBadge v-if="user?.rank" :rank="user.rank" />
                            </div>
                            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-primary truncate">
                                {{ user?.name }}
                            </h1>
                            <p class="text-xs text-on-surface-variant">
                                {{ user?.fief }} • <strong class="text-on-surface">{{ memberStats.topics_count }}</strong> tópicos • <strong class="text-on-surface">{{ memberStats.replies_count }}</strong> respostas no fórum
                            </p>
                        </div>
                    </div>

                    <!-- Contabilizador Geral de Livros -->
                    <div class="lg:col-span-6 bg-surface-container p-5 rounded-xl border border-outline-variant/20 flex flex-col gap-4">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <span class="text-[10px] uppercase tracking-wider text-outline font-bold block">Progresso na Ordem dos Arqueiros</span>
                                <span class="font-serif text-xl font-bold text-on-surface">
                                    {{ readCount }} de {{ books.length }} Livros Lidos
                                </span>
                            </div>
                            <div class="w-14 h-14 rounded-full bg-secondary-container text-primary font-bold text-base flex items-center justify-center shrink-0 ring-1 ring-primary/30">
                                {{ progressPct }}%
                            </div>
                        </div>

                        <div class="w-full bg-surface-container-highest rounded-full h-2.5 overflow-hidden">
                            <div
                                class="bg-primary h-full transition-all duration-300"
                                :style="{ width: `${progressPct}%` }"
                            ></div>
                        </div>

                        <div class="grid grid-cols-3 gap-3 text-center">
                            <div class="p-2.5 rounded-lg bg-surface-container-low">
                                <span class="font-serif text-xl font-bold text-secondary block leading-none">{{ readCount }}</span>
                                <span class="text-[11px] text-on-surface-variant mt-1 block">Já Lidos</span>
                            </div>
                            <div class="p-2.5 rounded-lg bg-surface-container-low">
                                <span class="font-serif text-xl font-bold text-primary block leading-none">{{ unreadCount }}</span>
                                <span class="text-[11px] text-on-surface-variant mt-1 block">Faltam Ler</span>
                            </div>
                            <div class="p-2.5 rounded-lg bg-surface-container-low">
                                <span class="font-serif text-xl font-bold text-on-surface block leading-none">{{ books.length }}</span>
                                <span class="text-[11px] text-on-surface-variant mt-1 block">Total Oficial</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Progresso por Era -->
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 pt-2 border-t border-outline-variant/15">
                    <button
                        v-for="era in eraProgress"
                        :key="era.id"
                        type="button"
                        @click="eraFilter = eraFilter === String(era.id) ? 'all' : String(era.id)"
                        :class="[
                            'p-3 rounded-xl border text-left transition-all',
                            eraFilter === String(era.id)
                                ? 'bg-secondary-container/60 border-primary/60'
                                : 'bg-surface-container border-outline-variant/20 hover:border-primary/40'
                        ]"
                    >
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-serif font-bold text-primary">Era {{ era.roman }}</span>
                            <span class="text-[11px] font-bold text-secondary">{{ era.done }}/{{ era.total }}</span>
                        </div>
                        <span class="text-[11px] text-on-surface-variant line-clamp-1 block">{{ era.title.replace(/^Era [IVX]+:\s*/, '') }}</span>
                    </button>
                </div>

                <!-- Filtros & Ações em Lote -->
                <div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <div class="inline-flex p-1 rounded-xl bg-surface-container-highest">
                            <button
                                type="button"
                                @click="statusFilter = 'all'"
                                :class="['px-4 py-2 rounded-lg text-xs font-bold transition-all', statusFilter === 'all' ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:text-on-surface']"
                            >
                                Todos ({{ books.length }})
                            </button>
                            <button
                                type="button"
                                @click="statusFilter = 'read'"
                                :class="['px-4 py-2 rounded-lg text-xs font-bold transition-all', statusFilter === 'read' ? 'bg-secondary text-on-secondary' : 'text-on-surface-variant hover:text-on-surface']"
                            >
                                Já Lidos ({{ readCount }})
                            </button>
                            <button
                                type="button"
                                @click="statusFilter = 'unread'"
                                :class="['px-4 py-2 rounded-lg text-xs font-bold transition-all', statusFilter === 'unread' ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:text-on-surface']"
                            >
                                Faltam Ler ({{ unreadCount }})
                            </button>
                        </div>

                        <button
                            v-if="eraFilter !== 'all'"
                            type="button"
                            @click="eraFilter = 'all'"
                            class="px-3 py-2 rounded-lg bg-surface-container text-xs font-semibold text-primary hover:underline"
                        >
                            Mostrar todas as Eras
                        </button>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Buscar livro na sua estante..."
                            class="px-4 py-2 rounded-xl bg-surface-container border border-outline-variant/30 text-on-surface text-xs focus:outline-none focus:ring-1 focus:ring-primary min-w-[220px]"
                        />
                        <button
                            type="button"
                            @click="markAllRead"
                            class="px-3.5 py-2 rounded-xl bg-secondary-container text-secondary hover:bg-secondary hover:text-on-secondary text-xs font-bold inline-flex items-center gap-1.5 transition-colors"
                        >
                            <span class="material-symbols-outlined text-base">done_all</span>
                            Marcar Todos
                        </button>
                        <button
                            type="button"
                            @click="clearAllRead"
                            class="px-3.5 py-2 rounded-xl bg-surface-container text-outline hover:text-error text-xs font-semibold inline-flex items-center gap-1 transition-colors"
                        >
                            <span class="material-symbols-outlined text-base">restart_alt</span>
                            Limpar
                        </button>
                    </div>
                </div>
            </section>

            <!-- Lista dos Livros por Era -->
            <section v-for="era in groupedByEra" :key="era.id" class="flex flex-col gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-lg bg-secondary-container text-primary font-serif font-bold text-lg flex items-center justify-center shrink-0">
                        {{ era.roman }}
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <h2 class="font-serif text-2xl font-bold text-on-surface">{{ era.title }}</h2>
                            <span class="px-2.5 py-0.5 rounded bg-surface-container-highest text-secondary text-[11px] font-bold">{{ era.badge }}</span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                    <article
                        v-for="book in era.items"
                        :key="book.code"
                        @click="selectedBook = book"
                        :class="[
                            'rounded-xl bg-surface-container border p-4 flex items-center justify-between gap-4 cursor-pointer transition-colors',
                            readSet.has(book.code)
                                ? 'border-secondary/60 bg-secondary-container/15'
                                : 'border-outline-variant/20 hover:border-primary/40'
                        ]"
                    >
                        <div class="flex items-center gap-3.5 min-w-0 flex-1">
                            <div class="w-16 shrink-0 rounded-lg overflow-hidden aspect-[2/3] bg-surface-container-highest shadow">
                                <img :src="book.cover" :alt="book.title" class="w-full h-full object-cover" />
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2 text-[10px]">
                                    <span class="font-bold text-primary uppercase">{{ book.vol }}</span>
                                    <span class="text-outline">• {{ book.year }}</span>
                                </div>
                                <h3 class="font-serif text-base font-bold text-on-surface truncate mt-0.5">{{ book.title }}</h3>
                                <span class="text-[11px] italic text-outline block truncate">{{ book.orig }}</span>
                                <span class="text-[11px] text-primary/90 font-semibold inline-flex items-center gap-1 mt-1.5">
                                    Ver sinopse e personagens <span class="material-symbols-outlined text-xs">open_in_new</span>
                                </span>
                            </div>
                        </div>

                        <button
                            type="button"
                            @click.stop="toggleBook(book.code)"
                            :class="[
                                'px-3.5 py-2 rounded-lg text-xs font-bold inline-flex items-center gap-1.5 shrink-0 transition-all',
                                readSet.has(book.code)
                                    ? 'bg-secondary-container text-secondary border border-secondary/40 hover:bg-secondary/20'
                                    : 'bg-surface-container-high text-on-surface-variant border border-outline-variant/30 hover:border-primary hover:text-primary'
                            ]"
                        >
                            <span class="material-symbols-outlined text-base">
                                {{ readSet.has(book.code) ? 'check_circle' : 'radio_button_unchecked' }}
                            </span>
                            <span>{{ readSet.has(book.code) ? 'Já Li' : 'Não Li' }}</span>
                        </button>
                    </article>
                </div>
            </section>

            <div v-if="groupedByEra.length === 0" class="p-10 rounded-2xl bg-surface-container text-center text-sm text-on-surface-variant">
                Nenhum livro encontrado para este filtro na sua estante.
            </div>
        </div>

        <BookModal
            :book="selectedBook"
            :show-read-toggle="true"
            :is-read="selectedBook ? readSet.has(selectedBook.code) : false"
            @close="selectedBook = null"
            @toggle-read="toggleBook"
        />
    </AppLayout>
</template>
