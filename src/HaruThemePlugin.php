<?php

namespace Harukoto\HaruTheme;

use App\Contracts\Plugins\HasTheme;
use App\Filament\App\Resources\Servers\Pages\ListServers;
use App\Services\Helpers\ThemeService;
use Filament\Facades\Filament;
use Filament\Panel;
use Filament\View\PanelsRenderHook;
use Illuminate\Foundation\Vite;

class HaruThemePlugin implements HasTheme
{
    public function getId(): string
    {
        return 'haru-theme';
    }

    public function register(Panel $panel): void
    {
        $panel->renderHook(PanelsRenderHook::BODY_START, function (): string {
            return app(ThemeService::class)->isActive($this->getId())
                ? '<span hidden data-haru-theme></span>'
                : '';
        });

        if (in_array($panel->getId(), ['admin', 'server'], true)) {
            $panel->renderHook(PanelsRenderHook::HEAD_END, function () {
                return app(ThemeService::class)->isActive($this->getId())
                    ? view('haru-theme::workspace-styles')
                    : '';
            });

            $panel->renderHook(PanelsRenderHook::SIDEBAR_NAV_START, function () {
                if (!app(ThemeService::class)->isActive($this->getId())) {
                    return '';
                }

                return view('haru-theme::workspace-links', [
                    'serversUrl' => ListServers::getUrl(panel: 'app'),
                ]);
            });

            $panel->renderHook(PanelsRenderHook::PAGE_HEADER_HEADING_BEFORE, function () use ($panel) {
                if (!app(ThemeService::class)->isActive($this->getId())) {
                    return '';
                }

                return view('haru-theme::workspace-heading', [
                    'panelId' => $panel->getId(),
                    'server' => $panel->getId() === 'server' ? Filament::getTenant() : null,
                ]);
            });
        }

        if ($panel->getId() !== 'app') {
            return;
        }

        $panel->renderHook(PanelsRenderHook::STYLES_AFTER, function () {
            return app(ThemeService::class)->isActive($this->getId())
                ? app(Vite::class)('plugins/haru-theme/resources/js/top.js')
                : '';
        }, scopes: ListServers::class);

        $panel->renderHook(PanelsRenderHook::TOPBAR_LOGO_AFTER, function () {
            $user = Filament::auth()->user();
            if (!$user || !app(ThemeService::class)->isActive($this->getId())) {
                return '';
            }

            $admin = Filament::getPanel('admin');

            return view('haru-theme::top-navigation', [
                'serversUrl' => ListServers::getUrl(panel: 'app'),
                'adminUrl' => $user->canAccessPanel($admin) ? $admin->getUrl() : null,
            ]);
        });
    }

    public function boot(Panel $panel): void {}

    public function getThemeColors(): array
    {
        return [];
    }

    public function getThemeFont(): ?string
    {
        return null;
    }

    public function getThemeViteEntry(): string
    {
        return 'plugins/haru-theme/resources/css/theme.css';
    }

    public function getThemeRenderHooks(): array
    {
        return [];
    }
}
