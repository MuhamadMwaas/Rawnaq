<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Number;

/**
 * All money formatting goes through here. Amounts are handled as strings
 * from decimal DB columns; floats are never used for arithmetic beyond a
 * single safe multiply (spec §16). Formatting keeps western digits in both
 * locales (spec §11) and appends the localized currency label.
 */
final class Money
{
    public static function format(null|string|int|float $amount): string
    {
        $value = (float) ($amount ?? 0);
        $label = App::isLocale('ar')
            ? Setting::get('currency_label_ar', 'ل.س')
            : Setting::get('currency_label_en', 'SYP');

        $formatted = Number::format($value, 0, locale: App::getLocale());

        return trim($formatted).' '.$label;
    }

    public static function raw(null|string|int|float $amount): string
    {
        return (string) number_format((float) ($amount ?? 0), 2, '.', '');
    }

    public static function multiply(string|int|float $unitPrice, int $qty): string
    {
        return self::raw(((float) self::raw($unitPrice)) * $qty);
    }
}
