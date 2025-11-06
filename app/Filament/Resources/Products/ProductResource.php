<?php

namespace App\Filament\Resources\Products;

use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Filament\Resources\Products\Pages\ViewProduct;
use App\Filament\Resources\Products\Schemas\ProductForm;
use App\Filament\Resources\Products\Tables\ProductsTable;
use App\Models\Product;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getModelLabel(): string
    {
        return ___('Product');
    }

    public static function getPluralModelLabel(): string
    {
        return ___('Products');
    }

    public static function getNavigationLabel(): string
    {
        return ___('Products');
    }

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-cube';
    }

    public static function getNavigationGroup(): string
    {
        return ___('Restaurant Management');
    }

    public static function form(Schema $schema): Schema
    {
        return ProductForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProductsTable::configure($table);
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
        return [
            ___('Category') => $record->getCategoryLabel(),
            ___('Price') => '$' . number_format($record->price ?? 0, 2),
            ___('Stock') => $record->getStockStatusLabel(),
        ];
    }

    public static function getGlobalSearchResultBadgeColor(Model $record): ?string
    {
        return match (true) {
            !$record->is_active => 'danger',
            $record->available <= 0 => 'danger',
            $record->available <= 10 => 'warning',
            default => 'success',
        };
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['categoryModel']);
    }

    public static function getTableQuery(): Builder
    {
        return static::getEloquentQuery();
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['id', 'name', 'description', 'category'];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'view' => ViewProduct::route('/{record}'),
            'edit' => EditProduct::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('available', '<=', 10)->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}
