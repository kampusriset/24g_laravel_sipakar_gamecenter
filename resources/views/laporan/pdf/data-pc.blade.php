<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Laporan Data PC</title>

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

    <h2>LAPORAN DATA PC</h2>

    <table>

        <thead>
            <tr>
                <th>No</th>
                <th>Kode PC</th>
                <th>Spesifikasi</th>
                <th>Total Dipakai</th>
                <th>Kondisi</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($dataPc as $index => $pc)

                <tr>
                    <td>{{ $index + 1 }}</td>

                    <td>{{ $pc->kode_pc }}</td>

                    <td>{{ $pc->spek }}</td>

                    <td>{{ $pc->pembayaran->count() }} Kali</td>

                    <td>
                        {{ $pc->pembayaranAktif ? 'Digunakan' : 'Tidak Digunakan' }}
                    </td>
                </tr>

            @endforeach

        </tbody>

    </table>

</body>

</html>