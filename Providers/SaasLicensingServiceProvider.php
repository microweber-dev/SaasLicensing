<?php

namespace Modules\SaasLicensing\Providers;

use Filament\Facades\Filament;
use Filament\Navigation\NavigationItem;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use MicroweberPackages\LaravelModules\Providers\BaseModuleServiceProvider;
use MicroweberPackages\Filament\Facades\FilamentRegistry;
use MicroweberPackages\Microweber\Facades\Microweber;
use MicroweberPackages\User\Models\User;


class SaasLicensingServiceProvider extends BaseModuleServiceProvider
{
    protected string $moduleName = 'SaasLicensing';

    protected string $moduleNameLower = 'saaslicensing';

    /**
     * Boot the application events.
     */
    public function boot(): void
    {

        Filament::serving(function () {
//            Filament::registerNavigationGroups([
//                NavigationGroup::make()
//                    ->label('SaaS')
//            ]);
        Filament::registerNavigationItems([
            NavigationItem::make('Licensing')
                ->url('/admin/saas-licensing', shouldOpenInNewTab: true)
                ->icon('heroicon-o-lock-closed')
//                    ->group('SaaS')
//                    ->sort(3),
        ]);
    });


    }

    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->registerTranslations();
        $this->registerConfig();
        $this->registerViews();
        $this->loadMigrationsFrom(module_path($this->moduleName, 'database/migrations'));


       // $this->loadRoutesFrom(module_path($this->moduleName, 'routes/web.php'));

        // Register filament page for Microweber module settings
        // FilamentRegistry::registerPage(SaasLicensingModuleSettings::class);

        // Register Microweber module
        // Microweber::module(\Modules\SaasLicensing\Microweber\SaasLicensingModule::class);



        $this->app->register(SaasLicensingFilamentAdminPanelProvider::class);


    }

}
