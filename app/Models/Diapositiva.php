<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Diapositiva extends Model
{
    protected $table = 'diapositives';

    protected $fillable = [
        'pantalla_id',
        'titol',
        'contingut',
        'imatge_url',
        'tipus',
        'font_url',
        'ordre',
        'duracio',
        'activa',
        'fixada',
    ];

    protected $casts = [
        'activa' => 'boolean',
        'fixada' => 'boolean',
        'ordre' => 'integer',
        'duracio' => 'integer',
    ];

    /**
     * Relació: una diapositiva pertany a una pantalla.
     */
    public function pantalla(): BelongsTo
    {
        return $this->belongsTo(Pantalla::class, 'pantalla_id');
    }
}
