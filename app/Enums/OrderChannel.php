<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum OrderChannel: string implements HasLabel
{
    case Whatsapp = 'whatsapp';

    public function getLabel(): string
    {
        return __('resources.order.channels.'.$this->value);
    }
}
