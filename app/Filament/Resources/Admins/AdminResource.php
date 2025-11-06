<?php

namespace App\Filament\Resources\Admins;

use App\Filament\Resources\Admins\Pages\CreateAdmin;
use App\Filament\Resources\Admins\Pages\EditAdmin;
use App\Filament\Resources\Admins\Pages\ListAdmins;
use App\Filament\Resources\Admins\Pages\ViewAdmin;
use App\Filament\Resources\Admins\Schemas\AdminForm;
use App\Filament\Resources\Admins\Tables\AdminsTable;
use App\Models\Admin;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AdminResource extends Resource
{
    protected static ?string $model = Admin::class;

    protected static ?int $navigationSort = 100;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getModelLabel(): string
    {
        return ___('Admin');
    }

    public static function getPluralModelLabel(): string
    {
        return ___('Admins');
    }

    public static function getNavigationLabel(): string
    {
        return ___('Admins');
    }

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-shield-check';
    }

    public static function getNavigationGroup(): string
    {
        return ___('Settings');
    }

    public static function form(Schema $schema): Schema
    {
        return AdminForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AdminsTable::configure($table);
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
            ___('Email') => $record->email ?? 'N/A',
            ___('Status') => $status,
            ___('Created') => $record->created_at?->format('Y-m-d') ?? 'N/A',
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
        return ['id', 'name', 'email'];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAdmins::route('/'),
//            'create' => CreateAdmin::route('/create'),
            'view' => ViewAdmin::route('/{record}'),
//            'edit' => EditAdmin::route('/{record}/edit'),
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

