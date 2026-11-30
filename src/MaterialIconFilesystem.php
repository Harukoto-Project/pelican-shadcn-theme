<?php

namespace Harukoto\HaruTheme;

use Closure;
use Illuminate\Filesystem\Filesystem;

class MaterialIconFilesystem extends Filesystem
{
    public function __construct(private Closure $iconSets) {}

    public function get($path, $lock = false)
    {
        $location = str_replace('\\', '/', (string) $path);

        if (str_ends_with($location, '.svg')) {
            foreach (($this->iconSets)() as $set) {
                $prefix = $set['prefix'] ?? null;
                if (!in_array($prefix, ['tabler', 'heroicon'], true)) {
                    continue;
                }

                foreach ($set['paths'] as $directory) {
                    $directory = rtrim(str_replace('\\', '/', $directory), '/') . '/';
                    if (str_starts_with($location, $directory)) {
                        $name = $prefix . '-' . substr($location, strlen($directory), -4);
                        $icon = app(MaterialIcons::class)->svg($name);

                        return $icon ?? parent::get($path, $lock);
                    }
                }
            }
        }

        return parent::get($path, $lock);
    }
}
