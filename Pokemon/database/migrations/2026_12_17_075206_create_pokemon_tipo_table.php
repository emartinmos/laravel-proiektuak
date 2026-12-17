<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pokemon_tipo', function (Blueprint $table) {
            // FKs
            $table->foreignId('id_pokemon')->constrained('pokemon', 'id_pokemon')->onDelete('cascade');
            $table->foreignId('id_tipo')->constrained('tipos', 'id_tipo')->onDelete('restrict');

            // Clave Primaria Compuesta
            $table->primary(['id_pokemon', 'id_tipo']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pokemon_tipo');
    }
};
