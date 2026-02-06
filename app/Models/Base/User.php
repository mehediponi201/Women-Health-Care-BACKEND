<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Base;

use App\Models\ChatSession;
use App\Models\ChatbotSession;
use App\Models\Counselor;
use App\Models\Message;
use App\Models\MonthlyTask;
use App\Models\UserTask;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
//use Illuminate\Database\Eloquent\Model;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;


/**
 * Class User
 * 
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $dob
 * @property string|null $phone
 * @property string $role
 * @property string $language
 * @property Carbon|null $last_seen_at
 * @property bool $is_active
 * 
 * @property Collection|ChatSession[] $chat_sessions
 * @property Collection|ChatbotSession[] $chatbot_sessions
 * @property Collection|Counselor[] $counselors
 * @property Collection|Message[] $messages
 * @property Collection|MonthlyTask[] $monthly_tasks
 * @property Collection|UserTask[] $user_tasks
 *
 * @package App\Models\Base
 */
class User extends Authenticatable
{
	 /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, HasApiTokens, Notifiable;

	protected $table = 'users';

	protected $casts = [
		'email_verified_at' => 'datetime',
		'dob' => 'datetime',
		'last_seen_at' => 'datetime',
		'is_active' => 'bool'
	];

	public function chat_sessions()
	{
		return $this->hasMany(ChatSession::class);
	}

	public function chatbot_sessions()
	{
		return $this->hasMany(ChatbotSession::class);
	}

	public function counselors()
	{
		return $this->hasMany(Counselor::class);
	}

	public function messages()
	{
		return $this->hasMany(Message::class, 'sender_id');
	}

	public function monthly_tasks()
	{
		return $this->hasMany(MonthlyTask::class);
	}

	public function user_tasks()
	{
		return $this->hasMany(UserTask::class);
	}
}
