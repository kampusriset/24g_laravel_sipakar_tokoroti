<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        p {
            text-align: center;
            margin-top: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table,
        th,
        td {
            border: 1px solid #444;
        }

        th,
        td {
            padding: 8px;
        }

        th {
            background: #f2f2f2;
        }

        .right {
            text-align: right;
        }

        .center {
            text-align: center;
        }

        .summary {
            margin-top: 15px;
        }
    </style>

</head>

<body>

    <h2>SMART BAKERY</h2>

    <p>Laporan Penjualan</p>

    <p>
        Periode :
        {{ $tanggalAwal }}
        s/d
        {{ $tanggalAkhir }}
    </p>

    <div class="summary">
        <strong>Total Transaksi :</strong> {{ $totalTransaksi }}
        <br>

        <strong>Total Pendapatan :</strong>
        Rp {{ number_format($totalPendapatan,0,',','.') }}
    </div>

    <table>

        <thead>

            <tr>

                <th>No</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th>Total</th>
                <th>Status</th>

            </tr>

        </thead>

        <tbody>

            @foreach($transaksi as $item)

                <tr>

                    <td class="center">
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d-m-Y') }}
                    </td>

                    <td>
                        {{ $item->pegawai->nama_pegawai ?? '-' }}
                    </td>

                    <td class="right">
                        Rp {{ number_format($item->total_bayar,0,',','.') }}
                    </td>

                    <td class="center">
                        {{ $item->status_transaksi }}
                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

</body>

</html>