<script setup>
import { computed, ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import TacticalMap from '@/Components/TacticalMap.vue';
import RankBadge from '@/Components/RankBadge.vue';
import BookModal from '@/Components/BookModal.vue';
import { booksCatalog } from '@/data/booksCatalog';

defineProps({
    recentTopics: { type: Array, default: () => [] },
    stats: { type: Object, default: () => ({ members: 4820, topics: 0, tributes: 0 }) },
});

const publisherFilter = ref('all');
const booksCarouselRef = ref(null);
const selectedBook = ref(null);

const featuredBooks = [...booksCatalog].sort((a, b) => a.pubOrder - b.pubOrder);

const visibleBooks = computed(() => {
    if (publisherFilter.value === 'all') return featuredBooks;
    return featuredBooks.filter((b) => b.homePublisher === publisherFilter.value);
});

const setPublisherFilter = (value) => {
    publisherFilter.value = value;
    if (booksCarouselRef.value) {
        booksCarouselRef.value.scrollTo({ left: 0, behavior: 'smooth' });
    }
};

const scrollBooksCarousel = (direction) => {
    const el = booksCarouselRef.value;
    if (!el) return;
    const step = Math.max(el.clientWidth * 0.8, 300);
    el.scrollBy({ left: direction * step, behavior: 'smooth' });
};
</script>

<template>
    <Head title="Início — Portal Oficial da Comunidade" />
    <AppLayout>
        <div class="flex flex-col w-full">
            <!-- SECTION 1: HERO (Full-bleed #110e07 flat clean surface) -->
            <section class="relative w-full py-16 lg:py-20 px-4 sm:px-8 lg:px-10 bg-surface-container-lowest border-b border-outline-variant/20">
                <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                    <!-- Left Column -->
                    <div class="lg:col-span-7 flex flex-col gap-5">
                        <div class="inline-flex items-center gap-2 self-start px-4 py-1.5 rounded-full bg-secondary-container/70">
                            <span class="material-symbols-outlined text-secondary text-base">shield</span>
                            <span class="text-[11px] font-bold text-secondary tracking-widest uppercase">Crônicas de Araluen • 50 Feudos</span>
                        </div>

                        <h1 class="font-serif text-4xl sm:text-5xl font-bold text-on-surface tracking-tight leading-tight">
                            Bem-vindo ao Feudo dos Arqueiros
                            <span class="text-primary block text-3xl sm:text-4xl italic font-normal mt-1">— FansRangers</span>
                        </h1>

                        <p class="text-base sm:text-lg text-on-surface-variant max-w-2xl leading-relaxed">
                            Nas sombras de Redmont, entre a névoa dos carvalhos e o zunido da corda de teixo, vive a lenda de Will Treaty e do lendário mestre Halt. Um refúgio solene e ativo para todos os vigias que guardam a paz do Rei Duncan contra os perigos que espreitam além dos limites do reino.
                        </p>

                        <!-- Quote Block -->
                        <div class="p-5 rounded-xl bg-surface-container-high/80 shadow-md flex items-start gap-4">
                            <span class="material-symbols-outlined text-primary text-3xl shrink-0">format_quote</span>
                            <div class="flex flex-col">
                                <blockquote class="font-serif text-xl italic text-primary-fixed leading-snug">
                                    “Um homem pode vencer dez, se for um arqueiro.”
                                </blockquote>
                                <span class="text-[11px] font-semibold text-on-surface-variant uppercase tracking-wider mt-1">
                                    Mote Tradicional da Ordem • Pergaminhos de Gorlan
                                </span>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex flex-wrap items-center gap-4 pt-2">
                            <Link
                                href="/livros"
                                class="px-6 py-3.5 bg-primary text-on-primary text-sm font-bold rounded-lg shadow-md hover:bg-primary-fixed-dim transition-all inline-flex items-center gap-2"
                            >
                                <span class="material-symbols-outlined text-lg">map</span>
                                <span>Explorar Livros &amp; Mapas</span>
                            </Link>
                            <Link
                                href="/forum"
                                class="px-6 py-3.5 bg-surface-container text-on-surface text-sm font-bold rounded-lg shadow-sm hover:bg-surface-container-high transition-colors inline-flex items-center gap-2"
                            >
                                <span class="material-symbols-outlined text-lg text-secondary">groups</span>
                                <span>Entrar na Comunidade</span>
                            </Link>
                        </div>
                    </div>

                    <!-- Right Column: Hero Painting -->
                    <div class="lg:col-span-5 relative">
                        <div class="relative w-full aspect-[4/5] rounded-xl overflow-hidden border border-outline-variant/25 bg-surface-container">
                            <img
                                class="w-full h-full object-cover object-top"
                                alt="Vigília de Redmont — Arqueiro na Floresta"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBBhLo-WzwwHirrhj34WqJrCVLHk_ZT-KgC5uEF7udwGhfmWSmCZFAVfd0PFxsThOE7JmUCUkd5KzXQsauUQ7Bn7na3hHWrW2kMmIfLSVH-11wds87BkyTR8z6p2VJaauQkWSQTFt6JpH1DG12GyB4X2mboQebTDZbiXo9pJ1OfAEI4e_A97w_mLu6giIAyfevBGSdLYiuC-Uqa53E5EVC1DVk3rwPSPKPlPk_Lmo5d"
                            />
                            <div class="absolute bottom-4 left-4 right-4 p-4 bg-surface-container-low border border-outline-variant/25 rounded-lg flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-primary">
                                        <span class="material-symbols-outlined">nature</span>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-semibold text-on-surface">Vigília de Redmont</h4>
                                        <p class="text-xs text-on-surface-variant">Arqueiro em Patrulha • Relatório 21</p>
                                    </div>
                                </div>
                                <RankBadge rank="silver" />
                            </div>
                        </div>
                        <div class="absolute -top-4 -left-4 bg-surface-container-highest border border-outline-variant/30 px-4 py-2 rounded-lg flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-base">history_edu</span>
                            <span class="text-[11px] font-bold text-primary tracking-widest uppercase">Legado Flanagan • 20 Anos de Saga</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SECTION 2: GUIA CANÔNICO DE EDIÇÕES & LIVROS (#16130b) -->
            <section class="w-full py-16 px-4 sm:px-8 lg:px-10 bg-surface">
                <div class="max-w-7xl mx-auto flex flex-col gap-8">
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                        <div>
                            <span class="text-[11px] font-bold text-secondary tracking-widest uppercase block mb-1">Registros de Biblioteca Real</span>
                            <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-on-surface">Guia Canônico de Edições &amp; Livros</h2>
                            <p class="text-sm text-on-surface-variant mt-1 max-w-2xl">
                                Desde a estreia memorável em 2004 até as campanhas contemporâneas. Compare os 14 volumes lançados no Brasil com as edições australianas originais da Penguin Random House.
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-1.5 bg-surface-container-low border border-outline-variant/25 p-1.5 rounded-xl self-start md:self-auto">
                            <button
                                type="button"
                                @click="setPublisherFilter('all')"
                                :class="['px-5 py-2.5 rounded-lg text-sm font-bold inline-flex items-center gap-2 transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-primary', publisherFilter === 'all' ? 'bg-primary text-on-primary shadow-md' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container']"
                            >
                                <span class="material-symbols-outlined text-lg">auto_stories</span>
                                <span>Todos</span>
                            </button>
                            <button
                                type="button"
                                @click="setPublisherFilter('fundamento')"
                                :class="['px-5 py-2.5 rounded-lg text-sm font-bold inline-flex items-center gap-2 transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-primary', publisherFilter === 'fundamento' ? 'bg-primary text-on-primary shadow-md' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container']"
                            >
                                <!-- Emblema Editora Fundamento (BR) -->
                                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="2" y="3" width="20" height="18" rx="3.5" fill="#1b5e3a" stroke="#e9c176" stroke-width="1.3" />
                                    <path d="M12 5.5L19 12L12 18.5L5 12L12 5.5Z" fill="#e9c176" />
                                    <circle cx="12" cy="12" r="3.4" fill="#14325c" />
                                    <text x="12" y="13.6" text-anchor="middle" fill="#fff8ea" font-size="4.8" font-weight="800" font-family="serif">F</text>
                                </svg>
                                <span>Ed. Fundamento (BR)</span>
                            </button>
                            <button
                                type="button"
                                @click="setPublisherFilter('penguin')"
                                :class="['px-5 py-2.5 rounded-lg text-sm font-bold inline-flex items-center gap-2 transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-primary', publisherFilter === 'penguin' ? 'bg-primary text-on-primary shadow-md' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container']"
                            >
                                <!-- Emblema Penguin Books (Austrália) -->
                                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <ellipse cx="12" cy="12" rx="8.5" ry="10.2" fill="#e86c1f" stroke="#fff8ea" stroke-width="1.2" />
                                    <ellipse cx="12" cy="13.2" rx="4.2" ry="5.6" fill="#16130b" />
                                    <ellipse cx="12.2" cy="14" rx="2.3" ry="3.8" fill="#fff8ea" />
                                    <circle cx="12" cy="7.6" r="2.3" fill="#16130b" />
                                    <path d="M14 7.3L16.4 8L14 8.7Z" fill="#f5b942" />
                                    <circle cx="12.7" cy="7.2" r="0.45" fill="#fff8ea" />
                                </svg>
                                <span>Penguin Australia</span>
                            </button>
                        </div>
                    </div>

                    <!-- 2 Publisher Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="p-6 rounded-xl bg-surface-container-low flex flex-col gap-3 shadow-md">
                            <div class="flex items-center justify-between">
                                <span class="px-2.5 py-1 rounded text-[10px] font-bold bg-secondary-container text-secondary uppercase tracking-wider">Brasil • Tradução Oficial</span>
                                <span class="material-symbols-outlined text-secondary">local_library</span>
                            </div>
                            <h3 class="font-serif text-xl font-semibold text-on-surface">Editora Fundamento (14 Volumes)</h3>
                            <p class="text-xs text-on-surface-variant leading-relaxed">
                                A consagrada tradução brasileira que introduziu milhões de leitores às artimanhas de Will, a lealdade do cavalo Puxador e a firmeza de Horace. Inclui a saga clássica completa até o volume 12 e continuações.
                            </p>
                            <div class="flex items-center gap-4 text-[11px] text-on-surface-variant pt-1 mt-auto">
                                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-primary text-sm">check_circle</span> 14 Tomos Impressos</span>
                                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-primary text-sm">auto_stories</span> Coleção Completa</span>
                            </div>
                        </div>

                        <div class="p-6 rounded-xl bg-surface-container-low flex flex-col gap-3 shadow-md">
                            <div class="flex items-center justify-between">
                                <span class="px-2.5 py-1 rounded text-[10px] font-bold bg-primary-container text-primary uppercase tracking-wider">Originais • Penguin Austrália</span>
                                <span class="material-symbols-outlined text-primary">explore</span>
                            </div>
                            <h3 class="font-serif text-xl font-semibold text-on-surface">The Royal Ranger &amp; Brotherband</h3>
                            <p class="text-xs text-on-surface-variant leading-relaxed">
                                A expansão direta criada por John Flanagan em sua terra natal: as missões de Maddie como primeira aprendiz mulher, além da série spin-off <em>Irmãos de Armas</em> navegando pelas costas de Skandia.
                            </p>
                            <div class="flex items-center gap-4 text-[11px] text-on-surface-variant pt-1 mt-auto">
                                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-primary text-sm">menu_book</span> The Early Years</span>
                                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-primary text-sm">anchor</span> Brotherband Chronicles</span>
                            </div>
                        </div>
                    </div>

                    <!-- Carrossel de Livros (Todos os 29 Tomos com Botões Laterais) -->
                    <div class="flex flex-col gap-4">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-xs text-on-surface-variant">
                                Exibindo <strong class="text-primary">{{ visibleBooks.length }}</strong> tomos oficiais • Deslize ou use as setas para navegar
                            </span>
                            <div class="flex items-center gap-2">
                                <button
                                    type="button"
                                    @click="scrollBooksCarousel(-1)"
                                    aria-label="Livros anteriores"
                                    class="w-10 h-10 rounded-full bg-surface-container border border-outline-variant/30 text-primary hover:bg-primary hover:text-on-primary flex items-center justify-center shadow-md transition-colors"
                                >
                                    <span class="material-symbols-outlined text-xl">chevron_left</span>
                                </button>
                                <button
                                    type="button"
                                    @click="scrollBooksCarousel(1)"
                                    aria-label="Próximos livros"
                                    class="w-10 h-10 rounded-full bg-surface-container border border-outline-variant/30 text-primary hover:bg-primary hover:text-on-primary flex items-center justify-center shadow-md transition-colors"
                                >
                                    <span class="material-symbols-outlined text-xl">chevron_right</span>
                                </button>
                            </div>
                        </div>

                        <div class="relative group/carousel">
                            <button
                                type="button"
                                @click="scrollBooksCarousel(-1)"
                                aria-label="Anterior"
                                class="hidden xl:flex absolute -left-5 top-1/2 -translate-y-1/2 z-10 w-11 h-11 rounded-full bg-surface-container-lowest/95 border border-primary/40 text-primary hover:bg-primary hover:text-on-primary items-center justify-center shadow-xl transition-all"
                            >
                                <span class="material-symbols-outlined text-2xl">chevron_left</span>
                            </button>

                            <div
                                ref="booksCarouselRef"
                                class="flex gap-6 overflow-x-auto scroll-smooth snap-x snap-mandatory pb-3 ranger-scrollbar"
                            >
                                <article
                                    v-for="book in visibleBooks"
                                    :key="book.code"
                                    @click="selectedBook = book"
                                    class="shrink-0 w-[275px] sm:w-[292px] snap-start bg-surface-container rounded-xl overflow-hidden flex flex-col transition-colors hover:border-primary/50 border border-outline-variant/25 cursor-pointer"
                                >
                                    <div class="h-56 relative overflow-hidden bg-surface-container-high">
                                        <img :src="book.cover" :alt="book.title" class="w-full h-full object-cover" />
                                        <span class="absolute top-2.5 left-2.5 px-2 py-0.5 bg-surface-container-lowest text-primary text-[10px] font-bold rounded uppercase border border-outline-variant/30">
                                            {{ book.vol }}
                                        </span>
                                        <span
                                            :class="[
                                                'absolute bottom-2.5 right-2.5 px-2 py-0.5 text-[10px] font-bold rounded',
                                                book.homePublisher === 'fundamento' ? 'bg-secondary-container text-secondary' : 'bg-primary-container text-primary'
                                            ]"
                                        >
                                            {{ book.publisherLabel }}
                                        </span>
                                    </div>
                                    <div class="p-4 flex flex-col flex-1 gap-2">
                                        <div class="flex items-center justify-between text-[11px] text-on-surface-variant">
                                            <span>Lançamento: {{ book.year }}</span>
                                            <span class="flex items-center gap-0.5 text-primary font-bold">
                                                <span class="material-symbols-outlined text-xs material-symbols-filled">star</span>
                                                {{ book.rating }}
                                            </span>
                                        </div>
                                        <h4 class="text-base font-semibold text-on-surface leading-snug">{{ book.title }}</h4>
                                        <p class="text-xs text-on-surface-variant flex-1 line-clamp-3 leading-relaxed">{{ book.summary }}</p>
                                        <div class="pt-2 mt-auto flex items-center justify-between">
                                            <span class="text-secondary text-[10px] font-bold uppercase tracking-wide">{{ book.readers }}</span>
                                            <span class="text-primary text-[11px] font-semibold inline-flex items-center gap-0.5">
                                                Sinopse <span class="material-symbols-outlined text-sm">open_in_new</span>
                                            </span>
                                        </div>
                                    </div>
                                </article>
                            </div>

                            <button
                                type="button"
                                @click="scrollBooksCarousel(1)"
                                aria-label="Próximo"
                                class="hidden xl:flex absolute -right-5 top-1/2 -translate-y-1/2 z-10 w-11 h-11 rounded-full bg-surface-container-lowest/95 border border-primary/40 text-primary hover:bg-primary hover:text-on-primary items-center justify-center shadow-xl transition-all"
                            >
                                <span class="material-symbols-outlined text-2xl">chevron_right</span>
                            </button>
                        </div>
                    </div>

                    <!-- Full Tome Index CTA -->
                    <div class="p-5 rounded-xl bg-surface-container-low flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <span class="material-symbols-outlined text-primary text-3xl">menu_book</span>
                            <div>
                                <h4 class="text-base font-semibold text-on-surface">Consulte o Registro Cronológico Completo</h4>
                                <p class="text-xs text-on-surface-variant">Confira a ordem ideal de leitura incluindo <em>Os Primeiros Anos</em> e salve seu progresso.</p>
                            </div>
                        </div>
                        <Link href="/livros" class="px-5 py-2.5 bg-secondary text-on-secondary text-xs font-bold rounded-lg hover:bg-secondary-fixed transition-colors shrink-0">
                            Ver Tabela Cronológica
                        </Link>
                    </div>
                </div>
            </section>

            <!-- SECTION 3: MAPA TÁTICO (#110e07) -->
            <section class="w-full py-16 px-4 sm:px-8 lg:px-10 bg-surface-container-lowest">
                <div class="max-w-7xl mx-auto">
                    <TacticalMap />
                </div>
            </section>

            <!-- MÁXIMA DE HALT (Faixa Editorial) -->
            <section class="w-full py-14 px-4 sm:px-8 bg-surface-container-low border-y border-outline-variant/15 text-center">
                <div class="max-w-3xl mx-auto flex flex-col items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-secondary-container text-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-2xl">format_quote</span>
                    </div>
                    <blockquote class="font-serif italic text-3xl sm:text-4xl text-on-surface leading-snug">
                        “Um arqueiro não atira até acertar. Ele atira até não errar mais.”
                    </blockquote>
                    <div>
                        <span class="font-serif text-base font-bold text-primary block">Halt O'Carrick</span>
                        <span class="text-[11px] uppercase tracking-widest text-on-surface-variant">Mestre da Floresta de Redmont • Veterano de Hackham Heath</span>
                    </div>
                </div>
            </section>

            <!-- SECTION 4: NOTÍCIAS & TÓPICOS VIVOS DO SALÃO (#16130b) -->
            <section class="w-full py-16 px-4 sm:px-8 lg:px-10 bg-surface">
                <div class="max-w-7xl mx-auto flex flex-col gap-8">
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                        <div>
                            <span class="text-[11px] font-bold text-primary tracking-widest uppercase block mb-1">Transmissões dos Vigias</span>
                            <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-on-surface">Notícias &amp; Feed dos Arqueiros</h2>
                            <p class="text-sm text-on-surface-variant mt-1">
                                Acontecimentos no fandom mundial, tributos a John Flanagan e debates ardentes da Távola.
                            </p>
                        </div>
                        <Link href="/forum" class="text-xs font-bold text-primary hover:underline inline-flex items-center gap-1">
                            Ver todas as discussões ativas <span class="material-symbols-outlined text-sm">arrow_forward</span>
                        </Link>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                        <!-- Left 7 Cols: Editorial Articles -->
                        <div class="lg:col-span-7 flex flex-col gap-5">
                            <Link href="/autor" class="p-5 rounded-xl bg-surface-container-low hover:bg-surface-container transition-colors shadow-md flex flex-col sm:flex-row gap-5 items-center">
                                <div class="w-full sm:w-44 h-36 rounded-lg overflow-hidden shrink-0 bg-surface-container">
                                    <img
                                        class="w-full h-full object-cover object-top"
                                        alt="Memorial John Flanagan"
                                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTJCU4mnyntkjjzeOJNkUi7tV_644bmS0nWO2fJ7_g42PqUyI6U7uW53Eky&s=10"
                                    />
                                </div>
                                <div class="flex flex-col gap-1.5">
                                    <span class="text-[11px] font-bold text-primary flex items-center gap-1">
                                        <span class="material-symbols-outlined text-sm">auto_awesome</span> Memorial Eterno • 2026
                                    </span>
                                    <h3 class="text-base font-semibold text-on-surface hover:text-primary transition-colors">
                                        O legado que moldou gerações: John Flanagan e a arte de contar aventuras
                                    </h3>
                                    <p class="text-xs text-on-surface-variant line-clamp-2">
                                        Relembre como pequenas histórias escritas para encorajar seu filho Michael cresceram e se transformaram no fenômeno literário de Araluen.
                                    </p>
                                    <span class="text-[11px] text-outline pt-1">Por Arquivista Mestre • {{ stats.tributes }} homenagens no Livro de Ouro</span>
                                </div>
                            </Link>

                            <Link href="/forum" class="p-5 rounded-xl bg-surface-container-low hover:bg-surface-container transition-colors shadow-md flex flex-col sm:flex-row gap-5 items-center">
                                <div class="w-full sm:w-44 h-36 rounded-lg overflow-hidden shrink-0 bg-surface-container">
                                    <img
                                        class="w-full h-full object-cover"
                                        alt="Adaptação Cinematográfica Rangers"
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuARnv3cR1v61-l50EYbvbBwOnksZ4TmSRNorpCth-Jl-xhs1jTD2tVPDg86FwxkUtxfj7YNxl8HXsWAsqOM4Y7NrQ2xJqxWFuINhnEQQc0P8s7QCXu6_cN842C9JBdrD6AZhZ6fT5FQRC4dZc13Dc5ROk0EhTiMklRgr8LCAyn9WJBJ9XGSHirisgScwKbtrj9kVrWFhDC-djXShNBy3ehV_ZjsnbrZ-8pUM7BapY2J"
                                    />
                                </div>
                                <div class="flex flex-col gap-1.5">
                                    <span class="text-[11px] font-bold text-secondary flex items-center gap-1">
                                        <span class="material-symbols-outlined text-sm">movie</span> Cinema &amp; Série
                                    </span>
                                    <h3 class="text-base font-semibold text-on-surface hover:text-secondary transition-colors">
                                        Atualização sobre os roteiros da adaptação cinematográfica de Rangers
                                    </h3>
                                    <p class="text-xs text-on-surface-variant line-clamp-2">
                                        Diretores e estúdios avaliam como capturar o tom realista e estratégico do tiro com arco tradicional de Will e Halt para as telas.
                                    </p>
                                    <span class="text-[11px] text-outline pt-1">Por Vigia Noturno • Debate ativo no fórum</span>
                                </div>
                            </Link>
                        </div>

                        <!-- Right 5 Cols: Live Forum Threads -->
                        <div class="lg:col-span-5 bg-surface-container-low rounded-xl p-6 shadow-md flex flex-col gap-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-primary">forum</span>
                                    <h3 class="text-base font-bold text-on-surface">Tópicos Vivos do Salão</h3>
                                </div>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-secondary-container text-secondary uppercase">Ao Vivo</span>
                            </div>

                            <div class="flex flex-col gap-3 flex-1">
                                <Link
                                    v-for="topic in recentTopics"
                                    :key="topic.id"
                                    :href="`/forum/topicos/${topic.slug}`"
                                    class="p-3.5 rounded-lg bg-surface-container hover:bg-surface-container-high transition-colors flex flex-col gap-1"
                                >
                                    <div class="flex items-center justify-between text-[11px]">
                                        <span class="text-primary font-semibold">#{{ topic.category?.name }}</span>
                                        <span class="text-outline">{{ topic.fief_origin }}</span>
                                    </div>
                                    <h4 class="text-sm font-semibold text-on-surface line-clamp-2">{{ topic.title }}</h4>
                                    <div class="flex items-center justify-between text-[11px] text-on-surface-variant pt-1">
                                        <span>{{ topic.author?.name }}</span>
                                        <span>{{ topic.replies_count }} respostas</span>
                                    </div>
                                </Link>
                            </div>

                            <Link
                                href="/forum/novo"
                                class="w-full py-2.5 rounded-lg bg-surface-container-high hover:bg-surface-bright text-center text-xs font-bold text-on-surface transition-colors"
                            >
                                Iniciar Novo Tópico de Patrulha
                            </Link>
                        </div>
                    </div>

                    <!-- Recruitment Banner (Junte-se à Ordem — igual ao rodapé do fansrangers_in_cio_2) -->
                    <div class="mt-8 rounded-2xl bg-surface-container-low border border-outline-variant/25 p-8 sm:p-10">
                        <div class="flex flex-col md:flex-row items-center gap-8">
                            <div class="shrink-0 flex flex-col items-center text-center">
                                <div class="w-28 h-28 rounded-full bg-surface-container border border-primary/40 flex flex-col items-center justify-center p-2">
                                    <span class="material-symbols-outlined text-primary text-4xl">eco</span>
                                    <span class="text-[10px] font-bold text-primary uppercase tracking-widest mt-1">Folha de Bronze</span>
                                </div>
                                <span class="text-[10px] font-bold text-on-surface-variant uppercase tracking-widest mt-2">Insígnia do Recruta</span>
                            </div>

                            <div class="flex flex-col gap-3 text-center md:text-left">
                                <div class="inline-flex items-center gap-1.5 self-center md:self-start px-2.5 py-1 rounded bg-surface-container text-primary text-[10px] font-bold uppercase tracking-wider border border-outline-variant/25">
                                    <span class="material-symbols-outlined text-sm">verified</span>
                                    Cerimônia de Alistamento Aberta
                                </div>
                                <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-on-surface">Junte-se à Ordem no Fórum FansRangers</h2>
                                <p class="text-sm text-on-surface-variant max-w-xl leading-relaxed">
                                    Receba o seu amuleto de Folha de Bronze ao se cadastrar, escolha o seu Feudo de origem entre os 50 distritos de Araluen, monte a sua ficha de arqueiro e troque teorias com centenas de companheiros de patrulha.
                                </p>
                                <div class="flex flex-wrap items-center justify-center md:justify-start gap-4 pt-2">
                                    <Link
                                        href="/alistamento"
                                        class="px-7 py-3 bg-primary text-on-primary text-sm font-bold rounded-lg hover:bg-primary-fixed-dim transition-colors inline-flex items-center gap-2"
                                    >
                                        <span class="material-symbols-outlined text-lg">assignment_turned_in</span>
                                        <span>Receber Folha de Bronze &amp; Entrar</span>
                                    </Link>
                                    <span class="text-xs text-on-surface-variant">Acesso 100% gratuito e comunitário</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <BookModal :book="selectedBook" @close="selectedBook = null" />
    </AppLayout>
</template>
