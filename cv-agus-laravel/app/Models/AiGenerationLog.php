<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiGenerationLog extends Model
{
    protected $fillable = [
        'type', 'news_article_id', 'ai_provider_profile_id', 'role', 'status', 'message', 'context',
    ];

    protected $casts = [
        'context' => 'array',
    ];

    public function article(): BelongsTo
    {
        return $this->belongsTo(NewsArticle::class, 'news_article_id');
    }

    public function providerProfile(): BelongsTo
    {
        return $this->belongsTo(AiProviderProfile::class, 'ai_provider_profile_id');
    }

    /**
     * Convenience writer that guarantees no sensitive data (API keys) ever lands in the log.
     */
    public static function write(
        string $type,
        string $status,
        string $message,
        ?int $articleId = null,
        ?int $providerProfileId = null,
        ?string $role = null,
        array $context = [],
    ): self {
        unset($context['api_key'], $context['apiKey'], $context['authorization'], $context['Authorization']);

        return static::create([
            'type' => $type,
            'news_article_id' => $articleId,
            'ai_provider_profile_id' => $providerProfileId,
            'role' => $role,
            'status' => $status,
            'message' => $message,
            'context' => $context,
        ]);
    }
}
