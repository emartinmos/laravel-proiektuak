<?php

namespace Database\Seeders;

use App\Models\DetalleEspecie;
use App\Models\Pokemon;
use App\Models\Tipo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PokedexSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        Tipo::truncate();
        Pokemon::truncate();
        DetalleEspecie::truncate();
        DB::table('pokemon_tipo')->truncate();

        $tipos = [
            'Normal', 'Fuego', 'Agua', 'Planta', 'Eléctrico', 'Hielo', 'Lucha', 'Veneno',
            'Tierra', 'Volador', 'Psíquico', 'Bicho', 'Roca', 'Fantasma', 'Dragón',
        ];

        foreach ($tipos as $tipo) {
            Tipo::create(['nombre_tipo' => $tipo]);
        }

        $pokemonsData = [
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
            $pokemon = Pokemon::create([
                'id_pokemon' => $data[0],
                'nombre' => $data[1],
                'altura_m' => $data[2],
                'peso_kg' => $data[3],
                'id_evolucion_de' => $data[4],
            ]);

            DetalleEspecie::create([
                'id_pokemon' => $data[0],
                'descripcion' => 'Un '.$data[1].' de la primera generación.',
                'tasa_captura' => rand(40, 255),
            ]);

            $pokemon->tipos()->attach($data[5]);
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
