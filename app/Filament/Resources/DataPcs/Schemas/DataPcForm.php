<?php

namespace App\Filament\Resources\DataPcs\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DataPcForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('spek')
                    ->label('Spesifikasi')
                    ->required()
                    ->columnSpanFull(),

                TextInput::make('total_dipakai')
                    ->label('Total Dipakai (jam)')
                    ->numeric()
                    ->required()
                    ->default(0),

                Select::make('kondisi')
                    ->options([
                        'Normal' => 'Normal',
                        'Digunakan' => 'Digunakan',
                        'Diperbaiki' => 'Diperbaiki',
                    ])
                    ->required(),
            ]);
    }
}