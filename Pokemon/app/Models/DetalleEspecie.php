<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetalleEspecie extends Model
{
    use HasFactory;

    protected $table = 'detalle_especies';
    protected $primaryKey = 'id_pokemon';
    public $incrementing = false;
    protected $keyType = 'int';
    protected $guarded = [];

    public function pokemon(): BelongsTo
    {
        return $this->belongsTo(Pokemon::class, 'id_pokemon', 'id_pokemon');
    }
}
