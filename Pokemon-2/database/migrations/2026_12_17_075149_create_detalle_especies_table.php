<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detalle_especies', function (Blueprint $table) {
            $table->foreignId('id_pokemon')
                ->primary()
                ->constrained('pokemon', 'id_pokemon')
                ->onDelete('cascade');

            $table->text('descripcion')->nullable();
            $table->integer('tasa_captura')->unsigned();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_especies');
    }
};
