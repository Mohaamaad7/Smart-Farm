<?php

declare(strict_types=1);

namespace App\Providers\Filament\Concerns;

use App\Http\Middleware\SetLocale;
use Filament\Actions\Action;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\Support\Colors\Color;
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
            ->font('IBM Plex Sans Arabic')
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
