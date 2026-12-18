<?php

namespace App\Models;

use Database\Factories\CitizenFeedbackFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CitizenFeedback extends Model
{
    /** @use HasFactory<CitizenFeedbackFactory> */
    use HasFactory;

    protected $table = 'citizen_feedback';

    protected $fillable = ['user_id', 'submission_id', 'rating', 'comment'];

    protected $hidden = ['comment'];

    protected function casts(): array
    {
        return ['rating' => 'integer', 'comment' => 'encrypted'];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
