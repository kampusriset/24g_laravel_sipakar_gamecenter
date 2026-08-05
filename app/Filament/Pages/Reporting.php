<?php

namespace App\Filament\Pages;

use App\Models\DataPc;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use BackedEnum;
use UnitEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class Reporting extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static ?string $navigationLabel = 'Reporting';

    protected static string|UnitEnum|null $navigationGroup = 'Laporan';

    protected static ?int $navigationSort = 100;

    protected string $view = 'filament.pages.reporting';

    public function getViewData(): array
    {
        return [
            'totalPc' => DataPc::count(),
            'totalPelanggan' => Pelanggan::count(),
            'totalPembayaran' => Pembayaran::count(),
            'totalPendapatan' => Pembayaran::sum('total_bayar'),
        ];
    }
}