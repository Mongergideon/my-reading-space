<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProgress extends Model
{
    protected $fillable = [
        'user_identifier', 'user_name', 'category_id', 'section_id',
        'total_attempts', 'best_score', 'avg_score', 'last_score',
        'total_questions_answered', 'total_correct', 'last_attempt_at',
    ];

    protected $casts = [
        'last_attempt_at' => 'datetime',
        'best_score'      => 'float',
        'avg_score'       => 'float',
        'last_score'      => 'float',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }
}
