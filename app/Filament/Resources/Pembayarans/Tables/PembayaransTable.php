<?php

namespace App\Filament\Resources\Pembayarans\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PembayaransTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('id_pembayaran', 'desc')
            ->columns([

                TextColumn::make('id_pembayaran')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('pelanggan.nama')
                    ->label('Pelanggan')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('dataPc.kode_pc')
                    ->label('PC')
                    ->sortable(),

                TextColumn::make('total_waktu')
                    ->label('Durasi')
                    ->suffix(' Jam')
                    ->sortable(),

                TextColumn::make('harga_per_jam')
                    ->label('Harga / Jam')
                    ->money('IDR')
                    ->sortable(),

                TextColumn::make('total_bayar')
                    ->label('Total Bayar')
                    ->money('IDR')
                    ->sortable(),

                TextColumn::make('waktu_mulai')
                    ->label('Mulai')
                    ->dateTime('d M Y H:i'),

                TextColumn::make('waktu_selesai')
                    ->label('Selesai')
                    ->dateTime('d M Y H:i'),

            ])
            ->filters([
                //
            ])
            ->recordActions([

                EditAction::make(),

                Action::make('nota')
                    ->label('Cetak Nota')
                    ->icon('heroicon-o-printer')
                    ->color('success')
                    ->url(fn ($record) => route(
                        'laporan.pembayaran.nota-pdf',
                        ['pembayaran' => $record->id_pembayaran]
                    ))
                    ->openUrlInNewTab(),

            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}