<?php

namespace App\Filament\Resources\Pengelompokans\Pages;

use App\Filament\Resources\Pengelompokans\PengelompokanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPengelompokans extends ListRecords
{
    protected static string $resource = PengelompokanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
