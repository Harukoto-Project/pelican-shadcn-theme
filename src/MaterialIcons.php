<?php

namespace Harukoto\HaruTheme;

use App\Services\Helpers\ThemeService;
use BackedEnum;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

class MaterialIcons
{
    private ?array $icons = null;

    public function resolve(string|BackedEnum|Htmlable|null $icon): string|BackedEnum|Htmlable|null
    {
        $name = $icon instanceof BackedEnum ? $icon->value : $icon;

        if (!is_string($name) || !app(ThemeService::class)->isActive('haru-theme')) {
            return $icon;
        }

        $path = plugin_path('haru-theme', 'resources', 'icons', 'material.generated.json');
        $this->icons ??= is_file($path) ? json_decode(file_get_contents($path), true, flags: JSON_THROW_ON_ERROR) : [];

        return isset($this->icons[$name]) ? new HtmlString($this->icons[$name]) : $icon;
    }
}
