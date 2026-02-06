<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Base;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Video
 * 
 * @property int $id
 * @property string|null $title
 * @property string|null $category
 * @property string|null $description
 * @property string|null $video_url
 * @property int $views
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models\Base
 */
class Video extends Model
{
	protected $table = 'videos';

	protected $casts = [
		'views' => 'int'
	];
}
