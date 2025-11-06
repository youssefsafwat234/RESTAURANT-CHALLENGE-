<?php

namespace App\Filament\Resources\Categories\Tables;

use App\Models\Category;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CategoriesTable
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
                    ->label(___('Name'))
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->icon('heroicon-m-tag'),

                Tables\Columns\TextColumn::make('parent.name')
                    ->label(___('Parent Category'))
                    ->sortable()
                    ->searchable()
                    ->icon('heroicon-m-folder')
                    ->default('—')
                    ->placeholder(___('Primary Category')),

                Tables\Columns\TextColumn::make('type')
                    ->label(___('Type'))
                    ->badge()
                    ->color(fn(Category $record): string => $record->isPrimary() ? 'primary' : 'info')
                    ->formatStateUsing(fn(Category $record): string => $record->isPrimary() ? ___('Primary') : ___('Sub-Category')),

                Tables\Columns\TextColumn::make('children_count')
                    ->label(___('Sub-Categories'))
                    ->counts('children')
                    ->badge()
                    ->color('info')
                    ->icon('heroicon-m-tag'),

                Tables\Columns\TextColumn::make('products_count')
                    ->label(___('Products'))
                    ->counts('products')
                    ->badge()
                    ->color('primary')
                    ->icon('heroicon-m-cube'),

                Tables\Columns\IconColumn::make('is_active')
                    ->label(___('Status'))
                    ->boolean()
                    ->trueIcon('heroicon-o-check-badge')
                    ->falseIcon('heroicon-o-x-mark')
                    ->trueColor('success')
                    ->falseColor('danger'),

                Tables\Columns\TextColumn::make('sort_order')
                    ->label(___('Sort'))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('slug')
                    ->label(___('Slug'))
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->icon('heroicon-m-link'),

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
                Tables\Filters\TernaryFilter::make('is_primary')
                    ->label(___('Type'))
                    ->placeholder(___('All types'))
                    ->trueLabel(___('Primary Categories'))
                    ->falseLabel(___('Sub Categories'))
                    ->queries(
                        true: fn(Builder $query) => $query->whereNull('parent_id'),
                        false: fn(Builder $query) => $query->whereNotNull('parent_id'),
                        blank: fn(Builder $query) => $query,
                    ),

                Tables\Filters\SelectFilter::make('is_active')
                    ->label(___('Status'))
                    ->options([
                        true => ___('Active'),
                        false => ___('Inactive'),
                    ])
                    ->placeholder(___('All statuses')),

                Tables\Filters\Filter::make('created_at')
                    ->label(___('Created Date'))
                    ->form([
                        DatePicker::make('created_from')
                            ->label(___('From')),
                        DatePicker::make('created_until')
                            ->label(___('Until')),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    }),
            ])
            ->actions([
                ViewAction::make()
                    ->label(___('View')),
                EditAction::make()
                    ->label(___('Edit'))->slideOver(),
                DeleteAction::make()
                    ->label(___('Delete')),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label(___('Delete Selected')),
                ]),
            ])
            ->defaultSort('sort_order', 'asc')
            ->striped()
            ->paginated([10, 25, 50, 100])
            ->emptyStateHeading(___('No categories found'))
            ->emptyStateDescription(___('Create your first category to get started'))
            ->emptyStateIcon('heroicon-o-tag');
    }
}

