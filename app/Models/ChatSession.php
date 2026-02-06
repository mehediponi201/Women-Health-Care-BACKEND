<?php

namespace App\Models;

use App\Models\Base\ChatSession as BaseChatSession;

class ChatSession extends BaseChatSession
{
	protected $fillable = [
		'user_id',
		'counselor_id',
		'status'
	];
}
