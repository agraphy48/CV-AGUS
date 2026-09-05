<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiSetting extends Model
{
    protected $fillable = [
        'auto_koreksi', 'seo_enabled', 'seo_keywords',
    ];

    protected $casts = [
        'auto_koreksi' => 'boolean',
        'seo_enabled' => 'boolean',
    ];

    public static function current(): self
    {
        return static::firstOrCreate(['id' => 1]);
    }

    /**
     * @return list<string>
     */
    public function keywordList(): array
    {
        if (empty($this->seo_keywords)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $this->seo_keywords))));
    }
}
