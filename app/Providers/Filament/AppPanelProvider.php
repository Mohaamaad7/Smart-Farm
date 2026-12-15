<?php

declare(strict_types=1);

namespace App\Providers\Filament;

use App\Filament\App\Pages\Tenancy\EditFarmProfile;
use App\Filament\App\Pages\Tenancy\RegisterFarm;
use App\Filament\Auth\Login;
use App\Filament\Auth\Register;
use App\Filament\Auth\RequestPasswordReset;
use App\Filament\Auth\ResetPassword;
use App\Http\Middleware\SyncFarmContext;
use App\Models\Farm;
use App\Providers\Filament\Concerns\ConfiguresRfmPanel;
use Filament\Http\Middleware\Authenticate;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Widgets\AccountWidget;

/**
 * Farm (tenant) panel (/app/{farm}): everything a subscribing farm works with.
 * Tenancy per ADR-0002; the Filament tenant is mirrored into FarmContext.
 */
class AppPanelProvider extends PanelProvider
{
    use ConfiguresRfmPanel;

    public function panel(Panel $panel): Panel
    {
        return $this->configureRfmPanel($panel)
            ->default()
            ->id('app')
            ->path('app')
            ->login(Login::class)
            ->registration(Register::class)
            ->passwordReset(RequestPasswordReset::class, ResetPassword::class)
            ->profile()
            ->tenant(Farm::class, slugAttribute: 'slug')
            ->tenantRegistration(RegisterFarm::class)
            ->tenantProfile(EditFarmProfile::class)
            ->tenantMiddleware([SyncFarmContext::class], isPersistent: true)
            ->discoverResources(in: app_path('Filament/App/Resources'), for: 'App\Filament\App\Resources')
            ->discoverPages(in: app_path('Filament/App/Pages'), for: 'App\Filament\App\Pages')
            ->pages([Dashboard::class])
            ->discoverWidgets(in: app_path('Filament/App/Widgets'), for: 'App\Filament\App\Widgets')
            ->widgets([AccountWidget::class])
            ->authMiddleware([Authenticate::class]);
    }
}
