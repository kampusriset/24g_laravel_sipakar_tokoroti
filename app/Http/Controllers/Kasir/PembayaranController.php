<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\DetailTransaksi;
use App\Models\StokProduk;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('kasir.transaksi')
                ->with('error', 'Keranjang kosong.');
        }

        $total = collect($cart)->sum('subtotal');

        return view('kasir.pembayaran.index', compact(
            'cart',
            'total'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jumlah_dibayar' => 'required|numeric|min:0',
        ]);

        $cart = session('cart', []);

        if (empty($cart)) {
            return back()->with('error', 'Keranjang kosong.');
        }

        $total = collect($cart)->sum('subtotal');

        if ($request->jumlah_dibayar < $total) {
            return back()->with(
                'error',
                'Jumlah uang kurang.'
            );
        }

        $pegawai = Auth::user()->pegawai;

        if (!$pegawai) {
            return back()->with(
                'error',
                'Akun belum terhubung dengan data pegawai.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI STOK
        |--------------------------------------------------------------------------
        */

        foreach ($cart as $item) {

            $stok = StokProduk::where(
                'id_produk',
                $item['id_produk']
            )->first();

            if (!$stok) {

                return back()->with(
                    'error',
                    'Data stok produk tidak ditemukan.'
                );

            }

            if ($stok->jumlah_stok < $item['qty']) {

                return back()->with(
                    'error',
                    'Stok '.$item['nama_produk'].' tidak mencukupi. Sisa stok hanya '.$stok->jumlah_stok.'.'
                );

            }

        }

        /*
        |--------------------------------------------------------------------------
        | SIMPAN TRANSAKSI
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (
            $pegawai,
            $cart,
            $request,
            $total
        ) {

            $transaksi = Transaksi::create([

                'tanggal_transaksi'   => now(),

                'id_pegawai'          => $pegawai->id_pegawai,

                'total_bayar'         => $total,

                'metode_pembayaran'   => 'Tunai',

                'jumlah_dibayar'      => $request->jumlah_dibayar,

                'kembalian'           => $request->jumlah_dibayar - $total,

                'status_transaksi'    => 'Selesai',

            ]);

            foreach ($cart as $item) {

                DetailTransaksi::create([

                    'id_transaksi' => $transaksi->id_transaksi,

                    'id_produk'    => $item['id_produk'],

                    'jumlah'       => $item['qty'],

                    'harga_satuan' => $item['harga'],

                    'subtotal'     => $item['subtotal'],

                ]);

                $stok = StokProduk::where(
                    'id_produk',
                    $item['id_produk']
                )->lockForUpdate()->first();

                $stok->jumlah_stok -= $item['qty'];

                $stok->tanggal_update = now();

                $stok->save();

            }

        });

        session()->forget('cart');

        return redirect()
            ->route('kasir.riwayat')
            ->with('success', 'Pembayaran berhasil.');
    }
}