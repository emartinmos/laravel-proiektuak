@extends('layouts.app')

@section('title', 'Produktu Berria Sortu')

@section('content')
<div style="all: initial; display: block;">
    <div class="moodle-header">
        <h1 style="margin: 0; color: white;">Produktu Berria Sortu</h1>
    </div>

    <form action="{{ route('produktuak.store') }}" method="POST" class="moodle-form">
        @csrf

        <label for="izena">Izena:</label>
        <input type="text" name="izena" id="izena" required>

        <label for="deskribapena">Deskribapena:</label>
        <textarea name="deskribapena" id="deskribapena" rows="3"></textarea>

        <label for="prezioa">Prezioa (€):</label>
        <input type="number" name="prezioa" id="prezioa" step="0.01" min="0" required>

        <label for="stock">Stock:</label>
        <input type="number" name="stock" id="stock" min="0" required>

        <label for="aktibo">
            <input type="checkbox" name="aktibo" id="aktibo" value="1" checked> Aktibo
        </label>

        <br><br>

        <button type="submit" class="moodle-button">Gorde</button>
        <a href="{{ route('produktuak.index') }}" class="moodle-button">Utzi</a>
    </form>
</div>
@endsection
