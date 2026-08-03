<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">

    <title>Laporan Transaksi</title>

    <style>

        body{
            font-family: DejaVu Sans, sans-serif;
            font-size:12px;
        }

        h2{
            text-align:center;
            margin-bottom:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table, th, td{
            border:1px solid #000;
        }

        th{
            background:#f2f2f2;
            padding:8px;
            text-align:center;
        }

        td{
            padding:8px;
        }

        .center{
            text-align:center;
        }

        .right{
            text-align:right;
        }

    </style>

</head>

<body>

    <h2>Laporan Data Transaksi Smart Bakery</h2>

    <table>

        <thead>

            <tr>

                <th>No</th>
                <th>Tanggal</th>
                <th>Pegawai</th>
                <th>Total Bayar</th>
                <th>Status</th>

            </tr>

        </thead>

        <tbody>

        @forelse($transaksi as $item)

            <tr>

                <td class="center">
                    {{ $loop->iteration }}
                </td>

                <td class="center">
                    {{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d-m-Y') }}
                </td>

                <td>
                    {{ $item->pegawai->nama_pegawai }}
                </td>

                <td class="right">
                    Rp {{ number_format($item->total_bayar,0,',','.') }}
                </td>

                <td class="center">
                    {{ $item->status_transaksi }}
                </td>

            </tr>

        @empty

            <tr>

                <td colspan="5" class="center">
                    Tidak ada data transaksi.
                </td>

            </tr>

        @endforelse

        </tbody>

    </table>

</body>

</html>