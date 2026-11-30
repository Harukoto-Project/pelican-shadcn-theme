<?php

namespace Harukoto\HaruTheme\Tables;

use App\Enums\ServerResourceType;
use App\Filament\App\Resources\Servers\Pages\ListServers;
use App\Filament\Server\Pages\Console;
use App\Models\Server;
use App\Services\Helpers\ThemeService;
use Filament\Facades\Filament;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View;

class TopTable extends Table
{
    public function render(): View
    {
        $page = $this->getLivewire();
        if (
            !$page instanceof ListServers
            || Filament::getCurrentOrDefaultPanel()->getId() !== 'app'
            || !app(ThemeService::class)->isActive('haru-theme')
        ) {
            return parent::render();
        }

        $records = $page->getTableRecords();
        $servers = $records->getCollection();
        $servers->loadMissing(['allocation', 'transfer', 'subusers' => fn ($query) => $query->where('user_id', user()->id)]);

        return view('haru-theme::top', [
            'table' => $this,
            'componentId' => $page->getId(),
            'data' => [
                'rows' => $servers->map($this->presentServer(...))->values(),
                'search' => $page->getTableSearch(),
                'sortDirection' => $page->getTableSortDirection(),
                'canSort' => $this->getColumn('name')?->isSortable() ?? false,
                'page' => $records->currentPage(),
                'lastPage' => $records->lastPage(),
                'pageName' => $records->getPageName(),
                'perPage' => $records->perPage(),
                'pageOptions' => $this->getPaginationPageOptions(),
                'total' => $records->total(),
                'empty' => $this->isFiltered() || filled($page->getTableSearch())
                    ? trans('haru-theme::top.no_matches')
                    : (string) $this->getEmptyStateHeading(),
                'labels' => [
                    ...trans('haru-theme::top'),
                    'server' => trans('server/dashboard.server'),
                    'status' => trans('server/dashboard.status'),
                    'cpu' => trans('server/dashboard.cpu'),
                    'memory' => trans('server/dashboard.memory'),
                    'disk' => trans('server/dashboard.disk'),
                    'power' => trans('server/dashboard.power_actions'),
                    'server_count' => trans_choice('haru-theme::top.server_count', $records->total()),
                ],
            ],
        ]);
    }

    private function presentServer(Server $server): array
    {
        $condition = $server->condition;
        $resources = $server->retrieveResources();
        $actions = ListServers::getPowerActionGroup()->table($this)->record($server);

        return [
            'key' => $server->getKey(),
            'name' => $server->name,
            'description' => $server->description,
            'address' => $server->allocation?->display_address,
            'url' => Console::getUrl(panel: 'server', tenant: $server),
            'status' => $condition->getLabel(),
            'statusColor' => $condition->getColor(),
            'cpu' => isset($resources['cpu_absolute']) ? $server->formatResource(ServerResourceType::CPU, 0) : null,
            'memory' => isset($resources['memory_bytes']) ? $server->formatResource(ServerResourceType::Memory) : null,
            'disk' => isset($resources['disk_bytes']) ? $server->formatResource(ServerResourceType::Disk) : null,
            'actions' => $actions->isHidden()
                ? []
                : collect($actions->getFlatActions())
                    ->filter(fn ($action) => $action->record($server)->isVisible())
                    ->map(fn ($action) => [
                        'name' => $action->getName(),
                        'label' => (string) $action->getLabel(),
                    ])
                    ->values(),
        ];
    }
}
