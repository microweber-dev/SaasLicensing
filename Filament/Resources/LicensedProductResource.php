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
use Modules\Product\Models\Product;
use Modules\SaasBilling\Models\SubscriptionPlan;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Illuminate\Support\Str;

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
                        'product' => 'Product',
                        'subscription_plans' => 'Subscription Plans',
                    ])
                    ->required()
                    ->live(),
                Select::make('licensable_id')
                    ->options(function (callable $get) {
                        $type = $get('licensable_type');
                        if ($type === 'subscription_plans') {
                            return SubscriptionPlan::pluck('name', 'id')->toArray();
                        } elseif ($type === 'product') {
                            return Product::active()->pluck('title', 'id')->toArray();
                        }
                        return [];
                    })
                    ->required()
                    ->searchable()
                    ->preload()
                    ->live(),
                TextInput::make('licensable_prefix')
                    ->label('License Prefix')
                    ->placeholder('Enter a prefix for license keys')
                    ->helperText('This prefix will be used when generating license keys')
                    ->maxLength(50)
                    ->afterStateUpdated(function ($state, callable $set, Get $get) {
                        if (!empty($state)) {
                            $set('licensable_prefix', self::generatePrefix($state));
                        }
                    })
                    ->reactive()
                    ->afterStateHydrated(function ($component, $state, Get $get, Set $set) {
                        $type = $get('licensable_type');
                        $id = $get('licensable_id');

                        if (empty($state) && $type && $id) {
                            $prefix = '';
                            if ($type === 'product') {
                                $product = Product::find($id);
                                if ($product) {
                                    $prefix = self::generatePrefix($product->title);
                                }
                            } elseif ($type === 'subscription_plans') {
                                $plan = SubscriptionPlan::find($id);
                                if ($plan) {
                                    $prefix = self::generatePrefix($plan->name);
                                }
                            }

                            if (!empty($prefix)) {
                                $set('licensable_prefix', $prefix);
                            }
                        }
                    }),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
//                TextColumn::make('licensableTypeName')
//                    ->label('Type')
//                    ->sortable(),
//                TextColumn::make('title')
//                    ->label('Product Name')
//                    ->searchable()
//                    ->sortable(),
                TextColumn::make('licensable_prefix')
                    ->label('License Prefix')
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
                        'product' => 'Product',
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

    protected static function generatePrefix($string)
    {
        $string = str_replace('-', '', $string);
        $string = Str::slug($string);

        return $string;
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
