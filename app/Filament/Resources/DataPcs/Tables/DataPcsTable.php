<?php

namespace App\Filament\Resources\DataPcs\Tables;

use Carbon\Carbon;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables;
use Filament\Tables\Table;

class DataPcsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function ($query) {
                $query->orderByRaw("
                    CAST(REPLACE(kode_pc, 'PC-', '') AS UNSIGNED) ASC
                ");
            })
            ->poll('1s')
            ->columns([
                Tables\Columns\TextColumn::make('kode_pc')
                    ->label('Kode PC')
                    ->searchable(),

                Tables\Columns\TextColumn::make('spek')
                    ->label('Spesifikasi')
                    ->wrap()
                    ->searchable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->state(function ($record) {
                        return $record->pembayaranAktif
                            ? 'Digunakan'
                            : 'Tidak Digunakan';
                    })
                    ->color(function ($state) {
                        return $state === 'Digunakan'
                            ? 'danger'
                            : 'success';
                    }),

                Tables\Columns\TextColumn::make('sisa_waktu')
                    ->label('Sisa Waktu')
                    ->state(function ($record) {

                        if (!$record->pembayaranAktif) {
                            return '-';
                        }

                        $selesai = Carbon::parse($record->pembayaranAktif->waktu_selesai);

                        if ($selesai->isPast()) {
                            return '00:00:00';
                        }

                        return now()->diff($selesai)->format('%H:%I:%S');
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'Digunakan' => 'Digunakan',
                        'Tidak Digunakan' => 'Tidak Digunakan',
                    ])
                    ->query(function ($query, array $data) {

                        if (!filled($data['value'] ?? null)) {
                            return;
                        }

                        if ($data['value'] === 'Digunakan') {
                            $query->whereHas('pembayaranAktif');
                        }

                        if ($data['value'] === 'Tidak Digunakan') {
                            $query->whereDoesntHave('pembayaranAktif');
                        }
                    }),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}