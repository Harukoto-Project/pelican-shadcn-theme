<?php

namespace Harukoto\HaruTheme\Navigation;

use BackedEnum;
use Filament\Navigation\NavigationItem;
use Harukoto\HaruTheme\MaterialIcons;
use Illuminate\Contracts\Support\Htmlable;

class MaterialNavigationItem extends NavigationItem
{
    public function getIcon(): string|BackedEnum|Htmlable|null
    {
        return app(MaterialIcons::class)->resolve(parent::getIcon());
    }

    public function getActiveIcon(): string|BackedEnum|Htmlable|null
    {
        return app(MaterialIcons::class)->resolve(parent::getActiveIcon());
    }
}
