<?php

namespace Modules\SaasLicensing\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Modules\SaasLicensing\Models\License;

class LicenseStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Licenses', License::count())
                ->description('Total number of licenses')
                ->descriptionIcon('heroicon-m-key')
                ->color('primary'),

            Stat::make('Active Licenses', License::where('status', 'active')->count())
                ->description('Currently active licenses')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('Expired Licenses', License::where('status', 'expired')->count())
                ->description('Expired licenses')
                ->descriptionIcon('heroicon-m-x-circle')
                ->color('danger'),

            Stat::make('Lifetime Licenses', License::where('status', 'active')->where('is_lifetime', 1)->count())
                ->description('Lifetime licenses')
                ->descriptionIcon('heroicon-m-sparkles')
                ->color('warning'),
        ];
    }
} 