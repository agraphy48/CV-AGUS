<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RssSource extends Model
{
    protected $fillable = [
        'name', 'url', 'category_id', 'is_active', 'schedule_override_time', 'last_fetched_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_fetched_at' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(NewsCategory::class, 'category_id');
    }

    public function articles(): HasMany
    {
        return $this->hasMany(NewsArticle::class, 'rss_source_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
