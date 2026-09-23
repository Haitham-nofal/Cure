<?php

namespace App\Models;

use Database\Factories\AvailabilityFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Availability extends Model
{
    /** @use HasFactory<AvailabilityFactory> */
    use HasFactory, HasUuids;
// Available
    protected $table = 'availabilities';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'doctor_id',
        'date',
        'start_time',
        'schedule_id',
        'is_booked',
        'end_time',
        'is_booked',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'is_booked' => 'boolean',
        ];
    }
    public function schedule(): BelongsTo
{
    return $this->belongsTo(DoctorSchedule::class, 'schedule_id');
}

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function booking(): HasOne
    {
        return $this->hasOne(Booking::class, 'slot_id');
    }
}
