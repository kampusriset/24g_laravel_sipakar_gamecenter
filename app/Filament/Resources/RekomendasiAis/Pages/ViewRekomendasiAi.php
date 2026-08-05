<?php

namespace App\Filament\Resources\RekomendasiAis\Pages;

use App\Filament\Resources\RekomendasiAis\RekomendasiAiResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewRekomendasiAi extends ViewRecord
{
    protected static string $resource = RekomendasiAiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
