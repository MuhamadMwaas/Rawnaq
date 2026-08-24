<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * مساعد موحّد لروابط الوسائط المخزّنة على القرص العام.
 *
 * قواعد المشروع: الأعمدة تخزّن **مساراً نسبياً** على القرص (مثل
 * `img/departments/x.jpg`) — العرض يحوّله دائماً إلى رابط عام `/storage/...`.
 * لا يُطبع المسار النسبي في أي src إطلاقاً.
 */
final class Media
{
    public const DEFAULT_IMAGE = '/storage/img/product-01.svg';

    public static function url(?string $path, ?string $fallback = null): string
    {
        if (filled($path)) {
            // لو جاءت القيمة رابطاً مسبقاً (حالة نادرة) مرّرها كما هي.
            if (str_starts_with((string) $path, '/') || str_starts_with((string) $path, 'http')) {
                return (string) $path;
            }

            $url = Storage::disk('public')->url($path);

            // إرجاع رابط جذر-نسبي (/storage/...) بغضّ النظر عن APP_URL
            $appUrl = rtrim((string) config('app.url'), '/');

            if ($appUrl !== '' && str_starts_with($url, $appUrl)) {
                $url = substr($url, strlen($appUrl));
            }

            return $url;
        }

        return $fallback ?? self::DEFAULT_IMAGE;
    }

    /**
     * عكس العملية: تحويل رابط `/storage/...` (قد يأتي من حالة نموذج) إلى
     * المسار النسبي المخزَّن على القرص.
     */
    public static function normalize(null|string|array $value): null|string|array
    {
        if (is_array($value)) {
            return array_map(fn ($v) => self::normalize($v), $value);
        }

        if (filled($value) && str_starts_with((string) $value, '/storage/')) {
            return substr((string) $value, strlen('/storage/'));
        }

        return $value;
    }
}
