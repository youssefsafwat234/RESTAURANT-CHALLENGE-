<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Enums\OrderStatusEnum;
use App\Models\Branch;
use App\Models\User;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class OrdersTable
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
                    ->label(___('Order Name'))
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                Tables\Columns\TextColumn::make('user.name')
                    ->label(___('User'))
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-m-user')
                    ->default('—')
                    ->placeholder(___('Guest')),

                Tables\Columns\TextColumn::make('customer_name')
                    ->label(___('Customer'))
                    ->searchable()
                    ->sortable()
                    ->icon('heroicon-m-user')
                    ->default('—')
                    ->placeholder(___('N/A')),

                Tables\Columns\TextColumn::make('branch.name')
                    ->label(___('Branch'))
                    ->sortable()
                    ->icon('heroicon-m-building-storefront'),

                Tables\Columns\TextColumn::make('items_count')
                    ->label(___('Products'))
                    ->counts('items')
                    ->badge()
                    ->color('info')
                    ->icon('heroicon-m-shopping-bag'),

                Tables\Columns\BadgeColumn::make('status')
                    ->label(___('Status'))
                    ->colors([
                        'warning' => OrderStatusEnum::PENDING->value,
                        'info' => OrderStatusEnum::CONFIRMED->value,
                        'primary' => OrderStatusEnum::PREPARING->value,
                        'success' => OrderStatusEnum::READY->value,
                        'success' => OrderStatusEnum::DELIVERED->value,
                        'danger' => OrderStatusEnum::CANCELLED->value,
                    ])
                    ->formatStateUsing(fn(string $state): string => OrderStatusEnum::from($state)->getLabel()),

                Tables\Columns\TextColumn::make('total_amount')
                    ->label(___('Total Amount'))
                    ->money('USD')
                    ->sortable()
                    ->icon('heroicon-m-currency-dollar'),

                Tables\Columns\TextColumn::make('customer_phone')
                    ->label(___('Phone'))
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->icon('heroicon-m-phone'),

                Tables\Columns\TextColumn::make('customer_email')
                    ->label(___('Email'))
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->icon('heroicon-m-envelope'),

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
                Tables\Filters\SelectFilter::make('status')
                    ->label(___('Status'))
                    ->options(OrderStatusEnum::getStatuses())
                    ->placeholder(___('All statuses')),

                Tables\Filters\SelectFilter::make('branch_id')
                    ->label(___('Branch'))
                    ->options(Branch::active()->pluck('name', 'id'))
                    ->placeholder(___('All branches')),

                Tables\Filters\SelectFilter::make('user_id')
                    ->label(___('User'))
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->placeholder(___('All users')),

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
