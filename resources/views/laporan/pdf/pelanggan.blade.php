<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Pelanggan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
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
            padding: 8px;
        }

        td {
            padding: 6px;
            text-align: center;
        }
    </style>
</head>

<body>

    <h2>LAPORAN DATA PELANGGAN</h2>

    <table>

        <thead>
            <tr>
                <th>No</th>
                <th>ID Pelanggan</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Total Waktu (Jam)</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($pelanggan as $index => $item)

                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->id_pelanggan }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->alamat }}</td>
                    <td>{{ $item->pembayaran->sum('total_waktu') }} Jam</td>
                </tr>

            @endforeach

        </tbody>

    </table>

</body>

</html>