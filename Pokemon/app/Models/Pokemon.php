<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pokemon extends Model
{
    use HasFactory;

    // Sobrescribir la tabla y la PK
    protected $table = 'pokemon';
    protected $primaryKey = 'id_pokemon';

    // Atributos permitidos para asignación masiva
    protected $fillable = ['nombre', 'altura_m', 'peso_kg', 'id_evolucion_de', 'id_pokemon'];

    // Relación 1:1 con DetalleEspecie
    public function detalleEspecie(): HasOne
    {
        return $this->hasOne(DetalleEspecie::class, 'id_pokemon', 'id_pokemon');
    }

    // Relación 1:N (Evoluciona De)
    public function evolucionaDe(): BelongsTo
    {
        return $this->belongsTo(Pokemon::class, 'id_evolucion_de', 'id_pokemon');
    }

    // Relación N:1 (Evoluciona A - Los Pokémon que evolucionan de este)
    public function evolucionaA(): HasMany
    {
        return $this->hasMany(Pokemon::class, 'id_evolucion_de', 'id_pokemon');
    }

    // Relación N:M con Tipo
    public function tipos(): BelongsToMany
    {
        return $this->belongsToMany(Tipo::class, 'pokemon_tipo', 'id_pokemon', 'id_tipo');
    }
}
