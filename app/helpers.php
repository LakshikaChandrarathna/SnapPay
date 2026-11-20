<?php

use App\Models\Setting;

if (! function_exists('setting')) {
    function setting(string $key, $default = null)
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('money')) {
    /** Format a number as shop currency, e.g. "Rs. 1,250.00" */
    function money($amount): string
    {
        return setting('currency', 'Rs.') . ' ' . number_format((float) $amount, 2);
    }
}

if (! function_exists('qty')) {
    /** Show quantities without useless decimals: 5.00 -> 5, 1.50 -> 1.5 */
    function qty($value): string
    {
        return rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.');
    }
}
