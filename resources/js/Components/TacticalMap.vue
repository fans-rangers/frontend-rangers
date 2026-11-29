<script setup>
import { computed, ref } from 'vue';
import { Link } from '@inertiajs/vue3';

const feudoData = {
    redmont: {
        key: 'redmont',
        tag: 'Feudo Central',
        icon: 'castle',
        title: 'Feudo de Redmont',
        label: 'Feudo Redmont',
        desc: 'O coração político e afetivo da saga. Governado pelo benevolente Barão Arald e vigiado pelo lendário Arqueiro Halt. Foi na ala das crianças da Guarda que Will cresceu ao lado de Alyss, Horace, George e Jenny antes do dia da Escolha.',
        figures: 'Barão Arald, Sir Rodney, Halt, Will Treaty',
        event: 'Incursão dos Wargals e embate com os Kalkara nas florestas de pedras.',
        pos: 'top-1/2 left-[48%] -translate-x-1/2 -translate-y-1/2',
        pinClass: 'w-8 h-8 bg-primary text-on-primary',
        labelClass: 'text-primary',
    },
    gorlan: {
        key: 'gorlan',
        tag: 'Território Proibido',
        icon: 'coronavirus',
        title: 'Ruínas de Gorlan',
        label: 'Ruínas de Gorlan',
        desc: 'Antigo e fértil feudo governado pelo traidor lorde Morgarath antes de sua rebelião contra o Rei Duncan. Hoje uma terra desolada, infestada de ruínas labirínticas e passagem para as Montanhas da Chuva e da Noite.',
        figures: 'Morgarath (O Senhor dos Wargals)',
        event: 'A Batalha de Hackham Heath e o refúgio das feras Kalkara.',
        pos: 'top-[72%] left-[32%]',
        pinClass: 'w-7 h-7 bg-tertiary-container text-tertiary',
        labelClass: 'text-tertiary',
    },
    norgate: {
        key: 'norgate',
        tag: 'Fronteira Setentrional',
        icon: 'ac_unit',
        title: 'Norgate Castle & Macindaw',
        label: 'Norgate & Macindaw',
        desc: 'O mais remoto e gélido feudo do norte de Araluen, vizinho da terra hostil dos Pictas. Will enfrentou aqui a traição de Keren e a lenda do Feiticeiro Malkallam.',
        figures: 'Will Treaty, Alyss Mainwaring, Malcolm (O Curandeiro)',
        event: 'O Cerco de Macindaw e a tomada da torre com o auxílio dos skandianos.',
        pos: 'top-[18%] left-[52%]',
        pinClass: 'w-7 h-7 bg-secondary text-on-secondary',
        labelClass: 'text-secondary',
    },
    skandia: {
        key: 'skandia',
        tag: 'Terras Ultramarinas',
        icon: 'sailing',
        title: 'Skandia (Hallasholm)',
        label: 'Skandia (Hallasholm)',
        desc: 'Reino costeiro dos temíveis guerreiros vikings e corsários. Apesar da rivalidade inicial com Araluen, tornou-se aliada inseparável após o Tratado de Paz e a defesa contra os Temujai.',
        figures: 'Oberjarl Erak, Svengal, Ragnak, Hal Mikkelson',
        event: 'A Aliança de Hallasholm onde arqueiros e skandianos repeliram os Temujai.',
        pos: 'top-[28%] right-[12%]',
        pinClass: 'w-7 h-7 bg-primary-fixed text-on-primary-fixed',
        labelClass: 'text-primary-fixed',
    },
    celtica: {
        key: 'celtica',
        tag: 'Reino Aliado do Sul',
        icon: 'terrain',
        title: 'Colinas de Celtica',
        label: 'Celtica',
        desc: 'Território montanhoso rico em minas e galerias de ardósia ao sul de Araluen. Povo pacífico de mineiros que foi quase subjugado pelos Wargals de Morgarath durante a Segunda Invasão.',
        figures: 'Rei de Celtica, Mineiros Celtas, Evanlyn / Cassandra',
        event: 'A destruição da gigantesca ponte de madeira nas fendas rochosas por Will e Horace.',
        pos: 'bottom-[10%] left-[58%]',
        pinClass: 'w-7 h-7 bg-surface-container-highest text-on-surface',
        labelClass: 'text-on-surface',
    },
};

const selectedKey = ref('redmont');
const current = computed(() => feudoData[selectedKey.value]);
</script>

