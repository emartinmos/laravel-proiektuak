<?php

use App\Http\Controllers\ProduktuaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('produktuak.index');
});

Route::resource('produktuak', ProduktuaController::class)->parameters([
    'produktuak' => 'produktua',
]);
