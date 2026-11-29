# FansRangers — Portal da Comunidade & Fórum (Laravel 11 + Vue 3 + Inertia)

Projeto unificado que combina o melhor das telas dark dos dois protótipos do Google Stitch (`stitch_fansrangers_portal_araluen` e `stitch_portal_fansrangers_araluen`) em **100% tema escuro** (*Floresta Noturna & Ouro*), incluindo a tela de **Criar Novo Tópico** convertida do Light para Dark.

## Stack
- **Backend:** PHP 8.2+ / Laravel 11 + Inertia.js
- **Frontend:** Vue 3 (Composition API `<script setup>`) + Tailwind CSS 3 + Vite
- **Banco:** SQLite (padrão local) ou MySQL/MariaDB

## Como rodar com Docker (Recomendado)

```bash
cd fansrangers-portal

# 1. Copiar variáveis de ambiente
copy .env.example .env

# 2. Subir os containers (PHP 8.3-FPM, Nginx, MySQL 8 e Vite/Vue 3)
docker compose up -d --build

# 3. Instalar dependências PHP, gerar chave e rodar migrations + seeder
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
docker compose exec app php artisan storage:link
```

Acesse no navegador: **http://localhost:2800** (Vite com hot reload na porta `5173`).

## Como rodar localmente (sem Docker)

```bash
cd fansrangers-portal

# 1. Instalar dependências PHP e JS
composer install
npm install

# 2. Configurar ambiente
cp .env.example .env
php artisan key:generate

# 3. Criar banco SQLite (ou configurar MySQL no .env) e popular dados iniciais
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link

# 4. Rodar em desenvolvimento (2 terminais)
php artisan serve
npm run dev
```

## Contas de teste criadas pelo Seeder
Senha padrão de todas as contas: `araluen123`
- `crowley@araluen.org` — **Folha de Ouro** (Comandante)
- `halt@redmont.org` — **Folha de Ouro** (Mestre)
- `will@redmont.org` — **Folha de Prata** (Arqueiro Titular)
- `maddie@araluen.org` — **Folha de Bronze** (Aprendiz)
