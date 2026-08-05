<?php

namespace App\Filament\Resources\RekomendasiAis\Pages;

use App\Filament\Resources\RekomendasiAis\RekomendasiAiResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditRekomendasiAi extends EditRecord
{
    protected static string $resource = RekomendasiAiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
