# Pokédex (2.ª Parte) — CRUD, Vistas, Notificaciones e Imágenes con Spatie Media Library

Continuación del proyecto Pokédex con Laravel Sail (PHP 8.5 + MySQL 8.4):

- **CRUD completo:** `PokemonController` (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`) y rutas `pokemon.*`.
- **Vistas Blade + Tailwind CSS:** `layouts/app.blade.php` y `pokemon/{index,create,edit,show}.blade.php` con validaciones `@error` y notificaciones flash (`success` / `error`).
- **Imágenes con Spatie Media Library (`spatie/laravel-medialibrary` v11):** colección `pokemon_images`, conversión `thumb` (100x100) y visualización completa en `show`.

## Puesta en marcha

```bash
cd Pokemon-2
cp .env.example .env
composer install --ignore-platform-reqs
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan storage:link
./vendor/bin/sail artisan migrate --seed
```

Abrir en el navegador: `http://localhost`
