<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;

class RiwayatController extends Controller
{
    public function index()
    {
        $transaksi = Transaksi::with('pegawai')
            ->latest('id_transaksi')
            ->get();

        return view('kasir.riwayat.index', compact('transaksi'));
    }
}