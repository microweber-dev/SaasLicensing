<?php

namespace Modules\SaasLicensing\Filament\Resources\LicensedProductResource\Pages;

use Modules\SaasLicensing\Filament\Resources\LicensedProductResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLicensedProducts extends ListRecords
{
    protected static string $resource = LicensedProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
} 