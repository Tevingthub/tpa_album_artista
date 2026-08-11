<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Album extends Model
{
    protected $fillable = [
        'nome',
        'artista_id',
        'url_imagem',
    ];

    public function artista(): BelongsTo
    {
        return $this->belongsTo(Artista::class);
    }
}
