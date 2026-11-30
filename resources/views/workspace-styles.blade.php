<style @if ($nonce = app(\Illuminate\Foundation\Vite::class)->cspNonce()) nonce="{{ $nonce }}" @endif>
.fi-body:has([data-haru-theme]):is(.fi-panel-admin, .fi-panel-server) {
    --haru-radius: 0.5rem;
    --haru-topbar: #f1f4fa;
    --haru-surface: #f7f9fd;
    --haru-accent: #304d86;
    --haru-selection: #e1e9fb;
    --haru-border: #dce3ee;
    --sidebar-width: 14rem;

    :where(.dark) & {
        --haru-topbar: #191b22;
        --haru-card: #262933;
        --haru-surface: #20232b;
        --haru-border: #363b48;
        --haru-muted: #303542;
        --haru-accent: #b9cefc;
        --haru-selection: #2e3d58;
    }

    .fi-header {
        min-height: 3.25rem;
        padding: 0 0 0.875rem;
        border: 0;
        border-block-end: 1px solid var(--haru-border);
        border-radius: 0;
        background: transparent;
    }

    .fi-header-heading {
        margin-block-start: 0.3125rem;
        font-size: 1.5rem;
    }

    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn,
    .fi-topbar-item.fi-active > .fi-topbar-item-btn {
        border-inline-start: 0;
        background: var(--haru-selection);
        color: var(--haru-accent);
    }

    .haru-workspace-link {
        display: grid;
        grid-template-columns: auto minmax(0, 1fr) auto;
        align-items: center;
        gap: 0.5rem;
        margin-block-end: 0.875rem;
        padding: 0.4375rem;
        border: 1px solid var(--haru-border);
        border-radius: var(--haru-radius);
        background: var(--haru-card);
        color: var(--haru-foreground);
        font-size: 0.75rem;
        font-weight: 600;
        cursor: pointer;

        &:hover { border-color: var(--haru-accent); }

        &:focus-visible {
            outline: 2px solid var(--haru-ring);
            outline-offset: 1px;
        }
    }

    .haru-workspace-icon {
        display: grid;
        width: 1.625rem;
        height: 1.625rem;
        place-items: center;
        border-radius: 0.375rem;
        background: var(--haru-selection);
        color: var(--haru-accent);
    }

    :is(.haru-workspace-icon, .haru-workspace-heading, .haru-plugin-tabs) .fi-icon,
    .haru-workspace-arrow {
        flex: none;
        width: 0.875rem;
        height: 0.875rem;

        > svg {
            display: block;
            width: 100%;
            height: 100%;
        }
    }

    .haru-workspace-heading {
        display: flex;
        align-items: center;
        gap: 0.375rem;
        color: var(--haru-muted-foreground);
        font-size: 0.75rem;
    }

    .fi-ta-header-toolbar {
        background: var(--haru-hover);
    }

    .haru-plugin-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.625rem;
        padding: 0.625rem 0.75rem;
        border-block-end: 1px solid var(--haru-border);
    }

    .haru-plugin-tabs, .haru-plugin-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.25rem;
    }

    .haru-plugin-tabs {
        padding: 0.1875rem;
        border-radius: var(--haru-radius);
        background: var(--haru-muted);

        button {
            display: inline-flex;
            min-height: 1.875rem;
            align-items: center;
            gap: 0.375rem;
            padding-inline: 0.5rem;
            border-radius: 0.375rem;
            color: var(--haru-muted-foreground);
            font-size: 0.75rem;
            font-weight: 500;
            cursor: pointer;

            &:is(:hover, [aria-pressed="true"]) {
                background: var(--haru-card);
                color: var(--haru-accent);
            }

            &:focus-visible { outline: 2px solid var(--haru-ring); }
            &:disabled { cursor: wait; }
        }

    }

    .haru-plugin-tab-count {
        min-width: 1rem;
        font-variant-numeric: tabular-nums;
        text-align: center;
    }

    .fi-page:has(.haru-plugin-toolbar) :is([data-haru-plugin-native-tabs], .fi-sc-component:has(> [data-haru-plugin-native-tabs])) {
        display: none;
    }
}
</style>
