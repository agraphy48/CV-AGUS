<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiRoleConfig extends Model
{
    protected $fillable = [
        'role', 'is_active', 'provider_profile_id', 'prompt',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function provider(): BelongsTo
    {
        return $this->belongsTo(AiProviderProfile::class, 'provider_profile_id');
    }

    public static function writer(): self
    {
        return static::firstOrCreate(['role' => 'writer']);
    }

    public static function editor(): self
    {
        return static::firstOrCreate(['role' => 'editor']);
    }

    public function isUsable(): bool
    {
        return $this->is_active && $this->provider_profile_id && $this->provider;
    }
}
