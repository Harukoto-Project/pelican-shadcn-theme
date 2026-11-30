<?php

namespace Harukoto\HaruTheme;

use App\Services\Helpers\ThemeService;

class MaterialIcons
{
    private ?array $icons = null;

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
