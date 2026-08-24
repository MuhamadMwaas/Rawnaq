<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Product;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        // The whole layout (sidebar + content cards grid) lives in the Blade
        // view: the modal renders this schema nested under Filament-owned
        // wrappers whose grid columns we cannot control reliably, so native
        // Grid/columnSpan stacking is bypassed entirely.
        return $schema
            ->components([
                View::make('filament.products.product-details')
                    ->columnSpanFull(),
            ]);
    }

    /** Text color class for the stock value in the sidebar overview card. */
    public static function stockColor(Product $record): string
    {
        if (! $record->stock_tracking) {
            return 'text-gray-400';
        }

        return match (true) {
            $record->totalStock() === 0 => 'text-danger-600',
            $record->totalStock() <= 3 => 'text-warning-600',
            default => 'text-success-600',
        };
    }
}
