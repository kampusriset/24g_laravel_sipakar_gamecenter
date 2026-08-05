<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Nota Pembayaran #{{ $pembayaran->id_pembayaran }}</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            color: #222;
        }

        h1 {
            text-align: center;
            margin-bottom: 5px;
        }

        h3 {
            text-align: center;
            margin-top: 0;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table,
        td,
        th {
            border: 1px solid #000;
        }

        td,
        th {
            padding: 8px;
        }

        th {
            width: 35%;
            background: #eeeeee;
            text-align: left;
        }

        .total {
            font-weight: bold;
            font-size: 15px;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 12px;
        }
    </style>
</head>

<body>

    <h1>GAMING CENTER</h1>
    <h3>NOTA PEMBAYARAN</h3>

    <table>

        <tr>
            <th>ID Pembayaran</th>
            <td>{{ $pembayaran->id_pembayaran }}</td>
        </tr>

        <tr>
            <th>Nama Pelanggan</th>
            <td>{{ $pembayaran->pelanggan?->nama ?? $pembayaran->nama }}</td>
        </tr>

        <tr>
            <th>Kode PC</th>
            <td>{{ $pembayaran->dataPc?->kode_pc ?? '-' }}</td>
        </tr>

        <tr>
            <th>Spesifikasi PC</th>
            <td>{{ $pembayaran->dataPc?->spek ?? '-' }}</td>
        </tr>

        <tr>
            <th>Total Waktu</th>
            <td>{{ $pembayaran->total_waktu }} Jam</td>
        </tr>

        <tr>
            <th>Harga / Jam</th>
            <td>
                Rp {{ number_format($pembayaran->harga_per_jam, 0, ',', '.') }}
            </td>
        </tr>

        <tr class="total">
            <th>Total Bayar</th>
            <td>
                Rp {{ number_format($pembayaran->total_bayar, 0, ',', '.') }}
            </td>
        </tr>

        <tr>
            <th>Waktu Mulai</th>
            <td>
                {{ \Carbon\Carbon::parse($pembayaran->waktu_mulai)->format('d-m-Y H:i') }}
            </td>
        </tr>

        <tr>
            <th>Waktu Selesai</th>
            <td>
                {{ \Carbon\Carbon::parse($pembayaran->waktu_selesai)->format('d-m-Y H:i') }}
            </td>
        </tr>

    </table>

    <div class="footer">
        Dicetak pada {{ now()->format('d-m-Y H:i:s') }}
    </div>

</body>

</html>