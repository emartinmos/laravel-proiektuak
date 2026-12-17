<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tipo extends Model
{
    use HasFactory;

    // Sobrescribir la tabla y la PK
    protected $table = 'tipos';
    protected $primaryKey = 'id_tipo';
    public $incrementing = true; // Por defecto es true, pero es buena práctica

    // Permite la asignación masiva para el seeder
    protected $guarded = [];

    // Relación N:M con Pokemon
    public function pokemon(): BelongsToMany
    {
        return $this->belongsToMany(Pokemon::class, 'pokemon_tipo', 'id_tipo', 'id_pokemon');
    }
}
