<?php

namespace App\Filament\Resources\DataPcs;

use App\Filament\Resources\DataPcs\Pages\CreateDataPc;
use App\Filament\Resources\DataPcs\Pages\EditDataPc;
use App\Filament\Resources\DataPcs\Pages\ListDataPcs;
use App\Filament\Resources\DataPcs\Schemas\DataPcForm;
use App\Filament\Resources\DataPcs\Tables\DataPcsTable;
use App\Models\DataPc;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DataPcResource extends Resource
{
    protected static ?string $model = DataPc::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Data PC';

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Gaming Center';

    protected static ?string $recordTitleAttribute = 'id_pc';

    public static function form(Schema $schema): Schema
    {
        return DataPcForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DataPcsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDataPcs::route('/'),
            'create' => CreateDataPc::route('/create'),
            'edit' => EditDataPc::route('/{record}/edit'),
        ];
    }
}