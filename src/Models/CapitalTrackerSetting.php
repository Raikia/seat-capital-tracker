<?php

namespace Raikia\SeatCapitalTracker\Models;

use Illuminate\Database\Eloquent\Model;

class CapitalTrackerSetting extends Model
{
    public const INCLUDE_ASSOCIATED_ALTS = 'include_associated_alts';

    protected $table = 'capital_tracker_settings';

    protected $fillable = [
        'key',
        'value',
    ];

    public static function bool(string $key, bool $default = false): bool
    {
        $setting = static::query()->where('key', $key)->first();

        if (!$setting) {
            return $default;
        }

        return filter_var($setting->value, FILTER_VALIDATE_BOOLEAN);
    }

    public static function setBool(string $key, bool $value): void
    {
        static::query()->updateOrCreate([
            'key' => $key,
        ], [
            'value' => $value ? '1' : '0',
        ]);
    }
}
