# FansRangers — Portal da Comunidade & Fórum de Araluen

Portal da comunidade brasileira e portuguesa dedicada ao universo de **Rangers: Ordem dos Arqueiros** (*John Flanagan*), construído com **Laravel + Inertia.js + Vue 3 + Tailwind CSS** em tema 100% escuro (*Floresta Noturna & Ouro*).

---

## Sumário

- [Funcionalidades](#funcionalidades)
- [Stack Tecnológica](#stack-tecnológica)
- [Pré-requisitos](#pré-requisitos)
- [Instalação com Docker (Recomendado)](#instalação-com-docker-recomendado)
- [Instalação Local (Sem Docker)](#instalação-local-sem-docker)
- [Configuração de Variáveis de Ambiente (.env)](#configuração-de-variáveis-de-ambiente-env)
- [Contas de Teste (Seeder)](#contas-de-teste-seeder)
- [Rotas Principais](#rotas-principais)
- [Estrutura do Projeto](#estrutura-do-projeto)
- [Comandos Úteis e Build de Produção](#comandos-úteis-e-build-de-produção)
- [Segurança e Criptografia](#segurança-e-criptografia)
- [Solução de Problemas Comuns](#solução-de-problemas-comuns)

---

## Funcionalidades

- **Portal de Araluen (`/`)**: Página inicial temática com mapa tático interativo dos feudos e destaques da comunidade.
- **Biblioteca & Progresso de Leitura (`/livros` e `/forum/minha-estante`)**: Catálogo completo da saga com modal detalhado por volume e acompanhamento individual ou em lote dos livros lidos.
- **Fórum da Comunidade (`/forum`)**:
  - 13 categorias organizadas em 4 grandes grupos (*Crônicas do Reino*, *A Távola dos Arqueiros*, *Oficina da Ordem — RPG & Artes* e *Tributo & Eventos*).
  - Criação de tópicos com marcação de **Spoiler**, **Pesquisa Canônica** e **Fanwork**.
  - Respostas, sistema de apoio/curtidas e patentes de arqueiro (**Folha de Bronze**, **Folha de Prata** e **Folha de Ouro**).
- **Memorial John Flanagan (`/autor`)**: Página tributo com o *Livro de Ouro* aberto para homenagens dos leitores.
- **Personagens (`/personagens`)**: Guia dos principais personagens e figuras históricas de Araluen.
- **Central de Downloads (`/downloads`)**: Mapas em 4K, manual de RPG d20, wallpapers e guia sonoro de pronúncia com contagem de downloads.
- **Autenticação & Recuperação de Senha**: Login por e-mail ou username, alistamento de novos arqueiros (`/alistamento`) e redefinição de senha via e-mail SMTP.

---

## Stack Tecnológica

| Camada | Tecnologias |
| --- | --- |
| **Backend** | PHP 8.2+ (Docker: PHP 8.3-FPM), Laravel (`^12.0 \| ^13.0`), Inertia.js v2 (`inertiajs/inertia-laravel`) |
| **Frontend** | Vue 3.5 (`<script setup>`), `@inertiajs/vue3` v2, Tailwind CSS 3.4, Vite 5.4 |
| **Banco de Dados** | MySQL 8.0 (padrão no Docker) ou SQLite (opcional no modo local) |
| **Infraestrutura** | Docker Compose (`app`, `nginx`, `vite`, `db`) |

---

## Pré-requisitos

### Para rodar com Docker (Recomendado)
- [Docker](https://www.docker.com/get-started) e **Docker Compose** (v2+)
- Git

### Para rodar localmente (Sem Docker)
- **PHP 8.2+** com extensões: `pdo`, `pdo_mysql` ou `pdo_sqlite`, `mbstring`, `exif`, `pcntl`, `bcmath`, `gd`, `zip`, `intl`
- **Composer 2+**
- **Node.js 20+** e **npm**
- **MySQL 8.0+** ou **SQLite**

---

## Instalação com Docker (Recomendado)

O ambiente Docker sobe automaticamente 4 serviços:
- **`fansrangers_app`**: PHP 8.3-FPM + Composer (instala `vendor/` automaticamente no primeiro start)
- **`fansrangers_nginx`**: Nginx servindo a aplicação na porta **`2800`**
- **`fansrangers_vite`**: Node 20 rodando `npm install`, build inicial e Vite HMR na porta **`5173`**
- **`fansrangers_db`**: MySQL 8.0 exposto na porta **`3307`** (evitando conflito com MySQL local na `3306`)

### Passo a passo

1. **Acesse a pasta do projeto:**
   ```bash
   cd fansrangers-portal
   ```

2. **Crie o arquivo `.env` a partir do modelo:**
   - **Windows (PowerShell / CMD):**
     ```powershell
     copy .env.example .env
     ```
   - **Linux / macOS:**
     ```bash
     cp .env.example .env
     ```

3. **Configure as senhas do banco no `.env`** antes de subir os containers (obrigatório para o MySQL inicializar corretamente):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=db
   DB_PORT=3306
   DB_DATABASE=fansrangers
   DB_USERNAME=rangers
   DB_PASSWORD=araluen_secret
   DB_ROOT_PASSWORD=root_secret
   ```

4. **Suba os containers com build:**
   ```bash
   docker compose up -d --build
   ```

5. **Gere a chave da aplicação (`APP_KEY`):**
   > **Importante:** execute este comando **antes** de rodar as migrations e o seeder, pois o sistema utiliza `APP_KEY` para gerar o índice criptográfico (*blind index*) de e-mail e username dos usuários.
   ```bash
   docker compose exec app php artisan key:generate
   ```

6. **Execute as migrations, popule o banco de dados e crie o link de storage:**
   ```bash
   docker compose exec app php artisan migrate --seed
   docker compose exec app php artisan storage:link
   ```

7. **Acesse no navegador:**
   - **Portal:** http://localhost:2800
   - **Vite HMR:** http://localhost:5173
   - **MySQL (cliente externo):** `127.0.0.1:3307`

---

## Instalação Local (Sem Docker)

1. **Acesse a pasta do projeto:**
   ```bash
   cd fansrangers-portal
   ```

2. **Instale as dependências PHP e JavaScript:**
   ```bash
   composer install
   npm install --legacy-peer-deps
   ```

3. **Crie o arquivo `.env`:**
   - **Windows:** `copy .env.example .env`
   - **Linux / macOS:** `cp .env.example .env`

4. **Configure o `.env` para uso local:**
   Ajuste `APP_URL` para a porta do servidor local e escolha entre **SQLite** (mais rápido) ou **MySQL**:

   - **Opção A — SQLite:**
     ```env
     APP_URL=http://127.0.0.1:8000
     DB_CONNECTION=sqlite
     ```
     Crie o arquivo do banco SQLite:
     - **Windows (PowerShell):** `New-Item -ItemType File -Path database/database.sqlite -Force`
     - **Linux / macOS:** `touch database/database.sqlite`

   - **Opção B — MySQL local:**
     ```env
     APP_URL=http://127.0.0.1:8000
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=fansrangers
     DB_USERNAME=seu_usuario
     DB_PASSWORD=sua_senha
     ```
     *(Certifique-se de que o banco `fansrangers` já foi criado no seu MySQL.)*

5. **Gere a chave da aplicação, rode migrations + seeder e crie o link de storage:**
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   ```

6. **Inicie os servidores de desenvolvimento (em 2 terminais separados):**
   ```bash
   # Terminal 1 — Backend Laravel
   php artisan serve

   # Terminal 2 — Frontend Vite / Vue 3
   npm run dev
   ```

7. **Acesse no navegador:** http://127.0.0.1:8000

---

## Configuração de Variáveis de Ambiente (`.env`)

| Variável | Descrição | Exemplo |
| --- | --- | --- |
| `APP_NAME` | Nome exibido na aplicação | `"FansRangers - Portal de Araluen"` |
| `APP_ENV` | Ambiente (`local` ou `production`) | `local` |
| `APP_KEY` | Chave de criptografia do Laravel (gerada via `key:generate`) | `base64:...` |
| `APP_DEBUG` | Exibe erros detalhados (`false` em produção) | `true` |
| `APP_URL` | URL base da aplicação | `http://localhost:2800` |
| `DB_CONNECTION` | Driver do banco (`mysql` ou `sqlite`) | `mysql` |
| `DB_HOST` | Host do banco (`db` no Docker, `127.0.0.1` local) | `db` |
| `DB_PORT` | Porta do MySQL | `3306` |
| `DB_DATABASE` | Nome do banco de dados | `fansrangers` |
| `DB_USERNAME` | Usuário do banco | `rangers` |
| `DB_PASSWORD` | Senha do banco | `sua_senha` |
| `DB_ROOT_PASSWORD` | Senha root do container MySQL (apenas Docker) | `sua_senha_root` |
| `SESSION_DRIVER` | Driver de sessão (padrão: `database`) | `database` |
| `FILESYSTEM_DISK` | Disco de arquivos públicos | `public` |
| `MAIL_MAILER` | Driver de e-mail (`smtp` em produção ou `log` em dev) | `smtp` |
| `MAIL_HOST` / `MAIL_PORT` | Servidor e porta SMTP para recuperação de senha | `smtp.seu-dominio.com.br` / `587` |
| `MAIL_USERNAME` / `MAIL_PASSWORD` | Credenciais SMTP | `contato@seu-dominio.com.br` |
| `MAIL_ENCRYPTION` | Criptografia SMTP (`tls` ou `ssl`) | `tls` |
| `MAIL_FROM_ADDRESS` / `MAIL_FROM_NAME` | Remetente padrão dos e-mails | `"contato@seu-dominio.com.br"` |

> **Dica para desenvolvimento sem SMTP:** altere `MAIL_MAILER=log` no `.env` para que os e-mails de recuperação de senha sejam gravados em `storage/logs/laravel.log`.

---

## Contas de Teste (Seeder)

O `DatabaseSeeder` cria 4 contas iniciais, 13 categorias de fórum, tópicos com respostas, homenagens no memorial e 4 pacotes na central de downloads.

**Senha padrão de todas as contas:** `araluen123`

| Nome | Username | E-mail | Feudo | Patente |
| --- | --- | --- | --- | --- |
| Arquivista Crowley | `crowley` | `crowley@araluen.org` | Castelo de Araluen | Folha de Ouro (Mestre) |
| Halt_O'Carrick | `halt` | `halt@redmont.org` | Feudo de Redmont | Folha de Ouro (Mestre) |
| Will_Treaty | `will` | `will@redmont.org` | Feudo de Seacliff | Folha de Prata (Arqueiro Titular) |
| Maddie_Altman | `maddie` | `maddie@araluen.org` | Castelo Real | Folha de Bronze (Aprendiz) |

*(O login aceita tanto o **e-mail** quanto o **username**.)*

---

## Rotas Principais

| Rota | Acesso | Descrição |
| --- | --- | --- |
| `/` | Público | Página inicial do Portal de Araluen |
| `/livros` | Público | Catálogo de livros da saga |
| `/autor` | Público | Memorial John Flanagan e mural de homenagens |
| `/personagens` | Público | Guia de personagens |
| `/downloads` | Público | Central de downloads (mapas, RPG, wallpapers, áudios) |
| `/forum` | Público | Listagem de categorias e tópicos do fórum |
| `/forum/topicos/{slug}` | Público | Visualização de tópico e respostas |
| `/forum/novo` | Autenticado | Criar novo tópico |
| `/forum/minha-estante` | Autenticado | Gerenciar progresso de leitura dos livros |
| `/alistamento` | Público | Cadastro de novo arqueiro |
| `/esqueci-senha` | Público | Solicitar link de recuperação de senha |
| `/redefinir-senha/{token}` | Público | Redefinir senha com token recebido por e-mail |

---

## Estrutura do Projeto

```text
fansrangers-portal/
├── app/
│   ├── Http/Controllers/      # AuthController, ForumController, PortalController
│   ├── Http/Middleware/       # HandleInertiaRequests
│   ├── Mail/                  # ResetPasswordMail
│   └── Models/                # User, ForumCategory, ForumTopic, ForumReply,
│                              # MemorialTribute, DownloadResource, UserBookProgress
├── database/
│   ├── migrations/            # Tabelas de usuários, fórum e portal
│   └── seeders/               # DatabaseSeeder (contas, categorias, tópicos, downloads)
├── docker/
│   ├── entrypoint.sh          # Permissões e composer install automático
│   ├── nginx/default.conf     # Configuração do servidor Nginx
│   └── php/local.ini          # Ajustes do PHP-FPM
├── resources/
│   ├── css/                   # Estilos globais e Tailwind
│   └── js/
│       ├── Components/        # AuthSidebarCard, BookModal, RankBadge, TacticalMap
│       ├── Layouts/           # AppLayout
│       ├── Pages/             # Home, Auth/*, Author/*, Books/*, Characters/*,
│       │                      # Downloads/*, Forum/*
│       └── data/              # booksCatalog.js
├── routes/
│   └── web.php                # Rotas web do portal, fórum e autenticação
├── Dockerfile                 # Imagem PHP 8.3-FPM Alpine
├── docker-compose.yml         # Orquestração app + nginx + vite + mysql
├── composer.json              # Dependências PHP / Laravel
├── package.json               # Dependências Vue 3 / Vite / Tailwind
└── .env.example               # Modelo de variáveis de ambiente
```

---

## Comandos Úteis e Build de Produção

### Com Docker
```bash
# Ver status e logs dos containers
docker compose ps
docker compose logs -f

# Resetar banco de dados e repopular com o seeder
docker compose exec app php artisan migrate:fresh --seed

# Limpar caches de configuração, rotas e views
docker compose exec app php artisan optimize:clear

# Gerar build de produção dos assets (Vue + Tailwind)
docker compose exec vite npm run build

# Parar os containers
docker compose down

# Parar e remover volumes (apaga banco MySQL, vendor e node_modules dos volumes)
docker compose down -v
```

### Sem Docker (Local)
```bash
# Resetar banco e repopular
php artisan migrate:fresh --seed

# Limpar caches
php artisan optimize:clear

# Build de produção do frontend
npm run build

# Formatação de código PHP (Laravel Pint)
./vendor/bin/pint
```

---

## Segurança e Criptografia

- Os campos `email` e `username` da tabela `users` são armazenados **criptografados** em banco de dados (`encrypted` cast do Laravel).
- Para permitir login e validação de unicidade sem expor texto plano no banco, o modelo `User` gera índices determinísticos **HMAC-SHA256** (`email_hash` e `username_hash`) derivados da `APP_KEY`.
- Tokens de redefinição de senha são armazenados com hash e expiram automaticamente após **60 minutos**.
- **Atenção:** nunca altere `APP_KEY` em produção sem migrar os dados criptografados e recalcular os hashes, caso contrário os usuários existentes não conseguirão autenticar.

---

## Solução de Problemas Comuns

- **Container `fansrangers_db` não fica saudável (`unhealthy`):**
  Verifique se `DB_PASSWORD` e `DB_ROOT_PASSWORD` estão preenchidos no `.env`. Caso tenha subido o container antes de preenchê-los, recrie os volumes com `docker compose down -v && docker compose up -d --build`.

- **Login falha mesmo com as contas do seeder (`araluen123`):**
  Se `php artisan key:generate` foi executado **depois** de `php artisan migrate --seed`, os índices `email_hash`/`username_hash` ficaram vinculados à chave antiga. Rode `php artisan migrate:fresh --seed` (ou via `docker compose exec app ...`) para recriá-los com a `APP_KEY` atual.

- **Erro ao enviar e-mail de recuperação de senha em ambiente local:**
  Configure um servidor SMTP válido em `MAIL_*` no `.env` ou defina `MAIL_MAILER=log` para testar localmente lendo o link gerado em `storage/logs/laravel.log`.

- **Assets não carregam ou estilização quebrada:**
  Verifique se o serviço `vite` está rodando (`docker compose logs vite`) ou rode `npm run build` para gerar os arquivos estáticos em `public/build`.
