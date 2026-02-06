<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Base;

use App\Models\ChatSession;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Message
 * 
 * @property int $id
 * @property int $chat_session_id
 * @property int $sender_id
 * @property string|null $message
 * @property string|null $file
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property ChatSession $chat_session
 * @property User $user
 *
 * @package App\Models\Base
 */
class Message extends Model
{
	protected $table = 'message';

	protected $casts = [
		'chat_session_id' => 'int',
		'sender_id' => 'int'
	];

	public function chat_session()
	{
		return $this->belongsTo(ChatSession::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'sender_id');
	}
}
