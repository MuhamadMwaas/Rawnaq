<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Key/value settings store (spec §5.5). Values are cached and invalidated on
 * save/delete so storefront reads cost zero extra queries.
 */
class Setting extends Model
{
    public const CACHE_KEY = 'rawnaq.settings';

    protected $fillable = ['key', 'value'];

    /** Defaults used when a key is missing — keeps views resilient. */
    public static function defaults(): array
    {
        return [
            'store_name_ar' => 'رونق',
            'store_name_en' => 'RAWNAQ',
            'whatsapp_number' => '963965858376',
            'currency' => 'SYP',
            'currency_label_ar' => 'ل.س',
            'currency_label_en' => 'SYP',
            'contact_phone' => '',
            'contact_email' => '',
            'address_ar' => 'دمشق - سوريا',
            'address_en' => 'Damascus - Syria',
            'working_hours_ar' => 'يومياً 10 صباحاً – 9 مساءً',
            'working_hours_en' => 'Daily 10:00 – 21:00',
            'instagram_url' => '#',
            'facebook_url' => '#',
            'tiktok_url' => '#',
            'shipping_note_ar' => 'أجور التوصيل نُتفق عليها معك على واتساب حسب المدينة.',
            'shipping_note_en' => 'Delivery cost is agreed with you on WhatsApp per city.',
            'seo_title_ar' => 'رونق — أزياء تليق بك',
            'seo_title_en' => 'RAWNAQ — Style that fits you',
            'seo_description_ar' => 'متجر رونق للألبسة النسائية والرجالية وإكسسوارات الهدايا. تصفح المجموعات الجديدة وأرسل طلبك عبر واتساب.',
            'seo_description_en' => 'RAWNAQ store for women & men clothing plus gift accessories. Browse new collections and order via WhatsApp.',
            'low_stock_threshold' => '3',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    public static function allCached(): array
    {
        return array_merge(
            self::defaults(),
            Cache::rememberForever(self::CACHE_KEY, fn () => self::query()->pluck('value', 'key')->all()),
        );
    }

    public static function get(string $key, mixed $default = null): ?string
    {
        $settings = self::allCached();

        return $settings[$key] ?? $default;
    }

    public static function set(string $key, ?string $value): void
    {
        self::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
