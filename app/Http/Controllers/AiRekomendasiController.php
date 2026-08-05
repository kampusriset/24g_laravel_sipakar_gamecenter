<?php

namespace App\Http\Controllers;

use App\Models\RekomendasiAi;
use App\Services\RekomendasiKomputerService;
use Illuminate\Http\Request;

class AiRekomendasiController extends Controller
{
    public function __construct(private RekomendasiKomputerService $service)
    {
    }

    public function index()
    {
        return view('ai-rekomendasi.index', [
            'daftarAktivitas' => RekomendasiKomputerService::daftarAktivitas(),
            'daftarBudget' => RekomendasiKomputerService::daftarBudget(),
            'daftarPerforma' => RekomendasiKomputerService::daftarPerforma(),
            'daftarDurasi' => RekomendasiKomputerService::daftarDurasi(),
        ]);
    }

    public function proses(Request $request)
    {
        $validated = $request->validate([
            'aktivitas' => ['required', 'array', 'min:1'],
            'aktivitas.*' => ['string'],
            'budget' => ['required', 'string'],
            'performa' => ['required', 'string'],
            'durasi' => ['required', 'string'],
        ]);

        $rekomendasi = $this->service->rekomendasikan($validated);

        return view('ai-rekomendasi.hasil', [
            'rekomendasi' => $rekomendasi,
            'input' => $validated,
        ]);
    }

    public function ajukan(Request $request)
    {
        $request->validate([
            'cpu' => 'required|string',
            'gpu' => 'required|string',
            'ram' => 'required|string',
        ]);

        $pelanggan = auth()->user()->pelanggan;

        if (!$pelanggan) {
            return back()->with('error', 'Data pelanggan tidak ditemukan.');
        }

        $pengajuan = RekomendasiAi::where('id_pelanggan', $pelanggan->id_pelanggan)
            ->whereIn('status', ['Menunggu', 'Diproses'])
            ->exists();

        if ($pengajuan) {
            return back()->with('error', 'Kamu masih memiliki pengajuan yang sedang diproses.');
        }

        RekomendasiAi::create([
            'id_pelanggan' => $pelanggan->id_pelanggan,
            'cpu' => $request->cpu,
            'gpu' => $request->gpu,
            'ram' => $request->ram,
            'status' => 'Menunggu',
        ]);

        return redirect()
            ->route('ai-rekomendasi.index')
            ->with('success', 'Pengajuan rekomendasi berhasil dikirim.');
    }
}