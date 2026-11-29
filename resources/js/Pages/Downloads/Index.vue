<script setup>
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({
    resources: { type: Array, default: () => [] },
});

const fallbackCovers = {
    'cartografia-50-feudos-4k': 'https://lh3.googleusercontent.com/aida-public/AB6AXuCbzRD5vIaoj7J66vWiq_ImGusTJy-r9ImayAKAhBX_6AicWoMKWUNt6W0ZSW9-FAHUebwwW7OjzJSzEIHZm6DVJjOPaU3KBFy-GQqxgf5iE7WQ0xth_WaPGBFeLnSA-p9hcZhK9WdNe8m6CVtrjIyVZ1-Sg80CoGfvbYJlwS4P0JtuRIRTKjXUJdfYNvZDRjjhvMkaEBrPbqWLxlT1jHuBY2t_TbeyM6AXvnetbSc',
    'sistema-rpg-d20-rangers': 'https://lh3.googleusercontent.com/aida-public/AB6AXuBAEeI1Dn75E0dDFjlT4cgZ7WOE-MwROQoLUkCc9kyHLuqai3C9r01nBfm5Ftow4sgjlXn1NXxelCkw6yvRlFs3uA6VmW3_tSInIHMGewqUafMjPsLPgF8I4r0TvWjFj6k3AUf6XuAhy_2f-KL-5mF_MacBTEsx_VaWHraZT8Ulq7-QpPc7yW-mwsys9r2LYDo8-y0kr1otzPpBWpR90uf-zfJimJZ7iybgyvy1ezw',
    'wallpapers-ultrawide-4k': 'https://lh3.googleusercontent.com/aida-public/AB6AXuBaiWcUZQjyqWQHuxajaiXVOjXkFeC1OvbT1W9d8CiDj4ebUpWHQwDZqEt3We-OsKTZPhP94T_h8j6JXEqQMBeXoiehCdqvmYjKOUCzDxXml9Vlv4vpPIquY8QKv3V0pAXJcRkRYqLFRCIOuZfiC3IlE_r0CgHtKYZ8l9Wjldm8mwURWQBXUFcgQCKWpaEORWG2gCiIcNSQiueQ7KU2r2LoR29EyGPBrZIBiN1F1BY',
    'guia-sonoro-pronuncia': 'https://lh3.googleusercontent.com/aida-public/AB6AXuDgee2un5ib2TlSlLkZ3dSW-Xj0y4CAYKFaQpKu8ehDFqOC1BbnqhAMBW28lXcNd5fefcc0jc6yRlDDXFZ8crmTvH_qHJiCM78oaVNqJgm5iVtAAtyvg0eN_w6uqqWuBOYtoXwU0S5zVRRwq33KZ_nybjFjFAa8zVnZD6ZGpgqHLq7TA4Qi89PnwryY3ONdMtU-bhxGR6ToCZvu3tM6wjxwDFAI0MSDd_LvGff3jA8',
};

const triggerDownload = (slug) => {
    router.post(`/downloads/${slug}/registrar`, {}, { preserveScroll: true });
};
</script>

<template>
    <Head title="Arsenal Digital de Downloads" />
    <AppLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col gap-10">
            <section class="rounded-2xl bg-surface-container-low border border-outline-variant/20 p-8 sm:p-10 shadow-xl">
                <span class="text-xs font-bold uppercase tracking-widest text-primary">Acervo Livre da Ordem</span>
                <h1 class="font-serif text-4xl font-bold text-on-surface mt-1">Arsenal Digital de Downloads</h1>
                <p class="text-sm text-on-surface-variant mt-2 max-w-2xl">
                    Mapas em alta resolução dos 50 Feudos, sistema d20 para mesas de RPG, wallpapers Ultra-Wide e guia sonoro de pronúncia compilados pela comunidade.
                </p>
            </section>

            <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <article
                    v-for="res in resources"
                    :key="res.id"
                    class="rounded-2xl bg-surface-container border border-outline-variant/20 p-6 shadow-md flex flex-col justify-between gap-5 hover:border-primary/40 transition-all"
                >
                    <div class="flex flex-col gap-3">
                        <div class="w-full h-40 rounded-xl overflow-hidden relative bg-surface-container-highest">
                            <img :src="res.cover_url || fallbackCovers[res.slug]" :alt="res.title" class="w-full h-full object-cover" />
                            <span class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded bg-surface-container-lowest/85 backdrop-blur-sm text-primary text-[11px] font-bold">{{ res.badge_label }}</span>
                        </div>
                        <span class="text-[11px] text-outline font-semibold">{{ res.format_meta }} • {{ res.file_size }}</span>
                        <h2 class="font-serif text-xl font-bold text-on-surface">{{ res.title }}</h2>
                        <p class="text-xs text-on-surface-variant leading-relaxed">{{ res.description }}</p>
                    </div>

                    <div class="flex flex-col gap-2 pt-3 border-t border-outline-variant/20">
                        <span class="text-[11px] text-secondary font-semibold">{{ res.downloads_count.toLocaleString('pt-BR') }} downloads realizados</span>
                        <button
                            @click="triggerDownload(res.slug)"
                            class="w-full py-2.5 rounded-xl bg-surface-container-highest hover:bg-primary text-on-surface hover:text-on-primary text-xs font-bold inline-flex items-center justify-center gap-2 transition-colors"
                        >
                            <span class="material-symbols-outlined text-base">download</span>
                            <span>Baixar Recurso ({{ res.file_size }})</span>
                        </button>
                    </div>
                </article>
            </section>
        </div>
    </AppLayout>
</template>
