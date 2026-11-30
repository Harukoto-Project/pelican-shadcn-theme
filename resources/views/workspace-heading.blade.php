<div class="haru-workspace-heading">
    @if ($panelId === 'admin')
        <x-filament::icon icon="tabler-layout-dashboard" />
        <span>{{ __('haru-theme::top.admin') }}</span>
    @elseif ($server)
        <x-filament::icon icon="tabler-server" />
        <span>{{ $server->name }}</span>
    @endif
</div>
