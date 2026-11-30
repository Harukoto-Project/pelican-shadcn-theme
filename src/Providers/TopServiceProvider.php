<?php

namespace Harukoto\HaruTheme\Providers;

use App\Filament\Admin\Resources\Plugins\Pages\ListPlugins;
use App\Filament\App\Resources\Servers\Pages\ListServers;
use App\Services\Helpers\ThemeService;
use Filament\Navigation\NavigationItem;
use Filament\Schemas\Components\Tabs;
use Filament\Support\Icons\IconManager;
use Filament\Tables\Table;
use Harukoto\HaruTheme\MaterialIconManager;
use Harukoto\HaruTheme\MaterialIcons;
use Harukoto\HaruTheme\Navigation\MaterialNavigationItem;
use Harukoto\HaruTheme\Tables\PluginTable;
use Harukoto\HaruTheme\Tables\TopTable;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View;

class TopServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(MaterialIcons::class);
        $this->app->extend(IconManager::class, fn (IconManager $original) => new MaterialIconManager($original));
        $this->app->bind(NavigationItem::class, MaterialNavigationItem::class);

        $this->app->bind(Table::class, function ($app, array $parameters): Table {
            $livewire = $parameters['livewire'];

            return match (true) {
                $livewire instanceof ListServers => new TopTable($livewire),
                $livewire instanceof ListPlugins => new PluginTable($livewire),
                default => new Table($livewire),
            };
        });
    }

    public function boot(): void
    {
        Tabs::configureUsing(fn (Tabs $tabs) => $tabs->extraAttributes(
            fn (): array => $tabs->getKey(isAbsolute: false) === 'resourceTabs'
                && $tabs->getLivewire() instanceof ListPlugins
                ? ['data-haru-plugin-native-tabs' => '']
                : [],
            merge: true,
        ));

        $views = plugin_path('haru-theme', 'resources', 'views');

        $this->app['view']->creator('filament::components.icon', function (View $view) use ($views): void {
            $path = $views . DIRECTORY_SEPARATOR . 'material-icon.blade.php';
            if (is_file($path)) {
                $view->setPath($path);
            }
        });

        $this->app['view']->creator('docs.api-index', function (View $view) use ($views): void {
            $path = $views . DIRECTORY_SEPARATOR . 'api-index.blade.php';
            if (is_file($path) && app(ThemeService::class)->isActive('haru-theme')) {
                $view->setPath($path);
            }
        });

        $this->app['view']->creator('filament.components.server-small-data-block', function (View $view) use ($views): void {
            $path = $views . DIRECTORY_SEPARATOR . 'server-stat.blade.php';
            if (is_file($path) && app(ThemeService::class)->isActive('haru-theme')) {
                $view->setPath($path);
            }
        });
    }
}
