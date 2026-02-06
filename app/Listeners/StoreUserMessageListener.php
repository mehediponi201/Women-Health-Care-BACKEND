<?php

// namespace App\Listeners;

// use App\Events\UserMessageSent;
// use Illuminate\Contracts\Queue\ShouldQueue;
// use Illuminate\Queue\InteractsWithQueue;

// class StoreUserMessageListener
// {
//     /**
//      * Create the event listener.
//      */
//     public function __construct()
//     {
//         //
//     }

//     /**
//      * Handle the event.
//      */
//     public function handle(UserMessageSent $event): void
//     {
//         //
//     }
// }

namespace App\Listeners;

use App\Events\UserMessageSent;
use App\Models\ChatbotMessage;

class StoreUserMessageListener
{
    /**
     * Handle the event.
     */
    public function handle(UserMessageSent $event): void
    {
        // Save user message in DB
        ChatbotMessage::create([
            'chatbot_session_id' => $event->sessionId,
            'sender' => 'user',
            'message' => $event->message,
        ]);
    }
}