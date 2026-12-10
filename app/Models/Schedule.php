<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'film_id',
        'studio_id',
        'show_date',
        'start_time',
        'base_price',
        'curator_note',
    ];

    public function film(): BelongsTo
    {
        return $this->belongsTo(Film::class);
    }

    public function studio(): BelongsTo
    {
        return $this->belongsTo(Studio::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function getBookedSeatNumbers(): array
    {
        return ReservationSeat::whereHas('reservation', function ($q) {
            $q->where('schedule_id', $this->id)
              ->whereIn('status', ['paid', 'pending']);
        })->pluck('seat_number')->toArray();
    }
}
