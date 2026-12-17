# Produktuen Kudeaketa — CRUD en Laravel (Sail + MySQL)

Sistema CRUD completo de productos (`produktuas`) con Laravel Sail (PHP 8.5 + MySQL 8.4) y vistas Blade con estilo Moodle.

## Puesta en marcha

```bash
cd laravel-crud-sail
cp .env.example .env
composer install --ignore-platform-reqs
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate
```

Abrir en el navegador: `http://localhost` (redirige a `/produktuak`).
