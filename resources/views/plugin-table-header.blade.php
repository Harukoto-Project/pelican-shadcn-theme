<div class="haru-plugin-toolbar">
    <div class="haru-plugin-tabs" role="group" aria-label="{{ __('filament-panels::resources/pages/list-records.tabs.label') }}">
        @foreach ($tabs as $key => $tab)
            <button
                type="button"
                wire:key="{{ $page->getId() }}.haru-plugin-tab.{{ $key }}"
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
                    <span class="haru-plugin-tab-count">{{ $badge }}</span>
                @endif
            </button>
        @endforeach
    </div>
    <div class="haru-plugin-actions">
        @foreach ($actions as $action)
            @if ($action->isVisible())
                {{ $action }}
            @endif
        @endforeach
    </div>
</div>
