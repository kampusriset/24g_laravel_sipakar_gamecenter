<?php

namespace App\Filament\Resources\Pembayarans\Schemas;

use App\Models\DataPc;
use App\Models\Pelanggan;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class PembayaranForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Select::make('id_pelanggan')
                    ->label('Pelanggan')
                    ->relationship('pelanggan', 'nama')
                    ->searchable()
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state, Set $set) {

                        $pelanggan = Pelanggan::find($state);

                        if ($pelanggan) {
                            $set('nama', $pelanggan->nama);
                        } else {
                            $set('nama', null);
                        }
                    }),

                Select::make('id_pc')
                    ->label('PC')
                    ->options(fn () =>
                        DataPc::tersedia()
                            ->orderBy('kode_pc')
                            ->pluck('kode_pc', 'id_pc')
                    )
                    ->searchable()
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state, Get $get, Set $set) {

                        $pc = DataPc::find($state);

                        if (!$pc) {
                            return;
                        }

                        $harga = 5000;

                        if (str_contains($pc->spek, 'Ryzen 9 7900X')) {
                            $harga = 10000;
                        }

                        $jam = (int) ($get('total_waktu') ?? 0);

                        $set('harga_per_jam', $harga);
                        $set('total_bayar', $jam * $harga);
                    }),

                TextInput::make('nama')
                    ->label('Nama')
                    ->disabled()
                    ->dehydrated(),

                TextInput::make('total_waktu')
                    ->label('Total Waktu (Jam)')
                    ->numeric()
                    ->minValue(1)
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Get $get, Set $set) {

                        $pc = DataPc::find($get('id_pc'));

                        if (!$pc) {
                            return;
                        }

                        $harga = 5000;

                        if (str_contains($pc->spek, 'Ryzen 9 7900X')) {
                            $harga = 10000;
                        }

                        $jam = (int) ($get('total_waktu') ?? 0);

                        $set('harga_per_jam', $harga);
                        $set('total_bayar', $jam * $harga);
                    }),

                TextInput::make('harga_per_jam')
                    ->label('Harga / Jam')
                    ->disabled()
                    ->dehydrated(),

                TextInput::make('total_bayar')
                    ->label('Total Bayar')
                    ->disabled()
                    ->dehydrated(),
            ]);
    }
}