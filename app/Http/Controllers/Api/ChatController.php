<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Events\MessageSent;
use App\Http\Requests\SendMessageRequest;
use App\Http\Resources\MessageResource;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Resources\ConversationResource;

class ChatController extends Controller
{
use ApiResponse;
    private string $defaultDoctorUserId = '01a0e6b6-03fb-72f8-a923-bfb33cd4ad6e';
    private string $defaultPatientId    = '01a0e6b5-f64b-71fa-948e-a93997d2dbc4';

    /**
     * جلب المعرّف الخاص بالمستخدم الحالي
     * الترتيب: 1. Auth User -> 2. Request Input -> 3. Default Doctor UUID
     */
    private function getCurrentUserId(Request $request): string
    {
        return $request->user()?->id
            ?? $request->input('sender_id')
            ?? $this->defaultDoctorUserId;
    }

    // 1. جلب رسائل محادثة معينة
    public function fetchMessages(Conversation $conversation, Request $request)
    {
        $userId = $this->getCurrentUserId($request);


        $isPatient = $userId === $conversation->patient_id;
        $isDoctor = $conversation->doctor && $userId === $conversation->doctor->user_id;


        // if (!$isPatient && !$isDoctor) {
        //     return response()->json(['message' => 'Unauthorized'], 403);
        // }

        $conversation->messages()
        ->where("receiver_id",$userId)
        ->where("status","!=","seen")
        ->update([
            "status"=>"seen",
            "seen_at"=>now(),
        ]);


       $messages = $conversation->messages()
        ->with(['sender', 'receiver'])
        ->where(function ($query) use ($userId) {
            $query->where(function ($q) use ($userId) {
                $q->where('sender_id', $userId)
                  ->where('is_deleted_by_sender', false);
            })->orWhere(function ($q) use ($userId) {
                $q->where('receiver_id', $userId)
                  ->where('is_deleted_by_receiver', false);
            });
        })
        ->latest()
        ->paginate(20);

    //   return $this->success($messages);
    return $this->success([
        'messages'      => MessageResource::collection( $messages->items()),
        'current_page'  => $messages->currentPage(),
        'last_page'     => $messages->lastPage(),
        'per_page'      => $messages->perPage(),
        'total'         => $messages->total(),
        'has_more_pages'=> $messages->hasMorePages(),
    ]);
    }


  public function sendMessage(SendMessageRequest $request, Conversation $conversation)
{

    $validated = $request->validated();

    $senderId = $this->getCurrentUserId($request);

    $receiverId = ($senderId === $conversation->patient_id)
        ? ($conversation->doctor->user_id ?? $this->defaultDoctorUserId)
        : $conversation->patient_id;

        $mediaUrl = $validated['media_url'] ?? null;
    $fileName = $validated['file_name'] ?? null;
    $fileSize = $validated['file_size'] ?? null;
    $type     = $validated['type'] ?? 'text';


        if($request->hasFile('file'))
            {
                    $file=$request->file('file');
                   $fileName= $file->getClientOriginalName();
                   $fileSize= $file->getSize();

        $mime = $file->getMimeType();
        if (str_contains($mime, 'image')) {
            $type = 'image';
        } elseif (str_contains($mime, 'audio')) {
            $type = 'voice';
        } elseif (str_contains($mime, 'video')) {
            $type = 'video';
        } else {
            $type = 'file';
        }

        $path=$file->store("chat_media","public");
        $mediaUrl=asset("storage/".$path);
            }

    $message = Message::create([
 'conversation_id' => $conversation->id,
        'sender_id'       => $senderId,
        'receiver_id'     => $receiverId,
        'type'            => $type,
        'content'         => $validated['content'] ?? null,
        'media_url'       => $mediaUrl,
        'file_name'       => $fileName,
        'file_size'       => $fileSize,
        'media_duration'  => $validated['media_duration'] ?? null,
        'status'          => 'sent',
    ]);

    $conversation->update([
        'last_message_id' => $message->id,
        'last_message_at' => now(),
    ]);

    // إطلاق الحدث لإذاعة الرسالة عبر Reverb
    try {
        broadcast(new MessageSent($message))->toOthers();
    } catch (\Exception $e) {
        // Log::error($e->getMessage());
    }

    return $this->success(
        $message->load(['sender', 'receiver']),
        'Message sent successfully',
        201
    );
}

/**
 * 1. جلب قائمة محادثات المستخدم الحالي
 */
public function fetchConversations(Request $request)
{
    $userId = $this->getCurrentUserId($request);

    $conversations = Conversation::where('patient_id', $userId)
        ->orWhereHas('doctor', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
        ->with(['patient', 'doctor.user', 'lastMessage.sender','lastMessage.receiver'])
        ->orderByDesc('last_message_at')
        ->paginate(15);

    return $this->success([
        'conversations'  => ConversationResource::collection($conversations),
        'current_page'   => $conversations->currentPage(),
        'last_page'      => $conversations->lastPage(),
        'total'          => $conversations->total(),
        'has_more_pages' => $conversations->hasMorePages(),
    ]);
}

/**

 */
public function deleteMessage(Message $message, Request $request)
{
    $userId = $this->getCurrentUserId($request);

    if ($message->sender_id !== $userId && $message->receiver_id !== $userId) {
        return $this->error('Unauthorized to delete this message', 403);
    }

    // لو المستخدم هو الراسل بيعلم عنده فقط إنه مسحها
    if ($message->sender_id === $userId) {
        $message->update(['is_deleted_by_sender' => true]);
    }

    // لو المستخدم هو المستقبل بيعلم عنده
    if ($message->receiver_id === $userId) {
        $message->update(['is_deleted_by_receiver' => true]);
    }

    return $this->success( 'Message deleted successfully');
}
}
