<?php

namespace App\Filament\Resources\RekomendasiAis;

use App\Filament\Resources\RekomendasiAis\Pages\CreateRekomendasiAi;
use App\Filament\Resources\RekomendasiAis\Pages\EditRekomendasiAi;
use App\Filament\Resources\RekomendasiAis\Pages\ListRekomendasiAis;
use App\Filament\Resources\RekomendasiAis\Pages\ViewRekomendasiAi;
use App\Filament\Resources\RekomendasiAis\Schemas\RekomendasiAiForm;
use App\Filament\Resources\RekomendasiAis\Schemas\RekomendasiAiInfolist;
use App\Filament\Resources\RekomendasiAis\Tables\RekomendasiAisTable;
use App\Models\RekomendasiAi;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RekomendasiAiResource extends Resource
{
    protected static ?string $model = RekomendasiAi::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return RekomendasiAiForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return RekomendasiAiInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RekomendasiAisTable::configure($table);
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
            'index' => ListRekomendasiAis::route('/'),
            'create' => CreateRekomendasiAi::route('/create'),
            'view' => ViewRekomendasiAi::route('/{record}'),
            'edit' => EditRekomendasiAi::route('/{record}/edit'),
        ];
    }
}
