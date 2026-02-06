<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Base;

use App\Models\ChatSession;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Counselor
 * 
 * @property int $id
 * @property int $user_id
 * @property string|null $specialization
 * @property string|null $qualification
 * @property string|null $bio
 * @property string $availability_status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property User $user
 * @property Collection|ChatSession[] $chat_sessions
 *
 * @package App\Models\Base
 */
class Counselor extends Model
{
	protected $table = 'counselors';

	protected $casts = [
		'user_id' => 'int'
	];

	public function user()
	{
		return $this->belongsTo(User::class);
	}

	public function chat_sessions()
	{
		return $this->hasMany(ChatSession::class);
	}
}
