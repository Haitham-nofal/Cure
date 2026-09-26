<?php

namespace App\Models;

use Database\Factories\DoctorFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;
use Laravel\Scout\Searchable;

class Doctor extends Model
{
    /** @use HasFactory<DoctorFactory> */
    use HasFactory, HasUuids ,Searchable,Notifiable;

    protected $table = 'doctors';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'specialist_id',
        'about',
        'experience',
        'education',
        'certificates',
        'languages',
        'consultation_price',
        'latitude',
        'longitude',
        'opening_hours',
        'rating_avg',
        'ratings_count',
    ];

    protected function casts(): array
    {
        return [
            'consultation_price' => 'decimal:2',
            'latitude' => 'float',
            'longitude' => 'float',
            'rating_avg' => 'decimal:2',
            'ratings_count' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function specialist(): BelongsTo
    {
        return $this->belongsTo(Specialist::class, 'specialist_id');
    }

    public function availabilities(): HasMany
    {
        return $this->hasMany(Availability::class, 'doctor_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'doctor_id');
    }


    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class, 'doctor_id');
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class, 'doctor_id');
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class, 'doctor_id');
    }
    public function schedules(): HasMany
{
    return $this->hasMany(DoctorSchedule::class, 'doctor_id');
}

    public function toSearchableArray(): array
{
    $this->loadMissing([
        'user',
        'specialist',
    ]);

    return [
        'id' => $this->id,
        'user_id' => $this->user_id,
        'name' => $this->user?->name,
        'specialist' => $this->specialist?->name,
    ];
}

}
