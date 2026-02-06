<?php

namespace App\Models;

use App\Models\Base\ChatbotMessage as BaseChatbotMessage;

class ChatbotMessage extends BaseChatbotMessage
{
	protected $fillable = [
		'chatbot_session_id',
		'sender',
		'message'
	];
}
