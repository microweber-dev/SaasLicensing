<?php

namespace Modules\SaasLicensing\Providers;

use Filament\Panel;
use Filament\Support\Colors\Color;
use MicroweberPackages\MicroweberFilamentTheme\MicroweberFilamentTheme;
use MicroweberPackages\Admin\Filament\FilamentAdminPanelProvider;

class SaasLicensingFilamentAdminPanelProvider extends FilamentAdminPanelProvider
{
    public string $filamentId = 'admin-saas-licensing';
    public string $filamentPath = 'admin/saas-licensing'; 

    public function panel(Panel $panel): Panel
    {
        $panel
            ->id('admin-saas-licensing')
            ->path('admin/saas-licensing')
            ->globalSearch(true)
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->font('Inter')
            ->brandLogoHeight('34px')
            ->brandLogo(fn () => mw()->ui->admin_logo())
            ->brandName(fn () => mw()->ui->brand_name() . ' Panel')
            ->unsavedChangesAlerts()
            ->sidebarWidth('15rem')
            ->databaseNotifications(true)
            ->colors([
                'primary' => Color::Blue,
            ])
            ->discoverPages(
                in: __DIR__ . '/../Filament/Pages',
                for: 'Modules\\SaasLicensing\\Filament\\Pages'
            )
            ->discoverResources(
                in: __DIR__ . '/../Filament/Resources',
                for: 'Modules\\SaasLicensing\\Filament\\Resources'
            )
            ->discoverWidgets(
                in: __DIR__ . '/../Filament/Widgets',
                for: 'Modules\\SaasLicensing\\Filament\\Widgets'
            )
            ->middleware($this->getPanelMiddlewares())
            ->authGuard('web')
            ->authMiddleware([

                //  Authenticate::class,
                \MicroweberPackages\Filament\Http\Middleware\AuthenticateAdmin::class,
                //  Admin::class,

            ]);

        $panel->plugin(new MicroweberFilamentTheme());

      //  MicroweberFilamentTheme::configure();

        return $panel;
    }
}
