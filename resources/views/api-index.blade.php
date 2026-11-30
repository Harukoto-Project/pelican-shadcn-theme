<x-filament-panels::layout.simple :has-topbar="false">
    <div class="fi-simple-page">
        <div class="fi-simple-page-content">
            <header class="fi-simple-header">
                <h1 class="fi-simple-header-heading">{{ __('haru-theme::top.api_documentation') }}</h1>
                @guest
                    <p class="fi-simple-header-subheading">{{ __('haru-theme::top.api_sign_in') }}</p>
                @endguest
            </header>

            <ul class="haru-api-links">
                <li>
                    <a class="fi-btn fi-outlined" href="{{ url('/docs/api/application') }}">
                        <x-filament::icon icon="tabler-code" />
                        {{ __('haru-theme::top.application_api') }}
                    </a>
                </li>
                <li>
                    <a class="fi-btn fi-outlined" href="{{ url('/docs/api/client') }}">
                        <x-filament::icon icon="tabler-code" />
                        {{ __('haru-theme::top.client_api') }}
                    </a>
                </li>
            </ul>
        </div>
    </div>
</x-filament-panels::layout.simple>
