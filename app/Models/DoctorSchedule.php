<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DoctorSchedule extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'doctor_schedules';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'doctor_id',
        'start_date',
        'start_time',
        'end_time',
        'repeat_type',
        'repeat_until',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'repeat_until' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function availabilities(): HasMany
    {
        return $this->hasMany(Availability::class, 'schedule_id');
    }
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }
}
