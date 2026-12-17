# Pokédex — Base de datos en Laravel (Sail + MySQL)

Implementación del esquema Pokédex con Laravel Sail (PHP 8.5 + MySQL 8.4):

- **Tablas y migraciones:** `tipos`, `pokemon`, `detalle_especies` (`1:1` con `ON DELETE CASCADE`) y `pokemon_tipo` (`N:M` con clave primaria compuesta).
- **Modelos Eloquent:** `Tipo`, `Pokemon` (incluyendo evolución `1:N` auto-referenciada `evolucionaDe` / `evolucionaA`), `DetalleEspecie`.
- **Seeder:** `PokedexSeeder` (15 tipos, 15 Pokémon, 15 detalles de especie y 20 relaciones en `pokemon_tipo`).

## Puesta en marcha

```bash
cd Pokemon
cp .env.example .env
composer install --ignore-platform-reqs
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
```

> Si no tienes PHP/Composer instalado en tu equipo, puedes instalar dependencias con Docker:
> ```bash
> docker run --rm -u $(id -u):$(id -g) -v "$(pwd):/var/www/html" -w /var/www/html laravelsail/php84-composer:latest composer install --ignore-platform-reqs
> ```
