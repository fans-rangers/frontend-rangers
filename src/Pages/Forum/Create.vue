<script setup>
import { computed, onMounted, ref, watch } from 'vue';
import { useRouter } from 'vue-router';
import { useForm } from '@/composables/useForm';
import { useAuthStore } from '@/stores/auth';
import AppLayout from '@/Layouts/AppLayout.vue';
import RankBadge from '@/Components/RankBadge.vue';

const props = defineProps({
    categories: Array,
});

const router = useRouter();
const { user } = useAuthStore();

const form = useForm({
    category_id: props.categories?.[0]?.id ?? null,
    fief_origin: 'Feudo de Redmont',
    book_ref: '',
    title: '',
    body: '',
    has_spoiler: false,
    is_canon_research: true,
    is_fanwork: false,
    files: [],
});

const showPreview = ref(false);
const autosaveText = ref('Rascunho protegido na cabana');
const textareaRef = ref(null);
const selectedFileNames = ref([]);

const fiefOptions = [
    'Feudo de Redmont',
    'Feudo de Norgate',
    'Terras de Celtica',
    'Ruínas de Gorlan',
    'Castelo de Araluen',
    'Fronteira com Skandia',
    'Feudo de Seacliff',
    'Feudo de Caraway',
];

const bookOptions = [
    'Geral / Múltiplos Livros',
    'Primeiros Anos 1: O Torneio de Gorlan',
    'Primeiros Anos 2: A Batalha de Hackham Heath',
    'Livro 1: Ruínas de Gorlan',
    'Livro 2: Ponte em Chamas',
    'Livro 3: Terra do Gelo',
    'Livro 4: Folha de Carvalho',
    'Livro 5: Feiticeiro do Norte',
    'Livro 6: Cerco a Macindaw',
    'Livro 7: Resgate de Erak',
    'Livro 8: Reis de Clonmel',
    'Livro 9: Halt em Perigo',
    'Livro 10: Imperador de Nihon-Ja',
    'Livro 11: Histórias Perdidas',
    'Royal Ranger 1: O Arqueiro Real',
    'Royal Ranger 1.5: A Fera de Outro Tempo (The Beast from Another Time)',
    'Royal Ranger 2: O Clã da Raposa Vermelha',
    'Royal Ranger 3: Duelo em Araluen',
    'Royal Ranger 4: O Príncipe Desaparecido (The Missing Prince)',
    'Royal Ranger 5: Fuga de Falaise (Escape from Falaise)',
    'Royal Ranger 6: Os Lobos de Arazan (Arazan\'s Wolves)',
    'Royal Ranger 7: A Emboscada em Sorato (Ambush at Sorato)',
    'Brotherband 1: Os Exilados',
    'Brotherband 2: Os Invasores',
    'Brotherband 3: Os Caçadores',
    'Brotherband 4: Os Escravos de Socorro',
    'Brotherband 5: A Montanha do Escorpião',
    'Brotherband 6: Os Caras de Fantasma',
    'Brotherband 7: A Caldeira',
    'Brotherband 8: O Retorno dos Temujai',
    'Brotherband 9: The Stern Chase',
];

const wordCount = computed(() => {
    const trimmed = form.body.trim();
    return trimmed ? trimmed.split(/\s+/).length : 0;
});

const selectedCategoryName = computed(() => {
    return props.categories.find((c) => c.id === form.category_id)?.name ?? 'Geral';
});

const insertSyntax = (prefix, suffix = '') => {
    const el = textareaRef.value;
    if (!el) return;
    const start = el.selectionStart;
    const end = el.selectionEnd;
    const selected = form.body.substring(start, end);
    form.body = form.body.substring(0, start) + prefix + selected + suffix + form.body.substring(end);
    requestAnimationFrame(() => {
        el.focus();
        el.setSelectionRange(start + prefix.length, end + prefix.length);
    });
};

const handleFiles = (event) => {
    const files = Array.from(event.target.files || []);
    form.files = files;
    selectedFileNames.value = files.map((f) => f.name);
};

const saveDraftNow = () => {
    localStorage.setItem('fansrangers_draft_topic', JSON.stringify({ title: form.title, body: form.body }));
    autosaveText.value = 'Rascunho salvo na cabana agora mesmo';
};

