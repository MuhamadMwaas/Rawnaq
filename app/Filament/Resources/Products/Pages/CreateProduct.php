<?php

namespace App\Filament\Resources\Products\Pages;

use App\Actions\Products\SyncProductGallery;
use App\Filament\Resources\Products\ProductResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    /**
     * مزامنة معرض الصور مع جدول files (polymorphic) بعد الإنشاء.
     */
    protected function afterCreate(): void
    {
        $paths = $this->form->getRawState()['gallery'] ?? [];

        if (is_array($paths) && $paths !== []) {
            app(SyncProductGallery::class)->execute($this->record, $paths);
        }
    }
}
