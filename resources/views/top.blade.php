<div data-haru-top data-component-id="{{ $componentId }}" wire:poll.visible.15s>
    <section class="rounded-md border border-border bg-card text-foreground">
        @if ($table->isFilterable())
            <details class="group border-b border-border px-3">
                <summary class="flex h-9 w-fit cursor-pointer list-none items-center gap-2 text-xs font-medium focus-visible:outline-2 focus-visible:outline-offset-2">
                    <x-filament::icon icon="heroicon-o-funnel" class="size-3.5" />
                    {{ __('haru-theme::top.filters') }}
                    @if ($count = $table->getActiveFiltersCount())
                        <span class="text-muted-foreground">({{ $count }})</span>
                    @endif
                </summary>
                <div class="pb-3">
                    <x-filament-tables::filters
                        :apply-action="$table->getFiltersApplyAction()"
                        :form="$table->getFiltersForm()"
                        :reset-action="$table->getFiltersResetAction()"
                        :reset-action-position="$table->getFiltersResetActionPosition()"
                    />
                </div>
            </details>
        @endif

        <div data-haru-state="{{ json_encode($data, JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE) }}">
            <div data-haru-root wire:ignore>
                <div class="space-y-2 p-3" role="status" aria-label="{{ __('haru-theme::top.loading') }}">
                    <div class="h-8 w-48 rounded-md bg-muted"></div>
                    <div class="h-9 rounded-md bg-muted"></div>
                </div>
            </div>
        </div>
    </section>

    <x-filament-actions::modals />
</div>
