<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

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
        return ___('Edit Product');
    }

    protected function getRedirectUrl(): string
    {
        return self::getResource()::getUrl('index');
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return ___('Product updated successfully');
    }
}
