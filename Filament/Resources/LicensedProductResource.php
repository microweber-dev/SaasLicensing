<?php

namespace Modules\SaasLicensing\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Modules\SaasLicensing\Filament\Resources\LicensedProductResource\Pages\CreateLicensedProduct;
use Modules\SaasLicensing\Filament\Resources\LicensedProductResource\Pages\EditLicensedProduct;
use Modules\SaasLicensing\Filament\Resources\LicensedProductResource\Pages\ListLicensedProducts;
use Modules\SaasLicensing\Models\LicensedProduct;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;

class LicensedProductResource extends Resource
{
    protected static ?string $model = LicensedProduct::class;
    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static ?string $navigationGroup = 'Licensing';
    protected static ?string $navigationLabel = 'Licensed Products';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('licensable_type')
                    ->options([
                        'products' => 'Products',
                        'subscription_plans' => 'Subscription Plans',
                    ])
                    ->required(),
                TextInput::make('licensable_id')
                    ->required()
                    ->numeric(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('licensableTypeName')
                    ->label('Type')
                    ->sortable(),
                TextColumn::make('title')
                    ->label('Product Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('licensable_id')
                    ->label('ID')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('licensable_type')
                    ->options([
                        'products' => 'Products',
                        'subscription_plans' => 'Subscription Plans',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLicensedProducts::route('/'),
            'create' => CreateLicensedProduct::route('/create'),
            'edit' => EditLicensedProduct::route('/{record}/edit'),
        ];
    }
}
