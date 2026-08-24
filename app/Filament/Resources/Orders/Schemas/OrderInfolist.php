<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        // The whole layout (summary strip + items/WhatsApp cards + customer
        // totals sidebar) lives in one Blade view — matching the approved
        // design pixel-for-pixel, immune to schema grid nesting behavior.
        return $schema
            ->components([
                View::make('filament.orders.order-details')
                    ->columnSpanFull(),
            ]);
    }
}
