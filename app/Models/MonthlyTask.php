<?php

namespace App\Models;

use App\Models\Base\MonthlyTask as BaseMonthlyTask;

class MonthlyTask extends BaseMonthlyTask
{
	protected $fillable = [
		'user_id',
		'title',
		'description',
		'month',
		'is_active'
	];
}
