<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\StokProduk;
use App\Models\Transaksi;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Pendapatan hari ini
        $pendapatanHariIni = Transaksi::whereDate(
            'tanggal_transaksi',
            Carbon::today()
        )->sum('total_bayar');

        // Jumlah transaksi hari ini
        $transaksiHariIni = Transaksi::whereDate(
            'tanggal_transaksi',
            Carbon::today()
        )->count();

        // Jumlah jenis produk
        $totalProduk = Produk::count();

        // Total stok seluruh produk
        $totalStok = StokProduk::sum('jumlah_stok');

        // Produk dengan stok <=10
        $stokMenipis = StokProduk::where('jumlah_stok', '<=', 10)->count();

        // Grafik penjualan 7 hari
        $grafik = [];

        for ($i = 6; $i >= 0; $i--) {

            $tanggal = Carbon::today()->subDays($i);

            $grafik[] = [
                'tanggal' => $tanggal->format('d M'),
                'total' => Transaksi::whereDate(
                    'tanggal_transaksi',
                    $tanggal
                )->sum('total_bayar')
            ];
        }

        // 5 transaksi terbaru
        $transaksiTerbaru = Transaksi::with('pegawai')
            ->latest('id_transaksi')
            ->take(5)
            ->get();

        // 5 produk dengan stok paling sedikit
        $stokHabis = StokProduk::with('produk')
            ->where('jumlah_stok', '<=', 10)
            ->orderBy('jumlah_stok')
            ->take(5)
            ->get();

        return view(
            'kasir.dashboard.index',
            compact(
                'pendapatanHariIni',
                'transaksiHariIni',
                'totalProduk',
                'totalStok',
                'stokMenipis',
                'grafik',
                'transaksiTerbaru',
                'stokHabis'
            )
        );
    }
}