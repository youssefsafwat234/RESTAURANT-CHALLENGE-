<?php

namespace App\Filament\Resources\Orders;

use App\Enums\OrderStatusEnum;
use App\Filament\Resources\Orders\Pages\CreateOrder;
use App\Filament\Resources\Orders\Pages\EditOrder;
use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Filament\Resources\Orders\Schemas\OrderForm;
use App\Filament\Resources\Orders\Tables\OrdersTable;
use App\Models\Order;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getModelLabel(): string
    {
        return ___('Order');
    }

    public static function getPluralModelLabel(): string
    {
        return ___('Orders');
    }

    public static function getNavigationLabel(): string
    {
        return ___('Orders');
    }

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-shopping-bag';
    }

    public static function getNavigationGroup(): string
    {
        return ___('Restaurant Management');
    }

    public static function form(Schema $schema): Schema
    {
        return OrderForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OrdersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            // Add relation managers here if needed
        ];
    }

    /**
     * Main line in the search result card.
     */
    public static function getGlobalSearchResultTitle(Model $record): string
    {
        return $record->name ?? 'N/A';
    }

    /**
     * Secondary details under the title.
     */
    public static function getGlobalSearchResultDetails(Model $record): array
    {
        $status = $record->getStatusEnum()?->getLabel() ?? ___('Unknown');

        return [
            ___('Customer') => $record->customer_name ?? 'N/A',
            ___('Status') => $status,
            ___('Total') => '$' . number_format($record->total_amount ?? 0, 2),
        ];
    }

    public static function getGlobalSearchResultBadgeColor(Model $record): ?string
    {
        return match($record->status) {
            OrderStatusEnum::PENDING->value => 'warning',
            OrderStatusEnum::CONFIRMED->value => 'info',
            OrderStatusEnum::PREPARING->value => 'primary',
            OrderStatusEnum::READY->value, OrderStatusEnum::DELIVERED->value => 'success',
            OrderStatusEnum::CANCELLED->value => 'danger',
            default => 'gray',
        };
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['branch', 'user', 'items.product']);
    }

    public static function getTableQuery(): Builder
    {
        return static::getEloquentQuery();
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['id', 'name', 'customer_name', 'customer_email', 'customer_phone'];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrders::route('/'),
            'create' => CreateOrder::route('/create'),
            'view' => ViewOrder::route('/{record}'),
            'edit' => EditOrder::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', OrderStatusEnum::PENDING->value)->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}
