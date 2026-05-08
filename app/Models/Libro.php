<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Libro extends Model
{
    protected $fillable = [
        'titulo',
        'autor',
        'editorial',
        'anio',
        'isbn',
        'descripcion',
    ];

    /**
     * @return HasMany<Valoracion, $this>
     */
    public function valoraciones(): HasMany
    {
        return $this->hasMany(Valoracion::class);
    }
}
