<?php

namespace Modules\SaasLicensing\Resources\Filament\Resources\LicenseResource\Pages;

use Modules\SaasLicensing\Resources\Filament\Resources\LicenseResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLicenses extends ListRecords
{
    protected static string $resource = LicenseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
} 