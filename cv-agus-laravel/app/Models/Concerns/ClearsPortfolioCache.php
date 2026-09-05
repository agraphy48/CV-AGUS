<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Cache;

/**
 * Invalidates the cached /api/portfolio response whenever a model that feeds it is
 * created, updated, or deleted - so an admin editing data in Filament never sees (or
 * leaves visitors seeing) a stale cache for the full TTL. See routes/api.php.
 */
trait ClearsPortfolioCache
{
    public static function bootClearsPortfolioCache(): void
    {
        static::saved(function () {
            Cache::forget('api_portfolio_response');
        });

        static::deleted(function () {
            Cache::forget('api_portfolio_response');
        });
    }
}
