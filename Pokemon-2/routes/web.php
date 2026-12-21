<?php

use App\Http\Controllers\PokemonController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('pokemon.index');
});

Route::resource('pokemon', PokemonController::class);
