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

    protected $table = 'pokemon';
    protected $primaryKey = 'id_pokemon';
    protected $fillable = ['nombre', 'altura_m', 'peso_kg', 'id_evolucion_de', 'id_pokemon'];

    public function detalleEspecie(): HasOne
    {
        return $this->hasOne(DetalleEspecie::class, 'id_pokemon', 'id_pokemon');
    }

    public function evolucionaDe(): BelongsTo
    {
        return $this->belongsTo(Pokemon::class, 'id_evolucion_de', 'id_pokemon');
    }

    public function evolucionaA(): HasMany
    {
        return $this->hasMany(Pokemon::class, 'id_evolucion_de', 'id_pokemon');
    }

    public function tipos(): BelongsToMany
    {
        return $this->belongsToMany(Tipo::class, 'pokemon_tipo', 'id_pokemon', 'id_tipo');
    }
}
