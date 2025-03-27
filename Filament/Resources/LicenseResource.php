<?php

namespace Modules\SaasLicensing\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Modules\SaasLicensing\Filament\Resources\LicenseResource\Pages\CreateLicense;
use Modules\SaasLicensing\Filament\Resources\LicenseResource\Pages\EditLicense;
use Modules\SaasLicensing\Filament\Resources\LicenseResource\Pages\ListLicenses;
use Modules\SaasLicensing\Models\License;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Illuminate\Support\Str;
use Modules\SaasLicensing\Services\LicenseService;
use Modules\SaasLicensing\Models\LicensedProduct;
use Modules\Product\Models\Product;
use Modules\SaasBilling\Models\SubscriptionPlan;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Get;
use Filament\Forms\Set;

class LicenseResource extends Resource
{
    protected static ?string $model = License::class;
    protected static ?string $navigationIcon = 'heroicon-o-key';
    protected static ?string $navigationGroup = 'Licensing';
    protected static ?string $navigationLabel = 'Licenses';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('user_id')
                    ->relationship('user', 'email')
                    ->required()
                    ->searchable()
                    ->preload(),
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
                TextInput::make('domain')
                    ->required()
                    ->url()
                    ->maxLength(255),
                TextInput::make('license_key')
                    ->required()
                    ->maxLength(255)
                    ->suffixAction(
                        Action::make('generate')
                            ->label('Generate')
                            ->icon('heroicon-o-key')
                            ->action(function (Get $get, Set $set) {
                                $type = $get('licensable_type');
                                $id = $get('licensable_id');

                                if ($type && $id) {
                                    $licensedProduct = LicensedProduct::where('licensable_type', $type)
                                        ->where('licensable_id', $id)
                                        ->first();

                                    if ($licensedProduct && !empty($licensedProduct->licensable_prefix)) {
                                        $licenseKey = $licensedProduct->licensable_prefix
                                            . '-' . Str::random(6)
                                            . '-' . Str::random(6)
                                            . '-' . Str::random(6);
                                    } else {
                                        // Generate a prefix if no licensed product exists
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
                                            $licenseKey = $prefix
                                                . '-' . Str::random(6)
                                                . '-' . Str::random(6)
                                                . '-' . Str::random(6);
                                        } else {
                                            $licenseKey = Str::uuid()->toString();
                                        }
                                    }
                                } else {
                                    $licenseKey = Str::uuid()->toString();
                                }

                                $set('license_key', $licenseKey);
                            })
                    ),
                Select::make('status')
                    ->options([
                        'active' => 'Active',
                        'expired' => 'Expired',
                        'suspended' => 'Suspended',
                    ])
                    ->required(),
                DateTimePicker::make('expiration_date')
                    ->required()
                    ->native(false),
                Toggle::make('is_trial')
                    ->label('Trial License'),
                Toggle::make('is_lifetime')
                    ->label('Lifetime License'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('domain')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('license_key')
                    ->searchable()
                    ->sortable()
                    ->formatStateUsing(fn (string $state): string => Str::mask($state, '*', -20, 13)),
                BadgeColumn::make('status')
                    ->colors([
                        'success' => 'active',
                        'danger' => 'expired',
                        'warning' => 'suspended',
                    ]),
                TextColumn::make('expiration_date')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('expires_in')
                    ->label('Expires In')
                    ->sortable(),
                IconColumn::make('is_trial')
                    ->boolean(),
                IconColumn::make('is_lifetime')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'active' => 'Active',
                        'expired' => 'Expired',
                        'suspended' => 'Suspended',
                    ]),
                Filter::make('expired')
                    ->query(fn ($query) => $query->where('expiration_date', '<', now())),
                Filter::make('active')
                    ->query(fn ($query) => $query->where('expiration_date', '>', now())),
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
            'index' => ListLicenses::route('/'),
            'create' => CreateLicense::route('/create'),
            'edit' => EditLicense::route('/{record}/edit'),
        ];
    }
}
