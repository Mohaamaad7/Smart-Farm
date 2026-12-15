<?php

declare(strict_types=1);

namespace App\Providers\Filament;

use App\Filament\Auth\Login;
use App\Http\Middleware\EnterPlatformContext;
use App\Providers\Filament\Concerns\ConfiguresRfmPanel;
use Filament\Http\Middleware\Authenticate;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Widgets\AccountWidget;

/**
 * Platform owner panel (/admin): catalogs, templates, tenants, plans, translations.
 * Restricted to users with is_platform_admin = true.
 */
class AdminPanelProvider extends PanelProvider
{
    use ConfiguresRfmPanel;

    public function panel(Panel $panel): Panel
    {
        return $this->configureRfmPanel($panel)
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            ->brandName('RFM · Platform')
            ->discoverResources(in: app_path('Filament/Admin/Resources'), for: 'App\Filament\Admin\Resources')
            ->discoverPages(in: app_path('Filament/Admin/Pages'), for: 'App\Filament\Admin\Pages')
            ->pages([Dashboard::class])
            ->discoverWidgets(in: app_path('Filament/Admin/Widgets'), for: 'App\Filament\Admin\Widgets')
            ->widgets([AccountWidget::class])
            ->authMiddleware([
                Authenticate::class,
                EnterPlatformContext::class,
            ]);
    }
}