<template>
    <div id="mapa-feudos" class="flex flex-col gap-6">
        <div>
            <div class="flex items-center gap-1.5">
                <span class="material-symbols-outlined text-primary text-xl">explore</span>
                <span class="text-[10px] font-bold text-primary tracking-widest uppercase">Cartografia dos Arquivistas Reais</span>
            </div>
            <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-on-surface mt-1">
                Mapa Tático dos Feudos &amp; Nações Vizinhas
            </h2>
            <p class="text-[15px] text-on-surface-variant max-w-3xl mt-1">
                Clique nos marcos táticos no mapa para revelar detalhes sobre a geografia, fortificações, arqueiros residentes e os eventos heróicos descritos por John Flanagan.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <!-- Mapa Pergaminho (8 Cols) -->
            <div class="lg:col-span-8 relative bg-surface-container-low rounded-xl overflow-hidden shadow-2xl min-h-[460px] flex items-center justify-center p-2">
                <div class="relative w-full h-full min-h-[440px] rounded-lg overflow-hidden bg-surface-container flex items-center justify-center">
                    <img
                        class="w-full h-full object-cover opacity-80"
                        alt="Mapa do Reino de Araluen"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCbQVqR9w9BHRGcfnBCNi8xp3MNDIApmhmZG00DbPOrDl5J89tqafgeQ9WxYvjJtoCuHasbEhKyo-KVDPUxx4wCfF7xY8WAKEIB4Jpi6HcD7LZ6j9iy_oEfL41-Hni-bTN7SeBDTTH4nS0XSNXMt-ECJQ_74mUHHcVeAyrgBCyXhjNxnlgzcT8kOvNPfWL9omZlQk6aTvr1bVRAteYxlYUcgY798Yfhjb6Y0Xc7yMdR"
                    />
                    <div class="absolute inset-0 bg-gradient-to-t from-surface-container-lowest/80 via-transparent to-surface-container-lowest/40 pointer-events-none"></div>

                    <!-- Hotspots -->
                    <button
                        v-for="item in Object.values(feudoData)"
                        :key="item.key"
                        @click="selectedKey = item.key"
                        :class="['absolute group flex flex-col items-center focus:outline-none z-20', item.pos]"
                    >
                        <span :class="['rounded-full shadow-lg flex items-center justify-center font-bold group-hover:scale-125 transition-transform', item.pinClass, selectedKey === item.key ? 'ring-2 ring-primary scale-110' : '']">
                            <span class="material-symbols-outlined text-base">{{ item.icon }}</span>
                        </span>
                        <span :class="['mt-1 px-1.5 py-0.5 rounded bg-surface-container-lowest/90 text-[10px] font-bold shadow tracking-wider uppercase backdrop-blur-sm whitespace-nowrap', item.labelClass]">
                            {{ item.label }}
                        </span>
                    </button>

                    <!-- Legenda -->
                    <div class="absolute bottom-2.5 left-2.5 p-2 rounded bg-surface-container-lowest/90 backdrop-blur-sm shadow flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-base">compass_calibration</span>
                        <span class="text-[10px] font-bold text-on-surface-variant">Escala Real: 1 légua = 4,8 km • 50 Feudos Oficiais</span>
                    </div>
                </div>
            </div>

            <!-- Dossiê Lateral (4 Cols) -->
            <div class="lg:col-span-4 bg-surface-container-low rounded-xl p-6 shadow-xl flex flex-col justify-between">
                <div class="flex flex-col gap-4">
                    <div class="flex items-center justify-between">
                        <span class="px-2.5 py-1 rounded bg-primary-container text-on-primary-container text-[10px] font-bold uppercase tracking-wider">
                            {{ current.tag }}
                        </span>
                        <span class="material-symbols-outlined text-primary">{{ current.icon }}</span>
                    </div>
                    <h3 class="font-serif text-[28px] font-semibold text-on-surface leading-tight">{{ current.title }}</h3>
                    <p class="text-[14px] text-on-surface-variant leading-relaxed">{{ current.desc }}</p>

                    <div class="p-4 bg-surface-container rounded-lg flex flex-col gap-1 shadow-sm">
                        <span class="text-[10px] font-bold text-primary uppercase tracking-widest">Figuras Ilustres</span>
                        <span class="text-[13px] text-on-surface font-semibold">{{ current.figures }}</span>
                    </div>
                    <div class="p-4 bg-surface-container rounded-lg flex flex-col gap-1 shadow-sm">
                        <span class="text-[10px] font-bold text-primary uppercase tracking-widest">Batalha ou Evento Notável</span>
                        <span class="text-[13px] text-on-surface">{{ current.event }}</span>
                    </div>
                </div>

                <div class="pt-4 mt-4">
                    <Link
                        :href="`/forum?busca=${encodeURIComponent(current.label)}`"
                        class="w-full py-2.5 bg-surface-container-high text-on-surface hover:bg-primary hover:text-on-primary transition-colors text-xs rounded font-bold shadow flex items-center justify-center gap-1.5"
                    >
                        <span class="material-symbols-outlined text-base">visibility</span>
                        <span>Abrir Registro de Campo Completo</span>
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>
