<?php

namespace App\Filament\Resources\Products\Pages;

use App\Actions\Products\SyncProductGallery;
use App\Filament\Resources\Products\ProductResource;
use Filament\Resources\Pages\EditRecord;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    /**
     * املأ حقل المعرض بالصور الموجودة (مساراتها) حتى يراها المحرّر ويديرها.
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['gallery'] = $this->getRecord()->images()->pluck('path')->all();

        return $data;
    }

    /**
     * مزامنة معرض الصور مع جدول files (polymorphic) بعد الحفظ.
     */
    protected function afterSave(): void
    {
        $paths = $this->form->getRawState()['gallery'] ?? [];

        if (is_array($paths)) {
            app(SyncProductGallery::class)->execute($this->record, $paths);
        }
    }
}
