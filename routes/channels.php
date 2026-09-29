<?php

use App\Models\Conversation;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('chat.{conversationId}', function ($user, $conversationId) {
    // 1. ندور على المحادثة بالـ ID بتاعها
    $conversation = Conversation::find($conversationId);

    if (!$conversation) {
        return false;
    }

    // 2. هل الـ User الحالي هو المريض صاحب المحادثة؟
    if ($user->id === $conversation->patient_id) {
        return true;
    }

    // 3. أو هل الـ User الحالي هو الدكتور صاحب المحادثة؟
    // (بما إن الـ doctor_id بيرتبط بجدول doctors مش users مباشرة، فبنقارن الـ user_id بتاع الدكتور بالـ id بتاع الـ user الحالي)
    $doctor = $conversation->doctor;
    if ($doctor && $user->id === $doctor->user_id) {
        return true;
    }

    return false;
});
