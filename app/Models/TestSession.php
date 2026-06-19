<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TestSession extends Model
{
    protected $fillable = [
        'category_id', 'section_id', 'user_identifier',
        'question_count', 'question_ids', 'time_limit',
        'started_at', 'completed_at', 'status',
    ];

    protected $casts = [
        'question_ids' => 'array',
        'started_at'   => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    public function testResult(): HasOne
    {
        return $this->hasOne(TestResult::class);
    }

    public function studentAnswers(): HasMany
    {
        return $this->hasMany(StudentAnswer::class);
    }
}
