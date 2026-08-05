<?php

namespace App\Http\Controllers;

use App\Exports\DataPcExport;
use App\Exports\PelangganExport;
use App\Exports\PembayaranExport;
use App\Models\DataPc;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function exportDataPcExcel()
    {
        return Excel::download(new DataPcExport, 'rekap-data-pc.xlsx');
    }

    public function exportDataPcPdf()
    {
        $dataPc = DataPc::with([
            'pembayaran',
            'pembayaranAktif',
        ])
        ->orderBy('kode_pc')
        ->get();

        $pdf = Pdf::loadView('laporan.pdf.data-pc', compact('dataPc'));

        return $pdf->download('rekap-data-pc.pdf');
    }

    public function exportPelangganExcel()
    {
        return Excel::download(new PelangganExport, 'rekap-pelanggan.xlsx');
    }

    public function exportPelangganPdf()
    {
        $pelanggan = Pelanggan::with('pembayaran')
            ->orderBy('id_pelanggan')
            ->get();

        $pdf = Pdf::loadView('laporan.pdf.pelanggan', compact('pelanggan'));

        return $pdf->download('rekap-pelanggan.pdf');
    }

    public function exportPembayaranExcel()
    {
        return Excel::download(new PembayaranExport, 'rekap-pembayaran.xlsx');
    }

    public function exportPembayaranPdf()
    {
        $pembayaran = Pembayaran::with([
            'pelanggan',
            'dataPc',
        ])
        ->latest('id_pembayaran')
        ->get();

        $pdf = Pdf::loadView('laporan.pdf.pembayaran', compact('pembayaran'));

        return $pdf->download('rekap-pembayaran.pdf');
    }

    public function cetakNotaPembayaran(Pembayaran $pembayaran)
    {
        $pembayaran->load([
            'pelanggan',
            'dataPc',
        ]);

        $pdf = Pdf::loadView('laporan.nota-pembayaran', compact('pembayaran'));

        return $pdf->stream("nota-pembayaran-{$pembayaran->id_pembayaran}.pdf");
    }
}