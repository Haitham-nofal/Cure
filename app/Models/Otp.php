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
        'resend_available_at',
        'attempts_count',
        'resend_count',
        'verified_at',
        'token',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'resend_available_at' => 'datetime',
            'attempts_count' => 'integer',
            'resend_count' => 'integer',
            'verified_at' => 'datetime',
        ];
    }
    
    public function isValid(): bool
    {
        return is_null($this->verified_at) && $this->expires_at->isFuture();
    }
}
