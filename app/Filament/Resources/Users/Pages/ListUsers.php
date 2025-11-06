<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label(___('New User'))
                ->icon('heroicon-m-plus')->slideOver(),
        ];
    }

    public function getTitle(): string
    {
        return ___('Users');
    }

    protected function getHeaderWidgets(): array
    {
        return [
            // Add user statistics widgets here if needed
        ];
    }
}

