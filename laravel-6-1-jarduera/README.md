# Jarduera 6.1 — Productos, Categorías y Reseñas en Laravel (Sail + MySQL)

CRUD completo de `Product` relacionado `1:N` con `Category` y `1:N` con `Review`, con vistas Blade + Tailwind CSS y datos iniciales (`DatabaseSeeder`).

## Puesta en marcha

```bash
cd laravel-6-1-jarduera
cp .env.example .env
composer install --ignore-platform-reqs
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
```

Abrir en el navegador: `http://localhost`
