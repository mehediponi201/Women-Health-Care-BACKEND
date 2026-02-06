<?php

namespace App\Models;

use App\Models\Base\ChatbotSession as BaseChatbotSession;

class ChatbotSession extends BaseChatbotSession
{
	protected $fillable = [
		'user_id',
		'current_category_id',
		'status'
	];
}
