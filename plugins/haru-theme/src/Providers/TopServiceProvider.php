<?php

namespace Harukoto\HaruTheme\Providers;

use App\Filament\App\Resources\Servers\Pages\ListServers;
use App\Services\Helpers\ThemeService;
use Filament\Navigation\NavigationItem;
use Filament\Support\Icons\IconManager;
use Filament\Tables\Table;
use Harukoto\HaruTheme\MaterialIconManager;
use Harukoto\HaruTheme\MaterialIcons;
use Harukoto\HaruTheme\Navigation\MaterialNavigationItem;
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

            return $livewire instanceof ListServers ? new TopTable($livewire) : new Table($livewire);
        });
    }

    public function boot(): void
    {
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
    }
}
