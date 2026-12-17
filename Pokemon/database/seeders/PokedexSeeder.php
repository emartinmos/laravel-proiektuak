<?php

namespace Database\Seeders;

use App\Models\DetalleEspecie;
use App\Models\Pokemon;
use App\Models\Tipo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PokedexSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Deshabilitar la verificación de claves foráneas temporalmente
        // Esto es necesario para poder usar ::truncate() y asignar IDs manualmente.
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Limpiar tablas
        Tipo::truncate();
        Pokemon::truncate();
        DetalleEspecie::truncate();
        DB::table('pokemon_tipo')->truncate(); // Tabla pivot

        // 2. Insertar Tipos (15 líneas)
        $tipos = [
            'Normal', 'Fuego', 'Agua', 'Planta', 'Eléctrico', 'Hielo', 'Lucha', 'Veneno',
            'Tierra', 'Volador', 'Psíquico', 'Bicho', 'Roca', 'Fantasma', 'Dragón',
        ];

        foreach ($tipos as $tipo) {
            Tipo::create(['nombre_tipo' => $tipo]);
        }

        // 3. Insertar Pokémon (15 líneas) y sus detalles
        // La estructura incluye el ID del Pokémon, el nombre, sus atributos y un array con los IDs de los tipos.
        $pokemonsData = [
            // [id, nombre, altura_m, peso_kg, id_evolucion_de, tipos_ids]
            [1, 'Bulbasaur', 0.7, 6.9, null, [4, 8]],
            [2, 'Ivysaur', 1.0, 13.0, 1, [4, 8]],
            [3, 'Venusaur', 2.0, 100.0, 2, [4, 8]],
            [4, 'Charmander', 0.6, 8.5, null, [2]],
            [5, 'Charmeleon', 1.1, 19.0, 4, [2]],
            [6, 'Charizard', 1.7, 90.5, 5, [2, 10]],
            [7, 'Squirtle', 0.5, 9.0, null, [3]],
            [8, 'Wartortle', 1.0, 22.5, 7, [3]],
            [9, 'Blastoise', 1.6, 85.5, 8, [3]],
            [10, 'Pikachu', 0.4, 6.0, null, [5]],
            [11, 'Raichu', 0.8, 30.0, 10, [5]],
            [12, 'Caterpie', 0.3, 2.9, null, [12]],
            [13, 'Metapod', 0.7, 9.9, 12, [12]],
            [14, 'Butterfree', 1.1, 32.0, 13, [12, 10]],
            [15, 'Eevee', 0.3, 6.5, null, [1]],
        ];

        foreach ($pokemonsData as $data) {
            // Pokemon (Usa id_pokemon ya que el campo es fillable)
            $pokemon = Pokemon::create([
                'id_pokemon' => $data[0],
                'nombre' => $data[1],
                'altura_m' => $data[2],
                'peso_kg' => $data[3],
                'id_evolucion_de' => $data[4],
            ]);

            // Detalle Especie (Relación 1:1)
            DetalleEspecie::create([
                'id_pokemon' => $data[0],
                'descripcion' => 'Un '.$data[1].' de la primera generación.',
                'tasa_captura' => rand(40, 255),
            ]);

            // Tabla Pivot (Relación N:M)
            $pokemon->tipos()->attach($data[5]);
        }

        // 4. Habilitar la verificación de claves foráneas
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
