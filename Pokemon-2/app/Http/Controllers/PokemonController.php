<?php

namespace App\Http\Controllers;

use App\Models\Pokemon;
use App\Models\Tipo;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class PokemonController extends Controller
{
    public function index()
    {
        $pokemons = Pokemon::with(['tipos', 'detalleEspecie', 'evolucionaDe', 'media'])
            ->orderBy('id_pokemon')
            ->paginate(10);

        return view('pokemon.index', compact('pokemons'));
    }

    public function create()
    {
        $tipos = Tipo::all();
        $pokemons_base = Pokemon::all();

        return view('pokemon.create', compact('tipos', 'pokemons_base'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nombre' => 'required|string|max:100|unique:pokemon,nombre',
            'altura_m' => 'required|numeric|min:0.1',
            'peso_kg' => 'required|numeric|min:0.1',
            'id_evolucion_de' => 'nullable|exists:pokemon,id_pokemon',
            'tipos' => 'required|array|min:1',
            'tipos.*' => 'exists:tipos,id_tipo',
            'descripcion' => 'required|string|max:500',
            'tasa_captura' => 'required|integer|min:1|max:255',
            'imagen' => 'nullable|image|max:2048',
        ]);

        $pokemon = Pokemon::create([
            'nombre' => $validatedData['nombre'],
            'altura_m' => $validatedData['altura_m'],
            'peso_kg' => $validatedData['peso_kg'],
            'id_evolucion_de' => $validatedData['id_evolucion_de'] ?? null,
        ]);

        $pokemon->detalleEspecie()->create([
            'id_pokemon' => $pokemon->id_pokemon,
            'descripcion' => $validatedData['descripcion'],
            'tasa_captura' => $validatedData['tasa_captura'],
        ]);

        $pokemon->tipos()->attach($validatedData['tipos']);

        if ($request->hasFile('imagen')) {
            $pokemon->addMediaFromRequest('imagen')
                ->toMediaCollection('pokemon_images');
        }

        return redirect()->route('pokemon.index')
            ->with('success', '¡Pokémon '.$pokemon->nombre.' creado con éxito!');
    }

    public function show(Pokemon $pokemon)
    {
        $pokemon->load(['tipos', 'detalleEspecie', 'evolucionaDe', 'evolucionaA', 'media']);

        return view('pokemon.show', compact('pokemon'));
    }

    public function edit(Pokemon $pokemon)
    {
        $tipos = Tipo::all();
        $pokemons_base = Pokemon::all()->except($pokemon->id_pokemon);

        $pokemon->load(['tipos', 'detalleEspecie', 'media']);
        $selectedTipos = $pokemon->tipos->pluck('id_tipo')->toArray();

        return view('pokemon.edit', compact('pokemon', 'tipos', 'pokemons_base', 'selectedTipos'));
    }

    public function update(Request $request, Pokemon $pokemon)
    {
        $validatedData = $request->validate([
            'nombre' => 'required|string|max:100|unique:pokemon,nombre,'.$pokemon->id_pokemon.',id_pokemon',
            'altura_m' => 'required|numeric|min:0.1',
            'peso_kg' => 'required|numeric|min:0.1',
            'id_evolucion_de' => 'nullable|exists:pokemon,id_pokemon|not_in:'.$pokemon->id_pokemon,
            'tipos' => 'required|array|min:1',
            'tipos.*' => 'exists:tipos,id_tipo',
            'descripcion' => 'required|string|max:500',
            'tasa_captura' => 'required|integer|min:1|max:255',
            'imagen' => 'nullable|image|max:2048',
        ]);

        $pokemon->update([
            'nombre' => $validatedData['nombre'],
            'altura_m' => $validatedData['altura_m'],
            'peso_kg' => $validatedData['peso_kg'],
            'id_evolucion_de' => $validatedData['id_evolucion_de'] ?? null,
        ]);

        $pokemon->detalleEspecie()->updateOrCreate(
            ['id_pokemon' => $pokemon->id_pokemon],
            [
                'descripcion' => $validatedData['descripcion'],
                'tasa_captura' => $validatedData['tasa_captura'],
            ]
        );

        $pokemon->tipos()->sync($validatedData['tipos']);

        if ($request->hasFile('imagen')) {
            $pokemon->clearMediaCollection('pokemon_images');
            $pokemon->addMediaFromRequest('imagen')
                ->toMediaCollection('pokemon_images');
        }

        return redirect()->route('pokemon.index')
            ->with('success', '¡Pokémon '.$pokemon->nombre.' actualizado con éxito!');
    }

    public function destroy(Pokemon $pokemon)
    {
        $nombre = $pokemon->nombre;

        try {
            $pokemon->delete();
        } catch (QueryException) {
            return redirect()->route('pokemon.index')
                ->with('error', 'No se puede eliminar a '.$nombre.' porque otro Pokémon evoluciona de él.');
        }

        return redirect()->route('pokemon.index')
            ->with('success', '¡Pokémon '.$nombre.' eliminado correctamente!');
    }
}
