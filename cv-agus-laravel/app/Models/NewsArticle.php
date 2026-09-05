<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class NewsArticle extends Model
{
    protected $fillable = [
        'title', 'slug', 'excerpt', 'content', 'featured_image', 'video_url',
        'category_id', 'author_id', 'editor_id', 'status', 'editor_note',
        'pageviews', 'meta_title', 'meta_description', 'meta_keywords',
        'published_at', 'scheduled_for',
        // AI Generator fields
        'ai_generated', 'source_url', 'rss_source_id', 'ai_notes',
        'visual_suggestions', 'focus_keyword', 'reference_list',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'scheduled_for' => 'datetime',
        'pageviews' => 'integer',
        'ai_generated' => 'boolean',
        'reference_list' => 'array',
    ];

    protected static function booted(): void
    {
        static::creating(function (NewsArticle $article) {
            if (empty($article->slug)) {
                $article->slug = Str::slug($article->title) . '-' . Str::random(5);
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(NewsCategory::class, 'category_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'editor_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(NewsComment::class, 'article_id');
    }

    public function rssSource(): BelongsTo
    {
        return $this->belongsTo(RssSource::class, 'rss_source_id');
    }

    public function aiLogs(): HasMany
    {
        return $this->hasMany(AiGenerationLog::class, 'news_article_id');
    }

    public function scopePendingReview($query)
    {
        return $query->where('status', 'pending_review');
    }

    public function approvedComments(): HasMany
    {
        return $this->comments()->where('is_approved', true)->where('is_banned', false);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeScheduled($query)
    {
        return $query->where('status', 'published')
            ->whereNotNull('scheduled_for')
            ->where('scheduled_for', '>', now());
    }
}
