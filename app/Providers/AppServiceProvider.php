<?php

namespace App\Providers;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Observers\ProductObserver;
use App\Observers\ProductVariantObserver;
use App\Services\ShopNavService;
use Filament\Forms\Components\BaseFileUpload;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Product::observe(ProductObserver::class);
        ProductVariant::observe(ProductVariantObserver::class);

        // Nav tree is needed by the layout AND shop pages AND header/footer/nav
        View::composer(
            ['layouts.shop', 'shop.*', 'components.header', 'components.mobile-nav', 'components.footer'],
            function ($view) {
                $view->with('shopDepartments', app(ShopNavService::class)->departments());
            }
        );

        /*
         * FilePond preview fix (مشكلة عامة): الافتراضي في Filament يترك
         * `url = null` فيجلب FilePond القيمة الخام (`img/...`) كرابط نسبي
         * مقابل صفحة الإدارة → 404 "Failed to fetch" ولا تظهر المعاينة.
         * الحل الرسمي: تمرير رابط عام قابل للجلب لكل ملف موجود.
         */
        FileUpload::configureUsing(function (BaseFileUpload $component): void {
            $component->getUploadedFileUsing(function (BaseFileUpload $component, $file): ?array {
                if (! is_string($file) || blank($file)) {
                    return null;
                }

                $disk = $component->getDisk();

                if (! $disk->exists($file)) {
                    return null;
                }

                // رابط جذر-نسبي (/storage/...) قابل لـ fetch من FilePond
                $url = $disk->url($file);
                $appUrl = rtrim((string) config('app.url'), '/');

                if ($appUrl !== '' && str_starts_with($url, $appUrl)) {
                    $url = substr($url, strlen($appUrl));
                }

                return [
                    'url' => $url,
                    'name' => basename($file),
                    'size' => $disk->size($file),
                    'type' => $disk->mimeType($file),
                ];
            });
        });
    }
}
