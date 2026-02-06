<?php

namespace App\Models;

use App\Models\Base\Video as BaseVideo;

class Video extends BaseVideo
{
	protected $fillable = [
		'title',
		'category',
		'description',
		'video_url',
		'views'
	];
}
