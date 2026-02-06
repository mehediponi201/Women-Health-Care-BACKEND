<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Base;

use App\Models\ChatbotSession;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ChatbotMessage
 * 
 * @property int $id
 * @property int $chatbot_session_id
 * @property string $sender
 * @property string|null $message
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property ChatbotSession $chatbot_session
 *
 * @package App\Models\Base
 */
class ChatbotMessage extends Model
{
	protected $table = 'chatbot_message';

	protected $casts = [
		'chatbot_session_id' => 'int'
	];

	public function chatbot_session()
	{
		return $this->belongsTo(ChatbotSession::class);
	}
}
