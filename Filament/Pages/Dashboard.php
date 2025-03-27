<?php

namespace Modules\SaasLicensing\Filament\Pages;

use Filament\Pages\Page;
use Modules\SaasLicensing\Filament\Widgets\LicenseStatsOverview;
use Modules\SaasLicensing\Filament\Widgets\LicenseListWidget;

class Dashboard extends Page
{
    protected static string $view = 'modules.saaslicensing::filament.pages.dashboard';

    protected static ?string $slug = 'license-server-dashboard';

    protected static ?int $navigationSort = 0;

    protected static ?string $navigationIcon = 'heroicon-o-key';

    protected static ?string $navigationGroup = 'Licensing';

    protected static ?string $title = 'License Server Dashboard';

    protected function getHeaderWidgets(): array
    {
        return [
            LicenseStatsOverview::class,
        ];
    }

    protected function getFooterWidgets(): array
    {
        return [
            LicenseListWidget::class,
        ];
    }
} 