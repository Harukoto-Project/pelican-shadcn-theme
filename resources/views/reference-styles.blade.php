@php($nonce = app(\Illuminate\Foundation\Vite::class)->cspNonce())
<style @if ($nonce) nonce="{{ $nonce }}" @endif>
    body:has(> .haru-reference-header) {
        display: flex;
        height: 100dvh;
        margin: 0;
        flex-direction: column;
        font: 0.8125rem/1.5 system-ui, sans-serif;
    }

    .haru-reference-header {
        display: flex;
        min-height: 2.75rem;
        flex: none;
        align-items: center;
        gap: 0.75rem;
        padding-inline: 1rem;
        border-block-end: 1px solid #e4e4e7;
        background: #fff;
        color: #27272a;
    }

    :where([data-theme="dark"], .dark) .haru-reference-header {
        border-color: #3d3d41;
        background: #18181b;
        color: #f4f4f5;
    }

    .haru-reference-header a {
        color: inherit;
        font-weight: 600;
        text-decoration: none;
    }

    .haru-reference-header a:is(:hover, :focus-visible) {
        text-decoration: underline;
    }

    .haru-reference-header ~ :is(elements-api, #app, #fabric) {
        min-height: 0;
        flex: 1;
        overflow: auto;
    }
</style>
