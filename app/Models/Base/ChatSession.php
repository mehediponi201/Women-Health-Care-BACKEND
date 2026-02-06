<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Base;

use App\Models\Counselor;
use App\Models\Message;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ChatSession
 * 
 * @property int $id
 * @property int $user_id
 * @property int $counselor_id
 * @property string $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Counselor $counselor
 * @property User $user
 * @property Collection|Message[] $messages
 *
 * @package App\Models\Base
 */
class ChatSession extends Model
{
	protected $table = 'chat_session';

	protected $casts = [
		'user_id' => 'int',
		'counselor_id' => 'int'
	];

	public function counselor()
	{
		return $this->belongsTo(Counselor::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class);
	}

	public function messages()
	{
		return $this->hasMany(Message::class);
	}
}
