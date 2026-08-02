<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdBanner extends Model
{
    protected $fillable = ['title', 'position', 'image_url', 'link_url', 'html', 'is_active', 'clicks', 'impressions', 'expires_at'];

    protected $casts = [
        'is_active' => 'boolean',
        'clicks' => 'integer',
        'impressions' => 'integer',
        'expires_at' => 'datetime',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            });
    }
}
