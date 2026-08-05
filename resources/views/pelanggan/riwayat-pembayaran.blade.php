@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto">

    <div class="mb-12">

        <span class="inline-block rounded-full border border-violet-700 bg-violet-900/20 px-5 py-2 text-sm text-violet-300">
            Riwayat Transaksi
        </span>

        <h1 class="mt-6 text-5xl font-bold text-white">
            Riwayat Pembayaran
        </h1>

        <p class="mt-5 text-lg text-gray-400">
            Seluruh transaksi pembayaran yang pernah dilakukan akan ditampilkan pada halaman ini.
        </p>

    </div>

    <div class="grid gap-6 md:grid-cols-3 mb-10">

        <div class="rounded-3xl border border-violet-900/40 bg-[#171717]/80 p-8 backdrop-blur-xl">

            <p class="text-gray-400">
                Total Transaksi
            </p>

            <h2 class="mt-3 text-4xl font-bold text-white">
                {{ $riwayat->count() }}
            </h2>

        </div>

        <div class="rounded-3xl border border-violet-900/40 bg-[#171717]/80 p-8 backdrop-blur-xl">

            <p class="text-gray-400">
                Total Pengeluaran
            </p>

            <h2 class="mt-3 text-4xl font-bold text-violet-400">
                Rp{{ number_format($riwayat->sum('total_bayar'),0,',','.') }}
            </h2>

        </div>

        <div class="rounded-3xl border border-violet-900/40 bg-[#171717]/80 p-8 backdrop-blur-xl">

            <p class="text-gray-400">
                Total Jam Bermain
            </p>

            <h2 class="mt-3 text-4xl font-bold text-white">
                {{ $riwayat->sum('total_waktu') }} Jam
            </h2>

        </div>

    </div>

    <div class="overflow-hidden rounded-3xl border border-violet-900/40 bg-[#171717]/80 backdrop-blur-xl">

        <div class="overflow-x-auto">

            <table class="min-w-full">

                <thead class="bg-[#1F1F1F] border-b border-violet-900/40">

                    <tr>

                        <th class="px-6 py-5 text-left text-sm font-semibold text-violet-300">
                            ID
                        </th>

                        <th class="px-6 py-5 text-left text-sm font-semibold text-violet-300">
                            PC
                        </th>

                        <th class="px-6 py-5 text-left text-sm font-semibold text-violet-300">
                            Durasi
                        </th>

                        <th class="px-6 py-5 text-left text-sm font-semibold text-violet-300">
                            Harga / Jam
                        </th>

                        <th class="px-6 py-5 text-left text-sm font-semibold text-violet-300">
                            Total Bayar
                        </th>

                        <th class="px-6 py-5 text-left text-sm font-semibold text-violet-300">
                            Mulai
                        </th>

                        <th class="px-6 py-5 text-left text-sm font-semibold text-violet-300">
                            Selesai
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($riwayat as $item)

                        <tr class="border-b border-violet-900/20 transition hover:bg-violet-900/10">

                            <td class="px-6 py-5 text-gray-300">

                                #{{ $item->id_pembayaran }}

                            </td>

                            <td class="px-6 py-5 font-medium text-white">

                                {{ $item->dataPc->kode_pc ?? '-' }}

                            </td>

                            <td class="px-6 py-5 text-gray-300">

                                {{ $item->total_waktu }} Jam

                            </td>

                            <td class="px-6 py-5 text-gray-300">

                                Rp{{ number_format($item->harga_per_jam,0,',','.') }}

                            </td>

                            <td class="px-6 py-5">

                                <span class="rounded-full bg-green-900/30 px-4 py-2 text-green-300">

                                    Rp{{ number_format($item->total_bayar,0,',','.') }}

                                </span>

                            </td>

                            <td class="px-6 py-5 text-gray-300">

                                {{ \Carbon\Carbon::parse($item->waktu_mulai)->format('d M Y H:i') }}

                            </td>

                            <td class="px-6 py-5 text-gray-300">

                                {{ \Carbon\Carbon::parse($item->waktu_selesai)->format('d M Y H:i') }}

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="py-20 text-center">

                                <div class="space-y-4">

                                    <h2 class="text-2xl font-bold text-white">

                                        Belum Ada Riwayat Pembayaran

                                    </h2>

                                    <p class="text-gray-400">

                                        Riwayat transaksi akan muncul setelah Anda melakukan pembayaran.

                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection