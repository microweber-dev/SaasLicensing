<?php

namespace Modules\SaasLicensing\Filament\Resources\IpAddressResource\Pages;

use Modules\SaasLicensing\Filament\Resources\IpAddressResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListIpAddresses extends ListRecords
{
    protected static string $resource = IpAddressResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
} 