<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum CollectionType: string implements HasLabel
{
    case Manual = 'manual';
    case Automatic = 'automatic';

    public function getLabel(): string
    {
        return __('resources.collection.types.'.$this->value);
    }
}
