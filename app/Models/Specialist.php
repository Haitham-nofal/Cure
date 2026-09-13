<?php

namespace App\Models;

use Database\Factories\SpecialistFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Specialist extends Model
{
    /** @use HasFactory<SpecialistFactory> */
    use HasFactory, HasUuids;

    protected $table = 'specialists';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'name',
        'icone',
    ];

    public function doctors(): HasMany
    {
        return $this->hasMany(Doctor::class, 'specialist_id');
    }
}
