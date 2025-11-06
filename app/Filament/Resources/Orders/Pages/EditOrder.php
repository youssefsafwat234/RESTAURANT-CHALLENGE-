<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make()
                ->label(___('View')),
            Actions\DeleteAction::make()
                ->label(___('Delete')),
        ];
    }

    public function getTitle(): string
    {
        return ___('Edit Order');
    }

    protected function getRedirectUrl(): string
    {
        return self::getResource()::getUrl('index');
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return ___('Order updated successfully');
    }
}
