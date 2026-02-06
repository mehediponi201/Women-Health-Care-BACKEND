<?php

namespace App\Models;

use App\Models\Base\Message as BaseMessage;

class Message extends BaseMessage
{
	protected $fillable = [
		'chat_session_id',
		'sender_id',
		'message',
		'file'
	];
}
