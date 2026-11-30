# 🃏 Bisca Card Game - Single Page Application (SPA)

[![Vue 3](https://img.shields.io/badge/Vue.js-3.x-4FC08D?style=flat&logo=vuedotjs&logoColor=white)](https://vuejs.org/)
[![Laravel 11](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=flat&logo=laravel&logoColor=white)](https://laravel.com/)
[![Socket.IO](https://img.shields.io/badge/Socket.IO-4.x-010101?style=flat&logo=socketdotio&logoColor=white)](https://socket.io/)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind-CSS-38B2AC?style=flat&logo=tailwind-css&logoColor=white)](https://tailwindcss.com/)
[![Vite](https://img.shields.io/badge/Vite-5.x-646CFF?style=flat&logo=vite&logoColor=white)](https://vitejs.dev/)

Aplicação web interativa para o tradicional **Jogo da Bisca**, concebida como uma Single Page Application (SPA) modular e distribuída.

Projeto desenvolvido no âmbito da unidade curricular de **Desenvolvimento de Aplicações Distribuídas (DAD)** da Licenciatura em Engenharia Informática — **Politécnico de Leiria (ESTG)** (Ano Letivo 2025/2026).

---

## 🏗️ Arquitetura do Sistema

O sistema adota uma arquitetura em 3 camadas desacopladas:

```
┌────────────────────────────────────────────────────────┐
│                      Frontend SPA                      │
│            Vue 3 + Vite + Tailwind + Pinia             │
└───────────────▲────────────────────────▲───────────────┘
                │ REST API               │ WebSocket
                │ (HTTP/JSON)            │ (Eventos em tempo real)
┌───────────────▼──────────────┐ ┌───────▼───────────────┐
│         Backend API          │ │   WebSockets Server   │
│     Laravel 11 + Sanctum     │ │  Node.js + Socket.IO  │
│      SQLite / MySQL / DB     │ │  Gestão de Salas/Turnos│
└──────────────────────────────┘ └───────────────────────┘
```

1. **Frontend (SPA)**: Interface reativa desenvolvida com Vue 3 (Composition API), Pinia (gestão de estado) e Tailwind CSS / Shadcn-vue.
2. **Backend (REST API)**: Laravel 11 com autenticação Sanctum, gestão de utilizadores, histórico de jogos, transações de moedas, estatísticas e suporte a upload/gestão de baralhos e avatares.
3. **WebSockets Server**: Servidor Node.js com Socket.IO para sincronização do jogo multiplayer em tempo real, lobby de salas e temporizadores de jogadas.

---

## 🎮 Funcionalidades

### 🃏 Mecânica de Jogo
- **Singleplayer**: Jogo contra Bot com diferentes níveis de estratégia.
- **Multiplayer em Tempo Real**: Criação e entrada em salas, emparelhamento de jogadores, chat e sincronização de jogadas.
- **Variantes de Mão**: Suporte para modalidades de 3 cartas e 9 cartas por mão.
- **Regras Tradicionais**: Trunfo, descarte, contagem rigorosa de pontos (Bisca de 120 pontos).

### 🪙 Economia e Baralhos
- **Moedas Virtuais**: Sistema de saldo, apostas em jogos multiplayer e compras virtuais.
- **Loja de Baralhos**: Coleção com diversos temas visuais (Standard, Rainbow, Carnival, Ancient, Gold, Platinum e Master), desbloqueáveis por moedas, vitórias ou pontos mínimos.

### 📊 Estatísticas e Histórico
- **Leaderboards e Rankings**: Melhores jogadores por pontuação, vitórias e moedas.
- **Histórico Completo**: Detalhe de todas as partidas jogadas e transações de moedas efetuadas.
- **Painel de Administração**: Gestão de utilizadores (bloqueio, despromoção/promoção a administrador) e estatísticas globais da plataforma.

---

## 🗂️ Estrutura do Repositório

```
bisca-card-game/
├── PROJETO/
│   ├── code/
│   │   ├── api/              # Backend Laravel 11
│   │   ├── frontend/         # Frontend Vue 3 + Vite
│   │   ├── websockets/       # Servidor Node.js / Socket.IO
│   │   ├── deployment/       # Dockerfiles e configurações Kubernetes (K8s)
│   │   ├── assets/           # Baralhos de cartas e avatares
│   │   ├── bruno_collection/ # Testes e pedidos de API (Bruno)
│   │   └── justfile          # Automação de tarefas (Just runner)
│   ├── docs/                 # Documentação e tutoriais da infraestrutura (VitePress)
│   ├── rest_collections/     # Coleções de REST API (Bruno / Postman)
│   ├── snippets/             # Snippets úteis para ambiente e Nginx
│   └── 2025-26-EI-DAD-project.pdf # Especificação detalhada do projeto
├── .gitignore                # Proteção contra dependências e ficheiros sensíveis
└── README.md                 # Este documento
```

---

## 🚀 Instalação e Execução Local

### Pré-requisitos
- **PHP** >= 8.2 & **Composer**
- **Node.js** >= 20.x & **npm**
- **Git**

---

### 1. Backend (Laravel API)

```bash
# Entrar no diretório da API
cd PROJETO/code/api

# Instalar dependências
composer install

# Configurar variáveis de ambiente
cp .env.example .env
php artisan key:generate

# Criar base de dados e executar seeders (cria dados iniciais e baralhos)
php artisan migrate --seed

# Criar symlink para ficheiros estáticos (baralhos e avatares)
php artisan storage:link

# Iniciar o servidor HTTP
php artisan serve
```
> A API ficará acessível em: `http://localhost:8000`

---

### 2. Servidor WebSockets

```bash
# Entrar no diretório dos websockets
cd PROJETO/code/websockets

# Instalar dependências
npm install

# Iniciar o servidor de sockets
node server.js
```
> O serviço de WebSockets escuta por defeito na porta `8085` ou configurada no ambiente.

---

### 3. Frontend (Vue 3 SPA)

```bash
# Entrar no diretório do frontend
cd PROJETO/code/frontend

# Instalar dependências
npm install

# Configurar variáveis de ambiente
cp .env.example .env

# Iniciar em modo de desenvolvimento
npm run dev
```
> O frontend estará disponível em: `http://localhost:5173`

---

### 4. Documentação Técnica (VitePress)

```bash
# Entrar na pasta do projeto
cd PROJETO

# Instalar dependências dos docs
npm install

# Iniciar o servidor de documentação
npm run docs:dev
```

---

## 👥 Autores & Contribuições

Projeto desenvolvido pelos estudantes de Engenharia Informática (ESTG - IPLeiria):
- **Fábio Nunes** ([@Fabio-FNunes](https://github.com/Fabio-FNunes))
- **Francisco Crespo** ([@Fcrespo04](https://github.com/Fcrespo04))
- **Martim Ribeiro**
- **Bernardo Inácio**

---

## 📄 Licença

Este projeto foi concebido para efeitos estritamente académicos no âmbito da Licenciatura em Engenharia Informática do Politécnico de Leiria.
