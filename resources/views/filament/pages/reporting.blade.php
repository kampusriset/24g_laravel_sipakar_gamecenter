<x-filament-panels::page>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        <div class="rounded-xl bg-white dark:bg-gray-800 shadow p-6">
            <h2 class="text-gray-500">Total PC</h2>
            <h1 class="text-3xl font-bold mt-2">{{ $totalPc }}</h1>
        </div>

        <div class="rounded-xl bg-white dark:bg-gray-800 shadow p-6">
            <h2 class="text-gray-500">Total Pelanggan</h2>
            <h1 class="text-3xl font-bold mt-2">{{ $totalPelanggan }}</h1>
        </div>

        <div class="rounded-xl bg-white dark:bg-gray-800 shadow p-6">
            <h2 class="text-gray-500">Total Transaksi</h2>
            <h1 class="text-3xl font-bold mt-2">{{ $totalPembayaran }}</h1>
        </div>

        <div class="rounded-xl bg-white dark:bg-gray-800 shadow p-6">
            <h2 class="text-gray-500">Total Pendapatan</h2>
            <h1 class="text-3xl font-bold mt-2">
                Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
            </h1>
        </div>

    </div>

    <div class="mt-8 rounded-xl bg-white dark:bg-gray-800 shadow p-6">

        <h2 class="text-2xl font-bold mb-6">
            Export Laporan
        </h2>

        <div class="space-y-6">

            <div class="rounded-lg border p-5">
                <h3 class="text-lg font-semibold mb-4">
                    Data PC
                </h3>

                <div class="flex gap-3">
                    <a href="{{ route('laporan.data-pc.pdf') }}"
                        class="fi-btn fi-btn-color-danger">
                        Export PDF
                    </a>

                    <a href="{{ route('laporan.data-pc.excel') }}"
                        class="fi-btn fi-btn-color-success">
                        Export Excel
                    </a>
                </div>
            </div>

            <div class="rounded-lg border p-5">
                <h3 class="text-lg font-semibold mb-4">
                    Data Pelanggan
                </h3>

                <div class="flex gap-3">
                    <a href="{{ route('laporan.pelanggan.pdf') }}"
                        class="fi-btn fi-btn-color-danger">
                        Export PDF
                    </a>

                    <a href="{{ route('laporan.pelanggan.excel') }}"
                        class="fi-btn fi-btn-color-success">
                        Export Excel
                    </a>
                </div>
            </div>

            <div class="rounded-lg border p-5">
                <h3 class="text-lg font-semibold mb-4">
                    Data Pembayaran
                </h3>

                <div class="flex gap-3">
                    <a href="{{ route('laporan.pembayaran.pdf') }}"
                        class="fi-btn fi-btn-color-danger">
                        Export PDF
                    </a>

                    <a href="{{ route('laporan.pembayaran.excel') }}"
                        class="fi-btn fi-btn-color-success">
                        Export Excel
                    </a>
                </div>
            </div>

        </div>

    </div>

</x-filament-panels::page>