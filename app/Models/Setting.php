<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public const DEFAULTS = [
        'shop_name' => 'SnapPay Shop',
        'shop_address' => '',
        'shop_phone' => '',
        'shop_email' => '',
        'currency' => 'Rs.',
        'default_tax' => '0',
        'receipt_footer' => 'Thank you! Come again.',
        'allow_negative_stock' => '0',
        'shop_logo' => '',
    ];

    public static function allCached(): array
    {
        return Cache::rememberForever('app_settings', function () {
            try {
                if (! Schema::hasTable('settings')) {
                    return self::DEFAULTS;
                }
                return array_merge(self::DEFAULTS, static::pluck('value', 'key')->toArray());
            } catch (\Throwable $e) {
                return self::DEFAULTS;
            }
        });
    }

    public static function get(string $key, $default = null)
    {
        return self::allCached()[$key] ?? $default;
    }

    public static function set(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('app_settings');
    }
}
