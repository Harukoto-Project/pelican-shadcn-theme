<div class="haru-resource-toolbar">
    @if ($heading || $description)
        <div class="haru-resource-description">
            @if ($heading)
                <h2>{{ $heading }}</h2>
            @endif
            @if ($description)
                <p>{{ $description }}</p>
            @endif
        </div>
    @endif

    @if ($tabs)
    <div class="haru-resource-tabs" role="group" aria-label="{{ __('filament-panels::resources/pages/list-records.tabs.label') }}">
        @foreach ($tabs as $key => $tab)
            <button
                type="button"
                wire:key="{{ $page->getId() }}.haru-resource-tab.{{ $key }}"
                wire:click="$set('activeTab', @js((string) $key))"
                wire:loading.attr="disabled"
                wire:target="activeTab"
                aria-pressed="{{ (string) $page->activeTab === (string) $key ? 'true' : 'false' }}"
            >
                @if ($icon = $tab->getIcon())
                    <x-filament::icon :icon="$icon" />
                @endif
                {{ $tab->getLabel() }}
                @if (filled($badge = $tab->getBadge()))
                    <span class="haru-resource-tab-count">{{ $badge }}</span>
                @endif
            </button>
        @endforeach
    </div>
    @endif

    @if ($actions)
    <div class="haru-resource-actions">
        @foreach ($actions as $action)
            {{ $action }}
        @endforeach
    </div>
    @endif
</div>
