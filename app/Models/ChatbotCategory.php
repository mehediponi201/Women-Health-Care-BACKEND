<?php

namespace App\Models;

use App\Models\Base\ChatbotCategory as BaseChatbotCategory;

class ChatbotCategory extends BaseChatbotCategory
{
	protected $fillable = [
		'title',
		'parent_id'
	];
}
