<?php

namespace App\Filament\Resources\Branches;

use App\Filament\Resources\Branches\Pages\CreateBranch;
use App\Filament\Resources\Branches\Pages\EditBranch;
use App\Filament\Resources\Branches\Pages\ListBranches;
use App\Filament\Resources\Branches\Pages\ViewBranch;
use App\Filament\Resources\Branches\Schemas\BranchForm;
use App\Filament\Resources\Branches\Tables\BranchesTable;
use App\Models\Branch;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class BranchResource extends Resource
{
    protected static ?string $model = Branch::class;

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getModelLabel(): string
    {
        return ___('Branch');
    }

    public static function getPluralModelLabel(): string
    {
        return ___('Branches');
    }

    public static function getNavigationLabel(): string
    {
        return ___('Branches');
    }

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-building-storefront';
    }

    public static function getNavigationGroup(): string
    {
        return ___('Restaurant Management');
    }

    public static function form(Schema $schema): Schema
    {
        return BranchForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BranchesTable::configure($table);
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
        $status = $record->is_active ? ___('Active') : ___('Inactive');

        return [
            ___('Manager') => $record->manager_name ?? 'N/A',
            ___('Status') => $status,
            ___('Retention') => ($record->retention_rate ?? 0) . '%',
        ];
    }

    public static function getGlobalSearchResultBadgeColor(Model $record): ?string
    {
        return $record->is_active ? 'success' : 'danger';
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery();
    }

    public static function getTableQuery(): Builder
    {
        return static::getEloquentQuery();
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['id', 'name', 'address', 'manager_name', 'phone', 'email'];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBranches::route('/'),
            'create' => CreateBranch::route('/create'),
            'view' => ViewBranch::route('/{record}'),
            'edit' => EditBranch::route('/{record}/edit'),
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
