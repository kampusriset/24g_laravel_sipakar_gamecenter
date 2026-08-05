<?php

namespace App\Filament\Resources\Karyawans\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class KaryawanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama')
                    ->label('Nama')
                    ->required()
                    ->maxLength(100),

                Textarea::make('alamat')
                    ->label('Alamat')
                    ->rows(3),

                TextInput::make('job')
                    ->label('Job')
                    ->required()
                    ->maxLength(50),
            ]);
    }
}