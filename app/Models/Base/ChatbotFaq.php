<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Base;

use App\Models\ChatbotCategory;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ChatbotFaq
 * 
 * @property int $id
 * @property int $category_id
 * @property string|null $question
 * @property string|null $answer
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property ChatbotCategory $chatbot_category
 *
 * @package App\Models\Base
 */
class ChatbotFaq extends Model
{
	protected $table = 'chatbot_faq';

	protected $casts = [
		'category_id' => 'int'
	];

	public function chatbot_category()
	{
		return $this->belongsTo(ChatbotCategory::class, 'category_id');
	}
}
