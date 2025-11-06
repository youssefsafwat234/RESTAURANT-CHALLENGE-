<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('#')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\ImageColumn::make('image_url')
                    ->label(___('Image'))
                    ->height(50)
                    ->width(50)
                    ->circular()
                    ->defaultImageUrl(url('/images/placeholder.png')),

                Tables\Columns\TextColumn::make('name')
                    ->label(___('Product Name'))
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->wrap(),

                Tables\Columns\TextColumn::make('categoryModel.name')
                    ->label(___('Category'))
                    ->badge()
                    ->color('info')
                    ->default('—')
                    ->placeholder(___('No Category'))
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('price')
                    ->label(___('Price'))
                    ->money('USD')
                    ->sortable()
                    ->icon('heroicon-m-currency-dollar'),

                Tables\Columns\TextColumn::make('cost_price')
                    ->label(___('Cost'))
                    ->money('USD')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('available')
                    ->label(___('Stock'))
                    ->sortable()
                    ->badge()
                    ->color(fn (int $state): string => match (true) {
                        $state <= 0 => 'danger',
                        $state <= 10 => 'warning',
                        default => 'success',
                    })
                    ->formatStateUsing(fn (int $state): string => match (true) {
                        $state <= 0 => ___('Out of Stock'),
                        $state <= 10 => ___('Low Stock') . " ($state)",
                        default => ___('In Stock') . " ($state)",
                    }),

                Tables\Columns\TextColumn::make('preparation_time')
                    ->label(___('Prep Time'))
                    ->suffix(' ' . ___('min'))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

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
                    ->placeholder(___('All products'))
                    ->trueLabel(___('Active only'))
                    ->falseLabel(___('Inactive only')),

                Tables\Filters\Filter::make('low_stock')
                    ->label(___('Low Stock'))
                    ->query(fn ($query) => $query->where('available', '<=', 10))
                    ->toggle(),

                Tables\Filters\Filter::make('out_of_stock')
                    ->label(___('Out of Stock'))
                    ->query(fn ($query) => $query->where('available', '<=', 0))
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
