<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Base;

use App\Models\MonthlyTask;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class UserTask
 * 
 * @property int $id
 * @property int $user_id
 * @property int $monthly_task_id
 * @property string $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property MonthlyTask $monthly_task
 * @property User $user
 *
 * @package App\Models\Base
 */
class UserTask extends Model
{
	protected $table = 'user_task';

	protected $casts = [
		'user_id' => 'int',
		'monthly_task_id' => 'int'
	];

	public function monthly_task()
	{
		return $this->belongsTo(MonthlyTask::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class);
	}
}
