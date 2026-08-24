<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum BannerPosition: string implements HasLabel
{
    case HomeHero = 'home_hero';
    case HomeStrip = 'home_strip';
    case CategoryTop = 'category_top';

    public function getLabel(): string
    {
        return __('resources.banner.positions.'.$this->value);
    }
}
