<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Pembayaran</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th {
            background: #eeeeee;
            text-align: center;
            padding: 6px;
        }

        td {
            padding: 5px;
            text-align: center;
        }
    </style>
</head>

<body>

    <h2>LAPORAN DATA PEMBAYARAN</h2>

    <table>

        <thead>
            <tr>
                <th>No</th>
                <th>ID Pembayaran</th>
                <th>Nama Pelanggan</th>
                <th>Kode PC</th>
                <th>Total Waktu</th>
                <th>Harga / Jam</th>
                <th>Total Bayar</th>
                <th>Waktu Mulai</th>
                <th>Waktu Selesai</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($pembayaran as $index => $item)

                <tr>

                    <td>{{ $index + 1 }}</td>

                    <td>{{ $item->id_pembayaran }}</td>

                    <td>{{ $item->nama }}</td>

                    <td>{{ $item->dataPc?->kode_pc ?? '-' }}</td>

                    <td>{{ $item->total_waktu }} Jam</td>

                    <td>
                        Rp {{ number_format($item->harga_per_jam,0,',','.') }}
                    </td>

                    <td>
                        Rp {{ number_format($item->total_bayar,0,',','.') }}
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($item->waktu_mulai)->format('d-m-Y H:i') }}
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($item->waktu_selesai)->format('d-m-Y H:i') }}
                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

</body>

</html>