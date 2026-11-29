<?php

namespace Database\Seeders;

use App\Models\DownloadResource;
use App\Models\ForumCategory;
use App\Models\ForumReply;
use App\Models\ForumTopic;
use App\Models\MemorialTribute;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $crowley = User::updateOrCreate(
            ['email_hash' => User::blindIndex('crowley@araluen.org')],
            [
                'name' => 'Arquivista Crowley',
                'username' => 'crowley',
                'email' => 'crowley@araluen.org',
                'password' => Hash::make('araluen123'),
                'fief' => 'Castelo de Araluen',
                'rank' => 'gold',
                'bio' => 'Comandante do Corpo de Arqueiros e guardião dos registros dos 50 Feudos.',
            ]
        );

        $halt = User::updateOrCreate(
            ['email_hash' => User::blindIndex('halt@redmont.org')],
            [
                'name' => "Halt_O'Carrick",
                'username' => 'halt',
                'email' => 'halt@redmont.org',
                'password' => Hash::make('araluen123'),
                'fief' => 'Feudo de Redmont',
                'rank' => 'gold',
                'bio' => 'Veterano de Hackham Heath. Apreciador de café forte e silêncio tático.',
            ]
        );

        $will = User::updateOrCreate(
            ['email_hash' => User::blindIndex('will@redmont.org')],
            [
                'name' => 'Will_Treaty',
                'username' => 'will',
                'email' => 'will@redmont.org',
                'password' => Hash::make('araluen123'),
                'fief' => 'Feudo de Seacliff',
                'rank' => 'silver',
                'bio' => 'Arqueiro Titular, Folha de Prata, parceiro de Puxador.',
            ]
        );

        $maddie = User::updateOrCreate(
            ['email_hash' => User::blindIndex('maddie@araluen.org')],
            [
                'name' => 'Maddie_Altman',
                'username' => 'maddie',
                'email' => 'maddie@araluen.org',
                'password' => Hash::make('araluen123'),
                'fief' => 'Castelo Real',
                'rank' => 'bronze',
                'bio' => 'Primeira aprendiz do Corpo de Arqueiros.',
            ]
        );

        $categories = [
            // Grupo 1: Crônicas do Reino & Livros (1 a 14)
            [
                'name' => 'Discussão dos Livros Canônicos (Ruínas de Gorlan ao Livro 14)',
                'slug' => 'livros-canone',
                'group_name' => 'Crônicas do Reino & Livros (1 a 14)',
                'badge_label' => 'Cânone Oficial • John Flanagan',
                'icon' => 'menu_book',
                'description' => 'Debates aprofundados sobre a jornada de Will Treaty, os ensinamentos de Halt e os confrontos contra Morgarath.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Teorias & Pergaminhos Secretos',
                'slug' => 'teorias-debates',
                'group_name' => 'Crônicas do Reino & Livros (1 a 14)',
                'badge_label' => 'Cânone Oficial • John Flanagan',
                'icon' => 'lightbulb',
                'description' => 'Mistérios não resolvidos de Araluen, conspirações de Morgarath, linhagem de Clonmel e profecias dos Arqueiros Reais.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Spin-offs & Originais da Austrália: The Royal Ranger e Brotherband',
                'slug' => 'spinoffs-australia',
                'group_name' => 'Crônicas do Reino & Livros (1 a 14)',
                'badge_label' => 'Cânone Oficial • John Flanagan',
                'icon' => 'explore',
                'description' => 'As aventuras de Maddie como primeira aprendiz, Hal Mikkelson, os Garças e os mares revoltos de Skandia.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Adaptação Cinematográfica & Séries',
                'slug' => 'noticias-edicoes',
                'group_name' => 'Crônicas do Reino & Livros (1 a 14)',
                'badge_label' => 'Cânone Oficial • John Flanagan',
                'icon' => 'movie',
                'description' => 'Notícias da produção, elenco dos sonhos, novidades da Editora Fundamento e expectativas para o live-action.',
                'sort_order' => 4,
            ],
            // Grupo 2: A Távola dos Arqueiros & Personagens
            [
                'name' => 'Will Treaty, Halt & Os 50 Feudos de Araluen',
                'slug' => 'will-halt-feudos',
                'group_name' => 'A Távola dos Arqueiros & Personagens',
                'badge_label' => 'Figuras Históricas de Araluen',
                'icon' => 'person_shield',
                'description' => 'Espaço dedicado à evolução de Will, às sagazes frases de Halt, Crowley, Gilan e a distribuição dos feudos.',
                'sort_order' => 5,
            ],
            [
                'name' => 'Sir Horace, A Cavalaria e O Trono Real',
                'slug' => 'cavalaria-trono',
                'group_name' => 'A Távola dos Arqueiros & Personagens',
                'badge_label' => 'Figuras Históricas de Araluen',
                'icon' => 'shield',
                'description' => 'O Cavaleiro da Folha de Carvalho, Rei Duncan, Princesa Cassandra (Evanlyn) e as táticas militares dos nobres.',
                'sort_order' => 6,
            ],
            [
                'name' => 'Skandianos, Nihon-Ja e Reinos Vizinhos',
                'slug' => 'reinos-vizinhos',
                'group_name' => 'A Távola dos Arqueiros & Personagens',
                'badge_label' => 'Figuras Históricas de Araluen',
                'icon' => 'public',
                'description' => 'A honra viking de Erak e Svengal, o código guerreiro de Nihon-Ja e as fronteiras de Celtica, Hibernia e Arrida.',
                'sort_order' => 7,
            ],
            [
                'name' => 'Cavalos de Patrulha (Puxador, Abelard) & Táticas de Campo',
                'slug' => 'cavalos-taticas',
                'group_name' => 'A Távola dos Arqueiros & Personagens',
                'badge_label' => 'Figuras Históricas de Araluen',
                'icon' => 'pets',
                'description' => 'Treinamento dos pôneis com Velho Bob, senhas secretas, arco longo, faca saxônica e sobrevivência florestal.',
                'sort_order' => 8,
            ],
            // Grupo 3: Oficina da Ordem & Criação (RPG & Artes)
            [
                'name' => 'Sistema de RPG Araluen & Criação de Fichas',
                'slug' => 'rpg-fanfics',
                'group_name' => 'Oficina da Ordem & Criação (RPG & Artes)',
                'badge_label' => 'Comunidade Criativa',
                'icon' => 'casino',
                'description' => 'Regras caseiras (D&D 5e / Tormenta20 / Sistema Próprio Ranger), fichas de arqueiros novatos e mesas virtuais.',
                'sort_order' => 9,
            ],
            [
                'name' => 'Fanfics & Contos da Fogueira',
                'slug' => 'fanfics-contos',
                'group_name' => 'Oficina da Ordem & Criação (RPG & Artes)',
                'badge_label' => 'Comunidade Criativa',
                'icon' => 'edit_note',
                'description' => 'Histórias originais escritas pela comunidade, crônicas não contadas do Corpo de Arqueiros e universos alternativos.',
                'sort_order' => 10,
            ],
            [
                'name' => 'Fanarts, Ilustrações e Cosplay dos Arqueiros',
                'slug' => 'fanarts-cosplay',
                'group_name' => 'Oficina da Ordem & Criação (RPG & Artes)',
                'badge_label' => 'Comunidade Criativa',
                'icon' => 'palette',
                'description' => 'Mostre sua capa mosqueada, arcos artesanais, pinturas digitais e fotografias de cosplay em eventos.',
                'sort_order' => 11,
            ],
            // Grupo 4: Tributo ao Mestre Criador & Eventos
            [
                'name' => 'Memorial John Flanagan — O Livro de Ouro dos Arqueiros',
                'slug' => 'memorial-flanagan',
                'group_name' => 'Tributo ao Mestre Criador & Eventos',
                'badge_label' => 'Homenagens & Encontros',
                'icon' => 'favorite',
                'description' => 'Espaço perpétuo de agradecimento ao criador do nosso universo favorito. Deixe sua mensagem ao mestre da fantasia.',
                'sort_order' => 12,
            ],
            [
                'name' => 'Clube de Leitura & Encontros de Fãs (Brasil & Portugal)',
                'slug' => 'clube-de-leitura',
                'group_name' => 'Tributo ao Mestre Criador & Eventos',
                'badge_label' => 'Homenagens & Encontros',
                'icon' => 'event',
                'description' => 'Releituras guiadas, caravanas para bienais do livro, oficinas de arquearia tradicional e encontros da comunidade.',
                'sort_order' => 13,
            ],
        ];

        $catModels = [];
        foreach ($categories as $cat) {
            $catModels[$cat['slug']] = ForumCategory::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        $topics = [
            [
                'category_id' => $catModels['memorial-flanagan']->id,
                'user_id' => $crowley->id,
                'title' => 'Tributo Oficial a John Flanagan — Mensagens da Comunidade Brasileira e Vigília dos Leitores',
                'slug' => 'tributo-oficial-john-flanagan',
                'body' => "Deixe seu relato sobre como a saga de Will, Halt, Alyss e Horace transformou sua paixão por literatura.\n\n> \"Um arqueiro não se torna invisível por magia, mas por quietude, atenção e paciência com a terra sob suas botas.\"\n\nEstamos reunindo as homenagens da comunidade brasileira e portuguesa no **Livro de Ouro** para manter acesa a fogueira de Araluen.",
                'fief_origin' => 'Castelo de Araluen',
                'book_ref' => 'Geral / Toda a Saga',
                'is_pinned' => true,
                'is_canon_research' => true,
                'views_count' => 8940,
                'likes_count' => 482,
            ],
            [
                'category_id' => $catModels['teorias-debates']->id,
                'user_id' => $will->id,
                'title' => 'A real linhagem do Príncipe Halt e o conflito de sucessão em Clonmel',
                'slug' => 'linhagem-principe-halt-clonmel',
                'body' => "Revisitando os eventos de **[Livro 8, Cap. 12]** (*Os Reis de Clonmel*), fica evidente que Halt escolheu o silêncio de Araluen à coroa de Hibernia.\n\n### Pontos para debate\n- Como vocês interpretam o confronto psicológico final com Ferris?\n- Se Halt tivesse permanecido em Clonmel, o Corpo de Arqueiros teria sobrevivido a Morgarath?",
                'fief_origin' => 'Feudo de Norgate',
                'book_ref' => 'Livro 8: Reis de Clonmel',
                'has_spoiler' => true,
                'is_canon_research' => true,
                'views_count' => 1412,
                'likes_count' => 134,
            ],
            [
                'category_id' => $catModels['rpg-fanfics']->id,
                'user_id' => $halt->id,
                'title' => 'Adaptação do Sistema de Combate com Arco Longo e Faca Saxônica para D&D 5e e Tormenta20',
                'slug' => 'sistema-combate-arco-longo-rpg',
                'body' => "Desenvolvi uma tabela de disparos rápidos por turno inspirada na cadência lendária de Halt (duas flechas em meio segundo) e no duplo saque com faca saxônica + faca de arremesso.\n\n### Mecânica proposta\n1. **Disparo Rápido:** penalidade de -2 no ataque para disparar duas flechas na mesma ação.\n2. **Capa Camuflada:** vantagem em testes de Furtividade em terreno florestal quando imóvel.",
                'fief_origin' => 'Feudo de Redmont',
                'book_ref' => 'Livro 1: Ruínas de Gorlan',
                'is_fanwork' => true,
                'views_count' => 980,
                'likes_count' => 92,
            ],
            [
                'category_id' => $catModels['clube-de-leitura']->id,
                'user_id' => $maddie->id,
                'title' => 'Releitura Conjunta: Livro 4 — Folha de Carvalho (A Batalha contra os Temujai)',
                'slug' => 'releitura-livro-4-folha-de-carvalho',
                'body' => "Debate desta semana sobre a estratégia dos arqueiros de Oberjarl Erak contra os cavaleiros Temujai e a primeira formação em linha defensiva coordenada por Will.\n\nQual momento dessa batalha mais marcou vocês?",
                'fief_origin' => 'Fronteira de Skandia',
                'book_ref' => 'Livro 4: Folha de Carvalho',
                'has_spoiler' => true,
                'views_count' => 2310,
                'likes_count' => 176,
            ],
            [
                'category_id' => $catModels['noticias-edicoes']->id,
                'user_id' => $will->id,
                'title' => 'Guia de conservação das capas clássicas da Editora Fundamento vs edições Penguin AU',
                'slug' => 'guia-capas-fundamento-vs-penguin',
                'body' => "Comparativo detalhado entre o acabamento das 14 edições brasileiras da **Editora Fundamento** e os volumes originais da **Penguin Random House Austrália** (*The Royal Ranger* e *Brotherband*).",
                'fief_origin' => 'Feudo de Seacliff',
                'book_ref' => 'Geral / Colecionismo',
                'is_canon_research' => true,
                'views_count' => 1150,
                'likes_count' => 88,
            ],
        ];

        foreach ($topics as $topicData) {
            $topic = ForumTopic::updateOrCreate(
                ['slug' => $topicData['slug']],
                array_merge($topicData, ['last_replied_at' => now()->subMinutes(rand(10, 300))])
            );

            if ($topic->replies()->count() === 0) {
                ForumReply::create([
                    'topic_id' => $topic->id,
                    'user_id' => $halt->id,
                    'body' => 'Excelente registro de campo. Lembre-se de sempre conferir o vento lateral antes de tirar conclusões apressadas — e de manter o café quente.',
                    'likes_count' => 18,
                ]);

                ForumReply::create([
                    'topic_id' => $topic->id,
                    'user_id' => $maddie->id,
                    'body' => 'Acompanho demais esse tema! Releitura obrigatória para quem quer entender cada detalhe dos 50 Feudos.',
                    'likes_count' => 9,
                ]);
            }
        }

        $tributes = [
            [
                'author_name' => 'Tiago Cavalheiro',
                'fief_label' => 'Feudo de Redmont',
                'location' => 'São Paulo, Brasil',
                'message' => 'Eu tinha 11 anos quando peguei Ruínas de Gorlan na biblioteca da escola. Will e Halt me deram a convicção de que inteligência e postura valem infinitamente mais do que intimidação. Obrigado, John, por ter sido meu mentor invisível.',
            ],
            [
                'author_name' => 'Mariana Resende',
                'fief_label' => 'Feudo de Caraway',
                'location' => 'Porto, Portugal',
                'message' => 'A saga de Rangers nos uniu como família. Li todos os 12 volumes em voz alta para meus dois filhos antes de dormirem. Que o descanso nas colinas verdes seja sereno, John.',
            ],
            [
                'author_name' => 'Gabriel Silveira',
                'fief_label' => 'Feudo de Norgate',
                'location' => 'Belo Horizonte, Brasil',
                'message' => 'A amizade entre Will e Horace me ensinou a perdoar e a enxergar além das aparências. E a relação com o cavalo Puxador me fez amar a natureza.',
            ],
        ];

        foreach ($tributes as $tribute) {
            MemorialTribute::firstOrCreate(
                ['author_name' => $tribute['author_name']],
                $tribute
            );
        }

        $downloads = [
            [
                'title' => 'Cartografia Oficial dos 50 Feudos',
                'slug' => 'cartografia-50-feudos-4k',
                'badge_label' => '4K UHD',
                'format_meta' => 'PDF • PNG',
                'file_size' => '48 MB',
                'icon' => 'map',
                'description' => 'Mapa topográfico restaurado em altíssima resolução com divisão dos feudos, cordilheiras de Celtica, rotas marinhas skandianas e castelos históricos.',
                'downloads_count' => 3420,
            ],
            [
                'title' => 'Sistema de RPG d20 Rangers',
                'slug' => 'sistema-rpg-d20-rangers',
                'badge_label' => 'Edição 2.4',
                'format_meta' => 'Manual PDF',
                'file_size' => '14 MB',
                'icon' => 'casino',
                'description' => 'Regras de combate furtivo, manobras com facas de arremesso, perícias com pôneis treinados e fichas editáveis prontas para imprimir.',
                'downloads_count' => 1940,
            ],
            [
                'title' => 'Wallpapers Ultra-Wide & Avatares 4K',
                'slug' => 'wallpapers-ultrawide-4k',
                'badge_label' => '18 Imagens',
                'format_meta' => 'Arquivo ZIP',
                'file_size' => '120 MB',
                'icon' => 'wallpaper',
                'description' => 'Ilustrações cinematográficas de paisagens de Araluen, castelos sob a neve, portos de Skandia e brasões vetoriais para perfis na comunidade.',
                'downloads_count' => 5110,
            ],
            [
                'title' => 'Guia Sonoro de Pronúncia Oficial',
                'slug' => 'guia-sonoro-pronuncia',
                'badge_label' => 'Guia de Áudio',
                'format_meta' => 'MP3 • 62 Faixas',
                'file_size' => '35 MB',
                'icon' => 'record_voice_over',
                'description' => 'Pronúncia canônica de nomes, feudos e termos de Araluen, Hibernia, Skandia, Arrida e Nihon-Ja compilada pelos arquivistas.',
                'downloads_count' => 1280,
            ],
        ];

        foreach ($downloads as $dl) {
            DownloadResource::updateOrCreate(['slug' => $dl['slug']], $dl);
        }
    }
}
