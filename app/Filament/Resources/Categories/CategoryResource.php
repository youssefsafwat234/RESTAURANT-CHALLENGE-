<?php

namespace App\Filament\Resources\Categories;

use App\Filament\Resources\Categories\Pages\CreateCategory;
use App\Filament\Resources\Categories\Pages\EditCategory;
use App\Filament\Resources\Categories\Pages\ListCategories;
use App\Filament\Resources\Categories\Pages\ViewCategory;
use App\Filament\Resources\Categories\Schemas\CategoryForm;
use App\Filament\Resources\Categories\Tables\CategoriesTable;
use App\Models\Category;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getModelLabel(): string
    {
        return ___('Category');
    }

    public static function getPluralModelLabel(): string
    {
        return ___('Categories');
    }

    public static function getNavigationLabel(): string
    {
        return ___('Categories');
    }

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-tag';
    }

    public static function getNavigationGroup(): string
    {
        return ___('Restaurant Management');
    }

    public static function form(Schema $schema): Schema
    {
        return CategoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CategoriesTable::configure($table);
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
        return $record->full_path ?? $record->name ?? 'N/A';
    }

    /**
     * Secondary details under the title.
     */
    public static function getGlobalSearchResultDetails(Model $record): array
    {
        $type = $record->isPrimary() ? ___('Primary Category') : ___('Sub-Category');
        $status = $record->is_active ? ___('Active') : ___('Inactive');

        return [
            ___('Type') => $type,
            ___('Status') => $status,
            ___('Parent') => $record->parent?->name ?? ___('None'),
        ];
    }


    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery();
    }


    public static function shouldRegisterNavigation(): bool
    {
        return true;
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['id', 'name', 'slug', 'description'];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCategories::route('/'),
            'create' => CreateCategory::route('/create'),
            'view' => ViewCategory::route('/{record}'),
            'edit' => EditCategory::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('is_active', true)->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'success';
    }
}

