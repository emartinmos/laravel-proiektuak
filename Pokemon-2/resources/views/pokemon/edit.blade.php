@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4 max-w-xl">
    <header class="pokemon-yellow text-gray-800 p-4 rounded-xl shadow-lg mb-6 border-4 pokemon-border">
        <h1 class="text-2xl font-bold">Editar Pokémon #{{ $pokemon->id_pokemon }} - {{ $pokemon->nombre }}</h1>
    </header>

    <form action="{{ route('pokemon.update', $pokemon->id_pokemon) }}" method="POST" class="bg-white p-6 rounded-lg shadow-xl" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="nombre" class="block text-gray-700 font-bold mb-2">Nombre del Pokémon:</label>
            <input type="text" name="nombre" id="nombre"
                value="{{ old('nombre', $pokemon->nombre) }}"
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
            @error('nombre') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
        </div>

        <div class="flex space-x-4 mb-4">
            <div class="w-1/2">
                <label for="altura_m" class="block text-gray-700 font-bold mb-2">Altura (m):</label>
                <input type="number" step="0.01" name="altura_m" id="altura_m"
                    value="{{ old('altura_m', $pokemon->altura_m) }}"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                @error('altura_m') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
            </div>
            <div class="w-1/2">
                <label for="peso_kg" class="block text-gray-700 font-bold mb-2">Peso (kg):</label>
                <input type="number" step="0.01" name="peso_kg" id="peso_kg"
                    value="{{ old('peso_kg', $pokemon->peso_kg) }}"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                @error('peso_kg') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="mb-4">
            <label for="id_evolucion_de" class="block text-gray-700 font-bold mb-2">Evoluciona de (Opcional):</label>
            <select name="id_evolucion_de" id="id_evolucion_de" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <option value="">-- No evoluciona de otro Pokémon --</option>
                @foreach ($pokemons_base as $pb)
                    @php
                        $selected = old('id_evolucion_de', $pokemon->id_evolucion_de);
                    @endphp
                    <option value="{{ $pb->id_pokemon }}" {{ $selected == $pb->id_pokemon ? 'selected' : '' }}>
                        #{{ $pb->id_pokemon }} - {{ $pb->nombre }}
                    </option>
                @endforeach
            </select>
            @error('id_evolucion_de') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Tipos (Mínimo 1):</label>
            <div class="grid grid-cols-2 gap-2 p-3 border rounded">
                @foreach ($tipos as $tipo)
                    @php
                        $checked = in_array($tipo->id_tipo, old('tipos', $selectedTipos));
                    @endphp
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="tipos[]" value="{{ $tipo->id_tipo }}" class="form-checkbox h-5 w-5 text-red-600"
                            {{ $checked ? 'checked' : '' }}>
                        <span class="ml-2 text-gray-700">{{ $tipo->nombre_tipo }}</span>
                    </label>
                @endforeach
            </div>
            @error('tipos') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label for="imagen" class="block text-gray-700 font-bold mb-2">Imagen del Pokémon (Reemplazar, Max 2MB):</label>
            @php
                $currentImage = $pokemon->getFirstMedia('pokemon_images');
            @endphp
            @if ($currentImage)
                <div class="mb-2">
                    <p class="text-sm text-gray-500">Imagen actual:</p>
                    <img src="{{ $currentImage->getUrl('thumb') }}" alt="Imagen actual de {{ $pokemon->nombre }}" class="rounded-lg border-2 border-gray-300">
                </div>
            @endif
            <input type="file" name="imagen" id="imagen" accept="image/*" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            @error('imagen') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
        </div>

        <fieldset class="border p-4 rounded-lg mb-6">
            <legend class="text-lg font-bold text-gray-800 px-2">Detalle de Especie</legend>

            <div class="mb-4">
                <label for="descripcion" class="block text-gray-700 font-bold mb-2">Descripción:</label>
                <textarea name="descripcion" id="descripcion" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>{{ old('descripcion', $pokemon->detalleEspecie->descripcion ?? '') }}</textarea>
                @error('descripcion') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="tasa_captura" class="block text-gray-700 font-bold mb-2">Tasa de Captura (1-255):</label>
                <input type="number" name="tasa_captura" id="tasa_captura" min="1" max="255"
                    value="{{ old('tasa_captura', $pokemon->detalleEspecie->tasa_captura ?? 1) }}"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                @error('tasa_captura') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
            </div>
        </fieldset>

        <div class="flex items-center justify-between">
            <button type="submit" class="btn-poke-primary py-2 px-4 rounded-full text-lg hover:scale-105">
                Actualizar Pokémon
            </button>
            <a href="{{ route('pokemon.index') }}" class="text-gray-500 hover:text-gray-700">Cancelar</a>
        </div>
    </form>
</div>
@endsection
