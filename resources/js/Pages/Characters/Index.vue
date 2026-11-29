<script setup>
import { computed, ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const activeGroup = ref('all');
const searchQuery = ref('');

const characterGroups = [
    {
        id: 'rangers',
        title: 'Corpo de Arqueiros',
        subtitle: 'Ordem da Folha de Carvalho',
        badge: 'Inteligência & Patrulha',
        icon: 'forest',
        tone: 'secondary',
        desc: 'Os vigias silenciosos de Araluen — mestres do arco longo, da camuflagem e da estratégia militar.',
    },
    {
        id: 'crown',
        title: 'Coroa Real, Cavalaria & Diplomacia',
        subtitle: 'Casa de Araluen & Feudo de Redmont',
        badge: 'Trono & Espada',
        icon: 'crown',
        tone: 'primary',
        desc: 'Os líderes que governam os 50 Feudos com justiça, honra em batalha e habilidade diplomática.',
    },
    {
        id: 'allies',
        title: 'Aliados, Escândia & Irmãos de Armas',
        subtitle: 'Tratados Além-Mar & Brotherband',
        badge: 'Alianças Históricas',
        icon: 'sailing',
        tone: 'secondary',
        desc: 'Líderes escandianos, marinheiros dos Garças, curandeiros e aliados estratégicos de reinos vizinhos.',
    },
    {
        id: 'mounts',
        title: 'Cavalos & Pôneis dos Arqueiros',
        subtitle: 'Criatório do Velho Bob & Cavalaria Real',
        badge: 'Montarias Lendárias',
        icon: 'pets',
        tone: 'primary',
        desc: 'Os fiéis pôneis treinados pelo Velho Bob (que só obedecem à senha sussurrada) e os destemidos cavalos de guerra de Araluen.',
    },
    {
        id: 'villains',
        title: 'Grandes Vilões & Ameaças do Reino',
        subtitle: 'Inimigos de Araluen & Escândia',
        badge: 'Ameaça Máxima',
        icon: 'skull',
        tone: 'error',
        desc: 'Traidores, falsos profetas, piratas implacáveis e senhores da guerra que colocaram o reino à beira do abismo.',
    },
];

const characters = [
    // GRUPO 1: CORPO DE ARQUEIROS
    {
        group: 'rangers',
        name: 'Will Treaty',
        img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuBGEGE43JpJJlaWwHXgfcloTpIDh9YszmMP-8wFJzYeQRDJvU-ijfRMhOHeboqy-uhj8UpAYDvUAN-iat88Hzm4RplA4SialvKN9VFKhfUFYQtLM-0zhNjYoTXJ88TVxij5XIrjkt67WSvHSaf_si--dQwATJ_5UEusn3UyFsaY6otleFzMwtWZCFxrUJaroUf73PdNSnmbBiR5d4PnVzW9Vo7pHXDA8JFUdgQtN3O6',
        title: 'Arqueiro Titular • Feudo de Redmont',
        badge: 'Folha de Prata',
        mentor: "Halt O'Carrick",
        mount: 'Puxador (Tug)',
        arsenal: 'Arco Recurvo de Teixo, Faca Saxônica e de Arremesso',
        skill1: ['Pontaria & Furtividade', 99],
        skill2: ['Estratégia & Diplomacia', 92],
        bio: 'De órfão tímido no Castelo Redmont a lenda viva das guerras contra Morgarath, Temujai, Macindaw e Nihon-Ja.',
    },
    {
        group: 'rangers',
        name: "Halt O'Carrick",
        img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuD6vRrjCyvNBRPIUvytKLjxG2I2wZqMLSo2vzA9suKNc-uz_UlVWYPwKNcjNIJiLLkI-q2OA8JGM7a54Uh7sazfqwjp5DEDFc5FSfpjHGvYuc4bNYRZTycr-_66IhU7grlF1OGUr_ZOX37D8LENV502dx0SI3edA-6uj4md4oYtY1-W37fOj_UebLpRx0xcy2waYY6QivdTq2qQM76DPeZ1PIBzCaGWxGe4oXU44z9D',
        title: 'Origem: Clonmel (Hibérnia)',
        badge: 'Lenda Viva',
        mentor: 'Pritchard & Crowley',
        mount: 'Abelard',
        arsenal: 'Arco Longo Ancestral & Faca Dupla',
        skill1: ['Rastreamento & Camuflagem', 100],
        skill2: ['Disparo Rápido', 98],
        bio: 'Príncipe legítimo de Clonmel que renunciou à coroa para proteger Araluen com frieza tática e ironia lendária.',
    },
    {
        group: 'rangers',
        name: 'Crowley Meratyn',
        img: '/images/characters/crowley.jpg',
        fallbackImg: 'https://lh3.googleusercontent.com/aida-public/AB6AXuCHwYvwcX3YKMiEijbhBiH2yuiuHGQrka-aWOstiX70onppYSjrn6VOkpf743MbhnWRvx9eeg3tWlEqNqiKJ6htWD2xjbZBaqRmENMjwF75sJUGe_WvHumtYjJmwrESgho3YAK8vzEB8fa3nhiBYJYM8OzyEMjRYMEZ1Uwj2p4__0M1FvnQCWxGM-CDLe4aHGQsV8AafE42wrL4fz4sf_IqU7lxyJDvaKiVz7-uO6A',
        title: 'Comandante do Corpo de Arqueiros',
        badge: 'Folha de Ouro',
        mentor: 'Líder da Ordem',
        mount: 'Cropper',
        arsenal: 'Arco Recurvo & Adaga de Oficial',
        skill1: ['Comando Militar', 99],
        skill2: ['Estratégia & Tiro Rápido', 95],
        bio: 'O carismático comandante ruivo que, ao lado de Halt, limpou a corrupção de Morgarath e reconstruiu o Corpo de Arqueiros.',
    },
    {
        group: 'rangers',
        name: 'Gilan',
        img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuDBti2aeBgdb6Iy7yeNcZGXcsuGkXgRYfS0cCM8U5KiLLdrcITzR-IYRS49jbxHdPZIYyBIhJMKUVpNGrT2wLA7Z78inYeJArrFWSso_icGFjY0hJTEvsyV1dNh5ZRENHHSUS9jyeBhVpbsWRLDeJ5CWP5iJQBv5CUkwFIIGIdZ1o-UBM3iPpzLY7rctlHR9c74xW17VBQi2YXTmnHy-6SzfqI2KwKGCMzhfFwKfSTS',
        title: 'Feudo de Meric • Futuro Comandante',
        badge: 'Folha de Prata',
        mentor: 'Halt & Mestre MacNeil',
        mount: 'Blaze',
        arsenal: 'Espada Longa & Arco de Caça',
        skill1: ['Esgrima Invisível', 96],
        skill2: ['Agilidade & Furtividade', 97],
        bio: 'Único arqueiro autorizado a portar espada longa completa, mestre do passo silencioso e aliado dos Garças.',
    },
    {
        group: 'rangers',
        name: 'Madelyn Altman (Maddie)',
        img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuBkrK6KPxpWjdRqOrZCHOYGNIFpMtD1c4E3ZF_TYR66NKr0pG42KE6mj2B0X-32QpaEyKcJkq5NAo4XoqiuUK-uYFWNGtg43Z6fLFNptMdJii_AzIaT9detU9F54BCW9PJpxJgQn9gm7hsHVurt91LFvwjmwv2fzKmlgtVoB3aAiXQI_VyJZ5_KrN36nKkoTvxhMLTVir5K9aNVT4ALM70gPoFmYdtpSmBbFboOuLEF',
        title: 'Princesa Herdeira • Arqueira Real',
        badge: '1ª Mulher na Ordem',
        mentor: 'Will Treaty',
        mount: 'Bumper',
        arsenal: 'Funda de Precisão, Arco Curto & Facas',
        skill1: ['Precisão com Funda', 98],
        skill2: ['Coragem & Rastreamento', 94],
        bio: 'Filha de Horace e Cassandra e primeira aprendiz mulher da Ordem dos Arqueiros, liderando a nova geração.',
    },

    // GRUPO 2: COROA REAL, CAVALARIA & DIPLOMACIA
    {
        group: 'crown',
        name: 'Rei Duncan',
        img: '/images/characters/duncan.jpg',
        fallbackImg: 'https://lh3.googleusercontent.com/aida-public/AB6AXuCo6-FrYttkR80JrzCxjOHcj9CKgOH7bw05LOIJ185ErV4QFJQOHcSrWdOilz2jFBc866X4NhFMMyZnAeVsvG9BEcLjILCkTnrNPCAlHOIhQggwd1CH9157h4PHdMoNvJkPxblgDk0LVJfS_fPLX25VHc4OeIpZYJTEwrqE5xTXf9Q_MbOGpiJ_7vCgO85eREMCIequz9aQaIsp7z4Z8T0v-Jjbn74OkapFx-hv3dY',
        title: 'Soberano dos 50 Feudos • Castelo Araluen',
        badge: 'Coroa de Araluen',
        mentor: 'Conselho Real',
        mount: 'Montaria Real',
        arsenal: 'Espada Real & Diplomacia de Estado',
        skill1: ['Liderança & Justiça', 98],
        skill2: ['Visão Estratégica', 95],
        bio: 'Monarca sábio e corajoso que enfrentou Morgarath em Hackham Heath e garantiu décadas de paz a Araluen.',
    },
    {
        group: 'crown',
        name: 'Sir Horace Altman',
        img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuAevOerWtu-slXB2B7mUf3oN5G1Dc4tf6Q4xCV9FJwDY3WAGZAp7bhEORp27F-UQbKV8Aock2OStYZI18i6J2MJXYPYUoUrtfC4OLfsz4XhQ8OV1bnZ90LfbXpq_vyLCDvEv_9d-ZooocIZofteVxJ90A-kt6k6CzTr2EKQBbOBgVU4eEKmIbk6IBmu0cmkfILzJ7bI3HBAShTfsHQ3aQ6bc2RSZge5MskE1J6qJ-6D',
        title: 'Campeão Real • Escola de Guerra',
        badge: 'Cavaleiro do Carvalho',
        mentor: 'Sir Rodney',
        mount: 'Pé de Chumbo (Kicker)',
        arsenal: 'Espada Longa & Escudo de Carvalho',
        skill1: ['Combate com Espada', 100],
        skill2: ['Defesa de Infantaria', 96],
        bio: 'Maior lâmina de Araluen, herói de Nihon-Ja, melhor amigo de Will e esposo da Princesa Cassandra.',
    },
    {
        group: 'crown',
        name: 'Princesa Cassandra',
        img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuDTe-EQ7kWnH6QmqNioH5PXIHEr7w4rn6hoMmm1MdOunkccgyGphIKtmQ1pP1B-ooZ_bh4kku8nhDVfkb3GaVTdopeLWNO8rnC-1uXRUPGa4Mg410dLfcTjxs-ZWKhZy7MbX-jItZzJyNDMxwIWJOxKqBQdhRa0Ld77FBgs1e6tKtHKqRRsZa3jn_Ks-uVzIiWs_44Tc6ok7cFm_7KLwfZnYgqAYWGC_ejyNIGl8gTU',
        title: 'Evanlyn • Herdeira do Trono',
        badge: 'Coroa Real',
        mentor: 'Rei Duncan',
        mount: 'Montaria Real',
        arsenal: 'Fundíbulo Tradicional & Adaga',
        skill1: ['Liderança Real', 97],
        skill2: ['Precisão com Funda', 94],
        bio: 'Sobreviveu à escravidão em Skandia como Evanlyn, negociou o Tratado de Paz e assumiu a regência com pulso firme.',
    },
    {
        group: 'crown',
        name: 'Lady Alyss Mainwaring',
        img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuCsXnfuK5EmzWWQufFz2k_4miDnKmAKGmhs0TYJ1vhkSjQ5zrEWK0FDqnh7tU_b8b93BIUUPSLPEsHGi3GqS_6Wh__AEG2WAsDmUJ1XZVa0MYmayPOInb4ZNkAtTBe7Jkp-bXMo0CaZdnF33ysh74NF9kTS64lsk3rzWhDIieOszQw2HQhcryrL7GmHcS3vdEKch45Qhi0u1OKtcXu7tre7gjkWQ7E0DHQV7FLUFApF',
        title: 'Corpo Diplomático Real',
        badge: 'Dama Emissária',
        mentor: 'Lady Pauline',
        mount: 'Correio Real',
        arsenal: 'Criptografia Real & Diplomacia',
        skill1: ['Persuasão & Diplomacia', 98],
        skill2: ['Inteligência Estratégica', 95],
        bio: 'Brilhante negociadora treinada por Lady Pauline, peça-chave no Cerco a Macindaw e o grande amor de Will Treaty.',
    },
    {
        group: 'crown',
        name: 'Barão Arald',
        img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuBcLthMpCrHlpmEbNKq5U9X6OT8gZQ6-NwrE24yiu-qLMCCS3-RsTp71nMLcI6guDJR7wbFYpHOfXLdHIa7boyWa6nZy2TZp4zemB4H_Y0M_lQVE4xv17Yttr0-ST7ji-OeMnNBX2DiBX05wji41hI6RKogWIOfaDGXA9LWNXDPv2XdS09z3anAAh56s_YJYy-Q89byUqc0VXqoJBCLyQFVfM9iEbg10Z7jNg6cFkay',
        title: 'Senhor do Castelo Redmont',
        badge: 'Senhor do Feudo',
        mentor: 'Sir Rodney & Halt',
        mount: 'Cavalo de Batalha',
        arsenal: 'Machado Pesado & Escudo de Redmont',
        skill1: ['Governança Feudal', 95],
        skill2: ['Força em Batalha', 94],
        bio: 'Generoso, estrategista brilhante e protetor dos órfãos de Redmont, fiel aliado do Rei Duncan em todas as guerras.',
    },

    // GRUPO 3: ALIADOS, ESCÂNDIA & IRMÃOS DE ARMAS
    {
        group: 'allies',
        name: 'Oberjarl Erak Starfollower',
        img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuBDSvjcjPWGi1RfBMRdi2G2pYn-CnE5gNtLVehVfenQU7daEjdXO-wo6ykf8iGL6TJku3IjqbfSOev3P4HSgw7n259UXWS71khKo9UFxu4RNsQ-riMPFLXE-LO9ubiEKz9IKOZ19BWBCn4nl-KbbxosntVWY5hnGc7lIbadMUrKrDTaClHcyXOXk3sBsazX5kuAzPvAH4LFxd4Ocmh_A1OcvoEeGBZ2_g3Kaok3cBg',
        title: 'Supremo Líder da Escândia • Hallasholm',
        badge: 'Oberjarl',
        mentor: 'Lobo do Mar',
        mount: 'Navio-Lobo Wolfwind',
        arsenal: 'Machado de Batalha Escandiano',
        skill1: ['Combate Naval & Machado', 98],
        skill2: ['Honra & Liderança', 96],
        bio: 'De antigo invasor escandiano a irmão de armas de Halt e Will, selou a aliança eterna entre Escândia e Araluen.',
    },
    {
        group: 'allies',
        name: 'Hal Mikkelson',
        img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuCUhwAkUUmlD2h92c1ThdtwJ97ksC7OMrozepakdkU0yKTC2lYlyo8Dr-GV2L2D4lnpMPO3jyegfeG50nxmY4eEMFJWYIV-i0pOFvTpyaIUPHiD3TqbzxxuhzERB6sKCgBAd3Wq3obvEAQ4cwTEyG2C2jT2Yyoyb-pcxXGvsYKdOEvvtgrMdSxPbPcH20a0Fxb7fRi1sBqa1Blt1f95ARY7MSutieMO_mtpth1OToY',
        title: 'Skirl dos Garças • Irmãos de Armas',
        badge: 'Brotherband',
        mentor: 'Thorn & Mikkel',
        mount: 'Barco Garça (Heron)',
        arsenal: 'Engenharia Naval & Besta Mangler',
        skill1: ['Navegação & Invenção', 99],
        skill2: ['Tática Marítima', 95],
        bio: 'Protagonista de Irmãos de Armas, jovem construtor naval metade araluense que revolucionou os mares do Norte.',
    },
    {
        group: 'allies',
        name: 'Malcolm (Malkallam)',
        img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuBLMbmiQZBQBebfq4wk_BkNFZX-KIy0juBGcACwj8IXPUPvSDi1PxmOkjmNVGA7IKDqyaUUoXX7-RxPfSntZaSFqHtpF46KrPXlZQ9JJb7eJtvxUZb_wFYNW8tFBeSZ7uhg9MpMv6W0ooqz9hwUdtBEblBxL2Dp1X2Vo9V6-KUJ8IZ_yYDEb5-EUbQ9ZSbddQXj6byC4WYRWwzat0KYkEV7JwEerdrexEOLn3kpZPg',
        title: 'Curandeiro da Floresta Grimsdell',
        badge: 'Mestre da Cura',
        mentor: 'Ciência & Alquimia',
        mount: 'Refúgio Grimsdell',
        arsenal: 'Antídotos, Química & Ilusões Óticas',
        skill1: ['Medicina & Antídotos', 100],
        skill2: ['Ilusionismo Tático', 93],
        bio: 'Temido como "feiticeiro" pelos ignorantes, é o maior médico de Araluen e o homem que salvou a vida de Halt.',
    },
    {
        group: 'allies',
        name: 'Wakir Selethen',
        img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuCAdihfv20nSSJsj4nSt5eiRE3QoDpEcFL9HRxSHvbsi_L75tvW5fXDh2xyNx3GZH-14TNPWkxOoXSMhA-uVxGwJNaDlSbrQDdCm8_iiQJ_6yEj2EzYVlFaEgzQKmNvI2RFyMCIfgzdB1OoaS1phVC19k0KZ1hbomXamUQn84S9tWDSBuP6Ytbb3Cm2vbCO-Fx5bCd1-VD1UmPODp42InFN2tPEvMiG0fM5yc2XT3s',
        title: 'Governador de Al Shabah • Arrida',
        badge: 'Aliado de Arrida',
        mentor: 'Emrikir de Arrida',
        mount: 'Garanhão do Deserto',
        arsenal: 'Cimitarra & Estratégia do Deserto',
        skill1: ['Diplomacia & Honra', 96],
        skill2: ['Guerra no Deserto', 94],
        bio: 'Nobre líder arridiano que se tornou grande amigo de Will, Halt, Erak e Gilan em Arrida e em Nihon-Ja.',
    },

    // GRUPO 4: CAVALOS & PÔNEIS DOS ARQUEIROS
    {
        group: 'mounts',
        name: 'Puxador (Tug)',
        img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuD2br8a_H9ik2Ex7t2w_4VXpiWgjWoDYqPC5J3G9PuxhYRyIALa_bZpDIi0M27h_FTedzUlGJgVroQxVtK91d3XxdeF6BZx1J9gzIk_NkAmVhdsbs7G-GCqN-K1LwRgQp1RxDhprxHdwU3NRVc0Vo0WbFSvGiBENm5oBMWSe0FDAPPNpOfQS3eIxJB20uTaoU9CfCfmMtsFawbZwroEVaoYtRS_caCC1PHVGLvEVO4',
        title: 'Pônei de Will Treaty • Criatório do Velho Bob',
        badge: 'Senha: "Posso?"',
        mentor: 'Velho Bob & Will Treaty',
        mount: 'Feudo de Redmont',
        arsenal: 'Galope Incansável, Coice Tático & Furtividade',
        skill1: ['Resistência & Galope', 100],
        skill2: ['Fidelidade & Inteligência', 100],
        bio: 'Pequeno, peludo e indomável para estranhos: o lendário pônei cinza de Will que atravessou desertos, neves e batalhas sem jamais recuar.',
    },
    {
        group: 'mounts',
        name: 'Abelard',
        img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuBaiWcUZQjyqWQHuxajaiXVOjXkFeC1OvbT1W9d8CiDj4ebUpWHQwDZqEt3We-OsKTZPhP94T_h8j6JXEqQMBeXoiehCdqvmYjKOUCzDxXml9Vlv4vpPIquY8QKv3V0pAXJcRkRYqLFRCIOuZfiC3IlE_r0CgHtKYZ8l9Wjldm8mwURWQBXUFcgQCKWpaEORWG2gCiIcNSQiueQ7KU2r2LoR29EyGPBrZIBiN1F1BY',
        title: 'Pônei de Halt O\'Carrick • Veterano de Guerra',
        badge: 'Senha: "Permita-me"',
        mentor: 'Velho Bob & Halt',
        mount: 'Cabana de Redmont',
        arsenal: 'Rastreamento de Perigo & Defesa do Cavaleiro',
        skill1: ['Instinto de Patrulha', 99],
        skill2: ['Lealdade Inabalável', 100],
        bio: 'Tão reservado, atento e perspicaz quanto Halt; apaixonado por maçãs fatiadas e capaz de farejar emboscadas à distância.',
    },
    {
        group: 'mounts',
        name: 'Blaze',
        img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuD2br8a_H9ik2Ex7t2w_4VXpiWgjWoDYqPC5J3G9PuxhYRyIALa_bZpDIi0M27h_FTedzUlGJgVroQxVtK91d3XxdeF6BZx1J9gzIk_NkAmVhdsbs7G-GCqN-K1LwRgQp1RxDhprxHdwU3NRVc0Vo0WbFSvGiBENm5oBMWSe0FDAPPNpOfQS3eIxJB20uTaoU9CfCfmMtsFawbZwroEVaoYtRS_caCC1PHVGLvEVO4',
        title: 'Pônei de Gilan • Feudo de Meric',
        badge: 'Pônei Ranger',
        mentor: 'Velho Bob & Gilan',
        mount: 'Feudo de Meric',
        arsenal: 'Velocidade em Trilha & Manobra Rápida',
        skill1: ['Agilidade em Floresta', 97],
        skill2: ['Resistência em Missão', 96],
        bio: 'Montaria veloz e brincalhona de Gilan, reconhecida pela agilidade impecável nas patrulhas de fronteira.',
    },
    {
        group: 'mounts',
        name: 'Bumper',
        img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuBaiWcUZQjyqWQHuxajaiXVOjXkFeC1OvbT1W9d8CiDj4ebUpWHQwDZqEt3We-OsKTZPhP94T_h8j6JXEqQMBeXoiehCdqvmYjKOUCzDxXml9Vlv4vpPIquY8QKv3V0pAXJcRkRYqLFRCIOuZfiC3IlE_r0CgHtKYZ8l9Wjldm8mwURWQBXUFcgQCKWpaEORWG2gCiIcNSQiueQ7KU2r2LoR29EyGPBrZIBiN1F1BY',
        title: 'Pônei de Maddie Altman • Arqueiro Real',
        badge: 'Nova Geração',
        mentor: 'Will Treaty & Maddie',
        mount: 'Redmont & Castelo Araluen',
        arsenal: 'Coragem em Combate & Rastreio Noturno',
        skill1: ['Destemor em Batalha', 96],
        skill2: ['Sintonia com Maddie', 98],
        bio: 'Sucessor da linhagem de Puxador, acompanha a Princesa Maddie desde seu primeiro dia de treinamento em Redmont até a Gália.',
    },
    {
        group: 'mounts',
        name: 'Pé de Chumbo (Kicker)',
        img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuAevOerWtu-slXB2B7mUf3oN5G1Dc4tf6Q4xCV9FJwDY3WAGZAp7bhEORp27F-UQbKV8Aock2OStYZI18i6J2MJXYPYUoUrtfC4OLfsz4XhQ8OV1bnZ90LfbXpq_vyLCDvEv_9d-ZooocIZofteVxJ90A-kt6k6CzTr2EKQBbOBgVU4eEKmIbk6IBmu0cmkfILzJ7bI3HBAShTfsHQ3aQ6bc2RSZge5MskE1J6qJ-6D',
        title: 'Cavalo de Batalha de Sir Horace Altman',
        badge: 'Corcel de Guerra',
        mentor: 'Escola de Guerra de Redmont',
        mount: 'Castelo Araluen',
        arsenal: 'Investida Pesada & Coice Demolidor',
        skill1: ['Força de Carga', 100],
        skill2: ['Coragem em Batalha', 99],
        bio: 'Gigantesco cavalo de guerra treinado para não temer espadas nem fogo; seu coice poderoso protege a retaguarda de Horace.',
    },

    // GRUPO 5: GRANDES VILÕES & AMEAÇAS DO REINO
    {
        group: 'villains',
        name: 'Barão Morgarath',
        img: 'https://static.wikia.nocookie.net/villains/images/d/d6/Morgarath.jpg/revision/latest?cb=20211119205409',
        title: 'Senhor das Montanhas da Chuva e da Noite',
        badge: 'Arqui-inimigo',
        mentor: 'Ex-Barão de Gorlan',
        mount: 'Corcel Negro de Guerra',
        arsenal: 'Espada Pesada, Horda de Wargals & Kalkaras',
        skill1: ['Conspiração & Guerra', 97],
        skill2: ['Domínio sobre Wargals', 99],
        bio: 'O grande antagonista dos primeiros livros: traiu o Reino de Araluen, comandou Wargals e Kalkaras e enfrentou Horace na ponte.',
    },
    {
        group: 'villains',
        name: 'Tennyson',
        img: '/images/characters/tennyson.jpg',
        fallbackImg: 'https://lh3.googleusercontent.com/aida-public/AB6AXuBM_U1qikhP5Qi9cNTcbF8lasCXofzimlpkdvCkQ8ZuvIL8jr5t9K_F7vCBsuwEGLsj26ou4q_P5TgdAxoPMwJXBYWGyUAhbi5vmyj1dGvwVn_lLsqVn4aUujLsHL5qXbX7IMPJzxCsNJY5HpD8VbeMJ744i78A3U0eBUWHFnxo17qHUo3QKMkeY1okgfk6lPdYr73tYhK-3XBsV4ZhsTk3XUT-gpE58C64jlkx4qI',
        title: 'Falso Profeta • Seita dos Forasteiros',
        badge: 'Manipulador',
        mentor: 'Culto de Alseiass',
        mount: 'Carruagem do Culto',
        arsenal: 'Oratória Hipnótica & Assassinos Genoveses',
        skill1: ['Manipulação Política', 98],
        skill2: ['Intrigas & Extorsão', 95],
        bio: 'Líder fanático que desestabilizou Clonmel na Hibérnia e quase matou Halt com seus assassinos genoveses.',
    },
    {
        group: 'villains',
        name: 'Sir Keren',
        img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuDHUA01wRL4Z4rPulQttU6wztYTwu05eCzY4bN-ERaruy9uCAjEOqfZD5A6WMUUkbpYootghGvcBNz_eWtnzNNSBTKapWy34T3O0G0cnlRvk_eBwzu3w0FljTFJrRAwbVRaOy_XIgoWC-4ezARc7bAex-EUcHsTp96OZunQ2a-4X573hoAlWuAFxYF1ljwBcmC7yrxkbzPZlVgXMwmSf1m-4jBmU9kCpgQBLgD521w',
        title: 'Usurpador do Castelo Macindaw',
        badge: 'Traidor',
        mentor: 'Aliança com os Escoceses',
        mount: 'Castelo Macindaw',
        arsenal: 'Espada Longa & Droga Hipnótica',
        skill1: ['Esgrima & Traição', 91],
        skill2: ['Controle Mental', 88],
        bio: 'Cavaleiro renegado que envenenou o próprio tio, sequestrou Alyss na torre e tentou vender o norte aos invasores.',
    },
    {
        group: 'villains',
        name: 'Capitão Zavac',
        img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuD1zZfakgRX6uM7O4cKc3u05lXvPhEmvdAOwOBwCrGae-lp0-Cy3nMaK56O4I-AU8F1nXy83xkzrD6S8qm2o2YcgGGMMH2uaCsFE4pU7WQOKh46PcSujwa1EzCnxWIdF-AwBmjjVDpkMrXvbre2az8T80QUWwDAGreLW42im-jR5MobciChNk9fQsHI5vdZOxC_mSBGeZ3BH72zonaOG0gOaAoS7y1RvdF-b3OIC8s',
        title: 'Pirata Magyaran • Saqueador do Andomal',
        badge: 'Pirata',
        mentor: 'Frota de Raguza',
        mount: 'Navio Raven',
        arsenal: 'Sabre Curvo & Frota Pirata',
        skill1: ['Crueldade & Saque', 95],
        skill2: ['Combate Naval', 92],
        bio: 'Antagonista implacável de Irmãos de Armas que roubou o tesouro sagrado Andomal e incendiou Limmat.',
    },
    {
        group: 'villains',
        name: 'Dimon',
        img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuC2gpWs418teiU4mFhLx83dHXWHkl9THkduuVMVudqL46PTCUzyn7zkQszy0pmYDBufzlXdrD3xhH8NbZmo7lr9cMdzWmrpRYWNMh4oYitRPhmGpuiMt8PIjPh5YsFCrVllvikzwM-LQR5o-vVZqiovhnOUMHJTRyENNQl-d6rsMRc7oKhNiVBoBFwlmVvXn1vkeP3I16t8RGGG64cOb25OSzh_LsKQ5_rIfSSbuLY',
        title: 'Líder do Clã da Raposa Vermelha',
        badge: 'Golpista',
        mentor: 'Ex-Guarda Real',
        mount: 'Castelo Araluen',
        arsenal: 'Lâmina Militar & Rede de Conspiradores',
        skill1: ['Golpe Político', 93],
        skill2: ['Combate Corpo a Corpo', 90],
        bio: 'Comandante traidor que tramou revogar a sucessão feminina ao trono de Araluen em O Clã da Raposa Vermelha e Duelo em Araluen.',
    },
    {
        group: 'villains',
        name: 'Arazan',
        img: 'https://lh3.googleusercontent.com/aida-public/AB6AXuC5ahMPtb3P0nLug-XGkIMmE50zcUwFCAD0xCq1w5W0PNUPRjIMzuT084f_bWbr4SJGXn7o0fwJIpPM3X6aXzgWnO0nhRFw_pldDO2AKDCxbJUu6zPq_kAfQfNaUbShOy1ytNJ0l3rc5S5gc92XpKOHYz2p4vT1K95n4gUogDKOyVFIBqRcr3VpUUvHrChxN7FounhhmCxJuWu81AdfTsDZwUGJoIeWyQhDNx76boU',
        title: 'Feiticeira Sombria • Os Lobos de Arazan',
        badge: 'Ocultismo',
        mentor: 'Magia Antiga da Hibérnia',
        mount: 'Matilha de Lobos Gigantes',
        arsenal: 'Rituais Sombrios, Lobos & Wargals',
        skill1: ['Controle de Feras', 96],
        skill2: ['Terror & Emboscada', 92],
        bio: 'Sacerdotisa exilada que comanda lobos gigantes e desafia o ceticismo de Will Treaty e Maddie em Araluen.',
    },
];

const groupedCharacters = computed(() => {
    const q = searchQuery.value.trim().toLowerCase();
    return characterGroups
        .filter((g) => activeGroup.value === 'all' || g.id === activeGroup.value)
        .map((g) => ({
            ...g,
            items: characters.filter((c) => {
                if (c.group !== g.id) return false;
                if (!q) return true;
                return `${c.name} ${c.title} ${c.badge} ${c.bio} ${c.arsenal}`.toLowerCase().includes(q);
            }),
        }))
        .filter((g) => g.items.length > 0);
});

const groupCount = (id) => {
    if (id === 'all') return characters.length;
    return characters.filter((c) => c.group === id).length;
};

const handleImgError = (event, char) => {
    if (char.fallbackImg && event.target.src !== char.fallbackImg) {
        event.target.src = char.fallbackImg;
    }
};

const spheres = [
    { name: 'Corpo de Arqueiros', tag: 'Inteligência', icon: 'forest', members: ['Will Treaty', "Halt O'Carrick", 'Crowley Meratyn', 'Gilan', 'Maddie Altman'] },
    { name: 'Coroa & Cavalaria', tag: 'Força & Trono', icon: 'shield', members: ['Rei Duncan', 'Sir Horace Altman', 'Princesa Cassandra', 'Barão Arald', 'Lady Alyss'] },
    { name: 'Aliados & Escândia', tag: 'Tratados', icon: 'sailing', members: ['Oberjarl Erak', 'Hal Mikkelson', 'Malcolm', 'Wakir Selethen'] },
    { name: 'Vilões & Ameaças', tag: 'Antagonistas', icon: 'skull', members: ['Barão Morgarath', 'Tennyson', 'Sir Keren', 'Capitão Zavac', 'Dimon & Arazan'] },
];
</script>

<template>
    <Head title="Personagens & Linhagens" />
    <AppLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col gap-12">
            <!-- Header -->
            <section class="rounded-2xl bg-surface-container-lowest border border-outline-variant/20 p-8 sm:p-10 shadow-xl">
                <span class="text-xs font-bold uppercase tracking-widest text-primary">Registros Heráldicos • Feudo de Redmont</span>
                <h1 class="font-serif text-4xl font-bold text-on-surface mt-1">Personagens, Linhagens &amp; Alianças</h1>
                <p class="text-sm text-on-surface-variant mt-2 max-w-3xl">
                    Fichas oficiais com barras de perícias táticas e mapeamento das 4 esferas de soberania que sustentam a paz nos 50 Feudos de Araluen.
                </p>
            </section>

            <!-- 4 Spheres Interactive Diagram -->
            <section class="flex flex-col gap-5">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-primary">Diagrama Estratégico Real</span>
                        <h2 class="font-serif text-3xl font-bold text-on-surface">As 4 Esferas de Soberania</h2>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Buscar personagem ou vilão..."
                            class="px-3.5 py-2 rounded-xl bg-surface-container border border-outline-variant/30 text-on-surface text-xs focus:outline-none focus:ring-1 focus:ring-primary"
                        />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">
                    <div v-for="sphere in spheres" :key="sphere.name" class="p-5 rounded-2xl bg-surface-container-low border border-outline-variant/20 flex flex-col gap-3">
                        <div class="flex items-center justify-between pb-2 border-b border-outline-variant/20">
                            <div class="flex items-center gap-2">
                                <span :class="['material-symbols-outlined', sphere.icon === 'skull' ? 'text-error' : 'text-primary']">{{ sphere.icon }}</span>
                                <h3 :class="['font-serif text-lg font-bold', sphere.icon === 'skull' ? 'text-error' : 'text-primary']">{{ sphere.name }}</h3>
                            </div>
                            <span :class="['text-[10px] font-bold uppercase px-2 py-0.5 rounded', sphere.icon === 'skull' ? 'bg-error-container text-error' : 'bg-secondary-container text-secondary']">{{ sphere.tag }}</span>
                        </div>
                        <ul class="flex flex-col gap-2">
                            <li v-for="m in sphere.members" :key="m" class="p-2.5 rounded-lg bg-surface-container text-xs font-semibold text-on-surface">
                                {{ m }}
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

            <!-- Filtros de Grupos de Personagens -->
            <section class="flex flex-col gap-8">
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-secondary">Arquivo de Honra &amp; Dossiê de Ameaças</span>
                        <h2 class="font-serif text-3xl font-bold text-on-surface">Fichas Oficiais Organizadas por Grupo</h2>
                    </div>
                    <div class="flex flex-wrap gap-1.5 bg-surface-container-low border border-outline-variant/20 p-1.5 rounded-xl self-start lg:self-auto">
                        <button
                            type="button"
                            @click="activeGroup = 'all'"
                            :class="['px-3.5 py-2 rounded-lg text-xs font-bold transition-colors', activeGroup === 'all' ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:text-on-surface']"
                        >
                            Todos ({{ groupCount('all') }})
                        </button>
                        <button
                            v-for="g in characterGroups"
                            :key="g.id"
                            type="button"
                            @click="activeGroup = g.id"
                            :class="[
                                'px-3.5 py-2 rounded-lg text-xs font-bold transition-colors',
                                activeGroup === g.id
                                    ? (g.tone === 'error' ? 'bg-error-container text-error' : 'bg-primary text-on-primary')
                                    : 'text-on-surface-variant hover:text-on-surface'
                            ]"
                        >
                            {{ g.title.split(' ')[0] === 'Grandes' ? 'Vilões' : g.title.split(',')[0] }} ({{ groupCount(g.id) }})
                        </button>
                    </div>
                </div>

                <!-- Grupos Renderizados -->
                <div v-for="group in groupedCharacters" :key="group.id" class="flex flex-col gap-5">
                    <div
                        :class="[
                            'p-5 rounded-2xl border flex flex-col sm:flex-row sm:items-center justify-between gap-3',
                            group.tone === 'error'
                                ? 'bg-error-container/20 border-error/30'
                                : 'bg-surface-container-low border-outline-variant/20'
                        ]"
                    >
                        <div class="flex items-center gap-3.5">
                            <div
                                :class="[
                                    'w-11 h-11 rounded-xl flex items-center justify-center shrink-0',
                                    group.tone === 'error' ? 'bg-error-container text-error' : 'bg-secondary-container text-primary'
                                ]"
                            >
                                <span class="material-symbols-outlined text-2xl">{{ group.icon }}</span>
                            </div>
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 :class="['font-serif text-2xl font-bold', group.tone === 'error' ? 'text-error' : 'text-primary']">
                                        {{ group.title }}
                                    </h3>
                                    <span
                                        :class="[
                                            'px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider',
                                            group.tone === 'error' ? 'bg-error-container text-error' : 'bg-surface-container-highest text-secondary'
                                        ]"
                                    >
                                        {{ group.badge }} • {{ group.items.length }}
                                    </span>
                                </div>
                                <p class="text-xs text-on-surface-variant mt-0.5">{{ group.desc }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <article
                            v-for="char in group.items"
                            :key="char.name"
                            :class="[
                                'rounded-2xl bg-surface-container border overflow-hidden flex flex-col justify-between transition-colors',
                                group.tone === 'error' ? 'border-error/30 hover:border-error/60' : 'border-outline-variant/25 hover:border-primary/50'
                            ]"
                        >
                            <div class="relative h-80 w-full overflow-hidden bg-surface-container-highest">
                                <img
                                    :src="char.img"
                                    :alt="char.name"
                                    @error="handleImgError($event, char)"
                                    class="w-full h-full object-cover object-top"
                                />
                                <div class="absolute inset-x-0 bottom-0 bg-surface-container/95 border-t border-outline-variant/20 px-4 py-3">
                                    <span :class="['text-[11px] uppercase tracking-wider font-bold block', group.tone === 'error' ? 'text-error' : 'text-primary']">{{ char.title }}</span>
                                    <h4 class="font-serif text-xl font-bold text-on-surface leading-tight">{{ char.name }}</h4>
                                </div>
                                <span
                                    :class="[
                                        'absolute top-3 right-3 px-2.5 py-1 rounded text-[10px] font-bold uppercase border border-outline-variant/25',
                                        group.tone === 'error' ? 'bg-error-container text-error' : 'bg-secondary-container text-primary'
                                    ]"
                                >
                                    {{ char.badge }}
                                </span>
                            </div>
                            <div class="p-6 flex flex-col justify-between gap-4 flex-1">
                                <div class="flex flex-col gap-3">
                                    <p class="text-xs text-on-surface-variant leading-relaxed">{{ char.bio }}</p>
                                    <div class="p-3 rounded-xl bg-surface-container-low text-xs flex flex-col gap-1.5">
                                        <div class="flex justify-between gap-2"><span class="text-outline">Vínculo/Origem:</span><span class="text-on-surface font-semibold text-right">{{ char.mentor }}</span></div>
                                        <div class="flex justify-between gap-2"><span class="text-outline">Montaria/Base:</span><span class="text-primary font-semibold text-right">{{ char.mount }}</span></div>
                                        <div class="flex justify-between gap-2"><span class="text-outline">Arsenal:</span><span class="text-on-surface text-right">{{ char.arsenal }}</span></div>
                                    </div>
                                </div>

                                <div class="flex flex-col gap-2 pt-2">
                                    <div>
                                        <div class="flex justify-between text-[11px] font-semibold mb-1">
                                            <span class="text-on-surface-variant">{{ char.skill1[0] }}</span>
                                            <span :class="group.tone === 'error' ? 'text-error' : 'text-secondary'">{{ char.skill1[1] }}%</span>
                                        </div>
                                        <div class="w-full bg-surface-container-highest h-1.5 rounded-full overflow-hidden">
                                            <div :class="['h-full rounded-full', group.tone === 'error' ? 'bg-error' : 'bg-secondary']" :style="{ width: `${char.skill1[1]}%` }"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex justify-between text-[11px] font-semibold mb-1">
                                            <span class="text-on-surface-variant">{{ char.skill2[0] }}</span>
                                            <span class="text-primary">{{ char.skill2[1] }}%</span>
                                        </div>
                                        <div class="w-full bg-surface-container-highest h-1.5 rounded-full overflow-hidden">
                                            <div class="bg-primary h-full rounded-full" :style="{ width: `${char.skill2[1]}%` }"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            <!-- SEÇÃO: Árvore Genealógica Real (Trono de Carvalho) -->
            <section class="rounded-2xl bg-surface-container-low border border-outline-variant/20 p-6 sm:p-8 shadow-xl flex flex-col gap-6">
                <div class="flex items-center justify-between flex-wrap gap-2">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-primary">Sangue &amp; Coroa</span>
                        <h2 class="font-serif text-3xl font-bold text-on-surface">A Linhagem Real do Trono de Carvalho</h2>
                    </div>
                    <span class="px-3 py-1 rounded bg-surface-container-high text-primary text-[11px] font-bold uppercase tracking-wider">Casa de Araluen</span>
                </div>
                <div class="flex flex-col gap-4 pl-2">
                    <div class="flex items-center gap-4">
                        <div class="w-11 h-11 rounded-full bg-surface-container-high text-primary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined">crown</span>
                        </div>
                        <div class="flex-1 p-3.5 rounded-xl bg-surface-container">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-sm text-on-surface">Rei Duncan de Araluen</span>
                                <span class="text-[11px] font-bold text-primary">Monarca Soberano</span>
                            </div>
                            <p class="text-xs text-on-surface-variant mt-0.5">Líder justo durante a Grande Guerra contra Morgarath e aliado vital do Corpo de Arqueiros.</p>
                        </div>
                    </div>
                    <div class="ml-5 w-0.5 h-5 bg-surface-container-highest"></div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 ml-3">
                        <div class="p-3.5 rounded-xl bg-surface-container flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-primary/15 text-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-base">shield_person</span>
                            </div>
                            <div>
                                <span class="text-sm font-bold text-on-surface block">Princesa Cassandra</span>
                                <span class="text-[11px] text-on-surface-variant">Herdeira e Regente (Evanlyn)</span>
                            </div>
                        </div>
                        <div class="p-3.5 rounded-xl bg-surface-container flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-secondary-container text-secondary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-base">swords</span>
                            </div>
                            <div>
                                <span class="text-sm font-bold text-on-surface block">Sir Horace Altman</span>
                                <span class="text-[11px] text-on-surface-variant">Cavaleiro da Folha de Carvalho</span>
                            </div>
                        </div>
                    </div>
                    <div class="ml-5 w-0.5 h-5 bg-surface-container-highest"></div>
                    <div class="flex items-center gap-4">
                        <div class="w-11 h-11 rounded-full bg-secondary-container text-secondary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined">flare</span>
                        </div>
                        <div class="flex-1 p-3.5 rounded-xl bg-surface-container">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-sm text-on-surface">Princesa Madelyn (Maddie)</span>
                                <span class="text-[11px] font-bold text-secondary">1ª Arqueira de Araluen</span>
                            </div>
                            <p class="text-xs text-on-surface-variant mt-0.5">Filha de Cassandra e Horace. Rompeu séculos de tradição como aprendiz de Will Treaty.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SEÇÃO: A Linhagem dos Pôneis Rangers (Tug, Abelard, Bumper) -->
            <section class="rounded-2xl bg-surface-container-low border border-outline-variant/20 p-6 sm:p-8 shadow-xl">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-5 rounded-xl overflow-hidden h-72 bg-surface-container-lowest border border-outline-variant/25 relative">
                        <img
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuD2br8a_H9ik2Ex7t2w_4VXpiWgjWoDYqPC5J3G9PuxhYRyIALa_bZpDIi0M27h_FTedzUlGJgVroQxVtK91d3XxdeF6BZx1J9gzIk_NkAmVhdsbs7G-GCqN-K1LwRgQp1RxDhprxHdwU3NRVc0Vo0WbFSvGiBENm5oBMWSe0FDAPPNpOfQS3eIxJB20uTaoU9CfCfmMtsFawbZwroEVaoYtRS_caCC1PHVGLvEVO4"
                            alt="Pôneis Rangers: Tug, Abelard e Bumper"
                            class="w-full h-full object-cover"
                        />
                        <span class="absolute bottom-3 left-3 bg-surface-container-lowest border border-outline-variant/30 px-3 py-1 rounded text-primary text-xs font-bold">
                            Tug • Abelard • Bumper
                        </span>
                    </div>
                    <div class="lg:col-span-7 flex flex-col gap-4">
                        <div class="flex items-center gap-2 text-primary text-xs font-bold uppercase tracking-widest">
                            <span class="material-symbols-outlined text-lg">pets</span>
                            <span>Os Verdadeiros Heróis Silenciosos</span>
                        </div>
                        <h2 class="font-serif text-3xl font-bold text-on-surface">
                            A Linhagem dos Pôneis Rangers: Coragem, Senha • “Posso?”
                        </h2>
                        <p class="text-sm text-on-surface-variant leading-relaxed">
                            Criados e treinados pelo experiente Velho Bob nas colinas do Feudo de Redmont, os pôneis rangers são pequenos, robustos e dotados de uma resistência inigualável. Nenhum cavalo de batalha consegue superá-los em perseguições de longa distância.
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-1">
                            <div class="p-4 rounded-xl bg-surface-container flex flex-col gap-1">
                                <span class="font-serif text-lg font-bold text-primary">Tug (Puxador)</span>
                                <span class="text-[11px] text-outline font-semibold">Pônei de Will</span>
                                <span class="text-xs text-on-surface-variant">Senha sussurrada: <em class="text-primary font-semibold">“Posso?”</em>. Tira montarias inimigas de combate no coice.</span>
                            </div>
                            <div class="p-4 rounded-xl bg-surface-container flex flex-col gap-1">
                                <span class="font-serif text-lg font-bold text-secondary">Abelard</span>
                                <span class="text-[11px] text-outline font-semibold">Pônei de Halt</span>
                                <span class="text-xs text-on-surface-variant">Senha: <em class="text-secondary font-semibold">“Permite-me?”</em>. Tão reservado e perspicaz quanto o próprio dono.</span>
                            </div>
                            <div class="p-4 rounded-xl bg-surface-container flex flex-col gap-1">
                                <span class="font-serif text-lg font-bold text-tertiary">Bumper</span>
                                <span class="text-[11px] text-outline font-semibold">Pônei de Maddie</span>
                                <span class="text-xs text-on-surface-variant">Astuto e brincalhão, aprendeu a acompanhar as exigências da primeira aprendiz mulher.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SEÇÃO: O Juramento Solene da Ordem dos Arqueiros -->
            <section class="rounded-2xl bg-surface-container-lowest border border-outline-variant/25 p-8 sm:p-14 text-center shadow-2xl flex flex-col items-center gap-6">
                <div class="w-14 h-14 rounded-xl bg-secondary-container text-primary flex items-center justify-center shadow-lg">
                    <span class="material-symbols-outlined text-3xl">park</span>
                </div>
                <div class="flex flex-col items-center gap-2">
                    <span class="text-xs font-bold uppercase tracking-widest text-primary">Liturgia da Folha de Bronze, Prata e Ouro</span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-on-surface">O Juramento Solene da Ordem dos Arqueiros</h2>
                    <span class="w-20 h-[2px] bg-primary mt-1"></span>
                </div>
                <div class="max-w-3xl w-full p-8 rounded-2xl bg-surface-container-low border border-outline-variant/20 flex flex-col gap-5">
                    <p class="font-serif text-xl italic text-on-surface leading-relaxed">
                        “Nós somos os olhos que observam sem serem vistos. Os passos que caminham sobre as folhas secas sem quebrar um ramo. A flecha que silencia a injustiça nas sombras dos cinquenta feudos.”
                    </p>
                    <p class="text-sm text-on-surface-variant leading-relaxed">
                        “Juramos fidelidade ao Rei Duncan, ao povo indefeso e à memória dos que partiram na floresta. Não buscamos aclamação dos salões, nem o ouro dos banquetes: a nossa recompensa é o silêncio da noite segura.”
                    </p>
                    <div class="pt-3 flex items-center justify-center gap-8">
                        <div class="flex flex-col items-center">
                            <span class="material-symbols-outlined text-primary text-2xl">verified</span>
                            <span class="text-[10px] font-bold text-primary uppercase tracking-widest mt-1">Vigilância</span>
                        </div>
                        <div class="w-px h-8 bg-outline-variant/40"></div>
                        <div class="flex flex-col items-center">
                            <span class="material-symbols-outlined text-secondary text-2xl">shield</span>
                            <span class="text-[10px] font-bold text-secondary uppercase tracking-widest mt-1">Lealdade</span>
                        </div>
                        <div class="w-px h-8 bg-outline-variant/40"></div>
                        <div class="flex flex-col items-center">
                            <span class="material-symbols-outlined text-tertiary text-2xl">auto_stories</span>
                            <span class="text-[10px] font-bold text-tertiary uppercase tracking-widest mt-1">Tradição</span>
                        </div>
                    </div>
                </div>
                <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                    <Link href="/livros" class="px-6 py-3 rounded-lg bg-primary text-on-primary text-xs font-bold hover:bg-primary-fixed-dim inline-flex items-center gap-2">
                        <span class="material-symbols-outlined text-base">menu_book</span>
                        Acessar Cronologia de Batalhas
                    </Link>
                    <Link href="/forum/novo" class="px-6 py-3 rounded-lg bg-surface-container-high text-on-surface hover:bg-surface-bright text-xs font-bold inline-flex items-center gap-2">
                        <span class="material-symbols-outlined text-base">forum</span>
                        Registrar Relato de Fã na Tenda
                    </Link>
                </div>
            </section>
        </div>
    </AppLayout>
</template>
