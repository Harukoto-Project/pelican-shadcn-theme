@php
    $value = $getValue();
    $copyable = $isCopyable($value);
@endphp

<div class="haru-console-stat">
    <span class="haru-console-stat-label">{{ $getLabel() }}</span>
    @if ($copyable)
        <button
            type="button"
            class="haru-console-stat-value"
            x-on:click="
                navigator.clipboard.writeText(@js($getCopyableState($value) ?? $value));
                $tooltip(@js($getCopyMessage($value)), {
                    theme: $store.theme,
                    timeout: @js($getCopyMessageDuration($value)),
                });
            "
        >
            <span>{{ $value }}</span>
            <x-filament::icon icon="tabler-copy" :size="\Filament\Support\Enums\IconSize::Small" />
        </button>
    @else
        <span class="haru-console-stat-value">{{ $value }}</span>
    @endif
</div>
