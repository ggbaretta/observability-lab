# Laravel Application

Aplicação web construída com Laravel 12, incluindo monitoramento com Prometheus e Grafana.

## Requisitos

- PHP 8.2+
- Composer
- Node.js & NPM
- Docker & Docker Compose (opcional, para ambiente completo)

## Stack Tecnológica

- **Framework:** Laravel 12
- **Frontend:** Vite + Tailwind CSS 4
- **Banco de Dados:** SQLite (padrão) / MySQL (Docker)
- **Cache/Session:** Database ou Redis
- **Monitoramento:** Prometheus + Grafana (via spatie/laravel-prometheus)
- **Busca:** Meilisearch
- **Email:** Mailpit (desenvolvimento)
- **Testes:** PHPUnit + Selenium

## Instalação

### Setup Rápido

```bash
composer setup
```

Este comando executa:
- Instalação das dependências PHP
- Copia `.env.example` para `.env`
- Gera a chave da aplicação
- Executa as migrations
- Instala dependências NPM e builda os assets

### Setup Manual

```bash
# Instalar dependências
composer install
npm install

# Configurar ambiente
cp .env.example .env
php artisan key:generate

# Banco de dados
php artisan migrate

# Build dos assets
npm run build
```

## Desenvolvimento

```bash
composer dev
```

Inicia simultaneamente:
- Servidor PHP (`php artisan serve`)
- Queue worker
- Logs em tempo real (Pail)
- Vite dev server

## Docker (Laravel Sail)

```bash
./vendor/bin/sail up -d
```

Serviços disponíveis:
- **App:** http://localhost
- **MySQL:** porta 3306
- **Redis:** porta 6379
- **Meilisearch:** http://localhost:7700
- **Mailpit:** http://localhost:8025
- **Prometheus:** http://localhost:9090
- **Grafana:** http://localhost:3000 (admin/admin)

## Monitoramento

A aplicação expõe métricas no endpoint `/prometheus`, incluindo tempo de resposta da API através do middleware `ObserveRequests`.

### Configuração Grafana

1. Acesse http://localhost:3000
2. Adicione Prometheus como data source: `http://prometheus:9090`
3. Importe ou crie dashboards

## Testes

```bash
composer test
```

## Estrutura

```
app/
├── Http/
│   ├── Controllers/
│   └── Middleware/
│       └── ObserveRequests.php  # Métricas de tempo de resposta
├── Models/
│   └── User.php
└── Providers/

database/
├── migrations/
│   ├── create_users_table.php
│   ├── create_cache_table.php
│   └── create_jobs_table.php
└── database.sqlite
```

## Licença

MIT
