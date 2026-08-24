<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use Filament\Resources\Pages\ViewRecord;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    public function getHeading(): string
    {
        return __('resources.order.view_title');
    }

    public function getSubheading(): string
    {
        return __('resources.order.view_subtitle');
    }
}
