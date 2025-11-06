<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label(___('New Order'))
                ->icon('heroicon-m-plus'),
        ];
    }

    public function getTitle(): string
    {
        return ___('Orders');
    }

    protected function getHeaderWidgets(): array
    {
        return [
            // Add order statistics widgets here if needed
        ];
    }
}
