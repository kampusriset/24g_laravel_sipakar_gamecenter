<?php

namespace App\Filament\Widgets;

use App\Models\DataPc;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\RekomendasiAi;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $pcDigunakan = Pembayaran::where('waktu_mulai', '<=', now())
            ->where('waktu_selesai', '>', now())
            ->count();

        $totalPc = DataPc::count();

        $pcTersedia = $totalPc - $pcDigunakan;

        $pendapatanHariIni = Pembayaran::whereDate('created_at', today())
            ->sum('total_bayar');

        return [

            Stat::make('Total Pelanggan', Pelanggan::count())
                ->description('Pelanggan terdaftar')
                ->color('primary'),

            Stat::make('Total PC', $totalPc)
                ->description('Seluruh unit PC')
                ->color('success'),

            Stat::make('PC Digunakan', $pcDigunakan)
                ->description('Sedang digunakan')
                ->color('danger'),

            Stat::make('PC Tersedia', $pcTersedia)
                ->description('Siap digunakan')
                ->color('success'),

            Stat::make(
                'Pengajuan AI',
                RekomendasiAi::where('status', 'Menunggu')->count()
            )
                ->description('Menunggu diproses')
                ->color('warning'),

            Stat::make(
                'Pendapatan Hari Ini',
                'Rp ' . number_format($pendapatanHariIni, 0, ',', '.')
            )
                ->description('Total transaksi hari ini')
                ->color('info'),

        ];
    }
}