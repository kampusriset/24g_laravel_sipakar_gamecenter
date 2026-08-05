<?php

namespace App\Filament\Resources\RekomendasiAis\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RekomendasiAisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([

                TextColumn::make('pelanggan.nama')
                    ->label('Pelanggan')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('cpu')
                    ->label('CPU')
                    ->searchable(),

                TextColumn::make('gpu')
                    ->label('GPU')
                    ->searchable(),

                TextColumn::make('ram')
                    ->label('RAM')
                    ->searchable(),

                BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => fn (string $state): bool => $state === 'Menunggu',
                        'info' => fn (string $state): bool => $state === 'Diproses',
                        'success' => fn (string $state): bool => $state === 'Selesai',
                    ]),

                TextColumn::make('created_at')
                    ->label('Tanggal Pengajuan')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

            ])
            ->filters([
                //
            ])
            ->recordActions([

                ViewAction::make(),

                EditAction::make()
                    ->visible(fn ($record) => $record->status !== 'Selesai'),

            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}