<?php

namespace Harukoto\HaruTheme\Tables;

use App\Filament\Admin\Resources\Plugins\Pages\ListPlugins;
use App\Services\Helpers\ThemeService;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View;

class PluginTable extends Table
{
    public function render(): View
    {
        $page = $this->getLivewire();
        if (
            $page instanceof ListPlugins
            && app(ThemeService::class)->isActive('haru-theme')
            && $this->getHeader() === null
        ) {
            $this->header(fn () => view('haru-theme::plugin-table-header', [
                'page' => $page,
                'tabs' => $page->getCachedTabs(),
                'actions' => $page->isTableReordering() ? [] : $this->getHeaderActions(),
            ]));
        }

        return parent::render();
    }
}
