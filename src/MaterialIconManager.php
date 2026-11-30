<?php

namespace Harukoto\HaruTheme;

use BackedEnum;
use Filament\Support\Icons\IconManager;
use Illuminate\Contracts\Support\Htmlable;

class MaterialIconManager extends IconManager
{
    public function __construct(private IconManager $original) {}

    public function register(array $icons): void
    {
        $this->original->register($icons);
    }

    public function resolve(string|array $alias): string|BackedEnum|Htmlable|null
    {
        return app(MaterialIcons::class)->resolve($this->original->resolve($alias));
    }
}
