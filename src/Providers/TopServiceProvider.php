<?php

namespace Harukoto\HaruTheme\Providers;

use App\Filament\App\Resources\Servers\Pages\ListServers;
use App\Services\Helpers\ThemeService;
use BladeUI\Icons\Factory as BladeIconFactory;
use BladeUI\Icons\IconsManifest;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs;
use Filament\Tables\Table;
use Harukoto\HaruTheme\MaterialIconFilesystem;
use Harukoto\HaruTheme\MaterialIcons;
use Harukoto\HaruTheme\Tables\ResourceTable;
use Harukoto\HaruTheme\Tables\TopTable;
use Illuminate\Contracts\Filesystem\Factory as FilesystemFactory;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View;

class TopServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(MaterialIcons::class);
        $this->app->extend(BladeIconFactory::class, function (BladeIconFactory $original, $app): BladeIconFactory {
            $filesystem = new MaterialIconFilesystem(function () use (&$factory): array {
                return $factory->all();
            });
            $factory = new BladeIconFactory(
                $filesystem,
                $app->make(IconsManifest::class),
                $app->make(FilesystemFactory::class),
                config('blade-icons', []),
            );

            foreach ($original->all() as $name => $set) {
                $factory->add($name, $set);
            }

            return $factory;
        });

        $this->app->bind(Table::class, function ($app, array $parameters): Table {
            $livewire = $parameters['livewire'];

            return match (true) {
                $livewire instanceof ListServers => new TopTable($livewire),
                $livewire instanceof ListRecords => new ResourceTable($livewire),
                default => new Table($livewire),
            };
        });
    }

    public function boot(): void
    {
        Tabs::configureUsing(fn (Tabs $tabs) => $tabs->extraAttributes(
            fn (): array => $tabs->getKey(isAbsolute: false) === 'resourceTabs'
                && $tabs->getLivewire() instanceof ListRecords
                ? ['data-haru-resource-native-tabs' => '']
                : [],
            merge: true,
        ));

        $views = plugin_path('haru-theme', 'resources', 'views');

        $this->app['view']->creator([
            'filament-panels::components.sidebar.item',
            'filament-panels::components.topbar.item',
        ], function (View $view): void {
            $icons = app(MaterialIcons::class);
            $data = $view->getData();

            foreach (['icon', 'activeIcon'] as $prop) {
                if ($icon = $icons->navigationIcon($data[$prop] ?? null)) {
                    $view->with($prop, $icon);
                }
            }
        });

        $this->app['view']->creator('docs.api-index', function (View $view) use ($views): void {
            $path = $views . DIRECTORY_SEPARATOR . 'api-index.blade.php';
            if (is_file($path) && app(ThemeService::class)->isActive('haru-theme')) {
                $view->setPath($path);
            }
        });

        $this->app['view']->creator(['scramble::docs', 'scramble::scalar', 'scramble::fabric'], function (View $view) use ($views): void {
            $path = $views . DIRECTORY_SEPARATOR . 'api-reference.blade.php';
            if (is_file($path) && app(ThemeService::class)->isActive('haru-theme')) {
                $view->with('haruReferenceViewPath', $view->getPath())->setPath($path);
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
