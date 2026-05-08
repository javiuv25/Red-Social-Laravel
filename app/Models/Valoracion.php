<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Valoracion extends Model
{
    protected $table = 'valoraciones';

    protected $fillable = [
        'libro_id',
        'user_id',
        'puntuacion',
        'comentario',
    ];

    /**
     * @return BelongsTo<Libro, $this>
     */
    public function libro(): BelongsTo
    {
        return $this->belongsTo(Libro::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
