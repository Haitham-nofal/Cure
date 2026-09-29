<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ConversationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $userId = $request->user()?->id ?? $request->input('user_id') ?? $request->input('sender_id');

        // تحديد الطرف الآخر في المحادثة
        $otherUser = ($this->patient_id === $userId)
            ? ($this->doctor?->user ?? null)
            : $this->patient;

        return [
            'id'              => $this->id,
            'other_user'      => new UserResource($otherUser),
            'last_message'    => new MessageResource($this->whenLoaded('lastMessage')),
            // حساب الرسائل غير المقروءة بدقة بناءً على Schema الخاص بك
            'unread_count'    => $this->messages()
                                     ->where('receiver_id', $userId)
                                    ->whereNotIn('status', ['seen', 'read'])
                                     ->count(),
            'last_message_at' => $this->last_message_at?->toIso8601String(),
            'created_at'      => $this->created_at?->toIso8601String(),
        ];
    }
}
