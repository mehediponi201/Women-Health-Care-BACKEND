<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Base;

use App\Models\ChatbotFaq;
use App\Models\ChatbotSession;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ChatbotCategory
 * 
 * @property int $id
 * @property string|null $title
 * @property int $parent_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property \App\Models\ChatbotCategory $chatbot_category
 * @property Collection|\App\Models\ChatbotCategory[] $chatbot_categories
 * @property Collection|ChatbotFaq[] $chatbot_faqs
 * @property Collection|ChatbotSession[] $chatbot_sessions
 *
 * @package App\Models\Base
 */
class ChatbotCategory extends Model
{
	protected $table = 'chatbot_categories';

	protected $casts = [
		'parent_id' => 'int'
	];

	public function chatbot_category()
	{
		return $this->belongsTo(\App\Models\ChatbotCategory::class, 'parent_id');
	}

	public function chatbot_categories()
	{
		return $this->hasMany(\App\Models\ChatbotCategory::class, 'parent_id');
	}

	public function chatbot_faqs()
	{
		return $this->hasMany(ChatbotFaq::class, 'category_id');
	}

	public function chatbot_sessions()
	{
		return $this->hasMany(ChatbotSession::class, 'current_category_id');
	}
}
