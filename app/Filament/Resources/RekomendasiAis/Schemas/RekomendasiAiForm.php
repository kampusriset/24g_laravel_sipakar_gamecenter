<?php

namespace App\Filament\Resources\RekomendasiAis\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RekomendasiAiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('pelanggan.nama')
                    ->label('Nama Pelanggan')
                    ->disabled(),

                TextInput::make('cpu')
                    ->label('CPU')
                    ->disabled(),

                TextInput::make('gpu')
                    ->label('GPU')
                    ->disabled(),

                TextInput::make('ram')
                    ->label('RAM')
                    ->disabled(),

                Select::make('status')
                    ->options([
                        'Menunggu' => 'Menunggu',
                        'Diproses' => 'Diproses',
                        'Selesai' => 'Selesai',
                    ])
                    ->required(),

            ]);
    }
}