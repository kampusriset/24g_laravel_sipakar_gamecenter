<?php

namespace App\Filament\Resources\DataPcs\Pages;

use App\Filament\Resources\DataPcs\DataPcResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDataPcs extends ListRecords
{
    protected static string $resource = DataPcResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
