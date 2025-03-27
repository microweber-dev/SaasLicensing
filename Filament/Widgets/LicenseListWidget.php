<?php

namespace Modules\SaasLicensing\Filament\Widgets;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Modules\SaasLicensing\Models\License;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\TextInput;

class LicenseListWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                License::query()
                    ->when($this->getTableFiltersFormData(), function (Builder $query, array $data): Builder {
                        if (!empty($data['status'])) {
                            $query->where('status', $data['status']);
                        }
                        if (!empty($data['keyword'])) {
                            $query->where('domain', 'like', '%' . $data['keyword'] . '%');
                        }
                        return $query;
                    })
            )
            ->columns([
                Tables\Columns\TextColumn::make('domain')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'expired' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('is_lifetime')
                    ->label('Lifetime')
                    ->badge()
                    ->color(fn (bool $state): string => $state ? 'warning' : 'gray')
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Yes' : 'No')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('expires_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'active' => 'Active',
                        'expired' => 'Expired',
                    ]),
                Filter::make('keyword')
                    ->form([
                        TextInput::make('keyword')
                            ->label('Search Domain')
                            ->placeholder('Enter domain to search'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        if (!empty($data['keyword'])) {
                            $query->where('domain', 'like', '%' . $data['keyword'] . '%');
                        }
                        return $query;
                    }),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated();
    }
} 