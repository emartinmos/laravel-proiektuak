@extends('layouts.app')

@section('title', 'Produktuak')

@section('content')
<div style="all: initial; display: block;">
    <div class="moodle-header">
        <h1 style="margin: 0; color: white;">Produktuen Zerrenda</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('produktuak.create') }}" class="moodle-button">Produktu Berria</a>

    <table class="moodle-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Izena</th>
                <th>Deskribapena</th>
                <th>Prezioa</th>
                <th>Stock</th>
                <th>Egoera</th>
                <th>Ekintzak</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produktuak as $produktua)
            <tr>
                <td>{{ $produktua->id }}</td>
                <td>{{ $produktua->izena }}</td>
                <td>{{ Str::limit($produktua->deskribapena, 50) }}</td>
                <td>{{ number_format($produktua->prezioa, 2) }} €</td>
                <td>{{ $produktua->stock }}</td>
                <td>{{ $produktua->aktibo ? 'Aktibo' : 'Inaktibo' }}</td>
                <td>
                    <a href="{{ route('produktuak.show', $produktua->id) }}" class="moodle-button">Ikusi</a>
                    <a href="{{ route('produktuak.edit', $produktua->id) }}" class="moodle-button">Editatu</a>
                    <form action="{{ route('produktuak.destroy', $produktua->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="moodle-button" onclick="return confirm('Ziur zaude ezabatu nahi duzula?')">Ezabatu</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

