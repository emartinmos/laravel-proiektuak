@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4 max-w-2xl">
    <div class="bg-white rounded-lg shadow-2xl overflow-hidden border-8 pokemon-border">
        <div class="pokemon-red p-6 text-white text-center">
            <h1 class="text-4xl font-extrabold tracking-wider mb-1">{{ $pokemon->nombre }}</h1>
            <span class="pokemon-yellow text-gray-800 font-bold py-1 px-3 text-lg rounded-full border-2 border-yellow-800">
                #{{ $pokemon->id_pokemon }}
            </span>
        </div>

        @php
            $fullImage = $pokemon->getFirstMedia('pokemon_images');
        @endphp
        @if ($fullImage)
            <div class="flex justify-center p-4 bg-gray-50">
                <img src="{{ $fullImage->getUrl() }}" alt="Imagen de {{ $pokemon->nombre }}" class="max-w-xs md:max-w-md h-auto rounded-xl shadow-lg border-4 border-gray-300">
            </div>
        @endif

        <div class="p-6">
            <div class="mb-6 border-b pb-4">
                <h3 class="text-xl font-bold text-gray-700 mb-2">Tipos</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach ($pokemon->tipos as $tipo)
                        <span class="px-3 py-1 text-sm font-semibold rounded-full text-white" style="background-color: #3b82f6;">
                            {{ $tipo->nombre_tipo }}
                        </span>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <p class="text-gray-500">Altura:</p>
                    <p class="text-lg font-semibold text-gray-800">{{ $pokemon->altura_m }} m</p>
                </div>
                <div>
                    <p class="text-gray-500">Peso:</p>
                    <p class="text-lg font-semibold text-gray-800">{{ $pokemon->peso_kg }} kg</p>
                </div>
            </div>

            <div class="mb-6 border-b pb-4">
                <h3 class="text-xl font-bold text-gray-700 mb-2">Evolución</h3>
                <p class="text-md text-gray-700">
                    @if ($pokemon->evolucionaDe)
                        Evoluciona de: <a href="{{ route('pokemon.show', $pokemon->evolucionaDe->id_pokemon) }}" class="text-blue-600 hover:underline">
                            {{ $pokemon->evolucionaDe->nombre }} (#{{ $pokemon->evolucionaDe->id_pokemon }})
                        </a>
                    @else
                        Forma base (No evoluciona de otro Pokémon).
                    @endif
                </p>

                <p class="text-md text-gray-700 mt-2">
                    Evoluciona a:
                    @if ($pokemon->evolucionaA->count() > 0)
                        @foreach ($pokemon->evolucionaA as $evolucion)
                            <a href="{{ route('pokemon.show', $evolucion->id_pokemon) }}" class="text-green-600 hover:underline">
                                {{ $evolucion->nombre }} (#{{ $evolucion->id_pokemon }})
                            </a>{{ !$loop->last ? ', ' : '.' }}
                        @endforeach
                    @else
                        No tiene evoluciones registradas directamente.
                    @endif
                </p>
            </div>

            <div class="mb-6">
                <h3 class="text-xl font-bold text-gray-700 mb-2">Detalles de Especie</h3>
                <p class="text-gray-600 italic mb-3">
                    {{ $pokemon->detalleEspecie->descripcion ?? 'Descripción no disponible.' }}
                </p>
                <p class="text-md font-medium text-gray-700">Tasa de Captura: <span class="font-bold text-red-600">{{ $pokemon->detalleEspecie->tasa_captura ?? 'N/A' }}</span></p>
            </div>

            <div class="text-center pt-4 border-t">
                <a href="{{ route('pokemon.index') }}" class="btn-poke-primary py-2 px-6 rounded-full text-md hover:scale-105">
                    &lt; Back to Pokedex
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
