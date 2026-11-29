<script setup>
import { useForm } from '@/composables/useForm';
import { useAuthStore } from '@/stores/auth';
import { reloadPage } from '@/composables/pageData';
import RankBadge from '@/Components/RankBadge.vue';

const auth = useAuthStore();
const { user } = auth;

const form = useForm({
    login: '',
    password: '',
    remember: true,
});

const submit = () => {
    form.post('/login', {
        onSuccess: async (data) => {
            auth.setSession(data.token, data.user);
            form.reset('password');
            await reloadPage();
        },
    });
};
</script>

<template>
    <div class="p-6 rounded-2xl bg-surface-container border border-outline-variant/20 shadow-xl">
        <template v-if="user">
            <div class="flex items-center justify-between mb-4">
                <span class="text-[11px] uppercase tracking-widest font-bold text-primary">Em Patrulha Ativa</span>
                <RankBadge :rank="user.rank" />
            </div>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-12 h-12 rounded-full bg-secondary-container text-primary font-serif font-bold text-xl flex items-center justify-center ring-1 ring-primary/40">
                    {{ user.name.charAt(0).toUpperCase() }}
                </div>
                <div class="min-w-0">
                    <h3 class="font-serif text-lg font-bold text-on-surface truncate">{{ user.name }}</h3>
                    <p class="text-xs text-on-surface-variant">{{ user.fief }}</p>
                </div>
            </div>
            <div class="flex flex-col gap-2">
                <RouterLink
                    to="/forum/novo"
                    class="w-full py-2.5 rounded-xl bg-primary text-on-primary font-bold text-xs flex items-center justify-center gap-2 hover:bg-primary-fixed-dim transition-colors"
                >
                    <span class="material-symbols-outlined text-base">edit_note</span>
                    <span>Redigir Novo Despacho</span>
                </RouterLink>
                <RouterLink
                    to="/forum?aba=estante"
                    class="w-full py-2 rounded-xl bg-surface-container-high text-on-surface hover:text-primary text-xs font-semibold flex items-center justify-center gap-2 transition-colors"
                >
                    <span class="material-symbols-outlined text-base">auto_stories</span>
                    <span>Minha Estante de Livros</span>
                </RouterLink>
            </div>
        </template>

        <template v-else>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-lg bg-secondary-container text-primary flex items-center justify-center shadow-sm">
                    <span class="material-symbols-outlined text-xl">cabin</span>
                </div>
                <div class="flex flex-col">
                    <h3 class="font-serif text-lg font-bold text-primary">Cabana de Acesso</h3>
                    <span class="text-[11px] text-outline">Identifique-se com a Senha da Patrulha</span>
                </div>
            </div>

            <form @submit.prevent="submit" class="flex flex-col gap-3.5">
                <div class="flex flex-col gap-1">
                    <label class="text-xs font-semibold text-on-surface">Login ou E-mail</label>
                    <input
                        v-model="form.login"
                        type="text"
                        required
                        placeholder="will ou will@redmont.org"
                        class="w-full px-3 py-2 rounded-lg bg-surface-container-lowest border border-outline-variant/30 text-on-surface placeholder:text-outline/60 text-sm focus:outline-none focus:ring-1 focus:ring-primary"
                    />
                    <span v-if="form.errors.login" class="text-xs text-error">{{ form.errors.login }}</span>
                </div>

                <div class="flex flex-col gap-1">
                    <div class="flex items-center justify-between">
                        <label class="text-xs font-semibold text-on-surface">Palavra de Passe</label>
                        <RouterLink to="/esqueci-senha" class="text-[11px] text-primary hover:underline font-semibold">
                            Esqueceu a senha?
                        </RouterLink>
                    </div>
                    <input
                        v-model="form.password"
                        type="password"
                        required
                        placeholder="••••••••••••"
                        class="w-full px-3 py-2 rounded-lg bg-surface-container-lowest border border-outline-variant/30 text-on-surface placeholder:text-outline/60 text-sm focus:outline-none focus:ring-1 focus:ring-primary"
                    />
                </div>

                <label class="flex items-center gap-2 cursor-pointer select-none">
                    <input v-model="form.remember" type="checkbox" class="rounded bg-surface border-outline-variant text-primary focus:ring-primary" />
                    <span class="text-xs text-on-surface-variant">Manter capa estendida (lembrar-me)</span>
                </label>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full py-2.5 rounded-xl bg-primary text-on-primary text-sm font-bold hover:bg-primary-fixed-dim shadow-[0_0_12px_rgba(212,175,55,0.25)] transition-all flex items-center justify-center gap-2 disabled:opacity-60"
                >
                    <span class="material-symbols-outlined text-lg">shield</span>
                    <span>Reunir-se ao Conselho</span>
                </button>
            </form>

            <div class="mt-4 pt-4 border-t border-outline-variant/20 text-center">
                <p class="text-xs text-on-surface-variant">
                    Ainda não é aprendiz?
                    <RouterLink to="/alistamento" class="text-primary font-semibold hover:underline ml-1">
                        Aliste-se no Dia da Escolha
                    </RouterLink>
                </p>
            </div>
        </template>
    </div>
</template>
