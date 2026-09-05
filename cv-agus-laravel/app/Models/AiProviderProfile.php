<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AiProviderProfile extends Model
{
    protected $fillable = [
        'name', 'vendor', 'base_url', 'model', 'api_key',
    ];

    protected $casts = [
        // Encrypted at rest via Laravel's encrypted cast - never stored/returned as plaintext.
        'api_key' => 'encrypted',
    ];

    // Belt-and-braces: never let the key leak through array()/toJson()/API responses even if a
    // future feature forgets to ->makeHidden() it explicitly.
    protected $hidden = [
        'api_key',
    ];

    public function roleConfigs(): HasMany
    {
        return $this->hasMany(AiRoleConfig::class, 'provider_profile_id');
    }

    /**
     * Resolve the chat-completions base URL for this profile's vendor.
     */
    public function resolvedBaseUrl(): string
    {
        if (! empty($this->base_url)) {
            return rtrim($this->base_url, '/');
        }

        return match ($this->vendor) {
            'openai_compatible' => 'https://api.openai.com/v1',
            default => 'https://api.openai.com/v1',
        };
    }
}
