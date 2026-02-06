<?php

namespace App\Models;

use App\Models\Base\UserTask as BaseUserTask;

class UserTask extends BaseUserTask
{
	protected $fillable = [
		'user_id',
		'monthly_task_id',
		'status'
	];
}
