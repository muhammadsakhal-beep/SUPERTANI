<?php

namespace App\Filament\Resources\Pengelompokans;

use App\Filament\Resources\Pengelompokans\Pages\CreatePengelompokan;
use App\Filament\Resources\Pengelompokans\Pages\EditPengelompokan;
use App\Filament\Resources\Pengelompokans\Pages\ListPengelompokans;
use App\Filament\Resources\Pengelompokans\Schemas\PengelompokanForm;
use App\Filament\Resources\Pengelompokans\Tables\PengelompokansTable;
use App\Models\Pengelompokan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PengelompokanResource extends Resource
{
    protected static ?string $model = Pengelompokan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'kategori';

    public static function form(Schema $schema): Schema
    {
        return PengelompokanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PengelompokansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPengelompokans::route('/'),
            'create' => CreatePengelompokan::route('/create'),
            'edit' => EditPengelompokan::route('/{record}/edit'),
        ];
    }
}
