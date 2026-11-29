<script setup>
import { onMounted, onUnmounted } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    book: { type: Object, default: null },
    isRead: { type: Boolean, default: false },
    showReadToggle: { type: Boolean, default: false },
});

const emit = defineEmits(['close', 'toggle-read']);

const characterPortraits = [
    { match: /morgarath/i, img: 'https://static.wikia.nocookie.net/villains/images/d/d6/Morgarath.jpg/revision/latest?cb=20211119205409' },
    { match: /tennyson/i, img: '/images/characters/tennyson.jpg' },
    { match: /crowley/i, img: '/images/characters/crowley.jpg' },
    { match: /duncan/i, img: '/images/characters/duncan.jpg' },
    { match: /maddie|madelyn/i, img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuBkrK6KPxpWjdRqOrZCHOYGNIFpMtD1c4E3ZF_TYR66NKr0pG42KE6mj2B0X-32QpaEyKcJkq5NAo4XoqiuUK-uYFWNGtg43Z6fLFNptMdJii_AzIaT9detU9F54BCW9PJpxJgQn9gm7hsHVurt91LFvwjmwv2fzKmlgtVoB3aAiXQI_VyJZ5_KrN36nKkoTvxhMLTVir5K9aNVT4ALM70gPoFmYdtpSmBbFboOuLEF' },
    { match: /will/i, img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuBGEGE43JpJJlaWwHXgfcloTpIDh9YszmMP-8wFJzYeQRDJvU-ijfRMhOHeboqy-uhj8UpAYDvUAN-iat88Hzm4RplA4SialvKN9VFKhfUFYQtLM-0zhNjYoTXJ88TVxij5XIrjkt67WSvHSaf_si--dQwATJ_5UEusn3UyFsaY6otleFzMwtWZCFxrUJaroUf73PdNSnmbBiR5d4PnVzW9Vo7pHXDA8JFUdgQtN3O6' },
    { match: /halt/i, img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuD6vRrjCyvNBRPIUvytKLjxG2I2wZqMLSo2vzA9suKNc-uz_UlVWYPwKNcjNIJiLLkI-q2OA8JGM7a54Uh7sazfqwjp5DEDFc5FSfpjHGvYuc4bNYRZTycr-_66IhU7grlF1OGUr_ZOX37D8LENV502dx0SI3edA-6uj4md4oYtY1-W37fOj_UebLpRx0xcy2waYY6QivdTq2qQM76DPeZ1PIBzCaGWxGe4oXU44z9D' },
    { match: /horace/i, img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuAevOerWtu-slXB2B7mUf3oN5G1Dc4tf6Q4xCV9FJwDY3WAGZAp7bhEORp27F-UQbKV8Aock2OStYZI18i6J2MJXYPYUoUrtfC4OLfsz4XhQ8OV1bnZ90LfbXpq_vyLCDvEv_9d-ZooocIZofteVxJ90A-kt6k6CzTr2EKQBbOBgVU4eEKmIbk6IBmu0cmkfILzJ7bI3HBAShTfsHQ3aQ6bc2RSZge5MskE1J6qJ-6D' },
    { match: /cassandra|evanlyn/i, img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuDTe-EQ7kWnH6QmqNioH5PXIHEr7w4rn6hoMmm1MdOunkccgyGphIKtmQ1pP1B-ooZ_bh4kku8nhDVfkb3GaVTdopeLWNO8rnC-1uXRUPGa4Mg410dLfcTjxs-ZWKhZy7MbX-jItZzJyNDMxwIWJOxKqBQdhRa0Ld77FBgs1e6tKtHKqRRsZa3jn_Ks-uVzIiWs_44Tc6ok7cFm_7KLwfZnYgqAYWGC_ejyNIGl8gTU' },
    { match: /alyss|pauline|lydia|justina/i, img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuCsXnfuK5EmzWWQufFz2k_4miDnKmAKGmhs0TYJ1vhkSjQ5zrEWK0FDqnh7tU_b8b93BIUUPSLPEsHGi3GqS_6Wh__AEG2WAsDmUJ1XZVa0MYmayPOInb4ZNkAtTBe7Jkp-bXMo0CaZdnF33ysh74NF9kTS64lsk3rzWhDIieOszQw2HQhcryrL7GmHcS3vdEKch45Qhi0u1OKtcXu7tre7gjkWQ7E0DHQV7FLUFApF' },
    { match: /gilan/i, img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuDBti2aeBgdb6Iy7yeNcZGXcsuGkXgRYfS0cCM8U5KiLLdrcITzR-IYRS49jbxHdPZIYyBIhJMKUVpNGrT2wLA7Z78inYeJArrFWSso_icGFjY0hJTEvsyV1dNh5ZRENHHSUS9jyeBhVpbsWRLDeJ5CWP5iJQBv5CUkwFIIGIdZ1o-UBM3iPpzLY7rctlHR9c74xW17VBQi2YXTmnHy-6SzfqI2KwKGCMzhfFwKfSTS' },
    { match: /arald|philippe|ferris|shigeru|selethen|erak|svengal|thorn|gundar/i, img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuBcLthMpCrHlpmEbNKq5U9X6OT8gZQ6-NwrE24yiu-qLMCCS3-RsTp71nMLcI6guDJR7wbFYpHOfXLdHIa7boyWa6nZy2TZp4zemB4H_Y0M_lQVE4xv17Yttr0-ST7ji-OeMnNBX2DiBX05wji41hI6RKogWIOfaDGXA9LWNXDPv2XdS09z3anAAh56s_YJYy-Q89byUqc0VXqoJBCLyQFVfM9iEbg10Z7jNg6cFkay' },
    { match: /hal|stig|ingvar|ulf|wulf|giles|shukin/i, img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuCUhwAkUUmlD2h92c1ThdtwJ97ksC7OMrozepakdkU0yKTC2lYlyo8Dr-GV2L2D4lnpMPO3jyegfeG50nxmY4eEMFJWYIV-i0pOFvTpyaIUPHiD3TqbzxxuhzERB6sKCgBAd3Wq3obvEAQ4cwTEyG2C2jT2Yyoyb-pcxXGvsYKdOEvvtgrMdSxPbPcH20a0Fxb7fRi1sBqa1Blt1f95ARY7MSutieMO_mtpth1OToY' },
    { match: /puxador|tug/i, img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuBaiWcUZQjyqWQHuxajaiXVOjXkFeC1OvbT1W9d8CiDj4ebUpWHQwDZqEt3We-OsKTZPhP94T_h8j6JXEqQMBeXoiehCdqvmYjKOUCzDxXml9Vlv4vpPIquY8QKv3V0pAXJcRkRYqLFRCIOuZfiC3IlE_r0CgHtKYZ8l9Wjldm8mwURWQBXUFcgQCKWpaEORWG2gCiIcNSQiueQ7KU2r2LoR29EyGPBrZIBiN1F1BY' },
];

const getCharacterPortrait = (name, fallbackCover) => {
    const found = characterPortraits.find((item) => item.match.test(name));
    return found ? found.img : fallbackCover;
};

const handleKeydown = (e) => {
    if (e.key === 'Escape' && props.book) {
        emit('close');
    }
};

onMounted(() => window.addEventListener('keydown', handleKeydown));
onUnmounted(() => window.removeEventListener('keydown', handleKeydown));
</script>

<template>
    <Teleport to="body">
        <div
            v-if="book"
            class="fixed inset-0 z-[100] bg-black/80 backdrop-blur-sm flex items-center justify-center p-4"
            @click.self="emit('close')"
        >
            <div class="w-full max-w-4xl max-h-[92vh] overflow-y-auto ranger-scrollbar rounded-2xl bg-surface-container-low border border-outline-variant/30 shadow-2xl flex flex-col">
                <!-- Header com Capa + Metadados -->
                <div class="p-6 sm:p-8 bg-surface-container border-b border-outline-variant/20 flex flex-col sm:flex-row gap-6 relative">
                    <button
                        type="button"
                        @click="emit('close')"
                        aria-label="Fechar modal"
                        class="absolute top-4 right-4 w-9 h-9 rounded-lg bg-surface-container-high text-on-surface-variant hover:text-primary hover:bg-surface-container-highest flex items-center justify-center transition-colors"
                    >
                        <span class="material-symbols-outlined text-xl">close</span>
                    </button>

                    <!-- Capa -->
                    <div class="w-36 sm:w-48 shrink-0 rounded-xl overflow-hidden shadow-xl aspect-[2/3] bg-surface-container-highest mx-auto sm:mx-0 border border-outline-variant/25">
                        <img :src="book.cover" :alt="book.title" class="w-full h-full object-cover" />
                    </div>

                    <!-- Informações Principais -->
                    <div class="flex flex-col justify-center gap-2.5 flex-1 min-w-0 pr-0 sm:pr-8">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded bg-secondary-container text-secondary text-[11px] font-bold uppercase tracking-wider">
                                {{ book.badge || book.vol }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded bg-primary-container text-primary text-[11px] font-bold">
                                {{ book.publisherLabel }}
                            </span>
                            <span v-if="book.timeline" class="text-xs text-outline font-semibold">
                                • {{ book.timeline }}
                            </span>
                        </div>

                        <h2 class="font-serif text-2xl sm:text-3xl font-bold text-primary leading-tight">
                            {{ book.title }}
                        </h2>
                        <p class="text-xs sm:text-sm italic text-on-surface-variant">
                            {{ book.orig }} ({{ book.year }})
                        </p>

                        <div class="flex flex-wrap items-center gap-4 pt-1 text-xs text-on-surface-variant">
                            <span class="inline-flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-primary text-base">location_on</span>
                                <strong class="text-on-surface">{{ book.fief }}</strong>
                            </span>
                            <span v-if="book.rating" class="inline-flex items-center gap-1 text-primary font-bold">
                                <span class="material-symbols-outlined text-sm material-symbols-filled">star</span>
                                {{ book.rating }} / 5.0
                            </span>
                            <span class="inline-flex items-center gap-1 text-secondary font-semibold">
                                <span class="material-symbols-outlined text-sm">auto_stories</span>
                                John Flanagan
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Corpo: Sinopse + Personagens -->
                <div class="p-6 sm:p-8 flex flex-col gap-6">
                    <!-- Sinopse Completa -->
                    <div class="flex flex-col gap-2">
                        <h3 class="text-xs font-bold uppercase tracking-widest text-primary flex items-center gap-2">
                            <span class="material-symbols-outlined text-base">menu_book</span>
                            Sinopse do Tomo
                        </h3>
                        <p class="text-sm text-on-surface leading-relaxed bg-surface-container/60 p-4 rounded-xl border border-outline-variant/15">
                            {{ book.synopsis || book.summary }}
                        </p>
                    </div>

                    <!-- Personagens Principais -->
                    <div v-if="book.characters?.length" class="flex flex-col gap-3">
                        <h3 class="text-xs font-bold uppercase tracking-widest text-secondary flex items-center gap-2">
                            <span class="material-symbols-outlined text-base">groups</span>
                            Personagens Principais deste Livro
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div
                                v-for="char in book.characters"
                                :key="char.name"
                                class="p-3 rounded-xl bg-surface-container border border-outline-variant/20 hover:border-primary/40 flex items-center gap-4 transition-colors"
                            >
                                <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-xl overflow-hidden bg-surface-container-highest border border-outline-variant/30 shrink-0">
                                    <img
                                        :src="char.img || getCharacterPortrait(char.name, book.cover)"
                                        :alt="char.name"
                                        class="w-full h-full object-cover object-top"
                                    />
                                </div>
                                <div class="min-w-0 flex-1 pr-1">
                                    <span class="font-serif text-base font-bold text-primary block leading-snug">{{ char.name }}</span>
                                    <span class="text-xs text-on-surface-variant leading-relaxed block mt-1">{{ char.role }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Vilões & Antagonistas -->
                    <div v-if="book.villains?.length" class="flex flex-col gap-3 pt-2 border-t border-outline-variant/20">
                        <h3 class="text-xs font-bold uppercase tracking-widest text-error flex items-center gap-2">
                            <span class="material-symbols-outlined text-base">skull</span>
                            Vilões &amp; Antagonistas deste Livro
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div
                                v-for="villain in book.villains"
                                :key="villain.name"
                                class="p-3 rounded-xl bg-error-container/15 border border-error/30 hover:border-error/60 flex items-center gap-4 transition-colors"
                            >
                                <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-xl overflow-hidden bg-surface-container-highest border border-error/30 shrink-0">
                                    <img
                                        :src="villain.img || getCharacterPortrait(villain.name, book.cover)"
                                        :alt="villain.name"
                                        class="w-full h-full object-cover object-top"
                                    />
                                </div>
                                <div class="min-w-0 flex-1 pr-1">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="font-serif text-base font-bold text-error leading-snug">{{ villain.name }}</span>
                                        <span class="px-1.5 py-0.5 rounded bg-error-container text-error text-[9px] font-bold uppercase">Vilão</span>
                                    </div>
                                    <span class="text-xs text-on-surface-variant leading-relaxed block mt-1">{{ villain.role }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Rodapé de Ações -->
                <div class="px-6 sm:px-8 py-4 bg-surface-container border-t border-outline-variant/20 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <button
                            v-if="showReadToggle"
                            type="button"
                            @click="emit('toggle-read', book.code)"
                            :class="[
                                'px-4 py-2 rounded-lg text-xs font-bold inline-flex items-center gap-1.5 transition-colors',
                                isRead
                                    ? 'bg-secondary-container text-secondary hover:bg-secondary/20'
                                    : 'bg-primary text-on-primary hover:bg-primary-fixed-dim'
                            ]"
                        >
                            <span class="material-symbols-outlined text-base">
                                {{ isRead ? 'check_circle' : 'bookmark_add' }}
                            </span>
                            {{ isRead ? 'Marcado como Lido' : 'Marcar como Lido' }}
                        </button>
                        <Link
                            :href="`/forum?busca=${encodeURIComponent(book.title)}`"
                            class="px-4 py-2 rounded-lg bg-surface-container-high text-on-surface hover:text-primary text-xs font-semibold inline-flex items-center gap-1.5 transition-colors"
                        >
                            <span class="material-symbols-outlined text-base text-primary">forum</span>
                            Debater no Fórum
                        </Link>
                    </div>
                    <button
                        type="button"
                        @click="emit('close')"
                        class="px-4 py-2 rounded-lg bg-surface-container-highest text-on-surface-variant hover:text-on-surface text-xs font-semibold transition-colors"
                    >
                        Fechar
                    </button>
                </div>
            </div>
        </div>
    </Teleport>
</template>
