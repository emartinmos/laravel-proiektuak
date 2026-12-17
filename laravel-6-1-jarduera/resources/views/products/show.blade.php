
@extends('layout')
@section('title', $product->name)

@section('content')
    <div class="bg-white p-8 rounded-lg shadow-md mb-8">
        <a href="{{ route('products.index') }}" class="text-indigo-600 hover:text-indigo-800 mb-4 inline-block">← Volver a la lista</a>
        <h1 class="text-4xl font-bold mb-2">{{ $product->name }}</h1>
        <p class="text-lg text-gray-600 mb-4">Categoría: {{ $product->category->name }}</p>
        <p class="text-gray-800 mb-4">{{ $product->description }}</p>
        <div class="flex items-center space-x-4 text-xl">
            <span class="font-bold text-indigo-600">Precio: ${{ number_format($product->price, 2) }}</span>
            <span class="text-gray-500">Stock: {{ $product->stock }} unidades</span>
        </div>
    </div>

    <!-- Sección de Reseñas -->
    <div class="bg-white p-8 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold mb-4">Reseñas</h2>

        <!-- Formulario para añadir reseña -->
        <div class="mb-6 border-b pb-6">
             <h3 class="text-xl font-semibold mb-3">Deja tu opinión</h3>
             <form action="{{ route('reviews.store', $product) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="rating" class="block text-gray-700 text-sm font-bold mb-2">Calificación (1-5):</label>
                    <select name="rating" id="rating" class="shadow border rounded w-full md:w-1/4 py-2 px-3" required>
                        <option value="5">5 - Excelente</option>
                        <option value="4">4 - Bueno</option>
                        <option value="3">3 - Regular</option>
                        <option value="2">2 - Malo</option>
                        <option value="1">1 - Pésimo</option>
                    </select>
                </div>
                <div class="mb-4">
                     <label for="reviewer_name" class="block text-gray-700 text-sm font-bold mb-2">Nombre del reseñista:</label>
                     <input type="text" name="reviewer_name" id="reviewer_name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>{{ old('reviewer_name') }}</input>
                </div>
                <div class="mb-4">
                     <label for="comment" class="block text-gray-700 text-sm font-bold mb-2">Comentario:</label>
                     <textarea name="comment" id="comment" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>{{ old('comment') }}</textarea>
                </div>
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Enviar Reseña</button>
             </form>
             @if ($errors->any())
                <div class="mt-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Lista de reseñas existentes -->
        @forelse($product->reviews->sortByDesc('created_at') as $review)
            <div class="border-b py-4">
                <p class="font-bold">Calificación: {{ $review->rating }}/5</p>
                <p class="text-gray-700 mt-1">Calificado por: {{ $review->reviewer_name }}</p>
                <p class="text-gray-700 mt-1">{{ $review->comment }}</p>
                <p class="text-sm text-gray-500 mt-2">{{ $review->created_at->diffForHumans() }}</p>
            </div>
        @empty
            <p>Este producto aún no tiene reseñas. ¡Sé el primero en opinar!</p>
        @endforelse
    </div>
@endsection
