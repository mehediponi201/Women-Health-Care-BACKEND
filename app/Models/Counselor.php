<?php

namespace App\Models;

use App\Models\Base\Counselor as BaseCounselor;

class Counselor extends BaseCounselor
{
	protected $fillable = [
		'user_id',
		'specialization',
		'qualification',
		'bio',
		'availability_status'
	];
}
