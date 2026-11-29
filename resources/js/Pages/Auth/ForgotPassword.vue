<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const form = useForm({
    email: '',
});

const submit = () => {
    form.post('/esqueci-senha');
};
</script>

<template>
    <Head title="Recuperar Palavra de Passe" />
    <AppLayout>
        <div class="max-w-lg mx-auto px-4 py-12">
            <div class="rounded-2xl bg-surface-container border border-outline-variant/25 p-8 shadow-2xl flex flex-col gap-6">
                <div class="text-center flex flex-col items-center gap-2">
                    <div class="w-14 h-14 rounded-full bg-secondary-container text-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-3xl">mail_lock</span>
                    </div>
                    <h1 class="font-serif text-3xl font-bold text-primary">Recuperar Palavra de Passe</h1>
                    <p class="text-xs text-on-surface-variant leading-relaxed">
                        Informe o e-mail cadastrado na sua conta. Enviaremos um link seguro de recuperação pelo remetente
                        <strong class="text-on-surface">comercial@coutotech.com.br</strong> (válido por 60 minutos).
                    </p>
                </div>

                <form @submit.prevent="submit" class="flex flex-col gap-4">
                    <div class="flex flex-col gap-1">
                        <label class="text-xs font-semibold text-on-surface">E-mail Cadastrado</label>
                        <input
                            v-model="form.email"
                            type="email"
                            required
                            placeholder="seu-email@dominio.com"
                            class="w-full rounded-xl bg-surface-container-lowest border border-outline-variant/30 px-3.5 py-2.5 text-sm text-on-surface focus:ring-1 focus:ring-primary"
                        />
                        <span v-if="form.errors.email" class="text-xs text-error">{{ form.errors.email }}</span>
                    </div>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full py-3 rounded-xl bg-primary text-on-primary text-sm font-bold hover:bg-primary-fixed-dim shadow-[0_0_14px_rgba(197,160,89,0.25)] transition-all disabled:opacity-60"
                    >
                        Enviar Link de Recuperação
                    </button>
                </form>

                <p class="text-center text-xs text-on-surface-variant">
                    Lembrou sua senha?
                    <Link href="/forum" class="text-primary font-semibold hover:underline ml-1">Voltar para a Cabana</Link>
                </p>
            </div>
        </div>
    </AppLayout>
</template>
