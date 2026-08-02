<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NewsComment extends Model
{
    protected $fillable = ['article_id', 'user_id', 'guest_name', 'body', 'is_approved', 'is_banned'];

    protected $casts = [
        'is_approved' => 'boolean',
        'is_banned' => 'boolean',
    ];

    public function article(): BelongsTo
    {
        return $this->belongsTo(NewsArticle::class, 'article_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
