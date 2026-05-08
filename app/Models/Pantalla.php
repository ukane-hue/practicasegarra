<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pantalla extends Model
{
    protected $table = 'pantalles';

    protected $fillable = [
        'nom',
        'ubicacio',
        'descripcio',
        'activa',
        'bloquejada',
        'ordre_contingut',
    ];

    protected $casts = [
        'activa' => 'boolean',
        'bloquejada' => 'boolean',
    ];

    /**
     * Relació: una pantalla té moltes diapositives.
     */
    public function diapositives(): HasMany
    {
        return $this->hasMany(Diapositiva::class, 'pantalla_id');
    }
}
