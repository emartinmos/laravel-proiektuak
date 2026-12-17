<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetalleEspecie extends Model
{
    use HasFactory;

    protected $table = 'detalle_especies';
    protected $primaryKey = 'id_pokemon'; // PK es la FK
    public $incrementing = false; // DESACTIVAR AUTOINCREMENTO
    protected $keyType = 'int'; // Asegurar tipo entero

    // Permite la asignación masiva para el seeder
    protected $guarded = [];

    // Relación 1:1 con Pokemon (BelongsTo en la tabla con la FK)
    public function pokemon(): BelongsTo
    {
        return $this->belongsTo(Pokemon::class, 'id_pokemon', 'id_pokemon');
    }
}
