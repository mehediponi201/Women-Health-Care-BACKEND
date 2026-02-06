<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Base;

use App\Models\ChatbotCategory;
use App\Models\ChatbotMessage;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ChatbotSession
 * 
 * @property int $id
 * @property int $user_id
 * @property int $current_category_id
 * @property string $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property ChatbotCategory $chatbot_category
 * @property User $user
 * @property Collection|ChatbotMessage[] $chatbot_messages
 *
 * @package App\Models\Base
 */
class ChatbotSession extends Model
{
	protected $table = 'chatbot_session';

	protected $casts = [
		'user_id' => 'int',
		'current_category_id' => 'int'
	];

	public function chatbot_category()
	{
		return $this->belongsTo(ChatbotCategory::class, 'current_category_id');
	}

	public function user()
	{
		return $this->belongsTo(User::class);
	}

	public function chatbot_messages()
	{
		return $this->hasMany(ChatbotMessage::class);
	}
}
