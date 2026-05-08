<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Llibre extends Model
{
    protected $table = 'llibres';

    protected $fillable = [
        'titol',
        'autor',
        'any_publicacio',
        'genere',
        'preu',
        'stock',
        'disponible'
    ];
}
