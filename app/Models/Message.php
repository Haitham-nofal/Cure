<?php

namespace App\Models;

use Database\Factories\MessageFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Message extends Model
{
    /** @use HasFactory<MessageFactory> */
    use HasFactory, HasUuids;

    protected $table = 'messages';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'conversation_id',
        'sender_id',
        'receiver_id',
        'type',
        'content',
        'media_url',
        'media_duration',
        'file_name',
        'file_size',
        'status',
        'is_deleted_by_sender',
        'is_deleted_by_receiver',
        'delivered_at',
        'seen_at',
    ];

    protected function casts(): array
    {
        return [
            'media_duration' => 'integer',
            'file_size' => 'integer',
            'is_deleted_by_sender' => 'boolean',
            'is_deleted_by_receiver' => 'boolean',
            'delivered_at' => 'datetime',
            'seen_at' => 'datetime',
        ];
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class, 'conversation_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(MessageStatusLog::class, 'message_id');
    }

    public function pushNotifications(): HasMany
    {
        return $this->hasMany(PushNotification::class, 'message_id');
    }
}
