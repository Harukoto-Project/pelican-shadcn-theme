@php
    $stylesheet = plugin_path('haru-theme', 'resources', 'styles', 'panel.css');
    $nonce = app(\Illuminate\Foundation\Vite::class)->cspNonce();
@endphp
<style @if ($nonce) nonce="{{ $nonce }}" @endif>{!! file_get_contents($stylesheet) !!}</style>
