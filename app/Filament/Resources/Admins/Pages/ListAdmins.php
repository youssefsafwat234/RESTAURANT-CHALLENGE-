<?php

namespace App\Filament\Resources\Admins\Pages;

use App\Filament\Resources\Admins\AdminResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdmins extends ListRecords
{
    protected static string $resource = AdminResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label(___('New Admin'))
                ->icon('heroicon-m-plus')->slideOver(),
        ];
    }

    public function getTitle(): string
    {
        return ___('Admins');
    }

    protected function getHeaderWidgets(): array
    {
        return [
            // Add admin statistics widgets here if needed
        ];
    }
}

