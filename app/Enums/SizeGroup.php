<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum SizeGroup: string implements HasLabel
{
    case Alpha = 'alpha';
    case Numeric = 'numeric';
    case Shoes = 'shoes';
    case OneSize = 'one_size';

    public function getLabel(): string
    {
        return __('resources.size.groups.'.$this->value);
    }
}
