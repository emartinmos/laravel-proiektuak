<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produktuas', function (Blueprint $table) {
            $table->id();
            $table->string('izena');
            $table->text('deskribapena')->nullable();
            $table->decimal('prezioa', 8, 2);
            $table->integer('stock');
            $table->boolean('aktibo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produktuas');
    }
};
