<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value', 'group'];

    public static function getAllCached(): array
    {
        return Cache::rememberForever('site_settings_all', function () {
            return static::query()->pluck('value', 'key')->toArray();
        });
    }

    public static function getLocalizedAll(?string $locale = null): array
    {
        $locale ??= app()->getLocale();
        $all = static::getAllCached();

        if ($locale !== 'en') {
            return $all;
        }

        $localized = $all;
        foreach ($all as $key => $value) {
            if (str_ends_with($key, '__en') && $value !== null && $value !== '') {
                $baseKey = substr($key, 0, -4);
                $localized[$baseKey] = $value;
            }
        }

        return $localized;
    }

    public static function setMany(array $pairs, string $group = 'general'): void
    {
        foreach ($pairs as $key => $value) {
            static::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => $group]
            );
        }

        Cache::forget('site_settings_all');
    }
}
