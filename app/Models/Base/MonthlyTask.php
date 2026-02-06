<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Base;

use App\Models\User;
use App\Models\UserTask;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class MonthlyTask
 * 
 * @property int $id
 * @property int $user_id
 * @property string|null $title
 * @property string|null $description
 * @property string|null $month
 * @property bool $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property User $user
 * @property Collection|UserTask[] $user_tasks
 *
 * @package App\Models\Base
 */
class MonthlyTask extends Model
{
	protected $table = 'monthly_task';

	protected $casts = [
		'user_id' => 'int',
		'is_active' => 'bool'
	];

	public function user()
	{
		return $this->belongsTo(User::class);
	}

	public function user_tasks()
	{
		return $this->hasMany(UserTask::class);
	}
}
