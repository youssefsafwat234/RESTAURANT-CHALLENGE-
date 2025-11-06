<?php

namespace App\Filament\Resources\Categories\Pages;

use App\Filament\Resources\Categories\CategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCategories extends ListRecords
{
    protected static string $resource = CategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label(___('New Category'))
                ->icon('heroicon-m-plus'),
        ];
    }

    public function getTitle(): string
    {
        return ___('Categories');
    }

    protected function getHeaderWidgets(): array
    {
        return [
            // Add category statistics widgets here if needed
        ];
    }
}

