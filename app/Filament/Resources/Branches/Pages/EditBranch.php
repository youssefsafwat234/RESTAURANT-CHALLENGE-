<?php

namespace App\Filament\Resources\Branches\Pages;

use App\Filament\Resources\Branches\BranchResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBranch extends EditRecord
{
    protected static string $resource = BranchResource::class;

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
        return ___('Edit Branch');
    }

    protected function getRedirectUrl(): string
    {
        return self::getResource()::getUrl('index');
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return ___('Branch updated successfully');
    }
}
