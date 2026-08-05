<?php

namespace App\Filament\Resources\Pembayarans\Pages;

use App\Filament\Resources\Pembayarans\PembayaranResource;
use App\Models\RekomendasiAi;
use Carbon\Carbon;
use Filament\Resources\Pages\CreateRecord;

class CreatePembayaran extends CreateRecord
{
    protected static string $resource = PembayaranResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $mulai = Carbon::now();

        $data['waktu_mulai'] = $mulai;
        $data['waktu_selesai'] = $mulai->copy()->addHours($data['total_waktu']);

        return $data;
    }

    protected function afterCreate(): void
    {
        RekomendasiAi::where('id_pelanggan', $this->record->id_pelanggan)
            ->whereIn('status', ['Menunggu', 'Diproses'])
            ->update([
                'status' => 'Selesai',
            ]);
    }
}