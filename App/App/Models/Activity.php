<?php

namespace App\Models;

use App\Enums\ActivityStatus;
use App\Enums\ActivityType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'unit_id',
        'title',
        'description',
        'type',
        'max_score',
        'opens_at',
        'due_at',
        'attempts_allowed',
        'allow_late_submissions',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'type' => ActivityType::class,
            'max_score' => 'decimal:2',
            'opens_at' => 'datetime',
            'due_at' => 'datetime',
            'attempts_allowed' => 'integer',
            'allow_late_submissions' => 'boolean',
            'status' => ActivityStatus::class,
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(AssignmentSubmission::class);
    }
}
