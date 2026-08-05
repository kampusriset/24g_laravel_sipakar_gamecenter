<?php

namespace App\Filament\Resources\RekomendasiAis\Pages;

use App\Filament\Resources\RekomendasiAis\RekomendasiAiResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRekomendasiAis extends ListRecords
{
    protected static string $resource = RekomendasiAiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
