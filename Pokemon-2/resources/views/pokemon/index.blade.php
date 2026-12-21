@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <header class="pokemon-red p-4 rounded-xl shadow-lg flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-white tracking-widest">P O K E D E X</h1>
        <a href="{{ route('pokemon.create') }}" class="btn-poke-primary py-2 px-4 rounded-full text-sm hover:scale-105">+ Nuevo Pokémon</a>
    </header>

    @if(session('success'))
        <div class="flash-success">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="flash-error">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($pokemons as $pokemon)
            <div class="bg-white rounded-lg shadow-xl overflow-hidden border-4 pokemon-border hover:shadow-2xl transition duration-300 flex">
                @php
                    $thumb = $pokemon->getFirstMedia('pokemon_images');
                @endphp
                @if ($thumb)
                    <div class="flex-shrink-0 w-[100px] h-[100px] flex items-center justify-center p-2 bg-gray-100">
                        <img src="{{ $thumb->getUrl('thumb') }}" alt="{{ $pokemon->nombre }}" class="w-full h-full object-cover rounded-md">
                    </div>
                @else
                    <div class="flex-shrink-0 w-[100px] h-[100px] flex items-center justify-center p-2 bg-gray-200 text-gray-500 text-center text-xs">
                        Sin Imagen
                    </div>
                @endif

                <div class="p-4 flex-grow">
                    <span class="pokemon-yellow font-bold py-1 px-3 text-sm rounded-full float-right border-2 border-yellow-800">
                        #{{ $pokemon->id_pokemon }}
                    </span>
                    <h2 class="text-2xl font-extrabold text-gray-800 mb-2">
                        {{ $pokemon->nombre }}
                    </h2>

                    <div class="flex flex-wrap gap-2 mb-3">
                        @foreach ($pokemon->tipos as $tipo)
                            <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-gray-200 text-gray-700">
                                {{ $tipo->nombre_tipo }}
                            </span>
                        @endforeach
                    </div>

                    <p class="text-sm text-gray-600 mb-4">
                        Altura: {{ $pokemon->altura_m }} m | Peso: {{ $pokemon->peso_kg }} kg
                    </p>

                    <div class="flex justify-between items-center">
                        <a href="{{ route('pokemon.show', $pokemon->id_pokemon) }}" class="text-blue-600 hover:text-blue-800 font-semibold">Ver Detalle</a>
                        <div class="space-x-2">
                            <a href="{{ route('pokemon.edit', $pokemon->id_pokemon) }}" class="text-yellow-600 hover:text-yellow-800 text-sm">Editar</a>
                            <form action="{{ route('pokemon.destroy', $pokemon->id_pokemon) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm" onclick="return confirm('¿Estás seguro de que quieres eliminar a {{ $pokemon->nombre }}?')">Eliminar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p class="col-span-3 text-center text-gray-500 text-lg">No hay Pokémon registrados en la Pokedex.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $pokemons->links() }}
    </div>
</div>
@endsection
