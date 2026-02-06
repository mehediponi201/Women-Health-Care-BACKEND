<?php

namespace App\Models;

use App\Models\Base\Faq as BaseFaq;

class Faq extends BaseFaq
{
	protected $fillable = [
		'question',
		'answer'
	];
}
