<?php

namespace Harukoto\HaruTheme;

use App\Services\Helpers\ThemeService;
use BackedEnum;
use Filament\Support\Contracts\ScalableIcon;
use Filament\Support\Enums\IconSize;
use Illuminate\Support\HtmlString;

class MaterialIcons
{
    private ?array $icons = null;

    public function navigationIcon(mixed $icon): ?HtmlString
    {
        $name = match (true) {
            $icon instanceof ScalableIcon => $icon->getIconForSize(IconSize::Large),
            $icon instanceof BackedEnum => $icon->value,
            default => $icon,
        };
        $svg = is_string($name) ? $this->svg($name) : null;

        return $svg === null ? null : new HtmlString($svg);
    }

    public function svg(string $name): ?string
    {
        if (!app(ThemeService::class)->isActive('haru-theme')) {
            return null;
        }

        $path = plugin_path('haru-theme', 'resources', 'icons', 'material.generated.json');
        $this->icons ??= is_file($path) ? json_decode(file_get_contents($path), true, flags: JSON_THROW_ON_ERROR) : [];

        $baseName = preg_replace('/^heroicon-[cmos]-/', 'heroicon-', $name);
        $svg = $this->icons[$name] ?? $this->icons[$baseName] ?? null;

        return $svg === null ? null : str_replace('<svg viewBox=', '<svg width="24" height="24" viewBox=', $svg);
    }
}