const discardDraft = () => {
    form.title = '';
    form.body = '';
    form.files = [];
    selectedFileNames.value = [];
    localStorage.removeItem('fansrangers_draft_topic');
    autosaveText.value = 'Rascunho descartado';
};

const submit = () => {
    form.post('/forum/topics', {
        forceFormData: true,
        onSuccess: (data) => {
            localStorage.removeItem('fansrangers_draft_topic');
            router.push({ name: 'forum.show', params: { slug: data.topic.slug } });
        },
    });
};

onMounted(() => {
    const saved = localStorage.getItem('fansrangers_draft_topic');
    if (saved) {
        try {
            const parsed = JSON.parse(saved);
            if (parsed.title) form.title = parsed.title;
            if (parsed.body) form.body = parsed.body;
        } catch {
            // ignore corrupted draft
        }
    }
});

watch(
    () => [form.title, form.body],
    ([title, body]) => {
        localStorage.setItem('fansrangers_draft_topic', JSON.stringify({ title, body }));
        autosaveText.value = 'Rascunho salvo localmente agora';
    }
);
</script>

<template>
    <AppLayout>
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-8 flex flex-col gap-7">
            <!-- Top Utility Bar -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-outline-variant/25">
                <div class="flex flex-wrap items-center gap-3">
                    <RouterLink to="/forum" class="inline-flex items-center gap-1.5 text-sm font-semibold text-secondary hover:text-primary transition-colors">
                        <span class="material-symbols-outlined text-lg">arrow_back</span>
                        <span>Voltar ao Fórum da Comunidade</span>
                    </RouterLink>
                    <span class="text-outline">•</span>
                    <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-primary">
                        <span class="w-2 h-2 rounded-full bg-primary"></span>
                        Despacho da Ordem • Registro Oficial nos Feudos
                    </span>
                </div>
                <div class="flex items-center gap-2.5 self-start sm:self-auto">
                    <button
                        type="button"
                        @click="saveDraftNow"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-surface-container border border-outline-variant/25 text-on-surface hover:border-primary/50 text-xs font-semibold transition-colors"
                    >
                        <span class="material-symbols-outlined text-base text-secondary">save</span>
                        <span>Salvar Rascunho</span>
                    </button>
                    <button
                        type="button"
                        @click="showPreview = true"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-surface-container-high text-primary hover:bg-surface-bright text-xs font-bold transition-colors"
                    >
                        <span class="material-symbols-outlined text-base">visibility</span>
                        <span>Pré-visualizar</span>
                    </button>
                </div>
            </div>

            <div>
                <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-widest text-secondary mb-1">
                    <span class="material-symbols-outlined text-sm text-primary">menu_book</span>
                    Araluen Archives • Tenda de Mensagens
                </span>
                <h1 class="font-serif text-3xl sm:text-4xl font-bold text-on-surface">Redigir Novo Despacho da Ordem</h1>
                <p class="text-sm text-on-surface-variant mt-1.5 max-w-2xl">
                    Compartilhe análises canônicas, teorias dos livros, relatos de campanha de RPG ou dúvidas com os arqueiros e mestres dos 50 feudos. Todo pergaminho arquivado passa a integrar o memorial permanente.
                </p>
            </div>

            <!-- Two-Column Workspace -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- 8 Cols: Form -->
                <form @submit.prevent="submit" class="lg:col-span-8 rounded-2xl bg-surface-container border border-outline-variant/20 p-6 sm:p-8 shadow-xl flex flex-col gap-7">
                    <!-- Category Cards -->
                    <div class="flex flex-col gap-3">
                        <label class="text-xs font-bold uppercase tracking-wider text-primary flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-base">folder_open</span>
                            Categoria do Tópico
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2.5">
                            <button
                                v-for="cat in categories"
                                :key="cat.id"
                                type="button"
                                @click="form.category_id = cat.id"
                                :class="[
                                    'px-3.5 py-2.5 rounded-xl text-xs font-semibold text-left flex items-center justify-between gap-2 transition-all border',
                                    form.category_id === cat.id
                                        ? 'bg-primary text-on-primary border-primary shadow'
                                        : 'bg-surface-container-low text-on-surface border-outline-variant/20 hover:bg-surface-container-high'
                                ]"
                            >
                                <span class="truncate">{{ cat.name }}</span>
                                <span class="material-symbols-outlined text-base shrink-0">{{ cat.icon || 'forum' }}</span>
                            </button>
                        </div>
                        <span v-if="form.errors.category_id" class="text-xs text-error">{{ form.errors.category_id }}</span>
                    </div>

                    <!-- Fief & Book -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1.5">
                            <label class="text-xs font-semibold text-on-surface">Feudo de Origem</label>
                            <select
                                v-model="form.fief_origin"
                                class="w-full rounded-xl bg-surface-container-lowest border border-outline-variant/30 text-on-surface text-sm px-3.5 py-2.5 focus:ring-1 focus:ring-primary"
                            >
                                <option v-for="f in fiefOptions" :key="f" :value="f">{{ f }}</option>
                            </select>
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label class="text-xs font-semibold text-on-surface">Tomo / Livro Principal (Opcional)</label>
                            <select
                                v-model="form.book_ref"
                                class="w-full rounded-xl bg-surface-container-lowest border border-outline-variant/30 text-on-surface text-sm px-3.5 py-2.5 focus:ring-1 focus:ring-primary"
                            >
                                <option value="">Nenhum específico</option>
                                <option v-for="b in bookOptions" :key="b" :value="b">{{ b }}</option>
                            </select>
                        </div>
                    </div>

                    <!-- Title -->
                    <div class="flex flex-col gap-1.5">
                        <div class="flex items-center justify-between">
                            <label class="text-xs font-bold uppercase tracking-wider text-on-surface">Título do Despacho</label>
                            <span class="text-[11px] text-outline">{{ form.title.length }} / 160 caracteres</span>
                        </div>
                        <input
                            v-model="form.title"
                            type="text"
                            maxlength="160"
                            required
                            placeholder="Ex: O simbolismo da capa camuflada e o papel tático de Halt em Celtica..."
                            class="w-full rounded-xl bg-surface-container-lowest border border-outline-variant/30 text-on-surface placeholder:text-outline/60 px-4 py-3 text-base font-medium focus:ring-1 focus:ring-primary"
                        />
                        <span v-if="form.errors.title" class="text-xs text-error">{{ form.errors.title }}</span>
                    </div>

                    <!-- Seals / Warnings -->
                    <div class="p-4 rounded-xl bg-surface-container-low border border-outline-variant/20 flex flex-col gap-3">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-primary">Selos &amp; Advertências Oficiais</span>
                        <div class="flex flex-wrap gap-5">
                            <label class="inline-flex items-center gap-2 cursor-pointer text-xs text-on-surface">
                                <input v-model="form.has_spoiler" type="checkbox" class="rounded bg-surface border-outline-variant text-primary focus:ring-primary" />
                                <span class="material-symbols-outlined text-sm text-error">warning</span>
                                Contém Spoiler Crítico
                            </label>
                            <label class="inline-flex items-center gap-2 cursor-pointer text-xs text-on-surface">
                                <input v-model="form.is_canon_research" type="checkbox" class="rounded bg-surface border-outline-variant text-primary focus:ring-primary" />
                                <span class="material-symbols-outlined text-sm text-primary">verified</span>
                                Pesquisa Canônica &amp; Citações
                            </label>
                            <label class="inline-flex items-center gap-2 cursor-pointer text-xs text-on-surface">
                                <input v-model="form.is_fanwork" type="checkbox" class="rounded bg-surface border-outline-variant text-primary focus:ring-primary" />
                                <span class="material-symbols-outlined text-sm text-secondary">draw</span>
                                Ficha Tática / Criação Própria
                            </label>
                        </div>
                    </div>

                    <!-- Markdown Editor -->
                    <div class="rounded-xl overflow-hidden border border-outline-variant/30 bg-surface-container-lowest">
                        <div class="flex flex-wrap items-center gap-1 p-2 bg-surface-container-high border-b border-outline-variant/25 text-on-surface-variant">
                            <button type="button" @click="insertSyntax('**', '**')" title="Negrito" class="w-8 h-8 rounded hover:bg-surface-bright flex items-center justify-center">
                                <span class="material-symbols-outlined text-lg">format_bold</span>
                            </button>
                            <button type="button" @click="insertSyntax('*', '*')" title="Itálico" class="w-8 h-8 rounded hover:bg-surface-bright flex items-center justify-center">
                                <span class="material-symbols-outlined text-lg">format_italic</span>
                            </button>
                            <button type="button" @click="insertSyntax('\n> ', '')" title="Citação" class="w-8 h-8 rounded hover:bg-surface-bright flex items-center justify-center">
                                <span class="material-symbols-outlined text-lg">format_quote</span>
                            </button>
                            <button type="button" @click="insertSyntax('\n### ', '')" title="Subtítulo" class="w-8 h-8 rounded hover:bg-surface-bright flex items-center justify-center">
                                <span class="material-symbols-outlined text-lg">title</span>
                            </button>
                            <button type="button" @click="insertSyntax('\n- ', '')" title="Lista" class="w-8 h-8 rounded hover:bg-surface-bright flex items-center justify-center">
                                <span class="material-symbols-outlined text-lg">format_list_bulleted</span>
                            </button>
                            <button
                                type="button"
                                @click="insertSyntax('[Livro ', ', Cap. ]')"
                                class="ml-1 px-2.5 h-8 rounded bg-secondary-container text-primary text-xs font-bold inline-flex items-center gap-1 hover:bg-secondary-container/80"
                            >
                                <span class="material-symbols-outlined text-sm">bookmark</span>
                                <span>Referência Canônica</span>
                            </button>
                            <span class="ml-auto text-[11px] text-outline px-2">Markdown Ativo</span>
                        </div>
                        <textarea
                            ref="textareaRef"
                            v-model="form.body"
                            rows="12"
                            required
                            placeholder="Escreva aqui suas observações, hipóteses ou relatos táticos... Indique o volume e capítulo como [Livro 2, Cap. 14]."
                            class="w-full p-4 bg-surface-container-lowest text-on-surface placeholder:text-outline/60 text-sm leading-relaxed border-0 focus:ring-0 resize-y"
                        ></textarea>
                        <div class="px-4 py-2 bg-surface-container-low border-t border-outline-variant/20 flex items-center justify-between text-[11px] text-outline">
                            <span>{{ wordCount }} palavras • {{ form.body.length }} caracteres</span>
                            <span class="italic">“Um arqueiro nunca desperdiça palavras nem flechas.”</span>
                        </div>
                    </div>
                    <span v-if="form.errors.body" class="text-xs text-error">{{ form.errors.body }}</span>

                    <!-- Attachments Dropzone -->
                    <div class="flex flex-col gap-2">
                        <label class="text-xs font-bold text-on-surface flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-primary text-base">map</span>
                            Anexos Cartográficos &amp; Fichas (PNG, JPG, PDF até 15MB)
                        </label>
                        <label class="p-6 rounded-xl bg-surface-container-low border border-dashed border-outline-variant/50 hover:border-primary/60 text-center cursor-pointer transition-colors flex flex-col items-center gap-2">
                            <span class="material-symbols-outlined text-3xl text-primary">upload_file</span>
                            <span class="text-xs text-on-surface-variant">Clique para selecionar mapas, ilustrações ou PDFs</span>
                            <input type="file" multiple accept="image/*,.pdf" @change="handleFiles" class="hidden" />
                        </label>
                        <div v-if="selectedFileNames.length" class="flex flex-wrap gap-2">
                            <span v-for="name in selectedFileNames" :key="name" class="px-2.5 py-1 rounded bg-surface-container-high text-xs text-secondary">
                                {{ name }}
                            </span>
                        </div>
                    </div>

                    <!-- Submit Strip -->
                    <div class="pt-5 border-t border-outline-variant/20 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <span class="text-xs text-outline flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-base text-secondary">cloud_done</span>
                            {{ autosaveText }}
                        </span>
                        <div class="flex items-center gap-3">
                            <button
                                type="button"
                                @click="discardDraft"
                                class="px-3.5 py-2.5 rounded-xl text-on-surface-variant hover:text-error text-xs font-semibold transition-colors"
                            >
                                Descartar
                            </button>
                            <button type="button" @click="showPreview = true" class="px-4 py-2.5 rounded-xl bg-surface-container-high text-primary text-xs font-bold hover:bg-surface-bright">
                                Pré-visualizar
                            </button>
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="px-6 py-2.5 rounded-xl bg-primary text-on-primary text-sm font-bold hover:bg-primary-fixed-dim inline-flex items-center gap-2 disabled:opacity-60 transition-colors"
                            >
                                <span class="material-symbols-outlined text-lg">send</span>
                                <span>Publicar Despacho</span>
                            </button>
                        </div>
                    </div>
                </form>

                <!-- 4 Cols: Sidebar -->
                <aside class="lg:col-span-4 flex flex-col gap-6">
                    <div v-if="user" class="p-6 rounded-2xl bg-surface-container border border-outline-variant/20 flex flex-col gap-4 shadow-xl">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] uppercase tracking-wider font-bold text-primary">Identificação do Autor</span>
                            <span class="px-2 py-0.5 rounded bg-secondary-container text-secondary text-[10px] font-bold uppercase">Ativo</span>
                        </div>
                        <div class="flex items-center gap-3.5">
                            <div class="w-12 h-12 rounded-xl bg-secondary-container text-primary font-serif font-bold text-xl flex items-center justify-center ring-1 ring-primary/30">
                                {{ user.name.charAt(0).toUpperCase() }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-on-surface truncate">{{ user.name }}</p>
                                <RankBadge :rank="user.rank" class="mt-1" />
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2.5 pt-1">
                            <div class="p-3 rounded-xl bg-surface-container-low">
                                <span class="text-[10px] text-outline block">Posto Designado</span>
                                <span class="text-xs font-bold text-on-surface block truncate mt-0.5">{{ user.fief }}</span>
                            </div>
                            <div class="p-3 rounded-xl bg-surface-container-low">
                                <span class="text-[10px] text-outline block">Acesso Rápido</span>
                                <RouterLink to="/forum/minha-estante" class="text-xs font-bold text-primary hover:underline block truncate mt-0.5">Minha Estante</RouterLink>
                            </div>
                        </div>
                        <div class="flex flex-col gap-1.5 pt-1">
                            <div class="flex items-center justify-between text-[11px]">
                                <span class="text-on-surface-variant">Confiança da Ordem (Citações Verificadas)</span>
                                <strong class="text-primary">94%</strong>
                            </div>
                            <div class="w-full h-1.5 rounded-full bg-surface-container-highest overflow-hidden">
                                <div class="h-full bg-primary rounded-full" style="width: 94%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 rounded-2xl bg-surface-container border border-outline-variant/20 flex flex-col gap-4 shadow-xl">
                        <div class="flex items-center gap-2 text-primary pb-2 border-b border-outline-variant/20">
                            <span class="material-symbols-outlined">gavel</span>
                            <h2 class="font-serif text-lg font-bold text-on-surface">Código de Conduta da Ordem</h2>
                        </div>
                        <ul class="flex flex-col gap-3 text-xs text-on-surface-variant leading-relaxed">
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-surface-container-high text-primary text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5">1</span>
                                <span><strong class="text-on-surface block">Respeite os Novos Aprendizes</strong> Nenhuma indagação sobre o reino é irrelevante. Lembre-se de sua primeira semana na floresta.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-surface-container-high text-primary text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5">2</span>
                                <span><strong class="text-on-surface block">Selo Obrigatório de Spoiler</strong> Eventos ocorridos após a <em>Batalha de Skandia (Livro 4)</em> devem conter o alerta assinalado.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-surface-container-high text-primary text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5">3</span>
                                <span><strong class="text-on-surface block">Fidelidade aos Textos</strong> Ao contrapor teses, aponte a tradução (Editora Fundamento no Brasil ou original da Penguin AU).</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-surface-container-high text-primary text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5">4</span>
                                <span><strong class="text-on-surface block">Evite Despachos Duplicados</strong> Consulte o índice dos 50 feudos na busca antes de abrir uma nova discussão.</span>
                            </li>
                        </ul>
                    </div>

                    <div class="p-6 rounded-2xl bg-surface-container border border-outline-variant/20 flex flex-col gap-4 shadow-xl">
                        <div class="flex items-center gap-2 text-primary">
                            <span class="material-symbols-outlined text-base">auto_awesome</span>
                            <span class="text-[11px] uppercase tracking-wider font-bold">Dicas de Formatação Canônica</span>
                        </div>
                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Clique nas tags inteligentes abaixo para inserir menções diretas no texto do seu despacho:
                        </p>
                        <div class="flex flex-col gap-2.5">
                            <button
                                type="button"
                                @click="insertSyntax('[Livro 1, Cap. 4] ', '')"
                                class="p-3 rounded-xl bg-surface-container-low hover:bg-surface-container-high border border-outline-variant/20 text-left transition-colors"
                            >
                                <div class="flex items-center justify-between text-xs mb-0.5">
                                    <code class="text-primary font-bold">[Livro 1, Cap. 4]</code>
                                    <span class="text-[10px] text-secondary font-semibold">Citação direta</span>
                                </div>
                                <span class="text-[11px] text-on-surface-variant">Vincula a sinopse e o trecho verificado do tomo.</span>
                            </button>
                            <button
                                type="button"
                                @click="insertSyntax('@Halt_O\'Carrick ', '')"
                                class="p-3 rounded-xl bg-surface-container-low hover:bg-surface-container-high border border-outline-variant/20 text-left transition-colors"
                            >
                                <div class="flex items-center justify-between text-xs mb-0.5">
                                    <code class="text-secondary font-bold">@Halt_O'Carrick</code>
                                    <span class="text-[10px] text-primary font-semibold">Dossiê de Personagem</span>
                                </div>
                                <span class="text-[11px] text-on-surface-variant">Referencia o personagem no Compêndio dos Feudos.</span>
                            </button>
                        </div>
                        <blockquote class="pt-3 border-t border-outline-variant/15 text-[11px] italic text-on-surface-variant leading-relaxed">
                            “Um arqueiro experiente consegue ler o vento, os rastros na lama e os sussurros de um conselho antes que a flecha seja entalhada.”
                            <span class="block not-italic text-outline mt-1">— Atribuído ao Comandante Crowley, Arquivos de Araluen</span>
                        </blockquote>
                    </div>
                </aside>
            </div>
        </div>

        <!-- Preview Modal (Dark) -->
        <div v-if="showPreview" class="fixed inset-0 z-50 bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-surface-container border border-outline-variant/30 w-full max-w-2xl rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[85vh]">
                <div class="p-5 bg-surface-container-high flex items-center justify-between border-b border-outline-variant/25">
                    <span class="font-serif text-lg font-bold text-primary">Pré-visualização do Despacho</span>
                    <button @click="showPreview = false" class="text-on-surface-variant hover:text-on-surface">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>
                <div class="p-6 overflow-y-auto flex flex-col gap-4">
                    <div class="flex flex-wrap gap-2">
                        <span class="px-2.5 py-0.5 rounded bg-secondary-container text-secondary text-xs font-semibold">{{ selectedCategoryName }}</span>
                        <span class="px-2.5 py-0.5 rounded bg-surface-container-highest text-primary text-xs font-semibold">{{ form.fief_origin }}</span>
                        <span v-if="form.has_spoiler" class="px-2.5 py-0.5 rounded bg-error-container text-error text-xs font-bold">Contém Spoiler</span>
                    </div>
                    <h2 class="font-serif text-2xl font-bold text-on-surface">{{ form.title || 'Sem título ainda' }}</h2>
                    <div class="text-sm text-on-surface-variant whitespace-pre-line leading-relaxed">
                        {{ form.body || 'Nenhum conteúdo redigido ainda.' }}
                    </div>
                </div>
                <div class="p-4 bg-surface-container-low border-t border-outline-variant/20 flex justify-end gap-3">
                    <button @click="showPreview = false" class="px-4 py-2 rounded-xl bg-surface-container-high text-xs font-semibold text-on-surface">
                        Voltar à Edição
                    </button>
                    <button @click="showPreview = false; submit()" class="px-5 py-2 rounded-xl bg-primary text-on-primary text-xs font-bold">
                        Aprovar e Publicar
                    </button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
