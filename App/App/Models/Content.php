<?php

namespace App\Models;

use App\Enums\ContentType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Content extends Model
{
    use HasFactory;

    protected $fillable = [
        'unit_id',
        'title',
        'type',
        'body',
        'url',
        'file_path',
        'position',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'type' => ContentType::class,
            'position' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function progressRecords(): HasMany
    {
        return $this->hasMany(ContentProgress::class);
    }
}
