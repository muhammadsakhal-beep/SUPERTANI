<?php

namespace App\Filament\Resources\Pengelompokans\Pages;

use App\Filament\Resources\Pengelompokans\PengelompokanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPengelompokan extends EditRecord
{
    protected static string $resource = PengelompokanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
