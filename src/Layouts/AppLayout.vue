<script setup>
import { onMounted, onUnmounted, ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';
import { reloadPage } from '@/composables/pageData';

const route = useRoute();
const router = useRouter();
const auth = useAuthStore();
const { user, flashSuccess, flashError } = auth;

const mobileMenuOpen = ref(false);

// Fecha o menu ao trocar de página (inclusive pelo botão voltar) e com a tecla Esc.
watch(() => route.fullPath, () => {
    mobileMenuOpen.value = false;
});
const closeOnEscape = (event) => {
    if (event.key === 'Escape') mobileMenuOpen.value = false;
};
onMounted(() => window.addEventListener('keydown', closeOnEscape));
onUnmounted(() => window.removeEventListener('keydown', closeOnEscape));

const navItems = [
    { label: 'Início', href: '/', match: '/' },
    { label: 'O Autor', href: '/autor', match: '/autor' },
    { label: 'Personagens & Linhagens', href: '/personagens', match: '/personagens' },
    { label: 'Livros', href: '/livros', match: '/livros' },
    { label: 'Fórum da Comunidade', href: '/forum', match: '/forum' },
];

// No menu do celular entra também Downloads, que no desktop fica só no rodapé.
const mobileNavItems = [...navItems, { label: 'Downloads', href: '/downloads', match: '/downloads' }];

const isActive = (match) => {
    const url = route.path;
    if (match === '/') return url === '/';
    return url.startsWith(match);
};

const logout = async () => {
    mobileMenuOpen.value = false;
    await auth.logout();
    if (route.meta.requiresAuth) {
        router.push({ name: 'forum.index' });
    } else {
        await reloadPage();
    }
};
</script>

<template>
    <div class="min-h-screen flex flex-col bg-surface text-on-surface font-sans antialiased">
        <!-- Fixed Header (Clean flat dark surface + 1px border) -->
        <header class="fixed top-0 left-0 w-full z-50 bg-surface border-b border-outline-variant/25">
            <!-- Faixa Memorial Superior -->
            <aside class="w-full bg-surface-container-lowest border-b border-outline-variant/15 px-4 sm:px-10 flex items-center justify-center py-1.5">
                <p class="text-[10px] font-bold text-primary tracking-[0.12em] uppercase text-center">
                    Em memória de John Flanagan (1944 – 2026)<span class="hidden md:inline"> • A lenda dos Arqueiros ecoa nas florestas de Araluen</span>
                </p>
            </aside>

            <!-- Barra Principal -->
            <div class="h-20 w-full px-4 sm:px-10 flex items-center justify-between gap-2 sm:gap-4">
                <!-- Logo & Título -->
                <RouterLink to="/" class="flex items-center gap-2 sm:gap-3 min-w-0 sm:shrink-0 sm:min-w-[260px]">
                    <div class="w-16 sm:w-24 h-12 shrink-0 flex items-center justify-center">
                        <img
                            alt="Ranger's Apprentice Logo"
                            width="96"
                            height="48"
                            loading="eager"
                            decoding="sync"
                            class="max-h-12 w-auto object-contain"
                            src="/images/rangers-logo.png"
                        />
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="font-serif text-lg sm:text-[22px] font-semibold text-primary leading-none whitespace-nowrap">FansRangers</span>
                        <span class="hidden min-[380px]:block text-[10px] font-bold text-on-surface-variant tracking-wider uppercase mt-1 whitespace-nowrap">Ordem dos Arqueiros</span>
                    </div>
                </RouterLink>

                <!-- Navegação Central -->
                <nav class="hidden xl:flex items-center gap-1 shrink-0">
                    <RouterLink
                        v-for="item in navItems"
                        :key="item.href"
                        :to="item.href"
                        :class="[
                            'text-sm font-semibold px-4 py-2 rounded whitespace-nowrap transition-colors duration-200',
                            isActive(item.match)
                                ? 'bg-secondary-container text-secondary shadow-[0_1px_8px_rgba(0,0,0,0.08)]'
                                : 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface'
                        ]"
                    >
                        {{ item.label }}
                    </RouterLink>
                </nav>

                <!-- CTA Dourado + Pill de Perfil -->
                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    <RouterLink
                        to="/forum"
                        class="hidden sm:inline-flex items-center justify-center text-xs px-4 py-2 bg-primary text-on-primary rounded font-bold hover:bg-primary-fixed-dim transition-colors shadow-[0_1px_8px_rgba(0,0,0,0.12)]"
                    >
                        Acessar Fórum
                    </RouterLink>

                    <template v-if="user">
                        <div class="hidden sm:flex items-center gap-2 pl-1.5 bg-surface-container-low/80 py-1 pr-3 rounded-full shadow-[0_1px_8px_rgba(0,0,0,0.12)]">
                            <RouterLink to="/forum?aba=estante" class="flex items-center gap-2 hover:opacity-90 transition-opacity" title="Abrir Minha Estante de Livros">
                                <div class="w-8 h-8 rounded-full bg-secondary-container text-primary font-serif font-bold text-sm flex items-center justify-center">
                                    {{ user.name.charAt(0).toUpperCase() }}
                                </div>
                                <div class="hidden md:flex flex-col text-left leading-tight">
                                    <span class="text-[11px] font-bold text-on-surface">{{ user.name }}</span>
                                    <span class="text-[10px] font-semibold text-secondary">{{ user.rank_label }} • Estante</span>
                                </div>
                            </RouterLink>
                            <button
                                @click="logout"
                                title="Sair"
                                class="ml-1 text-on-surface-variant hover:text-error transition-colors"
                            >
                                <span class="material-symbols-outlined text-base">logout</span>
                            </button>
                        </div>
                    </template>
                    <template v-else>
                        <RouterLink
                            to="/alistamento"
                            class="hidden sm:flex items-center gap-2 pl-1.5 bg-surface-container-low/80 py-1 pr-4 rounded-full hover:bg-surface-container-high transition-colors shadow-[0_1px_8px_rgba(0,0,0,0.12)]"
                        >
                            <img
                                alt="Will Treaty"
                                class="w-8 h-8 rounded-full object-cover"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuD9V30di63sZVu43PiE3UVOth42uuYAQUdfi1LYG0ZHBqCrjim6rqiJJWAqY5HkPtXhURIMLXC9ZgYBN1bJAt6NX2aMQnqNLWMiRHgwKK1dJ9Hj9ZSUyzQuRcO2sObetXk236C-geDRG6ZCYfoZJjTEGPMvOov8YTkYd7k9_8lrTFoJEPmC5CvRDcdJmhwFSNXSKEE7fo6yDZLEYfEXH8B6fKtpAhqgjXl3r-nU4wgZ"
                            />
                            <div class="hidden md:flex flex-col text-left leading-tight">
                                <span class="text-[11px] font-bold text-on-surface">Alistar-se / Entrar</span>
                                <span class="text-[10px] font-semibold text-secondary">Receber Folha de Bronze</span>
                            </div>
                        </RouterLink>
                    </template>

                    <button
                        type="button"
                        @click="mobileMenuOpen = !mobileMenuOpen"
                        class="xl:hidden w-11 h-11 shrink-0 flex items-center justify-center rounded bg-surface-container text-on-surface"
                        :aria-label="mobileMenuOpen ? 'Fechar menu' : 'Abrir menu'"
                        :aria-expanded="mobileMenuOpen"
                        aria-controls="menu-mobile"
                    >
                        <span class="material-symbols-outlined">{{ mobileMenuOpen ? 'close' : 'menu' }}</span>
                    </button>
                </div>
            </div>

            <!-- Menu Mobile -->
            <nav
                v-if="mobileMenuOpen"
                id="menu-mobile"
                class="xl:hidden bg-surface-container-low border-t border-outline-variant/20 px-4 sm:px-10 py-4 flex flex-col gap-1 max-h-[calc(100vh-7rem)] overflow-y-auto shadow-2xl"
            >
                <RouterLink
                    v-for="item in mobileNavItems"
                    :key="item.href"
                    :to="item.href"
                    :class="[
                        'px-3 py-3 rounded text-sm font-semibold',
                        isActive(item.match) ? 'bg-secondary-container text-secondary' : 'text-on-surface-variant hover:bg-surface-container-high'
                    ]"
                >
                    {{ item.label }}
                </RouterLink>

                <div class="mt-2 pt-3 border-t border-outline-variant/20 flex flex-col gap-2">
                    <template v-if="user">
                        <RouterLink to="/forum?aba=estante" class="flex items-center gap-3 px-3 py-2 rounded hover:bg-surface-container-high">
                            <div class="w-9 h-9 shrink-0 rounded-full bg-secondary-container text-primary font-serif font-bold flex items-center justify-center">
                                {{ user.name.charAt(0).toUpperCase() }}
                            </div>
                            <div class="flex flex-col leading-tight min-w-0">
                                <span class="text-sm font-bold text-on-surface truncate">{{ user.name }}</span>
                                <span class="text-[11px] font-semibold text-secondary">{{ user.rank_label }} • Minha Estante</span>
                            </div>
                        </RouterLink>
                        <RouterLink to="/forum/novo" class="px-3 py-3 rounded bg-primary text-on-primary text-sm font-bold text-center">
                            Criar novo tópico
                        </RouterLink>
                        <button type="button" @click="logout" class="px-3 py-3 rounded text-sm font-semibold text-on-surface-variant hover:text-error hover:bg-surface-container-high flex items-center gap-2">
                            <span class="material-symbols-outlined text-base">logout</span>
                            Sair
                        </button>
                    </template>
                    <template v-else>
                        <RouterLink to="/forum" class="px-3 py-3 rounded bg-primary text-on-primary text-sm font-bold text-center">
                            Entrar
                        </RouterLink>
                        <RouterLink to="/alistamento" class="px-3 py-3 rounded bg-surface-container-high text-secondary text-sm font-bold text-center">
                            Alistar-se (criar conta)
                        </RouterLink>
                    </template>
                </div>
            </nav>
        </header>

        <!-- Flash Toasts -->
        <div v-if="flashSuccess || flashError" class="fixed bottom-5 right-5 z-50 max-w-md flex flex-col gap-2">
            <div v-if="flashSuccess" class="px-4 py-3 rounded-lg bg-secondary-container text-secondary shadow-2xl flex items-center gap-2 text-xs font-semibold">
                <span class="material-symbols-outlined text-primary text-base">verified</span>
                <span>{{ flashSuccess }}</span>
            </div>
            <div v-if="flashError" class="px-4 py-3 rounded-lg bg-error-container text-error shadow-2xl flex items-center gap-2 text-xs font-semibold">
                <span class="material-symbols-outlined text-base">warning</span>
                <span>{{ flashError }}</span>
            </div>
        </div>

        <!-- Main Content -->
        <main class="w-full pt-[109px] bg-surface min-h-screen flex-1">
            <slot />
        </main>

        <!-- Footer (Exatamente igual ao fansrangers_in_cio_2) -->
        <footer class="w-full bg-surface-container-lowest text-on-surface-variant pt-12 pb-8 shadow-[0_1px_8px_rgba(0,0,0,0.2)]">
            <div class="w-full px-6 sm:px-10 grid grid-cols-1 md:grid-cols-4 gap-10 pb-10 max-w-7xl mx-auto">
                <div class="flex flex-col gap-3">
                    <span class="font-serif text-[22px] font-semibold text-primary">Ordem dos Arqueiros</span>
                    <p class="text-[13px] leading-relaxed text-on-surface-variant">
                        Soberana lealdade ao Rei Duncan e aos 50 Feudos de Araluen. Dedicado a preservar os registros de campo, as baladas dos bardos e o legado imortal da cavalaria.
                    </p>
                    <div class="pt-1">
                        <span class="inline-block px-2.5 py-1 bg-surface-container-high text-primary rounded text-[10px] font-bold uppercase tracking-wider">
                            50 Feudos Unidos
                        </span>
                    </div>
                </div>

                <div class="flex flex-col gap-2.5">
                    <h3 class="text-base font-semibold text-on-surface">Arquivos Reais</h3>
                    <ul class="flex flex-col gap-1.5 text-[13px]">
                        <li><RouterLink to="/#mapa-feudos" class="hover:text-secondary transition-colors">Mapa Tático de Araluen</RouterLink></li>
                        <li><RouterLink to="/livros" class="hover:text-secondary transition-colors">Guia Cronológico dos Livros</RouterLink></li>
                        <li><RouterLink to="/personagens" class="hover:text-secondary transition-colors">Personagens &amp; Linhagens</RouterLink></li>
                        <li><RouterLink to="/downloads" class="hover:text-secondary transition-colors">Arsenal de Downloads</RouterLink></li>
                    </ul>
                </div>

                <div class="flex flex-col gap-2.5">
                    <h3 class="text-base font-semibold text-on-surface">Publicações Oficiais</h3>
                    <p class="text-[13px] leading-relaxed">
                        No Brasil: <span class="text-on-surface font-semibold">Editora Fundamento</span> (14 volumes da série principal, além de Primeiros Anos e Irmãos de Armas).
                    </p>
                    <p class="text-[13px] leading-relaxed">
                        Edições Internacionais sob chancela <span class="text-on-surface font-semibold">Penguin Random House Austrália</span>.
                    </p>
                </div>

                <div class="flex flex-col gap-2.5">
                    <h3 class="text-base font-semibold text-on-surface">Comunidade de Fãs</h3>
                    <p class="text-[13px] leading-relaxed">
                        Portal mantido com devoção e sem fins lucrativos pelos admiradores da obra de John Flanagan.
                    </p>
                    <div class="flex items-center gap-1.5 pt-1">
                        <span class="material-symbols-outlined text-primary text-lg">military_tech</span>
                        <span class="text-[11px] font-bold text-primary">Selo de Reconhecimento do Corpo de Arqueiros</span>
                    </div>
                </div>
            </div>

            <div class="w-full px-6 sm:px-10 pt-6 max-w-7xl mx-auto border-t border-outline-variant/20 flex flex-col md:flex-row items-center justify-between gap-4">
                <p class="text-xs text-on-surface-variant text-center md:text-left">
                    © 2026 FansRangers Brasil. Homenagem póstuma a John Flanagan. Os nomes, personagens e termos de Rangers: Ordem dos Arqueiros pertencem aos seus respectivos detentores de direitos.
                </p>
                <div class="flex items-center gap-5 text-[11px] font-semibold text-on-surface-variant">
                    <RouterLink to="/forum" class="hover:text-on-surface transition-colors">Diretrizes do Feudo</RouterLink>
                    <RouterLink to="/autor" class="hover:text-on-surface transition-colors">Memorial</RouterLink>
                    <RouterLink to="/esqueci-senha" class="hover:text-on-surface transition-colors">Recuperar Senha</RouterLink>
                </div>
            </div>
        </footer>
    </div>
</template>
