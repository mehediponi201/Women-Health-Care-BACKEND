<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User1 extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function chat_sessions()
	{
		return $this->hasMany(ChatSession::class, 'user_id');
	}

	public function chatbot_sessions()
	{
		return $this->hasMany(ChatbotSession::class, 'user_id');
	}

	public function counselors()
	{
		return $this->hasMany(Counselor::class, 'user_id');
	}

	public function messages()
	{
		return $this->hasMany(Message::class, 'sender_id');
	}

	public function monthly_tasks()
	{
		return $this->hasMany(MonthlyTask::class, 'user_id');
	}

	public function user_tasks()
	{
		return $this->hasMany(UserTask::class, 'user_id');
	}
}
