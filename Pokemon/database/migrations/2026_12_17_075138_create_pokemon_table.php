<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pokemon', function (Blueprint $table) {
            // id_pokemon (PK)
            $table->id('id_pokemon');
            $table->string('nombre', 100)->unique();
            $table->decimal('altura_m', 4, 2);
            $table->decimal('peso_kg', 5, 2);

            // Relación 1:N auto-referenciada (id_evolucion_de)
            $table->foreignId('id_evolucion_de')->nullable()->constrained('pokemon', 'id_pokemon');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pokemon');
    }
};
