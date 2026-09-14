<?php

namespace App\Models;

use Database\Factories\OtpFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Otp extends Model
{
    /** @use HasFactory<OtpFactory> */
    use HasFactory, HasUuids;

    protected $table = 'otps';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'phone',
        'code',
        'type',
        'expires_at',
        'attempts_count',
        'is_used',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'attempts_count' => 'integer',
            'is_used' => 'boolean',
            'verified_at' => 'datetime',
        ];
    }

    public function isValid(): bool
    {
        return ! $this->is_used && $this->expires_at->isFuture();
    }
}
