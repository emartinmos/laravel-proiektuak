@extends('layouts.app')

@section('title', 'Produktua: ' . $produktua->izena)

@section('content')
<div style="all: initial; display: block;">
    <div class="moodle-header">
        <h1 style="margin: 0; color: white;">Produktuaren Xehetasunak</h1>
    </div>

    <div style="padding: 20px; background: #f9f9f9; border-radius: 5px;">
        <p><strong>ID:</strong> {{ $produktua->id }}</p>
        <p><strong>Izena:</strong> {{ $produktua->izena }}</p>
        <p><strong>Deskribapena:</strong> {{ $produktua->deskribapena ?? '- Ez dago deskribapenik -' }}</p>
        <p><strong>Prezioa:</strong> {{ number_format($produktua->prezioa, 2) }} €</p>
        <p><strong>Stock:</strong> {{ $produktua->stock }}</p>
        <p><strong>Egoera:</strong> {{ $produktua->aktibo ? 'Aktibo' : 'Inaktibo' }}</p>
    </div>

    <br>

    <a href="{{ route('produktuak.edit', $produktua->id) }}" class="moodle-button">Editatu</a>
    <a href="{{ route('produktuak.index') }}" class="moodle-button">Zerrendara itzuli</a>
</div>
@endsection
