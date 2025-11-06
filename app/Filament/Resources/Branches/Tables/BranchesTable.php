<?php

namespace App\Filament\Resources\Branches\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables;
use Filament\Tables\Table;

class BranchesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('#')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('name')
                    ->label(___('Branch Name'))
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->icon('heroicon-m-building-storefront'),

                Tables\Columns\TextColumn::make('address')
                    ->label(___('Address'))
                    ->searchable()
                    ->limit(50)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 50) {
                            return null;
                        }
                        return $state;
                    }),

                Tables\Columns\TextColumn::make('manager_name')
                    ->label(___('Manager'))
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-m-user'),

                Tables\Columns\TextColumn::make('phone')
                    ->label(___('Phone'))
                    ->searchable()
                    ->icon('heroicon-m-phone'),

                Tables\Columns\TextColumn::make('email')
                    ->label(___('Email'))
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->icon('heroicon-m-envelope'),

                Tables\Columns\TextColumn::make('opening_time')
                    ->label(___('Opens'))
                    ->time('H:i')
                    ->icon('heroicon-m-clock'),

                Tables\Columns\TextColumn::make('closing_time')
                    ->label(___('Closes'))
                    ->time('H:i')
                    ->icon('heroicon-m-clock'),

                Tables\Columns\TextColumn::make('retention_rate')
                    ->label(___('Retention'))
                    ->suffix('%')
                    ->sortable()
                    ->badge()
                    ->color(fn(int $state): string => match (true) {
                        $state >= 90 => 'success',
                        $state >= 75 => 'warning',
                        default => 'danger',
                    }),

                Tables\Columns\IconColumn::make('is_active')
                    ->label(___('Active'))
                    ->boolean()
                    ->trueIcon('heroicon-o-check-badge')
                    ->falseIcon('heroicon-o-x-mark')
                    ->trueColor('success')
                    ->falseColor('danger'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label(___('Created At'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label(___('Updated At'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label(___('Active Status'))
                    ->placeholder(___('All branches'))
                    ->trueLabel(___('Active only'))
                    ->falseLabel(___('Inactive only')),

                Tables\Filters\Filter::make('high_retention')
                    ->label(___('High Retention (90%+)'))
                    ->query(fn($query) => $query->where('retention_rate', '>=', 90))
                    ->toggle(),
            ])
            ->actions([
                ViewAction::make()
                    ->label(___('View')),
                EditAction::make()
                    ->label(___('Edit')),
                DeleteAction::make()
                    ->label(___('Delete')),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label(___('Delete Selected')),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->paginated([10, 25, 50, 100]);
    }
}
