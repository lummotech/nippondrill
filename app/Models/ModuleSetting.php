<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class ModuleSetting extends Model
{
    public const CACHE_KEY = 'module_settings.status_map.v1';

    public const STATUS_ACTIVE = 'active';
    public const STATUS_MAINTENANCE = 'maintenance';

    protected $table = 'module_settings';

    protected $fillable = [
        'slug',
        'name',
        'group',
        'status',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /**
     * @return array<string, string>
     */
    public static function getStatusMap(): array
    {
        $query = fn (): array => self::query()
            ->pluck('status', 'slug')
            ->all();

        return Cache::remember(self::CACHE_KEY, now()->addMinutes(10), $query);
    }

    public static function isMaintenance(string $slug): bool
    {
        $map = self::getStatusMap();

        return ($map[$slug] ?? self::STATUS_ACTIVE) === self::STATUS_MAINTENANCE;
    }
}
