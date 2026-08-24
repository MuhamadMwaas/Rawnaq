<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;

/**
 * Locale-aware URL helpers (spec §7/§14): swap the /{locale} prefix while
 * keeping the rest of the path, for hreflang alternates and the switcher.
 */
final class Url
{
    public static function toLocale(string $locale): string
    {
        $current = Route::current();

        $params = $current?->parameters() ?? [];
        $name = $current?->getName();

        if ($name && Route::has($name)) {
            $params['locale'] = $locale;

            return route($name, $params);
        }

        return url('/'.$locale);
    }
}
