<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Artista extends Model
{
    protected $fillable = [
        'nome',
    ];

    public function albuns(): HasMany
    {
        return $this->hasMany(Album::class);
    }
}
