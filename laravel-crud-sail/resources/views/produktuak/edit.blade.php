@extends('layouts.app')

@section('title', 'Editatu: ' . $produktua->izena)

@section('content')
<div style="all: initial; display: block; font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px;">
    <style>
        .container { max-width: 600px; margin: 0 auto; }
        .header { background: #036; color: white; padding: 20px; border-radius: 5px; }
        .btn { background: #036; color: white; padding: 10px 15px; border: none; border-radius: 3px; cursor: pointer; }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 3px; }
    </style>

    <div class="container">
        <div class="header">
            <h1 style="margin: 0;"> Editatu: {{ $produktua->izena }}</h1>
        </div>

        <!--  GARRANTZITSUA: $produktua->id parametro gisa -->
        <form action="{{ route('produktuak.update', $produktua->id) }}" method="POST">
            @csrf
            @method('PUT') <!-- HTTP PUT metodoa -->

            <input type="text" name="izena" value="{{ old('izena', $produktua->izena) }}" required>
            <input type="number" name="prezioa" step="0.01" min="0" value="{{ old('prezioa', $produktua->prezioa) }}" required>
            <input type="number" name="stock" value="{{ old('stock', $produktua->stock) }}" required>

            <button type="submit" class="btn"> Eguneratu</button>
            <a href="{{ route('produktuak.index') }}" class="btn" style="background: #666;">Utzi</a>
        </form>
    </div>
</div>
@endsection
