<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Studio extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'theater_type', // Micro Cinema | Blackbox Stage | Art House Hall
        'rows_count',
        'cols_count',
        'premiere_rows', // contoh: "A,B"
        'sound_system',
    ];

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function getTotalCapacityAttribute(): int
    {
        return $this->rows_count * $this->cols_count;
    }
}
