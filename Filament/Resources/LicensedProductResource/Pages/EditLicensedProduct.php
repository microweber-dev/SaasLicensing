<?php

namespace Modules\SaasLicensing\Filament\Resources\LicensedProductResource\Pages;

use Modules\SaasLicensing\Filament\Resources\LicensedProductResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLicensedProduct extends EditRecord
{
    protected static string $resource = LicensedProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
} 