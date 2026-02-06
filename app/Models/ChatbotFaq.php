<?php
//Modification History of class: App\Models\ChatbotFaq
namespace App\Models;

use App\Models\Base\ChatbotFaq as BaseChatbotFaq;

class ChatbotFaq extends BaseChatbotFaq
{
	protected $fillable = [
		'category_id',
		'question',
		'answer'
	];
}
