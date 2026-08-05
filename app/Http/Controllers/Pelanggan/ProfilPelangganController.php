<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class ProfilPelangganController extends Controller
{
    public function show(Request $request)
    {
        $pelanggan = Pelanggan::firstOrCreate(
            ['user_id' => $request->user()->id],
            [
                'nama' => $request->user()->name,
                'alamat' => null,
            ]
        );

        $totalWaktu = $pelanggan->pembayaran()->sum('total_waktu');

        return view('pelanggan.profil', [
            'pelanggan' => $pelanggan,
            'totalWaktu' => $totalWaktu,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'alamat' => ['nullable', 'string'],
        ]);

        $pelanggan = Pelanggan::firstOrCreate(
            ['user_id' => $request->user()->id],
            [
                'nama' => $request->user()->name,
                'alamat' => null,
            ]
        );

        $pelanggan->update($validated);

        return redirect()
            ->route('pelanggan.profil')
            ->with('status', 'Profil berhasil diperbarui.');
    }

    public function riwayatPembayaran(Request $request)
    {
        $pelanggan = Pelanggan::where('user_id', $request->user()->id)->first();

        $riwayat = $pelanggan
            ? $pelanggan->pembayaran()->latest()->get()
            : collect();

        return view('pelanggan.riwayat-pembayaran', [
            'riwayat' => $riwayat,
        ]);
    }
}