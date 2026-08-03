@extends('layouts.admin')

@section('title', 'Detail Transaksi')

@section('content')

<div class="max-w-5xl mx-auto">

    <h1 class="text-3xl font-bold text-slate-800 mb-6">
        Detail Transaksi
    </h1>

    <div class="bg-white rounded-2xl shadow-lg p-8">

        <div class="grid grid-cols-2 gap-6 mb-6">

            <div>
                <label class="font-semibold">Tanggal</label>
                <p>{{ date('d-m-Y', strtotime($transaksi->tanggal_transaksi)) }}</p>
            </div>

            <div>
                <label class="font-semibold">Pegawai</label>
                <p>{{ $transaksi->pegawai->nama_pegawai }}</p>
            </div>

            <div>
                <label class="font-semibold">Status</label>
                <p>{{ $transaksi->status_transaksi }}</p>
            </div>

            <div>
                <label class="font-semibold">Total Bayar</label>
                <p class="text-green-600 font-bold">
                    Rp {{ number_format($transaksi->total_bayar,0,',','.') }}
                </p>
            </div>

        </div>

        <table class="w-full border">

            <thead class="bg-slate-100">

                <tr>
                    <th class="border p-3">No</th>
                    <th class="border p-3">Produk</th>
                    <th class="border p-3">Harga</th>
                    <th class="border p-3">Jumlah</th>
                    <th class="border p-3">Subtotal</th>
                </tr>

            </thead>

            <tbody>

                @foreach($transaksi->detailTransaksi as $detail)

                <tr>

                    <td class="border p-3 text-center">
                        {{ $loop->iteration }}
                    </td>

                    <td class="border p-3">
                        {{ $detail->produk->nama_produk }}
                    </td>

                    <td class="border p-3 text-right">
                        Rp {{ number_format($detail->harga_satuan,0,',','.') }}
                    </td>

                    <td class="border p-3 text-center">
                        {{ $detail->jumlah }}
                    </td>

                    <td class="border p-3 text-right">
                        Rp {{ number_format($detail->subtotal,0,',','.') }}
                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

        <div class="mt-8">

            <a href="{{ route('transaksi.index') }}"
               class="bg-slate-600 hover:bg-slate-700 text-white px-6 py-3 rounded-xl">

                ← Kembali

            </a>

        </div>

    </div>

</div>

@endsection