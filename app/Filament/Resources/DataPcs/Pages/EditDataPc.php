<?php

namespace App\Filament\Resources\DataPcs\Pages;

use App\Filament\Resources\DataPcs\DataPcResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDataPc extends EditRecord
{
    protected static string $resource = DataPcResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
