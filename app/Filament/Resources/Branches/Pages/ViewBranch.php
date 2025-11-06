<?php

namespace App\Filament\Resources\Branches\Pages;

use App\Filament\Resources\Branches\BranchResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewBranch extends ViewRecord
{
    protected static string $resource = BranchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()
                ->label(___('Edit')),
            Actions\DeleteAction::make()
                ->label(___('Delete')),
        ];
    }

    public function getTitle(): string
    {
        return ___('View Branch');
    }
}
