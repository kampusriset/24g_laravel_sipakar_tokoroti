<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Produk;

class TransaksiController extends Controller
{
    public function index()
    {
        $produk = Produk::with([
            'kategori',
            'stokProduk'
        ])
        ->orderBy('nama_produk', 'asc')
        ->get();

        return view('kasir.transaksi.index', compact('produk'));
    }
}