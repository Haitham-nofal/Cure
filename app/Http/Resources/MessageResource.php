<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'conversation_id' => $this->conversation_id,
            'sender_id'       => $this->sender_id,
            'receiver_id'     => $this->receiver_id,
            'type'            => $this->type,
            'content'         => $this->content,

            // تحويل المسار لرابط كامل يشتغل على الـ Frontend
            'media_url'       => $this->media_url ? asset($this->media_url) : null,
            'media_duration'  => $this->media_duration,
            'file_name'       => $this->file_name,
            'file_size'       => $this->file_size,

            'status'          => $this->status,
            'is_deleted_by_sender'   => (bool) $this->is_deleted_by_sender,
            'is_deleted_by_receiver' => (bool) $this->is_deleted_by_receiver,

            'delivered_at'    => $this->delivered_at?->toIso8601String(),
            'seen_at'         => $this->seen_at?->toIso8601String(),
            'created_at'      => $this->created_at?->toIso8601String(),

            // العلاقات (تتحمل فقط لو عامل لها load)
            'sender'   => new UserResource($this->whenLoaded('sender')),
            'receiver' => new UserResource($this->whenLoaded('receiver')),
        ];
    }
}
