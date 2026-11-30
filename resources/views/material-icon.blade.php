@props(['alias' => null, 'icon' => null, 'size' => null])

{{ \Filament\Support\generate_icon_html(app(\Harukoto\HaruTheme\MaterialIcons::class)->resolve($icon), $alias, $attributes, $size) }}
