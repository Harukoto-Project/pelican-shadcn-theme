<?php

namespace Harukoto\HaruTheme\Tables;

use App\Services\Helpers\ThemeService;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View;

class ResourceTable extends Table
{
    public function render(): View
    {
        $page = $this->getLivewire();
        if (
            $page instanceof ListRecords
            && app(ThemeService::class)->isActive('haru-theme')
            && $this->getHeader() === null
        ) {
            $tabs = $page->getCachedTabs();
            $actions = $page->isTableReordering() ? [] : array_filter(
                $this->getHeaderActions(),
                fn ($action) => $action->isVisible(),
            );
            $heading = $this->getHeading();
            $description = $this->getDescription();

            if ($tabs || $actions || filled($heading) || filled($description)) {
                $this->header(fn () => view('haru-theme::resource-table-header', [
                    'page' => $page,
                    'tabs' => $tabs,
                    'actions' => $actions,
                    'heading' => $heading,
                    'description' => $description,
                ]));
            }
        }

        return parent::render();
    }
}
