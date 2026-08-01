<?php

namespace App\Models;

use App\Enums\UnitStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Unit extends Model
{
    use HasFactory;

    protected $fillable = [
        'teaching_assignment_id',
        'title',
        'description',
        'position',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'status' => UnitStatus::class,
        ];
    }

    public function teachingAssignment(): BelongsTo
    {
        return $this->belongsTo(TeachingAssignment::class);
    }

    public function contents(): HasMany
    {
        return $this->hasMany(Content::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function forums(): HasMany
    {
        return $this->hasMany(Forum::class);
    }
}
