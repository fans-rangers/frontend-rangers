<script setup>
import { useRouter } from 'vue-router';
import { useForm } from '@/composables/useForm';
import { useAuthStore } from '@/stores/auth';
import AppLayout from '@/Layouts/AppLayout.vue';

const router = useRouter();
const auth = useAuthStore();

const form = useForm({
    name: '',
    username: '',
    email: '',
    fief: 'Feudo de Redmont',
    password: '',
    password_confirmation: '',
});

const fiefs = [
    'Feudo de Redmont',
    'Feudo de Norgate',
    'Feudo de Seacliff',
    'Feudo de Caraway',
    'Castelo de Araluen',
    'Fronteira com Celtica',
    'Baía de Hallasholm (Skandia)',
];

const submit = () => {
    form.post('/register', {
        onSuccess: (data) => {
            auth.setSession(data.token, data.user);
            router.push({ name: 'forum.index' });
        },
    });
};
</script>

<template>
    <AppLayout>
        <div class="max-w-lg mx-auto px-4 py-12">
            <div class="rounded-2xl bg-surface-container border border-outline-variant/25 p-8 shadow-2xl flex flex-col gap-6">
                <div class="text-center flex flex-col items-center gap-2">
                    <div class="w-14 h-14 rounded-full bg-secondary-container text-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-3xl">how_to_reg</span>
                    </div>
                    <h1 class="font-serif text-3xl font-bold text-primary">Alistamento no Dia da Escolha</h1>
                    <p class="text-xs text-on-surface-variant">
                        Receba sua Folha de Bronze de Aprendiz para abrir tópicos, responder no fórum e salvar seu progresso de leitura.
                    </p>
                </div>

                <form @submit.prevent="submit" class="flex flex-col gap-4">
                    <div class="flex flex-col gap-1">
                        <label class="text-xs font-semibold text-on-surface">Nome de Exibição no Fórum</label>
                        <input v-model="form.name" required placeholder="Ex: Will Treaty" class="w-full rounded-xl bg-surface-container-lowest border border-outline-variant/30 px-3.5 py-2.5 text-sm text-on-surface" />
                        <span v-if="form.errors.name" class="text-xs text-error">{{ form.errors.name }}</span>
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="text-xs font-semibold text-on-surface">Login de Acesso (criptografado no banco)</label>
                        <input v-model="form.username" required placeholder="Ex: will.redmont" class="w-full rounded-xl bg-surface-container-lowest border border-outline-variant/30 px-3.5 py-2.5 text-sm text-on-surface" />
                        <span v-if="form.errors.username" class="text-xs text-error">{{ form.errors.username }}</span>
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="text-xs font-semibold text-on-surface">E-mail para Recuperação (criptografado no banco)</label>
                        <input v-model="form.email" type="email" required placeholder="voce@araluen.org" class="w-full rounded-xl bg-surface-container-lowest border border-outline-variant/30 px-3.5 py-2.5 text-sm text-on-surface" />
                        <span v-if="form.errors.email" class="text-xs text-error">{{ form.errors.email }}</span>
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="text-xs font-semibold text-on-surface">Seu Feudo de Origem</label>
                        <select v-model="form.fief" class="w-full rounded-xl bg-surface-container-lowest border border-outline-variant/30 px-3.5 py-2.5 text-sm text-on-surface">
                            <option v-for="f in fiefs" :key="f" :value="f">{{ f }}</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="flex flex-col gap-1">
                            <label class="text-xs font-semibold text-on-surface">Palavra de Passe</label>
                            <input v-model="form.password" type="password" required class="w-full rounded-xl bg-surface-container-lowest border border-outline-variant/30 px-3.5 py-2.5 text-sm text-on-surface" />
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="text-xs font-semibold text-on-surface">Confirmar Senha</label>
                            <input v-model="form.password_confirmation" type="password" required class="w-full rounded-xl bg-surface-container-lowest border border-outline-variant/30 px-3.5 py-2.5 text-sm text-on-surface" />
                        </div>
                    </div>
                    <span v-if="form.errors.password" class="text-xs text-error">{{ form.errors.password }}</span>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full py-3 rounded-xl bg-primary text-on-primary text-sm font-bold hover:bg-primary-fixed-dim shadow-[0_0_14px_rgba(212,175,55,0.25)] transition-all mt-2"
                    >
                        Receber Capa Camuflada e Entrar
                    </button>
                </form>

                <p class="text-center text-xs text-on-surface-variant">
                    Já tem conta? <RouterLink to="/forum" class="text-primary font-semibold hover:underline">Entrar pela Cabana</RouterLink>
                </p>
            </div>
        </div>
    </AppLayout>
</template>
