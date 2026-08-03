@extends('layouts.admin')

@section('title', 'Detail Pembayaran')

@section('content')

<div class="max-w-5xl mx-auto">

    <h1 class="text-3xl font-bold text-slate-800 mb-6">
        Detail Pembayaran
    </h1>

    <div class="bg-white rounded-2xl shadow-lg p-8">

        <div class="grid grid-cols-2 gap-6">

            <div>
                <label class="font-semibold">Tanggal Pembayaran</label>

                <div class="mt-2 border rounded-xl p-3 bg-slate-50">
                    {{ \Carbon\Carbon::parse($pembayaran->tanggal_pembayaran)->format('d-m-Y') }}
                </div>
            </div>

            <div>
                <label class="font-semibold">Pegawai</label>

                <div class="mt-2 border rounded-xl p-3 bg-slate-50">
                    {{ $pembayaran->transaksi->pegawai->nama_pegawai }}
                </div>
            </div>

            <div>
                <label class="font-semibold">Metode Pembayaran</label>

                <div class="mt-2 border rounded-xl p-3 bg-slate-50">
                    {{ $pembayaran->metode_pembayaran }}
                </div>
            </div>

            <div>
                <label class="font-semibold">Total Bayar</label>

                <div class="mt-2 border rounded-xl p-3 bg-slate-50">
                    Rp {{ number_format($pembayaran->transaksi->total_bayar,0,',','.') }}
                </div>
            </div>

            <div>
                <label class="font-semibold">Jumlah Dibayar</label>

                <div class="mt-2 border rounded-xl p-3 bg-slate-50">
                    Rp {{ number_format($pembayaran->jumlah_dibayar,0,',','.') }}
                </div>
            </div>

            <div>
                <label class="font-semibold">Kembalian</label>

                <div class="mt-2 border rounded-xl p-3 bg-slate-50">
                    Rp {{ number_format($pembayaran->jumlah_kembalian,0,',','.') }}
                </div>
            </div>

        </div>


        <h2 class="text-xl font-bold mb-4">
            Produk yang Dibeli
        </h2>

        <table class="w-full border">

            <thead class="bg-slate-100">

                <tr>

                    <th class="border p-3">Produk</th>
                    <th class="border p-3">Harga</th>
                    <th class="border p-3">Jumlah</th>
                    <th class="border p-3">Subtotal</th>

                </tr>

            </thead>

            <tbody>

                @foreach($pembayaran->transaksi->detailTransaksi as $detail)

                <tr>

                    <td class="border p-3">
                        {{ $detail->produk->nama_produk }}
                    </td>

                    <td class="border p-3">
                        Rp {{ number_format($detail->harga_satuan,0,',','.') }}
                    </td>

                    <td class="border p-3 text-center">
                        {{ $detail->jumlah }}
                    </td>

                    <td class="border p-3">
                        Rp {{ number_format($detail->subtotal,0,',','.') }}
                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

        <div class="mt-8">

            <a href="{{ route('pembayaran.index') }}"
                class="bg-slate-600 hover:bg-slate-700 text-white px-6 py-3 rounded-xl">

                Kembali

            </a>

        </div>

    </div>

</div>

@endsection