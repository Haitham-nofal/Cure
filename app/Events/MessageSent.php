<?php
namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;

    public function __construct(Message $message)
    {
        // بنجهز الرسالة مع بيانات المرسل والمستقبل عشان تروح للفرونت إند جاهزة
        $this->message = $message->load(['sender', 'receiver']);
    }

    // بنحدد القناة الخاصة بالمحادثة دي بناءً على الـ conversation_id
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('chat.' . $this->message->conversation_id),
        ];
    }

    // اسم الحدث اللي الفرونت إند هيسمعه (Listen)
    public function broadcastAs(): string
    {
        return 'message.sent';
    }
}
