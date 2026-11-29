<script setup>
import { useRouter } from 'vue-router';
import { useForm } from '@/composables/useForm';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    token: String,
    email: String,
});

const router = useRouter();

const form = useForm({
    token: props.token,
    email: props.email || '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post('/reset-password', {
        onSuccess: () => router.push({ name: 'forum.index' }),
    });
};
</script>

<template>
    <AppLayout>
        <div class="max-w-lg mx-auto px-4 py-12">
            <div class="rounded-2xl bg-surface-container border border-outline-variant/25 p-8 shadow-2xl flex flex-col gap-6">
                <div class="text-center flex flex-col items-center gap-2">
                    <div class="w-14 h-14 rounded-full bg-secondary-container text-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-3xl">key</span>
                    </div>
                    <h1 class="font-serif text-3xl font-bold text-primary">Nova Palavra de Passe</h1>
                    <p class="text-xs text-on-surface-variant">
                        Defina sua nova senha abaixo. Ela será protegida com hash criptográfico irreversível.
                    </p>
                </div>

                <form @submit.prevent="submit" class="flex flex-col gap-4">
                    <div class="flex flex-col gap-1">
                        <label class="text-xs font-semibold text-on-surface">E-mail da Conta</label>
                        <input
                            v-model="form.email"
                            type="email"
                            required
                            class="w-full rounded-xl bg-surface-container-lowest border border-outline-variant/30 px-3.5 py-2.5 text-sm text-on-surface"
                        />
                        <span v-if="form.errors.email" class="text-xs text-error">{{ form.errors.email }}</span>
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="text-xs font-semibold text-on-surface">Nova Senha</label>
                        <input
                            v-model="form.password"
                            type="password"
                            required
                            minlength="6"
                            placeholder="Mínimo 6 caracteres"
                            class="w-full rounded-xl bg-surface-container-lowest border border-outline-variant/30 px-3.5 py-2.5 text-sm text-on-surface"
                        />
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="text-xs font-semibold text-on-surface">Confirmar Nova Senha</label>
                        <input
                            v-model="form.password_confirmation"
                            type="password"
                            required
                            minlength="6"
                            class="w-full rounded-xl bg-surface-container-lowest border border-outline-variant/30 px-3.5 py-2.5 text-sm text-on-surface"
                        />
                        <span v-if="form.errors.password" class="text-xs text-error">{{ form.errors.password }}</span>
                    </div>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full py-3 rounded-xl bg-primary text-on-primary text-sm font-bold hover:bg-primary-fixed-dim transition-all disabled:opacity-60"
                    >
                        Salvar Nova Senha
                    </button>
                </form>
            </div>
        </div>
    </AppLayout>
</template>
