<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'group', 'label', 'type'];

    public static function allMap(): array
    {
        return Cache::rememberForever('site_settings_map', function () {
            return static::query()->pluck('value', 'key')->toArray();
        });
    }

    public static function getValue(string $key, $default = null)
    {
        $map = static::allMap();
        return $map[$key] ?? $default;
    }

    public static function clearCache(): void
    {
        Cache::forget('site_settings_map');
    }
}
