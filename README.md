# Bisca Card Game - Single Page Application (SPA)

Projeto desenvolvido no âmbito da unidade curricular de **Desenvolvimento de Aplicações Distribuídas (DAD)** - Engenharia Informática, Politécnico de Leiria (2025/2026).

---

## 🗂️ Estrutura do Projeto

O repositório está organizado da seguinte forma:

```
├── PROJETO/
│   ├── code/
│   │   ├── api/              # Backend REST API em Laravel 11 (PHP)
│   │   ├── frontend/         # Frontend SPA em Vue 3 + Vite + Tailwind CSS
│   │   ├── websockets/       # Servidor WebSocket em Node.js (Socket.IO) para multiplayer
│   │   ├── deployment/       # Dockerfiles e manifestos Kubernetes (k8s)
│   │   ├── assets/           # Baralhos de cartas e assets visuais
│   │   ├── bruno_collection/ # Coleções de teste de API (Bruno)
│   │   └── justfile          # Automação de comandos (build/deploy)
│   ├── docs/                 # Documentação e tutoriais da infraestrutura (VitePress)
│   ├── rest_collections/     # Coleções de REST API (Bruno / Postman)
│   ├── snippets/             # Snippets de configuração de ambiente e Nginx
│   └── 2025-26-EI-DAD-project.pdf # Enunciado do projeto
└── .gitignore
```

---

## 🚀 Como Executar

### 1. Backend (Laravel API)
```bash
cd PROJETO/code/api
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

### 2. WebSockets (Multiplayer)
```bash
cd PROJETO/code/websockets
npm install
node server.js
```

### 3. Frontend (Vue 3 SPA)
```bash
cd PROJETO/code/frontend
npm install
cp .env.example .env
npm run dev
```

### 4. Documentação (VitePress)
```bash
cd PROJETO
npm install
npm run docs:dev
```

---

## 🎮 Funcionalidades Principais
- **Jogo da Bisca**: Modo Singleplayer (contra bot) e Multiplayer em tempo real (WebSockets).
- **Baralhos Personalizados**: Seleção e compra/desbloqueio de diferentes temas de baralhos (Standard, Rainbow, Carnival, Ancient, Gold, Platinum, Master).
- **Gestão de Utilizadores & Transações**: Registo, autenticação, histórico de partidas, moedas virtuais e estatísticas globais e pessoais.
- **Painel de Administração**: Gestão de utilizadores e configurações.
