<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Film extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'director',
        'category', // Film Indie | Teater Panggung | Dokumenter | Animasi Eksperimental
        'genre',
        'duration_minutes',
        'age_rating',
        'synopsis',
        'poster_url',
        'status', // now_showing | coming_soon | archived
    ];

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }
}
