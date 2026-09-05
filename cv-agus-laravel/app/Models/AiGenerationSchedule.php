<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiGenerationSchedule extends Model
{
    protected $fillable = [
        'type', 'time', 'mode', 'category_id', 'max_articles', 'is_active',
        'last_run_key', 'last_run_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'max_articles' => 'integer',
        'last_run_at' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(NewsCategory::class, 'category_id');
    }

    public function scopeCreation($query)
    {
        return $query->where('type', 'creation');
    }

    public function scopePublish($query)
    {
        return $query->where('type', 'publish');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * "HH:MM" representation for comparison against the current minute.
     */
    public function timeHhMm(): string
    {
        return substr((string) $this->time, 0, 5);
    }
}
