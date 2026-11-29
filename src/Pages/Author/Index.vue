<script setup>
import { ref } from 'vue';
import { useForm } from '@/composables/useForm';
import { reloadPage } from '@/composables/pageData';
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({
    tributes: { type: Array, default: () => [] },
});

const modalOpen = ref(false);

const form = useForm({
    author_name: '',
    fief_label: 'Feudo de Redmont',
    location: '',
    message: '',
});

const submitTribute = () => {
    form.post('/author/tributes', {
        onSuccess: async () => {
            form.reset();
            modalOpen.value = false;
            await reloadPage();
        },
    });
};
</script>

<template>
    <AppLayout>
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col gap-12">
            <!-- Memorial Editorial Unificado (Clean UI) -->
            <section class="rounded-2xl bg-surface-container-low border border-outline-variant/25 overflow-hidden">
                <div class="grid grid-cols-1 lg:grid-cols-12">
                    <!-- Esquerda: Tributo + Biografia + Números -->
                    <div class="lg:col-span-7 p-8 sm:p-10 flex flex-col justify-between gap-7">
                        <div class="flex flex-col gap-4">
                            <div class="flex flex-wrap items-center gap-2.5 text-xs">
                                <span class="font-bold uppercase tracking-widest text-primary">In Memoriam</span>
                                <span class="text-outline">•</span>
                                <span class="text-on-surface-variant font-medium">22 de maio de 1944 – 7 de fevereiro de 2026</span>
                            </div>

                            <h1 class="font-serif text-4xl sm:text-5xl font-bold text-on-surface leading-tight">
                                John Anthony Flanagan
                            </h1>

                            <blockquote class="border-l-2 border-primary pl-4 font-serif italic text-lg text-primary-fixed leading-relaxed">
                                “O mestre contador de histórias que nos ensinou que coragem, lealdade e astúcia superam a força bruta.”
                            </blockquote>

                            <div class="pt-2 border-t border-outline-variant/20 flex flex-col gap-2">
                                <span class="text-[11px] font-bold uppercase tracking-widest text-secondary">
                                    Sydney, Austrália • A Criação de Will: Uma Promessa de Pai
                                </span>
                                <p class="text-sm text-on-surface-variant leading-relaxed">
                                    Antes de criar o universo de Araluen, John Flanagan trabalhou por décadas em publicidade e televisão até escrever 20 contos semanais para incentivar seu filho Michael — que se sentia pequeno perto dos colegas — mostrando que inteligência, precisão e observação vencem qualquer força bruta. Em 2004, esses contos tornaram-se <strong class="text-on-surface">Ruínas de Gorlan</strong>.
                                </p>
                            </div>
                        </div>

                        <!-- Números em faixa limpa (sem caixas aninhadas) -->
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-5 border-t border-outline-variant/20">
                            <div>
                                <span class="font-serif text-2xl font-bold text-primary block leading-none">30+</span>
                                <span class="text-[11px] text-outline uppercase tracking-wide mt-1 block">Países</span>
                            </div>
                            <div>
                                <span class="font-serif text-2xl font-bold text-on-surface block leading-none">15M+</span>
                                <span class="text-[11px] text-outline uppercase tracking-wide mt-1 block">Exemplares</span>
                            </div>
                            <div>
                                <span class="font-serif text-2xl font-bold text-primary block leading-none">30</span>
                                <span class="text-[11px] text-outline uppercase tracking-wide mt-1 block">Tomos Oficiais</span>
                            </div>
                            <div>
                                <span class="font-serif text-2xl font-bold text-on-surface block leading-none">22 Anos</span>
                                <span class="text-[11px] text-outline uppercase tracking-wide mt-1 block">De Crônicas</span>
                            </div>
                        </div>
                    </div>

                    <!-- Direita: Retrato limpo + Legenda + Ação -->
                    <div class="lg:col-span-5 bg-surface-container-lowest border-t lg:border-t-0 lg:border-l border-outline-variant/20 flex flex-col">
                        <div class="flex-1 min-h-[340px] overflow-hidden bg-surface-container">
                            <img
                                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTJCU4mnyntkjjzeOJNkUi7tV_644bmS0nWO2fJ7_g42PqUyI6U7uW53Eky&s=10"
                                alt="Retrato Memorial de John Flanagan"
                                class="w-full h-full object-cover object-top"
                            />
                        </div>
                        <div class="p-5 flex items-center justify-between gap-4 border-t border-outline-variant/20">
                            <div>
                                <span class="text-xs font-bold text-primary uppercase tracking-wider block">O Arquiteto de Araluen</span>
                                <span class="text-xs text-on-surface-variant">81 anos de sabedoria e bravura</span>
                            </div>
                            <button
                                type="button"
                                @click="modalOpen = true"
                                class="px-4 py-2 rounded-lg bg-primary text-on-primary text-xs font-bold hover:bg-primary-fixed-dim transition-colors shrink-0"
                            >
                                Deixar Tributo
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Topografia da Imaginação: A Criação dos 50 Feudos + Códice Militar -->
            <section class="rounded-2xl bg-surface-container border border-outline-variant/20 p-8 shadow-xl flex flex-col md:flex-row gap-6 items-center">
                <div class="flex-1 flex flex-col gap-3">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-secondary">Topografia da Imaginação</span>
                    <h2 class="font-serif text-3xl font-bold text-primary">A Criação dos 50 Feudos de Araluen</h2>
                    <p class="text-sm text-on-surface-variant leading-relaxed">
                        John Flanagan estruturou cada feudo com identidade geográfica e cultural própria: dos altos pinheiros de Redmont aos rochedos litorâneos de Seacliff e pântanos de Gorlan. O Arqueiro não era apenas um espião; era o guardião invisível do povo comum contra a opressão dos nobres corruptos.
                    </p>
                    <div class="flex flex-wrap gap-2 pt-1">
                        <span class="px-3 py-1 rounded bg-surface-container-high text-on-surface text-xs font-semibold">Feudo de Redmont</span>
                        <span class="px-3 py-1 rounded bg-surface-container-high text-on-surface text-xs font-semibold">Feudo de Gorlan</span>
                        <span class="px-3 py-1 rounded bg-surface-container-high text-on-surface text-xs font-semibold">Feudo de Seacliff</span>
                        <span class="px-3 py-1 rounded bg-surface-container-high text-on-surface text-xs font-semibold">Feudo de Norgate</span>
                        <span class="px-3 py-1 rounded bg-surface-container-high text-on-surface text-xs font-semibold">Feudo de Caraway</span>
                    </div>
                </div>
                <div class="w-full md:w-80 bg-surface-container-lowest rounded-xl p-5 flex flex-col justify-between gap-4 shadow-md border border-outline-variant/20">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold text-primary uppercase tracking-wider">Códice Militar</span>
                        <span class="material-symbols-outlined text-primary">military_tech</span>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-on-surface">“Uma flecha bem apontada vale um batalhão.”</p>
                        <p class="text-xs text-on-surface-variant mt-1">Diretriz do Comandante Crowley para os 50 Arqueiros Titulares.</p>
                    </div>
                    <div class="w-full bg-surface-container-high h-1.5 rounded-full overflow-hidden">
                        <div class="bg-primary h-full w-full"></div>
                    </div>
                </div>
            </section>

            <!-- Livro de Ouro Memorial -->
            <section class="flex flex-col gap-6">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-primary">Vozes dos Arqueiros</span>
                        <h2 class="font-serif text-3xl font-bold text-on-surface mt-1">Livro de Ouro Memorial</h2>
                    </div>
                    <button
                        @click="modalOpen = true"
                        class="px-5 py-2.5 rounded-xl bg-primary text-on-primary text-xs font-bold hover:bg-primary-fixed-dim inline-flex items-center gap-2 self-start sm:self-auto"
                    >
                        <span class="material-symbols-outlined text-base">edit_note</span>
                        <span>Registrar Homenagem</span>
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <article
                        v-for="tribute in tributes"
                        :key="tribute.id"
                        class="p-6 rounded-2xl bg-surface-container border border-outline-variant/20 flex flex-col justify-between gap-4 shadow-md"
                    >
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-primary block mb-2">
                                {{ tribute.fief_label }} • {{ tribute.location }}
                            </span>
                            <p class="text-sm text-on-surface italic leading-relaxed">“{{ tribute.message }}”</p>
                        </div>
                        <div class="pt-3 border-t border-outline-variant/15 flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full bg-secondary-container text-primary font-bold text-xs flex items-center justify-center">
                                {{ tribute.author_name.charAt(0).toUpperCase() }}
                            </div>
                            <span class="text-sm font-semibold text-on-surface">{{ tribute.author_name }}</span>
                        </div>
                    </article>
                </div>
            </section>

            <!-- Premiações e Honrarias ao Mestre -->
            <section class="flex flex-col gap-8">
                <div class="text-center flex flex-col items-center gap-1">
                    <span class="text-xs font-bold uppercase tracking-widest text-secondary">Honrarias Literárias</span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-on-surface">Premiações e Honrarias ao Mestre</h2>
                    <p class="text-sm text-on-surface-variant max-w-2xl">
                        O merecido aplauso da crítica australiana e global que referendou a maestria narrativa de John Flanagan.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                    <div class="p-6 rounded-xl bg-surface-container border border-outline-variant/20 flex flex-col items-center text-center gap-2.5">
                        <div class="w-12 h-12 rounded-full bg-surface-container-high text-primary flex items-center justify-center">
                            <span class="material-symbols-outlined material-symbols-filled">workspace_premium</span>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-primary">Austrália • 2008</span>
                        <h3 class="text-sm font-bold text-on-surface">Children's Book Council of Australia (CBCA)</h3>
                        <p class="text-xs text-on-surface-variant">Livro de Honra para Leitores Mais Velhos com <em>The Ruins of Gorlan</em> e <em>The Icebound Land</em>.</p>
                    </div>
                    <div class="p-6 rounded-xl bg-surface-container border border-outline-variant/20 flex flex-col items-center text-center gap-2.5">
                        <div class="w-12 h-12 rounded-full bg-surface-container-high text-secondary flex items-center justify-center">
                            <span class="material-symbols-outlined material-symbols-filled">stars</span>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-secondary">Aurealis Awards</span>
                        <h3 class="text-sm font-bold text-on-surface">Prêmio Aurealis de Ficção Especulativa</h3>
                        <p class="text-xs text-on-surface-variant">Finalista e vencedor em categorias de melhor romance de fantasia para jovens leitores.</p>
                    </div>
                    <div class="p-6 rounded-xl bg-surface-container border border-outline-variant/20 flex flex-col items-center text-center gap-2.5">
                        <div class="w-12 h-12 rounded-full bg-surface-container-high text-primary flex items-center justify-center">
                            <span class="material-symbols-outlined material-symbols-filled">trophy</span>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-primary">ABIA Awards</span>
                        <h3 class="text-sm font-bold text-on-surface">Australian Book Industry Awards</h3>
                        <p class="text-xs text-on-surface-variant">Eleito o Livro Infantil do Ano na Austrália e agraciado com o International Success Award.</p>
                    </div>
                    <div class="p-6 rounded-xl bg-surface-container border border-outline-variant/20 flex flex-col items-center text-center gap-2.5">
                        <div class="w-12 h-12 rounded-full bg-surface-container-high text-secondary flex items-center justify-center">
                            <span class="material-symbols-outlined material-symbols-filled">military_tech</span>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-secondary">Eternidade • 2026</span>
                        <h3 class="text-sm font-bold text-on-surface">Grau de Grande Mestre dos Arqueiros</h3>
                        <p class="text-xs text-on-surface-variant">Consagração solene da comunidade FansRangers pelo impacto moral em milhões de leitores.</p>
                    </div>
                </div>

                <!-- Placa Final: O Juramento Eterno -->
                <div class="rounded-xl bg-surface-container-low border border-outline-variant/25 p-6 sm:p-8 flex flex-col md:flex-row items-center justify-between gap-6 shadow-2xl">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-xl bg-primary text-on-primary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-2xl">shield</span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-primary">O Juramento Eterno</span>
                            <h3 class="font-serif text-xl sm:text-2xl font-bold text-on-surface mt-0.5">Enquanto houver uma floresta e um arco, John Flanagan viverá.</h3>
                            <p class="text-xs text-on-surface-variant mt-0.5">Portal FansRangers Brasil • Mantendo viva a chama de Araluen.</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-3 shrink-0">
                        <RouterLink to="/personagens" class="px-4 py-2.5 rounded-lg bg-surface-container-high text-on-surface hover:bg-surface-bright text-xs font-bold transition-colors">
                            Explorar Personagens &amp; Linhagens
                        </RouterLink>
                        <RouterLink to="/forum" class="px-4 py-2.5 rounded-lg bg-secondary text-on-secondary hover:bg-secondary-fixed text-xs font-bold transition-colors">
                            Ir ao Fórum dos 50 Feudos
                        </RouterLink>
                    </div>
                </div>
            </section>
        </div>

        <!-- Tribute Modal -->
        <div v-if="modalOpen" class="fixed inset-0 z-50 bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
            <form @submit.prevent="submitTribute" class="bg-surface-container border border-outline-variant/30 max-w-lg w-full p-6 rounded-2xl shadow-2xl flex flex-col gap-4">
                <div class="flex items-center justify-between">
                    <h3 class="font-serif text-xl font-bold text-primary">Livro de Ouro Memorial</h3>
                    <button type="button" @click="modalOpen = false" class="text-on-surface-variant hover:text-on-surface">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>
                <input v-model="form.author_name" required placeholder="Seu nome ou título no feudo" class="w-full rounded-xl bg-surface-container-lowest border border-outline-variant/30 px-3.5 py-2.5 text-sm text-on-surface" />
                <input v-model="form.location" required placeholder="Cidade / País (ex: São Paulo, Brasil)" class="w-full rounded-xl bg-surface-container-lowest border border-outline-variant/30 px-3.5 py-2.5 text-sm text-on-surface" />
                <textarea v-model="form.message" required rows="4" placeholder="Escreva como as histórias de John Flanagan marcaram sua vida..." class="w-full rounded-xl bg-surface-container-lowest border border-outline-variant/30 px-3.5 py-2.5 text-sm text-on-surface"></textarea>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="modalOpen = false" class="px-4 py-2 rounded-xl bg-surface-container-high text-xs font-semibold text-on-surface">Cancelar</button>
                    <button type="submit" :disabled="form.processing" class="px-5 py-2 rounded-xl bg-primary text-on-primary text-xs font-bold">Selo Real • Enviar</button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
