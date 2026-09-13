<?php

namespace App\Models;

use Database\Factories\ConversationFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    /** @use HasFactory<ConversationFactory> */
    use HasFactory, HasUuids;

    protected $table = 'conversations';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'last_message_id',
        'last_message_at',
        'patient_unread_count',
        'doctor_unread_count',
        'is_deleted_by_patient',
        'is_deleted_by_doctor',
    ];

    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
            'patient_unread_count' => 'integer',
            'doctor_unread_count' => 'integer',
            'is_deleted_by_patient' => 'boolean',
            'is_deleted_by_doctor' => 'boolean',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function lastMessage(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'last_message_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'conversation_id');
    }

    public function typingStatuses(): HasMany
    {
        return $this->hasMany(TypingStatus::class, 'conversation_id');
    }

    public function searchIndices(): HasMany
    {
        return $this->hasMany(ConversationSearchIndex::class, 'conversation_id');
    }
}
