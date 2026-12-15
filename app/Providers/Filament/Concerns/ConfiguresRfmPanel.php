<?php

declare(strict_types=1);

namespace App\Providers\Filament\Concerns;

use App\Http\Middleware\SetLocale;
use Filament\Actions\Action;
use Filament\FontProviders\LocalFontProvider;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\View\View;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/**
 * Shared look & behaviour for every RFM panel (brand, typography, i18n, middleware).
 */
trait ConfiguresRfmPanel
{
    protected function configureRfmPanel(Panel $panel): Panel
    {
        return $panel
            ->brandName('RFM')
            ->brandLogo(fn (): string => asset((string) config('rfm.brand.logo_small')))
            ->brandLogoHeight('2.5rem')
            ->favicon(fn (): string => asset((string) config('rfm.brand.favicon')))
            // Cairo (UI) + Changa (display), self-hosted via @fontsource in the Vite theme.
            ->font('Cairo', provider: LocalFontProvider::class)
            ->viteTheme('resources/css/filament/app/theme.css')
            ->renderHook(
                PanelsRenderHook::AUTH_LOGIN_FORM_AFTER,
                fn (): ?View => filament()->hasRegistration()
                    ? view('filament.auth.switch-prompt', [
                        'text' => __('brand.login.no_account'),
                        'label' => __('brand.login.register'),
                        'url' => filament()->getRegistrationUrl(),
                    ])
                    : null,
            )
            ->renderHook(
                PanelsRenderHook::AUTH_REGISTER_FORM_AFTER,
                fn (): View => view('filament.auth.switch-prompt', [
                    'text' => __('brand.register.have_account'),
                    'label' => __('brand.register.login'),
                    'url' => filament()->getLoginUrl(),
                ]),
            )
            ->colors([
                'primary' => Color::Amber,
                'gray' => Color::Stone,
                'success' => Color::Emerald,
                'danger' => Color::Rose,
                'warning' => Color::Orange,
                'info' => Color::Sky,
            ])
            ->darkMode()
            ->sidebarCollapsibleOnDesktop()
            ->maxContentWidth('full')
            ->userMenuItems($this->localeMenuItems())
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                SetLocale::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ]);
    }

    /**
     * @return array<string, Action>
     */
    private function localeMenuItems(): array
    {
        $items = [];

        foreach ((array) config('rfm.locales') as $code => $meta) {
            $items['locale-'.$code] = Action::make('locale-'.$code)
                ->label($meta['native'])
                ->icon('heroicon-o-language')
                ->url(fn (): string => route('locale.switch', $code))
                ->visible(fn (): bool => app()->getLocale() !== $code);
        }

        return $items;
    }
}
