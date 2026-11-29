<script setup>
import { ref } from 'vue';
import { useForm } from '@/composables/useForm';
import { useAuthStore } from '@/stores/auth';
import { reloadPage, sendAction } from '@/composables/pageData';
import AppLayout from '@/Layouts/AppLayout.vue';
import RankBadge from '@/Components/RankBadge.vue';

const props = defineProps({
    topic: Object,
    hasLiked: Boolean,
});

const { user } = useAuthStore();
const spoilerRevealed = ref(!props.topic.has_spoiler);

const replyForm = useForm({
    body: '',
});

const submitReply = () => {
    replyForm.post(`/forum/topics/${props.topic.slug}/replies`, {
        onSuccess: async () => {
            replyForm.reset('body');
            await reloadPage();
        },
    });
};

const toggleLike = () => {
    sendAction(`/forum/topics/${props.topic.slug}/like`, {}, { reload: true });
};
</script>

<template>
    <AppLayout>
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col gap-8">
            <RouterLink to="/forum" class="inline-flex items-center gap-1.5 text-sm font-semibold text-secondary hover:text-primary transition-colors self-start">
                <span class="material-symbols-outlined text-lg">arrow_back</span>
                <span>Voltar para a Távola dos Arqueiros</span>
            </RouterLink>

            <!-- Topic Card -->
            <article class="rounded-2xl bg-surface-container border border-outline-variant/25 p-6 sm:p-8 shadow-xl flex flex-col gap-6">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2.5 py-1 rounded bg-secondary-container text-secondary text-xs font-semibold">
                        {{ topic.category?.name }}
                    </span>
                    <span class="px-2.5 py-1 rounded bg-surface-container-highest text-on-surface-variant text-xs">
                        {{ topic.fief_origin }}
                    </span>
                    <span v-if="topic.book_ref" class="px-2.5 py-1 rounded bg-primary/15 text-primary text-xs font-semibold">
                        {{ topic.book_ref }}
                    </span>
                    <span v-if="topic.has_spoiler" class="px-2.5 py-1 rounded bg-error-container text-error text-xs font-bold uppercase">
                        Spoiler Crítico
                    </span>
                </div>

                <h1 class="font-serif text-3xl sm:text-4xl font-bold text-on-surface leading-tight">
                    {{ topic.title }}
                </h1>

                <div class="flex flex-wrap items-center justify-between gap-4 pb-5 border-b border-outline-variant/20">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-full bg-secondary-container text-primary font-serif font-bold text-lg flex items-center justify-center">
                            {{ topic.author?.name?.charAt(0).toUpperCase() }}
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-bold text-on-surface">{{ topic.author?.name }}</span>
                                <RankBadge :rank="topic.author?.rank" />
                            </div>
                            <span class="text-xs text-outline">{{ topic.author?.fief }}</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 text-xs text-on-surface-variant">
                        <span class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-base">visibility</span>
                            {{ topic.views_count }} leituras
                        </span>
                        <button
                            v-if="user"
                            @click="toggleLike"
                            :class="[
                                'px-3.5 py-1.5 rounded-xl text-xs font-bold inline-flex items-center gap-1.5 transition-all',
                                hasLiked
                                    ? 'bg-primary text-on-primary'
                                    : 'bg-surface-container-high text-primary hover:bg-surface-bright'
                            ]"
                        >
                            <span class="material-symbols-outlined text-base material-symbols-filled">favorite</span>
                            <span>{{ topic.likes_count }} Apoios</span>
                        </button>
                        <span v-else class="flex items-center gap-1 text-primary font-semibold">
                            <span class="material-symbols-outlined text-base material-symbols-filled">favorite</span>
                            {{ topic.likes_count }} apoios
                        </span>
                    </div>
                </div>

                <!-- Spoiler Guard -->
                <div v-if="!spoilerRevealed" class="p-8 rounded-xl bg-surface-container-low border border-error/30 text-center flex flex-col items-center gap-3">
                    <span class="material-symbols-outlined text-4xl text-error">warning</span>
                    <p class="text-sm text-on-surface font-semibold">Este despacho contém spoilers críticos da saga.</p>
                    <button
                        @click="spoilerRevealed = true"
                        class="px-4 py-2 rounded-xl bg-primary text-on-primary text-xs font-bold hover:bg-primary-fixed-dim"
                    >
                        Revelar Conteúdo do Pergaminho
                    </button>
                </div>

                <div v-else class="text-sm sm:text-base text-on-surface leading-relaxed whitespace-pre-line">
                    {{ topic.body }}
                </div>
            </article>

            <!-- Replies -->
            <section class="flex flex-col gap-4">
                <h2 class="font-serif text-2xl font-bold text-on-surface flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">chat_bubble</span>
                    Flechas de Resposta ({{ topic.replies?.length ?? 0 }})
                </h2>

                <div
                    v-for="reply in topic.replies"
                    :key="reply.id"
                    class="p-5 rounded-xl bg-surface-container-low border border-outline-variant/20 flex flex-col gap-3"
                >
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full bg-surface-container-highest text-primary font-bold text-xs flex items-center justify-center">
                                {{ reply.author?.name?.charAt(0).toUpperCase() }}
                            </div>
                            <span class="text-sm font-semibold text-on-surface">{{ reply.author?.name }}</span>
                            <RankBadge :rank="reply.author?.rank" />
                        </div>
                        <span class="text-[11px] text-outline">{{ reply.author?.fief }}</span>
                    </div>
                    <p class="text-sm text-on-surface-variant whitespace-pre-line leading-relaxed">{{ reply.body }}</p>
                </div>

                <!-- Reply Form -->
                <div v-if="user" class="p-6 rounded-2xl bg-surface-container border border-outline-variant/25 mt-2">
                    <h3 class="font-serif text-lg font-bold text-primary mb-3">Disparar Resposta na Távola</h3>
                    <form @submit.prevent="submitReply" class="flex flex-col gap-3">
                        <textarea
                            v-model="replyForm.body"
                            rows="4"
                            required
                            placeholder="Escreva sua resposta aos irmãos de capa..."
                            class="w-full rounded-xl bg-surface-container-lowest border border-outline-variant/30 text-on-surface placeholder:text-outline/60 p-3.5 text-sm focus:ring-1 focus:ring-primary"
                        ></textarea>
                        <span v-if="replyForm.errors.body" class="text-xs text-error">{{ replyForm.errors.body }}</span>
                        <div class="flex justify-end">
                            <button
                                type="submit"
                                :disabled="replyForm.processing"
                                class="px-5 py-2.5 rounded-xl bg-primary text-on-primary text-sm font-bold hover:bg-primary-fixed-dim inline-flex items-center gap-2 disabled:opacity-60"
                            >
                                <span class="material-symbols-outlined text-base">send</span>
                                <span>Enviar Resposta</span>
                            </button>
                        </div>
                    </form>
                </div>
                <div v-else class="p-6 rounded-2xl bg-surface-container border border-outline-variant/20 text-center">
                    <p class="text-sm text-on-surface-variant mb-3">Entre na Cabana ou aliste-se para responder a este tópico.</p>
                    <div class="flex items-center justify-center gap-3">
                        <RouterLink to="/forum" class="px-4 py-2 rounded-xl bg-primary text-on-primary text-xs font-bold">Ir para Login</RouterLink>
                        <RouterLink to="/alistamento" class="px-4 py-2 rounded-xl bg-surface-container-high text-secondary text-xs font-bold">Alistar-se</RouterLink>
                    </div>
                </div>
            </section>
        </div>
    </AppLayout>
</template>
