<?php

namespace App\Models;

use Database\Factories\PolicyFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Policy extends Model
{
    /** @use HasFactory<PolicyFactory> */
    use HasFactory, HasUuids;

    protected $table = 'policies';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'type',
        'content',
        'version',
    ];
}
